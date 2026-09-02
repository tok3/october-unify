# Verwaltungsanfragen-Funnel Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Einen neuen Hero oberhalb des bestehenden Seminar-Heros mit barrierearmen WEG- und Mietverwaltungs-Wizards bauen, Leads zuverlässig in Winter CMS speichern, per E-Mail melden und im geschützten Backend verwalten.

**Architecture:** Das neue Winter-Plugin `Camindu.ManagementLeads` besitzt Datenmodell, Validierung, Spam-Schutz, Benachrichtigung, Backend und Aufbewahrungslogik. Das vorhandene Unify-Theme erhält nur den CMS-Inhaltsbaustein, die Startseitenplatzierung und das Hero-Markup; Wizard-Markup, namespacete Assets und AJAX-Handler bleiben im Plugin. Speicherung ist die fachliche Transaktionsgrenze: Ein erfolgreicher Datenbankeintrag führt auch bei Mailfehler zur Erfolgsansicht, während die eindeutige Übermittlungs-ID Wiederholungen idempotent macht.

**Tech Stack:** PHP 7.4, Winter CMS 1.1.2, Laravel 6, Winter AJAX Framework, Twig, Bootstrap 4, Vanilla JavaScript, CSS, PHPUnit 9.5, SQLite-In-Memory-Tests.

**Spec:** `docs/superpowers/specs/2026-09-02-management-lead-funnel-design.md`

## Global Constraints

- PHP `7.4.33` ist die Produktions- und Testuntergrenze; keine PHP-8-Syntax verwenden.
- Winter CMS `~1.1.2` und Laravel `~6.0` bleiben unverändert; keine neuen Composer- oder npm-Abhängigkeiten einführen.
- Winter-Core, Laravel-Core, das Seminarangebot und `JanVince.SmallContactForm` nicht verändern.
- Alle fachlich gültigen Interessenten dürfen absenden; Antworten, PLZ und Einheitenzahl lösen keine Ablehnung aus.
- E-Mail ist Pflicht, Telefon freiwillig; Partnerweitergabe-Zustimmung ist Pflicht und wird mit Zeitpunkt sowie Textversion gespeichert.
- Roh-IP-Adressen werden weder in Leads noch Logs gespeichert; für Rate-Limiting wird nur ein kurzlebiger HMAC-Hash gecacht.
- Personenbezogene Leads werden zwölf Monate nach `last_handled_at` aggregiert und anschließend hart gelöscht.
- Analytics enthält ausschließlich Ereignisname, Verwaltungsart, Schrittnummer oder Feldkategorie; keine Formulardaten und keine IDs.
- Der bestehende Seminar-Hero bleibt als bisheriger erster Seminarbaustein unverändert direkt unter dem neuen Verwaltungs-Hero erhalten.
- Alle neuen CSS-Klassen beginnen mit `management-lead-`; JavaScript hängt nur unter `window.ManagementLeadFunnel` und verändert keine globalen Theme-Komponenten.

## Repository- und Dateistruktur

Der Winter-Root `/Users/tobias/Sites/hausverw-winter` ist derzeit kein Git-Repository. Das Theme unter `themes/unify` ist ein eigenes Repository; der neue Plugin-Pfad liegt außerhalb davon. Beim Ausführen wird deshalb `plugins/camindu/managementleads` als eigenes Plugin-Repository initialisiert. Für das Theme ist vor Task 10 über `superpowers:using-git-worktrees` ein isolierter Worktree vom freigegebenen Plan-Commit anzulegen, weil im aktuellen Theme-Arbeitsverzeichnis bereits Nutzeränderungen in `Multi.htm` und `chunks.yaml` liegen. Theme- und Plugin-Änderungen werden niemals in denselben Commit gemischt; die vorhandenen Nutzeränderungen werden weder gestaged noch verändert.

### Plugin: `plugins/camindu/managementleads`

- `Plugin.php` — registriert Komponente, Backend-Menü, Berechtigung, Einstellungen, Mailtemplate, Console Command und Scheduler.
- `updates/create_leads_table.php` — erzeugt die personenbezogene Lead-Tabelle.
- `updates/create_monthly_statistics_table.php` — erzeugt die ausschließlich aggregierte Statistiktabelle.
- `updates/version.yaml` — führt beide Migrationen als Plugin-Version `1.0.0` aus.
- `models/Lead.php` — Konstanten, Casts, Such-/Filterhilfen und Pflege von `last_handled_at`.
- `models/MonthlyStatistic.php` — aggregierte Monatszähler ohne Personenbezug.
- `models/Settings.php` und `models/settings/fields.yaml` — Empfänger, Absendername und Absenderadresse.
- `classes/LeadPayloadValidator.php` — Allowlist, bedingte Regeln, Normalisierung und HTML-Bereinigung.
- `classes/SpamGuard.php` — signiertes Zeit-Token, Honeypot und Rate-Limit per HMAC-Cache-Key.
- `contracts/LeadNotifier.php` — testbare Benachrichtigungsschnittstelle.
- `services/MailLeadNotifier.php` — sendet und markiert die interne Lead-Mail.
- `services/LeadSubmissionService.php` — idempotentes Speichern vor dem Mailversand.
- `services/LeadAnonymizer.php` — aggregiert abgelaufene Leads und löscht die Quelldatensätze.
- `console/AnonymizeLeads.php` — täglich planbarer Artisan-Einstiegspunkt.
- `components/ManagementLeadFunnel.php` — Asset-Einbindung, Form-Token und AJAX-Handler.
- `components/managementleadfunnel/default.htm` — beide Wizards in einem Dialog mit genau einer sichtbaren Frage.
- `components/managementleadfunnel/success.htm` — bestätigte Erfolgsansicht.
- `assets/js/management-lead-funnel.js` — Zustandsmaschine, Dialog/Fokus, Winter-AJAX und anonymes Tracking.
- `assets/css/management-lead-funnel.css` — vollständig namespacete Hero-/Dialogdarstellung.
- `controllers/Leads.php` plus `controllers/leads/*` — Liste, Filter, Detail, Status/Notiz, Retry, Export und Löschen.
- `models/lead/columns.yaml` und `models/lead/fields.yaml` — Backend-Darstellung, editierbare Felder und CSV-Spalten.
- `mail/lead_notification.htm` — escaped interne Benachrichtigung.
- `lang/de/lang.php` — deutsche Plugin-, Backend- und Fehlermeldungen.
- `tests/*` und `tests/js/funnel.test.js` — PHP- und JavaScript-Vertragstests.

### Theme: `themes/unify`

- `meta/chunks.yaml` — CMS-Felder und Texte des neuen Bausteins.
- `partials/chunks/management-lead-hero.htm` — Hero mit zwei auslösenden Karten.
- `layouts/Multi.htm` — bindet die Plugin-Komponente ein und rendert den neuen Gruppentyp.
- `content/static-pages/index.htm` — setzt den neuen Baustein auf Index `0` und verschiebt die vorhandenen Indizes, ohne deren Werte zu ändern.
- `content/static-pages/datenschutz.htm` — ergänzt den rechtlich zu prüfenden Abschnitt zu Verwaltungsanfragen.

---

### Task 1: Plugin-Shell und Winter-Registrierung

**Files:**
- Create: `plugins/camindu/managementleads/.gitignore`
- Create: `plugins/camindu/managementleads/Plugin.php`
- Create: `plugins/camindu/managementleads/models/Settings.php`
- Create: `plugins/camindu/managementleads/models/settings/fields.yaml`
- Create: `plugins/camindu/managementleads/lang/de/lang.php`
- Create: `plugins/camindu/managementleads/tests/PluginRegistrationTest.php`

**Interfaces:**
- Consumes: Winter `System\Classes\PluginBase`, `Backend::url()`, `System.Behaviors.SettingsModel`.
- Produces: Plugin-Code `Camindu.ManagementLeads`, Component-Alias `managementLeadFunnel`, Berechtigung `camindu.managementleads.manage_leads`, Settings-Code `camindu_managementleads_settings`.

- [ ] **Step 1: Eigenes Plugin-Repository initialisieren**

Run from `/Users/tobias/Sites/hausverw-winter`:

```bash
mkdir -p plugins/camindu/managementleads
git -C plugins/camindu/managementleads init
git -C plugins/camindu/managementleads branch -M main
```

Expected: `git -C plugins/camindu/managementleads status --short` läuft ohne Fehler und zeigt ein leeres Repository.

- [ ] **Step 2: Fehlenden Registrierungsvertrag als Test schreiben**

```php
<?php namespace Camindu\ManagementLeads\Tests;

use PluginTestCase;

class PluginRegistrationTest extends PluginTestCase
{
    public function testPluginRegistersPublicSurface(): void
    {
        $plugin = $this->getPluginObject('Camindu.ManagementLeads');

        $this->assertNotNull($plugin);
        $this->assertSame(
            'managementLeadFunnel',
            $plugin->registerComponents()['Camindu\\ManagementLeads\\Components\\ManagementLeadFunnel']
        );
        $this->assertArrayHasKey(
            'camindu.managementleads.manage_leads',
            $plugin->registerPermissions()
        );
        $this->assertSame(
            ['camindu.managementleads.manage_leads'],
            $plugin->registerNavigation()['managementleads']['permissions']
        );
        $this->assertSame(
            'Camindu\\ManagementLeads\\Models\\Settings',
            $plugin->registerSettings()['settings']['class']
        );
    }
}
```

- [ ] **Step 3: Test ausführen und den erwarteten Fehler bestätigen**

Run:

```bash
./vendor/bin/phpunit plugins/camindu/managementleads/tests/PluginRegistrationTest.php
```

Expected: FAIL, weil `Camindu.ManagementLeads` noch nicht geladen werden kann.

- [ ] **Step 4: Minimale Plugin-Registrierung und Settings implementieren**

`Plugin.php` registriert die folgende öffentliche Oberfläche; Console Command und Scheduler werden erst mit Task 8 ergänzt:

