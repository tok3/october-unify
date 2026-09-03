# Startseite: technische SEO, Erklärsektion und Veröffentlichung

**Datum:** 3. September 2026  
**Status:** Entwurf zur Abnahme

## Ausgangslage

Die lokale Startseite unter `http://localhost:8004/` ist der visuelle und inhaltliche Referenzstand. Sie enthält den neuen Hero zur Suche nach einer WEG- oder Mietverwaltung, das bestehende mehrstufige Lead-Formular und anschließend weiterhin das vollständige Fortbildungsangebot für Wohnimmobilienverwalter.

Der lokale Stand ist noch nicht vollständig veröffentlicht. Das Theme liegt vor dem GitHub-Remote, das Lead-Plugin besitzt noch kein Remote, und neue RainLab-Static-Pages werden durch die lokale Ignore-Regel nicht automatisch versioniert. Die öffentliche Website allein reicht nicht aus, um mögliche direkte Änderungen auf dem Server auszuschließen.

## Ziele

- Die Startseite bleibt ein Dachportal für Verwaltungssuchende und Hausverwalter mit Fortbildungsbedarf.
- Der bestehende lokale Seitenaufbau bleibt erhalten.
- Eine neue, kompakte Erklärsektion macht das Verwaltungsangebot verständlicher und wird als frei verschiebbarer Winter-CMS-Content-Chunk umgesetzt.
- Die technische SEO-Ausgabe der Startseite wird vollständig, korrekt und wartbar.
- JSON-LD bildet ausschließlich nachprüfbare Angaben ab.
- Der lokale Stand einschließlich Lead-Plugin wird reproduzierbar und mit Rückfallmöglichkeit veröffentlicht.

## Nicht-Ziele

- Noch keine besonderen Google-Ads-Landingpages.
- Keine massenhaft erzeugten Ortsseiten.
- Keine grundlegende Umgestaltung der bestehenden Schulungsabschnitte.
- Keine Behauptung, hausverw.de sei selbst bereits eine bundesweit tätige Hausverwaltung.
- Kein `LocalBusiness`-Markup für nicht vorhandene Niederlassungen oder regionale Partner.
- Noch keine Änderung der Google-Ads-Kampagnen.

## Seitenaufbau und Gestaltung

Der bestehende Hero bleibt unverändert. Direkt danach wird der Content-Chunk `management-lead-explainer` eingefügt. Danach folgen die bestehenden Fortbildungsabschnitte unverändert.

Die neue Sektion verwendet eine weiße Fläche (`#ffffff`) als Übergang vom fotografischen Hero zum vorhandenen Schulungsbereich. Inhaltsbreite, Schriftfamilie, Abstände, Rundungen und die Farben `#21516a` für WEG-Verwaltung und `#a94700` für Mietverwaltung orientieren sich am Hero. Sie erhält kein zusätzliches Hintergrundbild.

Auf Desktop werden drei Schritte nebeneinander dargestellt; auf kleinen Bildschirmen stehen sie untereinander. Interaktive Elemente besitzen mindestens 44 Pixel Bedienhöhe und einen deutlich sichtbaren Tastaturfokus. Die Darstellung erfüllt mindestens WCAG-AA-Kontrast für normalen Text.

### Standardinhalt

**Überschrift:** So finden Sie die passende Hausverwaltung

**Einleitung:** Sie suchen eine neue Verwaltung für Ihre WEG oder Ihre vermietete Immobilie? Über hausverw.de stellen Sie Ihre Anfrage kostenlos und unverbindlich. Wir prüfen, welche Lösung aus unserem deutschlandweiten Netzwerk zu Ihrem Objekt passt, und melden uns persönlich bei Ihnen.

**Schritt 1 – Anfrage beschreiben:** Beantworten Sie einige kurze Fragen zu Ihrer Immobilie und Ihrem Anliegen.

**Schritt 2 – Passende Lösung prüfen:** Wir gleichen Ihre Angaben mit unserem Netzwerk und den verfügbaren Möglichkeiten ab.

