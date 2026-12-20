# Bulk certificate issue: administrator guide

Use Bulk certificate issue to create certificates for a list of Moodle usernames and collect the PDFs in one place. A source course can supply the wording and images, so one certificate template can serve several courses.

## Start a batch

Open **"Site administration" → "Certificates" → "Bulk certificate issue" → "Issue certificates"**. Choose **"Template from certificate manager"**, select a certificate template and enter one username per line. A source course is optional; select it when the template needs course data. Enable **"Issue date"** to choose an earlier date. Leave **"Email certificates as PDF attachments"** off when you want to collect the PDFs yourself.

[![Choose a manager template and enter three fictional usernames, with issue date and PDF email options visible.](screenshots/issue-template-recipients.jpg)](screenshots/issue-template-recipients.jpg)

For a prepared list, choose **"Upload file"** under **"Input mode"**. Upload a CSV or text file with usernames in its first column and no heading row. This example uses the **Field Survey** source course and **Workshop certificate** template.

[![The upload option contains the selected CSV recipient list for the Field Survey course and Workshop certificate template.](screenshots/issue-file-upload.jpg)](screenshots/issue-file-upload.jpg)

Select **"Check course fields"** if the template uses course values. Review the recipients, date and email choice, then select **"Issue certificates"**. The sections below explain template setup, the two certificate sources and the checks before issuing.

## How the parts fit together

| Part | What the administrator sets up | Example |
| --- | --- | --- |
| Course custom fields | The information that varies between courses | Workshop title, learning topics, signatory |
| Certificate Multitool elements | Which course field appears in each position in the certificate | A text element linked to the workshop title field |
| Certificate manager template | The layout, fixed text, recipient name and date | A reusable workshop certificate |
| Bulk certificate issue | The source course, certificate source, recipients and issue date | Issue the Field Survey certificate to three usernames |

The screenshots below use fictional Field Studio courses and accounts. Select an image to view it at full size.

The flow is **course values → template elements → certificates for the submitted usernames**. Course selection supplies data; it does not select recipients.

For example, Field Survey and Field Photography can share a template. Each course has its own workshop title and topics. Select Field Survey when issuing the first batch, then Field Photography for the next. Each certificate uses the selected course's values while retaining the same layout.

## Choose the plugins for your certificate

Certificate Multitool is a family of separate plugins. A course field stores a value; a certificate element places that value in the PDF. For course-specific text or images, install both parts of the corresponding pair.

