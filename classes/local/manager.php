<?php
// This file is part of Moodle - http://moodle.org/


/**
 * Bulk issue manager.
 *
 * @package     local_bulkcertissue
 * @copyright   2026 Andreas Giesen <andreas@108design.com>
 * @license 108design Software License; see LICENSE.md.
 */

namespace local_bulkcertissue\local;

use context_system;
use moodle_exception;
use stdClass;
use tool_certificate\template;

defined('MOODLE_INTERNAL') || die();

/**
 * Service class for processing batches.
 */
class manager {
    /** @var string */
    public const STATUS_COMPLETED = 'completed';
    /** @var string */
    public const STATUS_COMPLETEDWITHERRORS = 'completedwitherrors';

    /**
     * Get visible templates.
     *
     * @return array
     */
    public static function get_visible_templates(): array {
        if (!class_exists(template::class)) {
            return [];
        }
        return template::get_visible_templates_list();
    }

    /**
     * Process one batch.
     *
     * @param int $adminuserid
     * @param int $templateid
     * @param string $inputmethod
     * @param string $rawinput
     * @param bool $sendemail Send one explicit email with the PDF for each newly issued certificate.
     * @param bool $reissue
     * @param int $issuedate Optional issue date; zero preserves the actual time of issue.
     * @param int $courseid Course supplying certificate data.
     * @param int $cmid Course certificate module ID, or zero for independent template mode.
     * @param bool $usecompletiondate Use each stored course completion timestamp.
     * @return stdClass
     */
    public static function process_batch(
        int $adminuserid,
        int $templateid,
        string $inputmethod,
        string $rawinput,
        bool $sendemail,
        bool $reissue,
        int $issuedate = 0,
        int $courseid = 0,
        int $cmid = 0,
        bool $usecompletiondate = false
    ): stdClass {
        global $DB;

        $systemcontext = context_system::instance();
        require_capability('local/bulkcertissue:issue', $systemcontext);

        if (!$usecompletiondate && ($issuedate < 0 || $issuedate > time())) {
            throw new moodle_exception('invalidissuedate', 'local_bulkcertissue');
        }

        if (!class_exists(template::class)) {
            throw new moodle_exception('missingdependency', 'local_bulkcertissue', '', 'tool_certificate');
        }

        if (!class_exists(\mod_coursecertificate\helper::class)) {
            throw new moodle_exception('missingdependency', 'local_bulkcertissue', '', 'mod_coursecertificate');
        }
        $target = target::resolve($courseid, $cmid, $templateid);
        preflight::require_complete($target);
        if ($usecompletiondate) {
            completion_date::require_course($target);
            $issuedate = 0;
        }
        $template = $target->template;
        $templateid = (int)$template->get_id();
        $scope = ['usecompletiondate' => $usecompletiondate, 'issuedate' => $issuedate, 'issuedatezone' => \core_date::get_user_timezone(),
            'courseid' => $courseid, 'cmid' => $cmid,
            'coursename' => $target->course->fullname ?? '', 'activityname' => $target->activity->name ?? '',
            'templatename' => $template->get_name(), 'component' => $target->component,
            'silent' => !$sendemail, 'notificationsuppressed' => true, 'manual' => true];

        $usernames = self::extract_usernames($rawinput, $inputmethod);
        $now = time();

        $batch = (object) [
            'timecreated' => $now,
            'timemodified' => $now,
            'userid' => $adminuserid,
            'templateid' => $templateid,
            'inputmethod' => $inputmethod,
            'totalinputcount' => count($usernames),
            'resolvedcount' => 0,
            'issuedcount' => 0,
            'alreadyissuedcount' => 0,
            'failedcount' => 0,
            'emailsentcount' => 0,
            'sendemail' => $sendemail ? 1 : 0,
            'reissue' => $reissue ? 1 : 0,
            'status' => self::STATUS_COMPLETED,
            'summaryjson' => json_encode($scope),
        ];
        $batch->id = $DB->insert_record('local_bulkcertissue_batches', $batch);

        $emailfailedcount = 0;
        $seen = [];
        foreach ($usernames as $username) {
            $item = (object) [
                'batchid' => $batch->id,
                'username' => $username,
                'targetuserid' => null,
                'status' => 'failed',
                'issueid' => null,
                'message' => null,
                'timecreated' => $now,
                'timemodified' => $now,
            ];

            $normalized = \core_text::strtolower($username);
            if (isset($seen[$normalized])) {
                $item->status = 'duplicateininput';
                $item->message = get_string('itemstatus_duplicateininput', 'local_bulkcertissue');
                $batch->failedcount++;
                $DB->insert_record('local_bulkcertissue_batch_items', $item);
                continue;
            }
            $seen[$normalized] = true;

            $user = $DB->get_record('user', ['username' => $username, 'deleted' => 0], '*', IGNORE_MISSING);
            if (!$user) {
                $item->status = 'notfound';
                $item->message = get_string('itemstatus_notfound', 'local_bulkcertissue');
                $batch->failedcount++;
                $DB->insert_record('local_bulkcertissue_batch_items', $item);
                continue;
            }

            $item->targetuserid = $user->id;
            $batch->resolvedcount++;

            if (!$template->can_issue((int)$user->id)) {
                $item->status = 'failed';
                $item->message = get_string('nopermissions', 'error');
                $batch->failedcount++;
                $DB->insert_record('local_bulkcertissue_batch_items', $item);
                continue;
            }

            try {
                $result = issuer::issue($target, $user, $issuedate, $reissue, $usecompletiondate);
                $item->issueid = $result->id;
                if ($result->existing) {
                    $item->status = 'alreadyissued';
                    $item->message = get_string('itemstatus_alreadyissued', 'local_bulkcertissue');
                    $batch->alreadyissuedcount++;
                } else {
                    $item->status = 'issued';
                    $item->message = get_string('itemstatus_issued', 'local_bulkcertissue');
                    $batch->issuedcount++;
                    if ($sendemail) {
                        try {
                            $sent = self::send_additional_email($template, (int)$result->id, $user);
                        } catch (\Throwable $error) {
                            $sent = false;
                        }
                        $item->status = $sent ? 'emailed' : 'emailfailed';
                        $item->message = get_string('itemstatus_' . $item->status, 'local_bulkcertissue');
                        if ($sent) {
                            $batch->emailsentcount++;
                        } else {
                            $emailfailedcount++;
                        }
                    }
                }
            } catch (\Throwable $e) {
                $item->status = $e instanceof moodle_exception && $e->errorcode === 'completionmissing'
                    ? 'completionmissing' : 'failed';
                $item->message = $e->getMessage();
                $batch->failedcount++;
            }

            $DB->insert_record('local_bulkcertissue_batch_items', $item);
        }

        if ($batch->failedcount > 0 || $emailfailedcount > 0) {
            $batch->status = self::STATUS_COMPLETEDWITHERRORS;
        }

        $batch->timemodified = time();
        $batch->summaryjson = json_encode($scope + [
            'emailfailed' => $emailfailedcount,
            'total' => $batch->totalinputcount,
            'resolved' => $batch->resolvedcount,
            'issued' => $batch->issuedcount,
            'alreadyissued' => $batch->alreadyissuedcount,
            'failed' => $batch->failedcount,
            'emailsent' => $batch->emailsentcount,
        ]);
        $DB->update_record('local_bulkcertissue_batches', $batch);

        return $batch;
    }