**Schritt 3 – Rückmeldung erhalten:** Wir melden uns persönlich und besprechen mit Ihnen die möglichen nächsten Schritte.

**Vorteile:** WEG- und Mietverwaltung; deutschlandweites Verwalternetzwerk; persönliche Rückmeldung und digitale Unterstützung.

**Aktionen:** WEG-Verwaltung anfragen; Mietverwaltung anfragen. Beide Schaltflächen öffnen direkt das bereits vorhandene passende Mehrschrittformular.

Alle Texte und Beschriftungen werden als Felder des Content-Chunks im Winter-Backend bearbeitbar. Der Block wird im vorhandenen `chunks`-Repeater gespeichert und kann dort verschoben oder vollständig entfernt werden. Die Formularlogik verbleibt im Plugin; der Theme-Chunk enthält nur Darstellung und Auslöser.

## Technische SEO

Die gemeinsame Head-Ausgabe wird ohne sichtbare Layoutänderung überarbeitet:

- Dokumentensprache `de` statt `en`.
- Seitenspezifischer `<title>` aus `meta_title`, mit dem normalen Seitentitel als Rückfallwert.
- Eindeutige Meta-Beschreibung.
- Selbstreferenzierende Canonical-URL ohne Trackingparameter; Ursprung kommt aus der jeweiligen Umgebung, auf Produktion also `https://www.hausverw.de`.
- Open-Graph-Titel, Beschreibung, URL, Typ und Vorschaubild.
- Twitter-Card-Metadaten mit denselben Seitendaten.
- Entfernung leerer beziehungsweise wirkungsloser Meta-Felder wie `keywords`.
- Genau eine inhaltliche Hauptüberschrift (`h1`) auf der Startseite. Die Fortbildungsüberschrift wird semantisch zu `h2`, ohne ihre sichtbare Gestaltung zu verändern.
- Bestehende Favicons bleiben erhalten.

Für die Startseite werden zunächst folgende Werte verwendet:

- **Meta-Titel:** Hausverwaltung finden & Fortbildung für Verwalter | hausverw.de
- **Meta-Beschreibung:** Hausverwaltung für WEG oder Mietobjekt unverbindlich anfragen. Dazu Online-Fortbildungen für Wohnimmobilienverwalter nach § 34c GewO und MaBV.
- **Social-Vorschaubild:** das aktuelle Hero-Bild der Startseite; falls es nicht verfügbar ist, das Hausverw-Logo.

### JSON-LD

Die Startseite erhält ein valides `@graph` mit:

- `WebSite` für `hausverw.de`, inklusive stabiler `@id`, URL, Name und Alternativname.
- `Organization` für die camindu GmbH, inklusive stabiler `@id`, Firmenname, URL, Logo, Anschrift, Telefonnummer und E-Mail-Adresse.
- `WebPage` für die aktuelle Startseite mit Verknüpfungen zu `WebSite` und `Organization`.

Es werden nur Angaben ausgegeben, die auch auf der Website sichtbar beziehungsweise im Impressum nachprüfbar sind. Es werden keine Bewertungen, Preise, Standorte oder Partner als strukturierte Daten erfunden. Das Markup wird syntaktisch mit einem JSON-Parser und fachlich mit Schema Markup Validator beziehungsweise Google Rich Results Test geprüft.

### Sitemap und Crawling

RainLab Sitemap liefert bereits `/sitemap.xml`. Die bestehende Sitemap wird auf korrekte Produktions-URLs und die relevanten veröffentlichten Seiten geprüft. Zusätzlich wird `/robots.txt` mit einem Verweis auf `https://www.hausverw.de/sitemap.xml` bereitgestellt. Backend-, Anmelde- und interne Suchseiten werden nicht über die Sitemap beworben; weitergehende `noindex`-Entscheidungen bleiben ein späterer eigener Audit, sofern sie nicht bereits eindeutig technisch notwendig sind.

## Dateien und Verantwortlichkeiten

