<?php
/**
 * @package local_bulkcertissue
 * @copyright 2026 Andreas Giesen
 * @license 108design Software License; see LICENSE.md.
 */
// This file is part of Moodle - http://moodle.org/

namespace local_bulkcertissue\local;

defined('MOODLE_INTERNAL') || die();

/**
 * Resolves and authorises a course, activity and template at the server boundary.
 * @package local_bulkcertissue
 * @copyright 2026 Andreas Giesen
 * @license 108design Software License; see LICENSE.md.
 */
final class target {
    /**
     * Authorise course access before reading activities or course fields.
     * @param int $courseid Course ID
     * @return \stdClass Course record
     */
    public static function course(int $courseid): \stdClass {
        require_capability('local/bulkcertissue:issue', \context_system::instance());
        if ($courseid <= SITEID) {
            throw new \moodle_exception('invalidcourse', 'local_bulkcertissue');
        }
        $course = get_course($courseid);
        $context = \context_course::instance($courseid);
        require_capability('moodle/course:view', $context);
        require_capability('tool/certificate:issue', $context);
        if (!$course->visible) {
            require_capability('moodle/course:viewhiddencourses', $context);
        }
        return $course;
    }

    /**
     * Activities of this course only, filtered by the administrator's report rights.
     * @param int $courseid Course ID, or zero for an empty selection
     * @return array Module ID to activity name
     */
    public static function activities(int $courseid): array {
        global $DB;
        if (!$courseid) {
            return [];
        }
        self::course($courseid);
        $result = [];
        foreach (get_coursemodules_in_course('coursecertificate', $courseid) as $cm) {
            if (!empty($cm->deletioninprogress) || !has_capability('mod/coursecertificate:viewreport',
                    \context_module::instance($cm->id))) {
                continue;
            }
            $activity = $DB->get_record('coursecertificate', ['id' => $cm->instance, 'course' => $courseid]);
            if ($activity && $activity->template) {
                $result[$cm->id] = format_string($activity->name, true,
                    ['context' => \context_module::instance($cm->id)]);
            }
        }
        return $result;
    }

    /**
     * Resolve the actual activity template and authorise the target.
     * @param int $courseid Course ID
     * @param int $cmid Module ID, or zero for independent template mode
     * @param int $templateid Template ID for independent mode
     * @return \stdClass Course, activity, template and native component
     */
    public static function resolve(int $courseid, int $cmid, int $templateid): \stdClass {
        global $DB;
        $course = $courseid ? self::course($courseid) : null;
        $activity = null;
        if ($cmid) {
            if (!$course) {
                throw new \moodle_exception('activityneedscourse', 'local_bulkcertissue');
            }
            $cm = get_coursemodule_from_id('coursecertificate', $cmid, $courseid, false, MUST_EXIST);
            if (!empty($cm->deletioninprogress)) {
                throw new \moodle_exception('invalidactivity', 'local_bulkcertissue');
            }
            require_capability('mod/coursecertificate:viewreport', \context_module::instance($cmid));
            $activity = $DB->get_record('coursecertificate', ['id' => $cm->instance, 'course' => $courseid], '*', MUST_EXIST);
            $templateid = (int)$activity->template;
        }
        if (!$templateid || !$DB->record_exists('tool_certificate_templates', ['id' => $templateid])) {
            throw new \moodle_exception('invalidtemplate', 'local_bulkcertissue');
        }
        $template = \tool_certificate\template::instance($templateid);
        if (!$template->can_issue_to_anybody()) {
            throw new \required_capability_exception($template->get_context(), 'tool/certificate:issue', 'nopermissions', 'error');
        }
        return (object)['course' => $course, 'cmid' => $cmid, 'activity' => $activity, 'template' => $template,
            'component' => $cmid ? 'mod_coursecertificate' : 'tool_certificate'];
    }
}
