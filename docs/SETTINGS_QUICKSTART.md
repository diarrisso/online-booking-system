# Settings System - Quick Start Guide

## 🚀 Mise en Route Rapide (5 minutes)

Ce guide vous permet d'implémenter rapidement le système de paramètres unifié côté backend.

---

## Étape 1: Créer le Service (2 min)

```bash
php artisan make:class Services/SettingsService
```

```php
<?php

namespace App\Services;

use App\Models\ExternalPartner;
use Illuminate\Support\Collection;

class SettingsService
{
    public function getAvailableCountries(): array
    {
        return [
            ['code' => 'FR', 'name' => 'France', 'currency' => 'EUR', 'vat' => 20],
            ['code' => 'DE', 'name' => 'Allemagne', 'currency' => 'EUR', 'vat' => 19],
            ['code' => 'CH', 'name' => 'Suisse', 'currency' => 'CHF', 'vat' => 7.7],
            ['code' => 'BE', 'name' => 'Belgique', 'currency' => 'EUR', 'vat' => 21],
        ];
    }

    public function getAvailableCurrencies(): array
    {
        return [
            ['code' => 'EUR', 'name' => 'Euro', 'symbol' => '€'],
            ['code' => 'USD', 'name' => 'US Dollar', 'symbol' => '$'],
            ['code' => 'CHF', 'name' => 'Swiss Franc', 'symbol' => 'CHF'],
        ];
    }

    public function getAvailableTimezones(): array
    {
        return collect(timezone_identifiers_list())
            ->filter(fn ($tz) => str_starts_with($tz, 'Europe/'))
            ->map(fn ($tz) => ['value' => $tz, 'label' => $tz])
            ->values()
            ->toArray();
    }

    public function getAvailableLanguages(): array
    {
        return [
            ['code' => 'fr', 'name' => 'Français'],
            ['code' => 'de', 'name' => 'Deutsch'],
            ['code' => 'en', 'name' => 'English'],
        ];
    }

    public function getAvailableLocales(): array
    {
        return [
            ['code' => 'fr', 'name' => 'Français', 'flag' => '🇫🇷'],
            ['code' => 'de', 'name' => 'Deutsch', 'flag' => '🇩🇪'],
            ['code' => 'en', 'name' => 'English', 'flag' => '🇬🇧'],
        ];
    }

    public function getExternalPartners(): Collection
    {
        return ExternalPartner::query()
            ->select(['id', 'name', 'type', 'email', 'phone', 'is_active'])
            ->orderBy('name')
            ->get();
    }
}
```

---

## Étape 2: Créer le Controller (2 min)

