<?php
// This file is part of Moodle - http://moodle.org/

/**
 * Certificate issuing and downloads across supported database engines.
 *
 * @package local_bulkcertissue
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license 108design Software License; see LICENSE.md.
 */

namespace local_bulkcertissue;

use local_bulkcertissue\local\manager;

defined('MOODLE_INTERNAL') || die();

/**
 * Exercise the native certificate workflow using synthetic recipients.
 *
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\local_bulkcertissue\local\manager::class)]
final class workflow_test extends \advanced_testcase {
    /** Mixed recipients, exact dates, expiry, reuse and the unchanged shared date modes. */
    public function test_completion_dates(): void {
        global $DB, $CFG, $PAGE;
        $this->resetAfterTest(true);
        $this->setAdminUser();
        $CFG->noemailever = true;
        require_once($CFG->dirroot . '/mod/coursecertificate/lib.php');
        $PAGE->set_url(new \moodle_url('/local/bulkcertissue/issue.php'));
        $g = $this->getDataGenerator();
        $course = $g->create_course(['enablecompletion' => 1]);
        $other = $g->create_course(['enablecompletion' => 1]);
        $a = $g->create_user();
        $b = $g->create_user();
        $missing = $g->create_user();
        $zero = $g->create_user();
        $future = $g->create_user();
        $cg = $g->get_plugin_generator('tool_certificate');
        $tpl = $cg->create_template(['name' => 'Completion dates', 'shared' => 1]);
        $cg->create_page($tpl);
        $date = make_timestamp(2025, 6, 12, 14, 37, 19, 'UTC');
        foreach ([$a->id => $date, $b->id => $date + 86400, $zero->id => 0, $future->id => time() + 86400] as $id => $when) {
            $DB->insert_record('course_completions', (object)['course' => $course->id, 'userid' => $id,
                'timecompleted' => $when, 'timestarted' => $date - 86400]);
        }
        $DB->insert_record('course_completions', (object)['course' => $other->id, 'userid' => $missing->id,
            'timecompleted' => $date, 'timestarted' => $date - 86400]);
        $before = $DB->get_records('course_completions');
        $target = \local_bulkcertissue\local\target::resolve($course->id, 0, $tpl->get_id());
        $raw = implode("\n", [$a->username, $b->username, $missing->username, $zero->username,
            $future->username, 'unknown.completion.user', $a->username]);
        $preview = \local_bulkcertissue\local\completion_date::inspect($target, $raw, 'textarea', false);
        $this->assertSame(['issued', 'issued', 'completionmissing', 'completionmissing', 'completionmissing',
            'notfound', 'duplicateininput'], array_column($preview, 'status'));
        $this->assertEquals($date, $preview[0]['timestamp']);
        $this->assertEquals(0, $DB->count_records('local_bulkcertissue_batches'));
        $batch = manager::process_batch(get_admin()->id, $tpl->get_id(), 'textarea', $raw,
            false, false, time() + 86400, $course->id, 0, true);
        $this->assertEquals(2, $batch->issuedcount);
        $this->assertEquals(5, $batch->failedcount);
        $this->assertTrue(json_decode($batch->summaryjson)->usecompletiondate);
        $issue = $DB->get_record('tool_certificate_issues', ['userid' => $a->id], '*', MUST_EXIST);
        $this->assertEquals($date, $issue->timecreated);
        $this->assertEquals($date + 86400, $DB->get_field('tool_certificate_issues', 'timecreated', ['userid' => $b->id]));
        $pdf = $tpl->get_issue_file($issue)->get_content();
        $this->assertStringStartsWith('%PDF', $pdf);
        $DB->set_field('course_completions', 'timecompleted', null, ['course' => $course->id, 'userid' => $a->id]);
        $reuse = manager::process_batch(get_admin()->id, $tpl->get_id(), 'textarea', $a->username,
            false, false, 0, $course->id, 0, true);
        $this->assertEquals(1, $reuse->alreadyissuedcount);
        $this->assertEquals($issue, $DB->get_record('tool_certificate_issues', ['id' => $issue->id]));
        $this->assertSame($pdf, $tpl->get_issue_file($issue)->get_content());
        $skip = manager::process_batch(get_admin()->id, $tpl->get_id(), 'textarea', $a->username,
            false, true, 0, $course->id, 0, true);
        $this->assertEquals(1, $skip->failedcount);
        $DB->set_field('course_completions', 'timecompleted', $date, ['course' => $course->id, 'userid' => $a->id]);
        $activity = $g->create_module('coursecertificate', ['course' => $course->id, 'template' => $tpl->get_id(),
            'automaticsend' => 0, 'expirydatetype' => 2, 'expirydateoffset' => 3600]);
        $act = manager::process_batch(get_admin()->id, 0, 'textarea', $a->username,
            false, false, 0, $course->id, $activity->cmid, true);
        $this->assertEquals(1, $act->issuedcount);
        $native = $DB->get_record('tool_certificate_issues', ['userid' => $a->id, 'component' => 'mod_coursecertificate']);
        $this->assertEquals($date, $native->timecreated);
        $this->assertEquals($date + 3600, $native->expires);
        $fixed = time() + 100000;
        $DB->set_field('coursecertificate', 'expirydatetype', 1, ['id' => $activity->id]);
        $DB->set_field('coursecertificate', 'expirydateoffset', $fixed, ['id' => $activity->id]);
        $renewed = manager::process_batch(get_admin()->id, 0, 'textarea', $a->username,
            false, true, 0, $course->id, $activity->cmid, true);
        $this->assertEquals(1, $renewed->issuedcount);
        $latest = $DB->get_record('tool_certificate_issues', ['id' => array_values(manager::get_batch_items($renewed->id))[0]->issueid]);
        $this->assertEquals($fixed, $latest->expires);
        $this->assertTrue($DB->record_exists('tool_certificate_issues', ['id' => $native->id]));
        $this->assertEquals($before, $DB->get_records('course_completions'));
        $manual = manager::process_batch(get_admin()->id, $tpl->get_id(), 'textarea', $missing->username,
            false, false, $date - 3600, $course->id);
        $this->assertEquals(1, $manual->issuedcount);
        $this->assertEquals($date - 3600, $DB->get_field('tool_certificate_issues', 'timecreated', ['userid' => $missing->id]));
        $start = time();
        $actual = manager::process_batch(get_admin()->id, $tpl->get_id(), 'textarea', $zero->username,
            false, false, 0, $course->id);
        $this->assertEquals(1, $actual->issuedcount);
        $this->assertGreaterThanOrEqual($start, (int)$DB->get_field('tool_certificate_issues', 'timecreated', ['userid' => $zero->id]));
        $context = \context_system::instance();
        \local_bulkcertissue\privacy\provider::export_user_data(
            new \core_privacy\local\request\approved_contextlist($a, 'local_bulkcertissue', [$context->id]));
        $export = \core_privacy\local\request\writer::with_context($context)->get_data(
            [get_string('pluginname', 'local_bulkcertissue')]);
        $this->assertTrue($export->batchitemsastargetuser[0]->usecompletiondate);
        $this->assertEmpty($export->batchesasadmin);
        $this->assertSame(get_string('itemstatus_completionmissing', 'local_bulkcertissue'),
            manager::status_label('completionmissing'));
        $count = $DB->count_records('local_bulkcertissue_batches');
        try {
            manager::process_batch(get_admin()->id, $tpl->get_id(), 'textarea', $a->username,
                false, false, 0, 0, 0, true);
            $this->fail('Completion mode without course must be rejected before writes.');
        } catch (\moodle_exception $e) {
            $this->assertSame('completionneedscourse', $e->errorcode);
        }
        $this->assertEquals($count, $DB->count_records('local_bulkcertissue_batches'));
    }

    /** Issue, reuse and collect certificates without sending email. */
    public function test_issue_reuse_sources_and_downloads(): void {
        global $DB, $CFG, $PAGE;

        $this->resetAfterTest(true);
        $this->setAdminUser();
        $CFG->noemailever = true;
        require_once($CFG->dirroot . '/mod/coursecertificate/lib.php');
        $PAGE->set_url(new \moodle_url('/local/bulkcertissue/issue.php'));
        $admin = get_admin();
        $generator = $this->getDataGenerator();
        $user = $generator->create_user(['username' => 'bulk-ci-recipient', 'email' => 'recipient@example.invalid']);
        $course = $generator->create_course();
        $certificates = $generator->get_plugin_generator('tool_certificate');
        $template = $certificates->create_template(['name' => 'CI certificate', 'shared' => 1]);
        $page = $certificates->create_page($template);
        $certificates->create_element($page->get_id(), 'userfield', [
            'userfield' => 'fullname', 'font' => 'freesans', 'fontsize' => 14,
            'width' => 150, 'posx' => 20, 'posy' => 20,
        ]);
        $date = make_timestamp(2025, 1, 15, 0, 0, 0, 'UTC');

        $batch = manager::process_batch($admin->id, $template->get_id(), 'textarea',
            $user->username . "\nunknown.bulk.recipient", false, false, $date);
        $this->assertEquals(1, $batch->issuedcount);
        $this->assertEquals(1, $batch->failedcount);
        $items = manager::get_batch_items($batch->id);
        $this->assertCount(2, $items, 'The recipient join must retain unresolved usernames.');
        $item = array_values(array_filter($items, static fn($value) => !empty($value->issueid)))[0];
        $issue = $DB->get_record('tool_certificate_issues', ['id' => $item->issueid], '*', MUST_EXIST);
        $this->assertEquals($date, $issue->timecreated);
        $this->assertEmpty($issue->courseid);
        $file = manager::item_file($batch->id, $item->id);
        $this->assertStringStartsWith('%PDF', $file->get_content());
        [$rows, $total] = manager::get_batches(0, 10, $template->get_id(), $batch->status);
        $this->assertEquals(1, $total);
        $this->assertCount(1, $rows);

        $reused = manager::process_batch($admin->id, $template->get_id(), 'textarea', $user->username, false, false);
        $this->assertEquals(1, $reused->alreadyissuedcount);
        $this->assertEquals(0, $reused->issuedcount);
        $renewed = manager::process_batch($admin->id, $template->get_id(), 'textarea', $user->username, false, true);
        $this->assertEquals(1, $renewed->issuedcount);
        $this->assertTrue($DB->record_exists('tool_certificate_issues', ['id' => $issue->id]));

        $coursebatch = manager::process_batch($admin->id, $template->get_id(), 'textarea', $user->username,
            false, false, $date, $course->id);
        $this->assertEquals(1, $coursebatch->issuedcount);
        $activity = $generator->create_module('coursecertificate', [
            'course' => $course->id, 'template' => $template->get_id(), 'automaticsend' => 0,
        ]);
        $activitybatch = manager::process_batch($admin->id, $template->get_id(), 'textarea', $user->username,
            false, false, $date, $course->id, $activity->cmid);
        $this->assertEquals(1, $activitybatch->issuedcount);

        $files = manager::batch_files($batch, [$item->id]);
        $this->assertCount(1, $files);
        $archive = make_request_directory() . '/selected.zip';
        $packer = get_file_packer('application/zip');
        $this->assertTrue($packer->archive_to_pathname($files, $archive));
        $this->assertCount(1, $packer->list_files($archive));
        $contexts = \local_bulkcertissue\privacy\provider::get_contexts_for_userid($user->id)->get_contextids();
        $this->assertContains(\context_system::instance()->id, array_map('intval', $contexts));
        $this->assertEquals(0, $batch->emailsentcount);
        $this->assertEquals(0, $coursebatch->emailsentcount);
    }
}