```php
<?php namespace Camindu\ManagementLeads;

use Backend;
use System\Classes\PluginBase;

class Plugin extends PluginBase
{
    public function pluginDetails(): array
    {
        return [
            'name' => 'Verwaltungsanfragen',
            'description' => 'Erfasst und verwaltet Anfragen zur WEG- und Mietverwaltung.',
            'author' => 'Camindu',
            'icon' => 'icon-building',
        ];
    }

    public function registerComponents(): array
    {
        return [
            'Camindu\\ManagementLeads\\Components\\ManagementLeadFunnel' => 'managementLeadFunnel',
        ];
    }

    public function registerPermissions(): array
    {
        return [
            'camindu.managementleads.manage_leads' => [
                'tab' => 'Verwaltungsanfragen',
                'label' => 'Verwaltungsanfragen verwalten',
            ],
        ];
    }

    public function registerNavigation(): array
    {
        return [
            'managementleads' => [
                'label' => 'Verwaltungsanfragen',
                'url' => Backend::url('camindu/managementleads/leads'),
                'icon' => 'icon-building',
                'permissions' => ['camindu.managementleads.manage_leads'],
                'order' => 520,
            ],
        ];
    }

    public function registerSettings(): array
    {
        return [
            'settings' => [
                'label' => 'Verwaltungsanfragen',
                'description' => 'Empfänger und Absender der Lead-Benachrichtigung.',
                'category' => 'Verwaltung',
                'icon' => 'icon-envelope',
                'class' => 'Camindu\\ManagementLeads\\Models\\Settings',
                'permissions' => ['camindu.managementleads.manage_leads'],
                'order' => 520,
            ],
        ];
    }

    public function registerMailTemplates(): array
    {
        return ['camindu.managementleads::mail.lead_notification'];
    }
}
```

`Settings.php` verwendet `System.Behaviors.SettingsModel` und `Winter\Storm\Database\Traits\Validation`, setzt `settingsCode = camindu_managementleads_settings`, `settingsFields = fields.yaml` sowie Regeln `recipient_email => required|email|max:254`, `sender_email => required|email|max:254`, `sender_name => required|string|max:100`. `fields.yaml` enthält exakt:

```yaml
fields:
    recipient_email:
        label: Empfängeradresse
        type: text
        required: true
        validation: email
    sender_email:
        label: Absenderadresse
        type: text
        required: true
        validation: email
    sender_name:
        label: Absendername
        type: text
        required: true
        default: hausverw.de
```

`.gitignore` enthält `/.phpunit.result.cache`, `/vendor` und `/composer.lock`.

- [ ] **Step 5: Registrierungstest erneut ausführen**

Run:

```bash
./vendor/bin/phpunit plugins/camindu/managementleads/tests/PluginRegistrationTest.php
```

Expected: PASS.

- [ ] **Step 6: Plugin-Shell committen**

```bash
git -C plugins/camindu/managementleads add .gitignore Plugin.php models lang tests
git -C plugins/camindu/managementleads commit -m "feat: scaffold management leads plugin"
```

---

### Task 2: Datenbankschema und Lead-Modell

**Files:**
- Create: `plugins/camindu/managementleads/updates/create_leads_table.php`
- Create: `plugins/camindu/managementleads/updates/create_monthly_statistics_table.php`
- Create: `plugins/camindu/managementleads/updates/version.yaml`
- Create: `plugins/camindu/managementleads/models/Lead.php`
- Create: `plugins/camindu/managementleads/models/MonthlyStatistic.php`
- Create: `plugins/camindu/managementleads/tests/LeadModelTest.php`

**Interfaces:**
- Consumes: Plugin-Code aus Task 1.
- Produces: Tabellen `camindu_managementleads_leads`, `camindu_managementleads_monthly_statistics`; `Lead::TYPE_WEG`, `Lead::TYPE_RENTAL`, `Lead::STATUS_*`, `Lead::MAIL_*`; Methode `Lead::markHandledIfNeeded()` über Model-Events.

- [ ] **Step 1: Fehlende Tabellen und Statuspflege testen**

```php
<?php namespace Camindu\ManagementLeads\Tests;

use Carbon\Carbon;
use Camindu\ManagementLeads\Models\Lead;
use PluginTestCase;
use Schema;

class LeadModelTest extends PluginTestCase
{
    public function testMigrationsCreateLeadAndStatisticsTables(): void
    {
        $this->assertTrue(Schema::hasTable('camindu_managementleads_leads'));
        $this->assertTrue(Schema::hasTable('camindu_managementleads_monthly_statistics'));
    }

    public function testStatusOrNoteChangeTouchesLastHandledAt(): void
    {
        Carbon::setTestNow('2026-09-02 10:00:00');
        $lead = Lead::create($this->attributes());
        $this->assertSame('2026-09-02 10:00:00', $lead->last_handled_at->toDateTimeString());

        Carbon::setTestNow('2026-09-03 11:00:00');
        $lead->email = 'neu@example.de';
        $lead->save();
        $this->assertSame('2026-09-02 10:00:00', $lead->fresh()->last_handled_at->toDateTimeString());

        $lead->status = Lead::STATUS_CONTACTED;
        $lead->save();
        $this->assertSame('2026-09-03 11:00:00', $lead->fresh()->last_handled_at->toDateTimeString());
    }

    private function attributes(): array
    {
        return [
            'public_uuid' => 'aaaaaaaa-aaaa-4aaa-8aaa-aaaaaaaaaaaa',
            'submission_id' => 'bbbbbbbb-bbbb-4bbb-8bbb-bbbbbbbbbbbb',
            'management_type' => Lead::TYPE_WEG,
            'status' => Lead::STATUS_NEW,
            'weg_concern' => 'change',
            'role' => 'owner',
            'current_management' => 'company',
            'weg_unit_range' => '10_20',
            'postal_code' => '10115',
            'first_name' => 'Erika',
            'last_name' => 'Musterfrau',
            'email' => 'erika@example.de',
            'partner_consent_at' => Carbon::now(),
            'partner_consent_version' => Lead::CONSENT_VERSION,
            'mail_status' => Lead::MAIL_PENDING,
        ];
    }
}
```

- [ ] **Step 2: Test ausführen und fehlende Migrationen bestätigen**

Run:

```bash
./vendor/bin/phpunit plugins/camindu/managementleads/tests/LeadModelTest.php
```

Expected: FAIL wegen fehlender Tabellen beziehungsweise Klasse `Lead`.

- [ ] **Step 3: Exaktes Lead-Schema implementieren**

Die Lead-Migration legt folgende Spalten und Indizes an:

```php
Schema::create('camindu_managementleads_leads', function ($table) {
    $table->engine = 'InnoDB';
    $table->increments('id');
    $table->char('public_uuid', 36)->unique();
    $table->char('submission_id', 36)->unique();
    $table->string('management_type', 16)->index();
    $table->string('status', 16)->default('new')->index();
    $table->string('weg_concern', 64)->nullable();
    $table->string('weg_concern_other', 500)->nullable();
    $table->string('role', 32)->nullable();
    $table->string('role_other', 255)->nullable();
    $table->string('current_management', 64)->nullable();
    $table->string('current_management_other', 500)->nullable();
    $table->string('weg_unit_range', 16)->nullable()->index();
    $table->unsignedInteger('rental_units')->nullable();
    $table->string('support_type', 64)->nullable();
    $table->string('support_type_other', 500)->nullable();
    $table->char('postal_code', 5)->index();
    $table->string('first_name', 100);
    $table->string('last_name', 100);
    $table->string('email', 254)->index();
    $table->string('phone', 50)->nullable();
    $table->timestamp('partner_consent_at');
    $table->string('partner_consent_version', 32);
    $table->string('source_page', 500)->nullable();
    $table->string('referrer', 500)->nullable();
    $table->string('utm_source', 200)->nullable();
    $table->string('utm_medium', 200)->nullable();
    $table->string('utm_campaign', 200)->nullable();
    $table->string('utm_content', 200)->nullable();
    $table->string('utm_term', 200)->nullable();
    $table->text('metadata')->nullable();
    $table->text('internal_note')->nullable();
    $table->string('mail_status', 32)->default('pending')->index();
    $table->timestamp('mail_sent_at')->nullable();
    $table->string('mail_error', 500)->nullable();
    $table->timestamp('last_handled_at')->index();
    $table->timestamps();
});
```

Die Statistik-Migration nutzt `month` als ersten Kalendertag und einen Unique-Index über `month`, `management_type`, `unit_bucket`, `completion_status`, `postal_prefix`:

```php
Schema::create('camindu_managementleads_monthly_statistics', function ($table) {
    $table->engine = 'InnoDB';
    $table->increments('id');
    $table->date('month');
    $table->string('management_type', 16);
    $table->string('unit_bucket', 16);
    $table->string('completion_status', 16);
    $table->char('postal_prefix', 2);
    $table->unsignedInteger('lead_count')->default(0);
    $table->timestamps();
    $table->unique(
        ['month', 'management_type', 'unit_bucket', 'completion_status', 'postal_prefix'],
        'management_lead_stat_dimension_unique'
    );
});
```

`version.yaml`:

```yaml
1.0.0:
    - 'Initial lead and statistics tables'
    - create_leads_table.php
    - create_monthly_statistics_table.php
```

- [ ] **Step 4: Modelle mit PHP-7.4-kompatiblen Konstanten und Events implementieren**

`Lead.php` setzt `$guarded = []`, `$jsonable = ['metadata']`, `$dates = ['partner_consent_at', 'mail_sent_at', 'last_handled_at']` und diese Konstanten:

