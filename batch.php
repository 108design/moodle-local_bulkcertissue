<?php
// This file is part of Moodle - http://moodle.org/

/**
 * Batch detail page.
 *
 * @package local_bulkcertissue
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license 108design Software License; see LICENSE.md.
 */

require('../../config.php');
require_once($CFG->libdir . '/adminlib.php');

use local_bulkcertissue\local\manager;
use local_bulkcertissue\local\context_help;
use local_bulkcertissue\form\batch_form;

$systemcontext = context_system::instance();
require_login();
require_capability('local/bulkcertissue:manage', $systemcontext);
$candownload = has_capability('local/bulkcertissue:download', $systemcontext);
$batchid = required_param('id', PARAM_INT);
$batch = manager::get_batch($batchid);
$items = manager::get_batch_items($batchid);
$scope = json_decode($batch->summaryjson ?? '{}', true) ?: [];

$pageurl = new moodle_url('/local/bulkcertissue/batch.php', ['id' => $batchid]);
admin_externalpage_setup('local_bulkcertissue_batches', '', null, $pageurl);
$PAGE->add_body_class('local-bulkcertissue-page');
$PAGE->add_body_class('local-bulkcertissue-page-batch');
$PAGE->set_title(get_string('batchdetails', 'local_bulkcertissue'));
$PAGE->set_heading(get_string('batchdetails', 'local_bulkcertissue') . ' #' . $batchid);
$PAGE->navbar->add(get_string('batchdetails', 'local_bulkcertissue'));
$PAGE->requires->css(new moodle_url('/local/bulkcertissue/styles/batches.css', [
    'rev' => get_config('local_bulkcertissue', 'version'),
]));
context_help::prepare('local/bulkcertissue:manage');

$messages = [];
foreach ($items as $item) {
    $message = trim((string)$item->message);
    if ($message !== '' && $message !== manager::status_label((string)$item->status)) {
        $messages[$item->id] = s($message);
    }
}
$hascertificates = (bool)array_filter($items, static fn($item) => !empty($item->issueid));
$table = new html_table();
$table->attributes['class'] = 'generaltable w-100 table-sm local-bulkcertissue-items';
if ($candownload && $hascertificates) {
    $table->attributes['class'] .= ' local-bulkcertissue-items-selectable';
}
if ($hascertificates) {
    $table->attributes['class'] .= ' local-bulkcertissue-items-with-actions';
}
$table->head = [];
if ($candownload && $hascertificates) {
    $table->head[] = $OUTPUT->render(new \core\output\checkbox_toggleall('bulkcertissue-items', true, [
        'id' => 'bulkcertissue-select-all', 'name' => 'selectall', 'label' => get_string('selectall'),
        'labelclasses' => 'accesshide',
    ]));
}
$table->head[] = get_string('recipient', 'local_bulkcertissue');
$table->head[] = get_string('username', 'local_bulkcertissue');
$table->head[] = get_string('status', 'local_bulkcertissue');
if ($messages) {
    $table->head[] = get_string('message', 'local_bulkcertissue');
}
if ($hascertificates) {
    $table->head[] = get_string('actions', 'local_bulkcertissue');
}

foreach ($items as $item) {
    $row = [];
    if ($candownload && $hascertificates) {
        $row[] = empty($item->issueid) ? '' : $OUTPUT->render(new \core\output\checkbox_toggleall(
            'bulkcertissue-items', false, [
                'id' => 'bulkcertissue-item-' . $item->id, 'name' => 'itemids[]', 'value' => $item->id,
                'label' => get_string('selectcertificate', 'local_bulkcertissue', $item->username),
                'labelclasses' => 'accesshide',
            ]));
    }
    $recipient = '';
    $username = s((string)$item->username);
    if (!empty($item->targetuserid)) {
        if ($item->resolvedusername !== $item->username) {
            $username .= ' → ' . s((string)$item->resolvedusername);
        }
        $recipient = s(fullname($item));
    }
    $row[] = html_writer::span($recipient, 'text-nowrap');
    $row[] = html_writer::span($username, 'text-nowrap');
    $row[] = html_writer::span(manager::status_label((string)$item->status), 'text-nowrap');
    if ($messages) {
        $row[] = $messages[$item->id] ?? '';
    }
    $actions = '';
    if (!empty($item->issueid)) {
        if ($candownload) {
            $pdfurl = new moodle_url('/local/bulkcertissue/download.php',
                ['batchid' => $batchid, 'itemid' => $item->id, 'sesskey' => sesskey()]);
            $actions .= $OUTPUT->action_icon($pdfurl,
                new pix_icon('t/download', get_string('downloadpdf', 'local_bulkcertissue')));
        }
        if (!empty($item->issuecode)) {
            $viewurl = new moodle_url('/admin/tool/certificate/view.php', ['code' => $item->issuecode]);
            $actions .= $OUTPUT->action_icon($viewurl, new pix_icon('t/preview', get_string('view')), null,
                ['target' => '_blank', 'rel' => 'noopener noreferrer']);
        }
    }
    if ($hascertificates) {
        $row[] = html_writer::div($actions, 'local-bulkcertissue-row-actions');
    }
    $table->data[] = $row;
}
$itemhtml = $items ? html_writer::div(html_writer::table($table), 'table-responsive')
    : $OUTPUT->notification(get_string('nobatchitems', 'local_bulkcertissue'), 'info');

