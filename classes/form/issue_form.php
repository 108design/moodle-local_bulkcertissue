<?php
// This file is part of Moodle - http://moodle.org/


/**
 * Issue form.
 *
 * @package     local_bulkcertissue
 * @copyright   2026 Andreas Giesen <andreas@108design.com>
 * @license 108design Software License; see LICENSE.md.
 */

namespace local_bulkcertissue\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Form for batch issuing certificates.
 */
class issue_form extends \moodleform {
    /** Replace the submitted review marker with the freshly calculated preview. */
    public function set_completion_review(string $review): void {
        $this->_form->getElement('completionreview')->setValue($review);
    }
    /**
     * Definition.
     */
    public function definition() {
        global $PAGE;
        $PAGE->requires->js_call_amd('local_bulkcertissue/autocomplete_guard', 'init');
        $PAGE->requires->js_call_amd('local_bulkcertissue/completion_date', 'init');
        $mform = $this->_form;
        $templates = $this->_customdata['templates'] ?? [];

        $mform->addElement('course', 'courseid', get_string('course', 'local_bulkcertissue'),
            ['multiple' => false, 'includefrontpage' => false, 'requiredcapabilities' => ['tool/certificate:issue']]);
        $mform->setType('courseid', PARAM_INT);
        $mform->addHelpButton('courseid', 'course', 'local_bulkcertissue');
        $mform->addElement('submit', 'loadcourse', get_string('loadcourse', 'local_bulkcertissue'));
        $mform->registerNoSubmitButton('loadcourse');

        $mform->addElement('select', 'targetmode', get_string('targetmode', 'local_bulkcertissue'), [
            'activity' => get_string('targetmode_activity', 'local_bulkcertissue'),
            'template' => get_string('targetmode_template', 'local_bulkcertissue'),
        ]);
        $mform->setDefault('targetmode', 'template');
        $mform->setType('targetmode', PARAM_ALPHA);
        $mform->addElement('html', \html_writer::span(\local_bulkcertissue\local\context_help::icon('target'),
            'local-bulkcertissue-help-inline', ['data-bulkcertissue-control' => 'targetmode']));
        $mform->addElement('autocomplete', 'cmid', get_string('certificateactivity', 'local_bulkcertissue'),
            [0 => get_string('choose')] + ($this->_customdata['activities'] ?? []));
        $mform->setType('cmid', PARAM_INT);
        $mform->hideIf('cmid', 'targetmode', 'eq', 'template');
        $mform->addHelpButton('cmid', 'certificateactivity', 'local_bulkcertissue');

        $mform->addElement('autocomplete', 'templateid', get_string('template', 'local_bulkcertissue'), $templates);
        $mform->setType('templateid', PARAM_INT);
        $mform->hideIf('templateid', 'targetmode', 'eq', 'activity');
        $mform->addHelpButton('templateid', 'template', 'local_bulkcertissue');
        $mform->hideIf('loadcourse', 'targetmode', 'eq', 'template');
        $mform->addElement('static', 'coursescope', '', get_string('coursescope', 'local_bulkcertissue'));
        $mform->addElement('submit', 'checktemplate', get_string('checktemplate', 'local_bulkcertissue'));
        $mform->registerNoSubmitButton('checktemplate');
        $mform->addElement('html', \html_writer::span(\local_bulkcertissue\local\context_help::icon('preflight'),
            'local-bulkcertissue-help-inline', ['data-bulkcertissue-control' => 'checktemplate']));
        $mform->addElement('select', 'inputmethod', get_string('inputmode', 'local_bulkcertissue'), [
            'csv' => get_string('inputmode_csv', 'local_bulkcertissue'),
            'textarea' => get_string('inputmode_textarea', 'local_bulkcertissue'),
        ]);
        $mform->setType('inputmethod', PARAM_ALPHA);
        $mform->setDefault('inputmethod', 'textarea');
        $mform->addHelpButton('inputmethod', 'inputmode', 'local_bulkcertissue');

        $mform->addElement('filepicker', 'csvfile', get_string('csvfile', 'local_bulkcertissue'), null, [
            'accepted_types' => ['.csv', '.txt'],
            'maxfiles' => 1,
        ]);
        $mform->addHelpButton('csvfile', 'csvfile', 'local_bulkcertissue');

        $mform->addElement('textarea', 'usernames', get_string('usernames', 'local_bulkcertissue'), ['rows' => 16, 'cols' => 80]);
        $mform->setType('usernames', PARAM_RAW_TRIMMED);
        $mform->addHelpButton('usernames', 'usernames', 'local_bulkcertissue');

        $mform->hideIf('csvfile', 'inputmethod', 'neq', 'csv');
        $mform->hideIf('usernames', 'inputmethod', 'neq', 'textarea');

        $mform->addElement('date_selector', 'issuedate', get_string('issuedate', 'local_bulkcertissue'),
            ['optional' => true, 'startyear' => 1970]);
        $mform->setDefault('issuedate', 0);
        $mform->addElement('html', \html_writer::span(\local_bulkcertissue\local\context_help::icon('issuedate'),
            'local-bulkcertissue-help-inline', ['data-bulkcertissue-control' => 'issuedate']));

        $mform->addElement('advcheckbox', 'usecompletiondate', get_string('usecompletiondate', 'local_bulkcertissue'));
        $mform->setDefault('usecompletiondate', 0);
        $mform->addHelpButton('usecompletiondate', 'usecompletiondate', 'local_bulkcertissue');
        $mform->addElement('html', \html_writer::span(\local_bulkcertissue\local\context_help::icon('issuedate'),
            'local-bulkcertissue-help-inline', ['data-bulkcertissue-control' => 'usecompletiondate']));
        $mform->addElement('hidden', 'completionreview', '');
        $mform->setType('completionreview', PARAM_ALPHANUM);

        $mform->addElement('advcheckbox', 'sendemail', get_string('sendemail', 'local_bulkcertissue'));
        $mform->addElement('html', \html_writer::span(\local_bulkcertissue\local\context_help::icon('delivery'),
            'local-bulkcertissue-help-inline', ['data-bulkcertissue-control' => 'sendemail']));

        $mform->addElement('static', 'manual', get_string('manualissue', 'local_bulkcertissue'),
            get_string('manualissue_summary', 'local_bulkcertissue'));
        $mform->addElement('html', \html_writer::span(\local_bulkcertissue\local\context_help::icon('manual'),
            'local-bulkcertissue-help-inline', ['data-bulkcertissue-control' => 'manual']));

        $mform->addElement('advcheckbox', 'reissue', get_string('reissue', 'local_bulkcertissue'));
        $mform->addElement('html', \html_writer::span(\local_bulkcertissue\local\context_help::icon('reissue'),
            'local-bulkcertissue-help-inline', ['data-bulkcertissue-control' => 'reissue']));

        $this->add_action_buttons(false, get_string('submitissue', 'local_bulkcertissue'));
    }

