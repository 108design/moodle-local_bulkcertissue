<?php
// This file is part of Moodle - http://moodle.org/


/**
 * Upgrade script for local_bulkcertissue.
 *
 * @package     local_bulkcertissue
 * @copyright   2026 Andreas Giesen <andreas@108design.com>
 * @license 108design Software License; see LICENSE.md.
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Execute plugin upgrades.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_local_bulkcertissue_upgrade(int $oldversion): bool {
    return true;
}