```php
public const TYPE_WEG = 'weg';
public const TYPE_RENTAL = 'rental';
public const STATUS_NEW = 'new';
public const STATUS_CONTACTED = 'contacted';
public const STATUS_FORWARDED = 'forwarded';
public const STATUS_DONE = 'done';
public const MAIL_PENDING = 'pending';
public const MAIL_SENT = 'sent';
public const MAIL_FAILED = 'failed';
public const CONSENT_VERSION = '2026-09-02-v1';

public function beforeCreate(): void
{
    $this->last_handled_at = $this->last_handled_at ?: Carbon::now();
}

public function beforeSave(): void
{
    if ($this->exists && ($this->isDirty('status') || $this->isDirty('internal_note'))) {
        $this->last_handled_at = Carbon::now();
    }
}
```

`MonthlyStatistic.php` setzt nur `$table`, `$guarded = []` und `$dates = ['month']`.

- [ ] **Step 5: Modeltests ausführen**

Run:

```bash
./vendor/bin/phpunit plugins/camindu/managementleads/tests/LeadModelTest.php
```

Expected: PASS.

- [ ] **Step 6: Schema und Modelle committen**

```bash
git -C plugins/camindu/managementleads add updates models tests/LeadModelTest.php
git -C plugins/camindu/managementleads commit -m "feat: add management lead data model"
```

---

### Task 3: Serverseitige Payload-Validierung und Spam-Schutz

**Files:**
- Create: `plugins/camindu/managementleads/classes/LeadPayloadValidator.php`
- Create: `plugins/camindu/managementleads/classes/SpamGuard.php`
- Create: `plugins/camindu/managementleads/tests/LeadPayloadValidatorTest.php`
- Create: `plugins/camindu/managementleads/tests/SpamGuardTest.php`

**Interfaces:**
- Consumes: `Lead::TYPE_*`, `Lead::CONSENT_VERSION`.
- Produces: `LeadPayloadValidator::validate(array $input): array`; `SpamGuard::issueToken(): string`; `SpamGuard::assertAllowed(array $input, string $ip): void`.

- [ ] **Step 1: Gültige und ungültige Formularvarianten testen**

Der Dataprovider deckt WEG, Mietverwaltung, optionale Telefonnummer, jede Andere-Option mit leerem und gefülltem Freitext, unbekannte Auswahlwerte, PLZ, E-Mail, Einheitenzahl, Zustimmung, HTML und Maximallängen ab:

```php
public function testValidWegPayloadIsNormalized(): void
{
    $payload = (new LeadPayloadValidator())->validate([
        'submission_id' => 'bbbbbbbb-bbbb-4bbb-8bbb-bbbbbbbbbbbb',
        'management_type' => 'weg',
        'weg_concern' => 'other',
        'weg_concern_other' => '  <b>Gemeinsame</b> Lösung  ',
        'role' => 'other',
        'role_other' => '',
        'current_management' => 'other',
        'current_management_other' => 'Interne Rotation',
        'weg_unit_range' => '10_20',
        'postal_code' => '10115',
        'first_name' => ' Erika ',
        'last_name' => 'Musterfrau',
        'email' => ' ERIKA@EXAMPLE.DE ',
        'phone' => '',
        'partner_consent' => '1',
    ]);

    $this->assertSame('Gemeinsame Lösung', $payload['weg_concern_other']);
    $this->assertNull($payload['role_other']);
    $this->assertSame('erika@example.de', $payload['email']);
    $this->assertNull($payload['phone']);
}

public function testRentalUnitsMustBeIntegerAtLeastOne(): void
{
    $this->expectException(\Winter\Storm\Exception\ValidationException::class);
    (new LeadPayloadValidator())->validate($this->validRental(['rental_units' => 0]));
}

public function testUnknownChoiceIsRejected(): void
{
    $this->expectException(\Winter\Storm\Exception\ValidationException::class);
    (new LeadPayloadValidator())->validate($this->validWeg(['role' => 'not-allowed']));
}

public function testConsentIsRequired(): void
{
    $this->expectException(\Winter\Storm\Exception\ValidationException::class);
    (new LeadPayloadValidator())->validate($this->validWeg(['partner_consent' => '0']));
}

/** @dataProvider otherFieldCases */
public function testEveryOtherFieldMayBeEmptyOrPlainText(
    string $type,
    array $overrides,
    string $field
): void {
    $factory = $type === 'weg' ? 'validWeg' : 'validRental';
    $empty = (new LeadPayloadValidator())->validate($this->{$factory}($overrides + [$field => '']));
    $filled = (new LeadPayloadValidator())->validate($this->{$factory}($overrides + [$field => '<i>Freier Text</i>']));
    $this->assertNull($empty[$field]);
    $this->assertSame('Freier Text', $filled[$field]);
}

public function otherFieldCases(): array
{
    return [
        'WEG-Anliegen' => ['weg', ['weg_concern' => 'other'], 'weg_concern_other'],
        'WEG-Rolle' => ['weg', ['role' => 'other'], 'role_other'],
        'WEG-Verwaltung' => ['weg', ['current_management' => 'other'], 'current_management_other'],
        'Miet-Verwaltung' => ['rental', ['current_management' => 'other'], 'current_management_other'],
        'Miet-Unterstützung' => ['rental', ['support_type' => 'other'], 'support_type_other'],
    ];
}
```

- [ ] **Step 2: Spam-Verträge mit Cache und Testzeit schreiben**

```php
public function testTokenMustBeAtLeastThreeSecondsOld(): void
{
    Carbon::setTestNow('2026-09-02 10:00:00');
    $guard = new SpamGuard();
    $token = $guard->issueToken();

    $this->expectException(\Winter\Storm\Exception\ValidationException::class);
    $guard->assertAllowed(['form_token' => $token, 'website' => ''], '203.0.113.10');
}

public function testHoneypotAndSixthSubmissionAreRejected(): void
{
    Carbon::setTestNow('2026-09-02 10:00:00');
    $guard = new SpamGuard();
    $token = $guard->issueToken();
    Carbon::setTestNow('2026-09-02 10:00:04');

    for ($attempt = 1; $attempt <= 5; $attempt++) {
        $guard->assertAllowed(['form_token' => $token, 'website' => ''], '203.0.113.10');
    }

    $this->expectException(\Winter\Storm\Exception\ValidationException::class);
    $guard->assertAllowed(['form_token' => $token, 'website' => ''], '203.0.113.10');
}
```

- [ ] **Step 3: Tests ausführen und fehlende Klassen bestätigen**

Run:

```bash
./vendor/bin/phpunit plugins/camindu/managementleads/tests/LeadPayloadValidatorTest.php plugins/camindu/managementleads/tests/SpamGuardTest.php
```

Expected: FAIL wegen fehlender Validator- und SpamGuard-Klassen.

- [ ] **Step 4: Allowlist und bedingte Regeln implementieren**

`LeadPayloadValidator` verwendet `Validator::make()` mit `Rule::in()` und genau diesen Werten:

```php
private const WEG_CONCERNS = ['change', 'self_management_support', 'new_weg', 'other'];
private const ROLES = ['advisory_board', 'owner', 'manager', 'tenant', 'other'];
private const WEG_CURRENT = ['company', 'self_managed', 'new_weg', 'none', 'other'];
private const RENTAL_CURRENT = ['self', 'company', 'none', 'other'];
private const WEG_UNIT_RANGES = ['1_3', '4_9', '10_20', '21_50', 'over_50'];
private const SUPPORT_TYPES = ['full_management', 'condominium_management', 'new_letting', 'unsure', 'other'];
```

Gemeinsame Regeln: UUID für `submission_id`, `regex:/^\d{5}$/` für `postal_code`, Name maximal 100, E-Mail maximal 254, Telefon maximal 50, Zustimmung `accepted`. `source_page` und `referrer` sind optionaler Text mit maximal 500 Zeichen; `utm_source`, `utm_medium`, `utm_campaign`, `utm_content` und `utm_term` sind optionaler Text mit maximal 200 Zeichen. WEG verlangt Anliegen, Rolle, bisherige Verwaltung und Einheitenklasse. Mietverwaltung verlangt `integer|min:1`, bisherige Verwaltung und Unterstützungsart. Freitexte sind `nullable|string` und maximal 500 beziehungsweise bei Rolle 255 Zeichen.

Nach erfolgreicher Validierung normalisiert `cleanText()` so:

```php
private function cleanText($value): ?string
{
    $value = trim((string) $value);
    if ($value === '') {
        return null;
    }

    return preg_replace('/\s+/u', ' ', strip_tags($value));
}
```

Freitext wird auf `null` gesetzt, wenn die zugehörige Auswahl nicht `other` ist. E-Mail wird mit `mb_strtolower(trim(...))` normalisiert. Nur die im Schema definierten Keys werden zurückgegeben; `partner_consent_at = Carbon::now()` und `partner_consent_version = Lead::CONSENT_VERSION` entstehen serverseitig.

- [ ] **Step 5: Zeit-Token, Honeypot und Rate-Limit implementieren**

`SpamGuard` verschlüsselt `Carbon::now()->timestamp` mit `Crypt::encryptString()`, akzeptiert Tokens zwischen 3 Sekunden und 2 Stunden Alter und verwendet ausschließlich folgenden Cache-Key:

```php
$clientHash = hash_hmac('sha256', $ip, (string) config('app.key'));
$cacheKey = 'management-leads:rate:' . $clientHash;
$attempts = (int) Cache::get($cacheKey, 0);

if ($attempts >= 5) {
    throw new ValidationException(['form' => 'Bitte versuchen Sie es in einigen Minuten erneut.']);
}

Cache::put($cacheKey, $attempts + 1, 10);
```

Der Honeypot-Key `website` muss leer sein. Entschlüsselungsfehler, manipulierte Tokens und zu schnelle Requests erhalten dieselbe neutrale Formularfehlermeldung; weder IP noch Payload werden geloggt.

- [ ] **Step 6: Validator- und Spamtests ausführen**

Run:

```bash
./vendor/bin/phpunit plugins/camindu/managementleads/tests/LeadPayloadValidatorTest.php plugins/camindu/managementleads/tests/SpamGuardTest.php
```

Expected: PASS.

- [ ] **Step 7: Validierung committen**

