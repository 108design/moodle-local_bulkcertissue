<?php
// This file is part of Moodle - http://moodle.org/


/**
 * Privacy provider implementation.
 *
 * @package     local_bulkcertissue
 * @copyright   2026 Andreas Giesen <andreas@108design.com>
 * @license 108design Software License; see LICENSE.md.
 */

namespace local_bulkcertissue\privacy;

use context_system;
use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\transform;
use core_privacy\local\request\writer;

defined('MOODLE_INTERNAL') || die();

/**
 * Privacy provider for local_bulkcertissue.
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\subsystem\plugin_provider,
    \core_privacy\local\request\core_user_data_provider,
    \core_privacy\local\request\core_userlist_provider {

    /**
     * Return metadata.
     *
     * @param collection $collection
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table(
            'local_bulkcertissue_batches',
            [
                'userid' => 'privacy:metadata:local_bulkcertissue_batches:userid',
                'templateid' => 'privacy:metadata:local_bulkcertissue_batches:templateid',
                'inputmethod' => 'privacy:metadata:local_bulkcertissue_batches:inputmethod',
                'sendemail' => 'privacy:metadata:local_bulkcertissue_batches:sendemail',
                'status' => 'privacy:metadata:local_bulkcertissue_batches:status',
                'summaryjson' => 'privacy:metadata:local_bulkcertissue_batches:summaryjson',
            ],
            'privacy:metadata:local_bulkcertissue_batches'
        );

        $collection->add_database_table(
            'local_bulkcertissue_batch_items',
            [
                'batchid' => 'privacy:metadata:local_bulkcertissue_batch_items:batchid',
                'username' => 'privacy:metadata:local_bulkcertissue_batch_items:username',
                'targetuserid' => 'privacy:metadata:local_bulkcertissue_batch_items:targetuserid',
                'status' => 'privacy:metadata:local_bulkcertissue_batch_items:status',
                'issueid' => 'privacy:metadata:local_bulkcertissue_batch_items:issueid',
                'message' => 'privacy:metadata:local_bulkcertissue_batch_items:message',
            ],
            'privacy:metadata:local_bulkcertissue_batch_items'
        );

        return $collection;
    }

    /**
     * Get contexts for user.
     *
     * @param int $userid
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        global $DB;

        $contextlist = new contextlist();
        $systemcontext = context_system::instance();

        $sql = "SELECT 1
                  FROM {local_bulkcertissue_batches} b
             LEFT JOIN {local_bulkcertissue_batch_items} i ON i.batchid = b.id
                 WHERE b.userid = :adminuserid OR i.targetuserid = :targetuserid";
        if ($DB->record_exists_sql($sql, ['adminuserid' => $userid, 'targetuserid' => $userid])) {
            $contextlist->add_from_sql('SELECT id FROM {context} WHERE id = :contextid', ['contextid' => $systemcontext->id]);
        }

        return $contextlist;
    }

    /** List both issuing administrators and matched recipients in the system context. */
    public static function get_users_in_context(\core_privacy\local\request\userlist $userlist): void {
        if (!$userlist->get_context() instanceof \context_system) {
            return;
        }
        $userlist->add_from_sql('userid', 'SELECT userid FROM {local_bulkcertissue_batches}', []);
        $userlist->add_from_sql('targetuserid',
            'SELECT targetuserid FROM {local_bulkcertissue_batch_items} WHERE targetuserid IS NOT NULL', []);
    }

    /** Apply an approved bulk erasure using the same ownership rules as individual erasure. */
    public static function delete_data_for_users(\core_privacy\local\request\approved_userlist $userlist): void {
        if ($userlist->get_context() instanceof \context_system) {
            self::delete_for_userids($userlist->get_userids());
        }
    }

    /**
     * Export user data.
     *
     * @param approved_contextlist $contextlist
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
        global $DB;

        if (!$contextlist->get_contextids()) {
            return;
        }

        $userid = $contextlist->get_user()->id;
        $systemcontext = context_system::instance();
        if (!in_array($systemcontext->id, $contextlist->get_contextids(), true)) {
            return;
        }

        $batchsql = "SELECT * FROM {local_bulkcertissue_batches} WHERE userid = :userid ORDER BY id";
        $batches = $DB->get_records_sql($batchsql, ['userid' => $userid]);

        $export = [];
        foreach ($batches as $batch) {
            $summary = json_decode($batch->summaryjson ?? '{}', true) ?: [];
            $export[] = (object) [
                'batchid' => $batch->id,
                'timecreated' => transform::datetime($batch->timecreated),
                'templateid' => $batch->templateid,
                'inputmethod' => $batch->inputmethod,
                'status' => $batch->status,
                'requestedissuedate' => empty($summary['issuedate']) ? null : transform::datetime($summary['issuedate']),
                'issuedatezone' => $summary['issuedatezone'] ?? null,
                'usecompletiondate' => !empty($summary['usecompletiondate']),
                'courseid' => $summary['courseid'] ?? null,
                'activityid' => $summary['cmid'] ?? null,
                'certificatesource' => $summary['component'] ?? null,
            ];
        }

        $itemsql = "SELECT i.*, b.id AS batchid, b.summaryjson AS batchsummary
                      FROM {local_bulkcertissue_batch_items} i
                      JOIN {local_bulkcertissue_batches} b ON b.id = i.batchid
                     WHERE i.targetuserid = :userid
                  ORDER BY i.id";
        $items = $DB->get_records_sql($itemsql, ['userid' => $userid]);

        $itemexport = [];
        foreach ($items as $item) {
            $summary = json_decode($item->batchsummary ?? '{}', true) ?: [];
            $itemexport[] = (object) [
                'batchid' => $item->batchid,
                'username' => $item->username,
                'status' => $item->status,
                'issueid' => $item->issueid,
                'message' => $item->message,
                'timecreated' => transform::datetime($item->timecreated),
                'requestedissuedate' => empty($summary['issuedate']) ? null : transform::datetime($summary['issuedate']),
                'issuedatezone' => $summary['issuedatezone'] ?? null,
                'usecompletiondate' => !empty($summary['usecompletiondate']),
                'courseid' => $summary['courseid'] ?? null,
                'activityid' => $summary['cmid'] ?? null,
                'certificatesource' => $summary['component'] ?? null,
            ];
        }

        writer::with_context($systemcontext)->export_data(
            [\get_string('pluginname', 'local_bulkcertissue')],
            (object) [
                'batchesasadmin' => $export,
                'batchitemsastargetuser' => $itemexport,
            ]
        );
    }

    /**
     * Delete all user data for all users in the specified context.
     *
     * @param \context $context
     */
    public static function delete_data_for_all_users_in_context(\context $context): void {
        global $DB;

        if (!$context instanceof \context_system) {
            return;
        }

        $DB->delete_records('local_bulkcertissue_batch_items');
        $DB->delete_records('local_bulkcertissue_batches');
    }

    /**
     * Delete data for one user in approved contexts.
     *
     * @param approved_contextlist $contextlist
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
        global $DB;

        if (!$contextlist->get_contextids()) {
            return;
        }

        $systemcontext = context_system::instance();
        if (!in_array($systemcontext->id, $contextlist->get_contextids(), true)) {
            return;
        }

        self::delete_for_userids([$contextlist->get_user()->id]);
    }

    /** Erase this plugin's records, leaving native certificate records to their own provider. */
    private static function delete_for_userids(array $userids): void {
        global $DB;
        if (!$userids) {
            return;
        }
        [$usersql, $userparams] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED, 'uid');
        $batchids = $DB->get_fieldset_select('local_bulkcertissue_batches', 'id', 'userid ' . $usersql, $userparams);
        if ($batchids) {
            list($insql, $params) = $DB->get_in_or_equal($batchids, \SQL_PARAMS_NAMED, 'bid');
            $DB->delete_records_select('local_bulkcertissue_batch_items', "batchid {$insql}", $params);
            $DB->delete_records_list('local_bulkcertissue_batches', 'id', $batchids);
        }

        $DB->delete_records_select('local_bulkcertissue_batch_items', 'targetuserid ' . $usersql, $userparams);
    }
}
