<?php
// This file is part of Moodle - https://moodle.org/

/**
 * Administration product identity hooks.
 *
 * @package local_bulkcertissue
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license 108design Software License; see LICENSE.md.
 */
defined('MOODLE_INTERNAL') || die();

$callbacks = [
    [
        'hook' => \core\hook\output\before_standard_head_html_generation::class,
        'callback' => [\local_bulkcertissue\local\admin_branding::class, 'head'],
    ],
];
