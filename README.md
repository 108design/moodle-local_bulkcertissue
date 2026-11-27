# Bulk certificate issue

Issue certificates for a list of usernames and collect their PDFs in one administrative batch. Use a self-contained template, supply course data to a shared template, or issue through an existing course certificate activity.

## Choose the certificate source

- **Template from certificate manager:** choose any template you are allowed to issue. An optional **Source course** supplies the course data. Without a source course, include the course details directly in the template; recipient names and the issue date are filled automatically.
- **Certificate activity from chosen course:** choose a source course, select **Load course activities**, then choose its certificate activity. The activity supplies its template and expiry rules and recognises the issued certificates. Activities using the same template in the same course share their certificate records.

## Reuse one base template with Certificate Multitool

Certificate Multitool course text and image elements let one base template serve different courses. Select a source course to use its wording, signatures and other supported course data. The values and supported images are saved with the issued certificate. Later course edits do not update existing certificates.

**Check course fields** lists the text and image fields referenced by these elements. Missing values, unusable images, deleted fields and fields without a source course block issuing. The check runs again before processing the whole batch, even if it was checked earlier. It creates no certificate or email. Course fields that the template does not use can stay empty.

## Issue a batch

1. Open Site administration → Certificates → Bulk certificate issue → Issue certificates.
2. Choose the source, template or activity, and an optional source course.
3. Select **Check course fields** and fill any listed missing values.
4. Enter one username per line or upload a CSV or text file with usernames in its first column. Omit a heading row.
5. Optionally enable **Issue date** and select today or an earlier date. The selected date uses the issuing administrator’s Moodle time zone. Without a selected date, the actual issue time is used. Date and Flexible Date work without a source course too.
6. Optionally select **Email certificates as PDF attachments**.
7. Select **Issue certificates**, review the results and download individual PDFs, all available PDFs as ZIP, or a ZIP of selected entries.

This is manual administrative issuing. Activity access restrictions, grades and completion conditions do not gate the action. The course field check still applies. Course and activity completion, grades and enrolments remain unchanged. The username list determines the recipients; selecting a course does not select its enrolled users.

Email is optional and off by default. Each new certificate can receive one email with its stored PDF. The normal issue notification is suppressed for the batch. Reused certificates are not emailed again. A delivery failure is reported separately and leaves the PDF available for download. Existing Moodle email settings continue to apply.

Existing activity certificates are reused, including expired but unarchived issues. Independent template mode reuses valid, unarchived certificates for the same course, template and source. Without a course, it reuses the corresponding global certificate. **Issue another certificate even when one already exists** creates another certificate and preserves the earlier record and PDF. In activity mode, relative validity starts on the selected issue date; fixed expiry dates remain unchanged.

A template issued independently is separate from activity automation. Use the activity source when the certificate should count in an existing activity. Other automatic activity issuing and notifications remain independent.

## Installation and permissions

Install in `local/bulkcertissue` and complete the Moodle upgrade. Moodle 4.5–5.3 is supported. On Moodle 4.5, Tool Certificate and Course Certificate build 2025031804 or later are required. On Moodle 5.0–5.3, use their 5.0.12 releases (build 2026111000) or later compatible releases. Install the corresponding Certificate Multitool plugins for templates using their text, image or Flexible Date elements.

The administrator needs `local/bulkcertissue:issue` and native certificate issue permission. A source course also requires course access; activity mode requires `mod/coursecertificate:viewreport`. Batch access uses `local/bulkcertissue:manage`. PDF and ZIP downloads require `local/bulkcertissue:download` and `tool/certificate:viewallcertificates` in the certificate’s course context, or system context for a certificate without a course.

## Licence

This release is available free of charge under the 108design Software License.

[108design Software License](LICENSE.md), including the limited Moodle Marketplace permission in section 6a. Moodle, Tool Certificate, Course Certificate and optional certificate elements remain separately installed dependencies under their own licences.