```bash
git -C plugins/camindu/managementleads add classes tests/LeadPayloadValidatorTest.php tests/SpamGuardTest.php
git -C plugins/camindu/managementleads commit -m "feat: validate and protect lead submissions"
```

---

### Task 4: Idempotente Speicherung und Mailstatus

**Files:**
- Create: `plugins/camindu/managementleads/contracts/LeadNotifier.php`
- Create: `plugins/camindu/managementleads/services/MailLeadNotifier.php`
- Create: `plugins/camindu/managementleads/services/LeadSubmissionService.php`
- Create: `plugins/camindu/managementleads/mail/lead_notification.htm`
- Create: `plugins/camindu/managementleads/tests/LeadSubmissionServiceTest.php`
- Modify: `plugins/camindu/managementleads/Plugin.php`

**Interfaces:**
- Consumes: normalisierte Attribute von `LeadPayloadValidator::validate()` und `Lead` aus Task 2.
- Produces: `LeadNotifier::send(Lead $lead): void`; `LeadSubmissionService::submit(array $attributes): Lead`.

- [ ] **Step 1: Reihenfolge, Idempotenz und Mailfehler testen**

```php
public function testLeadIsStoredBeforeNotifierRuns(): void
{
    $notifier = new class implements LeadNotifier {
        public $storedBeforeSend = false;
        public function send(Lead $lead): void
        {
            $this->storedBeforeSend = $lead->exists && Lead::find($lead->id) !== null;
        }
    };

    $lead = (new LeadSubmissionService($notifier))->submit($this->attributes());

    $this->assertTrue($notifier->storedBeforeSend);
    $this->assertSame(Lead::MAIL_SENT, $lead->fresh()->mail_status);
}

public function testDuplicateSubmissionReturnsSameLeadWithoutSecondMail(): void
{
    $notifier = new CountingNotifier();
    $service = new LeadSubmissionService($notifier);

    $first = $service->submit($this->attributes());
    $second = $service->submit($this->attributes());

    $this->assertSame($first->id, $second->id);
    $this->assertSame(1, $notifier->calls);
}

public function testMailFailureKeepsLeadAndMarksFailure(): void
{
    $notifier = new ThrowingNotifier('SMTP password leaked@example.de');
    $lead = (new LeadSubmissionService($notifier))->submit($this->attributes());

    $this->assertDatabaseHas('camindu_managementleads_leads', ['id' => $lead->id]);
    $this->assertSame(Lead::MAIL_FAILED, $lead->fresh()->mail_status);
    $this->assertStringNotContainsString('leaked@example.de', $lead->fresh()->mail_error);
}
```

- [ ] **Step 2: Test ausführen und fehlende Services bestätigen**

Run:

```bash
./vendor/bin/phpunit plugins/camindu/managementleads/tests/LeadSubmissionServiceTest.php
```

Expected: FAIL wegen fehlender Schnittstelle und Services.

- [ ] **Step 3: Benachrichtigungsschnittstelle und Mailer implementieren**

```php
interface LeadNotifier
{
    public function send(Lead $lead): void;
}
```

`MailLeadNotifier::send()` ruft Winter `Mail::send('camindu.managementleads::mail.lead_notification', ['lead' => $lead], $callback)` auf. Empfänger und Absender stammen ausschließlich aus `Settings`; fehlen sie, wird eine `ApplicationException('Mail-Einstellungen sind unvollständig.')` ausgelöst. Das Mailtemplate gibt jeden fachlichen Wert explizit als `{{ lead.field|e }}` aus, verwendet keine `|raw`-Filter und enthält die öffentliche UUID nur zur internen Zuordnung.

- [ ] **Step 4: Submission Service implementieren**

```php
public function submit(array $attributes): Lead
{
    $existing = Lead::where('submission_id', $attributes['submission_id'])->first();
    if ($existing) {
        return $existing;
    }

    $attributes['public_uuid'] = (string) Str::uuid();
    $attributes['status'] = Lead::STATUS_NEW;
    $attributes['mail_status'] = Lead::MAIL_PENDING;

    try {
        $lead = Lead::create($attributes);
    } catch (QueryException $exception) {
        $lead = Lead::where('submission_id', $attributes['submission_id'])->first();
        if (!$lead) {
            throw $exception;
        }
        return $lead;
    }

    try {
        $this->notifier->send($lead);
        $lead->mail_status = Lead::MAIL_SENT;
        $lead->mail_sent_at = Carbon::now();
        $lead->mail_error = null;
    } catch (Throwable $exception) {
        $lead->mail_status = Lead::MAIL_FAILED;
        $lead->mail_error = 'Versand fehlgeschlagen: ' . substr(get_class($exception), 0, 450);
        Log::error('Management lead notification failed.', [
            'lead_id' => $lead->id,
            'exception_class' => get_class($exception),
        ]);
    }

    $lead->save();
    return $lead->fresh();
}
```

Der Konstruktor erhält `LeadNotifier $notifier`. `Plugin::register()` bindet `LeadNotifier::class` als Singleton an `MailLeadNotifier::class`.

- [ ] **Step 5: Service-Tests ausführen**

Run:

```bash
./vendor/bin/phpunit plugins/camindu/managementleads/tests/LeadSubmissionServiceTest.php
```

Expected: PASS.

- [ ] **Step 6: Speicher- und Mailfluss committen**

```bash
git -C plugins/camindu/managementleads add Plugin.php contracts services mail tests/LeadSubmissionServiceTest.php
git -C plugins/camindu/managementleads commit -m "feat: store leads before sending notifications"
```

---

### Task 5: Winter-Komponente und AJAX-Endpunkt

**Files:**
- Create: `plugins/camindu/managementleads/components/ManagementLeadFunnel.php`
- Create: `plugins/camindu/managementleads/tests/ManagementLeadFunnelTest.php`
- Modify: `plugins/camindu/managementleads/lang/de/lang.php`

**Interfaces:**
- Consumes: `SpamGuard`, `LeadPayloadValidator`, `LeadSubmissionService`.
- Produces: `ManagementLeadFunnel::onSubmit(): array` mit `['ok' => true, 'management_type' => 'weg|rental']`; Twig-Variablen `managementLeadFormToken`, `managementLeadSubmissionId`, `managementLeadConsentText`, `managementLeadConsentVersion`.

- [ ] **Step 1: Erfolgs- und Datenbankfehlervertrag testen**

```php
public function testOnSubmitReturnsOnlyAnonymousSuccessData(): void
{
    $service = Mockery::mock(LeadSubmissionService::class);
    $service->shouldReceive('submit')->once()->andReturn(new Lead([
        'management_type' => Lead::TYPE_WEG,
        'email' => 'private@example.de',
    ]));
    App::instance(LeadSubmissionService::class, $service);

    Input::replace($this->validWegRequest());
    $result = (new ManagementLeadFunnel())->onSubmit();

    $this->assertSame(['ok' => true, 'management_type' => 'weg'], $result);
    $this->assertArrayNotHasKey('email', $result);
    $this->assertArrayNotHasKey('submission_id', $result);
}

public function testDatabaseFailureReturnsSafeRetryMessage(): void
{
    $service = Mockery::mock(LeadSubmissionService::class);
    $service->shouldReceive('submit')->andThrow(new RuntimeException('SQL private@example.de'));
    App::instance(LeadSubmissionService::class, $service);
    Input::replace($this->validWegRequest());

    $this->expectException(\Winter\Storm\Exception\ApplicationException::class);
    $this->expectExceptionMessage('Ihre Anfrage konnte nicht gespeichert werden. Bitte versuchen Sie es erneut.');
    (new ManagementLeadFunnel())->onSubmit();
}
```

- [ ] **Step 2: Test ausführen und fehlende Komponente bestätigen**

Run:

```bash
./vendor/bin/phpunit plugins/camindu/managementleads/tests/ManagementLeadFunnelTest.php
```

Expected: FAIL wegen fehlender Komponente.

- [ ] **Step 3: Komponente implementieren**

`onRun()` lädt ausschließlich:

```php
$this->addCss('/plugins/camindu/managementleads/assets/css/management-lead-funnel.css');
$this->addJs('/plugins/camindu/managementleads/assets/js/management-lead-funnel.js');
$this->page['managementLeadFormToken'] = app(SpamGuard::class)->issueToken();
$this->page['managementLeadSubmissionId'] = (string) Str::uuid();
$this->page['managementLeadConsentVersion'] = Lead::CONSENT_VERSION;
$this->page['managementLeadConsentText'] = self::CONSENT_TEXT;
```

`CONSENT_TEXT` ist exakt:

```php
private const CONSENT_TEXT = 'Ich bin damit einverstanden, dass hausverw.de meine Anfrage bearbeitet und meine Angaben zur Vermittlung einer passenden Verwaltungslösung an einen ausgewählten regionalen Partner weitergeben darf. Weitere Informationen finden Sie in der Datenschutzerklärung.';
```

`onSubmit()` prüft zuerst `SpamGuard::assertAllowed(Input::all(), Request::ip())`. Danach ergänzt es `source_page`, `referrer` und die fünf `utm_*`-Werte im Roh-Input aus Request-/URL-Daten und gibt den gesamten Input an `LeadPayloadValidator::validate()`; dadurch greifen die in Task 3 festgelegten Maximallängen und die HTML-Bereinigung auch auf diese Metadaten. Anschließend ruft es den Service auf. Unerwartete Speicherfehler werden mit `Log::error('Management lead database save failed.', ['exception_class' => get_class($exception)])` ohne Payload protokolliert und als sichere `ApplicationException` ausgegeben. `ValidationException` wird unverändert an das Winter-AJAX-Framework weitergereicht.

- [ ] **Step 4: Komponententests ausführen**

Run:

```bash
./vendor/bin/phpunit plugins/camindu/managementleads/tests/ManagementLeadFunnelTest.php
```

Expected: PASS.

- [ ] **Step 5: AJAX-Komponente committen**

