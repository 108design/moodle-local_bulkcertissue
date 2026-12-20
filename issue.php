<?php
// This file is part of Moodle - http://moodle.org/


/**
 * Main issue workflow page.
 *
 * @package     local_bulkcertissue
 * @copyright   2026 Andreas Giesen <andreas@108design.com>
 * @license 108design Software License; see LICENSE.md.
 */

require('../../config.php');
require_once($CFG->libdir . '/adminlib.php');

require_once($CFG->dirroot . '/local/bulkcertissue/classes/form/issue_form.php');

use local_bulkcertissue\form\issue_form;
use local_bulkcertissue\local\manager;

$systemcontext = context_system::instance();

require_login();
require_capability('local/bulkcertissue:issue', $systemcontext);

$pageurl = new moodle_url('/local/bulkcertissue/issue.php');
admin_externalpage_setup('local_bulkcertissue', '', null, $pageurl);
$PAGE->add_body_class('local-bulkcertissue-page');
$PAGE->add_body_class('local-bulkcertissue-page-issue');
$PAGE->set_title(get_string('issuecertificates', 'local_bulkcertissue'));
$PAGE->set_heading(get_string('pluginname', 'local_bulkcertissue'));
$PAGE->requires->css(new moodle_url('/local/bulkcertissue/styles/issue.css'));

\local_bulkcertissue\local\context_help::prepare();

$templates = manager::get_visible_templates();
if (empty($templates)) {
    echo $OUTPUT->header();
    echo $OUTPUT->notification(get_string('notemplates', 'local_bulkcertissue'), 'warning');
    echo \local_bulkcertissue\local\context_help::render();
    echo $OUTPUT->footer();
    exit;
}

$courseid = optional_param('courseid', 0, PARAM_INT);
$activities = [];
if ($courseid) {
    try {
        $activities = \local_bulkcertissue\local\target::activities($courseid);
    } catch (moodle_exception $error) {
        // Form validation reports invalid/inaccessible course selections without exposing course data.
        $activities = [];
    }
}
$form = new issue_form($pageurl, ['templates' => $templates, 'activities' => $activities]);
$completionrows = null;
$checkrows = null;
$checkerror = '';
if (optional_param('checktemplate', false, PARAM_BOOL) && $form->is_submitted()) {
    require_sesskey();
    $submitted = $form->get_submitted_data();
    try {
        if (($submitted->targetmode ?? '') === 'activity' && empty($submitted->cmid)) {
            throw new moodle_exception('invalidtarget', 'local_bulkcertissue');
        }
        $target = \local_bulkcertissue\local\target::resolve((int)($submitted->courseid ?? 0),
            ($submitted->targetmode ?? '') === 'activity' ? (int)($submitted->cmid ?? 0) : 0,
            ($submitted->targetmode ?? '') === 'template' ? (int)($submitted->templateid ?? 0) : 0);
        $checkrows = \local_bulkcertissue\local\preflight::inspect($target);
    } catch (moodle_exception $error) {
        $checkerror = get_string('invalidtarget', 'local_bulkcertissue');
    }
}

if ($form->is_cancelled()) {
    redirect(new moodle_url('/local/bulkcertissue/batches.php'));
}

