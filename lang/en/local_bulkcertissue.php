<?php
// This file is part of Moodle - http://moodle.org/
// Copyright (c) 2026 Andreas Giesen. All rights reserved.
// Licensed under the 108design Software License. See LICENSE.md.
/**
 * @package local_bulkcertissue
 * @copyright 2026 Andreas Giesen
 * @license 108design Software License; see LICENSE.md.
 */

$string['actions'] = 'Actions';
$string['activityneedscourse'] = 'Choose a source course to use a course certificate activity.';
$string['adminuser'] = 'Issued by';
$string['alreadyissuedcount'] = 'Already issued';
$string['batch'] = 'Batch';
$string['batchdetails'] = 'Batch details';
$string['batches'] = 'Batches';
$string['batchid'] = 'Batch ID';
$string['bulkcertissue:download'] = 'Download certificate PDFs and ZIP archives';
$string['bulkcertissue:issue'] = 'Issue certificates in bulk';
$string['bulkcertissue:manage'] = 'Manage bulk certificate batches';
$string['certificateactivity'] = 'Certificate activity';
$string['certificateactivity_help'] = 'Choose a source course and select "Load course activities", then choose an activity. The selected activity supplies its template and expiry rules.';
$string['checktemplate'] = 'Check course fields';
$string['course'] = 'Source course (optional)';
$string['course_help'] = 'A source course supplies course fields, course images and other supported course data. It is required for a course activity or a template that uses course fields. Leave it empty for a self-contained template.';
$string['coursefield'] = 'Course field';
$string['coursescope'] = 'The source course supplies the course data. Without a source course, course details must be included in the template. Recipient names and the issue date are filled automatically.';
$string['csvfile'] = 'Username file';
$string['csvfile_help'] = 'Upload a CSV or text file with one username per line or in its first column. Commas and semicolons are supported. Omit a heading row.';
$string['date'] = 'Processing time';
$string['delivery'] = 'Delivery';
$string['downloadallzip'] = 'Download all PDFs (ZIP)';
$string['downloadpdf'] = 'Download PDF';
$string['downloadselectedzip'] = 'Download selected PDFs (ZIP)';
$string['downloadzip'] = 'Download ZIP';
$string['emailbody'] = 'Hello {$a->fullname},

Your certificate is attached as a PDF.

