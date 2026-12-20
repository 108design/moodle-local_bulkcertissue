<?php
/**
 * @package local_bulkcertissue
 * @copyright 2026 Andreas Giesen
 * @license 108design Software License; see LICENSE.md.
 */
// This file is part of Moodle - http://moodle.org/
// Copyright (c) 2026 Andreas Giesen. All rights reserved.
// Licensed under the 108design Software License. See LICENSE.md.

namespace local_bulkcertissue\local;

defined('MOODLE_INTERNAL') || die();

/** Coordinates an administrative award using the installed certificate services.
 * @package local_bulkcertissue
 * @copyright 2026 Andreas Giesen
 * @license 108design Software License; see LICENSE.md.
 */
final class issuer {
    /** Create or reuse an award while sharing the activity's recipient/template/course mutex. */
    public static function issue(\stdClass $target, \stdClass $user, int $issuedate, bool $reissue,
            bool $usecompletiondate = false): \stdClass {
        if ($usecompletiondate) {
            completion_date::require_course($target);
        }
        $when = $usecompletiondate ? time() : ($issuedate ?: time());
        if ($when < 0 || $when > time()) {
            throw new \moodle_exception('invalidissuedate', 'local_bulkcertissue');
        }
        if (!$target->template->can_issue($user->id)) {
            throw new \required_capability_exception($target->template->get_context(),
                'tool/certificate:issue', 'nopermissions', 'error');
        }
        $courseid = (int)($target->course->id ?? 0);
        $resource = implode('_', ['i', $user->id, $target->template->get_id(), $courseid]);
        $family = $target->cmid ? 'mod_coursecertificate_issue' : 'local_bulkcertissue';
        $mutex = \core\lock\lock_config::get_lock_factory($family)->get_lock($resource, 60);
        if (!$mutex) {
            throw new \moodle_exception('locktimeout');
        }
        try {
            $previous = manager::find_valid_issue($target->template->get_id(), $user->id, $courseid, $target->component);
            if ($previous && !$reissue) {
                return (object)['id' => (int)$previous->id, 'existing' => true];
            }
            if ($usecompletiondate) {
                $when = completion_date::timestamp($target, (int)$user->id);
            }
            component_class_callback(\tool_tenant\config::class, 'push_for_user', [$user->id]);
            try {
                $request = new award_request($target, $user, $when);
                $id = $request->persist();
            } finally {
                component_class_callback(\tool_tenant\config::class, 'pop', []);
            }
            return (object)['id' => $id, 'existing' => false];
        } finally {
            $mutex->release();
        }
    }
}
