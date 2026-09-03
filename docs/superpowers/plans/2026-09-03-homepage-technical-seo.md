# Homepage Technical SEO and Lead Explainer Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Preserve the approved local homepage, add one movable management-lead explainer chunk, complete its technical SEO output, and prepare a reproducible production deployment.

**Architecture:** The theme continues to own presentation and page metadata, while `Camindu.ManagementLeads` continues to own lead collection. A new RainLab Pages repeater group renders a self-contained explainer partial and opens the existing funnel through its public `data-management-lead-open` hooks. Shared SEO output stays in `head_default.htm`; runtime-derived URLs and JSON-LD are prepared in that partial's PHP section, and RainLab Sitemap remains the sitemap provider.

**Tech Stack:** Winter CMS / Laravel on PHP 7.4, RainLab Pages and Sitemap, Twig, HTML/CSS, PHPUnit 9, the existing vanilla-JavaScript lead funnel, Git.

**Spec:** `docs/superpowers/specs/2026-09-03-homepage-technical-seo-design.md`

## Global Constraints

- The approved visual reference is `http://localhost:8004/` before this change.
- Outside the new explainer section, the homepage must not change visually.
- The existing management hero remains the first chunk and all existing training content remains in its current order after the new explainer.
- The explainer is a normal `chunks` repeater item that can be edited, moved, or removed in Winter CMS.
- The existing `managementLeadFunnel` component and its two form types remain the sole lead-submission implementation.
- PHP code must run on PHP 7.4; do not use PHP 8 syntax.
- JSON-LD contains only visible or legally verifiable facts about hausverw.de and camindu GmbH.
- Do not add `LocalBusiness`, reviews, prices, fabricated partners, or mass location pages.
- Preserve unrelated user changes in the dirty theme checkout. Never reset or overwrite them.
- The homepage file, `meta/chunks.yaml`, and `layouts/Multi.htm` already contain approved local management-lead work; their complete intended local state must be retained when staging.
- Do not send a real lead email or change production until the exact action is ready and the destination/server access is known.

## File Responsibility Map

- `partials/chunks/management-lead-explainer.htm`: all explainer markup and scoped responsive styles; no submission logic.
- `meta/chunks.yaml`: editable explainer fields and the existing banner heading flag.
- `layouts/Multi.htm`: maps the new repeater group to the explainer partial.
- `content/static-pages/index.htm`: stores the explainer defaults directly after the hero and changes the existing training banner's heading flag only.
- `partials/site/head_default.htm`: language, title, description, canonical, social metadata, and homepage JSON-LD.
- `partials/chunks/banner-header.htm`: renders `h1` or `h2` from the existing `heading_style` flag while preserving classes.
- `pages/robots.htm`: plain-text `/robots.txt` endpoint pointing to the production sitemap.
- `plugins/camindu/managementleads/tests/ThemeIntegrationTest.php`: cross-repository contracts for theme integration and technical SEO.
- `docs/management-leads-release-checklist.md`: exact preflight, deployment, smoke-test, and rollback steps.

---

### Task 1: Movable Management-Lead Explainer Chunk

**Files:**
- Create: `partials/chunks/management-lead-explainer.htm`
- Modify: `meta/chunks.yaml`
- Modify: `layouts/Multi.htm`
- Modify: `content/static-pages/index.htm`
- Test: `plugins/camindu/managementleads/tests/ThemeIntegrationTest.php`

**Interfaces:**
- Consumes: existing `data-management-lead-open="weg"` and `data-management-lead-open="rental"` hooks from the funnel controller.
- Produces: repeater group `management-lead-explainer` and partial `chunks/management-lead-explainer`.

- [ ] **Step 1: Write the failing theme contract test**

Add `testExplainerIsAReorderableChunkWithBothFunnelActions()` to `ThemeIntegrationTest.php`. It must assert:

