<?php
// This file is part of Moodle - http://moodle.org/


/**
 * Local plugin callbacks.
 *
 * @package     local_bulkcertissue
 * @copyright   2026 Andreas Giesen <andreas@108design.com>
 * @license 108design Software License; see LICENSE.md.
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Extend global navigation for delegated non-admin users.
 *
 * @param global_navigation $navigation
 */
function local_bulkcertissue_extend_navigation(global_navigation $navigation): void {
    global $PAGE;
    if (!isloggedin() || isguestuser()) {
        return;
    }

    $systemcontext = context_system::instance();
    if (has_capability('moodle/site:configview', $systemcontext)
            || str_starts_with($PAGE->url->get_path(), '/local/bulkcertissue/')
            || !has_capability('local/bulkcertissue:manage', $systemcontext)) {
        return;
    }

    $url = new moodle_url('/local/bulkcertissue/issue.php');
    $navigation->add(
        get_string('pluginname', 'local_bulkcertissue'),
        $url,
        navigation_node::TYPE_CUSTOM,
        null,
        'local_bulkcertissue'
    );
}

/**
 * Page-specific contextual help in the native Topnav.
 * @param renderer_base $renderer Core renderer
 * @return string
 */
function local_bulkcertissue_render_navbar_output(\renderer_base $renderer): string {
    return \local_bulkcertissue\local\context_help::navbar($renderer);
}
