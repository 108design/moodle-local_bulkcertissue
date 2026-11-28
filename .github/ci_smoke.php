<?php
// This file is part of Moodle - http://moodle.org/

/**
 * Cross-database acceptance in the disposable GitHub Actions installation.
 *
 * @package local_bulkcertissue
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license 108design Software License; see LICENSE.md.
 */

define('CLI_SCRIPT', true);
if (getenv('GITHUB_ACTIONS') !== 'true' || empty($argv[1])) {
    throw new RuntimeException('Run only in the disposable GitHub Actions installation.');
}
require($argv[1]);
if ($CFG->dbhost !== '127.0.0.1' || !in_array(parse_url($CFG->wwwroot, PHP_URL_HOST), ['localhost', '127.0.0.1'])) {
    throw new RuntimeException('Unexpected CI installation.');
}
require_once($CFG->libdir . '/testing/generator/lib.php');
require_once($CFG->libdir . '/testing/classes/util.php');
require_once($CFG->dirroot . '/mod/coursecertificate/lib.php');

use local_bulkcertissue\local\manager;

$CFG->noemailever = true;
$CFG->debug = DEBUG_DEVELOPER;
$CFG->debugdisplay = true;
$admin = get_admin();
\core\session\manager::set_user($admin);
$PAGE->set_url(new moodle_url('/local/bulkcertissue/issue.php'));
$generator = new testing_data_generator();
$user = $generator->create_user(['username' => 'bulk-ci-recipient', 'email' => 'recipient@example.invalid']);
$course = $generator->create_course();
$certificates = $generator->get_plugin_generator('tool_certificate');
$template = $certificates->create_template(['name' => 'CI certificate', 'shared' => 1]);
$page = $certificates->create_page($template);
$certificates->create_element($page->get_id(), 'userfield', [
    'userfield' => 'fullname', 'font' => 'freesans', 'fontsize' => 14, 'width' => 150, 'posx' => 20, 'posy' => 20,
]);
$date = make_timestamp(2025, 1, 15, 0, 0, 0, 'UTC');
$checks = 0;

/** Fail the CI job when a real execution result differs. */
function local_bulkcertissue_ci_check(bool $condition, string $description): void {
    global $checks;
    if (!$condition) {
        throw new RuntimeException('FAILED: ' . $description);
    }
    echo 'PASS: ' . $description . PHP_EOL;
    $checks++;
}

$batch = manager::process_batch($admin->id, $template->get_id(), 'textarea',
    $user->username . "\nunknown.bulk.recipient", false, false, $date);
local_bulkcertissue_ci_check((int)$batch->issuedcount === 1 && (int)$batch->failedcount === 1,
    'Global issue and unknown recipient are recorded separately');
$items = manager::get_batch_items($batch->id);
local_bulkcertissue_ci_check(count($items) === 2, 'Recipient join includes unresolved usernames');
$item = array_values(array_filter($items, static fn($value) => !empty($value->issueid)))[0];
$issue = $DB->get_record('tool_certificate_issues', ['id' => $item->issueid], '*', MUST_EXIST);
local_bulkcertissue_ci_check((int)$issue->timecreated === $date && empty($issue->courseid),
    'Backdated global issue keeps the selected date without a course');
$file = manager::item_file($batch->id, $item->id);
local_bulkcertissue_ci_check(str_starts_with($file->get_content(), '%PDF'), 'Stored native PDF is available');
[$rows, $total] = manager::get_batches(0, 10, $template->get_id(), $batch->status);
local_bulkcertissue_ci_check($total === 1 && count($rows) === 1, 'Batch filters and count query agree');
$reused = manager::process_batch($admin->id, $template->get_id(), 'textarea', $user->username, false, false);
local_bulkcertissue_ci_check((int)$reused->alreadyissuedcount === 1 && (int)$reused->issuedcount === 0,
    'A repeated request reuses the global certificate');
$renewed = manager::process_batch($admin->id, $template->get_id(), 'textarea', $user->username, false, true);
local_bulkcertissue_ci_check((int)$renewed->issuedcount === 1 && $DB->record_exists('tool_certificate_issues',
    ['id' => $issue->id]), 'Explicit reissuing preserves the earlier issue');
$coursebatch = manager::process_batch($admin->id, $template->get_id(), 'textarea', $user->username,
    false, false, $date, $course->id);
local_bulkcertissue_ci_check((int)$coursebatch->issuedcount === 1, 'Course template issuing creates its own certificate');
$activity = $generator->create_module('coursecertificate', [
    'course' => $course->id, 'template' => $template->get_id(), 'automaticsend' => 0,
]);
$activitybatch = manager::process_batch($admin->id, $template->get_id(), 'textarea', $user->username,
    false, false, $date, $course->id, $activity->cmid);
local_bulkcertissue_ci_check((int)$activitybatch->issuedcount === 1, 'Existing activity source issues without enrolment');
$files = manager::batch_files($batch, [$item->id]);
local_bulkcertissue_ci_check(count($files) === 1, 'Selected ZIP input contains one stored PDF');
$archive = make_request_directory() . '/selected.zip';
$packer = get_file_packer('application/zip');
local_bulkcertissue_ci_check($packer->archive_to_pathname($files, $archive) && count($packer->list_files($archive)) === 1,
    'Native selected ZIP has one entry');
$contexts = \local_bulkcertissue\privacy\provider::get_contexts_for_userid($user->id)->get_contextids();
local_bulkcertissue_ci_check(in_array(context_system::instance()->id, $contexts),
    'Privacy context query finds the recipient');
local_bulkcertissue_ci_check((int)$batch->emailsentcount === 0 && (int)$coursebatch->emailsentcount === 0,
    'Download-only batches record no email');
echo 'Completed ' . $checks . ' real-code checks using ' . $CFG->dbtype . PHP_EOL;