```php
$index = str_replace(["\r\n", "\r"], "\n", file_get_contents($this->themePath('content/static-pages/index.htm')));
$layout = file_get_contents($this->themePath('layouts/Multi.htm'));
$definitions = file_get_contents($this->themePath('meta/chunks.yaml'));
$partial = file_get_contents($this->themePath('partials/chunks/management-lead-explainer.htm'));

$this->assertStringContainsString('chunks[0][_group] = "management-lead-hero"', $index);
$this->assertStringContainsString('chunks[1][_group] = "management-lead-explainer"', $index);
$this->assertStringContainsString('chunks[2][_group] = "cta-2-centered"', $index);
$this->assertStringContainsString('management-lead-explainer:', $definitions);
$this->assertStringContainsString("chunk._group == \"management-lead-explainer\"", $layout);
$this->assertStringContainsString("partial 'chunks/management-lead-explainer'", $layout);
$this->assertSame(1, substr_count($partial, 'data-management-lead-open="weg"'));
$this->assertSame(1, substr_count($partial, 'data-management-lead-open="rental"'));
```

Also update the existing index-order assertions so the old CTA is expected at chunk `2` and the old video block at chunk `3`.

- [ ] **Step 2: Run the focused test and confirm the red state**

Run:

```bash
MANAGEMENT_LEAD_THEME_PATH=/Users/tobias/Sites/hausverw-winter/themes/unify \
vendor/bin/phpunit plugins/camindu/managementleads/tests/ThemeIntegrationTest.php
```

Expected: failure because the explainer group, partial, layout dispatch, and index entry do not exist.

- [ ] **Step 3: Register the editable Winter CMS chunk**

Add `management-lead-explainer` to `meta/chunks.yaml` with these exact editable fields:

```yaml
management-lead-explainer:
    name: Verwaltungsanfrage – Ablauf
    description: Erklärt Ablauf und Vorteile unter dem Anfrage-Hero
    icon: icon-list-ol
    fields:
        headline:
            label: Überschrift
            type: text
        intro:
            label: Einleitung
            type: textarea
            size: small
        step_1_title: { label: Schritt 1 – Titel, type: text }
        step_1_text: { label: Schritt 1 – Text, type: textarea, size: small }
        step_2_title: { label: Schritt 2 – Titel, type: text }
        step_2_text: { label: Schritt 2 – Text, type: textarea, size: small }
        step_3_title: { label: Schritt 3 – Titel, type: text }
        step_3_text: { label: Schritt 3 – Text, type: textarea, size: small }
        benefit_1: { label: Vorteil 1, type: text }
        benefit_2: { label: Vorteil 2, type: text }
        benefit_3: { label: Vorteil 3, type: text }
        weg_cta: { label: CTA WEG-Verwaltung, type: text }
        rental_cta: { label: CTA Mietverwaltung, type: text }
```

- [ ] **Step 4: Render the responsive semantic section**

Create `management-lead-explainer.htm` with this public structure:

```twig
<section class="management-lead-explainer" aria-labelledby="management-lead-explainer-title">
    <div class="management-lead-explainer__inner">
        <h2 id="management-lead-explainer-title">{{ chunk.headline|e }}</h2>
        <p class="management-lead-explainer__intro">{{ chunk.intro|e }}</p>
        <ol class="management-lead-explainer__steps">
            <li><strong>{{ chunk.step_1_title|e }}</strong><span>{{ chunk.step_1_text|e }}</span></li>
            <li><strong>{{ chunk.step_2_title|e }}</strong><span>{{ chunk.step_2_text|e }}</span></li>
            <li><strong>{{ chunk.step_3_title|e }}</strong><span>{{ chunk.step_3_text|e }}</span></li>
        </ol>
        <ul class="management-lead-explainer__benefits" aria-label="Vorteile">
            <li>{{ chunk.benefit_1|e }}</li>
            <li>{{ chunk.benefit_2|e }}</li>
            <li>{{ chunk.benefit_3|e }}</li>
        </ul>
        <div class="management-lead-explainer__actions">
            <button type="button" data-management-lead-open="weg">{{ chunk.weg_cta|e }}</button>
            <button type="button" data-management-lead-open="rental">{{ chunk.rental_cta|e }}</button>
        </div>
    </div>
</section>
```

