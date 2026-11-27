<?php
// This file is part of Moodle - http://moodle.org/
/**
 * Contextual certificate help, adapted from the shared 108design panel.
 * @package local_bulkcertissue
 * @copyright 2026 Andreas Giesen
 * @license 108design Software License; see LICENSE.md.
 */
namespace local_bulkcertissue\local;

defined('MOODLE_INTERNAL') || die();

/** Contextual settings help, following the standalone Frontpage panel contract. */
final class context_help {
    private const TOPICS = ['target', 'input', 'preflight', 'issuedate', 'manual', 'delivery', 'reissue', 'results'];
    private static bool $prepared = false;

    /** Register only the permitted settings page before its header is rendered. */
    public static function prepare(string $capability = 'local/bulkcertissue:issue'): void {
        global $CFG, $PAGE;
        if (self::$prepared || !has_capability($capability, \context_system::instance())) {
            return;
        }
        $PAGE->add_body_class('local-bulkcertissue-admin-help-page');
        self::$prepared = true;
        $PAGE->requires->css(new \moodle_url('/local/bulkcertissue/styles/context_help.css', [
            'rev' => get_config('local_bulkcertissue', 'version'),
        ]));
        $module = (int)$CFG->version < 2025041400 ? 'context_help_legacy' :
            ((int)$CFG->version >= 2026100500 ? 'context_help_53' : 'context_help');
        $PAGE->requires->js_call_amd('local_bulkcertissue/' . $module, 'init', [[
            'topic' => optional_param('bulkcertissuehelp', '', PARAM_ALPHA),
        ]]);
    }

    /** Native popover with concise guidance and a direct link to the extended topic. */
    public static function icon(string $key): string {
        global $CFG, $PAGE;
        if (!in_array($key, self::TOPICS, true)) {
            throw new \coding_exception('Unknown Administration help topic.');
        }
        $url = new \moodle_url($PAGE->url);
        $url->param('bulkcertissuehelp', $key);
        $help = new \help_icon('help_' . $key, 'local_bulkcertissue', $url->out(false));
        $renderer = $PAGE->get_renderer('core');
        $data = (array)$help->export_for_template($renderer);
        $data['completedoclink'] = \html_writer::link($url, get_string('help_more', 'local_bulkcertissue'));
        $data['legacy'] = (int)$CFG->version < 2025041400;
        $data['infoicon'] = (int)$CFG->version < 2026100500 ? 'i/info' : 'i/circleinfo';
        return $renderer->render_from_template('local_bulkcertissue/context_help_icon', $data);
    }

    /** Always available in the native Topnav user area on the registered page. */
    public static function navbar(\renderer_base $renderer): string {
        global $CFG;
        if (!self::$prepared) {
            return '';
        }
        $label = get_string('help_help', 'local_bulkcertissue');
        return \html_writer::tag('button', $renderer->pix_icon(
            (int)$CFG->version < 2026100500 ? 'i/info' : 'i/circleinfo', ''), [
                'type' => 'button', 'class' => 'nav-link icon-no-margin local-bulkcertissue-help-navbar',
                'data-bulkcertissue-help-open' => '', 'aria-label' => $label, 'title' => $label,
                'aria-controls' => 'local-bulkcertissue-context-help', 'aria-expanded' => 'false',
            ]);
    }

    /** Same header, topic chooser and article layout as the Frontpage reference. */
    public static function render(): string {
        global $PAGE;
        if (!self::$prepared) {
            return '';
        }
        $title = get_string('help_help', 'local_bulkcertissue');
        $close = \html_writer::tag('button', '<svg class="design108-panel-close-icon" viewBox="0 0 16 16"'
            . ' width="16" height="16" aria-hidden="true" focusable="false"'
            . ' fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M3 3l10 10M13 3L3 13"/></svg>', [
            'type' => 'button', 'class' => 'btn btn-secondary btn-sm local-bulkcertissue-help-close',
            'aria-label' => get_string('closebuttontitle', 'moodle'), 'data-bulkcertissue-help-close' => '1',
        ]);
        $options = '';
        $articles = '';
        foreach (self::TOPICS as $topic) {
            $label = get_string('help_' . $topic, 'local_bulkcertissue');
            $options .= \html_writer::tag('option', $label, ['value' => $topic]);
            $articles .= \html_writer::tag('article', \html_writer::tag('h3', $label, ['class' => 'h5', 'tabindex' => '-1'])
                . get_string('help_' . $topic . '_article', 'local_bulkcertissue'), [
                    'data-bulkcertissue-help-article' => $topic, 'hidden' => 'hidden',
                ]);
        }
        $choice = \html_writer::tag('label', get_string('help_topics', 'local_bulkcertissue'), [
            'for' => 'local-bulkcertissue-help-topic', 'class' => 'form-label',
        ]) . \html_writer::tag('select', $options, [
            'id' => 'local-bulkcertissue-help-topic', 'class' => 'form-select custom-select',
        ]);
        // Shared help-panel identity: no link or action; close remains beside the topic selector.
        $brand = \html_writer::tag('span', \html_writer::empty_tag('img', [
            'src' => $PAGE->get_renderer('core')->image_url('helpbrand', 'local_bulkcertissue')->out(false),
            'alt' => '', 'width' => 25, 'height' => 24,
        ]), [
            'class' => 'local-bulkcertissue-help-brand', 'role' => 'img', 'aria-label' => '108design',
            'title' => '108design', 'tabindex' => '0', 'data-toggle' => 'tooltip', 'data-bs-toggle' => 'tooltip',
        ]);
        $header = \html_writer::tag('header', \html_writer::tag('h2', $title, [
            'id' => 'local-bulkcertissue-context-help-title', 'class' => 'sr-only visually-hidden', 'tabindex' => '-1',
        ]) . \html_writer::div($choice, 'local-bulkcertissue-help-choices') . $brand . $close,
            ['class' => 'local-bulkcertissue-help-header local-bulkcertissue-help-header-branded']);
        return \html_writer::tag('aside', $header
            . \html_writer::div($articles, 'local-bulkcertissue-help-content', ['tabindex' => '0']), [
                'id' => 'local-bulkcertissue-context-help', 'class' => 'local-bulkcertissue-context-help',
                'aria-labelledby' => 'local-bulkcertissue-context-help-title', 'hidden' => 'hidden',
                'data-bulkcertissue-help-url' => $PAGE->url->out(false),
            ]);
    }

}
