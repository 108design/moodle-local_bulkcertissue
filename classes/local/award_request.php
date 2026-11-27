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

/** An immutable administrative award and its native storage/rendering boundary.
 * @package local_bulkcertissue
 * @copyright 2026 Andreas Giesen
 * @license 108design Software License; see LICENSE.md.
 */
final class award_request {
    /** @var array Native record values prepared before persistence. */
    private array $values;
    /** @var \tool_certificate\template Renderer and issuing context. */
    private \tool_certificate\template $template;

    /** Build one award from an authorised target, using parent APIs for data and identifiers. */
    public function __construct(\stdClass $target, \stdClass $user, int $when) {
        $this->template = $target->template;
        $payload = $target->course ? \mod_coursecertificate\helper::get_issue_data($target->course, $user) : [];
        $payload['userfullname'] = fullname($user);
        $expiry = null;
        if ($target->activity) {
            $kind = (int)$target->activity->expirydatetype;
            $offset = (int)$target->activity->expirydateoffset;
            $expiry = $kind === \tool_certificate\certificate::DATE_EXPIRATION_AFTER ? $when + $offset :
                \tool_certificate\certificate::calculate_expirydate($kind, $offset, $offset);
        }
        $this->values = [
            'archived' => 0,
            'code' => \tool_certificate\certificate::generate_code($user->id),
            'component' => $target->component,
            'courseid' => $target->course->id ?? null,
            'data' => json_encode($payload, JSON_THROW_ON_ERROR),
            'emailed' => 0,
            'expires' => $expiry,
            'templateid' => $this->template->get_id(),
            'timecreated' => $when,
            'userid' => $user->id,
        ];
    }

    /** Commit the record only after its snapshots and stored PDF have been created. */
    public function persist(): int {
        global $DB;
        $unit = $DB->start_delegated_transaction();
        try {
            $id = (int)$DB->insert_record('tool_certificate_issues', (object)$this->values);
            $award = (object)($this->values + ['id' => $id]);
            $this->capture($award);
            $ready = $DB->get_record('tool_certificate_issues', ['id' => $id], '*', MUST_EXIST);
            $this->template->create_issue_file($ready);
            $unit->allow_commit();
            return $id;
        } catch (\Throwable $failure) {
            $unit->rollback($failure);
        }
    }

    /** Let installed certificate elements capture their own data through their public extension points. */
    private function capture(\stdClass $award): void {
        $fields = \tool_certificate\customfield\issue_handler::create();
        $fields->save_additional_data($award, json_decode($this->values['data'], true, 512, JSON_THROW_ON_ERROR));
        \tool_certificate\event\certificate_issued::create_from_issue($award)->trigger();
    }
}