Scope all CSS below `.management-lead-explainer`. Use `max-width: 1180px`, white background, `#21516a`, `#a94700`, 12–14px radii, a three-column grid above 768px, one column below 768px, and 48px minimum button height. Reuse the hero's focus-ring treatment.

- [ ] **Step 5: Insert it after the hero without losing local content**

Shift every existing `chunks[N]` key with `N >= 1` up by one, insert the approved explainer defaults as `chunks[1]`, and leave all prior chunks byte-for-byte identical apart from their index numbers. Add the new group dispatch immediately after the hero dispatch in `layouts/Multi.htm`.

- [ ] **Step 6: Run focused and full tests**

Run the focused command from Step 2, then:

```bash
MANAGEMENT_LEAD_THEME_PATH=/Users/tobias/Sites/hausverw-winter/themes/unify \
vendor/bin/phpunit plugins/camindu/managementleads/tests
node plugins/camindu/managementleads/tests/js/funnel.test.js
```

Expected: all tests pass and both CTA hooks remain supported by the existing JavaScript test.

- [ ] **Step 7: Commit the self-contained chunk work**

Commit only the theme files listed in this task in the theme repository, and the test file in the plugin repository:

```bash
git -C themes/unify add meta/chunks.yaml layouts/Multi.htm content/static-pages/index.htm partials/chunks/management-lead-explainer.htm
git -C themes/unify commit -m "feat: add movable management lead explainer"
git -C plugins/camindu/managementleads add tests/ThemeIntegrationTest.php
git -C plugins/camindu/managementleads commit -m "test: cover management explainer integration"
```

---

### Task 2: Shared Technical SEO and Homepage JSON-LD

**Files:**
- Modify: `partials/site/head_default.htm`
- Modify: `content/static-pages/index.htm`
- Test: `plugins/camindu/managementleads/tests/ThemeIntegrationTest.php`

**Interfaces:**
- Consumes: RainLab Pages `meta_title`, `meta_description`, normal page title, current request URL, and the current homepage hero image.
- Produces: `seoCanonical`, `seoStructuredData`, canonical/social tags, and valid homepage `@graph` JSON-LD.

- [ ] **Step 1: Write failing SEO contract tests**

Add `testSharedHeadProvidesGermanCanonicalSocialAndStructuredData()` and `testHomepageHasDualPurposeMetadata()` with assertions for:

```php
$head = file_get_contents($this->themePath('partials/site/head_default.htm'));
$index = file_get_contents($this->themePath('content/static-pages/index.htm'));

$this->assertStringContainsString('<html lang="de">', $head);
$this->assertStringContainsString('this.page.meta_title', $head);
$this->assertStringContainsString('rel="canonical"', $head);
$this->assertStringContainsString('property="og:title"', $head);
$this->assertStringContainsString('property="og:description"', $head);
$this->assertStringContainsString('property="og:url"', $head);
$this->assertStringContainsString('name="twitter:card"', $head);
$this->assertStringContainsString('application/ld+json', $head);
$this->assertStringContainsString('seoStructuredData|raw', $head);
$this->assertStringNotContainsString('name="keywords"', $head);
$this->assertStringContainsString('meta_title = "Hausverwaltung finden & Fortbildung für Verwalter | hausverw.de"', $index);
$this->assertStringContainsString('meta_description = "Hausverwaltung für WEG oder Mietobjekt unverbindlich anfragen.', $index);
```

- [ ] **Step 2: Run the focused test and confirm the red state**

Run the Task 1 focused PHPUnit command. Expected: failure on the old `lang="en"` head and absent canonical, social, and JSON-LD output.

- [ ] **Step 3: Prepare runtime-safe SEO values in the head partial**

Extend the existing PHP section of `head_default.htm` without removing `bhash`. Use PHP 7.4-compatible arrays and `json_encode`:

```php
function onStart()
{
    $this['bhash'] = time();
    $canonical = Request::url();
    $home = trim(Request::path(), '/') === '';
    $origin = rtrim(URL::to('/'), '/');

    $this['seoCanonical'] = $canonical;
    $this['seoStructuredData'] = $home ? json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => $origin . '/#organization',
                'name' => 'camindu GmbH',
                'url' => $origin . '/',
                'logo' => $origin . '/themes/unify/assets/img/favicons/android-chrome-192x192.png?v=vMMxr5QWlk',
                'email' => 'info@hausverw.de',
                'telephone' => '+49 6021 1307122',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Behringstr. 13',
                    'postalCode' => '63814',
                    'addressLocality' => 'Mainaschaff',
                    'addressCountry' => 'DE',
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $origin . '/#website',
                'url' => $origin . '/',
                'name' => 'hausverw.de',
                'alternateName' => 'HAUSVERW.DE',
                'publisher' => ['@id' => $origin . '/#organization'],
            ],
            [
                '@type' => 'WebPage',
                '@id' => $canonical . '#webpage',
                'url' => $canonical,
                'name' => 'Hausverwaltung finden & Fortbildung für Verwalter | hausverw.de',
                'isPartOf' => ['@id' => $origin . '/#website'],
                'about' => ['@id' => $origin . '/#organization'],
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : null;
}
```

Verify the root-path condition against the running Winter version; if `Request::path()` returns an empty string for `/`, accept both `''` and `'/'` explicitly.

- [ ] **Step 4: Render page metadata with safe fallbacks**

At the top of the Twig portion define:

```twig
{% set seoTitle = this.page.meta_title ?: this.page.title %}
{% set seoDescription = this.page.meta_description ?: '' %}
{% set seoImage = this.page.og_image ? (this.page.og_image|media) : ('assets/img/favicons/android-chrome-192x192.png?v=vMMxr5QWlk'|theme) %}
```

Use these values in `<title>`, description, canonical, Open Graph, and Twitter tags with HTML-attribute escaping. Render `<script type="application/ld+json">{{ seoStructuredData|raw }}</script>` only when `seoStructuredData` is not empty. Remove the empty keywords and author tags. Change only `lang="en"` to `lang="de"`; do not reorder CSS or scripts.

- [ ] **Step 5: Set the approved homepage metadata**

Change only the two front-matter values in `index.htm`:

```ini
meta_title = "Hausverwaltung finden & Fortbildung für Verwalter | hausverw.de"
meta_description = "Hausverwaltung für WEG oder Mietobjekt unverbindlich anfragen. Dazu Online-Fortbildungen für Wohnimmobilienverwalter nach § 34c GewO und MaBV."
og_image = "/pexels-oesch-jonathan-145487298-10420335.jpg"
```

- [ ] **Step 6: Verify rendered metadata and JSON**

Run PHPUnit, then fetch the local page and parse every JSON-LD script:

```bash
curl -sS http://localhost:8004/ -o /tmp/hausverw-home.html
php -r '$h=file_get_contents("/tmp/hausverw-home.html"); preg_match_all("~<script type=\"application/ld\\+json\">(.*?)</script>~s", $h, $m); if (!$m[1]) exit(1); foreach ($m[1] as $json) { json_decode($json, true, 512, JSON_THROW_ON_ERROR); } echo "JSON-LD valid\n";'
```

Also assert via `rg` that the rendered page has `lang="de"`, one canonical, the approved title, Open Graph tags, and no empty keywords tag.

- [ ] **Step 7: Commit SEO implementation and contracts**

```bash
git -C themes/unify add partials/site/head_default.htm content/static-pages/index.htm
git -C themes/unify commit -m "feat: add technical homepage SEO"
git -C plugins/camindu/managementleads add tests/ThemeIntegrationTest.php
git -C plugins/camindu/managementleads commit -m "test: cover homepage SEO contracts"
```

---

### Task 3: Heading Semantics, Robots, and Sitemap Verification

**Files:**
- Modify: `partials/chunks/banner-header.htm`
- Modify: `content/static-pages/index.htm`
- Create: `pages/robots.htm`
- Test: `plugins/camindu/managementleads/tests/ThemeIntegrationTest.php`

**Interfaces:**
- Consumes: existing `chunk.heading_style` boolean and RainLab Sitemap `/sitemap.xml` route.
- Produces: one homepage `h1`, a 200 text/plain `/robots.txt`, and a sitemap declaration.

