https://github.com/melanietreitinger/mod_bookit/tree/feature/backup

# Todo

-[ ] Implementieren, wenn beim Restore die Räume bzw. die Ressourcen oder die Checkliste nicht vorhanden sind - ggf diese Abhängigkeiten mit ins Backup integrieren?

## Aktueller Status:

Die Restore-Implementierung prüft diese **global geteilten Katalogeinträge** ausdrücklich. Fehlt einer, wirft sie `invalidrecord` und der Restore kann nicht normal fortfahren.

Geprüft wird derzeit jeweils die **ID**, nicht ob ein gleichnamiger Eintrag existiert. Eine zufällig identische ID auf dem Zielsystem könnte deshalb auf einen anderen Katalogeintrag zeigen.

- **Raum** (`bookit_room`) oder **Institution** (`bookit_institution`), falls das Event eine ID dafür enthält.
- **Ressource** (`bookit_resource`), falls das Event eine Ressourcenverknüpfung hat.
- **Checklisteneintrag** (`bookit_checklist_item`), falls ein Checklist-Status dazu gesichert wurde.

Weitere Beziehungen werden anders behandelt:
- **User-** und **Kurs-IDs** werden über Moodle-Mappings angepasst;
- nicht zugeordnete User in den CSV-Listen der **Prüfer** und **Supportpersonen** werden ausgelassen.
- Fehlt eine passende **Event-Customfield**-Definition auf dem Zielsystem, wird dieser Customfield-Wert übersprungen, statt einen Fehler auszulösen.