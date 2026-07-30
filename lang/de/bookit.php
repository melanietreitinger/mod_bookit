<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Plugin strings are defined here.
 *
 * @package     mod_bookit
 * @category    string
 * @copyright   2024 Melanie Treitinger, Ruhr-Universität Bochum <melanie.treitinger@ruhr-uni-bochum.de>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allfaculties'] = 'Alle Fakultäten';
$string['allrooms'] = 'Alle Räume';
$string['allstatuses'] = 'Alle Status';
$string['back_to_overview'] = 'Zurück zur Übersicht';
$string['before_due'] = 'Vor Fälligkeit';
$string['blocker_add'] = 'Blocker hinzufügen';
$string['blocker_edit'] = 'Blocker bearbeiten';
$string['blocker_end'] = 'Ende';
$string['blocker_globally'] = 'Global';
$string['blocker_start'] = 'Anfang';
$string['booking:resource_amount'] = 'Anzahl';
$string['booking:resource_amount_invalid'] = 'Angeforderte Anzahl ({$a->requested}) überschreitet verfügbare Anzahl ({$a->available})';
$string['booking:resource_amount_too_low'] = 'Anzahl muss mindestens 1 sein';
$string['booking:resource_max'] = 'Max.: {$a}';
$string['booking:resource_room_conflict'] = 'Der gewählte Raum stellt nicht alle gebuchten Ressourcen zur Verfügung. Nutzen Sie die Raumübersicht, um einen Überblick über die Räume und die jeweiligen verfügbaren Ressourcen zu erhalten.';
$string['bookingstatus_action_reactivate'] = 'Als neue Anfrage reaktivieren';
$string['bookingstatus_body_cancelled'] = 'Nachrichtentext für Storniert';
$string['bookingstatus_body_confirmed'] = 'Nachrichtentext für Bestätigt';
$string['bookingstatus_body_default_cancelled'] = 'Vielen Dank für Ihre Anfrage "###EVENTNAME###" für ###BOOKINGDATE###. Leider müssen wir die Anfrage aufgrund bestimmter Umstände ablehnen.';
$string['bookingstatus_body_default_confirmed'] = 'Vielen Dank für Ihre Anfrage "###EVENTNAME###" für ###BOOKINGDATE###. Gerne bestätigen wir Ihre Buchung.';
$string['bookingstatus_body_default_inprogress'] = 'Vielen Dank für Ihre Anfrage "###EVENTNAME###" für ###BOOKINGDATE###. Einige Ressourcen werden noch geprüft, Sie werden in Kürze benachrichtigt.';
$string['bookingstatus_body_default_new'] = 'Vielen Dank für Ihre Buchungsanfrage "###EVENTNAME###" für ###BOOKINGDATE###. Wir haben Ihre Anfrage erhalten und prüfen sie in Kürze.';
$string['bookingstatus_body_default_rejected'] = 'Vielen Dank für Ihre Anfrage "###EVENTNAME###" für ###BOOKINGDATE###. Leider müssen wir die Anfrage aufgrund bestimmter Umstände ablehnen.';
$string['bookingstatus_body_desc'] = 'Unterstützte Platzhalter: ###EVENTNAME### und ###BOOKINGDATE###. Weitere unterstützte Platzhalter: ###BOOKINGSTATUS###, ###OLDBOOKINGSTATUS###, ###EVENTURL###, ###ROOM###, ###STARTTIME###, ###ENDTIME###, ###BOOKINGPERSON###, ###PERSONINCHARGE###, ###OTHEREXAMINERS###.';
$string['bookingstatus_body_inprogress'] = 'Nachrichtentext für In Bearbeitung';
$string['bookingstatus_body_new'] = 'Nachrichtentext für Neu';
$string['bookingstatus_body_rejected'] = 'Nachrichtentext für Abgelehnt';
$string['bookingstatus_enabled_cancelled'] = 'Nachricht für Storniert senden';
$string['bookingstatus_enabled_confirmed'] = 'Nachricht für Bestätigt senden';
$string['bookingstatus_enabled_inprogress'] = 'Nachricht für In Bearbeitung senden';
$string['bookingstatus_enabled_new'] = 'Nachricht für Neu senden';
$string['bookingstatus_enabled_rejected'] = 'Nachricht für Abgelehnt senden';
$string['bookingstatus_notification_body_default'] = 'Die Buchungsanfrage "###EVENTNAME###" wurde auf "###BOOKINGSTATUS###" gesetzt.'
        . "\n\n"
        . 'Raum: ###ROOM###'
        . "\n"
        . 'Beginn: ###STARTTIME###'
        . "\n"
        . 'Ende: ###ENDTIME###'
        . "\n"
        . 'Buchende Person: ###BOOKINGPERSON###'
        . "\n"
        . 'Verantwortliche Person: ###PERSONINCHARGE###'
        . "\n"
        . 'Weitere Prüfende: ###OTHEREXAMINERS###'
        . "\n\n"
        . 'Buchung öffnen: ###EVENTURL###';