```bash
git -C plugins/camindu/managementleads add components lang tests/ManagementLeadFunnelTest.php
git -C plugins/camindu/managementleads commit -m "feat: expose management lead ajax handler"
```

---

### Task 6: Geschütztes Winter-Backend einschließlich gefiltertem CSV-Export

**Files:**
- Create: `plugins/camindu/managementleads/controllers/Leads.php`
- Create: `plugins/camindu/managementleads/controllers/leads/config_list.yaml`
- Create: `plugins/camindu/managementleads/controllers/leads/config_filter.yaml`
- Create: `plugins/camindu/managementleads/controllers/leads/config_form.yaml`
- Create: `plugins/camindu/managementleads/controllers/leads/config_export.yaml`
- Create: `plugins/camindu/managementleads/controllers/leads/index.htm`
- Create: `plugins/camindu/managementleads/controllers/leads/update.htm`
- Create: `plugins/camindu/managementleads/controllers/leads/export.htm`
- Create: `plugins/camindu/managementleads/controllers/leads/_list_toolbar.htm`
- Create: `plugins/camindu/managementleads/models/lead/columns.yaml`
- Create: `plugins/camindu/managementleads/models/lead/fields.yaml`
- Create: `plugins/camindu/managementleads/tests/BackendLeadManagementTest.php`

**Interfaces:**
- Consumes: `Lead`, `LeadNotifier`, Berechtigung aus Task 1.
- Produces: Backend-URL `camindu/managementleads/leads`; Handler `onRetryMail()`; hartes Löschen über Winter Form-/ListController; ImportExportController mit `useList: true`.

- [ ] **Step 1: Backend-Konfiguration und Bearbeitungszeit testen**

```php
public function testControllerAndExportRequireLeadPermission(): void
{
    $controller = new \Camindu\ManagementLeads\Controllers\Leads();
    $this->assertSame(['camindu.managementleads.manage_leads'], $controller->requiredPermissions);

    $export = Yaml::parseFile(plugins_path('camindu/managementleads/controllers/leads/config_export.yaml'));
    $this->assertTrue($export['export']['useList']);
}

public function testFilterConfigContainsAllApprovedScopes(): void
{
    $config = Yaml::parseFile(plugins_path('camindu/managementleads/controllers/leads/config_filter.yaml'));
    $this->assertSame(
        ['management_type', 'status', 'postal_code', 'weg_unit_range', 'mail_status', 'created_at'],
        array_keys($config['scopes'])
    );
}

public function testInternalNoteAndStatusTouchHandlingTimestamp(): void
{
    $lead = Lead::create($this->attributes());
    Carbon::setTestNow($lead->last_handled_at->copy()->addDay());
    $lead->fill(['status' => Lead::STATUS_FORWARDED, 'internal_note' => 'An Partner Nord']);
    $lead->save();

    $this->assertTrue($lead->fresh()->last_handled_at->equalTo(Carbon::now()));
}
```

- [ ] **Step 2: Test ausführen und fehlende Backend-Dateien bestätigen**

Run:

```bash
./vendor/bin/phpunit plugins/camindu/managementleads/tests/BackendLeadManagementTest.php
```

Expected: FAIL wegen fehlendem Controller und YAML.

- [ ] **Step 3: Liste, Filter, Suche und Detailformular konfigurieren**

`Leads.php` implementiert `Backend.Behaviors.ListController`, `Backend.Behaviors.FormController` und `Backend.Behaviors.ImportExportController`, setzt alle drei Config-Pfade und `requiredPermissions`. `config_list.yaml` nutzt `recordUrl: camindu/managementleads/leads/update/:id`, `recordsPerPage: 25`, Sortierung `created_at desc`, Search und Filter. Suchbare Spalten sind `public_uuid`, `first_name`, `last_name`, `email`, `phone`, `postal_code`.

`config_filter.yaml` enthält genau:

```yaml
scopes:
    management_type:
        label: Verwaltungsart
        type: group
        conditions: management_type in (:filtered)
        options: getManagementTypeOptions
    status:
        label: Status
        type: group
        conditions: status in (:filtered)
        options: getStatusOptions
    postal_code:
        label: Postleitzahl
        type: text
        conditions: postal_code = :value
    weg_unit_range:
        label: WEG-Einheitenklasse
        type: group
        conditions: weg_unit_range in (:filtered)
        options: getWegUnitRangeOptions
    mail_status:
        label: Mailstatus
        type: group
        conditions: mail_status in (:filtered)
        options: getMailStatusOptions
    created_at:
        label: Eingangszeitraum
        type: daterange
        conditions: created_at >= ':after' AND created_at <= ':before'
```

`fields.yaml` stellt sämtliche Antworten read-only dar; nur `status` als Dropdown und `internal_note` als Textarea sind editierbar. Zustimmung zeigt Zeitpunkt und Version, nicht einen editierbaren Checkboxzustand.

- [ ] **Step 4: Retry und hartes Löschen implementieren**

`onRetryMail()` lädt ausschließlich die gepostete numerische ID, ruft `LeadNotifier::send()`, setzt bei Erfolg `mail_status = sent`, `mail_sent_at = Carbon::now()`, `mail_error = null` und zeigt eine Flash-Meldung. Bei Fehler setzt er `failed` und nur die Exception-Klasse in `mail_error`:

```php
public function onRetryMail()
{
    $lead = Lead::findOrFail((int) post('lead_id'));

    try {
        app(LeadNotifier::class)->send($lead);
        $lead->mail_status = Lead::MAIL_SENT;
        $lead->mail_sent_at = Carbon::now();
        $lead->mail_error = null;
        Flash::success('Benachrichtigung wurde versendet.');
    } catch (Throwable $exception) {
        $lead->mail_status = Lead::MAIL_FAILED;
        $lead->mail_error = 'Versand fehlgeschlagen: ' . substr(get_class($exception), 0, 450);
        Flash::error('Benachrichtigung konnte nicht versendet werden.');
    }

    $lead->save();
    return Redirect::refresh();
}
```

Die Löschen-Schaltflächen rufen die vorhandenen `FormController`-/`ListController`-Handler mit `data-request-confirm` auf. Da `Lead` kein `SoftDelete`-Trait nutzt, entfernen beide Wege die konkrete Zeile endgültig.

- [ ] **Step 5: Gefilterten CSV-Export konfigurieren**

`config_export.yaml` nutzt Winter-Core-Export aus der bereits gefilterten Liste:

```yaml
export:
    title: Verwaltungsanfragen exportieren
    useList: true
    fileName: verwaltungsanfragen.csv
```

`columns.yaml` führt sämtliche fachlichen Lead-Spalten explizit auf, enthält keine `metadata`-Rohstruktur und keine interne DB-ID. Winter `ImportExportController::exportFromList()` exportiert die aktuell sichtbaren Spalten der aktiven, gefilterten und durchsuchten Liste, schreibt UTF-8-BOM und schützt CSV-Formeln über den Core-Formatter. `showSetup: true` erlaubt dem berechtigten Nutzer, die gewünschten fachlichen Spalten vor dem Export einzublenden.

- [ ] **Step 6: Backendtests ausführen**

Run:

```bash
./vendor/bin/phpunit plugins/camindu/managementleads/tests/BackendLeadManagementTest.php
```

Expected: PASS.

- [ ] **Step 7: Backend committen**

```bash
git -C plugins/camindu/managementleads add controllers models/lead tests/BackendLeadManagementTest.php
git -C plugins/camindu/managementleads commit -m "feat: manage and export leads in winter backend"
```

---

### Task 7: Zwölfmonatige Aggregation und harte Löschung

**Files:**
- Create: `plugins/camindu/managementleads/services/LeadAnonymizer.php`
- Create: `plugins/camindu/managementleads/console/AnonymizeLeads.php`
- Create: `plugins/camindu/managementleads/tests/LeadAnonymizerTest.php`
- Modify: `plugins/camindu/managementleads/Plugin.php`

**Interfaces:**
- Consumes: `Lead`, `MonthlyStatistic`.
- Produces: `LeadAnonymizer::run(Carbon $cutoff): int`; Artisan Command `camindu:management-leads:anonymize`; täglicher Scheduler-Aufruf.

- [ ] **Step 1: Ablaufgrenze und aggregierte Dimensionen testen**

```php
public function testOnlyLeadsAtLeastTwelveMonthsOldAreAggregatedAndDeleted(): void
{
    Carbon::setTestNow('2026-09-02 12:00:00');
    $expired = $this->createLead([
        'last_handled_at' => Carbon::now()->subMonths(12),
        'created_at' => '2025-08-15 09:00:00',
        'postal_code' => '10115',
        'status' => Lead::STATUS_DONE,
        'weg_unit_range' => '10_20',
    ]);
    $active = $this->createLead(['last_handled_at' => Carbon::now()->subMonths(12)->addSecond()]);

    $count = (new LeadAnonymizer())->run(Carbon::now()->subMonths(12));

    $this->assertSame(1, $count);
    $this->assertNull(Lead::find($expired->id));
    $this->assertNotNull(Lead::find($active->id));
    $this->assertDatabaseHas('camindu_managementleads_monthly_statistics', [
        'month' => '2025-08-01',
        'management_type' => 'weg',
        'unit_bucket' => '10_20',
        'completion_status' => 'done',
        'postal_prefix' => '10',
        'lead_count' => 1,
    ]);
}

public function testRepeatedRunDoesNotDoubleCount(): void
{
    $this->createLead(['last_handled_at' => Carbon::now()->subMonths(13)]);
    $service = new LeadAnonymizer();
    $service->run(Carbon::now()->subMonths(12));
    $service->run(Carbon::now()->subMonths(12));

    $this->assertSame(1, MonthlyStatistic::sum('lead_count'));
}
```

- [ ] **Step 2: Test ausführen und fehlenden Service bestätigen**

Run:

```bash
./vendor/bin/phpunit plugins/camindu/managementleads/tests/LeadAnonymizerTest.php
```