$counts = [
    'inputcount' => $batch->totalinputcount, 'resolvedcount' => $batch->resolvedcount,
    'issuedcount' => $batch->issuedcount, 'alreadyissuedcount' => $batch->alreadyissuedcount,
    'failedcount' => $batch->failedcount, 'emailsentcount' => $batch->emailsentcount,
];
if (!empty($scope['emailfailed'])) {
    $counts['emailfailedcount'] = $scope['emailfailed'];
}
$detailhtml = html_writer::start_tag('dl', ['class' => 'row mb-0']);
foreach ($counts as $label => $value) {
    $valueclass = 'mb-0';
    if ($value > 0) {
        if (in_array($label, ['issuedcount', 'alreadyissuedcount', 'emailsentcount'], true)) {
            $valueclass .= ' text-success';
        } else if (in_array($label, ['failedcount', 'emailfailedcount'], true)) {
            $valueclass .= ' text-danger';
        }
    }
    $detailhtml .= html_writer::div(html_writer::tag('dt', get_string($label, 'local_bulkcertissue'),
        ['class' => 'small text-muted']) . html_writer::tag('dd', (int)$value, ['class' => $valueclass]),
        'col-6 col-md-4 col-xl-2 mb-3');
}
$detailhtml .= html_writer::end_tag('dl') . html_writer::empty_tag('hr', ['class' => 'my-3']);
$issuer = \core_user::get_user((int)$batch->userid);
$details = [
    [get_string('date', 'local_bulkcertissue'), userdate($batch->timecreated)],
    [get_string('adminuser', 'local_bulkcertissue'), $issuer ? s(fullname($issuer)) : get_string('unknown')],
    [get_string('issuedate', 'local_bulkcertissue'), !empty($scope['usecompletiondate'])
        ? get_string('usecompletiondate', 'local_bulkcertissue') : (empty($scope['issuedate'])
        ? get_string('issuedate_actual', 'local_bulkcertissue')
        : userdate($scope['issuedate'], get_string('strftimedate', 'langconfig'), $scope['issuedatezone'] ?? 99))],
];
if (isset($scope['component'])) {
    $details[] = [get_string('course'), !empty($scope['courseid'])
        ? s($scope['coursename'] ?? (string)$scope['courseid']) : get_string('nocourse', 'local_bulkcertissue')];
    $details[] = [get_string('template', 'local_bulkcertissue'), s($scope['templatename'] ?? '')];
    $details[] = [get_string('targetmode', 'local_bulkcertissue'), empty($scope['cmid'])
        ? get_string('targetmode_template', 'local_bulkcertissue') : s($scope['activityname'] ?? '')];
}
$detailhtml .= html_writer::start_tag('dl', ['class' => 'row mb-0']);
foreach ($details as [$label, $value]) {
    $detailhtml .= html_writer::div(html_writer::tag('dt', $label, ['class' => 'small text-muted'])
        . html_writer::tag('dd', $value, ['class' => 'mb-0']), 'col-12 col-md-6 mb-3');
}
if (isset($scope['component'])) {
    $detailhtml .= html_writer::div(html_writer::tag('dt', get_string('delivery', 'local_bulkcertissue'),
        ['class' => 'small text-muted']) . html_writer::tag('dd', get_string(
            empty($batch->sendemail) ? 'silentdelivery' : 'optionaldelivery', 'local_bulkcertissue'),
            ['class' => 'mb-0']), 'col-12 mb-3');
}
$detailhtml .= html_writer::end_tag('dl');
$form = new batch_form(new moodle_url('/local/bulkcertissue/download.php'), [
    'batchid' => $batchid, 'items' => $itemhtml, 'details' => $detailhtml,
    'candownload' => $candownload, 'hascertificates' => $hascertificates,
    'help' => context_help::icon('results'),
]);

echo $OUTPUT->header();
$tabs = [];
foreach (['issue.php' => 'issuecertificates', 'batches.php' => 'viewbatches'] as $path => $label) {
    $attributes = ['class' => 'nav-link'];
    if ($path === 'batches.php') {
        $attributes += ['aria-current' => 'page'];
        $attributes['class'] .= ' active';
    }
    $tabs[] = html_writer::tag('li', html_writer::link(new moodle_url('/local/bulkcertissue/' . $path),
        get_string($label, 'local_bulkcertissue'), $attributes), ['class' => 'nav-item']);
}
echo html_writer::tag('ul', implode('', $tabs), ['class' => 'nav nav-tabs mb-3 local-bulkcertissue-tabs']);
$statusclass = $batch->status === manager::STATUS_COMPLETEDWITHERRORS ? 'bg-warning text-dark' : 'bg-success text-white';
echo html_writer::div(html_writer::tag('strong', get_string('status', 'local_bulkcertissue') . ': ')
    . html_writer::span(manager::status_label((string)$batch->status), 'badge ' . $statusclass), 'mb-4');
$form->display();
echo context_help::render();
echo $OUTPUT->footer();