$string['bookingstatus_notification_closing'] = "Freundliche Grüße\nIhr BookIt-Team";
$string['bookingstatus_notification_greeting'] = 'Guten Tag,';
$string['bookingstatus_notifications_desc'] = 'Empfänger und Nachrichtenvorlagen für Änderungen am Buchungsstatus konfigurieren.';
$string['bookingstatus_notifications_heading'] = 'Benachrichtigungen zum Buchungsstatus';
$string['bookingstatus_notify_bookingperson'] = 'Buchende Person benachrichtigen';
$string['bookingstatus_notify_bookingperson_desc'] = 'Sendet Statusänderungen an die Person, die die Buchungsanfrage erstellt hat.';
$string['bookingstatus_notify_otherexaminers'] = 'Weitere Prüfende benachrichtigen';
$string['bookingstatus_notify_otherexaminers_desc'] = 'Sendet Statusänderungen an alle weiteren Prüfenden der Buchungsanfrage.';
$string['bookingstatus_notify_personincharge'] = 'Verantwortliche Person benachrichtigen';
$string['bookingstatus_notify_personincharge_desc'] = 'Sendet Statusänderungen an die verantwortliche Person.';
$string['bookingstatus_notify_serviceteam'] = 'Service-Team benachrichtigen';
$string['bookingstatus_notify_serviceteam_desc'] = 'Sendet Statusänderungen an User mit der Rolle "Service-Team"';
$string['bookingstatus_service_addresses'] = 'Service-Adressen für Buchungsanfragen';
$string['bookingstatus_service_addresses_desc'] = 'E-Mail-Adressen, die Statusänderungen zusätzlich zu den Service-Team-Nutzern erhalten sollen (getrennt durch Komma, Semikolon oder Leerzeichen).';
$string['bookingstatus_service_recipient_firstname'] = 'Universität';
$string['bookingstatus_service_recipient_lastname'] = 'Service';
$string['bookingstatus_subject_cancelled'] = 'Betreff für Storniert';
$string['bookingstatus_subject_confirmed'] = 'Betreff für Bestätigt';
$string['bookingstatus_subject_default_cancelled'] = 'Buchungsanfrage storniert: ###EVENTNAME### am ###BOOKINGDATE###';
$string['bookingstatus_subject_default_confirmed'] = 'Buchungsanfrage bestätigt: ###EVENTNAME### am ###BOOKINGDATE###';
$string['bookingstatus_subject_default_inprogress'] = 'Buchungsanfrage in Bearbeitung: ###EVENTNAME### am ###BOOKINGDATE###';
$string['bookingstatus_subject_default_new'] = 'Buchungsanfrage eingegangen: ###EVENTNAME### am ###BOOKINGDATE###';
$string['bookingstatus_subject_default_rejected'] = 'Buchungsanfrage abgelehnt: ###EVENTNAME### am ###BOOKINGDATE###';
$string['bookingstatus_subject_desc'] = 'Unterstützte Platzhalter: ###EVENTNAME###, ###BOOKINGDATE###, ###BOOKINGSTATUS###, ###OLDBOOKINGSTATUS###, ###EVENTURL###, ###ROOM###, ###STARTTIME###, ###ENDTIME###, ###BOOKINGPERSON###, ###PERSONINCHARGE###, ###OTHEREXAMINERS###.';
$string['bookingstatus_subject_inprogress'] = 'Betreff für In Bearbeitung';
$string['bookingstatus_subject_new'] = 'Betreff für Neu';
$string['bookingstatus_subject_rejected'] = 'Betreff für Abgelehnt';
$string['bookit:addevent'] = 'Event hinzufügen';
$string['bookit:addinstance'] = 'BookIt Instanz hinzufügen';
$string['bookit:editevent'] = 'Event bearbeiten';
$string['bookit:editinternal'] = 'Internes Feld bearbeiten';
$string['bookit:filterstatus'] = 'Status filtern';
$string['bookit:managebasics'] = 'Die grundlegenden BookIt-Einstellungen verwalten.';
$string['bookit:managemasterchecklist'] = 'Master-Checkliste anzeigen und bearbeiten.';
$string['bookit:view'] = 'BookIt Instanz anzeigen';
$string['bookit:viewalldetailsofevent'] = 'Alle Details eines Events anzeigen';
$string['bookit:viewalldetailsofownevent'] = 'Alle Details des eigenen Events anzeigen';
$string['bookit:viewownoverview'] = 'Eigene Ereignisübersicht anzeigen';
$string['bookit:viewrestrictedobserver'] = 'Eingeschränkte Beobachteransicht anzeigen';
$string['calendar'] = 'Kalender';
$string['calendar_addbooking'] = 'Termin buchen';
$string['calendar_collapsegroups'] = 'Einklappen';
$string['calendar_editevent'] = "Termin bearbeiten";
$string['calendar_eventlist'] = 'Liste';
$string['calendar_moreevents'] = '+{$a} weitere';
$string['calendar_optional_fields'] = 'Optionale Felder';
$string['calendar_optional_fields_desc'] = 'Wählen Sie optionale Felder aus, die im Buchungsforumular angezeigt werden.';
$string['calendar_profile_desc'] = 'Gemeinsame Third-Pass-Steuerung für Semesterbereich, Prüfenden-Pool und die optionalen Buchungsfelder, die für buchende Personen und Serviceteam gleich gelten.';
$string['calendar_profile_heading'] = 'Kalender-Buchungsprofil';
$string['calendar_summary_count'] = '{$a} Prüfungen';
$string['category_collapseexpand'] = 'Einklappen/Ausklappen';
$string['category_deleted'] = 'Kategorie erfolgreich gelöscht';
$string['category_name'] = 'Kategoriename';
$string['category_name_required'] = 'Kategoriename ist erforderlich.';
$string['category_updated'] = 'Kategorie erfolgreich aktualisiert';
$string['checklist'] = 'Checkliste';
$string['checklist_due_after_event'] = 'Nach der Prüfung';
$string['checklist_due_before_event'] = 'Vor der Prüfung';
$string['checklist_due_noduedate'] = 'Kein Fälligkeitsdatum';
$string['checklist_duedate'] = 'Fälligkeitsdatum';
$string['checklist_duedate_days_after'] = '{$a} Tage nach der Veranstaltung';
$string['checklist_duedate_days_before'] = '{$a} Tage vor der Veranstaltung';
$string['checklist_duedate_help'] = "Das Fälligkeitsdatum für die Fertigstellung des Checklisten-Elements. Muss einer von 'none', 'before' oder 'after' der Prüfung sein. Ein Offset in Tagen muss gesetzt werden, wenn die Optionen 'before' oder 'after' ausgewählt werden.";
$string['checklist_import_success'] = 'Die Checkliste wurde erfolgreich importiert.';
$string['checklist_responsibility'] = 'Verantwortlichkeit';
$string['checklistcategory'] = 'Checklisten-Kategorie';
$string['checklistcategory_has_items'] = 'Diese Checklisten-Kategorie kann nicht gelöscht werden, weil sie noch Elemente enthält. Leeren Sie sie zuerst.';
$string['checklistcategory_help'] = 'Die Checklisten-Kategorie, zu der das Checklisten-Element gehört. Neue Elemente werden an die Kategorie angehängt und können anschließend verschoben werden.';
$string['checklistcategory_required'] = 'Die Checklisten-Kategorie ist erforderlich.';
$string['checklistcategorydeleted'] = 'Checklisten-Kategorie erfolgreich gelöscht.';
$string['checklistcategorysuccess'] = 'Checklisten-Kategorie erfolgreich erstellt.';
$string['checklistcategoryupdatesuccess'] = 'Checklisten-Kategorie erfolgreich aktualisiert.';
$string['checklistduedate_required'] = 'Eine Fälligkeitsoption ist erforderlich.';
$string['checklistimport_badline'] = 'Zeile {$a} konnte nicht gelesen werden. Es wurde nichts importiert.';
$string['checklistimport_norole'] = 'Zeile {$a} nennt Rollen, aber keine davon kann zugewiesen werden. Es wurde nichts importiert.';
$string['checklistitem'] = 'Checklisten-Element';
$string['checklistitem_active'] = 'Aktiv';
$string['checklistitem_active_help'] = 'Inaktive Elemente werden bei neuen Event-Checklisten nicht angeboten. Termine mit bestehendem Status für das Element zeigen es weiter an.';
$string['checklistitem_has_event_states'] = 'Dieses Checklisten-Element kann nicht gelöscht werden, weil es bereits bei mindestens einem Termin verwendet wird. Deaktivieren Sie es stattdessen.';
$string['checklistitem_inactive'] = 'Dieses Checklisten-Element ist inaktiv und hat an diesem Termin noch keinen Stand.';
$string['checklistitemdeleted'] = 'Checklisten-Element erfolgreich gelöscht.';
$string['checklistitemname'] = 'Name des Checklisten-Elements';
$string['checklistitemname_help'] = 'Der Textinhalt des Checklisten-Elements, der auf der Checkliste angezeigt wird.';
$string['checklistitemname_required'] = 'Der Name des Checklisten-Elements ist erforderlich.';
$string['checklistitemnotfound'] = 'Checklisten-Element nicht gefunden';
$string['checklistitemsuccess'] = 'Checklisten-Element erfolgreich erstellt.';
$string['checklistitemupdatesuccess'] = 'Checklisten-Element erfolgreich aktualisiert.';
$string['checklistmaster_has_assigned_items'] = 'Diese Checkliste kann nicht gelöscht werden, weil ein Element einem bestätigten Termin zugeordnet ist oder schon einen Stand hat.';
$string['checklistrole_required'] = 'Mindestens eine Rolle ist erforderlich.';
$string['checklistrooms_required'] = 'Mindestens ein Raum ist erforderlich.';
$string['chooseevent'] = 'Bitte wählen Sie mindestens ein Ereignis aus.';
$string['close_and_discard_changes'] = 'Schließen und Änderungen verwerfen';
$string['color'] = 'Farbe';
$string['could_not_parse_line'] = 'Zeile konnte nicht gelesen werden';
$string['could_not_parse_time_period_x'] = 'Zeitraum in Zeile {$a} konnte nicht gelesen werden';
$string['csv_format'] = 'CSV (Komma-getrennte Werte)';
$string['csvfile'] = 'CSV-Datei';
$string['customfields'] = 'Eigene Buchungsfelder';
$string['customtemplate'] = 'Nachricht';
$string['customtemplate_help'] = 'Die benutzerdefinierte Nachrichtenvorlage für die Benachrichtigung. ';
$string['customtemplatedefaultmessage_before_due'] = 'Lorem ipsum ante ###RECIPIENT###,'
        . '<p>Consectetur adipiscing elit. ###CHECKLISTCATEGORY### vitae cursus ###CHECKLISTITEM### consequat '
        . 'magna. ###ITEMDUETIME### pellentesque habitant morbi. ###ITEMSTATUS### tristique senectus netus.</p>'
        . '<p>Mauris ###SEMESTERTERM### eleifend ###EVENTTITLE###. Sed ###DEPARTMENT### fermentum ###ROOM### '
        . 'tempor. ###EVENTSTART### blandit aliquam etiam. ###EVENTDURATION### enim facilisis ###TOTALDURATION### gravida.</p>'
        . '<p>Ultricies integer ###COURSETEMPLATE###, quis ###PERSONINCHARGE###. Vivamus ###OTHEREXAMINERS### '
        . 'arcu felis ###NUMBEROFPARTICIPANTS### bibendum ###BOOKINGPERSON### ut ###BOOKINGSTATUS### placerat.</p>'
        . '<p>Ante tempus imperdiet,<br>'
        . 'Duis autem vel.</p>';
$string['customtemplatedefaultmessage_overdue'] = 'Lorem ipsum serius ###RECIPIENT###,'
        . '<p>Gravida quis ###CHECKLISTCATEGORY### blandit turpis ###CHECKLISTITEM### cursus in '
        . 'hac. ###ITEMDUETIME### habitasse platea dictumst. ###ITEMSTATUS### vestibulum rhoncus est.</p>'
        . '<p>Pellentesque ###SEMESTERTERM### eu ###EVENTTITLE###. Tincidunt ###DEPARTMENT### praesent ###ROOM### '
        . 'semper. ###EVENTSTART### feugiat nisl pretium. ###EVENTDURATION### fusce ut ###TOTALDURATION### placerat.</p>'
        . '<p>Orci eu ###COURSETEMPLATE### lobortis ###PERSONINCHARGE###. Elementum ###OTHEREXAMINERS### '
        . 'pulvinar etiam ###NUMBEROFPARTICIPANTS### non ###BOOKINGPERSON### enim ###BOOKINGSTATUS### praesent.</p>'
        . '<p>Elementum curabitur vitae,<br>'
        . 'Nunc congue nisi.</p>';
$string['customtemplatedefaultmessage_when_done'] = 'Lorem ipsum factum ###RECIPIENT###,'
        . '<p>Faucibus ornare ###CHECKLISTCATEGORY### suspendisse ###CHECKLISTITEM### sed nisi '
        . 'lacus. ###ITEMDUETIME### sed viverra ipsum. ###ITEMSTATUS### nunc aliquet bibendum.</p>'
        . '<p>Enim ###SEMESTERTERM### neque ###EVENTTITLE###. Volutpat ###DEPARTMENT### consequat ###ROOM### '
        . 'mauris. ###EVENTSTART### nunc congue nisi. ###EVENTDURATION### vitae ###TOTALDURATION### suscipit tellus.</p>'
        . '<p>Mauris ###COURSETEMPLATE### augue ###PERSONINCHARGE###. Interdum ###OTHEREXAMINERS### '
        . 'et malesuada ###NUMBEROFPARTICIPANTS### fames ###BOOKINGPERSON### ac ###BOOKINGSTATUS### turpis.</p>'
        . '<p>Egestas congue quisque,<br>'
        . 'Egestas diam in.</p>';
