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

/** Read-only checks for the course fields referenced by a certificate template.
 * @package local_bulkcertissue
 * @copyright 2026 Andreas Giesen
 * @license 108design Software License; see LICENSE.md.
 */
final class preflight {
    /** List every referenced field once, checking content rather than the field's optional/required setting. */
    public static function inspect(\stdClass $target): array {
        global $DB;
        $fields = [];
        foreach (\core_course\customfield\course_handler::create()->get_fields() as $field) {
            $fields[$field->get('shortname')] = $field;
        }
        $values = [];
        if ($target->course) {
            foreach (\core_course\customfield\course_handler::create()->get_instance_data($target->course->id, true) as $data) {
                $values[$data->get_field()->get('shortname')] = $data->export_value();
            }
        }
        $references = [];
        $elements = $DB->get_records_sql('SELECT e.* FROM {tool_certificate_elements} e
            JOIN {tool_certificate_pages} p ON p.id = e.pageid WHERE p.templateid = :template ORDER BY e.id',
            ['template' => $target->template->get_id()]);
        foreach ($elements as $element) {
            $decoded = json_decode($element->data ?? '{}', true);
            $settings = is_array($decoded) ? $decoded : [];
            if ($element->element === 'coursefieldtext') {
                $shortname = (string)($settings['field'] ?? '');
                $field = $fields[$shortname] ?? null;
                $key = 'text:' . $shortname;
                $content = $values[$shortname] ?? '';
                if (class_exists(\customfield_multiline\text::class)) {
                    $content = \customfield_multiline\text::export_to_html((string)$content);
                }
                $present = self::has_text((string)$content);
            } else if ($element->element === 'coursefieldimg') {
                $id = (int)($settings['fieldid'] ?? 0);
                $field = null;
                foreach ($fields as $candidate) {
                    if ((int)$candidate->get('id') === $id) { $field = $candidate; break; }
                }
                $shortname = $field ? $field->get('shortname') : '#' . $id;
                $key = 'image:' . $id;
                $present = $target->course && class_exists(\certificateelement_coursefieldimg\image_source::class)
                    && \certificateelement_coursefieldimg\image_source::resolve($target->course->id, $id) !== null;
            } else {
                continue;
            }
            $label = $field ? format_string($field->get_formatted_name()) : $shortname;
            $references[$key] = ['label' => $label, 'shortname' => $shortname,
                'kind' => $element->element === 'coursefieldimg' ? 'image' : 'text',
                'present' => (bool)($field && $target->course && $present),
                'reason' => !$field ? 'missingfield' : (!$target->course ? 'nocourse' : (!$present ? 'emptyvalue' : 'ready'))];
        }
        return array_values($references);
    }

    /** Treat a literal zero as content; ignore empty HTML, editor fillers and Unicode spacing. */
    public static function has_text(string $value): bool {
        $text = html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $content = preg_replace('/[\s\p{Z}\x{200B}\x{FEFF}]+/u', '', $text);
        return $content !== null && $content !== '';
    }

    /** Reject the whole request before it creates a batch, an issue, a PDF or an email. */
    public static function require_complete(\stdClass $target): array {
        $rows = self::inspect($target);
        $missing = array_filter($rows, static fn($row) => !$row['present']);
        if ($missing) {
            $labels = array_map(static fn($row) => strip_tags($row['label']) . ' (' . $row['shortname'] . ')', $missing);
            throw new \moodle_exception('missingcoursevalues', 'local_bulkcertissue', '', s(implode('; ', $labels)));
        }
        return $rows;
    }
}