```bash
php artisan make:controller Admin/SettingsController
```

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SettingsService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function __construct(
        private readonly SettingsService $settingsService
    ) {}

    public function index(): Response
    {
        return Inertia::render('Admin/Settings/Unified', [
            'settings' => $this->getCurrentSettings(),
            'countries' => $this->settingsService->getAvailableCountries(),
            'currencies' => $this->settingsService->getAvailableCurrencies(),
            'timezones' => $this->settingsService->getAvailableTimezones(),
            'languages' => $this->settingsService->getAvailableLanguages(),
            'availableLocales' => $this->settingsService->getAvailableLocales(),
            'externalPartners' => $this->settingsService->getExternalPartners(),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $this->validateSettings($request);

        // Valider les contraintes métier
        if ($validated['facility_type'] === 'private_practice') {
            $this->disableClinicModules($validated);
        }

        // Sauvegarder les paramètres
        foreach ($validated as $key => $value) {
            setting([$key => $value]);
        }

        return back()->with('success', 'Paramètres mis à jour avec succès.');
    }

    private function getCurrentSettings(): array
    {
        return [
            // General
            'clinic_name' => setting('clinic_name'),
            'clinic_address' => setting('clinic_address'),
            'clinic_phone' => setting('clinic_phone'),
            'clinic_email' => setting('clinic_email'),
            'clinic_website' => setting('clinic_website'),
            'opening_hours' => setting('opening_hours'),
            'appointment_duration' => setting('appointment_duration', 30),
            'booking_advance_days' => setting('booking_advance_days', 30),
            'cancel_hours_before' => setting('cancel_hours_before', 24),
            'reminder_hours_before' => setting('reminder_hours_before', 24),
            'email_notifications' => setting('email_notifications', true),
            'sms_notifications' => setting('sms_notifications', false),

            // Application
            'facility_type' => setting('facility_type', 'private_practice'),
            'facility_name' => setting('facility_name', config('app.name')),
            'country_code' => setting('country_code', 'FR'),
            'currency' => setting('currency', 'EUR'),
            'timezone' => setting('timezone', 'Europe/Paris'),
            'language' => setting('language', 'fr'),
            'enabled_languages' => setting('enabled_languages', ['fr', 'de', 'en']),
            'default_vat_rate' => setting('default_vat_rate', 20),
            'enable_hospitalizations' => setting('enable_hospitalizations', false),
            'enable_operating_rooms' => setting('enable_operating_rooms', false),
            'enable_delivery_rooms' => setting('enable_delivery_rooms', false),
            'enable_emergency_rooms' => setting('enable_emergency_rooms', false),
            'enable_german_insurance' => setting('enable_german_insurance', false),
            'enable_inventory' => setting('enable_inventory', false),
            'auto_invoice_generation' => setting('auto_invoice_generation', false),

            // Appearance
            'primary_color' => setting('primary_color', '222.2 47.4% 11.2%'),
            'secondary_color' => setting('secondary_color', '210 40% 96.1%'),
            'default_locale' => setting('default_locale', 'fr'),
            'fallback_locale' => setting('fallback_locale', 'en'),
            'app_name' => setting('app_name', config('app.name')),
            'default_theme' => setting('default_theme', 'system'),
        ];
    }

    private function validateSettings(Request $request): array
    {
        return $request->validate([
            // General
            'clinic_name' => ['nullable', 'string', 'max:255'],
            'clinic_address' => ['nullable', 'string', 'max:500'],
            'clinic_phone' => ['nullable', 'string', 'max:20'],
            'clinic_email' => ['nullable', 'email', 'max:255'],
            'clinic_website' => ['nullable', 'url', 'max:255'],
            'opening_hours' => ['nullable', 'string', 'max:1000'],
            'appointment_duration' => ['required', 'integer', 'min:15', 'max:240'],
            'booking_advance_days' => ['required', 'integer', 'min:1', 'max:365'],
            'cancel_hours_before' => ['required', 'integer', 'min:1', 'max:168'],
            'reminder_hours_before' => ['required', 'integer', 'min:1', 'max:72'],
            'email_notifications' => ['required', 'boolean'],
            'sms_notifications' => ['required', 'boolean'],

            // Application
            'facility_type' => ['required', 'in:clinic,private_practice'],
            'facility_name' => ['required', 'string', 'max:255'],
            'country_code' => ['required', 'string', 'size:2'],
            'currency' => ['required', 'string', 'size:3'],
            'timezone' => ['required', 'string', 'max:100'],
            'language' => ['required', 'string', 'size:2'],
            'enabled_languages' => ['required', 'array'],
            'enabled_languages.*' => ['string', 'size:2'],
            'default_vat_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'enable_hospitalizations' => ['required', 'boolean'],
            'enable_operating_rooms' => ['required', 'boolean'],
            'enable_delivery_rooms' => ['required', 'boolean'],
            'enable_emergency_rooms' => ['required', 'boolean'],
            'enable_german_insurance' => ['required', 'boolean'],
            'enable_inventory' => ['required', 'boolean'],
            'auto_invoice_generation' => ['required', 'boolean'],

            // Appearance
            'primary_color' => ['required', 'string', 'max:50'],
            'secondary_color' => ['required', 'string', 'max:50'],
            'default_locale' => ['required', 'string', 'size:2'],
            'fallback_locale' => ['required', 'string', 'size:2'],
            'app_name' => ['required', 'string', 'max:255'],
            'default_theme' => ['required', 'in:light,dark,system'],
        ]);
    }

    private function disableClinicModules(array &$validated): void
    {
        $validated['enable_hospitalizations'] = false;
        $validated['enable_operating_rooms'] = false;
        $validated['enable_delivery_rooms'] = false;
        $validated['enable_emergency_rooms'] = false;
    }
}
```

---

## Étape 3: Ajouter les Routes (30 sec)

```php
// routes/admin.php

use App\Http\Controllers\Admin\SettingsController;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Settings unifiés
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

    // Rediriger les anciennes routes (optionnel)
    Route::redirect('/settings/application', '/settings');
    Route::redirect('/settings/appearance', '/settings');
});
```

---

## Étape 4: Helper de Paramètres (30 sec)

Si vous n'avez pas encore de helper `setting()`, ajoutez-le :

```php
// app/helpers.php (créer si n'existe pas)