- `partials/chunks/management-lead-explainer.htm`: semantisches Markup und gekapselte Darstellung der neuen Sektion.
- `meta/chunks.yaml`: editierbare Felder und Registrierung des neuen Content-Chunks.
- `content/static-pages/index.htm`: Standardinhalt und Position direkt nach dem Hero.
- `partials/site/head_default.htm`: gemeinsame technische SEO-Ausgabe und JSON-LD.
- `partials/chunks/banner-header.htm` und die zugehörige Definition in `meta/chunks.yaml`: neues optionales Überschriftenlevel mit `h1` als rückwärtskompatiblem Standardwert; nur die Startseiteninstanz wird auf `h2` gesetzt.
- `pages/robots.htm`: versionskontrollierte Textausgabe für `/robots.txt`.
- `plugins/camindu/managementleads/tests/ThemeIntegrationTest.php`: Verträge für Chunk, Metadaten und JSON-LD.

## Tests und Abnahme

- PHP-7.4-kompatibler Syntaxcheck aller geänderten PHP-/Twig-nahen Dateien.
- Bestehende Plugin-PHPUnit-Suite und JavaScript-Regressionstests.
- Neue Tests für Chunk-Registrierung, zwei Formularauslöser, editierbare Felder, genau eine Hauptüberschrift, Canonical, Open Graph, Dokumentensprache und JSON-LD-Grundstruktur.
- Lokale Prüfung von `/`, `/robots.txt` und `/sitemap.xml` über HTTP.
- Browserprüfung bei Desktop- und Mobilbreite; Vergleich mit dem vor der Änderung gesicherten visuellen Referenzstand.
- Formular-Smoke-Test für beide Wege ohne Verlust der eingegebenen Daten.
- Nach Veröffentlichung erneute Prüfung der Live-Ausgabe, der Formularspeicherung, der E-Mail-Konfiguration, der Sitemap und der strukturierten Daten.

## Versionierung und Deployment

Vor dem ersten Live-Deployment wird der Serverstand von Theme, Plugin, Medienbezügen und Datenbank gesichert und mit dem lokalen Stand verglichen. Abweichungen werden bewusst zusammengeführt; der Server wird nicht pauschal überschrieben.

Der veröffentlichte Stand umfasst:

1. die geprüften Theme-Commits einschließlich der lokal bereits vorbereiteten Startseite,
2. das versionierte Lead-Plugin,
3. erforderliche Plugin-Migrationen,
4. die CMS-Einstellungen für Empfänger und Absender der Lead-E-Mail,
5. Cache-Leerung und Smoke-Tests.

Die neuen Static-Page-Dateien müssen ausdrücklich versioniert werden, obwohl `/content` derzeit ignoriert wird. Das Lead-Plugin erhält vor dem Deployment einen nachvollziehbaren Remote- oder einen dokumentierten, prüfbaren Paketweg. Zugangsdaten werden nicht im Repository gespeichert.

Ein Rückfall erfolgt durch Wiederherstellung des vorab gesicherten Theme-/Plugin-Stands und, falls eine Migration Daten verändert hat, über die dafür vorgesehene Rückmigration beziehungsweise das Datenbank-Backup.

## Abnahmekriterien

- Die lokale Startseite sieht außerhalb der neu freigegebenen Erklärsektion unverändert aus.
- Die Erklärsektion ist im Winter-Backend bearbeitbar, verschiebbar und entfernbar.
- Beide Schaltflächen öffnen das richtige vorhandene Formular.
- Die Startseite besitzt genau ein `h1`, korrekte deutsche Metadaten, Canonical, Social-Metadaten und valides JSON-LD.
- `/robots.txt` und `/sitemap.xml` antworten erfolgreich und verwenden die Produktionsdomain.
- Alle automatisierten Tests und visuellen Prüfungen sind erfolgreich.
- Nach dem Deployment entsprechen die öffentliche Startseite und das Lead-Plugin dem lokal abgenommenen Stand.
- Es wurde keine unbekannte Serveränderung ohne vorherigen Vergleich überschrieben.
