# Verwaltungsanfragen auf hausverw.de – Design-Spezifikation

Datum: 2. September 2026

Status: fachlich freigegeben

## 1. Ziel

hausverw.de erhält auf der Startseite einen neuen, eigenständigen Einstiegsbereich für Anfragen zur WEG- und Mietverwaltung. Der Bereich steht oberhalb des vorhandenen Seminar-Heros. Das bestehende Schulungsangebot und dessen Inhalte bleiben unverändert bestehen.

Der neue Bereich ist ein Testballon für die Nachfrage von Eigentümergemeinschaften und Vermietern. hausverw.de kann die Anfragen später selbst, über regionale Partner oder in einem hybriden Modell mit digitaler Unterstützung bearbeiten. Für Interessenten tritt hausverw.de als konkreter Lösungsanbieter mit einem deutschlandweiten Netzwerk auf. Der Hero kommuniziert keine internen Unsicherheiten über das spätere Betriebsmodell und garantiert weder Verfügbarkeit noch Preis oder Reaktionszeit.

Jeder Interessent darf das Formular vollständig absenden. Postleitzahl, Einheitenzahl und andere Antworten dienen der Analyse und späteren Zuordnung; sie führen niemals zu einer Ablehnung im Formular.

## 2. Positionierung und Haupttexte

Der neue Hero verwendet folgende Textrichtung:

- Eyebrow: „Deutschlandweites Verwalternetzwerk“
- Überschrift: „Hausverwaltung gesucht? Wir finden die passende Lösung.“
- Einleitung: „Für Wohnungseigentümergemeinschaften und Vermieter – mit erfahrenen Immobilienprofis, persönlicher Betreuung und digitaler Unterstützung.“
- Vertrauenselemente: „Unverbindliche Anfrage“, „Bundesweites Netzwerk“, „Persönliche Rückmeldung“

Der Hero enthält zwei gleichwertige Einstiegskarten:

1. „WEG-Verwaltung“ mit dem CTA „Kostenlos Verwaltung anfragen“
2. „Mietverwaltung“ mit dem CTA „Kostenlos Verwaltung anfragen“

Die Erfolgsnachricht nach dem Absenden lautet:

> Vielen Dank! Wir prüfen Ihre Anfrage und melden uns persönlich bei Ihnen.

Es wird keine feste Antwortfrist versprochen.

## 3. Visuelles Design und Platzierung

Der Verwaltungs-Hero erscheint unmittelbar unter der vorhandenen Seitennavigation und unmittelbar vor dem aktuellen Seminar-Hero. Der Seminar-Hero bleibt inhaltlich und funktional unverändert.

Die freigegebene Gestaltung verwendet:

- ein großflächiges Immobilienmotiv mit dunklem Verlauf für sichere Textlesbarkeit;
- die bestehende hausverw.de-Farbwelt: Blau für WEG, Orange für Mietverwaltung und Grün sparsam für positive Vertrauenselemente;
- Text und Angebotskarten im linken beziehungsweise mittleren Bereich;
- eine möglichst freie, sichtbare Bildwirkung auf der rechten Seite;
- zwei Karten nebeneinander auf großen Bildschirmen und untereinander auf kleinen Bildschirmen;
- die bestehende Navigation und Wortmarke unverändert oberhalb des neuen Bereichs.

Als initiales Motiv wird das bereits vorhandene Bild `assets/img/apartment-architecture-balcony-259950.jpg` verwendet. Das Motiv wird im CMS austauschbar angelegt.

Matera dient als Referenz für die Grundidee des Funnels. Matera-Logos, Illustrationen, Bilddateien und markentypische Gestaltungselemente werden nicht übernommen.

## 4. Formularinteraktion

Ein Klick auf eine Karte öffnet den dazugehörigen Wizard als Dialog über der Startseite. Der Dialog funktioniert mit Tastatur, hält den Fokus innerhalb des Dialogs und setzt den Fokus beim Öffnen auf die aktuelle Frage. Escape und eine sichtbare Schließen-Schaltfläche schließen den Dialog. Beim Schließen vor dem Absenden wird keine Anfrage gespeichert.