if (!function_exists('setting')) {
    function setting($key = null, $default = null)
    {
        // Option 1: Avec spatie/laravel-settings
        // return app(\Spatie\LaravelSettings\Settings::class)->get($key, $default);

        // Option 2: Avec cache + database
        if (is_array($key)) {
            foreach ($key as $k => $v) {
                cache()->forever("settings.{$k}", $v);
                // Optionnel: sauvegarder en BDD
            }
            return;
        }

        return cache()->remember("settings.{$key}", 3600, function () use ($key, $default) {
            // Charger depuis BDD ou config
            return config("settings.{$key}", $default);
        });
    }
}
```

**N'oubliez pas de charger le fichier** dans `composer.json` :

```json
{
    "autoload": {
        "files": [
            "app/helpers.php"
        ]
    }
}
```

Puis exécuter :

```bash
composer dump-autoload
```

---

## ✅ Vérification

### 1. Tester la route

```bash
php artisan route:list | grep settings
```

Devrait afficher :

```
GET|HEAD  admin/settings ........... admin.settings.index
PUT       admin/settings ........... admin.settings.update
```

### 2. Visiter la page

```
http://localhost:8000/admin/settings
```

### 3. Vérifier les onglets

- ✅ Général
- ✅ Application
- ✅ Apparence
- ✅ Partenaires

---

## 🔧 Configuration Optionnelle

### Package Spatie Settings (Recommandé)

```bash
composer require spatie/laravel-settings
php artisan vendor:publish --provider="Spatie\LaravelSettings\LaravelSettingsServiceProvider"
php artisan migrate
```

Créer une classe Settings :

```bash
php artisan make:settings GeneralSettings
```

```php
<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public string $clinic_name;
    public ?string $clinic_address;
    public ?string $clinic_email;
    public int $appointment_duration;

    public static function group(): string
    {
        return 'general';
    }
}
```

---

## 🎯 Checklist Finale

- [ ] Service créé et enregistré
- [ ] Controller créé avec index() et update()
- [ ] Routes ajoutées dans `routes/admin.php`
- [ ] Helper `setting()` fonctionnel
- [ ] Page accessible sur `/admin/settings`
- [ ] 4 onglets visibles
- [ ] Formulaire se soumet sans erreur
- [ ] Validation fonctionne
- [ ] Redirection après sauvegarde
- [ ] Message de succès affiché

---

## 🐛 Troubleshooting

### Erreur 404 sur `/admin/settings`

```bash
php artisan route:clear
php artisan route:cache
```

### Props undefined dans Vue

Vérifier que le controller renvoie toutes les props :

```php
return Inertia::render('Admin/Settings/Unified', [
    'settings' => [...], // REQUIS
    'countries' => [...], // REQUIS
    // ... autres props
]);
```

### Erreur `setting() not found`

```bash
composer dump-autoload
```

Vérifier que `app/helpers.php` est chargé dans `composer.json`.

---

## 📚 Ressources

- **Guide Complet** : `docs/SETTINGS_GUIDE.md`
- **Changelog** : `docs/CHANGELOG_SETTINGS.md`
- **Composant Vue** : `resources/js/pages/Admin/Settings/Unified.vue`

---

**Temps total** : ~5 minutes
**Difficulté** : ⭐⭐ (Facile-Moyen)
**Prérequis** : Laravel 11+, Inertia.js, Vue 3
