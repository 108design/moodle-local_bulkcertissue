<?php
// This file is part of Moodle - http://moodle.org/


/**
 * Batch detail page.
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

$batchid = required_param('id', PARAM_INT);
$batch = manager::get_batch($batchid);
$items = manager::get_batch_items($batchid);

$pageurl = new moodle_url('/local/bulkcertissue/batch.php', ['id' => $batchid]);
admin_externalpage_setup('local_bulkcertissue_batches', '', null, $pageurl);
$PAGE->add_body_class('local-bulkcertissue-page');
$PAGE->add_body_class('local-bulkcertissue-page-batch');
$PAGE->set_title(get_string('batchdetails', 'local_bulkcertissue'));
$PAGE->set_heading(get_string('batchdetails', 'local_bulkcertissue') . ' #' . $batchid);
$PAGE->navbar->add(get_string('batchdetails', 'local_bulkcertissue'));
\local_bulkcertissue\local\context_help::prepare('local/bulkcertissue:manage');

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

$summarytable = new html_table();
$scope = json_decode($batch->summaryjson ?? '{}', true) ?: [];
$summarytable->data = [
    [get_string('date', 'local_bulkcertissue'), userdate($batch->timecreated)],
    [get_string('issuedate', 'local_bulkcertissue'), empty($scope['issuedate'])
        ? get_string('issuedate_actual', 'local_bulkcertissue')
        : userdate($scope['issuedate'], get_string('strftimedate', 'langconfig'), $scope['issuedatezone'] ?? 99)],
    [get_string('inputcount', 'local_bulkcertissue'), (int)$batch->totalinputcount],
    [get_string('resolvedcount', 'local_bulkcertissue'), (int)$batch->resolvedcount],
    [get_string('issuedcount', 'local_bulkcertissue'), (int)$batch->issuedcount],
    [get_string('alreadyissuedcount', 'local_bulkcertissue'), (int)$batch->alreadyissuedcount],
    [get_string('failedcount', 'local_bulkcertissue'), (int)$batch->failedcount],
    [get_string('emailsentcount', 'local_bulkcertissue'), (int)$batch->emailsentcount],
    [get_string('status', 'local_bulkcertissue'), manager::status_label((string)$batch->status)],
];
if (isset($scope['component'])) {
    $summarytable->data[] = [get_string('course'), !empty($scope['courseid']) ?
        s($scope['coursename'] ?? (string)$scope['courseid']) : get_string('nocourse', 'local_bulkcertissue')];
    $summarytable->data[] = [get_string('template', 'local_bulkcertissue'), s($scope['templatename'] ?? '')];
    $summarytable->data[] = [get_string('targetmode', 'local_bulkcertissue'), empty($scope['cmid'])
        ? get_string('targetmode_template', 'local_bulkcertissue') : s($scope['activityname'] ?? '')];
    $summarytable->data[] = [get_string('delivery', 'local_bulkcertissue'), get_string(
        empty($batch->sendemail) ? 'silentdelivery' : 'optionaldelivery', 'local_bulkcertissue')];
    if (!empty($scope['emailfailed'])) {
        $summarytable->data[] = [get_string('emailfailedcount', 'local_bulkcertissue'), (int)$scope['emailfailed']];
    }
}
echo html_writer::table($summarytable);

$downloadallurl = new moodle_url('/local/bulkcertissue/download.php', ['batchid' => $batchid, 'sesskey' => sesskey()]);
if ($candownload) {
    echo html_writer::link($downloadallurl, get_string('downloadallzip', 'local_bulkcertissue'), ['class' => 'btn btn-secondary mb-3']);
}

if (!$items) {
    echo $OUTPUT->notification(get_string('nobatchitems', 'local_bulkcertissue'), 'info');
    echo \local_bulkcertissue\local\context_help::render();
    echo $OUTPUT->footer();
    exit;
}

if ($candownload) {
    echo html_writer::start_tag('form', [
        'method' => 'post',
        'action' => (new moodle_url('/local/bulkcertissue/download.php'))->out(false),
    ]);
    echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'batchid', 'value' => $batchid]);
    echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
}

$table = new html_table();
$table->head = [
    get_string('select', 'local_bulkcertissue'),
    get_string('username', 'local_bulkcertissue'),
    get_string('resolveduser', 'local_bulkcertissue'),
    get_string('status', 'local_bulkcertissue'),
    get_string('message', 'local_bulkcertissue'),
    get_string('issue', 'local_bulkcertissue'),
    get_string('actions', 'local_bulkcertissue'),
];
$table->data = [];

foreach ($items as $item) {
    $checkbox = '';
    $issuecol = '';
    $actions = '';

    if (!empty($item->issueid)) {
        if ($candownload) {
            $checkbox = html_writer::checkbox('itemids[]', $item->id, false, '', ['class' => 'bulkcertissue-item',
                'aria-label' => get_string('selectcertificate', 'local_bulkcertissue', $item->username)]);
            $pdfurl = new moodle_url('/local/bulkcertissue/download.php',
                ['batchid' => $batchid, 'itemid' => $item->id, 'sesskey' => sesskey()]);
            $actions = html_writer::link($pdfurl, get_string('downloadpdf', 'local_bulkcertissue')) . ' ';
        }
        $issuecol = '#' . (int)$item->issueid;
        if (!empty($item->issuecode)) {
            $viewurl = new moodle_url('/admin/tool/certificate/view.php', ['code' => $item->issuecode]);
            $actions .= html_writer::link($viewurl, get_string('view'), [
                'target' => '_blank',
                'rel' => 'noopener noreferrer',
            ]);
        }
    }

    $resolved = '';
    if (!empty($item->targetuserid)) {
        $resolved = fullname($item) . ' (' . s((string)$item->resolvedusername) . ')';
    }

    $table->data[] = [
        $checkbox,
        s((string)$item->username),
        $resolved,
        manager::status_label((string)$item->status),
        s((string)$item->message),
        $issuecol,
        $actions,
    ];
}

echo html_writer::table($table);

if ($candownload) {
    echo html_writer::empty_tag('input', [
        'type' => 'submit',
        'class' => 'btn btn-primary',
        'value' => get_string('downloadselectedzip', 'local_bulkcertissue'),
    ]);
    echo html_writer::end_tag('form');
}

echo \local_bulkcertissue\local\context_help::render();
echo $OUTPUT->footer();