$string['customtemplatedefaultmessage_when_due'] = 'Lorem ipsum hodie ###RECIPIENT###,'
        . '<p>Pellentesque habitant ###CHECKLISTCATEGORY### morbi tristique ###CHECKLISTITEM### senectus et '
        . 'netus. ###ITEMDUETIME### malesuada fames ac. ###ITEMSTATUS### turpis egestas pretium.</p>'
        . '<p>Aenean ###SEMESTERTERM### euismod ###EVENTTITLE###. Elementum ###DEPARTMENT### tempus ###ROOM### '
        . 'egestas. ###EVENTSTART### sed viverra tellus. ###EVENTDURATION### in hac ###TOTALDURATION### habitasse.</p>'
        . '<p>Platea dictumst ###COURSETEMPLATE### vestibulum ###PERSONINCHARGE###. Rhoncus ###OTHEREXAMINERS### '
        . 'mattis rhoncus ###NUMBEROFPARTICIPANTS### urna ###BOOKINGPERSON### neque ###BOOKINGSTATUS### viverra.</p>'
        . '<p>Justo nec ultrices,<br>'
        . 'Dui sapien eget.</p>';
$string['demogenerate'] = 'Demo-Daten erzeugen';
$string['demogenerate_result_failed'] = 'Erzeugen der Demodaten ist fehlgeschlagen.';
$string['demogenerate_result_refused'] = 'Demodaten wurden nicht erzeugt. Bitte zuerst Demo zurücksetzen (es sind bereits Inhalte jenseits der Baseline vorhanden).';
$string['demogenerate_result_success'] = 'Demodaten erfolgreich erzeugt. Räume: {$a->rooms}; Ressourcen-Kategorien: {$a->resource_categories}; Checklisten-Kategorien: {$a->checklist_categories}; Termine: {$a->events}.';
$string['demogenerateinfo'] = 'Erzeugt Demo-Räume, Ressourcen, Checklisten und Termine der aktuellen Woche und aktiviert die Module Ressourcen und Checkliste. Erfordert einen Baseline-only-Stand (bei vorhandenen Demodaten zuerst zurücksetzen).';
$string['demomode_heading'] = 'Demo-Modus';
$string['demomode_heading_desc'] = 'Demodaten für BookIt erzeugen oder zurücksetzen. Reset entfernt Plugin-Inhalte jenseits der Kalender-Baseline.';
$string['demoreset'] = 'Demo zurücksetzen';
$string['demoreset_cancelled'] = 'Demo-Reset wurde abgebrochen. Es wurden keine Daten geändert.';
$string['demoreset_confirm'] = 'Dadurch werden Demodaten und alle anderen von Ihnen selbst erfassten BookIt-Inhalte gelöscht: {$a->events} Termine, {$a->rooms} Räume außer dem Standard-Raum, {$a->resources} Ressourcen und {$a->checklistitems} Checklisten-Einträge. Nur Standard-Raum, Wochenplan und Institution bleiben erhalten. Die Module Ressourcen und Checkliste werden deaktiviert. Fortfahren?';
$string['demoreset_result_failed'] = 'Zurücksetzen der Demo ist fehlgeschlagen. Es wurde nichts geändert.';
$string['demoreset_result_success'] = 'Demodaten wurden auf die Kalender-Baseline zurückgesetzt. Module Ressourcen und Checkliste sind deaktiviert.';
$string['demoresetinfo'] = 'Entfernt Demo- und andere Plugin-Inhalte, behält Standard-Raum und Wochenplan und deaktiviert die Module Ressourcen und Checkliste.';
$string['duedate_after_event'] = 'Nach Veranstaltung';
$string['duedate_before_event'] = 'Vor Veranstaltung';
$string['edit'] = 'Bearbeiten';
$string['end_before_start_in_timeperiod_x'] = 'Ende liegt vor dem Start in Zeitraum {$a}';
$string['error_amount_required'] = 'Anzahl ist erforderlich, wenn nicht als mengenneutral markiert.';
$string['error_category_name_exists'] = 'Eine Kategorie mit diesem Namen existiert bereits. Bitte wählen Sie einen anderen Namen.';
$string['error_category_not_found'] = 'Die ausgewählte Kategorie existiert nicht.';
$string['error_room_shortname_too_long'] = 'Das Raumkürzel darf höchstens {$a} Zeichen lang sein.';
$string['event_bookingstatus'] = 'Buchungsstatus';
$string['event_bookingstatus_0'] = 'Neu';
$string['event_bookingstatus_1'] = 'In Bearbeitung';
$string['event_bookingstatus_2'] = 'Bestätigt';
$string['event_bookingstatus_3'] = 'Storniert';
$string['event_bookingstatus_4'] = 'Abgelehnt';
$string['event_bookingstatus_help'] = 'Erklärung der Buchungsstatus-Optionen.';
$string['event_cancel_only_notice'] = 'Diese Anfrage kann nicht mehr frei bearbeitet werden. Es steht nur noch die Stornierung zur Verfügung.';
$string['event_checklist:done'] = 'erledigt';
$string['event_checklist:go_to_resources'] = 'Veranstaltungsressourcen';
$string['event_checklist:progress'] = 'Checklisten-Fortschritt';
$string['event_checklist_heading'] = 'Checkliste für Veranstaltung: {$a}';
$string['event_checklist_no_items'] = 'Für diese Veranstaltung sind keine Checklisten-Einträge verfügbar.';
$string['event_checklist_title'] = 'Veranstaltungs-Checkliste';
$string['event_compensationfordisadvantages'] = 'Nachteilsausgleiche';
$string['event_compensationfordisadvantages_help'] = 'Tragen Sie hier die bereits bekannten Informationen zu Studierenden mit Nachteilsausgleich ein.';
$string['event_department'] = 'Institution';
$string['event_department_help'] = 'Tragen Sie die beantragende Institution ein.';
$string['event_details'] = 'Veranstaltungsdetails';
$string['event_duration'] = 'Dauer des Termins (in Minuten)';
$string['event_duration_help'] = 'Tragen Sie die Dauer des Events ein.';
$string['event_error_mintime'] = 'Sie können keine Termine in der Vergangenheit anlegen.';
$string['event_error_weekplan_after'] = 'Der Termin von {$a->start}–{$a->end} kann nicht gespeichert werden: {$a->end} liegt außerhalb aller verfügbaren Wochenplan-Slots.';
$string['event_error_weekplan_before'] = 'Der Termin von {$a->start}–{$a->end} kann nicht gespeichert werden: {$a->start} liegt außerhalb aller verfügbaren Wochenplan-Slots.';
$string['event_error_weekplan_both'] = 'Der Termin von {$a->start}–{$a->end} kann nicht gespeichert werden: {$a->start} und {$a->end} liegen außerhalb aller verfügbaren Wochenplan-Slots.';
$string['event_extratime'] = '<i>Extra-Zeit für das Event</i>';
$string['event_extratime_description'] = '<i>Bitte beachten Sie, dass automatisch {$a->before} Minuten zusätzliche Zeit vor dem Ereignis und {$a->after} Minuten zusätzliche Zeit nach dem Ereignis für Vor- und Nachbereitungsarbeiten hinzugefügt werden.</i>';
$string['event_internalnotes'] = 'Interne Hinweise';
$string['event_internalnotes_help'] = 'Diese Notizen sind nur für den internen Gebrauch bestimmt und werden der buchenden Person nicht angezeigt.';
$string['event_name'] = 'Termin Name';
$string['event_name_help'] = 'Tragen Sie den Namen des Termins ein.';
$string['event_notes'] = 'Anmerkungen';
$string['event_notes_help'] = 'Tragen Sie zusätzliche Informationen für den Support ein.';
$string['event_otherexaminers'] = 'Weitere Prüfende';
$string['event_otherexaminers_help'] = 'Wählen Sie weitere Prüfende für diese Prüfung aus.';
$string['event_participants'] = 'Anzahl der Teilnehmenden';
$string['event_participants_help'] = 'Tragen Sie die erwartete Anzahl der Teilnehmenden ein.';
$string['event_past_participant_notice'] = 'Diese Buchung hat bereits begonnen und kann von Teilnehmenden nicht mehr geändert werden.';
$string['event_personincharge'] = 'Verantwortliche Person';
$string['event_personincharge_help'] = 'Tragen Sie die verantwortliche Person ein.';
$string['event_reserved'] = 'Gebucht';
$string['event_resources:go_to_checklist'] = 'Veranstaltungscheckliste';
$string['event_resources_checklist:booked_amount'] = 'Gebucht';
$string['event_resources_checklist:confirmed'] = 'bestätigt';
$string['event_resources_checklist:progress'] = 'Ressourcenstatus Fortschritt';
$string['event_resources_checklist_heading'] = 'Ressourcen-Checkliste für Veranstaltung: {$a}';
$string['event_resources_checklist_no_resources'] = 'Dieser Veranstaltung sind keine Ressourcen zugewiesen.';
$string['event_resources_checklist_title'] = 'Veranstaltungs-Ressourcen-Checkliste';
$string['event_resources_heading'] = 'Ressourcen für Veranstaltung: {$a}';
$string['event_resources_title'] = 'Veranstaltungsressourcen';
$string['event_room'] = 'Raum';
$string['event_room_help'] = 'Wählen Sie einen Raum für der Termin.';
$string['event_semester_summer'] = 'Sommersemester';
$string['event_semester_winter'] = 'Wintersemester';
$string['event_start'] = 'Beginn des Termins';
$string['event_start_help'] = 'Wählen Sie das Startdatum und -uhrzeit des Termins.';
$string['event_starttime'] = 'Startzeit des Termins';
$string['event_supportperson'] = 'Support-Personen';
$string['event_supportperson_help'] = 'Diesem Termin zugewiesene Support-Personen.';
$string['event_supportperson_internalnotes_notice'] = 'Support vor Ort darf „Support-Personen“ und „Interne Notizen“ bearbeiten; alle übrigen internen Felder sind schreibgeschützt.';
$string['event_totalparticipants'] = 'Tatsächliche Anzahl der Teilnehmenden';
$string['event_totalparticipants_help'] = 'Geben Sie die Anzahl der tatsächlich anwesenden Personen ein.';
$string['event_totalparticipants_invalid'] = 'Geben Sie eine ganze Zahl größer oder gleich null ein.';
$string['event_usercreated'] = 'Angelegt von';
$string['event_usermodified'] = 'Zuletzt geändert von';
$string['eventaudit_booking_reactivated'] = 'Buchung reaktiviert';
$string['eventaudit_booking_status_changed'] = 'Buchungsstatus geändert';
$string['events'] = 'Veranstaltungen';
$string['examiner_display_unknown_user'] = 'Unbekannter Nutzer (ID {$a})';
$string['examiner_pool_invalid_assignment'] = 'Die ausgewählte Person gehört nicht zum konfigurierten Prüfenden-Pool.';
$string['examiner_pool_usernames'] = 'Usernamen für den Prüfenden-Pool';
$string['examiner_pool_usernames_desc'] = 'Optionale kommagetrennte Liste von Moodle-Usernamen, die als verantwortliche Person oder weitere Prüfende ausgewählt werden dürfen. Leer lassen, um alle aktiven Nutzer zuzulassen.';
$string['export'] = 'Export';
$string['export_error'] = 'Export fehlgeschlagen. Bitte versuchen Sie es erneut.';
$string['export_format'] = 'Exportformat';
$string['export_help'] = 'Sie können für den Export zwischen zwei Dateiformaten wählen. Nutzen Sie PDF, wenn Sie die Liste außerhalb des Systems zur Ansicht nutzen wollen. Nutzen Sie CSV, um eine Sicherungsdatei zu erzeugen oder die Checkliste in ein anderes System zu übertragen.';
$string['export_success'] = 'Export erfolgreich abgeschlossen';
$string['exportedon'] = 'Exportiert am: {$a}';
$string['exportevents'] = 'Ereignisse exportieren';
$string['exportevents_from'] = 'Von';
$string['exportevents_ics_bookingperson'] = 'Buchende Person';
$string['exportevents_ics_directlink'] = 'Direktlink zur Buchungsanfrage';
$string['exportevents_ics_duration'] = 'Dauer';
$string['exportevents_ics_faculty'] = 'Fakultät';
$string['exportevents_ics_otherexaminers'] = 'Weitere Prüfende';
$string['exportevents_ics_participants'] = 'Teilnehmende';
$string['exportevents_ics_personincharge'] = 'Verantwortliche Person';
$string['exportevents_ics_requirements'] = 'Anforderungen';
$string['exportevents_ics_resources'] = 'Ressourcen';
$string['exportevents_ics_semester'] = 'Semester';
$string['exportevents_reset_range'] = 'Zeitraum zurücksetzen';
$string['exportevents_selectedcount'] = 'Ausgewählt: {$a}';
$string['exportevents_to'] = 'Bis';
$string['exportfailed'] = 'Export fehlgeschlagen: {$a}';
$string['filtercategories'] = 'Kategorien filtern';
$string['filters'] = 'Filter: ';
$string['filters:room_label'] = 'Raum:';
$string['from_x_onwards'] = 'Ab dem {$a}';
$string['global_blocker'] = 'Globaler Blocker';
$string['header_internal'] = 'Interne Felder';
$string['history_action_cancelled'] = 'Storniert';
$string['history_action_confirmed'] = 'Auf Bestätigt geändert';
$string['history_action_created'] = 'Erstellt';
$string['history_action_moved_to_in_progress'] = 'In Bearbeitung verschoben';
$string['history_action_reactivated'] = 'Als neue Anfrage reaktiviert';
$string['history_action_rejected'] = 'Abgelehnt';
$string['history_action_restored'] = 'Wiederhergestellt';
$string['history_action_self_cancelled'] = 'Vom Antragsteller storniert';
$string['history_action_updated'] = 'Aktualisiert';
$string['import'] = 'Import';
$string['import_help'] = 'Nutzen Sie für den Import eine Sicherungsdatei einer Checkliste in CSV-Format. Die in der CSV-Datei enthaltenen Checklistenpunkte und -Kategorien werden in Ihre Checkliste übernommen und werden unterhalb bestehender Punkte erstellt.';
$string['import_noduplicatecheck'] = 'Alle Einträge werden unverändert importiert. Eine Prüfung auf Dubletten findet nicht statt.';
$string['import_rooms'] = 'Räume importieren';
$string['import_rooms_desc'] = 'Wenn aktiviert, werden Raumzuweisungen aus der CSV importiert und Checklisten-Elementen zugeordnet. Wenn deaktiviert, haben Elemente keine Raumzuweisungen.';
$string['importfailed'] = 'Import fehlgeschlagen: {$a}';
$string['importsuccessful'] = 'Import erfolgreich: {$a} Elemente importiert';
$string['installation_heading'] = 'Rollen-Presets';
$string['installation_heading_desc'] = 'Installiert die mitgelieferten BookIt-Rollen oder stellt die XML-Presets zum Download bereit.';
$string['instancename'] = 'Name';
$string['institution'] = 'Institution';
$string['institution_active'] = 'Aktiv';
$string['institution_active_help'] = 'Wenn ja, können buchende Personen diese Institution auswählen.';
$string['institution_edit'] = 'Institution bearbeiten';
$string['institution_name'] = 'Name der Institution';
$string['institutionid_empty_notice'] = 'Es sind keine aktiven Institutionen vorhanden. Führen Sie zuerst den Install Helper aus.';
$string['institutions'] = 'Institutionen';
$string['internalnotes'] = 'Interne Hinweise';
$string['internalnotes_help'] = 'Diese Notizen sind nur für den internen Gebrauch bestimmt und werden der buchenden Person nicht angezeigt.';
$string['invalidchecklistitemid'] = 'Ungültige Checklisten-Element-ID';
$string['invalidcsvformat'] = 'Ungültiges CSV-Format. Bitte überprüfen Sie die Dateistruktur.';
$string['invalidformat'] = 'Ungültiges Exportformat angegeben';
$string['invalidweekday'] = 'Dieser Wochentag ist für Buchungen nicht erlaubt.';
$string['item_created'] = 'Ressource erfolgreich erstellt';
$string['item_deleted'] = 'Ressource erfolgreich gelöscht';
$string['item_updated'] = 'Ressource erfolgreich aktualisiert';
$string['legend'] = 'Legende';
$string['line_x'] = 'Zeile {$a}';
$string['local_blocker'] = 'Lokaler Blocker (nur für diesen Raum)';
$string['master_checklist'] = 'Haupt-Checkliste';
$string['messageprovider:bookit_booking_status_changed'] = 'Benachrichtigung bei Änderung des Buchungsstatus';
$string['messageprovider:bookit_resource_status_changed'] = 'Benachrichtigung bei Änderung des Ressourcenstatus';
$string['missing_role'] = 'Fehlende Rolle';
$string['missingdata'] = 'Fehlende erforderliche Daten für Import';
$string['modulename'] = 'BookIt-Kalender';
$string['modulename_help'] = 'Der BookIt-Kalender ist ein Plugin für die Buchung von Services wie z.B. Prüfungsterminen, Räumen oder anderer Resscourcen.';
$string['modulenameplural'] = 'BookIt-Kalender-Aktivitäten';
$string['n_seats'] = '{$a} Plätze';
$string['new_checklistcategory'] = 'Neue Checklisten-Kategorie';
$string['new_checklistitem'] = 'Neues Checklisten-Element';
$string['new_institution'] = 'Neue Institution';
$string['new_room'] = 'Neuer Raum';
$string['new_weekplan'] = 'Neuer Wochenplan';
$string['new_weekplan_assignment'] = 'Neue Wochenplan-Zuweisung';
$string['no_categories_available'] = 'Keine Kategorien verfügbar. Bitte erstellen Sie zuerst eine Kategorie.';
$string['no_selection'] = 'Keine Auswahl';
$string['no_slot_available'] = '<span class="text-danger">Kein Slot für diesen Tag und Raum mehr verfügbar.</span>';
$string['no_weekplan_defined'] = '<span class="text-danger">Kein Wochenplan für diesen Tag und Raum definiert.</span>';
$string['nobookitinstances'] = 'In diesem Kurs gibt es keine BookIt-Instanzen.';
$string['nocontent'] = 'Keine Haupt-Checklisten-Kategorien gefunden. Erstellen Sie die erste Kategorie!';
$string['noevents'] = 'Keine Ereignisse in der aktuellen Ansicht.';
$string['nofileselected'] = 'Keine Datei für den Import ausgewählt';
$string['normal_slot'] = 'Normaler Slot';
$string['notification_time'] = 'Zeit';
$string['notification_time_help'] = 'Der Zeitversatz in Tagen in Bezug auf die Prüfung, wann die Benachrichtigung gesendet werden soll.';
$string['notifications'] = 'Benachrichtigungen';
$string['observer_empty_state'] = 'Keine bestätigten Buchungen für Ihre Rolle sichtbar.';
$string['observer_export_denied'] = 'Der Event-Export ist für Ihre Rolle nicht verfügbar.';
$string['observer_no_detail_access'] = 'Details sind in dieser Ansicht nicht verfügbar.';
$string['optional_checklist_enabled'] = 'Checklisten-Modul aktivieren';
$string['optional_checklist_enabled_desc'] = 'Erlaubt Administratoren und der Service-Team-Rolle die Nutzung der Checklisten-Funktionen.';
$string['optional_part_disabled'] = 'Dieses BookIt-Modul ist in den Allgemeinen Einstellungen aktuell deaktiviert.';
$string['optional_plugin_parts_desc'] = 'Nach der Installation ist zunächst nur der Kalender aktiv. Aktivieren Sie hier bei Bedarf das Ressourcen- und das Checklisten-Modul.
<br><div class="alert alert-danger">Die optionalen Module sind in dieser Version nicht verfügbar.</div>';
$string['optional_plugin_parts_heading'] = 'Optionale Plugin-Module';
$string['optional_resources_enabled'] = 'Ressourcen-Modul aktivieren';
$string['optional_resources_enabled_desc'] = 'Erlaubt Administratoren und der Service-Team-Rolle die Nutzung des Ressourcen-Moduls.';
$string['overdue'] = 'Erinnerung bei Überfälligkeit';
$string['overview'] = 'Meine Ereignisse';
$string['overview_all_events'] = 'Alle Buchungen';
$string['overview_all_requests'] = 'Alle Anfragen';
$string['overview_apply_filters'] = 'Filter anwenden';
$string['overview_cancel_booking'] = 'Buchung stornieren';
$string['overview_cancel_booking_confirm'] = 'Buchung stornieren?';
$string['overview_cancel_booking_confirm_body'] = 'Ihre Buchungsanfrage wird storniert. Sie finden den Eintrag später im Verlauf.';
$string['overview_cancel_column'] = 'Aktionen';
$string['overview_column_bookingstatus'] = 'Buchungsstatus';
$string['overview_column_checklist'] = 'Checkliste';
$string['overview_column_date'] = 'Datum';
$string['overview_column_datetime'] = 'Datum und Uhrzeit';
$string['overview_column_id'] = 'ID';
$string['overview_column_myrole'] = 'Meine Rolle';
$string['overview_column_participants'] = 'Teilnehmende';
$string['overview_column_participants_help'] = 'Die erste Zahl gibt die geplante Anzahl der Teilnehmenden an. Die zweite Zahl nach dem „|“ steht für die tatsächliche Anzahl der Teilnehmenden, die bei der Veranstaltung anwesend waren. Solange die tatsächliche Anzahl noch nicht eingetragen ist, erscheint hier „-“.

