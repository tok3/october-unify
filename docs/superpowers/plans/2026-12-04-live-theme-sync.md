# Live-Theme Git Sync Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Den vollständigen aktuellen Produktions-Theme-Stand in Git sichern und die vorbereitete Tracking-/Datenschutzänderung als getrennten Commit pushen.

**Architecture:** Die geprüfte lokale Serverkopie wird direkt mit der Historie des Server-Commits `4980b5a` verbunden. Commit 1 bildet den unveränderten Produktionsstand ab; Commit 2 enthält ausschließlich die Trackingänderung, ihren Test und diese Dokumentation.

**Tech Stack:** Git, October CMS Theme, PHP 7.4, PHPUnit 9

**Spec:** `docs/superpowers/specs/2026-12-04-live-theme-sync.md`

## Global Constraints

- Kein Upload und keine Änderung auf dem Produktionsserver.
- Keine Arbeit im verschmutzten bestehenden lokalen Theme-Checkout.
- Keine Secrets oder ignorierten Entwicklungsartefakte committen.
- Deployment erst nach ausdrücklicher Freigabe und ausschließlich per Git.

## Review Focus

- Der Basis-Commit muss inhaltlich dem unveränderten Serverarchiv entsprechen.
- Lokale Altänderungen aus anderen Checkouts dürfen nicht einfließen.
- Der Tracking-Commit darf keine fachlich unabhängigen Theme-Dateien ändern.
- Browserseitige Google-/Matomo-Tags und der Newsletter-Local-Storage dürfen nicht verbleiben.
- Der Branch muss auf dem Remote vorhanden sein, ohne `master` zu verändern.

---

### Task 1: Produktionsstand als Git-Basis sichern

**Files:**
- Modify: Git-Metadaten der lokalen Live-Kopie
- Create: alle bislang unversionierten, nicht ignorierten Live-Theme-Dateien

**Interfaces:**
- Consumes: Serverarchiv `hausverw-unify-live-2026-12-03.tar.gz` und Server-Commit `4980b5a`
- Produces: Basis-Commit, dessen versionierter Inhalt dem Serverarchiv entspricht

- [ ] Git initialisieren, Remote abrufen und Branch `codex/live-theme-sync-2026-12-04` auf `4980b5a` aufsetzen, ohne Arbeitsdateien zu überschreiben.
- [ ] Unversionierte Dateien und Änderungen auf Secrets, Cache- und Entwicklungsartefakte prüfen.
- [ ] Den unveränderten Inhalt der drei später angepassten Live-Dateien direkt aus dem Archiv in den Index übernehmen.
- [ ] Den Basis-Commit `chore: capture current live theme` erstellen.
- [ ] Für jede im Basis-Commit versionierte Datei den Inhalt gegen das Originalarchiv prüfen.

### Task 2: Trackingänderung getrennt committen und pushen

**Files:**
- Modify: `partials/site/head_default.htm`
- Modify: `partials/site/scripts-footer.htm`
- Modify: `content/static-pages/datenschutz.htm`
- Create: `assets/php/ServerSideMatomo.php`
- Create: `tests/ServerSideMatomoTest.php`
- Create: `docs/superpowers/specs/2026-12-04-live-theme-sync.md`
- Create: `docs/superpowers/plans/2026-12-04-live-theme-sync.md`

**Interfaces:**
- Consumes: Basis-Commit aus Task 1
- Produces: getesteten, gepushten Git-Branch ohne Deployment

- [ ] PHP-Syntax und PHPUnit-Test mit PHP 7.4 ausführen.
- [ ] Statisch prüfen, dass öffentliche Templates keine Browser-Tracking-Tags oder externen Google Fonts enthalten.
- [ ] Ausschließlich die aufgeführten Dateien als `fix: replace browser analytics with server-side Matomo` committen.
- [ ] Den Branch pushen und Remote-Commit/Dateiliste verifizieren.