    /**
     * Validation.
     *
     * @param array $data Form data.
     * @param array $files Files.
     * @return array errors
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);

        if (!in_array($data['targetmode'] ?? '', ['activity', 'template'], true)) {
            $errors['targetmode'] = get_string('invalidinput', 'local_bulkcertissue');
        }
        try {
            $target = \local_bulkcertissue\local\target::resolve((int)($data['courseid'] ?? 0),
                ($data['targetmode'] ?? '') === 'activity' ? (int)($data['cmid'] ?? 0) : 0,
                ($data['targetmode'] ?? '') === 'template' ? (int)($data['templateid'] ?? 0) : 0);
            \local_bulkcertissue\local\preflight::require_complete($target);
            if (!empty($data['usecompletiondate'])) {
                \local_bulkcertissue\local\completion_date::require_course($target);
            }
        } catch (\moodle_exception $error) {
            $key = ($data['targetmode'] ?? '') === 'activity' ? 'cmid' : 'templateid';
            $errors[$error->errorcode === 'completionneedscourse' ? 'usecompletiondate' : $key] =
                in_array($error->errorcode, ['missingcoursevalues', 'completionneedscourse'], true) ? $error->getMessage() :
                get_string('invalidtarget', 'local_bulkcertissue');
        }
        if (($data['targetmode'] ?? '') === 'activity' && empty($data['courseid'])) {
            $errors['courseid'] = get_string('activityneedscourse', 'local_bulkcertissue');
        }
        if (($data['targetmode'] ?? '') === 'activity' && empty($data['cmid'])) {
            $errors['cmid'] = get_string('required');
        }

        if (empty($data['usecompletiondate']) && !empty($data['issuedate']) &&
                ((int)$data['issuedate'] < 0 || (int)$data['issuedate'] > time())) {
            $errors['issuedate'] = get_string('invalidissuedate', 'local_bulkcertissue');
        }

        if ($data['inputmethod'] === 'csv') {
            if (empty($data['csvfile'])) {
                $errors['csvfile'] = get_string('required');
            }
        } else if ($data['inputmethod'] === 'textarea') {
            if (trim((string)($data['usernames'] ?? '')) === '') {
                $errors['usernames'] = get_string('required');
            }
        } else {
            $errors['inputmethod'] = get_string('invalidinput', 'local_bulkcertissue');
        }

        return $errors;
    }
}
