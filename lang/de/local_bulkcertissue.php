<?php
// This file is part of Moodle - http://moodle.org/
// Copyright (c) 2026 Andreas Giesen. All rights reserved.
// Licensed under the 108design Software License. See LICENSE.md.
/**
 * @package local_bulkcertissue
 * @copyright 2026 Andreas Giesen
 * @license 108design Software License; see LICENSE.md.
 */

$string['actions'] = 'Aktionen';
$string['activityneedscourse'] = 'Wählen Sie einen Quellkurs, um eine Zertifikatsaktivität zu verwenden.';
$string['adminuser'] = 'Ausgestellt von';
$string['alreadyissuedcount'] = 'Bereits ausgestellt';
$string['batch'] = 'Auftrag';
$string['batchdetails'] = 'Auftragsdetails';
$string['batches'] = 'Aufträge';
$string['batchid'] = 'Auftrags-ID';
$string['bulkcertissue:download'] = 'Zertifikats-PDFs und ZIP-Archive herunterladen';
$string['bulkcertissue:issue'] = 'Zertifikate gesammelt ausstellen';
$string['bulkcertissue:manage'] = 'Aufträge zur Zertifikatsausstellung verwalten';
$string['certificateactivity'] = 'Zertifikatsaktivität';
$string['certificateactivity_help'] = 'Wählen Sie einen Quellkurs aus und klicken Sie anschließend auf „Kursaktivitäten laden“. Die gewählte Aktivität liefert ihre Vorlage und Ablaufregeln.';
$string['checktemplate'] = 'Kursfelder prüfen';
$string['course'] = 'Quellkurs (optional)';
$string['course_help'] = 'Ein Quellkurs liefert Kursfelder, Kursbilder und weitere unterstützte Kursdaten. Für eine Kursaktivität oder eine Vorlage mit Kursfeldern ist er erforderlich. Lassen Sie die Auswahl leer, wenn die Vorlage alle Kursangaben bereits enthält.';
$string['coursefield'] = 'Kursfeld';
$string['coursescope'] = 'Der Quellkurs liefert die Kursdaten. Ohne Quellkurs müssen die Kursangaben bereits in der Vorlage stehen. Namen und Ausstellungsdatum werden automatisch ergänzt.';
$string['csvfile'] = 'Datei mit Anmeldenamen';
$string['csvfile_help'] = 'Laden Sie eine CSV- oder Textdatei mit einem Anmeldenamen pro Zeile oder in der ersten Spalte hoch. Komma und Semikolon sind als Trennzeichen möglich. Verwenden Sie keine Kopfzeile.';
$string['date'] = 'Verarbeitungszeitpunkt';
$string['delivery'] = 'Versand';
$string['downloadallzip'] = 'Alle PDFs herunterladen (ZIP)';
$string['downloadpdf'] = 'PDF herunterladen';
$string['downloadselectedzip'] = 'Ausgewählte PDFs herunterladen (ZIP)';
$string['downloadzip'] = 'ZIP herunterladen';
$string['emailbody'] = 'Guten Tag {$a->fullname},

Ihr Zertifikat ist als PDF beigefügt.

