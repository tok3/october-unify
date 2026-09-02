# Verwaltungsanfragen – Release-Checklist

**Status:** Nicht für Produktion freigegeben. Alle nachfolgenden Schritte, die mit Staging oder Produktion verbunden sind, werden erst nach der rechtlichen Freigabe des Datenschutztextes und einer dokumentierten fachlichen Abnahme ausgeführt.

## 1. Verbindliche Freigaben vor dem Release

- [ ] Der Abschnitt „Verwaltungsanfragen“ in `content/static-pages/datenschutz.htm` wurde rechtlich geprüft und ausdrücklich zur Veröffentlichung freigegeben. Der derzeit eingecheckte Text ist nur ein fachlicher Entwurf.
- [ ] Die fachlich verantwortliche Person hat den aktuellen Funnel, die sichtbaren Texte und die Empfängeradresse freigegeben.
- [ ] Ein konkreter Staging- und ein Produktionszeitraum sowie eine verantwortliche Person für den Rollback sind festgehalten.

Ohne alle drei Freigaben darf keine Migration ausgeführt und der CMS-Baustein nicht veröffentlicht werden.

## 2. Vor der Staging-Installation

- [ ] Den ausgerollten Theme- und Plugin-Commit notieren und lokal erneut prüfen.
- [ ] Ein verifiziertes Datenbank-Backup außerhalb des Webroots erstellen und Wiederherstellbarkeit prüfen.
- [ ] Die aktuellen Einstellungen der Produktiv- und Staging-Instanz sichern; insbesondere Mail-Konfiguration und Rollenberechtigungen.
- [ ] Den neuen CMS-Baustein noch nicht auf einer öffentlichen Seite aktivieren, bevor die nachfolgenden Installationsschritte und die Browser-Abnahme abgeschlossen sind.

## 3. Staging-Installation

Auf der Staging-Instanz im Winter-Projektstamm ausführen:

```bash
# Vorher: verifiziertes Datenbank-Backup außerhalb des Webroots erstellen.
php artisan winter:up
php artisan cache:clear
php artisan camindu:management-leads:anonymize
```

Danach im Winter-Backend:

- [ ] In den Plugin-Einstellungen Empfängeradresse, Absenderadresse und Absendername konfigurieren.
- [ ] Die Berechtigung `camindu.managementleads.manage_leads` ausschließlich den zuständigen Backend-Rollen erteilen.
- [ ] Den System-Cron für das minütliche Ausführen von `php artisan schedule:run` prüfen.
- [ ] Den Baustein `management-lead-hero` auf der Startseite oberhalb des unveränderten Seminar-Heros aktivieren.

## 4. Manuelle Browser-Abnahme

Jeden Punkt in Chrome, Firefox und Safari bei 320 px, 768 px und Desktop-Breite abnehmen und das Ergebnis je Browser/Breite dokumentieren:

- [ ] Der Verwaltungs-Hero steht direkt unter der Navigation; der bisherige Seminar-Hero folgt unmittelbar darunter und ist inhaltlich unverändert.
- [ ] Eine WEG- und eine Mietverwaltungsanfrage vollständig absenden; Datenbankeintrag, E-Mail, Backendansicht und anonyme Events prüfen.
- [ ] Alle fünf „Andere“-Felder ein- und ausblenden; Freitext beim Zurückgehen und beim erneuten Auswählen erhalten.
- [ ] Vor und Zurück, Auto-Advance bei Auswahl, Inline-Fehler, optionale Telefonnummer und die Pflichtzustimmung prüfen.
- [ ] Tab und Shift+Tab, Startfokus, Fokusfalle, Escape, sichtbares Schließen und Fokusrückgabe prüfen.
- [ ] Einen Doppelklick auslösen: genau ein Lead darf entstehen. Ein simuliertes SMTP-Versagen muss den Lead mit Status „Benachrichtigung fehlgeschlagen“ speichern und dennoch die Erfolgsmeldung zeigen.
- [ ] Einen simulierten Datenbankfehler prüfen: Eingaben bleiben erhalten; „Erneut versuchen“ und Kontaktalternative erscheinen; keine Erfolgsmeldung wird angezeigt.
- [ ] Backend ohne Berechtigung prüfen; danach mit Berechtigung Filter, Suche, Detail, Statuswechsel, Notiz, Retry, CSV-Export und Löschen prüfen.
- [ ] Einen Testlead mit abgelaufenem `last_handled_at` anonymisieren; Personenzeile löschen und Statistikdimensionen prüfen.
- [ ] Browser-Network-Payloads der Analytics-Events prüfen: Sie enthalten keine PLZ, Namen, E-Mail-Adressen, Telefonnummern, Freitexte oder IDs.

## 5. Produktionsfreigabe und Rollback

- [ ] Rechtliche und fachliche Freigaben aus Abschnitt 1 erneut gegen den auszurollenden Commit abgleichen.
- [ ] Ein verifiziertes Produktionsdatenbank-Backup außerhalb des Webroots erstellen.
- [ ] Nach der Produktionsmigration je eine WEG- und Mietverwaltungsanfrage als Smoke-Test senden und anschließend Datenbankeintrag, Mailzustellung, Backenddetail und Analytics-Payload prüfen.

Bei einem Rollback ausschließlich den CMS-Baustein `management-lead-hero` deaktivieren oder entfernen. Das Plugin und bereits gespeicherte Leads bleiben installiert. Anschließend prüfen, dass die bestehende Startseite wieder ohne den neuen Hero geladen wird und die Backenddaten weiterhin zugänglich sind.

## 6. Freigabeprotokoll

- Staging-Commit: ____________________
- Produktions-Commit: ____________________
- Rechtliche Freigabe (Name, Datum): ____________________
- Fachliche Freigabe (Name, Datum): ____________________
- Browser-Abnahme dokumentiert unter: ____________________
- Rollback-Verantwortung: ____________________