Expected: FAIL wegen fehlendem Anonymizer.

- [ ] **Step 3: Transaktionale Aggregation implementieren**

`LeadAnonymizer::run()` verarbeitet `where('last_handled_at', '<=', $cutoff)` in Blöcken zu 100 IDs. Pro Lead beginnt eine DB-Transaktion, sperrt die Zeile mit `lockForUpdate()`, berechnet `month = created_at->startOfMonth()`, `postal_prefix = substr(postal_code, 0, 2)`, `unit_bucket = weg_unit_range` für WEG beziehungsweise `1_3`, `4_9`, `10_20`, `21_50`, `over_50` aus `rental_units`, erhöht den passenden Statistikzähler atomar und löscht danach den Lead.

Das atomare Upsert ist Laravel-6-kompatibel:

```php
$stat = MonthlyStatistic::firstOrCreate($dimensions, ['lead_count' => 0]);
$stat->increment('lead_count');
$lead->delete();
```

- [ ] **Step 4: Command und Scheduler registrieren**

Der Command ruft `run(Carbon::now()->subMonthsNoOverflow(12))` auf, schreibt nur die Anzahl gelöschter Leads und niemals Leadwerte. `Plugin::register()` ergänzt:

```php
$this->registerConsoleCommand(
    'camindu.managementleads.anonymize',
    \Camindu\ManagementLeads\Console\AnonymizeLeads::class
);
```

`Plugin::registerSchedule($schedule)` ergänzt:

```php
$schedule->command('camindu:management-leads:anonymize')->dailyAt('02:30');
```

- [ ] **Step 5: Aufbewahrungstests und Command-Signatur prüfen**

Run:

```bash
./vendor/bin/phpunit plugins/camindu/managementleads/tests/LeadAnonymizerTest.php
php artisan list | grep 'camindu:management-leads:anonymize'
```

Expected: PHPUnit PASS; Artisan listet exakt den Commandnamen.

- [ ] **Step 6: Aufbewahrung committen**

```bash
git -C plugins/camindu/managementleads add Plugin.php services/LeadAnonymizer.php console tests/LeadAnonymizerTest.php
git -C plugins/camindu/managementleads commit -m "feat: aggregate and purge expired leads"
```

---

### Task 8: Wizard-Zustand und anonymes Tracking in JavaScript

**Files:**
- Create: `plugins/camindu/managementleads/assets/js/management-lead-funnel.js`
- Create: `plugins/camindu/managementleads/tests/js/funnel.test.js`

**Interfaces:**
- Consumes: DOM-Attribute `data-management-lead-open`, `data-management-lead-dialog`, `data-management-lead-step`, `data-other-target`, Winter `$.request()`.
- Produces: `window.ManagementLeadFunnel.createState(type)`, `.analyticsPayload(eventName, details)`, `.init(document)`.

- [ ] **Step 1: Zustands- und Datenschutzverträge als dependency-freien Node-Test schreiben**

```javascript
'use strict'

const assert = require('assert')
const Funnel = require('../../assets/js/management-lead-funnel.js')

const weg = Funnel.createState('weg')
assert.strictEqual(weg.totalSteps, 6)
weg.answers.weg_concern = 'other'
weg.answers.weg_concern_other = 'Spezialfall'
weg.next()
weg.back()
assert.strictEqual(weg.answers.weg_concern_other, 'Spezialfall')

const rental = Funnel.createState('rental')
assert.strictEqual(rental.totalSteps, 5)

assert.deepStrictEqual(
    Funnel.analyticsPayload('management_funnel_step', {
        management_type: 'weg',
        step: 3,
        email: 'private@example.de',
        postal_code: '10115',
        submission_id: 'secret'
    }),
    { event: 'management_funnel_step', management_type: 'weg', step: 3 }
)

assert.throws(() => Funnel.createState('unknown'), /management type/)
console.log('management lead funnel tests passed')
```

- [ ] **Step 2: Test ausführen und fehlendes Modul bestätigen**

Run:

```bash
node plugins/camindu/managementleads/tests/js/funnel.test.js
```

Expected: FAIL mit `Cannot find module`.

- [ ] **Step 3: UMD-Zustandsmodul und Analytics-Allowlist implementieren**

Das Script funktioniert im Browser und über CommonJS:

```javascript
(function (root, factory) {
    'use strict'
    const api = factory()
    if (typeof module === 'object' && module.exports) module.exports = api
    if (root) root.ManagementLeadFunnel = api
}(typeof window !== 'undefined' ? window : null, function () {
    'use strict'
    const totals = { weg: 6, rental: 5 }
    const allowedEvents = [
        'management_hero_view',
        'management_funnel_start',
        'management_funnel_step',
        'management_funnel_validation_error',
        'management_lead_saved'
    ]

    function createState(type) {
        if (!totals[type]) throw new Error('Invalid management type')
        return {
            type: type,
            step: 1,
            totalSteps: totals[type],
            answers: {},
            next: function () { if (this.step < this.totalSteps) this.step += 1 },
            back: function () { if (this.step > 1) this.step -= 1 }
        }
    }

    function analyticsPayload(eventName, details) {
        if (allowedEvents.indexOf(eventName) === -1) throw new Error('Invalid analytics event')
        const payload = { event: eventName }
        if (details.management_type === 'weg' || details.management_type === 'rental') {
            payload.management_type = details.management_type
        }
        if (Number.isInteger(details.step)) payload.step = details.step
        if (typeof details.field_category === 'string') payload.field_category = details.field_category
        return payload
    }

    return { createState: createState, analyticsPayload: analyticsPayload, init: init }
}))
```

- [ ] **Step 4: DOM-Controller, Fokus und AJAX ergänzen**

`init(document)` richtet genau einen Controller ein. Er beobachtet den Hero einmal per `IntersectionObserver`, öffnet den gewählten Wizard, setzt Fokus auf dessen Überschrift, hält Tab/Shift+Tab im Dialog, schließt über Escape und sichtbaren Button, gibt Fokus an den CTA zurück und setzt beim Schließen vor Erfolg alle Formularwerte zurück. Auswahlfelder wechseln nach 180 ms weiter; Text-, Zahlen-, PLZ- und Kontaktschritte nur über Weiter/Absenden. Andere-Freitexte werden per `hidden` ein-/ausgeblendet, aber beim Ausblenden nicht geleert.

Absenden verwendet das vorhandene Winter-Framework:

```javascript
$(form).request('managementLeadFunnel::onSubmit', {
    success: function (data) {
        if (data.ok) {
            track('management_lead_saved', { management_type: data.management_type })
            showSuccess()
        }
    },
    error: function (xhr) {
        showInlineErrors(xhr)
        trackedFieldCategories(xhr).forEach(function (category) {
            track('management_funnel_validation_error', { field_category: category })
        })
        announce('Bitte prüfen Sie die markierten Angaben.')
    }
})
```

`track()` ruft zuerst eine vorhandene `window.gtag('event', name, payload)`-Funktion auf, andernfalls `window.dataLayer.push(payload)`. Es erzeugt das Payload immer durch `analyticsPayload()` und kann dadurch keine Personenwerte transportieren. `trackedFieldCategories()` mappt Serverfeldnamen ausschließlich auf `choice`, `units`, `postal_code`, `contact` oder `consent`; es übernimmt weder Feldnamen noch Feldwerte in das Tracking.

- [ ] **Step 5: JavaScript-Vertragstest ausführen**

Run:

```bash
node plugins/camindu/managementleads/tests/js/funnel.test.js
```

Expected: Ausgabe `management lead funnel tests passed`, Exitcode 0.

- [ ] **Step 6: Wizard-Logik committen**

```bash
git -C plugins/camindu/managementleads add assets/js tests/js
git -C plugins/camindu/managementleads commit -m "feat: add accessible funnel state and tracking"
```

---

### Task 9: Dialog-Markup und responsive Styles

**Files:**
- Create: `plugins/camindu/managementleads/components/managementleadfunnel/default.htm`
- Create: `plugins/camindu/managementleads/components/managementleadfunnel/success.htm`
- Create: `plugins/camindu/managementleads/assets/css/management-lead-funnel.css`
- Create: `plugins/camindu/managementleads/tests/MarkupContractTest.php`

**Interfaces:**
- Consumes: Twig-Variablen und DOM-Vertrag aus Tasks 5 und 8.
- Produces: ein `role="dialog"`-Element, zwei Formulare mit sechs beziehungsweise fünf `fieldset`-Schritten, `aria-live`-Regionen und Erfolgsansicht.

- [ ] **Step 1: Markup-Vertrag testen**

```php
public function testDialogContainsAccessibilityAndPrivacyContracts(): void
{
    $markup = file_get_contents(plugins_path(
        'camindu/managementleads/components/managementleadfunnel/default.htm'
    ));

    $this->assertStringContainsString('role="dialog"', $markup);
    $this->assertStringContainsString('aria-modal="true"', $markup);
    $this->assertStringContainsString('aria-live="polite"', $markup);
    $this->assertStringContainsString('name="partner_consent"', $markup);
    $this->assertStringContainsString('name="phone"', $markup);
    $this->assertStringNotContainsString('name="phone" required', $markup);
    $this->assertSame(11, substr_count($markup, 'data-management-lead-step'));
    $this->assertSame(5, substr_count($markup, 'data-other-target'));
}
```

- [ ] **Step 2: Test ausführen und fehlendes Markup bestätigen**

Run:

```bash
./vendor/bin/phpunit plugins/camindu/managementleads/tests/MarkupContractTest.php
```

Expected: FAIL, weil `default.htm` fehlt.

- [ ] **Step 3: Beide Wizard-Formulare semantisch auszeichnen**

Der Dialog beginnt mit:

```twig
<div class="management-lead-dialog" data-management-lead-dialog hidden
     role="dialog" aria-modal="true" aria-labelledby="management-lead-dialog-title">
    <div class="management-lead-dialog__backdrop" data-management-lead-close></div>
    <div class="management-lead-dialog__panel" role="document">
        <button type="button" class="management-lead-dialog__close"
                data-management-lead-close aria-label="Formular schließen">×</button>
        <p class="management-lead-dialog__status" aria-live="polite"></p>
        <div class="management-lead-dialog__content">
            <!-- WEG- und Mietformular -->
        </div>
    </div>
</div>
```

Jeder Schritt ist ein `fieldset` mit `legend`, Fortschrittstext `Schritt N von M`, eindeutigem `id`/`for`, Inline-Fehlercontainer und Zurück-Schaltfläche ab Schritt 2. Das Honeypot-Feld liegt visuell außerhalb, besitzt `tabindex="-1"` und `autocomplete="off"`. `form_token`, UUID-v4-`submission_id`, `source_page`, Referrer und UTM werden über Hidden-Felder beziehungsweise den AJAX-Handler geliefert. Der Zustimmungstext kommt aus `managementLeadConsentText`; „Datenschutzerklärung“ verlinkt auf `/datenschutz`.

Die Frage- und Antworttexte entsprechen wortgleich den Abschnitten 5 und 6 der Spezifikation. Auswahlwerte entsprechen exakt den Allowlist-Keys aus Task 3. Die fünf Andere-Zuordnungen sind:

```text
weg_concern=other -> weg_concern_other
role=other -> role_other
current_management=other -> current_management_other (je Formular separat)
support_type=other -> support_type_other
```

- [ ] **Step 4: Erfolgsansicht und sichere Fehleralternative ergänzen**

`success.htm` enthält wortgleich „Vielen Dank! Wir prüfen Ihre Anfrage und melden uns persönlich bei Ihnen.“ Bei Datenbankfehler bleibt das Formular sichtbar; die globale Fehlerregion zeigt „Ihre Anfrage konnte nicht gespeichert werden. Bitte versuchen Sie es erneut.“ und einen `mailto:info@hausverw.de`-Link auf die bereits in `partials/kontakt-erreichbarkeit.htm` verwendete Kontaktadresse.

- [ ] **Step 5: Namespacete Styles implementieren**

CSS definiert die lokalen Custom Properties `--management-lead-blue: #21516a`, `--management-lead-orange: #ec6f00`, `--management-lead-green: #2f7d32`, `--management-lead-ink: #162821` und gestaltet Dialog, Fokus, Fortschritt, Karten, Fehler und Erfolg. Mindestanforderungen:

```css
.management-lead-dialog[hidden] { display: none; }
.management-lead-dialog { position: fixed; inset: 0; z-index: 1100; }
.management-lead-dialog__panel { max-width: 720px; max-height: calc(100vh - 32px); overflow-y: auto; }
.management-lead-dialog :focus-visible { outline: 3px solid #1f63ff; outline-offset: 3px; }
.management-lead-step[hidden] { display: none; }
body.management-lead-dialog-open { overflow: hidden; }

@media (max-width: 575.98px) {
    .management-lead-dialog__panel { width: calc(100% - 24px); max-height: calc(100vh - 24px); }
}
```

Alle Controls besitzen mindestens 44 Pixel Zielhöhe, bei 320 Pixel entstehen keine horizontalen Überläufe, und Status wird zusätzlich durch Text/Icon statt ausschließlich Farbe angezeigt.

- [ ] **Step 6: Markup-Test und PHP-Lint ausführen**

Run:

```bash
./vendor/bin/phpunit plugins/camindu/managementleads/tests/MarkupContractTest.php
find plugins/camindu/managementleads -name '*.php' -print0 | xargs -0 -n1 php -l
```

Expected: Test PASS; jede Datei meldet `No syntax errors detected`.

- [ ] **Step 7: Dialog und Styles committen**

```bash
git -C plugins/camindu/managementleads add components/managementleadfunnel assets/css tests/MarkupContractTest.php
git -C plugins/camindu/managementleads commit -m "feat: render responsive management lead wizards"
```

---

### Task 10: CMS-Hero und Startseitenplatzierung im Theme

**Files:**
- Modify: `themes/unify/meta/chunks.yaml`
- Create: `themes/unify/partials/chunks/management-lead-hero.htm`
- Modify: `themes/unify/layouts/Multi.htm:1-95`
- Modify: `themes/unify/content/static-pages/index.htm:1-52` und sämtliche folgenden `chunks[N]`-Indizes
- Create: `plugins/camindu/managementleads/tests/ThemeIntegrationTest.php`

**Interfaces:**
- Consumes: Component-Alias und `data-management-lead-open` aus Plugin-Tasks.
- Produces: Chunk-Gruppe `management-lead-hero`; neuer sichtbarer Startseitenbereich direkt nach Navigation und vor dem unveränderten Seminar-Hero.

Vor Step 1 ist `superpowers:using-git-worktrees` aufzurufen. Der isolierte Theme-Worktree wird unter `/Users/tobias/Sites/hausverw-winter/.worktrees/unify-management-leads` angelegt; alle Theme-Pfade und Theme-Git-Befehle dieses Tasks beziehen sich auf diesen Worktree.

- [ ] **Step 1: Theme-Integration und Reihenfolge testen**

```php
public function testManagementHeroIsFirstIndexChunkAndOldHeroFollowsUnchanged(): void
{
    $index = file_get_contents($this->themePath('content/static-pages/index.htm'));
    $this->assertStringContainsString('chunks[0][_group] = "management-lead-hero"', $index);
    $this->assertStringContainsString('chunks[1][_group] = "paralaxer-2"', $index);
    $this->assertStringContainsString('ONLINE\nWEB-SEMINARE FÜR\nIMMOBILIEN-VERWALTER', $index);
}

public function testLayoutRegistersComponentAndHeroPartial(): void
{
    $layout = file_get_contents($this->themePath('layouts/Multi.htm'));
    $this->assertStringContainsString('[managementLeadFunnel]', $layout);
    $this->assertStringContainsString("partial 'chunks/management-lead-hero'", $layout);
    $this->assertStringContainsString("component 'managementLeadFunnel'", $layout);
}

private function themePath(string $path): string
{
    $root = getenv('MANAGEMENT_LEAD_THEME_PATH') ?: themes_path('unify');
    return rtrim($root, '/') . '/' . $path;
}
```

- [ ] **Step 2: Test ausführen und fehlende Theme-Integration bestätigen**

Run:

```bash
MANAGEMENT_LEAD_THEME_PATH=/Users/tobias/Sites/hausverw-winter/.worktrees/unify-management-leads \
    ./vendor/bin/phpunit plugins/camindu/managementleads/tests/ThemeIntegrationTest.php
```

Expected: FAIL, weil Chunk, Partial und Komponente noch nicht eingebunden sind.

- [ ] **Step 3: CMS-Felder für den Hero ergänzen**

`meta/chunks.yaml` erhält die Gruppe `management-lead-hero` mit `text`-Feldern für Eyebrow, Überschrift, Einleitung, beide Kartentitel/-beschreibungen/-CTAs und drei Vertrauenselemente sowie `mediafinder` `bg_image`. Defaults sind exakt die freigegebenen Texte aus Spezifikationsabschnitt 2.

Der initiale Medienwert lautet im tatsächlichen Projektbestand:

```yaml
bg_image:
    label: Hintergrundbild
    type: mediafinder
    mode: image
    default: '/häuser gebäude/apartment-architecture-balcony-259950.jpg'
```

Dies referenziert die vorhandene Datei `storage/app/media/häuser gebäude/apartment-architecture-balcony-259950.jpg` und bleibt über die Winter-Mediathek austauschbar.

- [ ] **Step 4: Hero-Partial implementieren**

Das Partial rendert eine H1, Einleitung, Vertrauenszeile und zwei gleichwertige `<article>`-Karten. Beide Buttons sind `type="button"`, verwenden `data-management-lead-open="weg"` beziehungsweise `rental` und zeigen den CMS-CTA. Das Hintergrundbild wird escaped über `chunk.bg_image|media` eingesetzt; ein dunkler CSS-Verlauf liegt darüber. Die rechte Bildhälfte bleibt auf Desktop möglichst frei:

```twig
<section class="management-lead-hero"
         style="--management-lead-image: url('{{ chunk.bg_image|media|e('html_attr') }}')"
         aria-labelledby="management-lead-hero-title">
    <div class="management-lead-hero__inner">
        <p class="management-lead-hero__eyebrow">{{ chunk.eyebrow|e }}</p>
        <h1 id="management-lead-hero-title">{{ chunk.headline|e }}</h1>
        <p class="management-lead-hero__intro">{{ chunk.intro|e }}</p>
        <div class="management-lead-hero__cards">
            <article class="management-lead-card management-lead-card--weg">
                <h2>{{ chunk.weg_title|e }}</h2>
                <p>{{ chunk.weg_description|e }}</p>
                <button type="button" data-management-lead-open="weg">{{ chunk.weg_cta|e }}</button>
            </article>
            <article class="management-lead-card management-lead-card--rental">
                <h2>{{ chunk.rental_title|e }}</h2>
                <p>{{ chunk.rental_description|e }}</p>
                <button type="button" data-management-lead-open="rental">{{ chunk.rental_cta|e }}</button>
            </article>
        </div>
        <ul class="management-lead-hero__trust" aria-label="Vorteile">
            <li>{{ chunk.trust_1|e }}</li>
            <li>{{ chunk.trust_2|e }}</li>
            <li>{{ chunk.trust_3|e }}</li>
        </ul>
    </div>
</section>
```

- [ ] **Step 5: Komponente und neuen Chunk-Typ in `Multi.htm` einbinden**

Im Frontmatter kommt hinzu:

```ini
[managementLeadFunnel]
```

Direkt nach `{% partial 'site/header_default' %}` wird einmal `{% component 'managementLeadFunnel' %}` gerendert. Im bestehenden Chunk-Loop wird vor den alten Gruppen ergänzt:

```twig
{% if chunk._group == "management-lead-hero" %}
    {% partial 'chunks/management-lead-hero' chunk=chunk %}
{% endif %}
```

Keine der vorhandenen Bedingungen oder Partials wird entfernt oder umbenannt.

- [ ] **Step 6: Neuen Index-0-Chunk in `index.htm` einsetzen**

Vor dem bisherigen `chunks[0]` wird folgender Block eingefügt:

```ini
chunks[0][eyebrow] = "Deutschlandweites Verwalternetzwerk"
chunks[0][headline] = "Hausverwaltung gesucht? Wir finden die passende Lösung."
chunks[0][intro] = "Für Wohnungseigentümergemeinschaften und Vermieter – mit erfahrenen Immobilienprofis, persönlicher Betreuung und digitaler Unterstützung."
chunks[0][weg_title] = "WEG-Verwaltung"
chunks[0][weg_description] = "Eine zuverlässige Verwaltung für Ihre Eigentümergemeinschaft finden."
chunks[0][weg_cta] = "Kostenlos Verwaltung anfragen"
chunks[0][rental_title] = "Mietverwaltung"
chunks[0][rental_description] = "Professionelle Betreuung für Ihre vermietete Immobilie anfragen."
chunks[0][rental_cta] = "Kostenlos Verwaltung anfragen"
chunks[0][trust_1] = "Unverbindliche Anfrage"
chunks[0][trust_2] = "Bundesweites Netzwerk"
chunks[0][trust_3] = "Persönliche Rückmeldung"
chunks[0][bg_image] = "/häuser gebäude/apartment-architecture-balcony-259950.jpg"
chunks[0][_group] = "management-lead-hero"
```

Alle bisherigen `chunks[0]` bis `chunks[11]` werden mechanisch auf `chunks[1]` bis `chunks[12]` verschoben. Danach muss `git diff --word-diff=porcelain -- content/static-pages/index.htm` bestätigen, dass an den vorhandenen Werten keine Textänderung entstand.

- [ ] **Step 7: Integrationstests und Theme-Diff prüfen**

Run:

```bash
MANAGEMENT_LEAD_THEME_PATH=/Users/tobias/Sites/hausverw-winter/.worktrees/unify-management-leads \
    ./vendor/bin/phpunit plugins/camindu/managementleads/tests/ThemeIntegrationTest.php
git -C /Users/tobias/Sites/hausverw-winter/.worktrees/unify-management-leads diff --check
git -C /Users/tobias/Sites/hausverw-winter/.worktrees/unify-management-leads diff -- layouts/Multi.htm meta/chunks.yaml partials/chunks/management-lead-hero.htm content/static-pages/index.htm
```

Expected: Test PASS; `diff --check` ohne Ausgabe; der bisherige Seminar-Hero hat ausschließlich den Indexwechsel `0` auf `1`.

- [ ] **Step 8: Plugin-Integrationstest und Theme getrennt committen**

```bash
git -C plugins/camindu/managementleads add tests/ThemeIntegrationTest.php
git -C plugins/camindu/managementleads commit -m "test: cover theme funnel integration"

git -C /Users/tobias/Sites/hausverw-winter/.worktrees/unify-management-leads add meta/chunks.yaml partials/chunks/management-lead-hero.htm layouts/Multi.htm content/static-pages/index.htm
git -C /Users/tobias/Sites/hausverw-winter/.worktrees/unify-management-leads commit -m "feat: add management request hero above seminars"
```

---

### Task 11: Datenschutzhinweis, Gesamttests und Staging-Abnahme

**Files:**
- Modify: `themes/unify/content/static-pages/datenschutz.htm`
- Create: `themes/unify/docs/management-leads-release-checklist.md`

**Interfaces:**
- Consumes: fertiges Plugin und Theme aus Tasks 1–10.
- Produces: rechtlich prüfbarer Datenschutzabschnitt, reproduzierbare Staging-/Produktionsfreigabe und Rollback-Anweisung.

- [ ] **Step 1: Datenschutzabschnitt als fachlichen Entwurf ergänzen**

Unter einer neuen Überschrift „Verwaltungsanfragen“ wird folgender Entwurf eingefügt und vor Produktion fachlich/rechtlich freigegeben:

```html
<h3>Verwaltungsanfragen</h3>
<p>Wenn Sie über unsere Website eine Anfrage zur WEG- oder Mietverwaltung stellen, verarbeiten wir Ihre Kontaktangaben sowie die von Ihnen gemachten Angaben zur Immobilie und zum gewünschten Verwaltungsumfang, um Ihre Anfrage zu prüfen und eine passende Verwaltungslösung zu vermitteln.</p>
<p>Mit Ihrer ausdrücklichen Zustimmung dürfen wir die Angaben zur Bearbeitung Ihrer Anfrage an einen ausgewählten regionalen Partner weitergeben. Eine Nutzung für Newsletter oder allgemeine Werbung ist mit dieser Anfrage nicht verbunden.</p>
<p>Personenbezogene Angaben zu Verwaltungsanfragen werden zwölf Monate nach der letzten fachlichen Bearbeitung gelöscht. Für statistische Auswertungen bleiben anschließend ausschließlich zusammengefasste, nicht personenbezogene Werte erhalten.</p>
<p>Weitere Informationen zu Ihren Rechten, insbesondere zu Auskunft, Berichtigung, Löschung und zum Widerruf einer Einwilligung, finden Sie in den allgemeinen Abschnitten dieser Datenschutzerklärung.</p>
```

Das Release-Checklist-Dokument markiert die rechtliche Freigabe dieses Textes als zwingende Produktionsvoraussetzung.

- [ ] **Step 2: Vollständige automatisierte Suite ausführen**

Run from Winter root:

```bash
MANAGEMENT_LEAD_THEME_PATH=/Users/tobias/Sites/hausverw-winter/.worktrees/unify-management-leads \
    ./vendor/bin/phpunit plugins/camindu/managementleads/tests
node plugins/camindu/managementleads/tests/js/funnel.test.js
find plugins/camindu/managementleads -name '*.php' -print0 | xargs -0 -n1 php -l
git -C plugins/camindu/managementleads diff --check
git -C /Users/tobias/Sites/hausverw-winter/.worktrees/unify-management-leads diff --check
```

Expected: alle PHPUnit-Tests PASS; Node-Test meldet Erfolg; PHP-Lint und beide `diff --check` ohne Fehler.

- [ ] **Step 3: Staging-Installation dokumentieren und ausführen**

Die Checkliste enthält in dieser Reihenfolge:

```bash
# Vorher: verifiziertes Datenbank-Backup außerhalb des Webroots erstellen.
php artisan winter:up
php artisan cache:clear
php artisan camindu:management-leads:anonymize
```

Danach im Winter-Backend Empfänger, Absenderadresse und Absendername konfigurieren; die Berechtigung nur den zuständigen Backend-Rollen geben; System-Cron auf minütliches `php artisan schedule:run` prüfen.

- [ ] **Step 4: Manuelle Browser-Abnahme durchführen**

Die Checkliste verlangt für Chrome, Firefox und Safari sowie 320 px, 768 px und Desktop:

1. Hero steht direkt unter der Navigation, alter Seminar-Hero direkt darunter und inhaltlich unverändert.
2. Beide Formulare vollständig absenden; Datenbank, Mail, Backend und anonyme Events prüfen.
3. Sämtliche fünf Andere-Felder ein-/ausblenden, Text beim Zurückgehen und erneuten Auswählen erhalten.
4. Vor/Zurück, Auswahl-Auto-Advance, Inline-Fehler, optionale Telefonnummer und Pflichtzustimmung prüfen.
5. Tab/Shift+Tab, Fokusstart, Fokusfalle, Escape, sichtbares Schließen und Fokusrückgabe prüfen.
6. Doppelklick sendet nur einen Lead; simuliertes SMTP-Versagen speichert Lead als `failed` und zeigt Erfolg.
7. Simulierter Datenbankfehler behält Eingaben, zeigt Retry und Kontaktalternative.
8. Backend ohne Berechtigung verweigert Zugriff; Filter, Suche, Detail, Status, Notiz, Retry, CSV und Löschen prüfen.
9. Testlead mit abgelaufenem `last_handled_at` aggregieren, Personenzeile löschen und Statistikdimensionen prüfen.
10. Browser-Network-Payloads für Analytics prüfen: keine PLZ, Namen, E-Mail, Telefon, Freitexte oder IDs.

- [ ] **Step 5: Rollback und Produktiv-Smoke-Test festhalten**

Rollback deaktiviert beziehungsweise entfernt ausschließlich den CMS-Baustein `management-lead-hero`; Plugin und vorhandene Leads bleiben installiert. Nach Produktionsmigration werden je eine WEG- und Mietanfrage als Smoke-Test gesendet und anschließend Datenbankeintrag, Mailzustellung, Backenddetail sowie Analytics-Payload geprüft.

- [ ] **Step 6: Datenschutz und Release-Dokument committen**

```bash
git -C /Users/tobias/Sites/hausverw-winter/.worktrees/unify-management-leads add content/static-pages/datenschutz.htm docs/management-leads-release-checklist.md
git -C /Users/tobias/Sites/hausverw-winter/.worktrees/unify-management-leads commit -m "docs: add management lead privacy and release checks"
```

- [ ] **Step 7: Abschlussstatus beider Repositories prüfen**

```bash
git -C plugins/camindu/managementleads status --short
git -C /Users/tobias/Sites/hausverw-winter/.worktrees/unify-management-leads status --short
git -C themes/unify status --short
git -C plugins/camindu/managementleads log --oneline -8
git -C /Users/tobias/Sites/hausverw-winter/.worktrees/unify-management-leads log --oneline -4
```

Expected: Im Plugin-Repository keine offenen Funnel-Änderungen. Im Theme-Repository bleiben nur bereits vor Arbeitsbeginn vorhandene, nicht zum Funnel gehörende Nutzeränderungen offen; die drei Funnel-Commits sind getrennt nachvollziehbar.
