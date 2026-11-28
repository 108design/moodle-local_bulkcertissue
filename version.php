<?php
// This file is part of Moodle - http://moodle.org/

/**
 * Plugin version details.
 *
 * @package     local_bulkcertissue
 * @copyright   2026 Andreas Giesen <andreas@108design.com>
 * @license 108design Software License; see LICENSE.md.
 */

defined('MOODLE_INTERNAL') || die();
global $CFG;

$plugin->component = 'local_bulkcertissue';
$plugin->version = 2026112801;
$plugin->requires = 2024100700.00; // Moodle 4.5.
$plugin->maturity = MATURITY_STABLE;
$plugin->release = '1.3.0';
$plugin->supported = [405, 503];

$certificateversion = $CFG->version >= 2025041400 ? 2026111000 : 2025031804;
$plugin->dependencies = ['tool_certificate' => $certificateversion, 'mod_coursecertificate' => $certificateversion];
