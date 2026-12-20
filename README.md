<p align="center">
  <img src="https://cms.108design.com/pluginfile.php/1/theme_boost_union/additionalresources/0/108design-local-bulkcertissue.svg" alt="Bulk Certificate Issue logo" width="125" height="125">
</p>

# Bulk Certificate Issue

Issue certificates for a list of Moodle usernames and collect their PDFs in one administrative batch. Choose a template from Certificate manager or an existing course certificate activity, with an optional issue date and PDF email delivery.

Start at **"Site administration" → "Certificates" → "Bulk certificate issue" → "Issue certificates"**. Choose the certificate source and template, then enter usernames or upload a recipient list.

<details>
<summary>Screenshots</summary>

<table>
<tr>
<td width="50%" valign="top"><a href="docs/screenshots/issue-template-recipients.jpg"><img src="docs/screenshots/issue-template-recipients.jpg" alt="The issue form with a Certificate manager template, three fictional usernames, an earlier issue date and optional PDF email." width="600"></a><br>Choose a template and enter recipients</td>
<td width="50%" valign="top"><a href="docs/screenshots/issue-file-upload.jpg"><img src="docs/screenshots/issue-file-upload.jpg" alt="The issue form uses the Field Survey course and Workshop certificate template with a CSV recipient list selected." width="600"></a><br>Upload a recipient list</td>
</tr>
<tr>
<td width="50%" valign="top"><a href="docs/screenshots/issue-course-activity.jpg"><img src="docs/screenshots/issue-course-activity.jpg" alt="The Field Survey course and its Workshop certificate activity are selected, with recipients and delivery options on the same form." width="600"></a><br>Use a course certificate activity</td>
<td width="50%" valign="top"><a href="docs/screenshots/course-field-check.png"><img src="docs/screenshots/course-field-check.png" alt="A workshop template uses the selected Field Survey course and passes the referenced course field checks." width="600"></a><br>Use one template with a source course</td>
</tr>
<tr>
<td width="50%" valign="top"><a href="docs/screenshots/pdf-zip-downloads.png"><img src="docs/screenshots/pdf-zip-downloads.png" alt="Three issued certificates in compact recipient and username columns, with PDF icons, one selected ZIP download and collapsible batch details." width="600"></a><br>Collect PDFs in one place</td>
<td width="50%" valign="top"><a href="docs/screenshots/missing-course-fields.png"><img src="docs/screenshots/missing-course-fields.png" alt="The course field check lists two missing values in a draft course before certificates are issued or emailed." width="600"></a><br>Find missing values before issuing</td>
</tr>
<tr>
<td width="50%" valign="top"><a href="docs/screenshots/batches.png"><img src="docs/screenshots/batches.png" alt="A compact batch overview shows status and distinct open-batch and ZIP actions. Detailed counters belong to the individual batch." width="600"></a><br>Review batches at a glance</td>
</tr>
</table>

All examples use fictional Field Studio courses and accounts. Select an image to view it at full size.

</details>

## Course data and Certificate Multitool

An optional source course supplies the certificate's course data. With Certificate Multitool text and image elements, one base template can use different wording, signatures and other supported course values for each course. A preflight check lists missing referenced values and blocks the batch before certificates or email are created.

You can also issue without a course. Recipient names and the issue date remain dynamic; include all course-specific information directly in the template.

The separate [administrator guide](docs/admin-guide.md) explains the setup, the two certificate sources, checking course fields, optional email, backdating and central PDF/ZIP downloads.

## Manual issuing and delivery

The username list determines the recipients. This is manual administrative issuing: activity access restrictions, grades and completion conditions do not gate the action. Learning records remain unchanged. Use the activity source when the certificate should be recognised by an existing course activity.

PDF email is optional and off by default. Bulk issuing suppresses the normal issue notification for its action. Existing certificates can be reused without another email, or explicitly reissued while preserving earlier records and PDFs. A delivery failure leaves the issued PDF available for download. Other independent course automation follows its own settings.

Course text and supported images are saved with each new certificate. Later course edits do not update existing certificates. See the guide for expiry rules and the effect of regenerating a PDF after template changes.

### Course completion dates

Select "Use each participant’s course completion date" beside "Issue date" to date new certificates from each participant’s stored Moodle course completion timestamp. Select a source course in template mode, or load a course and choose its certificate activity. The option starts off and disables the manual date controls while selected.

Submit the form to review the recipients and dates, then submit it again to confirm. Participants without a stored, positive completion timestamp at or before the current time are listed as skipped and receive no new certificate. Changes to the source, recipients or options require another review. The stored timestamp is used exactly; dates are displayed in your Moodle time zone. Relative activity expiry starts at that timestamp, while fixed expiry dates stay unchanged. Existing reusable certificates keep their original dates and PDFs unless you explicitly request reissue.

Leave the option off to keep using the actual issue time or the shared date selected in "Issue date".

## Installation and permissions

Install in `local/bulkcertissue` and complete the Moodle upgrade. Moodle 4.5–5.3 is supported. On Moodle 4.5, Tool Certificate and Course Certificate build 2025031804 or later are required. On Moodle 5.0–5.3, use their 5.0.12 releases (build 2026111000) or later compatible releases. Install the corresponding Certificate Multitool plugins for templates using their text, image or Flexible Date elements.

The administrator needs `local/bulkcertissue:issue` and native certificate issue permission. A source course also requires course access; activity mode requires `mod/coursecertificate:viewreport`. Batch access uses `local/bulkcertissue:manage`. PDF and ZIP downloads require `local/bulkcertissue:download` and `tool/certificate:viewallcertificates` in the certificate's course context, or system context for a certificate without a course.

## Licence

This release is available free of charge under the 108design Software License.

[108design Software License](LICENSE.md), including the limited Moodle Marketplace permission in section 6a. Moodle, Tool Certificate, Course Certificate and optional certificate elements remain separately installed dependencies under their own licences.