Pro Ansicht wird genau eine Frage gezeigt. Eine Fortschrittsanzeige zeigt die aktuelle Position. Auswahlfragen wechseln nach einer kurzen, verständlichen Rückmeldung automatisch zum nächsten Schritt. Zahl-, Text- und Kontaktschritte besitzen eine sichtbare Weiter-Schaltfläche. Eine Zurück-Schaltfläche ist ab Schritt zwei verfügbar. Bereits eingegebene Werte bleiben beim Zurückgehen erhalten.

Bei jeder Antwortoption „Anderes“ oder „Andere Rolle“ erscheint direkt darunter ein optionales Freitextfeld. Das Feld blockiert den nächsten Schritt nicht. Wird zwischenzeitlich eine andere Option gewählt und später wieder zu „Anderes“ zurückgekehrt, bleibt der eingegebene Text während der laufenden Sitzung erhalten.

Es gibt keine Disqualifizierungs-, Nicht-verfügbar- oder Abbruchstrecke aufgrund fachlicher Antworten.

## 5. WEG-Verwaltungsformular

### Schritt 1: Anliegen

Frage: „Welches Anliegen hat Ihre WEG?“

- Verwalterwechsel
- Unterstützung bei der Selbstverwaltung
- Verwaltung für eine neu gegründete WEG
- Anderes Anliegen

Bei „Anderes Anliegen“ erscheint ein freiwilliger Freitext.

### Schritt 2: Rolle

Frage: „Welche Rolle haben Sie?“

- Beirat
- Miteigentümer
- Verwalter
- Mieter
- Andere Rolle

Bei „Andere Rolle“ erscheint ein freiwilliger Freitext.

### Schritt 3: bisherige Verwaltung

Frage: „Wie wird die WEG heute verwaltet?“

- Durch eine Hausverwaltung
- Selbstverwaltet
- Neu gegründete WEG
- Derzeit ohne Verwaltung
- Anders

Bei „Anders“ erscheint ein freiwilliger Freitext.

### Schritt 4: Einheiten

Frage: „Wie viele Einheiten umfasst die WEG?“

- 1–3 Einheiten
- 4–9 Einheiten
- 10–20 Einheiten
- 21–50 Einheiten
- Mehr als 50 Einheiten

### Schritt 5: Standort

Frage: „Wo befindet sich die Immobilie?“

- Pflichtfeld Postleitzahl
- exakt fünf Ziffern
- jede gültige deutsche Postleitzahl darf fortfahren

### Schritt 6: Kontakt

Frage: „Wie dürfen wir Sie erreichen?“

- Vorname, Pflichtfeld
- Nachname, Pflichtfeld
- E-Mail-Adresse, Pflichtfeld
- Telefonnummer, freiwillig, mit dem Hinweis „Für eine schnellere Rückmeldung“
- Zustimmung zur möglichen Partnerweitergabe, Pflichtfeld

## 6. Mietverwaltungsformular

### Schritt 1: Einheiten

Frage: „Wie viele Einheiten vermieten Sie?“

- Pflichtfeld Zahl
- ganzzahliger Wert ab 1

### Schritt 2: bisherige Verwaltung

Frage: „Wer verwaltet die Einheiten heute?“

- Ich selbst
- Eine andere Verwaltung
- Derzeit niemand
- Anders

Bei „Anders“ erscheint ein freiwilliger Freitext.

### Schritt 3: Unterstützungsbedarf

Frage: „Welche Unterstützung suchen Sie?“

- Komplette Mietverwaltung
- Sondereigentumsverwaltung
- Neuvermietung
- Noch unsicher
- Andere Unterstützung

Bei „Andere Unterstützung“ erscheint ein freiwilliger Freitext.

### Schritt 4: Standort

Frage: „Wo befindet sich die Immobilie?“

- Pflichtfeld Postleitzahl
- exakt fünf Ziffern
- jede gültige deutsche Postleitzahl darf fortfahren

### Schritt 5: Kontakt

Frage: „Wie dürfen wir Sie erreichen?“

- Vorname, Pflichtfeld
- Nachname, Pflichtfeld
- E-Mail-Adresse, Pflichtfeld
- Telefonnummer, freiwillig, mit dem Hinweis „Für eine schnellere Rückmeldung“
- Zustimmung zur möglichen Partnerweitergabe, Pflichtfeld

## 7. Partnerweitergabe und Datenschutztext

Im letzten Schritt wird folgende Pflichtzustimmung angezeigt:

> Ich bin damit einverstanden, dass hausverw.de meine Anfrage bearbeitet und meine Angaben zur Vermittlung einer passenden Verwaltungslösung an einen ausgewählten regionalen Partner weitergeben darf. Weitere Informationen finden Sie in der Datenschutzerklärung.

„Datenschutzerklärung“ verlinkt auf die vorhandene Datenschutzseite. Der gespeicherte Lead enthält den Zeitpunkt der Zustimmung sowie eine Version des angezeigten Textes. Eine Zustimmung zu allgemeiner Werbung oder zu einem Newsletter wird nicht mit der Anfrage gekoppelt.

Die Datenschutzerklärung wird vor dem Produktivstart um Verarbeitungszweck, Datenkategorien, Empfängerkategorien, Speicherdauer und Betroffenenrechte für Verwaltungsanfragen ergänzt. Die endgültige rechtliche Formulierung wird vor Veröffentlichung fachlich geprüft.

## 8. Technische Architektur

Die Funktion wird als eigenes Winter-CMS-Plugin `Camindu.ManagementLeads` umgesetzt. Winter-Core, Laravel-Core und das vorhandene Kontaktformular-Plugin werden nicht verändert.

Das Plugin enthält klar getrennte Einheiten:

- Frontend-Komponente `ManagementLeadFunnel` für Darstellung, Assets, serverseitige Validierung und AJAX-Handler;
- Lead-Modell und Migrationen;
- Backend-Controller für Liste und Detailansicht;
- Einstellungsmodell für Mail-Empfänger und Absender;
- Mail-Template;
- Dienst für Speicherung und Benachrichtigung;
- geplanter Task für Anonymisierung;
- Berechtigung `camindu.managementleads.manage_leads`.

Das Theme erhält einen neuen Inhaltsbaustein `management-lead-hero`. Er wird auf der Startseite als erster Baustein eingesetzt. Das Layout `Multi.htm` bindet die Komponente ein und rendert den neuen Baustein, ohne bestehende Inhaltsbausteine umzubauen. Sichtbare Texte und Hintergrundbild des Heros bleiben über das CMS bearbeitbar. Operative Einstellungen wie Mail-Empfänger und Absender liegen in den Plugin-Einstellungen.

Die Styles und das JavaScript des Funnels werden als eigene, namespacete Assets geladen. Sie verändern keine globalen Theme-Klassen und setzen weiterhin die im Projekt vorhandenen Browser- und PHP-Anforderungen voraus.

## 9. Datenfluss beim Absenden

1. Der Browser sendet das vollständige Formular über den Winter-AJAX-Handler.
2. Der Server prüft CSRF-Token, Übermittlungs-ID, Spam-Schutz, erlaubte Werte, Pflichtfelder, Formate und Maximallängen.
3. Freitexte werden normalisiert und von HTML bereinigt.
4. Der Lead wird mit eindeutiger Übermittlungs-ID in der Datenbank gespeichert.
5. Nach erfolgreicher Speicherung wird die Benachrichtigungsmail versendet.
6. Bei erfolgreichem Mailversand werden Versandstatus und Versandzeitpunkt aktualisiert.
7. Bei einem Mailfehler bleibt der Lead gespeichert und erhält den Status „Benachrichtigung fehlgeschlagen“.
8. Der Browser zeigt die Erfolgsnachricht, sobald die Datenbank den Lead erfolgreich angenommen hat.

Die eindeutige Übermittlungs-ID besitzt einen Unique-Index und verhindert doppelte Leads durch Doppelklick, Wiederholung derselben AJAX-Anfrage oder erneutes Laden der Erfolgsansicht.

Schlägt die Datenbankspeicherung fehl, wird keine Erfolgsansicht gezeigt. Der Dialog behält seine Eingaben und bietet „Erneut versuchen“ sowie die bestehende Kontaktadresse als Alternative an. Technische Details werden nur serverseitig und ohne Formularinhalte protokolliert.

## 10. Datenmodell

Die zentrale Lead-Tabelle speichert:

- interne ID und öffentliche UUID;
- eindeutige Übermittlungs-ID;
- Verwaltungsart `weg` oder `rental`;
- Bearbeitungsstatus `new`, `contacted`, `forwarded` oder `done`;
- WEG-Anliegen und optionalen Freitext;
- Rolle und optionalen Freitext;
- bisherige Verwaltung und optionalen Freitext;
- WEG-Einheitenklasse oder konkrete Miet-Einheitenzahl;
- Unterstützungsart für Mietverwaltung und optionalen Freitext;
- vollständige Postleitzahl;
- Vorname, Nachname, normalisierte E-Mail-Adresse und optionale Telefonnummer;
- Zeitpunkt und Textversion der Partnerzustimmung;
- Quellseite, Referrer und UTM-Parameter;
- interne Notiz;
- Mailstatus, Versandzeitpunkt und gekürzte technische Fehlermeldung;
- Erstellungs- und Änderungszeitpunkt;
- Zeitpunkt der letzten fachlichen Bearbeitung. Dieser wird beim Eingang gesetzt und nur durch eine Statusänderung oder das Speichern einer internen Notiz erneuert.

Häufig gefilterte Antworten erhalten eigene Spalten. Ergänzende technische Metadaten werden als serialisierter Text mit Laravel-Cast gespeichert, damit keine native JSON-Spalte vorausgesetzt wird. Dadurch bleibt die Lösung mit dem vorhandenen PHP-7.4-/Laravel-6-Stack und älteren MySQL-Versionen kompatibel.

Roh-IP-Adressen werden nicht dauerhaft im Lead gespeichert. Eine gegebenenfalls für Rate-Limiting benötigte IP-Kennung wird nur kurzzeitig als nicht rückrechenbarer Hash im Cache gehalten.

## 11. Winter-Backend

Das Backend erhält den Menüpunkt „Verwaltungsanfragen“ mit:

- Listenansicht und Volltextsuche;
- Filtern nach Verwaltungsart, Status, Postleitzahl, Einheitenklasse, Mailstatus und Zeitraum;
- Detailansicht aller Antworten und Freitexte;
- Bearbeitungsstatus und interner Notiz;
- erneutem Mailversand bei Versandfehlern;
- CSV-Export der aktuell gefilterten Treffer;
- manuellem Löschen mit Bestätigung;
- Zugriff ausschließlich für Benutzer mit der Plugin-Berechtigung.

Partnerverwaltung, automatische Partnerzuweisung, Benutzerportal, Angebotsberechnung und CRM-Synchronisation sind nicht Bestandteil des MVP.

## 12. Aufbewahrung und Anonymisierung

Personenbezogene Leads werden zwölf Monate nach der letzten fachlichen Bearbeitung automatisch anonymisiert. Da dieser Zeitpunkt bereits beim Eingang gesetzt wird, werden auch nie bearbeitete Leads zwölf Monate nach Eingang erfasst. Der geplante Task läuft täglich.

Bei der Anonymisierung werden dauerhaft entfernt:

- Name;
- E-Mail-Adresse;
- Telefonnummer;
- vollständige Postleitzahl;
- alle Freitexte und internen Notizen;
- Referrer, Quellseite und nicht für die Statistik erforderliche Metadaten;
- Zustimmungsdetails, die nach der Anonymisierung keinem Vorgang mehr zugeordnet werden müssen.

Vor dem Löschen werden ausschließlich aggregierte Statistikwerte nach Kalendermonat, Verwaltungsart, Einheitenklasse, Abschlussstatus und den ersten zwei Ziffern der Postleitzahl fortgeschrieben. Die Statistik enthält keine einzelnen Lead-Zeilen und keine Freitexte. Anschließend wird der ursprüngliche Lead hart gelöscht. Manuell gelöschte Leads werden unmittelbar hart gelöscht und nicht nachträglich in eine personenbezogene Wiederherstellungsablage verschoben.

## 13. Spam-, Sicherheits- und Validierungsregeln

- Winter-CSRF-Schutz für jede Übermittlung;
- unsichtbares Honeypot-Feld;
- Mindestdauer zwischen Öffnen und Absenden;
- Rate-Limiting über kurzlebigen, gehashten Client-Schlüssel;
- serverseitige Allowlist für alle Auswahlwerte;
- feste Maximallängen für Namen, Telefon, E-Mail, Freitexte, Referrer und UTM-Werte;
- E-Mail- und PLZ-Formatprüfung;
- ganzzahlige Einheitenzahl ab 1;
- Entfernung von HTML aus Freitexten;
- Escaping aller Werte in Backend und E-Mail;
- keine Kontakt- oder Formulardaten in Anwendungslogs;
- keine personenbezogenen Daten in Analytics-Ereignissen.