    /**
     * Parse usernames.
     *
     * @param string $rawinput
     * @param string $inputmethod
     * @return string[]
     */
    public static function extract_usernames(string $rawinput, string $inputmethod): array {
        $result = [];
        $lines = preg_split('/\r\n|\r|\n/', $rawinput);
        foreach ($lines as $line) {
            if ($inputmethod === 'csv') {
                $delimiter = ',';
                if (strpos($line, ';') !== false && strpos($line, ',') === false) {
                    $delimiter = ';';
                }

                $cells = str_getcsv($line, $delimiter);
                if (!empty($cells)) {
                    $line = (string)$cells[0];
                }
            }

            $username = trim((string)$line);
            $username = ltrim($username, "\xEF\xBB\xBF"); // Remove UTF-8 BOM if present.
            if ($username === '') {
                continue;
            }
            $result[] = $username;
        }
        return $result;
    }

    /**
     * Find existing valid issue.
     *
     * @param int $templateid
     * @param int $userid
     * @param int $courseid Course identity; zero refers to a legacy global issue.
     * @param string $component Native issuing component.
     * @return stdClass|null
     */
    public static function find_valid_issue(int $templateid, int $userid, int $courseid = 0,
            string $component = 'tool_certificate'): ?stdClass {
        global $DB;
        $sql = 'templateid = :templateid AND userid = :userid AND component = :component AND archived = 0';
        $params = ['templateid' => $templateid, 'userid' => $userid, 'component' => $component];
        if ($courseid) {
            $sql .= ' AND courseid = :courseid';
            $params['courseid'] = $courseid;
        } else {
            $sql .= ' AND courseid IS NULL';
        }
        // Native activity lookup recognises every unarchived issue, including expired ones.
        if ($component !== 'mod_coursecertificate') {
            $sql .= ' AND (expires IS NULL OR expires = 0 OR expires > :now)';
            $params['now'] = time();
        }
        $records = $DB->get_records_select('tool_certificate_issues', $sql, $params, 'id DESC', '*', 0, 1);
        return $records ? reset($records) : null;
    }