Beispiel vor der Veranstaltung: „42 | -“. Beispiel nach der Veranstaltung, wenn das Service-Team die tatsächliche Anzahl (41) eingetragen hat: „42 | 41“.';

$string['overview_column_personincharge'] = 'Verantwortliche Person';
$string['overview_column_progress'] = 'Fortschritt';
$string['overview_column_resources'] = 'Ressourcen';
$string['overview_column_room'] = 'Raum';
$string['overview_column_title'] = 'Titel';
$string['overview_confirmed_requests'] = 'Bestätigte Buchungen';
$string['overview_confirmed_requests_empty'] = 'Aktuell liegen keine bestätigten Buchungen in diesem Workspace vor.';
$string['overview_count'] = '{$a} Ereignisse';
$string['overview_filter_all_faculties'] = 'Alle Fakultäten';
$string['overview_filter_assignment'] = 'Zuweisung';
$string['overview_filter_assignment_all'] = 'Alle';
$string['overview_filter_assignment_assigned'] = 'Mir zugewiesen';
$string['overview_filter_enddate'] = 'Enddatum';
$string['overview_filter_faculty'] = 'Fakultät';
$string['overview_filter_startdate'] = 'Startdatum';
$string['overview_filter_status'] = 'Buchungsstatus';
$string['overview_history'] = 'Historie';
$string['overview_my_events'] = 'Meine Ereignisse';
$string['overview_nav_badge_inprogress'] = '{$a} Anfragen in Bearbeitung';
$string['overview_nav_badge_new'] = '{$a} neue Anfragen';
$string['overview_no_results'] = 'Zu den gewählten Filtern wurden keine Buchungen gefunden.';
$string['overview_open_requests'] = 'Offene Anfragen';
$string['overview_open_requests_empty'] = 'Aktuell liegen keine offenen Buchungsanfragen vor.';
$string['overview_reactivate_booking_confirm'] = 'Als neue Anfrage reaktivieren?';
$string['overview_reactivate_booking_confirm_body'] = 'Die Buchung wird erneut als neue Anfrage eingereicht.';
$string['overview_reactivate_column'] = 'Reaktivieren';
$string['overview_rejected_cancelled_requests'] = 'Abgelehnt und storniert';
$string['overview_rejected_requests_empty'] = 'Aktuell liegen keine abgelehnten oder vom Buchenden stornierten Buchungsanfragen in der Papierkorb-Queue vor.';
$string['overview_request_workspace'] = 'Anfragen-Arbeitsbereich';
$string['overview_request_workspace_switch'] = 'Anfragen-Warteschlangen';
$string['overview_reset_filters'] = 'Filter zurücksetzen';
$string['overview_role_bookingperson'] = 'Buchende Person';
$string['overview_role_otherexaminer'] = 'Weitere prüfende Person';
$string['overview_role_personincharge'] = 'Verantwortliche Person';
$string['overview_role_supportperson'] = 'Support-Person';
$string['overview_status_group_closed'] = 'Abgeschlossen / nicht bestätigt';
$string['overview_status_group_confirmed'] = 'Bestätigte Buchung';
$string['overview_status_group_open'] = 'Offene Anfrage';
$string['overview_workflow_history'] = 'Workflow-Historie';
$string['overview_workflow_history_change'] = '{$a->field}: {$a->from} -> {$a->to}';
$string['overview_workflow_history_empty'] = 'Es wurden noch keine Workflow-Einträge protokolliert.';
$string['overview_workflow_history_recovery'] = 'Die Wiederherstellung nutzt den letzten gültigen Workflow-Status.';
$string['pdf_filename'] = 'PDF-Dateiname';
$string['pdf_filename_help'] = 'Optionaler Dateiname für den PDF-Download (ohne .pdf). Wenn leer, wird ein Zeitstempel-Default verwendet. Unsichere Zeichen werden entfernt.';
$string['pdf_format'] = 'PDF (Portable Document Format)';
$string['pdf_title'] = 'PDF Titel';
$string['pdf_title_help'] = 'Geben Sie einen benutzerdefinierten Titel für das PDF-Dokument ein. Dieser Titel erscheint in der Kopfzeile der exportierten PDF-Datei. Falls leer gelassen, wird der Name der Master-Checkliste als Standard-Titel verwendet.';
$string['period'] = 'Zeitraum';
$string['pluginadministration'] = 'BookIt Administration';
$string['pluginname'] = 'BookIt';
$string['privacy:metadata:bookit_event'] = 'Buchungsdaten können personenbezogene Angaben, zugewiesene Mitarbeitende und Notizen zu Nachteilsausgleichen oder Anforderungen enthalten.';
$string['privacy:metadata:bookit_event:bookingstatus'] = 'Der aktuelle Buchungsstatus der Veranstaltung.';
$string['privacy:metadata:bookit_event:compensationfordisadvantages'] = 'Für die Veranstaltung gespeicherte Angaben zu Nachteilsausgleichen.';
$string['privacy:metadata:bookit_event:coursetemplate'] = 'Die der Veranstaltung zugeordnete Kursvorlage.';
$string['privacy:metadata:bookit_event:duration'] = 'Die geplante Dauer der Veranstaltung.';
$string['privacy:metadata:bookit_event:endtime'] = 'Das geplante Ende der Veranstaltung.';
$string['privacy:metadata:bookit_event:extratime'] = 'Zusätzliche Zeit vor oder nach der Veranstaltung.';
$string['privacy:metadata:bookit_event:institutionid'] = 'Die der Veranstaltung zugeordnete Institution.';
$string['privacy:metadata:bookit_event:internalnotes'] = 'Zur Veranstaltung gespeicherte interne Notizen.';
$string['privacy:metadata:bookit_event:name'] = 'Der Veranstaltungsname, der eine Person oder Prüfung identifizieren kann.';
$string['privacy:metadata:bookit_event:notes'] = 'Zur Veranstaltung gespeicherte Notizen.';
$string['privacy:metadata:bookit_event:otherexaminers'] = 'Nutzer-IDs weiterer der Veranstaltung zugewiesener Prüfender.';
$string['privacy:metadata:bookit_event:participantsamount'] = 'Die Anzahl der Teilnehmenden an der Veranstaltung.';
$string['privacy:metadata:bookit_event:personinchargeid'] = 'Die der Veranstaltung zugewiesene verantwortliche Person.';
$string['privacy:metadata:bookit_event:refcourseid'] = 'Der mit der Veranstaltung verknüpfte Kurs.';
$string['privacy:metadata:bookit_event:roomid'] = 'Der der Veranstaltung zugewiesene Raum.';
$string['privacy:metadata:bookit_event:semester'] = 'Das Semester, dem die Veranstaltung zugeordnet ist.';
$string['privacy:metadata:bookit_event:starttime'] = 'Der geplante Beginn der Veranstaltung.';
$string['privacy:metadata:bookit_event:supportpersons'] = 'Nutzer-IDs der der Veranstaltung zugewiesenen Supportpersonen.';
$string['privacy:metadata:bookit_event:usercreated'] = 'Die Person, die die Buchung ursprünglich angelegt hat.';
$string['privacy:metadata:bookit_event_checklist_state'] = 'Nutzerbezogener Erledigungsstatus der Veranstaltungs-Checklistenpunkte.';
$string['privacy:metadata:bookit_event_checklist_state:checklistitemid'] = 'Der Checklistenpunkt, zu dem der Status gehört.';
$string['privacy:metadata:bookit_event_checklist_state:done'] = 'Ob die Person den Checklistenpunkt als erledigt markiert hat.';
$string['privacy:metadata:bookit_event_checklist_state:eventid'] = 'Die Veranstaltung, zu der der Checklistenstatus gehört.';
$string['privacy:metadata:bookit_event_checklist_state:userid'] = 'Die Person, deren Checklistenstatus gespeichert wird.';
$string['privacy:metadata:bookit_event_history'] = 'Ein Verlauf von Buchungsänderungen einschließlich handelnder Person und geänderter Werte.';
$string['privacy:metadata:bookit_event_history:action'] = 'Die an der Veranstaltung ausgeführte Aktion.';
$string['privacy:metadata:bookit_event_history:changedfields'] = 'Die durch die Person geänderten Veranstaltungsfelder und Werte.';
$string['privacy:metadata:bookit_event_history:eventid'] = 'Die Veranstaltung, deren Verlauf gespeichert wird.';
$string['privacy:metadata:bookit_event_history:status'] = 'Der Buchungsstatus vor oder nach der Aktion.';
$string['privacy:metadata:bookit_event_resource'] = 'Der Status von Veranstaltungsressourcen und die Person, die ihn zuletzt geändert hat.';
$string['privacy:metadata:bookit_event_resource:amount'] = 'Die für die Veranstaltung angeforderte Ressourcenanzahl.';
$string['privacy:metadata:bookit_event_resource:eventid'] = 'Die Veranstaltung, zu der die Ressource gehört.';
$string['privacy:metadata:bookit_event_resource:resourceid'] = 'Die der Veranstaltung zugeordnete Ressource.';
$string['privacy:metadata:bookit_event_resource:status'] = 'Der Status der angeforderten Ressource.';
$string['privacy:metadata:bookit_event_resource:statusnote'] = 'Die zum Ressourcenstatus hinterlegte Notiz oder Begründung.';
$string['privacy:metadata:core_message'] = 'Bookit versendet Buchungs- und Ressourcenbenachrichtigungen über das Moodle-Nachrichtensystem.';
$string['privacy:metadata:modifiedrecords'] = 'Bookit-Verwaltungsdatensätze speichern, wer sie zuletzt bearbeitet hat.';
$string['privacy:metadata:preference:overview_sort'] = 'Die persönliche Sortierreihenfolge der Übersicht „Meine gebuchten Veranstaltungen“.';
$string['privacy:metadata:timecreated'] = 'Der Zeitpunkt, zu dem der Datensatz angelegt wurde.';
$string['privacy:metadata:timemodified'] = 'Der Zeitpunkt, zu dem der Datensatz zuletzt bearbeitet wurde.';
$string['privacy:metadata:usermodified'] = 'Die ID der Person, die den Datensatz zuletzt bearbeitet hat.';
$string['publiccalendar_description'] = 'Öffentlichen Prüfungskalender abonnieren. Er enthält ausschließlich bestätigte Buchungen mit Datum, Uhrzeit und Raum.';
$string['publiccalendar_disabled'] = 'Der öffentliche Prüfungskalender ist deaktiviert.';
$string['recipient'] = 'Empfänger';
$string['recipient_help'] = 'Der Empfänger der Benachrichtigung.';
$string['reset'] = 'Zurücksetzen';
$string['resetmessagetoconfirm'] = 'Sind Sie sicher, dass Sie die Nachricht auf die Standardvorlage zurücksetzen möchten? Ihre Änderungen werden gelöscht.';
$string['resource'] = 'Ressource';
$string['resources'] = 'Ressourcen';
$string['resources:active'] = 'Aktiv';
$string['resources:active_help'] = 'Nur aktive Ressourcen sind für Buchungen verfügbar.';
$string['resources:add_category'] = 'Kategorie hinzufügen';
$string['resources:add_resource'] = 'Ressource hinzufügen';
$string['resources:add_resource_no_categories'] = 'Bitte zuerst eine Kategorie anlegen';
$string['resources:all_rooms'] = 'Alle Räume';
$string['resources:amount'] = 'Anzahl';
$string['resources:amount_help'] = 'Die Anzahl der verfügbaren Einheiten dieser Ressource.';
$string['resources:amount_must_be_positive'] = 'Die Anzahl muss eine positive Zahl sein.';
$string['resources:amount_unlimited'] = 'Unbegrenzt';
$string['resources:amountirrelevant'] = 'Anzahl irrelevant';
$string['resources:amountirrelevant_help'] = 'Aktivieren Sie dies, wenn die Ressource keine spezifische Menge hat (z.B. WLAN, Whiteboard).';
$string['resources:category'] = 'Kategorie';
$string['resources:category_has_resources'] = 'Zum Löschen darf keine Ressource der Kategorie zugeordnet sein. Ordnen Sie die entsprechenden Ressourcen anderen Kategorien zu oder löschen Sie zuvor die Ressourcen in dieser Kategorie.';
$string['resources:category_help'] = 'Wählen Sie die Kategorie für diese Ressource aus.';
$string['resources:category_not_found'] = 'Die ausgewählte Ressourcenkategorie wurde nicht gefunden.';
$string['resources:category_required'] = 'Ressourcenkategorie ist erforderlich.';
$string['resources:customtemplatedefaultmessage_before_due'] = 'Sehr geehrte/r ###RECIPIENT###, die Ressource ###ITEM### ist am ###DATE### fällig. Bitte stellen Sie sicher, dass sie rechtzeitig vorbereitet wird.';
$string['resources:customtemplatedefaultmessage_overdue'] = 'Sehr geehrte/r ###RECIPIENT###, die Ressource ###ITEM### ist überfällig. Bitte handeln Sie umgehend.';
$string['resources:customtemplatedefaultmessage_when_done'] = 'Sehr geehrte/r ###RECIPIENT###, die Ressource ###ITEM### wurde als erledigt markiert.';
$string['resources:customtemplatedefaultmessage_when_due'] = 'Sehr geehrte/r ###RECIPIENT###, die Ressource ###ITEM### ist heute fällig. Bitte bestätigen Sie ihre Verfügbarkeit.';
$string['resources:description'] = 'Beschreibung';
$string['resources:description_help'] = 'Optionale Beschreibung für die Ressource oder Kategorie.';
$string['resources:edit_category'] = 'Kategorie bearbeiten';
$string['resources:edit_resource'] = 'Ressource bearbeiten';
$string['resources:filter_no_resources'] = 'Bitte zuerst eine Kategorie und Ressourcen anlegen.';
$string['resources:info'] = 'Ressourcen-Information';
$string['resources:internalinfo'] = 'Interne Informationen';
$string['resources:internalinfo_help'] = 'Interne Hinweise, die nur für Administratoren sichtbar sind.';
$string['resources:invalid_status'] = 'Ungültiger Statuswert.';
$string['resources:name'] = 'Name';
$string['resources:name_help'] = 'Der Name der Ressource oder Kategorie.';
$string['resources:name_required'] = 'Ressourcenname ist erforderlich.';
$string['resources:no_categories'] = 'Noch keine Kategorien';
$string['resources:no_rooms'] = 'Noch keine Räume angelegt.';
$string['resources:no_rooms_link'] = 'Räume anlegen';
$string['resources:notfound'] = 'Ressource nicht gefunden';
$string['resources:notification_status_changed_body'] = 'Der Status der Ressource "{$a->resourcename}" für die Veranstaltung "{$a->eventname}" wurde aktualisiert auf: {$a->statuslabel}.';
$string['resources:notification_status_changed_note'] = '{$a->notelabel}: {$a->note}';
$string['resources:notification_status_changed_subject'] = 'Ressourcenstatus aktualisiert: {$a->eventname}';
$string['resources:open_settings'] = 'Ressourcen-Checklisten-Einstellungen';
$string['resources:overview'] = 'Ressourcen-Übersicht';
$string['resources:resource'] = 'Ressource';
$string['resources:resource_has_bookings'] = 'Diese Ressource kann nicht gelöscht werden, weil sie bereits in mindestens einer Buchung verwendet wurde. Deaktivieren Sie sie stattdessen.';
$string['resources:rooms'] = 'Räume';
$string['resources:rooms_help'] = 'Wählen Sie Räume aus, in denen diese Ressource verfügbar ist. Leer lassen, wenn die Ressource in allen Räumen verfügbar ist. Mehrere Räume können durch Halten von CTRL ausgewählt werden.';
$string['resources:settings_column'] = 'Einstellungen';
$string['resources:settings_saved'] = 'Einstellungen erfolgreich gespeichert.';
$string['resources:status'] = 'Ressourcenstatus';
$string['resources:statusnote_inprogress'] = 'Notiz';
$string['resources:statusnote_rejected'] = 'Begründung';
$string['resources:statusnote_too_long'] = 'Der Text darf höchstens {$a} Zeichen lang sein.';
$string['resourcestatus_notifications_desc'] = 'Sendet Moodle-Benachrichtigungen bei einer echten Aenderung des Ressourcenstatus an einem Event (nicht bei Due-Date-Erinnerungen). Waehlen Sie, welche Rollen diese Nachrichten erhalten.';
$string['resourcestatus_notifications_enabled'] = 'Benachrichtigungen bei Ressourcen-Statuswechsel aktivieren';
$string['resourcestatus_notifications_enabled_desc'] = 'Wenn deaktiviert, werden bei Ressourcen-Statuswechseln keine Nachrichten versendet.';
$string['resourcestatus_notifications_heading'] = 'Benachrichtigungen bei Ressourcen-Statuswechsel';
$string['resourcestatus_notify_bookingperson'] = 'Buchende Person benachrichtigen';
$string['resourcestatus_notify_bookingperson_desc'] = 'Sendet Ressourcen-Statuswechsel an die buchende Person (Erstellerin/Ersteller / usercreated).';
$string['resourcestatus_notify_otherexaminers'] = 'Weitere Pruefende benachrichtigen';
$string['resourcestatus_notify_otherexaminers_desc'] = 'Sendet Ressourcen-Statuswechsel an weitere Pruefende des Events.';
$string['resourcestatus_notify_personincharge'] = 'Verantwortliche Person benachrichtigen';
$string['resourcestatus_notify_personincharge_desc'] = 'Sendet Ressourcen-Statuswechsel an die verantwortliche Person.';
$string['role'] = 'Rolle';
$string['role_help'] = 'Diese Rollen werden dem Checklisten-Element zugewiesen und sind für die Ausführung verantwortlich. Mehrere Rollen können durch Halten von STRG ausgewählt werden.';
$string['rolepreset_bookingperson'] = 'Buchende';
$string['rolepreset_bookingperson_help'] = 'Buchende: Personen, die eine Anfrage für eine E-Prüfung stellen (Prüfende, Prüfungsamt, studentische Hilfskräfte, wissenschaftliches Personal, ...).';
$string['rolepreset_examiner'] = 'Prüfende';
$string['rolepreset_examiner_help'] = 'Prüfende: Personen, die einer Universität angehören oder mit dieser verbunden sind und die Studierende prüfen.';
$string['rolepreset_observer'] = 'Beobachtende';
$string['rolepreset_observer_help'] = 'Beobachtende: Personen, die Veranstaltungen nur einsehen können (z.B. Raumverwaltung, Prüfungsamt, Dekanat, Service-Team einer anderen Universität).';
$string['rolepreset_serviceteam'] = 'Service-Team';
$string['rolepreset_serviceteam_help'] = 'Service-Team: Personen, die im E-Assessment-Service arbeiten und Prüfungsbuchungen verwalten.';
$string['rolepreset_supportonsite'] = 'Support vor Ort';
$string['rolepreset_supportonsite_help'] = 'Support vor Ort: Personen, die eine Prüfung vor Ort unterstützen.';
$string['rolepresetdownloads'] = 'Downloads der Rollen-Vorlagen';
$string['room'] = 'Raum';
$string['room_active'] = 'Aktiv';
$string['room_active_help'] = 'Legt fest, ob dieser Raum für neue Termine zur Auswahl steht.';
$string['room_color'] = 'Farbe';
$string['room_data_edit'] = 'Raumdaten bearbeiten';
$string['room_doesnt_have_enough_seats'] = 'Der gewählte Raum hat nicht genügend Plätze für die angegebene Anzahl an Teilnehmenden.';
$string['room_edit'] = 'Raum bearbeiten';
$string['room_legend_seats'] = 'Plätze: {$a}';
$string['room_location'] = 'Ort';
$string['room_mode'] = 'Raummodus';
$string['room_mode_free'] = 'Freie Auswahl innerhalb der Zeitfenster';
$string['room_mode_slots'] = 'Buchungen können nur zu Beginn eines Zeitfensters starten';
$string['room_mode_top_to_bottom'] = 'Tage nur von oben nach unten befüllen';
$string['room_overlapping_allow_all'] = 'Alle sich überschneidenden Termine zulassen';
$string['room_overlapping_allow_none'] = 'Keine Überschneidungen zulassen';
$string['room_overlapping_mode'] = 'Soll Überschneidung von Terminen verhindert werden?';
$string['room_overlapping_non_confirmed'] = 'Überschneidungen mit nicht bestätigten Terminen zulassen';
$string['room_overview'] = 'Raumübersicht';
$string['room_overview_back_to_calendar'] = 'Zurück zum Kalender';
$string['room_overview_column_description'] = 'Beschreibung';
$string['room_overview_column_name'] = 'Name';
$string['room_overview_column_resources'] = 'Ressourcen';
$string['room_overview_column_seats'] = 'Plätze';
$string['room_overview_column_shortname'] = 'Kürzel';
$string['room_overview_empty'] = 'Es sind derzeit keine aktiven Räume vorhanden.';
$string['room_overview_filter'] = 'Räume filtern';
$string['room_overwrite_extratimeafter'] = 'Globale extratimeafter-Einstellung überschreiben?';
$string['room_overwrite_extratimebefore'] = 'Globale extratimebefore-Einstellung überschreiben?';
$string['room_seats'] = 'Anzahl an Plätzen';
$string['room_shortname'] = 'Kurzname';
$string['room_shortname_help'] = 'Kurzname des Raums mit maximal 6 Zeichen. Dieser wird in der Kalenderansicht verwendet.';
$string['room_shortname_toolong'] = 'Der Kurzname darf nicht länger als 6 Zeichen sein.';
$string['roomid_empty_notice'] = 'Es sind keine aktiven Räume vorhanden. Führen Sie zuerst den Install Helper aus.';
$string['rooms'] = 'Räume';
$string['rooms_help'] = 'Diese Räume werden dem Checklisten-Element zugewiesen. Mehrere Räume können durch Halten von STRG ausgewählt werden.';
$string['runinstallhelper'] = 'BookIt-Rollen installieren';
$string['runinstallhelper_ready_state'] = 'BookIt-Rollen und Kalender-Baseline sind bereits installiert.';
$string['runinstallhelper_result_failed'] = 'BookIt-Rollen-Installation fehlgeschlagen. Importierte Rollen: {$a->rolesimported}; angelegte Baseline-Objekte: {$a->baselinecreated}; Fehler: {$a->errors}.';
$string['runinstallhelper_result_idempotent'] = 'BookIt-Rollen-Installation hat die vorhandene Konfiguration bestätigt. Beibehaltene Rollen-Presets: {$a->rolesskipped}; verifizierte Baseline-Objekte: {$a->baselineverified}.';
$string['runinstallhelper_result_partial'] = 'BookIt-Rollen-Installation wurde nur teilweise abgeschlossen. Importierte Rollen: {$a->rolesimported}; beibehaltene Presets: {$a->rolesskipped}; angelegte Baseline-Objekte: {$a->baselinecreated}; verifizierte Baseline-Objekte: {$a->baselineverified}; Fehler: {$a->errors}.';
$string['runinstallhelper_result_success'] = 'BookIt-Rollen wurden erfolgreich installiert. Importierte Rollen: {$a->rolesimported}; angelegte Baseline-Objekte: {$a->baselinecreated}.';
$string['runinstallhelperinfo'] = 'Installiert oder prüft die mitgelieferten BookIt-Rollen-Presets und die Standard-Kalender-Baseline (Institution, Raum, Wochenplan). Legt keine Demo-Checkliste und keine Demodaten an.';
$string['select_coursetemplate'] = 'Kursvorlage auswählen';
$string['select_coursetemplate_help'] = 'Wählen Sie die Kursvorlage für den Kurs aus, in dem Ihre Prüfung stattfindet.';
$string['select_semester'] = 'Semester';
$string['select_semester_help'] = 'Wählen Sie das Semester aus, in dem der Termin stattfindet';
$string['selectevents'] = 'Bitte markieren Sie die zu exportierenden Ereignisse:';
$string['semesterlookaheadyears'] = 'Jahre zukünftiger Semester';
$string['semesterlookaheadyears_desc'] = 'Wie viele zukünftige Kalenderjahre im Semester-Selektor angeboten werden sollen.';
$string['semesterlookbackyears'] = 'Jahre vergangener Semester';
$string['semesterlookbackyears_desc'] = 'Wie viele vergangene Kalenderjahre im Semester-Selektor angeboten werden sollen.';
$string['settings_display_day'] = 'Tagesansicht';
$string['settings_display_heading'] = 'Kalenderanzeige pro Ansicht';
$string['settings_display_heading_desc'] = 'Legen Sie fest, wie Prüfungen in jeder Ansicht dargestellt werden. Noch nicht umgesetzte Modi sind als geplant markiert.';
$string['settings_display_month'] = 'Monatsansicht';
$string['settings_display_na'] = 'n. v.';
$string['settings_display_planned'] = 'geplant';
$string['settings_display_week'] = 'Wochenansicht';
$string['settings_eventdefaultduration'] = 'Standarddauer eines Termins (Min.)';
$string['settings_eventdurationstepwidth'] = 'Schrittweite für die Termindauer (Min.)';
$string['settings_eventmaxduration'] = 'Maximale Dauer eines Termins (Min.)';
$string['settings_eventmaxyear'] = 'Maximales Jahr für Eventauswahl';
$string['settings_eventmaxyear_desc'] = 'Legen Sie das maximale auswählbare Jahr für einen Termin fest. Hinweis: Dies gilt nur für Rollen mit der Berechtigung <code>caneditinternal</code>.';
$string['settings_eventminyear'] = 'Minimales Jahr für Eventauswahl';
$string['settings_eventminyear_desc'] = 'Legen Sie das minimale auswählbare Jahr für einen Termin fest. Hinweis: Dies gilt nur für Rollen mit der Berechtigung <code>caneditinternal</code>.';
$string['settings_eventstartstepwidth'] = 'Schrittweite fuer Startzeit';
$string['settings_eventyear_current'] = 'Aktuelles Jahr';
$string['settings_eventyear_minus1'] = '-1 Jahr';
$string['settings_eventyear_minus2'] = '-2 Jahre';
$string['settings_eventyear_plus1'] = '+1 Jahr';
$string['settings_eventyear_plus2'] = '+2 Jahre';
$string['settings_extratime_after'] = 'Zusätzliche Zeit nach dem Termin (min)';
$string['settings_extratime_after_desc'] = 'Zusätzliche Zeit in Minuten, die automatisch nach dem Termin hinzuaddiert wird, um Nacharbeiten zu erlauben.';
$string['settings_extratime_before'] = 'Zusätzliche Zeit vor dem Termin (min)';
$string['settings_extratime_before_desc'] = 'Zusätzliche Zeit in Minuten, die automatisch vor dem Termin hinzuaddiert wird, um Vorarbeiten zu erlauben.';
$string['settings_general'] = 'Allgemeine Einstellungen';
$string['settings_layout_horizontal'] = 'Horizontal (Raster, nebeneinander)';
$string['settings_layout_label'] = 'Layout';
$string['settings_layout_vertical'] = 'Vertikal (Liste, eine Zeile pro Termin)';
$string['settings_master_checklist_desc'] = 'Konfiguration der Master-Checkliste';
$string['settings_maxevents_label'] = 'Max. Termine pro Slot';
$string['settings_overlap_label'] = 'Überlappende Termine';
$string['settings_overlap_overlapping'] = 'Überlappend (Standard)';
$string['settings_overlap_separated'] = 'Nebeneinander (abgegrenzt)';
$string['settings_overview'] = 'Einstellungsübersicht';
$string['settings_pdf_logo_custom'] = 'Benutzerdefiniertes PDF-Logo';
$string['settings_pdf_logo_custom_desc'] = 'Laden Sie ein benutzerdefiniertes Logo hoch, das in PDF-Checklisten verwendet wird, wenn oben "Benutzerdefiniertes Logo" ausgewählt ist. Unterstützte Formate: PNG, JPG, JPEG. Optimale Breite: 200-400px.';
$string['settings_pdf_logo_enable'] = 'Logo in PDF-Checkliste aktivieren';
$string['settings_pdf_logo_enable_desc'] = 'Ein Logo im Kopf der exportierten PDF-Checklisten anzeigen.';
$string['settings_pdf_logo_source'] = 'Logo-Quelle';
$string['settings_pdf_logo_source_custom'] = 'Benutzerdefiniertes Logo';
$string['settings_pdf_logo_source_desc'] = 'Wählen Sie die Quelle für das in PDF-Checklisten angezeigte Logo.';
$string['settings_pdf_logo_source_site'] = 'Site-Logo (core_admin | logo)';
$string['settings_pdf_logo_source_theme'] = 'Theme-Logo (theme_boost_union | logo)';
$string['settings_publicexamcalendar_desc'] = 'Zeigt unter dem BookIT-Kalender eine öffentliche URL zum Abonnieren des Kalenders an. Der öffentliche Kalender enthält bestätigte Buchungen ohne Veranstaltungsdetails.';
$string['settings_publicexamcalendar_label'] = 'Öffentlichen Prüfungskalender aktivieren';
$string['settings_roomcolors_desc'] = 'Wenn alle Prüfungen eines Slots denselben Raum haben, den Summary-Block in der Raumfarbe einfärben statt in einer Palettenfarbe.';
$string['settings_roomcolors_label'] = 'Summary-Blöcke nach Raumfarbe';
$string['settings_slotdisplay_current'] = 'Aktuelle Kalenderdarstellung';
$string['settings_slotdisplay_desc'] = 'Legt fest, ob der Kalender die aktuelle Darstellung verwendet oder buchbare Zeitfenster anhand der Wochenpläne und nicht verfügbare Zeiten anzeigt. Zeiten außerhalb aller konfigurierten Wochenpläne werden dann ausgegraut und sind nicht anklickbar. Raumzuweisungen der Wochenpläne werden ignoriert. Gilt nur für die horizontale Tages- und Wochenansicht.';
$string['settings_slotdisplay_label'] = 'Darstellung der Zeitfenster';
$string['settings_slotdisplay_weekplans'] = 'Wochenplan-Zeitfenster und nicht verfügbare Zeiten anzeigen';
$string['settings_summary_hover'] = 'An — „N Prüfungen" pro Slot, Details bei Mouseover';
$string['settings_summary_label'] = 'Zusammenfassung (Slot-Summen)';
$string['settings_summary_off'] = 'Aus — einzelne Prüfungen anzeigen';
$string['settings_summary_on'] = 'An — „N Prüfungen" pro Slot, Klick zum Ausklappen';
$string['settings_val_horizontal'] = 'horizontal';
$string['settings_val_overlapping'] = 'überlappend';
$string['settings_val_separated'] = 'abgegrenzt';
$string['settings_val_vertical'] = 'vertikal';
$string['settings_vertical_label'] = 'Vertikale (gestapelte) Anzeige';
$string['settings_weekdaysvisible'] = 'Im Kalender angezeigte Wochentage';
$string['settings_weekdaysvisible_desc'] = 'Wählen Sie aus, welche Wochentage im BookIt-Kalender erscheinen und für Ereignisse ausgewählt werden können.
     <br><em>Standard: Montag, Dienstag, Mittwoch, Donnerstag, Freitag</em><br>
     <span style="color:#b50000;">
         Bitte beachten Sie, dass durch das Ausblenden von Wochentagen bereits gebuchte Ereignisse
         an diesen Tagen nicht mehr angezeigt werden.
     </span>';