Ihre Zertifikate finden Sie auch in Moodle: {$a->mycertificatesurl}';
$string['emailfailedcount'] = 'E-Mail-Fehler';
$string['emailsentcount'] = 'E-Mails gesendet';
$string['emailsubject'] = 'Ihr Zertifikat wurde ausgestellt';
$string['failedcount'] = 'Fehlgeschlagen';
$string['help_delivery'] = 'E-Mail-Versand';
$string['help_delivery_article'] = '<p><strong>„Zertifikate als PDF-Anhang per E-Mail senden“</strong> ist optional und standardmäßig ausgeschaltet. Pro neuem Zertifikat wird eine E-Mail mit dem gespeicherten PDF versendet. Wiederverwendete Zertifikate werden nicht erneut versendet. Über die ausdrückliche erneute Ausstellung können Sie ein weiteres Zertifikat erstellen und versenden.</p><p>Die normale Ausstellungsbenachrichtigung des Zertifikatswerkzeugs wird für den Auftrag unterdrückt und erzeugt keine zweite E-Mail. Persönliche und systemweite Versandeinstellungen bleiben unverändert. Andere Aktivitätsautomatiken bleiben unabhängig.</p><p>Bei einem E-Mail-Fehler bleibt das Zertifikat als PDF und ZIP verfügbar. Der Auftrag weist den Versandfehler gesondert aus.</p>';
$string['help_delivery_help'] = 'Aktivieren Sie „Zertifikate als PDF-Anhang per E-Mail senden“, um jedes neu ausgestellte Zertifikat per E-Mail zu versenden.';
$string['help_help'] = 'Zertifikatshilfe';
$string['help_input'] = 'Anmeldenamen und Vorlage';
$string['help_input_article'] = '<p>Wählen Sie für eine CSV- oder Textdatei <strong>„Datei hochladen“</strong>. Wählen Sie für die direkte Eingabe <strong>„Anmeldenamen eingeben“</strong>. Die erste CSV-Spalte enthält den Anmeldenamen. Komma und Semikolon sind als Trennzeichen möglich. Verwenden Sie keine Kopfzeile.</p><p>Die Liste bestimmt die Personen. Eine Kursauswahl wählt die eingeschriebenen Personen nicht automatisch aus. Unbekannte und doppelte Anmeldenamen erscheinen im Auftragsergebnis.</p>';
$string['help_input_help'] = 'Laden Sie Anmeldenamen hoch oder geben Sie einen Anmeldenamen pro Zeile ein.';
$string['help_issuedate'] = 'Ausstellungsdatum';
$string['help_issuedate_article'] = '<p>Aktivieren Sie <strong>„Ausstellungsdatum“</strong> und wählen Sie das heutige Datum oder ein früheres Datum. Es wird um Mitternacht in Ihrer Moodle-Zeitzone gespeichert. Ohne Auswahl gilt der tatsächliche Ausstellungszeitpunkt.</p><p>Das normale Datumselement und Flexible Date verwenden diesen Wert bei der Einstellung „Ausstellungsdatum“. Fester Text und Vorlagenvorschauen behalten ihr eigenes Verhalten. Im Aktivitätsmodus beginnt eine relative Gültigkeitsdauer am gewählten Ausstellungsdatum; ein festes Ablaufdatum bleibt unverändert.</p><p>Das Auftragsprotokoll behält den tatsächlichen Verarbeitungszeitpunkt. Übersprungene Zertifikate behalten ihr bisheriges Datum und ihre Dateien.</p><p>Mit „Kursabschlussdatum der jeweiligen Person verwenden“ gilt der genaue gespeicherte Abschlusszeitpunkt im Quellkurs. Die manuelle Datumsauswahl wird deaktiviert. Beim ersten Absenden erscheint eine schreibfreie Empfängerprüfung; erneutes Absenden bestätigt die Ausstellung. Fehlende, leere oder zukünftige Abschlussdaten werden ausgelassen und im Ergebnis protokolliert. Die Anzeige verwendet Ihre Moodle-Zeitzone, ohne den gespeicherten Zeitpunkt auf Mitternacht zu runden. Relative Aktivitätsgültigkeit beginnt am jeweiligen Abschlusszeitpunkt; feste Ablaufdaten bleiben erhalten. Bestehende Zertifikate behalten ohne ausdrückliche Neuausstellung ihre Daten und PDFs.</p>';
$string['help_issuedate_help'] = 'Ein gemeinsames Ausstellungsdatum oder das gespeicherte Kursabschlussdatum der jeweiligen Person verwenden.';
$string['help_manual'] = 'Manuelle administrative Ausstellung';
$string['help_manual_article'] = '<p><strong>„Zertifikate ausstellen“</strong> ist eine manuelle administrative Aktion für die übermittelten Anmeldenamen. Zugangsvoraussetzungen, Bewertungen und Abschlussbedingungen der Aktivität werden nicht als Ausstellungsbedingung verwendet. Die Kursfeldprüfung gilt weiterhin.</p><p>Die ausstellende Person benötigt das Bulk-Ausstellungsrecht und native Zertifikatsrechte. Ein Quellkurs erfordert zusätzlich Kurszugriff; der Aktivitätsmodus erfordert Zugriff auf den Zertifikatsbericht. Kursabschluss, Aktivitätsabschluss, Bewertungen und Einschreibungen bleiben unverändert.</p>';
$string['help_manual_help'] = 'Die Bulk-Ausstellung übergeht Zugangsvoraussetzungen und Abschlussbedingungen der Aktivität. Sie ändert keine Lernnachweise.';
$string['help_more'] = 'Mehr dazu im Hilfepanel';
$string['help_preflight'] = 'Kursfelder prüfen';
$string['help_preflight_article'] = '<p><strong>„Kursfelder prüfen“</strong> prüft die Kursfeldtexte und Kursbilder der gewählten Certificate-Multitool-Vorlage. Die Prüfung listet fehlende Werte, fehlende Bilder, gelöschte Felder und Felder ohne erforderlichen Quellkurs auf. Sie prüft die verwendeten Werte auch dann, wenn das Kursfeld in Moodle optional ist. Die Prüfung stellt keine Zertifikate aus und versendet keine E-Mails.</p><p><strong>„Zertifikate ausstellen“</strong> wiederholt die Prüfung auf dem Server. Fehlende Werte sperren den gesamten Auftrag, bevor Zertifikate oder E-Mails erzeugt werden. Nicht verwendete Kursfelder müssen nicht gefüllt sein.</p><p>Name und Ausstellungsdatum benötigen keinen Kurs. Das normale Datumselement und Flexible Date können den tatsächlichen Ausstellungszeitpunkt oder das optional gewählte Datum verwenden.</p>';
$string['help_preflight_help'] = 'Listet fehlende Kurstexte und Kursbilder vor der Ausstellung und dem Versand auf.';
$string['help_reissue'] = 'Zertifikate erneut ausstellen';
$string['help_reissue_article'] = '<p>Standardmäßig wird ein vorhandenes Zertifikat derselben Person, desselben Kurses, derselben Vorlage und derselben Quelle verwendet. Der Aktivitätsmodus folgt der Kursaktivität und erkennt auch abgelaufene, nicht archivierte Zertifikate. Im Vorlagenmodus werden gültige, nicht archivierte Zertifikate verwendet.</p><p><strong>„Weiteres Zertifikat ausstellen, auch wenn bereits eines vorhanden ist“</strong> erstellt ein neues Zertifikat und erhält das bisherige. Die Kursaktivität erkennt im Aktivitätsmodus das neueste Zertifikat.</p>';
$string['help_reissue_help'] = 'Die erneute Ausstellung erstellt ein weiteres Zertifikat und erhält das bisherige Zertifikat.';
$string['help_results'] = 'Ergebnisse und Downloads';
$string['help_results_article'] = '<p>Unter <strong>„Aufträge anzeigen“</strong> wählen Sie eine Zertifikatsvorlage und einen Status aus. Klicken Sie anschließend auf <strong>„Filter“</strong>. Die Liste zeigt Verarbeitungszeit, Vorlage mit Quellkurs, ausstellende Person und Status. Über das Symbol <strong>„Auftrag anzeigen“</strong> öffnen Sie die Ergebnisse; über <strong>„ZIP herunterladen“</strong> laden Sie den Auftrag herunter. Beim Blättern bleiben die Filter erhalten.</p><p>Auf der Auftragsseite stehen unter <strong>„Zertifikate“</strong> zuerst die Empfänger/innen mit ihren Ergebnissen. Die Zeilensymbole öffnen ein Zertifikat oder laden es herunter. Name und Anmeldename stehen in getrennten Spalten, damit die Liste kompakt bleibt. Wählen Sie Einträge einzeln oder alle über die Auswahlbox im Tabellenkopf. Klicken Sie anschließend unter der Liste auf <strong>„Ausgewählte PDFs herunterladen (ZIP)“</strong>. Mindestens eine Auswahl ist nötig.</p><p>Unter <strong>„Auftragsdetails“</strong> stehen Zähler, Quelle, Ausstellungsdatum und Versandinformationen. Positive Zahlen für Ausstellung, Wiederverwendung und Versand sind grün; Fehler größer null sind rot. Die Beschriftung benennt jeden Wert zusätzlich. Beide Bereiche sind zunächst geöffnet und lassen sich über ihre Überschriften zuklappen. Bei einem Auftrag mit Fehlern prüfen Sie die Meldungen der Empfänger/innen und die Zähler.</p><p>Downloads benötigen das Bulk-Downloadrecht und das native Recht zum Anzeigen aller Zertifikate im betreffenden Kurs. Wiederverwendete Einträge liefern das ursprüngliche Zertifikat mit dessen Datum. Alte Aufträge behalten ihre Datensätze und Dateien.</p>';
$string['help_results_help'] = 'Öffnen Sie einen Auftrag, um die einzelnen Ergebnisse und Zähler anzuzeigen. Wählen Sie einzelne oder alle Zertifikate und laden Sie die ausgewählten PDFs unter der Liste herunter.';
$string['help_target'] = 'Zertifikatsquelle und Kursdaten';
$string['help_target_article'] = '<p><strong>„Zertifikatsaktivität aus dem gewählten Kurs“</strong> verwendet Vorlage und Ablaufregeln der Aktivität. Wählen Sie einen Quellkurs aus und klicken Sie anschließend auf <strong>„Kursaktivitäten laden“</strong>. Die Aktivität erkennt die ausgestellten Zertifikate. Aktivitäten mit derselben Vorlage im selben Kurs teilen sich ihre Ausstellungsdatensätze.</p><p><strong>„Vorlage aus der Zertifikatsverwaltung“</strong> erlaubt eine unabhängige Vorlagenauswahl. Wenn Sie einen Quellkurs auswählen, liefert dieser die Kursdaten. Verwenden Sie ohne Kursdaten eine Vorlage, in der die Kursangaben direkt eingetragen sind. Namen und Ausstellungsdatum funktionieren in beiden Fällen.</p><p>Bulk Certificate Issue arbeitet mit <strong>Certificate Multitool</strong> zusammen: Eine gemeinsame Basisvorlage kann gespeicherte Texte und Bilder aus verschiedenen Quellkursen verwenden. Die Kurswerte werden bei der Ausstellung gespeichert. Spätere Kursänderungen aktualisieren bestehende Zertifikate nicht.</p><p>Die unabhängige Vorlagenausstellung ist von der automatischen Aktivitätsausstellung getrennt. Wählen Sie die Aktivitätsquelle, wenn das Zertifikat in einer vorhandenen Aktivität zählen soll.</p>';
$string['help_target_help'] = 'Wählen Sie die Herkunft der Vorlage. Der optionale Quellkurs liefert die Kursdaten.';
$string['help_topics'] = 'Hilfethemen';
$string['inputcount'] = 'Übermittelt';
$string['inputmode'] = 'Eingabemodus';
$string['inputmode_csv'] = 'Datei hochladen';
$string['inputmode_help'] = 'Wählen Sie „Datei hochladen“, wenn Ihre Anmeldenamen in einer CSV- oder Textdatei vorliegen. Wählen Sie für die direkte Eingabe „Anmeldenamen eingeben“ und tragen Sie einen Anmeldenamen pro Zeile ein.';
$string['inputmode_textarea'] = 'Anmeldenamen eingeben';
$string['invalidactivity'] = 'Die ausgewählte Zertifikatsaktivität ist nicht verfügbar.';
$string['invalidcourse'] = 'Wählen Sie einen Kurs außer der Startseite.';
$string['invalidinput'] = 'Geben Sie die Anmeldenamen im ausgewählten Eingabemodus an.';
$string['invalidissuedate'] = 'Wählen Sie das heutige Datum oder ein früheres Datum.';
$string['invalidtarget'] = 'Wählen Sie entweder eine zugängliche Vorlage oder eine Zertifikatsaktivität aus dem gewählten Quellkurs.';
$string['invalidtemplate'] = 'Wählen Sie eine verfügbare Zertifikatsvorlage.';
$string['issue'] = 'Zertifikat';
$string['issuecertificates'] = 'Zertifikate ausstellen';
$string['issuedate'] = 'Ausstellungsdatum';
$string['issuedate_actual'] = 'Tatsächlicher Ausstellungszeitpunkt';
$string['issuedate_help'] = 'Aktivieren Sie dieses Feld, um das gewählte Datum für alle neuen Zertifikate dieses Auftrags zu verwenden. Ohne Auswahl gilt der tatsächliche Ausstellungszeitpunkt. Für das gewählte Datum gilt Ihre Moodle-Zeitzone.';
$string['issuedcount'] = 'Ausgestellt';
$string['itemstatus_alreadyissued'] = 'Bereits ausgestellt';
$string['itemstatus_duplicateininput'] = 'Doppelter Anmeldename in der Eingabe';
$string['itemstatus_emailed'] = 'Ausgestellt und per E-Mail versendet';
$string['itemstatus_emailfailed'] = 'Ausgestellt, E-Mail-Versand fehlgeschlagen';
$string['itemstatus_failed'] = 'Fehlgeschlagen';
$string['itemstatus_issued'] = 'Ausgestellt';
$string['itemstatus_notfound'] = 'Nutzerkonto nicht gefunden';
$string['loadcourse'] = 'Kursaktivitäten laden';
$string['manualissue'] = 'Manuelle Ausstellung';
$string['manualissue_summary'] = 'Stellt Zertifikate manuell für die übermittelten Anmeldenamen aus. Zugangsvoraussetzungen und Abschlussbedingungen der Aktivität werden nicht geprüft. Lernnachweise bleiben unverändert.';
$string['message'] = 'Meldung';
$string['missingcoursevalues'] = 'Es wurden keine Zertifikate ausgestellt oder versendet. Ergänzen Sie zuerst diese Vorlagenwerte: {$a}';
$string['missingdependency'] = 'Eine erforderliche Abhängigkeit fehlt: {$a}';
$string['nobatches'] = 'Es wurden keine Aufträge gefunden.';
$string['nobatchitems'] = 'Dieser Auftrag enthält keine Einträge.';
$string['nocourse'] = 'Ohne Quellkurs';
$string['notemplates'] = 'Es sind keine für Sie verfügbaren Zertifikatsvorlagen vorhanden.';
$string['nothingtodownload'] = 'Es stehen keine Zertifikats-PDFs zum Herunterladen bereit.';
$string['optionaldelivery'] = 'Eine E-Mail mit dem gespeicherten PDF wurde für jedes neue Zertifikat angefordert.';
$string['pluginname'] = 'Bulk Certificate Issue';
$string['preflight_emptyvalue'] = 'Wert oder verwendbares Bild fehlt';
$string['preflight_missingfield'] = 'Referenziertes Feld existiert nicht mehr';
$string['preflight_nocourse'] = 'Quellkurs erforderlich';
$string['preflight_ready'] = 'Vorhanden';
$string['preflightblocked'] = 'Erforderliche Vorlagenwerte fehlen. Füllen Sie die aufgeführten Kursfelder oder wählen Sie einen passenden Quellkurs, bevor Sie Zertifikate ausstellen.';
$string['preflightready'] = 'Die Kursfeldprüfung war erfolgreich. Durch diese Prüfung wurden keine Zertifikate ausgestellt oder versendet.';
$string['preflighttitle'] = 'Prüfung der Kursfelder';
$string['privacy:metadata'] = 'Bulk Certificate Issue speichert Auftragsprotokolle und das Ergebnis je übermitteltem Anmeldenamen.';
$string['privacy:metadata:local_bulkcertissue_batch_items'] = 'Das Verarbeitungsergebnis je Anmeldename eines Auftrags.';
$string['privacy:metadata:local_bulkcertissue_batch_items:batchid'] = 'Die ID des zugehörigen Auftrags.';
$string['privacy:metadata:local_bulkcertissue_batch_items:issueid'] = 'Die ID des ausgestellten Zertifikats, sofern vorhanden.';
$string['privacy:metadata:local_bulkcertissue_batch_items:message'] = 'Die Verarbeitungsmeldung oder Fehlerbeschreibung.';
$string['privacy:metadata:local_bulkcertissue_batch_items:status'] = 'Der Verarbeitungsstatus des einzelnen Eintrags.';
$string['privacy:metadata:local_bulkcertissue_batch_items:targetuserid'] = 'Die ID des gefundenen Nutzerkontos.';
$string['privacy:metadata:local_bulkcertissue_batch_items:username'] = 'Der übermittelte Anmeldename.';
$string['privacy:metadata:local_bulkcertissue_batches'] = 'Protokolldaten eines Ausstellungsauftrags.';
$string['privacy:metadata:local_bulkcertissue_batches:inputmethod'] = 'Die Art der Übermittlung der Anmeldenamen.';
$string['privacy:metadata:local_bulkcertissue_batches:sendemail'] = 'Ob der optionale PDF-Mailversand angefordert wurde.';
$string['privacy:metadata:local_bulkcertissue_batches:status'] = 'Der Verarbeitungsstatus des Auftrags.';
$string['privacy:metadata:local_bulkcertissue_batches:summaryjson'] = 'Auftragssummen, optionales Ausstellungsdatum und Quellkurs, Aktivität oder Vorlage sowie Ausstellungs- und Versandoptionen.';
$string['privacy:metadata:local_bulkcertissue_batches:templateid'] = 'Die verwendete Zertifikatsvorlage.';
$string['privacy:metadata:local_bulkcertissue_batches:userid'] = 'Die ID der Person, die den Auftrag gestartet hat.';
$string['reissue'] = 'Weiteres Zertifikat ausstellen, auch wenn bereits eines vorhanden ist';
$string['reissue_help'] = 'Erstellt ein weiteres Zertifikat für diesen Kurs, diese Vorlage und diese Zertifikatsquelle. Das bisherige Zertifikat und sein Datum bleiben erhalten.';
$string['resolvedcount'] = 'Gefunden';
$string['resolveduser'] = 'Gefundenes Nutzerkonto';
$string['resultsummary'] = 'Auftragsergebnisse';
$string['select'] = 'Auswählen';
$string['selectcertificate'] = 'Zertifikat für {$a} auswählen';
$string['sendemail'] = 'Zertifikate als PDF-Anhang per E-Mail senden';
$string['sendemail_help'] = 'Sendet eine E-Mail mit dem gespeicherten PDF pro neuem Zertifikat. Wiederverwendete Zertifikate werden nicht erneut versendet. Die normale Ausstellungsbenachrichtigung wird für diesen Auftrag unterdrückt.';
$string['silentdelivery'] = 'Es wurde kein E-Mail-Versand angefordert. Die normale Ausstellungsbenachrichtigung wird für diesen Auftrag unterdrückt.';
$string['status'] = 'Status';
$string['status_completed'] = 'Abgeschlossen';
$string['status_completedwitherrors'] = 'Mit Fehlern abgeschlossen';
$string['submitissue'] = 'Zertifikate ausstellen';
$string['targetmode'] = 'Zertifikatsquelle';
$string['targetmode_activity'] = 'Zertifikatsaktivität aus dem gewählten Kurs';
$string['targetmode_template'] = 'Vorlage aus der Zertifikatsverwaltung';
$string['template'] = 'Zertifikatsvorlage';
$string['template_help'] = 'Wählen Sie eine Vorlage aus der Zertifikatsverwaltung. Ein optionaler Quellkurs liefert die Kursdaten. Verwenden Sie ohne Kursdaten eine Vorlage, in der die Kursangaben direkt eingetragen sind.';
$string['username'] = 'Anmeldename';
$string['usernames'] = 'Anmeldenamen';
$string['usernames_help'] = 'Geben Sie einen Anmeldenamen pro Zeile ein.';
$string['viewbatch'] = 'Auftrag anzeigen';
$string['viewbatches'] = 'Aufträge anzeigen';

