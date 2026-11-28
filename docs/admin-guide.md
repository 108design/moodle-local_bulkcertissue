# Bulk certificate issue: administrator guide

Use Bulk certificate issue to create certificates for a list of Moodle usernames and collect the PDFs in one place. A source course can supply the wording and images, so one certificate template can serve several courses.

## How the parts fit together

| Part | What the administrator sets up | Example |
| --- | --- | --- |
| Course custom fields | The information that varies between courses | Workshop title, learning topics, signatory |
| Certificate Multitool elements | Which course field appears in each position in the certificate | A text element linked to the workshop title field |
| Certificate manager template | The layout, fixed text, recipient name and date | A reusable workshop certificate |
| Bulk certificate issue | The source course, certificate source, recipients and issue date | Issue the Field Survey certificate to three usernames |

The flow is **course values → template elements → certificates for the submitted usernames**. Course selection supplies data; it does not select recipients.

For example, Field Survey and Field Photography can share a template. Each course has its own workshop title and topics. Select Field Survey when issuing the first batch, then Field Photography for the next. Each certificate uses the selected course's values while retaining the same layout.

## Prepare a reusable template

1. Create the course custom fields that hold the variable certificate information. For multiline wording, use **Certificate Multitool – Custom Field** (`customfield_multiline`).
2. Fill the fields in each source course's settings. Decide which information belongs in the course and which stays fixed in the template.
3. In Certificate manager, add **Certificate Multitool – Cert. Element** (`certificateelement_coursefieldtext`) for each course text block. Select its course field and set the position, width, font and alignment.
4. For a course-specific signature or image, add the **Image from course field** element (`certificateelement_coursefieldimg`) with a supported course image field. Install its corresponding course field plugin where needed. A standard template Image element uses its template image instead.
5. Add the recipient name and a date element configured to show the **issue date**. Date and Flexible Date can both display the date chosen during bulk issuing. A date element configured for another date source continues to show that source.
6. Preview the template with a representative course. Check long wording as well as short wording. A designer's preview course is only a preview setting: choose the actual source course again in Bulk certificate issue.

The Multitool plugins are separately installed components. Bulk certificate issue can also use an ordinary, self-contained certificate template.

## Choose the certificate source

Open **Site administration → Certificates → Bulk certificate issue → Issue certificates**. There is also a direct **Bulk certificate issue** link under **Plugins → Local plugins**.

| Certificate source | Use it when… | What to select |
| --- | --- | --- |
| **Template from certificate manager** | You want to issue directly from a template | A template and, if it needs course values, a source course |
| **Certificate activity from chosen course** | The certificate should belong to an existing course certificate activity | A source course, **Load course activities**, then its certificate activity |

Activity mode uses the activity's actual template and expiry rules. Its certificate records are recognised by the course activity. Activities using the same template in the same course share their issued certificates. Direct template issuing remains separate from activity automation.

**Without a source course:** leave the course empty and use **Template from certificate manager**. Recipient names and the issue date still work. Put all course-specific information directly in the template. A template referencing Multitool course text or image fields requires a source course and will be blocked without one.

## Check and issue

1. Select **Check course fields**. It lists the course text and image fields referenced by the selected template and identifies missing values, deleted fields or unusable images. Fill the listed values in the source course and check again. Unused fields can stay empty.
2. Enter one username per line. Alternatively, upload a CSV or text file with usernames in the first column and no heading row.
3. Leave **Issue date** disabled for the actual issue time, or enable it and choose today or an earlier date. The selected day uses the issuing administrator's Moodle time zone. In activity mode, relative validity starts on this date; a fixed expiry date remains fixed.
4. Leave **Email certificates as PDF attachments** off for download-only delivery. Select it if each newly issued certificate should receive one PDF email.
5. Select **Issue certificates**. The course field check runs again before the batch creates certificates or sends email. Any missing required course value blocks the whole batch.
6. Review the result and download individual PDFs, all available PDFs as a ZIP, or a ZIP containing selected entries. Use **View batches** to return to earlier results.

This is manual administrative issuing. It does not require activity access restrictions, grades or completion conditions to be met, and it does not change enrolments, grades or learning records. Check the recipient list and your organisation's issuing rules before submitting it.

## Existing certificates, email and later edits

Bulk issuing normally reuses existing certificates. Activity mode also reuses expired, unarchived certificates; direct template mode reuses valid, unarchived certificates for the same source course and template. Without a course, the corresponding global certificate is reused. Reused certificates keep their existing date and PDF and are not emailed again.

To create a new certificate with a different date or updated course values, select **Issue another certificate even when one already exists**. Earlier records and PDFs remain available.

Course text and supported images are saved with each new certificate. Later course edits do not update it. Stored PDFs remain unchanged; regenerating a PDF can apply later template layout changes.

Optional email uses Moodle's existing mail settings and attaches the stored PDF. Bulk issuing suppresses the normal certificate issue notification to avoid a second email from the same action. Other independent course automation still follows its own settings. A delivery failure is reported separately; the issued PDF remains available.

## Access and installation

Moodle 4.5–5.3 is supported. Install Tool Certificate and Course Certificate as described in the [README](../README.md#installation-and-permissions), plus the Multitool components used by your template.

The issuing role needs Bulk certificate issue and native certificate permissions. A source course also requires course access; activity mode requires permission to view its certificate report. Batch management and PDF/ZIP downloads have separate capabilities. See the README for the exact capability names.