- [ ] **Step 1: Write failing semantics and crawling tests**

Add a test that asserts the banner partial contains both `<h1` and `<h2`, the start-page banner has `chunks[5][heading_style] = 0` after the new chunk insertion, and `pages/robots.htm` contains:

```text
User-agent: *
Allow: /
Sitemap: https://www.hausverw.de/sitemap.xml
```

The test must also assert `url = "/robots.txt"`, `is_hidden = 0`, and an explicit `Response::make()` with the `text/plain; charset=UTF-8` header. In this Winter CMS version, `is_hidden = 1` blocks anonymous frontend access, while an unrecognized `contentType` front-matter key is ignored and leaves the response as `text/html`.

- [ ] **Step 2: Run focused PHPUnit and confirm failure**

Expected: the old false branch renders a `<div><span>` instead of an `h2`, and the robots page does not exist.

- [ ] **Step 3: Make the banner heading semantic without a visual change**

Keep the existing classes and render:

```twig
{% if chunk.heading_style == 1 %}
    <h1 class="d-inline-block g-color-primary {{ chunk.heading_size }} g-line-height-1 mb-3">{{ chunk.title|nl2br }}</h1>
{% else %}
    <h2 class="d-inline-block g-color-primary {{ chunk.heading_size }} g-line-height-1 mb-3">{{ chunk.title|nl2br }}</h2>
{% endif %}
```

Set the shifted homepage `banner-header` chunk's `heading_style` to `0`. Other pages retain their stored setting.

- [ ] **Step 4: Add the plain-text robots endpoint**

Create `pages/robots.htm`:

```ini
title = "Robots"
url = "/robots.txt"
layout = ""
is_hidden = 0
==
function onStart()
{
    return Response::make(
        "User-agent: *\nAllow: /\nSitemap: https://www.hausverw.de/sitemap.xml\n",
        200,
        ['Content-Type' => 'text/plain; charset=UTF-8']
    );
}
==
User-agent: *
Allow: /
Sitemap: https://www.hausverw.de/sitemap.xml
```

- [ ] **Step 5: Verify runtime endpoints**

Run:

```bash
curl -sS -D /tmp/robots-headers http://localhost:8004/robots.txt -o /tmp/robots-body
curl -sS -D /tmp/sitemap-headers http://localhost:8004/sitemap.xml -o /tmp/sitemap-body
rg -n "200 OK|text/plain" /tmp/robots-headers
rg -n "User-agent: \*|Sitemap: https://www.hausverw.de/sitemap.xml" /tmp/robots-body
rg -n "200 OK|application/xml" /tmp/sitemap-headers
php -r '$xml=simplexml_load_file("/tmp/sitemap-body"); if ($xml === false || count($xml->url) < 1) exit(1); echo "Sitemap valid\n";'
```

Expected: both endpoints return 200 and parse successfully. The local sitemap may use the local origin; production verification in Task 5 must use `https://www.hausverw.de`.

- [ ] **Step 6: Commit semantics and crawling support**

```bash
git -C themes/unify add partials/chunks/banner-header.htm content/static-pages/index.htm pages/robots.htm
git -C themes/unify commit -m "fix: complete homepage crawl signals"
git -C plugins/camindu/managementleads add tests/ThemeIntegrationTest.php
git -C plugins/camindu/managementleads commit -m "test: cover heading and crawl contracts"
```

---

### Task 4: Full Local Visual and Functional Acceptance

**Files:**
- Modify only if a verified defect is found: files from Tasks 1–3
- Test: `plugins/camindu/managementleads/tests/ThemeIntegrationTest.php`

**Interfaces:**
- Consumes: complete local homepage and lead plugin.
- Produces: verified release candidate with no unintended visual regression.

- [ ] **Step 1: Run the complete automated verification**

```bash
MANAGEMENT_LEAD_THEME_PATH=/Users/tobias/Sites/hausverw-winter/themes/unify \
vendor/bin/phpunit plugins/camindu/managementleads/tests
node plugins/camindu/managementleads/tests/js/funnel.test.js
php -l plugins/camindu/managementleads/tests/ThemeIntegrationTest.php
git -C themes/unify diff --check
git -C plugins/camindu/managementleads diff --check
```