You can also find your certificates in Moodle: {$a->mycertificatesurl}';
$string['emailfailedcount'] = 'Email failures';
$string['emailsentcount'] = 'Emails sent';
$string['emailsubject'] = 'Your certificate has been issued';
$string['failedcount'] = 'Failed';
$string['help_delivery'] = 'Email delivery';
$string['help_delivery_article'] = '<p><strong>"Email certificates as PDF attachments"</strong> is optional and off by default. It sends one email with the stored PDF for each new certificate. Reused certificates are not emailed again. Use the explicit reissue option to create and email another certificate.</p><p>The normal certificate-tool issue notification is suppressed for the batch, so it does not add a second email. Personal and site-wide email settings remain unchanged. Other activity automation remains independent.</p><p>If email delivery fails, the certificate remains available for PDF and ZIP download. The batch reports the email failure separately.</p>';
$string['help_delivery_help'] = 'Select "Email certificates as PDF attachments" to email each newly issued certificate.';
$string['help_help'] = 'Certificate help';
$string['help_input'] = 'Usernames and template';
$string['help_input_article'] = '<p>Choose <strong>"Upload file"</strong> for a CSV or text file, or <strong>"Enter usernames"</strong>. The first CSV column contains the username; commas and semicolons are supported. Omit a heading row.</p><p>The username list determines the recipients. Selecting a course does not select its enrolled users. Unknown usernames and duplicate input are reported in the batch results.</p>';
$string['help_input_help'] = 'Upload usernames or enter one username per line.';
$string['help_issuedate'] = 'Issue date';
$string['help_issuedate_article'] = '<p>Enable <strong>"Issue date"</strong> and choose today or an earlier date. The date is stored at midnight in your Moodle time zone. Leave the field disabled to use the actual time of issue.</p><p>Standard Date and Flexible Date use this date when configured for the issue date. Fixed text and template previews keep their own behaviour. In activity mode, a relative expiry period starts at the selected issue date; a fixed expiry date stays unchanged.</p><p>The batch audit retains the actual processing time. Skipped existing certificates retain their original dates and files.</p><p>Select "Use each participant’s course completion date" to use the exact stored completion timestamp in the source course. The manual date controls are disabled. The first submission shows a read-only recipient review; submit again to confirm. Missing, zero or future completion dates are skipped and recorded in the results. Completion dates are displayed in your Moodle time zone, without rounding the stored timestamp to midnight. Relative activity expiry starts at each completion timestamp; fixed expiry dates stay unchanged. Existing certificates retain their dates and PDFs unless explicitly reissued.</p>';
$string['help_issuedate_help'] = 'Choose a shared issue date or use each participant’s stored course completion date.';
$string['help_manual'] = 'Manual administrative issue';
$string['help_manual_article'] = '<p><strong>"Issue certificates"</strong> is a manual administrative action for the submitted usernames. Activity access restrictions, grades and completion conditions do not gate this action. The course field check still applies.</p><p>The administrator needs Bulk issue and native certificate issue permissions. A source course also requires course access; activity mode requires access to its certificate report. Course completion, activity completion, grades and enrolments remain unchanged.</p>';
$string['help_manual_help'] = 'Bulk issue bypasses activity access restrictions and course completion conditions. It does not change learning records.';
$string['help_more'] = 'More in the help panel';
$string['help_preflight'] = 'Check course fields';
$string['help_preflight_article'] = '<p><strong>"Check course fields"</strong> checks the course text and image fields used by the chosen Certificate Multitool template. It lists missing values, missing images, deleted fields and fields that need a source course. It checks the referenced values even when the course field is optional in Moodle. It does not issue or email certificates.</p><p><strong>"Issue certificates"</strong> repeats this check on the server. Missing values block the entire batch before any certificates or emails are created. Filling an unrelated course field is not required.</p><p>A name or an issue date does not require a course. The standard Date and Flexible Date elements can use the actual issue time or the optional selected issue date.</p>';
$string['help_preflight_help'] = 'List missing course text and image values before issuing or emailing certificates.';
$string['help_reissue'] = 'Reissue certificates';
$string['help_reissue_article'] = '<p>By default, an existing certificate for the same person, course, template and source is reused. Activity mode follows the course activity lookup and recognises unarchived issues even if they have expired. Template mode reuses valid, unarchived issues.</p><p><strong>"Issue another certificate even when one already exists"</strong> creates a new certificate and preserves the previous one. In activity mode the native course activity recognises the latest certificate.</p>';
$string['help_reissue_help'] = 'Reissuing creates another certificate and preserves the previous certificate.';
$string['help_results'] = 'Results and downloads';
$string['help_results_article'] = '<p>In <strong>"View batches"</strong>, filter by certificate template and status, then select <strong>"Filter"</strong>. The list shows the processing time, template and source course, issuing administrator and status. Use the <strong>"View batch"</strong> icon to inspect results or the <strong>"Download ZIP"</strong> icon to download the batch. Pages retain the selected filters.</p><p>On the batch page, <strong>"Certificates"</strong> lists recipients and their results first. The row icons open or download an individual certificate. Name and username have separate columns to keep each row short. Select entries individually or select all using the checkbox in the table heading, then choose <strong>"Download selected PDFs (ZIP)"</strong> below the list. The download requires at least one selection.</p><p>The <strong>"Batch details"</strong> section contains counts, the source, issue date and delivery information. Positive issued, reused and emailed totals are green; errors above zero are red. The labels also identify each total. Both sections start expanded; use their headings to collapse them. If a batch completed with errors, review its recipient messages and counts.</p><p>Downloads require the Bulk download permission and native permission to view all certificates in the relevant course. Reused entries provide the original certificate with its original date. Existing historical batches retain their records and files.</p>';
$string['help_results_help'] = 'Open a batch to review recipient results and counts. Select individual certificates or all entries, then download the selected PDFs below the list.';
$string['help_target'] = 'Certificate source and course data';
$string['help_target_article'] = '<p><strong>"Certificate activity from chosen course"</strong> uses the selected activity’s template and expiry rules. Choose a source course and select <strong>"Load course activities"</strong>. The activity recognises the issued certificates. Activities using the same template in the same course share their certificate records.</p><p><strong>"Template from certificate manager"</strong> lets you choose a template independently. With a source course, it uses that course’s data. Without a source course, course details must be written directly in the template. Recipient names and the issue date work in both cases.</p><p>Bulk Certificate Issue works with <strong>Certificate Multitool</strong>: one base template can use saved text and images from different source courses. Course field values are saved when the certificate is issued. Later course edits do not update existing certificates.</p><p>A template issued independently is separate from automatic activity issuing. Choose the activity source when the certificate should count in an existing activity.</p>';
$string['help_target_help'] = 'Choose where the template comes from. The optional source course supplies course data.';
$string['help_topics'] = 'Help topics';
$string['inputcount'] = 'Submitted';
$string['inputmode'] = 'Input mode';
$string['inputmode_csv'] = 'Upload file';
$string['inputmode_help'] = 'Choose "Upload file" for a CSV or text file, or "Enter usernames" to paste one username per line.';
$string['inputmode_textarea'] = 'Enter usernames';
$string['invalidactivity'] = 'The selected certificate activity is unavailable.';
$string['invalidcourse'] = 'Choose a course other than the site home.';
$string['invalidinput'] = 'Provide usernames using the selected input mode.';
$string['invalidissuedate'] = 'Choose today or an earlier date.';
$string['invalidtarget'] = 'Choose an accessible template, or a source course and a certificate activity from that course.';
$string['invalidtemplate'] = 'Choose an available certificate template.';
$string['issue'] = 'Certificate';
$string['issuecertificates'] = 'Issue certificates';
$string['issuedate'] = 'Issue date';
$string['issuedate_actual'] = 'Actual time of issue';
$string['issuedate_help'] = 'Enable this field to use the selected date for every new certificate in this batch. Leave it disabled to use the actual time of issue. The selected date uses your Moodle time zone.';
$string['issuedcount'] = 'Issued';
$string['itemstatus_alreadyissued'] = 'Already issued';
$string['itemstatus_duplicateininput'] = 'Duplicate in input';
$string['itemstatus_emailed'] = 'Issued and emailed';
$string['itemstatus_emailfailed'] = 'Issued but email failed';
$string['itemstatus_failed'] = 'Failed';
$string['itemstatus_issued'] = 'Issued';
$string['itemstatus_notfound'] = 'User not found';
$string['loadcourse'] = 'Load course activities';
$string['manualissue'] = 'Manual issue';
$string['manualissue_summary'] = 'Issue certificates manually for the submitted usernames. Activity access restrictions and completion conditions are not checked. Learning records remain unchanged.';
$string['message'] = 'Message';
$string['missingcoursevalues'] = 'Certificates have not been issued or emailed. Supply these template values first: {$a}';
$string['missingdependency'] = 'Required dependency is missing: {$a}';
$string['nobatches'] = 'No batches found.';
$string['nobatchitems'] = 'No batch items found.';
$string['nocourse'] = 'No source course';
$string['notemplates'] = 'No certificate templates are available to you.';
$string['nothingtodownload'] = 'No certificate PDFs are available for download.';
$string['optionaldelivery'] = 'Email with the stored PDF was requested for each newly issued certificate.';
$string['pluginname'] = 'Bulk certificate issue';
$string['preflight_emptyvalue'] = 'Value or usable image missing';
$string['preflight_missingfield'] = 'Referenced field no longer exists';
$string['preflight_nocourse'] = 'Source course required';
$string['preflight_ready'] = 'Available';
$string['preflightblocked'] = 'Required template values are missing. Fill the listed course fields or choose a suitable source course before issuing certificates.';
$string['preflightready'] = 'The course field check passed. No certificates have been issued or emailed by this check.';
$string['preflighttitle'] = 'Course field check';
$string['privacy:metadata'] = 'Bulk Certificate Issue stores batch audit records and the outcome for each submitted username.';
$string['privacy:metadata:local_bulkcertissue_batch_items'] = 'Per-username processing outcomes for a batch.';
$string['privacy:metadata:local_bulkcertissue_batch_items:batchid'] = 'The parent batch identifier.';
$string['privacy:metadata:local_bulkcertissue_batch_items:issueid'] = 'Issued tool_certificate issue ID, if applicable.';
$string['privacy:metadata:local_bulkcertissue_batch_items:message'] = 'Processing message or error details.';
$string['privacy:metadata:local_bulkcertissue_batch_items:status'] = 'Per-item processing status.';
$string['privacy:metadata:local_bulkcertissue_batch_items:targetuserid'] = 'The resolved target user ID.';
$string['privacy:metadata:local_bulkcertissue_batch_items:username'] = 'Submitted username value.';
$string['privacy:metadata:local_bulkcertissue_batches'] = 'Batch-level audit records.';
$string['privacy:metadata:local_bulkcertissue_batches:inputmethod'] = 'How the username input was provided.';
$string['privacy:metadata:local_bulkcertissue_batches:sendemail'] = 'Whether the optional Bulk email with PDF was requested.';
$string['privacy:metadata:local_bulkcertissue_batches:status'] = 'Batch processing status.';
$string['privacy:metadata:local_bulkcertissue_batches:summaryjson'] = 'Batch totals, optional issue date and source course, selected activity or template, and manual issue and email options.';
$string['privacy:metadata:local_bulkcertissue_batches:templateid'] = 'The tool_certificate template used.';
$string['privacy:metadata:local_bulkcertissue_batches:userid'] = 'The admin user who launched the batch.';
$string['reissue'] = 'Issue another certificate even when one already exists';
$string['reissue_help'] = 'Creates another certificate for this course, template and certificate source. The previous certificate and its date remain unchanged.';
$string['resolvedcount'] = 'Matched';
$string['resolveduser'] = 'Matched account';
$string['resultsummary'] = 'Batch results';
$string['select'] = 'Select';
$string['selectcertificate'] = 'Select certificate for {$a}';
$string['sendemail'] = 'Email certificates as PDF attachments';
$string['sendemail_help'] = 'Send one email with the stored PDF for each new certificate. Existing certificates that are reused are not emailed again. The normal issue notification is suppressed for this batch.';
$string['silentdelivery'] = 'Email delivery was not requested. The normal issue notification is suppressed for this batch.';
$string['status'] = 'Status';
$string['status_completed'] = 'Completed';
$string['status_completedwitherrors'] = 'Completed with errors';
$string['submitissue'] = 'Issue certificates';
$string['targetmode'] = 'Certificate source';
$string['targetmode_activity'] = 'Certificate activity from chosen course';
$string['targetmode_template'] = 'Template from certificate manager';
$string['template'] = 'Certificate template';
$string['template_help'] = 'Choose a template from the certificate manager. An optional source course supplies its course data. Without a course, use a template with its course details written directly in it.';
$string['username'] = 'Username';
$string['usernames'] = 'Usernames';
$string['usernames_help'] = 'Paste one username per line.';
$string['viewbatch'] = 'View batch';
$string['viewbatches'] = 'View batches';

$string['batchcertificates'] = 'Certificates';

$string['recipient'] = 'Recipient';

$string['selectcertificatesfirst'] = 'Select at least one certificate, then choose "Download selected PDFs (ZIP)".';

$string['usecompletiondate'] = 'Use each participant’s course completion date';
$string['usecompletiondate_help'] = 'Use the stored completion timestamp from the selected source course for each new certificate. This disables "Issue date". Review the recipient list before confirming. Participants without a usable completion date are skipped. Existing certificates are reused unless you explicitly request reissue.';
$string['completionneedscourse'] = 'Select a source course before using course completion dates.';
$string['completionmissing'] = 'No usable stored course completion date. Skipped without issuing a certificate.';
$string['itemstatus_completionmissing'] = 'Skipped: no usable course completion date';
$string['completionpreview'] = 'Review course completion dates';
$string['completionpreview_help'] = 'No certificates have been issued yet. Check the recipients and dates below. Participants without a usable completion date will be skipped. Submit the unchanged form again to confirm; changing the source, recipients or options requires a new review.';
$string['completionready'] = 'Ready to issue';