    /**
     * Send the optional Bulk email using the already stored native certificate PDF.
     *
     * @param template $template Native template
     * @param int $issueid Newly created issue
     * @param stdClass $user Recipient
     * @return bool Whether the native email function accepted the message
     */
    public static function send_additional_email(template $template, int $issueid, stdClass $user): bool {
        global $DB;
        $issue = $DB->get_record('tool_certificate_issues', ['id' => $issueid, 'userid' => $user->id], '*', MUST_EXIST);
        $file = $template->get_issue_file($issue);
        $temp = make_request_directory();
        $path = $temp . DIRECTORY_SEPARATOR . $file->get_filename();
        $file->copy_content_to($path);
        try {
            $a = (object)['fullname' => fullname($user),
                'mycertificatesurl' => (new \moodle_url('/admin/tool/certificate/my.php'))->out(false)];
            $body = get_string('emailbody', 'local_bulkcertissue', $a);
            $sent = email_to_user($user, \core_user::get_noreply_user(),
                get_string('emailsubject', 'local_bulkcertissue'), $body, text_to_html($body), $path, $file->get_filename());
            if ($sent) {
                $DB->set_field('tool_certificate_issues', 'emailed', 1, ['id' => $issueid]);
            }
            return $sent;
        } finally {
            @unlink($path);
        }
    }

    /**
     * Get one batch record.
     *
     * @param int $batchid
     * @return stdClass
     */
    public static function get_batch(int $batchid): stdClass {
        global $DB;
        return $DB->get_record('local_bulkcertissue_batches', ['id' => $batchid], '*', MUST_EXIST);
    }

    /**
     * Get batches with optional filters.
     *
     * @param int $page
     * @param int $perpage
     * @param int $templateid
     * @param string $status
     * @return array
     */
    public static function get_batches(int $page, int $perpage, int $templateid = 0, string $status = ''): array {
        global $DB;

        $conditions = [];
        $params = [];

        if ($templateid > 0) {
            $conditions[] = 'b.templateid = :templateid';
            $params['templateid'] = $templateid;
        }
        if ($status !== '') {
            $conditions[] = 'b.status = :status';
            $params['status'] = $status;
        }

        $where = $conditions ? ('WHERE ' . implode(' AND ', $conditions)) : '';

        $names = implode(', ', array_map(static fn($name) => 'u.' . $name, \core_user\fields::get_name_fields()));
        $sql = "SELECT b.*, {$names}
                  FROM {local_bulkcertissue_batches} b
                  JOIN {user} u ON u.id = b.userid
                {$where}
              ORDER BY b.id DESC";

        $countsql = "SELECT COUNT(1)
                       FROM {local_bulkcertissue_batches} b
                     {$where}";

        $total = $DB->count_records_sql($countsql, $params);
        $records = $DB->get_records_sql($sql, $params, $page * $perpage, $perpage);

        return [$records, $total];
    }

    /**
     * Get all items for batch.
     *
     * @param int $batchid
     * @return array
     */
    public static function get_batch_items(int $batchid): array {
        global $DB;
        $names = implode(', ', array_map(static fn($name) => 'u.' . $name, \core_user\fields::get_name_fields()));
        $sql = "SELECT i.*, {$names}, u.username AS resolvedusername, ci.code AS issuecode
                  FROM {local_bulkcertissue_batch_items} i
             LEFT JOIN {user} u ON u.id = i.targetuserid
             LEFT JOIN {tool_certificate_issues} ci ON ci.id = i.issueid
                 WHERE i.batchid = :batchid
              ORDER BY i.id ASC";
        return $DB->get_records_sql($sql, ['batchid' => $batchid]);
    }

