<?php
// This file is part of Moodle - http://moodle.org/


/**
 * Admin settings and navigation.
 *
 * @package     local_bulkcertissue
 * @copyright   2026 Andreas Giesen <andreas@108design.com>
 * @license 108design Software License; see LICENSE.md.
 */

defined('MOODLE_INTERNAL') || die();

$settingsparent = $ADMIN->locate('localplugins') ? 'localplugins' : 'root';
if ($ADMIN->locate('certificates')) {
    $settingsparent = 'certificates';
}

if ($settingsparent === 'certificates' && $ADMIN->locate('localplugins')) {
    $ADMIN->add('localplugins', new admin_externalpage(
        'local_bulkcertissue_link',
        get_string('pluginname', 'local_bulkcertissue'),
        new moodle_url('/local/bulkcertissue/issue.php'),
        'local/bulkcertissue:issue'
    ));
}

$ADMIN->add($settingsparent, new admin_category('local_bulkcertissue_category',
    get_string('pluginname', 'local_bulkcertissue')));
$ADMIN->add('local_bulkcertissue_category', new admin_externalpage(
    'local_bulkcertissue',
    get_string('issuecertificates', 'local_bulkcertissue'),
    new moodle_url('/local/bulkcertissue/issue.php'),
    'local/bulkcertissue:issue'
));
$ADMIN->add('local_bulkcertissue_category', new admin_externalpage(
    'local_bulkcertissue_batches',
    get_string('viewbatches', 'local_bulkcertissue'),
    new moodle_url('/local/bulkcertissue/batches.php'),
    'local/bulkcertissue:manage'
));
