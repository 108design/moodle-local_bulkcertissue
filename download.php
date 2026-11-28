<?php
// This file is part of Moodle - http://moodle.org/


/**
 * ZIP download endpoint for issued certificate PDFs.
 *
 * @package     local_bulkcertissue
 * @copyright   2026 Andreas Giesen <andreas@108design.com>
 * @license 108design Software License; see LICENSE.md.
 */

require('../../config.php');

use local_bulkcertissue\local\manager;

$systemcontext = context_system::instance();

require_login();
require_capability('local/bulkcertissue:download', $systemcontext);
require_sesskey();

$batchid = required_param('batchid', PARAM_INT);
$itemids = optional_param_array('itemids', [], PARAM_INT);

$batch = manager::get_batch($batchid);
if (optional_param('downloadselected', false, PARAM_BOOL) && !$itemids) {
    redirect(new moodle_url('/local/bulkcertissue/batch.php', ['id' => $batchid]),
        get_string('selectcertificatesfirst', 'local_bulkcertissue'), null, \core\output\notification::NOTIFY_WARNING);
}
$itemid = optional_param('itemid', 0, PARAM_INT);
if ($itemid) {
    $file = manager::item_file($batchid, $itemid);
    send_stored_file($file, 0, 0, true);
    exit;
}
manager::stream_batch_zip($batch, $itemids);