    /**
     * Collect authorised stored PDFs for all or selected items of one batch.
     *
     * @param stdClass $batch
     * @param array $itemids
     * @return array Filename to stored_file mapping.
     */
    public static function batch_files(stdClass $batch, array $itemids = []): array {
        global $DB;
        require_capability('local/bulkcertissue:download', context_system::instance());

        $params = ['batchid' => $batch->id];
        $select = 'batchid = :batchid AND issueid IS NOT NULL';

        if (!empty($itemids)) {
            list($insql, $inparams) = $DB->get_in_or_equal($itemids, SQL_PARAMS_NAMED, 'itemid');
            $select .= " AND id {$insql}";
            $params += $inparams;
        }

        $items = $DB->get_records_select('local_bulkcertissue_batch_items', $select, $params, 'id ASC');
        if (!$items) {
            throw new moodle_exception('nothingtodownload', 'local_bulkcertissue');
        }

        $filesforzip = [];
        $usednames = [];
        foreach ($items as $item) {
            $issue = $DB->get_record('tool_certificate_issues', ['id' => $item->issueid], '*', IGNORE_MISSING);
            if (!$issue) {
                continue;
            }

            $tpl = template::instance((int)$issue->templateid);
            if (!$tpl->get_id()) {
                continue;
            }

            $user = $DB->get_record('user', ['id' => $issue->userid], 'id,username,firstname,lastname', IGNORE_MISSING);
            if (!$user) {
                continue;
            }

            self::require_issue_download($issue);
            $file = $tpl->get_issue_file($issue);
            $basename = clean_filename(
                'template-' . $batch->templateid . '__' .
                $user->lastname . '_' . $user->firstname . '__' .
                $user->username . '.pdf'
            );
            if (isset($usednames[$basename])) {
                $usednames[$basename]++;
                $basename = clean_filename(pathinfo($basename, PATHINFO_FILENAME) . '_' . $usednames[$basename] . '.pdf');
            } else {
                $usednames[$basename] = 1;
            }

            $filesforzip[$basename] = $file;
        }

        if (!$filesforzip) {
            throw new moodle_exception('nothingtodownload', 'local_bulkcertissue');
        }

        return $filesforzip;
    }

    /** Enforce both the delegated Bulk download right and native certificate access. */
    public static function require_issue_download(stdClass $issue): void {
        require_capability('local/bulkcertissue:download', context_system::instance());
        $context = !empty($issue->courseid) ? \context_course::instance($issue->courseid) : context_system::instance();
        require_capability('tool/certificate:viewallcertificates', $context);
    }

    /** Resolve exactly one item belonging to the requested batch. */
    public static function item_file(int $batchid, int $itemid): \stored_file {
        global $DB;
        require_capability('local/bulkcertissue:download', context_system::instance());
        $item = $DB->get_record('local_bulkcertissue_batch_items', ['id' => $itemid, 'batchid' => $batchid], '*', MUST_EXIST);
        $issue = $DB->get_record('tool_certificate_issues', ['id' => $item->issueid], '*', MUST_EXIST);
        self::require_issue_download($issue);
        return template::instance((int)$issue->templateid)->get_issue_file($issue);
    }

    /** Stream the authorised stored PDFs as one ZIP. */
    public static function stream_batch_zip(stdClass $batch, array $itemids = []): void {
        $filesforzip = self::batch_files($batch, $itemids);
        $tempdir = make_temp_directory('local_bulkcertissue');
        $zipname = clean_filename('bulkcertissue_batch_' . $batch->id . '_template_' . $batch->templateid . '.zip');
        $zippath = $tempdir . DIRECTORY_SEPARATOR . uniqid('batchzip_', true) . '.zip';

        $zipper = new \zip_packer();
        $ok = $zipper->archive_to_pathname($filesforzip, $zippath);
        if (!$ok) {
            throw new moodle_exception('errorprocessingarchive', 'error');
        }

        send_temp_file($zippath, $zipname);
    }

    /**
     * Map status value to a language string.
     *
     * @param string $status
     * @return string
     */
    public static function status_label(string $status): string {
        $map = [
            'completionmissing' => 'itemstatus_completionmissing',
            'notfound' => 'itemstatus_notfound',
            'duplicateininput' => 'itemstatus_duplicateininput',
            'alreadyissued' => 'itemstatus_alreadyissued',
            'issued' => 'itemstatus_issued',
            'emailed' => 'itemstatus_emailed',
            'emailfailed' => 'itemstatus_emailfailed',
            'failed' => 'itemstatus_failed',
            self::STATUS_COMPLETED => 'status_completed',
            self::STATUS_COMPLETEDWITHERRORS => 'status_completedwitherrors',
        ];
        $key = $map[$status] ?? null;
        if ($key) {
            return get_string($key, 'local_bulkcertissue');
        }
        return s($status);
    }
}