| Plugin on GitHub | Concrete role |
| --- | --- |
| [Multiline course field](https://github.com/108design/moodle-customfield_multiline) | Adds a multiline field to course settings. An editor enters the workshop title or learning topics here. It stores content and supported formatting choices. |
| [Course text certificate element](https://github.com/108design/moodle-certificateelement_coursefieldtext) | Selects that multiline field in the template and controls its position, width and typography. Install it together with the multiline course field. |
| [Image course field](https://github.com/108design/moodle-customfield_courseimage) | Adds one image upload to course settings, for example a signatory's signature. |
| [Course image certificate element](https://github.com/108design/moodle-certificateelement_coursefieldimg) | Selects the image field and places its image in the certificate. It can also use an internal image from a native textarea field. A standard template Image element uses a fixed template image instead. |
| [Flexible Date](https://github.com/108design/moodle-certificateelement_flexdate) | Controls how issue or expiry dates are formatted, including language and custom formats. It works independently of the text and image pairs. |

For a certificate with course-specific wording, start with the text pair. Add the image pair when an image varies between courses. Flexible Date is optional; the native Date element can also show the issue date chosen in Bulk certificate issue.

[Certificate manager (`tool_certificate`)](https://github.com/moodleworkplace/moodle-tool_certificate) owns the templates, issued certificate records and PDFs. [Course certificate (`mod_coursecertificate`)](https://github.com/moodleworkplace/moodle-mod_coursecertificate) adds the course activity that uses one of those templates. Bulk certificate issue requires both parent plugins and provides the central administrative issuing and download workflow. The source-course mode lets it supply course values to a shared template without opening each course activity.

For detailed text formatting and template setup, see the Multitool's separate [administrator guide](https://github.com/108design/moodle-certificateelement_coursefieldtext/blob/main/docs/ADMINISTRATOR_GUIDE.md).

## Prepare a reusable template

1. Create the course custom fields that hold the variable certificate information. For multiline wording, use [the multiline course field](https://github.com/108design/moodle-customfield_multiline) (`customfield_multiline`).
2. Fill the fields in each source course's settings. Decide which information belongs in the course and which stays fixed in the template.
3. In Certificate manager, add [the course text element](https://github.com/108design/moodle-certificateelement_coursefieldtext) (`certificateelement_coursefieldtext`) for each course text block. Select its course field and set the position, width, font and alignment.
4. For a course-specific signature or image, add the [course image element](https://github.com/108design/moodle-certificateelement_coursefieldimg) (`certificateelement_coursefieldimg`) with a supported course image field. Install its corresponding course field plugin where needed. A standard template Image element uses its template image instead.
5. Add the recipient name and a date element configured to show the **issue date**. Date and Flexible Date can both display the date chosen during bulk issuing. A date element configured for another date source continues to show that source.
6. Preview the template with a representative course. Check long wording as well as short wording. A designer's preview course is only a preview setting: choose the actual source course again in Bulk certificate issue.

### Example: course values and their template element

In **Field Survey → Settings → Certificate information**, the administrator has saved a workshop title and learning topics. These fields hold the content for this course; another course can supply different values to the same template.

[![The Field Survey course settings contain the workshop title and learning topics, with text mode and alignment options.](screenshots/course-values.png)](screenshots/course-values.png)

In the **Workshop certificate** template, the text element selects **Workshop title (fs_certificate_title)**. The field identifier connects the element to the course value. Set a separate element to **Learning topics (fs_certificate_topics)**. The element controls the placement and typography; the selected source course supplies the content when issuing.

[![The Workshop title certificate element selects the corresponding course field. Preview course is a separate designer setting.](screenshots/template-course-field.png)](screenshots/template-course-field.png)

Bulk certificate issue can also use an ordinary, self-contained certificate template.

## Choose the certificate source

Open **Site administration → Certificates → Bulk certificate issue → Issue certificates**. There is also a direct **Bulk certificate issue** link under **Plugins → Local plugins**.

| Certificate source | Use it when… | What to select |
| --- | --- | --- |
| **Template from certificate manager** | You want to issue directly from a template | A template and, if it needs course values, a source course |
| **Certificate activity from chosen course** | The certificate should belong to an existing course certificate activity | A source course, **Load course activities**, then its certificate activity |

[![The chosen Field Survey course supplies its existing Workshop certificate activity, with recipients and optional PDF email on the same form.](screenshots/issue-course-activity.jpg)](screenshots/issue-course-activity.jpg)

Activity mode uses the activity's actual template and expiry rules. Its certificate records are recognised by the course activity. Activities using the same template in the same course share their issued certificates. Direct template issuing remains separate from activity automation.

**Without a source course:** leave the course empty and use **Template from certificate manager**. Recipient names and the issue date still work. Put all course-specific information directly in the template. A template referencing Multitool course text or image fields requires a source course and will be blocked without one.

## Check and issue

1. Select **Check course fields**. It lists the fields referenced by the selected template’s Multitool text and image elements and identifies missing values, deleted fields or unusable images. Fill the listed values in the source course and check again. Unused fields can stay empty.
2. Enter one username per line. Alternatively, upload a CSV or text file with usernames in the first column and no heading row.
3. Leave **Issue date** disabled for the actual issue time, or enable it and choose today or an earlier date. The selected day uses the issuing administrator's Moodle time zone. In activity mode, relative validity starts on this date; a fixed expiry date remains fixed.
4. Leave **Email certificates as PDF attachments** off for download-only delivery. Select it if each newly issued certificate should receive one PDF email.
5. Select **Issue certificates**. The course field check runs again before the batch creates certificates or sends email. Any missing required course value blocks the whole batch.

This is manual administrative issuing. It does not require activity access restrictions, grades or completion conditions to be met, and it does not change enrolments, grades or learning records. Check the recipient list and your organisation's issuing rules before submitting it.

The check reports the referenced fields before any certificate is created. In this example, the draft course has neither required value. Complete those course settings, then check again.

[![The preflight lists the missing workshop title and learning topics and asks the administrator to complete them before issuing.](screenshots/missing-course-fields.png)](screenshots/missing-course-fields.png)

### Course completion dates

Select "Use each participant’s course completion date" beside "Issue date" to date new certificates from each participant’s stored Moodle course completion timestamp. Select a source course in template mode, or load a course and choose its certificate activity. The option starts off and disables the manual date controls while selected.

Submit the form to review the recipients and dates, then submit it again to confirm. Participants without a stored, positive completion timestamp at or before the current time are listed as skipped and receive no new certificate. Changes to the source, recipients or options require another review. The stored timestamp is used exactly; dates are displayed in your Moodle time zone. Relative activity expiry starts at that timestamp, while fixed expiry dates stay unchanged. Existing reusable certificates keep their original dates and PDFs unless you explicitly request reissue.

Leave the option off to keep using the actual issue time or the shared date selected in "Issue date".

## Review results and collect PDFs

**View batches** shows the processing time, template and source course, issuing administrator, status and actions. Use the arrow to open a batch or the archive icon to download its available PDFs as a ZIP. A **Completed with errors** status is a reason to open the batch and inspect its results.

[![The batch overview shows a completed batch and one completed with errors, with compact arrow and ZIP actions.](screenshots/batches.png)](screenshots/batches.png)

Each batch opens with its **Certificates** list. Use the row icons to download or view one PDF. Select individual certificates or use the checkbox in the heading to select all, then choose **Download selected PDFs (ZIP)** below the list.

[![Three certificates are selected in separate recipient and username columns, with one selected ZIP download below and the batch details section beneath it.](screenshots/pdf-zip-downloads.png)](screenshots/pdf-zip-downloads.png)

**Batch details** below the list contains counts, dates, source and delivery information. Positive issued, reused and emailed totals are green; errors above zero are red. Other totals and zero values retain the normal text colour. Both sections start expanded; select a heading to collapse its section.

## Existing certificates, email and later edits

Bulk issuing normally reuses existing certificates. Activity mode also reuses expired, unarchived certificates; direct template mode reuses valid, unarchived certificates for the same source course and template. Without a course, the corresponding global certificate is reused. Reused certificates keep their existing date and PDF and are not emailed again.

To create a new certificate with a different date or updated course values, select **Issue another certificate even when one already exists**. Earlier records and PDFs remain available.

Course text and supported images are saved with each new certificate. Later course edits do not update it. Stored PDFs remain unchanged; regenerating a PDF can apply later template layout changes.

Optional email uses Moodle's existing mail settings and attaches the stored PDF. Bulk issuing suppresses the normal certificate issue notification to avoid a second email from the same action. Other independent course automation still follows its own settings. A delivery failure is reported separately; the issued PDF remains available.

## Access and installation

Moodle 4.5–5.3 is supported. Install Tool Certificate and Course Certificate as described in the [README](../README.md#installation-and-permissions), plus the Multitool components used by your template.

The issuing role needs Bulk certificate issue and native certificate permissions. A source course also requires course access; activity mode requires permission to view its certificate report. Batch management and PDF/ZIP downloads have separate capabilities. See the README for the exact capability names.
