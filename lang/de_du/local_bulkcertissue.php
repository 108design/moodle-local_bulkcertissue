<?php
// This file is part of Moodle - http://moodle.org/
// Copyright (c) 2026 Andreas Giesen. All rights reserved.
// Licensed under the 108design Software License. See LICENSE.md.
/**
 * @package local_bulkcertissue
 * @copyright 2026 Andreas Giesen
 * @license 108design Software License; see LICENSE.md.
 */

$string['activityneedscourse'] = 'Wähle einen Quellkurs, um eine Zertifikatsaktivität zu verwenden.';
$string['certificateactivity_help'] = 'Wähle einen Quellkurs aus und klicke anschließend auf „Kursaktivitäten laden“. Die gewählte Aktivität liefert ihre Vorlage und Ablaufregeln.';
$string['course_help'] = 'Ein Quellkurs liefert Kursfelder, Kursbilder und weitere unterstützte Kursdaten. Für eine Kursaktivität oder eine Vorlage mit Kursfeldern ist er erforderlich. Lass die Auswahl leer, wenn die Vorlage alle Kursangaben bereits enthält.';
$string['csvfile_help'] = 'Lade eine CSV- oder Textdatei mit einem Anmeldenamen pro Zeile oder in der ersten Spalte hoch. Komma und Semikolon sind als Trennzeichen möglich. Verwende keine Kopfzeile.';
$string['emailbody'] = 'Guten Tag {$a->fullname},

dein Zertifikat ist als PDF beigefügt.