$string['batchcertificates'] = 'Zertifikate';

$string['recipient'] = 'Empfänger/in';

$string['selectcertificatesfirst'] = 'Wählen Sie mindestens ein Zertifikat aus und klicken Sie anschließend auf „Ausgewählte PDFs herunterladen (ZIP)“.';

$string['usecompletiondate'] = 'Kursabschlussdatum der jeweiligen Person verwenden';
$string['usecompletiondate_help'] = 'Verwendet für jedes neue Zertifikat den gespeicherten Abschlusszeitpunkt im gewählten Quellkurs. Dadurch wird „Ausstellungsdatum“ deaktiviert. Prüfen Sie vor der Bestätigung die Empfängerliste. Personen ohne verwendbares Abschlussdatum werden ausgelassen. Vorhandene Zertifikate werden ohne ausdrückliche Neuausstellung wiederverwendet.';
$string['completionneedscourse'] = 'Wählen Sie einen Quellkurs, um Kursabschlussdaten zu verwenden.';
$string['completionmissing'] = 'Kein verwendbares gespeichertes Kursabschlussdatum. Ohne Zertifikatsausstellung ausgelassen.';
$string['itemstatus_completionmissing'] = 'Ausgelassen: kein verwendbares Kursabschlussdatum';
$string['completionpreview'] = 'Kursabschlussdaten prüfen';
$string['completionpreview_help'] = 'Es wurden noch keine Zertifikate ausgestellt. Prüfen Sie die folgende Empfängerliste und die Datumsangaben. Personen ohne verwendbares Abschlussdatum werden ausgelassen. Senden Sie das unveränderte Formular zur Bestätigung erneut ab. Änderungen an Quelle, Empfängerliste oder Optionen erfordern eine erneute Prüfung.';
$string['completionready'] = 'Bereit zur Ausstellung';
