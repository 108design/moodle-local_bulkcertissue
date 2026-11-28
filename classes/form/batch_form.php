<?php
// This file is part of Moodle - http://moodle.org/

/**
 * Native collapsible certificate and batch details regions.
 *
 * @package local_bulkcertissue
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license 108design Software License; see LICENSE.md.
 */

namespace local_bulkcertissue\form;

defined('MOODLE_INTERNAL') || die();
require_once($CFG->libdir . '/formslib.php');

/** Display the certificate selection before the background information. */
class batch_form extends \moodleform {
    /** Define the native, initially expanded sections. */
    public function definition() {
        $form = $this->_form;
        // These checkboxes select downloads; they do not edit saved batch data.
        $form->disable_form_change_checker();
        $data = $this->_customdata;
        $form->addElement('hidden', 'batchid', $data['batchid']);
        $form->setType('batchid', PARAM_INT);

        $form->addElement('header', 'certificates', get_string('batchcertificates', 'local_bulkcertissue'));
        $form->setExpanded('certificates', true);
        $form->addElement('html', $data['items']);
        if ($data['candownload'] && $data['hascertificates']) {
            $form->addElement('html', \html_writer::start_div('local-bulkcertissue-downloads'));
            $form->addElement('html', \html_writer::tag('button', get_string('downloadselectedzip', 'local_bulkcertissue'), [
                'type' => 'submit', 'name' => 'downloadselected', 'value' => 1, 'class' => 'btn btn-primary',
            ]));
            $form->addElement('html', $data['help']);
            $form->addElement('html', \html_writer::end_div());
        }

        $form->addElement('header', 'batchdetails', get_string('batchdetails', 'local_bulkcertissue'));
        $form->setExpanded('batchdetails', true);
        $form->addElement('html', $data['details']);
    }
}