Deine Zertifikate findest du auch in Moodle: {$a->mycertificatesurl}';
$string['emailsubject'] = 'Dein Zertifikat wurde ausgestellt';
$string['help_delivery_article'] = '<p><strong>„Zertifikate als PDF-Anhang per E-Mail senden“</strong> ist optional und standardmäßig ausgeschaltet. Pro neuem Zertifikat wird eine E-Mail mit dem gespeicherten PDF versendet. Wiederverwendete Zertifikate werden nicht erneut versendet. Über die ausdrückliche erneute Ausstellung kannst du ein weiteres Zertifikat erstellen und versenden.</p><p>Die normale Ausstellungsbenachrichtigung des Zertifikatswerkzeugs wird für den Auftrag unterdrückt und erzeugt keine zweite E-Mail. Persönliche und systemweite Versandeinstellungen bleiben unverändert. Andere Aktivitätsautomatiken bleiben unabhängig.</p><p>Bei einem E-Mail-Fehler bleibt das Zertifikat als PDF und ZIP verfügbar. Der Auftrag weist den Versandfehler gesondert aus.</p>';
$string['help_delivery_help'] = 'Aktiviere „Zertifikate als PDF-Anhang per E-Mail senden“, um jedes neu ausgestellte Zertifikat per E-Mail zu versenden.';
$string['help_input_article'] = '<p>Wähle für eine CSV- oder Textdatei <strong>„Datei hochladen“</strong>. Wähle für die direkte Eingabe <strong>„Anmeldenamen eingeben“</strong>. Die erste CSV-Spalte enthält den Anmeldenamen. Komma und Semikolon sind als Trennzeichen möglich. Verwende keine Kopfzeile.</p><p>Die Liste bestimmt die Personen. Eine Kursauswahl wählt die eingeschriebenen Personen nicht automatisch aus. Unbekannte und doppelte Anmeldenamen erscheinen im Auftragsergebnis.</p>';
$string['help_input_help'] = 'Lade Anmeldenamen hoch oder gib einen Anmeldenamen pro Zeile ein.';
$string['help_issuedate_article'] = '<p>Aktiviere <strong>„Ausstellungsdatum“</strong> und wähle das heutige Datum oder ein früheres Datum. Es wird um Mitternacht in deiner Moodle-Zeitzone gespeichert. Ohne Auswahl gilt der tatsächliche Ausstellungszeitpunkt.</p><p>Das normale Datumselement und Flexible Date verwenden diesen Wert bei der Einstellung „Ausstellungsdatum“. Fester Text und Vorlagenvorschauen behalten ihr eigenes Verhalten. Im Aktivitätsmodus beginnt eine relative Gültigkeitsdauer am gewählten Ausstellungsdatum; ein festes Ablaufdatum bleibt unverändert.</p><p>Das Auftragsprotokoll behält den tatsächlichen Verarbeitungszeitpunkt. Übersprungene Zertifikate behalten ihr bisheriges Datum und ihre Dateien.</p>';
$string['help_results_article'] = '<p>Unter <strong>„Aufträge anzeigen“</strong> wählst du eine Zertifikatsvorlage und einen Status aus. Klicke anschließend auf <strong>„Filter“</strong>. Die Liste zeigt Verarbeitungszeit, Vorlage mit Quellkurs, ausstellende Person und Status. Über das Symbol <strong>„Auftrag anzeigen“</strong> öffnest du die Ergebnisse; über <strong>„ZIP herunterladen“</strong> lädst du den Auftrag herunter. Beim Blättern bleiben die Filter erhalten.</p><p>Auf der Auftragsseite stehen unter <strong>„Zertifikate“</strong> zuerst die Empfänger/innen mit ihren Ergebnissen. Die Zeilensymbole öffnen ein Zertifikat oder laden es herunter. Name und Anmeldename stehen in getrennten Spalten, damit die Liste kompakt bleibt. Wähle Einträge einzeln oder alle über die Auswahlbox im Tabellenkopf. Klicke anschließend unter der Liste auf <strong>„Ausgewählte PDFs herunterladen (ZIP)“</strong>. Mindestens eine Auswahl ist nötig.</p><p>Unter <strong>„Auftragsdetails“</strong> stehen Zähler, Quelle, Ausstellungsdatum und Versandinformationen. Positive Zahlen für Ausstellung, Wiederverwendung und Versand sind grün; Fehler größer null sind rot. Die Beschriftung benennt jeden Wert zusätzlich. Beide Bereiche sind zunächst geöffnet und lassen sich über ihre Überschriften zuklappen. Bei einem Auftrag mit Fehlern prüfst du die Meldungen der Empfänger/innen und die Zähler.</p><p>Downloads benötigen das Bulk-Downloadrecht und das native Recht zum Anzeigen aller Zertifikate im betreffenden Kurs. Wiederverwendete Einträge liefern das ursprüngliche Zertifikat mit dessen Datum. Alte Aufträge behalten ihre Datensätze und Dateien.</p>';
$string['help_results_help'] = 'Öffne einen Auftrag, um die einzelnen Ergebnisse und Zähler anzuzeigen. Wähle einzelne oder alle Zertifikate und lade die ausgewählten PDFs unter der Liste herunter.';
$string['help_target_article'] = '<p><strong>„Zertifikatsaktivität aus dem gewählten Kurs“</strong> verwendet Vorlage und Ablaufregeln der Aktivität. Wähle einen Quellkurs aus und klicke anschließend auf <strong>„Kursaktivitäten laden“</strong>. Die Aktivität erkennt die ausgestellten Zertifikate. Aktivitäten mit derselben Vorlage im selben Kurs teilen sich ihre Ausstellungsdatensätze.</p><p><strong>„Vorlage aus der Zertifikatsverwaltung“</strong> erlaubt eine unabhängige Vorlagenauswahl. Wenn du einen Quellkurs auswählst, liefert dieser die Kursdaten. Verwende ohne Kursdaten eine Vorlage, in der die Kursangaben direkt eingetragen sind. Namen und Ausstellungsdatum funktionieren in beiden Fällen.</p><p>Bulk Certificate Issue arbeitet mit <strong>Certificate Multitool</strong> zusammen: Eine gemeinsame Basisvorlage kann gespeicherte Texte und Bilder aus verschiedenen Quellkursen verwenden. Die Kurswerte werden bei der Ausstellung gespeichert. Spätere Kursänderungen aktualisieren bestehende Zertifikate nicht.</p><p>Die unabhängige Vorlagenausstellung ist von der automatischen Aktivitätsausstellung getrennt. Wähle die Aktivitätsquelle, wenn das Zertifikat in einer vorhandenen Aktivität zählen soll.</p>';
$string['help_target_help'] = 'Wähle die Herkunft der Vorlage. Der optionale Quellkurs liefert die Kursdaten.';
$string['inputmode_help'] = 'Wähle „Datei hochladen“, wenn deine Anmeldenamen in einer CSV- oder Textdatei vorliegen. Wähle für die direkte Eingabe „Anmeldenamen eingeben“ und trage einen Anmeldenamen pro Zeile ein.';
$string['invalidcourse'] = 'Wähle einen Kurs außer der Startseite.';
$string['invalidinput'] = 'Gib die Anmeldenamen im ausgewählten Eingabemodus an.';
$string['invalidissuedate'] = 'Wähle das heutige Datum oder ein früheres Datum.';
$string['invalidtarget'] = 'Wähle entweder eine zugängliche Vorlage oder eine Zertifikatsaktivität aus dem gewählten Quellkurs.';
$string['invalidtemplate'] = 'Wähle eine verfügbare Zertifikatsvorlage.';
$string['issuedate_help'] = 'Aktiviere dieses Feld, um das gewählte Datum für alle neuen Zertifikate dieses Auftrags zu verwenden. Ohne Auswahl gilt der tatsächliche Ausstellungszeitpunkt. Für das gewählte Datum gilt deine Moodle-Zeitzone.';
$string['missingcoursevalues'] = 'Es wurden keine Zertifikate ausgestellt oder versendet. Ergänze zuerst diese Vorlagenwerte: {$a}';
$string['notemplates'] = 'Es sind keine für dich verfügbaren Zertifikatsvorlagen vorhanden.';
$string['preflightblocked'] = 'Erforderliche Vorlagenwerte fehlen. Fülle die aufgeführten Kursfelder oder wähle einen passenden Quellkurs, bevor du Zertifikate ausstellst.';
$string['template_help'] = 'Wähle eine Vorlage aus der Zertifikatsverwaltung. Ein optionaler Quellkurs liefert die Kursdaten. Verwende ohne Kursdaten eine Vorlage, in der die Kursangaben direkt eingetragen sind.';
$string['usernames_help'] = 'Gib einen Anmeldenamen pro Zeile ein.';

$string['selectcertificatesfirst'] = 'Wähle mindestens ein Zertifikat aus und klicke anschließend auf „Ausgewählte PDFs herunterladen (ZIP)“.';
