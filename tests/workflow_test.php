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
