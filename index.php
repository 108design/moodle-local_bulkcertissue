<?php
// This file is part of Moodle - http://moodle.org/


/**
 * Entry page for local_bulkcertissue.
 *
 * @package     local_bulkcertissue
 * @copyright   2026 Andreas Giesen <andreas@108design.com>
 * @license 108design Software License; see LICENSE.md.
 */

require('../../config.php');

require_login();
require_capability('local/bulkcertissue:manage', context_system::instance());

redirect(new moodle_url('/local/bulkcertissue/batches.php'));