- [ ] **Step 2: Reload and inspect the homepage at desktop width**

Reload `http://localhost:8004/` after code changes. Confirm visually that the header, hero, cards, new white explainer, training transition, and all existing training sections render without overlap or style leakage. Confirm exactly one `h1` in the DOM.

- [ ] **Step 3: Inspect at mobile width**

Set a temporary 390×844 viewport, reload, and confirm the explainer step cards stack, both CTAs fit without horizontal scrolling, the hero remains unchanged, and touch targets remain at least 44px. Reset the viewport afterward.

- [ ] **Step 4: Smoke-test both funnels without transmitting a real lead**

Open each explainer CTA, navigate forward and backward through representative steps, choose and clear an “Andere” option, close and reopen the dialog, and verify no stale timer advances the other funnel. Stop before submitting contact data.

- [ ] **Step 5: Record final evidence**

Update `docs/management-leads-release-checklist.md` with the exact commands, observed test counts, local endpoint checks, screenshots inspected, and remaining production-only steps. Commit only this documentation change:

```bash
git -C themes/unify add docs/management-leads-release-checklist.md
git -C themes/unify commit -m "docs: record homepage SEO release evidence"
```

---

### Task 5: Controlled Production Synchronization and Deployment

**Files:**
- No source changes expected; production configuration and deployment only.

**Interfaces:**
- Consumes: approved theme and plugin commits, server access, production database, and live mail settings.
- Produces: live homepage identical to the approved local release candidate, functioning lead persistence and notifications, and a verified rollback point.

- [ ] **Step 1: Identify the production checkout without modifying it**

Use SSH to record the absolute application path, active theme, PHP version, Git repositories/remotes/branches, and `git status --short` for the application, `themes/unify`, and `plugins/camindu/managementleads`. Do not pull or overwrite files in this step.

- [ ] **Step 2: Create recovery points**

Create a timestamped server-side archive of the current theme and lead-plugin directories and a database backup using the server's configured database credentials without printing secrets. Record the current commit hashes.

- [ ] **Step 3: Compare server and local state**

Generate scoped diffs for every file in Tasks 1–4 and for existing Static Pages. Merge any production-only CMS edits deliberately. Abort the deployment if an unexplained conflicting server change remains.

- [ ] **Step 4: Make the plugin deployable**

Either add an approved private Git remote for `plugins/camindu/managementleads` and push its reviewed commits, or build a checksum-listed archive from its clean commit. Do not use an untracked working-directory copy as the release artifact.

- [ ] **Step 5: Deploy the exact reviewed commits**

Update the theme and plugin to their recorded release commits, then run the production's supported Winter update command:

```bash
php artisan winter:up
php artisan cache:clear
```

If the production installation uses a different documented command, record and use that command instead. Do not run Composer updates or framework upgrades.

- [ ] **Step 6: Configure production lead mail settings**

Verify the recipient, sender address, and sender name under **Einstellungen → Verwaltung → Verwaltungsanfragen**. Do not replace existing production values unless the user approves the exact new destination.

- [ ] **Step 7: Run live smoke checks**

Verify HTTPS redirects to `https://www.hausverw.de/`; homepage title, description, canonical, Open Graph, one `h1`, JSON-LD, `/robots.txt`, and `/sitemap.xml`; both form dialogs; backend lead list; and database migrations. Ask for action-time approval immediately before submitting a test lead because this sends contact data and an email.

- [ ] **Step 8: Verify structured data externally**

Run the live homepage through Schema Markup Validator and Google Rich Results Test. Save the result URLs or screenshots in the release evidence. Request recrawling only after the user confirms the Google Search Console action.

- [ ] **Step 9: Roll back on any release-blocking failure**

Restore the recorded theme/plugin commits and clear caches. Restore the database backup only if a failed migration changed data and its documented down migration cannot safely reverse it. Re-run the public homepage and lead-list smoke checks after rollback.