$string['sort'] = 'Sortieren';
$string['sortorder_must_be_positive'] = 'Die Sortierreihenfolge muss eine positive Zahl sein.';
$string['time'] = 'Zeit';
$string['time_help'] = "Wenn das Fälligkeitsdatum für das Checklisten-Element 'before' oder 'after' ist, definiert diese Einstellung, wie viele Tage vor oder nach der Prüfung das Checklisten-Element abgeschlossen werden soll.";
$string['tools'] = 'Werkzeuge';
$string['weekday_friday_short'] = 'Fr';
$string['weekday_monday_short'] = 'Mo';
$string['weekday_saturday_short'] = 'Sa';
$string['weekday_sunday_short'] = 'So';
$string['weekday_thursday_short'] = 'Do';
$string['weekday_tuesday_short'] = 'Di';
$string['weekday_wednesday_short'] = 'Mi';
$string['weekplan'] = 'Wochenplan';
$string['weekplan_active'] = 'Aktiver Wochenplan';
$string['weekplan_assignment_edit'] = 'Wochenplan-Zuweisung bearbeiten';
$string['weekplan_assignment_overlaps'] = 'Der eingegebene Zeitraum überschneidet sich mit einer bereits bestehenden Wochenplan-Zuweisung.';
$string['weekplan_assignments'] = 'Wochenplan-Zuweisungen';
$string['weekplan_did_not_begin_with_weekday'] = 'Zeile beginnt nicht mit einem Wochentag';
$string['weekplan_edit'] = 'Wochenplan bearbeiten';
$string['weekplan_end_before_start'] = 'Der Endzeitpunkt muss nach dem Anfangszeitpunkt liegen!';
$string['weekplan_end_of_period'] = 'Ende des Zeitraums';
$string['weekplan_help'] = 'Der Wochenplan definiert die verfügbaren Zeitslots und Raumzuweisungen für dieses Semester.';
$string['weekplan_start_of_period'] = 'Anfang des Zeitraums';
$string['weekplans'] = 'Wochenpläne';
$string['when_done'] = 'Wenn erledigt';
$string['when_due'] = 'Wenn fällig';
