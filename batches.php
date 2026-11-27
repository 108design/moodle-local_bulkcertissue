<?php
// This file is part of Moodle - http://moodle.org/


/**
 * Batches list page.
 *
 * @package     local_bulkcertissue
 * @copyright   2026 Andreas Giesen <andreas@108design.com>
 * @license 108design Software License; see LICENSE.md.
 */

require('../../config.php');
require_once($CFG->libdir . '/adminlib.php');

use local_bulkcertissue\local\manager;

$systemcontext = context_system::instance();

require_login();
require_capability('local/bulkcertissue:manage', $systemcontext);
$candownload = has_capability('local/bulkcertissue:download', $systemcontext);

$page = optional_param('page', 0, PARAM_INT);
$perpage = optional_param('perpage', 50, PARAM_INT);
$templateid = optional_param('templateid', 0, PARAM_INT);
$status = optional_param('status', '', PARAM_ALPHANUMEXT);

$urlparams = [
    'page' => $page,
    'perpage' => $perpage,
    'templateid' => $templateid,
    'status' => $status,
];
$pageurl = new moodle_url('/local/bulkcertissue/batches.php', $urlparams);

admin_externalpage_setup('local_bulkcertissue_batches', '', null, $pageurl);
$PAGE->add_body_class('local-bulkcertissue-page');
$PAGE->add_body_class('local-bulkcertissue-page-batches');
$PAGE->set_title(get_string('batches', 'local_bulkcertissue'));
$PAGE->set_heading(get_string('batches', 'local_bulkcertissue'));
$PAGE->requires->css(new moodle_url('/local/bulkcertissue/styles/batches.css', ['rev' => 2026112702]));
\local_bulkcertissue\local\context_help::prepare('local/bulkcertissue:manage');

$templates = [0 => get_string('all')] + manager::get_visible_templates();
$statusoptions = [
    '' => get_string('all'),
    manager::STATUS_COMPLETED => manager::status_label(manager::STATUS_COMPLETED),
    manager::STATUS_COMPLETEDWITHERRORS => manager::status_label(manager::STATUS_COMPLETEDWITHERRORS),
];

[$batches, $total] = manager::get_batches($page, $perpage, $templateid, $status);

echo $OUTPUT->header();
$tabs = [];
$tabs[] = html_writer::tag('li', html_writer::link(
    new moodle_url('/local/bulkcertissue/issue.php'),
    get_string('issuecertificates', 'local_bulkcertissue'),
    ['class' => 'nav-link']
), ['class' => 'nav-item']);
$tabs[] = html_writer::tag('li', html_writer::link(
    new moodle_url('/local/bulkcertissue/batches.php'),
    get_string('viewbatches', 'local_bulkcertissue'),
    ['class' => 'nav-link active', 'aria-current' => 'page']
), ['class' => 'nav-item']);
echo html_writer::tag('ul', implode('', $tabs), ['class' => 'nav nav-tabs mb-3 local-bulkcertissue-tabs']);

echo html_writer::start_tag('form', [
    'method' => 'get',
    'action' => (new moodle_url('/local/bulkcertissue/batches.php'))->out(false),
    'class' => 'local-bulkcertissue-filters d-flex flex-wrap align-items-end mb-3',
]);
echo html_writer::start_div('local-bulkcertissue-filter-field d-flex flex-column');
echo html_writer::tag('label', get_string('template', 'local_bulkcertissue'), ['for' => 'bulkcertissue-template-filter', 'class' => 'small mb-1']);
echo html_writer::select($templates, 'templateid', $templateid, false, ['id' => 'bulkcertissue-template-filter']);
echo html_writer::end_div();
echo html_writer::start_div('local-bulkcertissue-filter-field d-flex flex-column');
echo html_writer::tag('label', get_string('status', 'local_bulkcertissue'), ['for' => 'bulkcertissue-status-filter', 'class' => 'small mb-1']);
echo html_writer::select($statusoptions, 'status', $status, false, ['id' => 'bulkcertissue-status-filter']);
echo html_writer::end_div();
echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'perpage', 'value' => $perpage]);
echo html_writer::start_div('local-bulkcertissue-filter-actions d-flex align-items-center');
echo html_writer::empty_tag('input', ['type' => 'submit', 'class' => 'btn btn-secondary', 'value' => get_string('filter')]);
echo \local_bulkcertissue\local\context_help::icon('results');
echo html_writer::end_div();
echo html_writer::end_tag('form');

if (!$batches) {
    echo $OUTPUT->notification(get_string('nobatches', 'local_bulkcertissue'), 'info');
    echo \local_bulkcertissue\local\context_help::render();
    echo $OUTPUT->footer();
    exit;
}

$table = new html_table();
$table->head = [
    get_string('batchid', 'local_bulkcertissue'),
    get_string('date', 'local_bulkcertissue'),
    get_string('adminuser', 'local_bulkcertissue'),
    get_string('template', 'local_bulkcertissue'),
    get_string('inputcount', 'local_bulkcertissue'),
    get_string('resolvedcount', 'local_bulkcertissue'),
    get_string('issuedcount', 'local_bulkcertissue'),
    get_string('alreadyissuedcount', 'local_bulkcertissue'),
    get_string('failedcount', 'local_bulkcertissue'),
    get_string('emailsentcount', 'local_bulkcertissue'),
    get_string('status', 'local_bulkcertissue'),
    get_string('actions', 'local_bulkcertissue'),
];
$table->data = [];

foreach ($batches as $batch) {
    $viewurl = new moodle_url('/local/bulkcertissue/batch.php', ['id' => $batch->id]);
    $zipurl = new moodle_url('/local/bulkcertissue/download.php', ['batchid' => $batch->id, 'sesskey' => sesskey()]);
    $actions = html_writer::link($viewurl, get_string('viewbatch', 'local_bulkcertissue'));
    if ($candownload) {
        $actions .= html_writer::empty_tag('br');
        $actions .= html_writer::link($zipurl, get_string('downloadzip', 'local_bulkcertissue'));
    }

    $table->data[] = [
        $batch->id,
        userdate($batch->timecreated),
        fullname($batch),
        s($templates[$batch->templateid] ?? (string)$batch->templateid),
        (int)$batch->totalinputcount,
        (int)$batch->resolvedcount,
        (int)$batch->issuedcount,
        (int)$batch->alreadyissuedcount,
        (int)$batch->failedcount,
        (int)$batch->emailsentcount,
        manager::status_label((string)$batch->status),
        $actions,
    ];
}

echo html_writer::table($table);

$baseurl = new moodle_url('/local/bulkcertissue/batches.php', [
    'templateid' => $templateid,
    'status' => $status,
    'perpage' => $perpage,
]);
echo $OUTPUT->paging_bar($total, $page, $perpage, $baseurl);

echo \local_bulkcertissue\local\context_help::render();
echo $OUTPUT->footer();