if ($data = $form->get_data()) {
    $rawinput = '';
    if ($data->inputmethod === 'csv') {
        $rawinput = (string)$form->get_file_content('csvfile');
    } else {
        $rawinput = (string)$data->usernames;
    }

    if (trim($rawinput) === '') {
        throw new moodle_exception('invalidinput', 'local_bulkcertissue');
    }

    $reviewed = true;
    if (!empty($data->usecompletiondate)) {
        $target = \local_bulkcertissue\local\target::resolve((int)$data->courseid,
            $data->targetmode === 'activity' ? (int)$data->cmid : 0,
            $data->targetmode === 'template' ? (int)$data->templateid : 0);
        $completionrows = \local_bulkcertissue\local\completion_date::inspect($target, $rawinput,
            $data->inputmethod, !empty($data->reissue));
        // Bind the preview to the current source, recipients, options and stored dates.
        $review = hash('sha256', json_encode([$completionrows, $target->course->id, $target->cmid,
            $target->template->get_id(), $data->inputmethod, !empty($data->reissue), !empty($data->sendemail)]));
        $reviewed = hash_equals($review, (string)($data->completionreview ?? ''));
        $form->set_completion_review($review);
    }
    if ($reviewed) {
        $batch = manager::process_batch(
            (int)$USER->id,
            $data->targetmode === 'template' ? (int)$data->templateid : 0,
            (string)$data->inputmethod,
            $rawinput,
            !empty($data->sendemail),
            !empty($data->reissue),
            (int)($data->issuedate ?? 0),
            (int)$data->courseid,
            $data->targetmode === 'activity' ? (int)$data->cmid : 0,
            !empty($data->usecompletiondate)
        );

        redirect(
            new moodle_url('/local/bulkcertissue/batch.php', ['id' => $batch->id]),
            get_string('resultsummary', 'local_bulkcertissue'),
            null,
            \core\output\notification::NOTIFY_SUCCESS
        );
    }
}

echo $OUTPUT->header();
$tabs = [];
$tabs[] = html_writer::tag('li', html_writer::link(
    new moodle_url('/local/bulkcertissue/issue.php'),
    get_string('issuecertificates', 'local_bulkcertissue'),
    ['class' => 'nav-link active', 'aria-current' => 'page']
), ['class' => 'nav-item']);
$tabs[] = html_writer::tag('li', html_writer::link(
    new moodle_url('/local/bulkcertissue/batches.php'),
    get_string('viewbatches', 'local_bulkcertissue'),
    ['class' => 'nav-link']
), ['class' => 'nav-item']);
echo html_writer::tag('ul', implode('', $tabs), ['class' => 'nav nav-tabs mb-3 local-bulkcertissue-tabs']);

if ($checkerror !== '' || $checkrows !== null) {
    echo html_writer::start_div('local-bulkcertissue-preflight mb-4');
}
if ($checkerror !== '') {
    echo $OUTPUT->notification($checkerror, 'warning');
} else if ($checkrows !== null) {
    echo $OUTPUT->heading(get_string('preflighttitle', 'local_bulkcertissue'), 2);
    $missing = array_filter($checkrows, static fn($row) => !$row['present']);
    echo $OUTPUT->notification(get_string($missing ? 'preflightblocked' : 'preflightready', 'local_bulkcertissue'),
        $missing ? 'warning' : 'success');
    if ($checkrows) {
        $table = new html_table();
        $table->head = [get_string('coursefield', 'local_bulkcertissue'), get_string('status', 'local_bulkcertissue')];
        $table->data = [];
        foreach ($checkrows as $row) {
            $table->data[] = [s(strip_tags($row['label'])) . ' (' . s($row['shortname']) . ')',
                get_string('preflight_' . $row['reason'], 'local_bulkcertissue')];
        }
        echo html_writer::table($table);
    }
}
if ($checkerror !== '' || $checkrows !== null) {
    echo html_writer::end_div();
}
if ($completionrows !== null) {
    echo $OUTPUT->heading(get_string('completionpreview', 'local_bulkcertissue'), 2);
    echo $OUTPUT->notification(get_string('completionpreview_help', 'local_bulkcertissue'), 'warning', false);
    $table = new html_table();
    $table->head = [get_string('username'), get_string('status', 'local_bulkcertissue'),
        get_string('issuedate', 'local_bulkcertissue')];
    foreach ($completionrows as $row) {
        $table->data[] = [s($row['username']), get_string($row['status'] === 'issued' ? 'completionready' :
            'itemstatus_' . $row['status'], 'local_bulkcertissue'),
            $row['timestamp'] ? userdate($row['timestamp']) : ''];
    }
    echo html_writer::div(html_writer::table($table), 'table-responsive');
}
$form->display();
echo \local_bulkcertissue\local\context_help::render();
echo $OUTPUT->footer();
