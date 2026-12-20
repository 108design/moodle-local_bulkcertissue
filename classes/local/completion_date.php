<?php
// This file is part of Moodle - http://moodle.org/
/**
 * Read-only course completion dates and recipient preview.
 * @package local_bulkcertissue
 * @copyright 2026 Andreas Giesen
 * @license 108design Software License; see LICENSE.md.
 */
namespace local_bulkcertissue\local;

defined('MOODLE_INTERNAL') || die();

/** Uses the stored completion timestamp without recalculating learning progress. */
final class completion_date {
    /** Reject completion mode without an authorised source course. */
    public static function require_course(\stdClass $target): void {
        if (empty($target->course->id)) {
            throw new \moodle_exception('completionneedscourse', 'local_bulkcertissue');
        }
    }

    /** Read the exact native timestamp; never fall back to the processing date. */
    public static function timestamp(\stdClass $target, int $userid): int {
        global $DB;
        self::require_course($target);
        $when = (int)$DB->get_field('course_completions', 'timecompleted',
            ['course' => $target->course->id, 'userid' => $userid]);
        if ($when <= 0 || $when > time()) {
            throw new \moodle_exception('completionmissing', 'local_bulkcertissue');
        }
        return $when;
    }

    /** Preview the same recipient and reuse rules as processing, without writes. */
    public static function inspect(\stdClass $target, string $rawinput, string $inputmethod, bool $reissue): array {
        global $DB;
        self::require_course($target);
        $rows = [];
        $seen = [];
        foreach (manager::extract_usernames($rawinput, $inputmethod) as $username) {
            $key = \core_text::strtolower($username);
            $row = ['username' => $username, 'status' => 'notfound', 'timestamp' => 0];
            $user = $DB->get_record('user', ['username' => $username, 'deleted' => 0]);
            if (isset($seen[$key])) {
                $row['status'] = 'duplicateininput';
            } else if ($user) {
                if (!$target->template->can_issue((int)$user->id)) {
                    $row['status'] = 'failed';
                } else if (!$reissue && manager::find_valid_issue($target->template->get_id(), $user->id,
                        $target->course->id, $target->component)) {
                    $row['status'] = 'alreadyissued';
                } else {
                    try {
                        $row['timestamp'] = self::timestamp($target, (int)$user->id);
                        $row['status'] = 'issued';
                    } catch (\moodle_exception $error) {
                        $row['status'] = 'completionmissing';
                    }
                }
            }
            $seen[$key] = true;
            $rows[] = $row;
        }
        return $rows;
    }
}