## 14. Tracking und Erfolgsmessung

Der Funnel sendet über die vorhandene Tracking-Integration ausschließlich anonyme Ereignisse:

- `management_hero_view`;
- `management_funnel_start` mit Verwaltungsart;
- `management_funnel_step` mit Verwaltungsart und Schrittnummer;
- `management_funnel_validation_error` mit Feldkategorie, jedoch ohne Feldwert;
- `management_lead_saved` mit Verwaltungsart.

Postleitzahl, Name, E-Mail, Telefon, Freitext und Übermittlungs-ID werden niemals an das Webtracking übergeben. Detaillierte Nachfrageanalysen erfolgen im geschützten Backend beziehungsweise über den CSV-Export.

## 15. Barrierefreiheit und responsive Verhalten

- semantische Formularfelder, Labels und Fehlermeldungen;
- vollständige Tastaturbedienbarkeit;
- sichtbare Fokuszustände;
- Fokusfalle im Dialog und Rückgabe des Fokus an den auslösenden CTA;
- `aria-live` für Schrittwechsel, Validierungs- und Erfolgsmeldungen;
- ausreichende Farbkontraste;
- keine ausschließlich farbbasierte Statuskommunikation;
- responsiver Hero und Dialog ab 320 Pixel Breite;
- zwei Karten nebeneinander auf großen und untereinander auf kleinen Bildschirmen;
- keine horizontalen Überläufe.

## 16. Test- und Abnahmekriterien

Automatisierte Tests decken mindestens ab:

- erlaubte und unerlaubte Werte beider Formulararten;
- Pflichtfelder und optionale Telefonnummer;
- jede „Andere“-Option mit und ohne Freitext;
- Bereinigung und Maximallängen von Freitexten;
- Partnerzustimmung als Pflichtfeld;
- eindeutige Übermittlungs-ID und doppelte Übermittlung;
- Speicherung vor Mailversand;
- erfolgreicher und fehlgeschlagener Mailversand;
- Statusänderung und Backend-Berechtigung;
- Filter und CSV-Export;
- Anonymisierung nach zwölf Monaten;
- Ausschluss personenbezogener Werte aus Analytics-Daten.

Manuelle Browser-Abnahme umfasst:

- beide vollständigen Formularstrecken;
- Vor- und Zurücknavigation mit erhaltenen Eingaben;
- Ein- und Ausblenden sämtlicher optionaler Freitextfelder;
- Fokusführung, Escape und Schließen des Dialogs;
- verständliche Inline-Fehler;
- Doppelklick auf Absenden;
- simulierten Mailfehler;
- Mobil-, Tablet- und Desktopdarstellung;
- aktuelle Zielbrowser des bestehenden Projekts;
- PHP-7.4-Kompatibilität auf der Staging-Umgebung.

## 17. Veröffentlichung

Vor dem Produktivstart werden durchgeführt:

1. Datenbank-Backup;
2. Installation und Migration des Plugins auf Staging;
3. Konfiguration von Empfänger- und Absenderadresse;
4. Prüfung und Veröffentlichung der ergänzten Datenschutzerklärung;
5. vollständige Testanfrage für WEG- und Mietverwaltung;
6. Prüfung von Datenbankeintrag, Mailzustellung, Backend-Ansicht und Tracking;
7. Responsive- und Tastaturabnahme;
8. Installation und Migration in Produktion;
9. erneuter Smoke-Test in Produktion.

Bei einem Rollback wird der neue Hero-Inhaltsbaustein deaktiviert. Bestehende Seminarinhalte bleiben davon unberührt. Bereits eingegangene Leads bleiben im Backend erhalten, bis sie regulär bearbeitet, gelöscht oder anonymisiert werden.

## 18. Nicht Bestandteil des MVP

- automatisierte Auswahl oder Benachrichtigung regionaler Partner;
- Partnerzugänge und Partnerportal;
- automatische Angebotspreise;
- Terminbuchung;
- Dateiuploads;
- SMS-Benachrichtigungen;
- Newsletter-Anmeldung;
- CRM- oder Marketing-Automation;
- unvollständige Lead-Speicherung bei Formularabbruch;
- Änderungen am bestehenden Seminar-Hero oder Schulungsangebot;
- zusätzlicher CTA-Bereich unterhalb des Heros.
