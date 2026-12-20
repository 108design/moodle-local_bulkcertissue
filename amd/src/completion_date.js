/**
 * This file is part of Moodle - http://moodle.org/
 * @module local_bulkcertissue/completion_date
 * @copyright 2026 Andreas Giesen
 * @license 108design Software License; see LICENSE.md.
 */
export const init = () => {
    const option = document.getElementById('id_usecompletiondate');
    const course = document.getElementById('id_courseid');
    const mode = document.getElementById('id_targetmode');
    const activity = document.getElementById('id_cmid');
    const date = document.getElementById('id_issuedate');
    if (!option || !course || !date) {
        return;
    }
    const loadedCourse = course.value;
    const sync = () => {
        const available = Number(course.value) > 1 && (mode.value !== 'activity' ||
            (Number(activity.value) > 0 && course.value === loadedCourse));
        option.disabled = !available;
        if (!available) {
            option.checked = false;
        }
        const enabled = document.getElementById('id_issuedate_enabled');
        date.querySelectorAll('input, select, #id_issuedate_calendar').forEach(control => {
            control.disabled = option.checked || (control !== enabled && !enabled.checked);
        });
    };
    option.form.addEventListener('change', () => queueMicrotask(sync));
    sync();
};
