# Guide du Système de Paramètres

## 📋 Table des Matières

1. [Vue d'Ensemble](#vue-densemble)
2. [Architecture](#architecture)
3. [Onglets et Fonctionnalités](#onglets-et-fonctionnalités)
4. [Guide Technique](#guide-technique)
5. [Routes et Controllers](#routes-et-controllers)
6. [Configuration Backend](#configuration-backend)
7. [Migration](#migration)

---

## 🎯 Vue d'Ensemble

Le système de paramètres unifié permet aux administrateurs de gérer **toute la configuration de l'application** depuis une interface centralisée avec 4 onglets :

- **Général** : Informations clinique, rendez-vous, notifications
- **Application** : Type d'établissement, pays, modules fonctionnels
- **Apparence** : Thème, couleurs, langues
- **Partenaires** : Gestion des partenaires externes

### Avantages

✅ **Centralisation** : Un seul endroit pour tous les paramètres
✅ **Organisation** : Structure claire par catégories
✅ **UX Améliorée** : Navigation intuitive par onglets
✅ **Maintenance** : Code simplifié et maintenable

---

## 🏗️ Architecture

### Structure des Fichiers

```
resources/js/pages/Admin/Settings/
├── Unified.vue              # ✅ Page principale unifiée (NOUVEAU)
├── Application.vue          # ⚠️ Ancienne page (à migrer)
├── Appearance.vue           # ⚠️ Ancienne page (à migrer)
└── Index.vue               # ⚠️ Ancienne page (à migrer)

app/Services/
└── SettingsMenuService.php  # Service de navigation

app/Http/Controllers/Admin/
└── SettingsController.php   # Controller des paramètres (à créer/modifier)
```

### Schéma d'Architecture

```
┌─────────────────────────────────────────────────────────┐
│                    Admin Dashboard                       │
└───────────────────────┬─────────────────────────────────┘
                        │
                        ▼
        ┌───────────────────────────────────┐
        │   /admin/settings (Unified.vue)   │
        └───────────────────────────────────┘
                        │
        ┌───────────────┴───────────────┬───────────────┬──────────────┐
        │                               │               │              │
        ▼                               ▼               ▼              ▼
  ┌─────────┐                    ┌─────────┐    ┌─────────┐   ┌────────────┐
  │ Général │                    │  App    │    │Apparence│   │ Partenaires│
  └─────────┘                    └─────────┘    └─────────┘   └────────────┘
  • Clinique                     • Type         • Thème        • Portail
  • Rendez-vous                  • Pays         • Couleurs     • Gestion
  • Notifications                • Modules      • Langues
```

---

## 📑 Onglets et Fonctionnalités

### 1️⃣ Onglet "Général"

#### 🏥 Informations de la Clinique

| Champ                | Type     | Description                          | Requis |
|---------------------|----------|--------------------------------------|--------|
| `clinic_name`       | String   | Nom de l'établissement              | ❌      |
| `clinic_address`    | Textarea | Adresse complète                    | ❌      |
| `clinic_phone`      | String   | Numéro de téléphone                 | ❌      |
| `clinic_email`      | Email    | Email de contact                    | ❌      |
| `clinic_website`    | URL      | Site web de la clinique             | ❌      |
| `opening_hours`     | Textarea | Horaires d'ouverture                | ❌      |

**Exemple de valeurs:**

```json
{
  "clinic_name": "Centre Médical Saint-Michel",
  "clinic_address": "123 Rue de la Santé\n75014 Paris, France",
  "clinic_phone": "+33 1 23 45 67 89",
  "clinic_email": "contact@centre-medical.fr",
  "clinic_website": "https://www.centre-medical.fr",
  "opening_hours": "Lundi - Vendredi: 8h00 - 19h00\nSamedi: 9h00 - 13h00\nDimanche: Fermé"
}
```

#### 📅 Paramètres des Rendez-vous

| Champ                    | Type    | Description                                | Défaut | Requis |
|--------------------------|---------|-------------------------------------------|--------|--------|
| `appointment_duration`   | Number  | Durée par défaut en minutes               | 30     | ✅      |
| `booking_advance_days`   | Number  | Nombre de jours à l'avance pour réserver  | 30     | ✅      |
| `cancel_hours_before`    | Number  | Délai minimal d'annulation (heures)       | 24     | ✅      |
| `reminder_hours_before`  | Number  | Délai d'envoi du rappel (heures)          | 24     | ✅      |

**Règles de Validation:**

```php
'appointment_duration' => ['required', 'integer', 'min:15', 'max:240'],
'booking_advance_days' => ['required', 'integer', 'min:1', 'max:365'],
'cancel_hours_before' => ['required', 'integer', 'min:1', 'max:168'],
'reminder_hours_before' => ['required', 'integer', 'min:1', 'max:72'],
```

#### 🔔 Notifications

| Champ                 | Type    | Description                          | Défaut |
|----------------------|---------|--------------------------------------|--------|
| `email_notifications`| Boolean | Activer les notifications par email  | `true` |
| `sms_notifications`  | Boolean | Activer les notifications par SMS    | `false`|

---

### 2️⃣ Onglet "Application"

#### 🏢 Type d'Établissement

| Champ            | Type   | Valeurs                                | Requis |
|------------------|--------|----------------------------------------|--------|
| `facility_type`  | Enum   | `clinic`, `private_practice`          | ✅      |
| `facility_name`  | String | Nom officiel de l'établissement        | ✅      |

**Impact du Type:**

- **Clinique (`clinic`)** : Active les modules avancés (hospitalisation, bloc opératoire, urgences)
- **Cabinet Privé (`private_practice`)** : Fonctionnalités de base uniquement

#### 🌍 Localisation

| Champ         | Type   | Description                  | Requis |
|--------------|--------|------------------------------|--------|
| `country_code`| String | Code ISO pays (FR, DE, etc.) | ✅      |
| `currency`    | String | Code devise (EUR, USD, etc.) | ✅      |
| `timezone`    | String | Fuseau horaire PHP           | ✅      |
| `language`    | String | Langue par défaut            | ✅      |

**Pays supportés:**

```php
[
    ['code' => 'FR', 'name' => 'France', 'currency' => 'EUR', 'vat' => 20],
    ['code' => 'DE', 'name' => 'Allemagne', 'currency' => 'EUR', 'vat' => 19],
    ['code' => 'CH', 'name' => 'Suisse', 'currency' => 'CHF', 'vat' => 7.7],
    ['code' => 'BE', 'name' => 'Belgique', 'currency' => 'EUR', 'vat' => 21],
    ['code' => 'LU', 'name' => 'Luxembourg', 'currency' => 'EUR', 'vat' => 17],
]
```

#### ⚙️ Modules Fonctionnels

| Module                              | Variable                          | Type    | Défaut  | Description                           |
|------------------------------------|-----------------------------------|---------|---------|---------------------------------------|
| Hospitalisations                   | `enable_hospitalizations`         | Boolean | `false` | Gestion des hospitalisations          |
| Bloc Opératoire                    | `enable_operating_rooms`          | Boolean | `false` | Salles d'opération                    |
| Maternité                          | `enable_delivery_rooms`           | Boolean | `false` | Salles d'accouchement                 |
| Service des Urgences               | `enable_emergency_rooms`          | Boolean | `false` | Module d'urgences avec triage         |
| Inventaire Médical                 | `enable_inventory`                | Boolean | `false` | Gestion des stocks médicaux           |
| Assurance Allemande                | `enable_german_insurance`         | Boolean | `false` | Support des assurances allemandes     |
| Facturation Automatique            | `auto_invoice_generation`         | Boolean | `false` | Génération auto de factures           |

**⚠️ Restrictions:**

Les modules suivants nécessitent `facility_type = 'clinic'` :
- Hospitalisations
- Bloc Opératoire
- Maternité
- Service des Urgences

---

### 3️⃣ Onglet "Apparence"

#### 🎨 Thème et Couleurs

| Champ            | Type   | Description                    | Défaut    |
|-----------------|--------|--------------------------------|-----------|
| `app_name`      | String | Nom affiché dans l'application | (requis)  |
| `default_theme` | Enum   | `light`, `dark`, `system`      | `system`  |
| `primary_color` | HSL    | Couleur primaire               | (custom)  |
| `secondary_color`| HSL   | Couleur secondaire             | (custom)  |

#### 🌐 Langues

| Champ              | Type   | Description                  | Défaut |
|-------------------|--------|------------------------------|--------|
| `default_locale`  | String | Langue par défaut (`fr`)     | `fr`   |
| `fallback_locale` | String | Langue de secours (`en`)     | `en`   |
| `enabled_languages`| Array | Langues activées            | `['fr', 'de', 'en']` |

**Langues disponibles:**

```php
[
    ['code' => 'fr', 'name' => 'Français', 'flag' => '🇫🇷'],
    ['code' => 'de', 'name' => 'Deutsch', 'flag' => '🇩🇪'],
    ['code' => 'en', 'name' => 'English', 'flag' => '🇬🇧'],
]
```

---

### 4️⃣ Onglet "Partenaires"

#### 🤝 Partenaires Externes

Cet onglet donne accès à la gestion des **partenaires externes** :

- **Laboratoires** : Peuvent uploader des résultats d'analyses
- **Centres d'imagerie** : Peuvent uploader des radios, IRM, scanner
- **Pharmacies** : Peuvent consulter les ordonnances

**Lien vers le portail:** `/partners/login` (route `external.login`)

**Fonctionnalités:**

- Création de comptes partenaires
- Attribution de tokens API
- Upload de résultats sécurisés
- Conformité RGPD

---

## 👨‍💻 Guide Technique

### Structure des Props

```typescript
interface Props {
    settings: {
        // General
        clinic_name?: string;
        clinic_address?: string;
        clinic_phone?: string;
        clinic_email?: string;
        clinic_website?: string;
        opening_hours?: string;
        appointment_duration?: number;
        booking_advance_days?: number;
        cancel_hours_before?: number;
        reminder_hours_before?: number;
        email_notifications?: boolean;
        sms_notifications?: boolean;

        // Application
        facility_type: 'clinic' | 'private_practice';
        facility_name: string;
        country_code: string;
        currency: string;
        timezone: string;
        language: string;
        enabled_languages: string[];
        default_vat_rate: number;
        enable_hospitalizations: boolean;
        enable_operating_rooms: boolean;
        enable_delivery_rooms: boolean;
        enable_emergency_rooms: boolean;
        enable_german_insurance: boolean;
        enable_inventory: boolean;
        auto_invoice_generation: boolean;

        // Appearance
        primary_color: string;
        secondary_color: string;
        default_locale: string;
        fallback_locale: string;
        app_name: string;
        default_theme: string;
    };
    countries: Array<{ code: string; name: string; currency: string; vat: number }>;
    currencies: Array<{ code: string; name: string; symbol: string }>;
    timezones: Array<{ value: string; label: string }>;
    languages: Array<{ code: string; name: string }>;
    availableLocales: Array<{ code: string; name: string; flag: string }>;
    externalPartners?: Array<{
        id: number;
        name: string;
        type: string;
        email: string;
        phone: string;
        is_active: boolean;
    }>;
}
```

### Composants UI Utilisés

```vue
<script setup>
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Switch } from '@/components/ui/switch';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { Textarea } from '@/components/ui/textarea';
</script>
```

### Gestion du Formulaire

```typescript
const form = useForm({
    // Toutes les propriétés du formulaire
    clinic_name: props.settings.clinic_name || '',
    // ... autres champs
});

const submit = () => {
    form.put(route('admin.settings.update'), {
        preserveScroll: true,
        onSuccess: () => {
            // Recharger si changement de langue ou couleurs
            if (form.default_locale !== props.settings.default_locale) {
                window.location.reload();
            }
        },
    });
};
```

---

## 🛣️ Routes et Controllers

### Routes Requises

```php
// routes/admin.php

use App\Http\Controllers\Admin\SettingsController;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Page principale des paramètres
    Route::get('/settings', [SettingsController::class, 'index'])
        ->name('settings.index');

    // Mise à jour des paramètres
    Route::put('/settings', [SettingsController::class, 'update'])
        ->name('settings.update');
});
```

### Controller Example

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

    /**
     * Afficher la page des paramètres unifiée
     */
    public function index(): Response
    {
        return Inertia::render('Admin/Settings/Unified', [
            'settings' => [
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
            ],
            'countries' => $this->settingsService->getAvailableCountries(),
            'currencies' => $this->settingsService->getAvailableCurrencies(),
            'timezones' => $this->settingsService->getAvailableTimezones(),
            'languages' => $this->settingsService->getAvailableLanguages(),
            'availableLocales' => $this->settingsService->getAvailableLocales(),
            'externalPartners' => $this->settingsService->getExternalPartners(),
        ]);
    }

    /**
     * Mettre à jour les paramètres
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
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

        // Validation custom: modules clinique
        if ($validated['facility_type'] === 'private_practice') {
            if ($validated['enable_hospitalizations']
                || $validated['enable_operating_rooms']
                || $validated['enable_delivery_rooms']
                || $validated['enable_emergency_rooms']) {
                return back()->withErrors([
                    'facility_type' => 'Les modules clinique ne sont pas disponibles pour un cabinet privé.'
                ]);
            }
        }

        // Sauvegarder tous les paramètres
        foreach ($validated as $key => $value) {
            setting([$key => $value]);
        }

        return redirect()->back()->with('success', 'Paramètres mis à jour avec succès.');
    }
}
```

---

## ⚙️ Configuration Backend

### Service de Paramètres

```php
<?php

namespace App\Services;

use App\Models\ExternalPartner;
use Illuminate\Support\Collection;

class SettingsService
{
    /**
     * Récupérer les pays disponibles
     */
    public function getAvailableCountries(): array
    {
        return [
            ['code' => 'FR', 'name' => 'France', 'currency' => 'EUR', 'vat' => 20],
            ['code' => 'DE', 'name' => 'Allemagne', 'currency' => 'EUR', 'vat' => 19],
            ['code' => 'CH', 'name' => 'Suisse', 'currency' => 'CHF', 'vat' => 7.7],
            ['code' => 'BE', 'name' => 'Belgique', 'currency' => 'EUR', 'vat' => 21],
            ['code' => 'LU', 'name' => 'Luxembourg', 'currency' => 'EUR', 'vat' => 17],
        ];
    }

    /**
     * Récupérer les devises disponibles
     */
    public function getAvailableCurrencies(): array
    {
        return [
            ['code' => 'EUR', 'name' => 'Euro', 'symbol' => '€'],
            ['code' => 'USD', 'name' => 'US Dollar', 'symbol' => '$'],
            ['code' => 'CHF', 'name' => 'Swiss Franc', 'symbol' => 'CHF'],
            ['code' => 'GBP', 'name' => 'British Pound', 'symbol' => '£'],
        ];
    }

    /**
     * Récupérer les fuseaux horaires
     */
    public function getAvailableTimezones(): array
    {
        return [
            ['value' => 'UTC', 'label' => 'UTC'],
            ['value' => 'Europe/Paris', 'label' => 'Europe/Paris (FR)'],
            ['value' => 'Europe/Berlin', 'label' => 'Europe/Berlin (DE)'],
            ['value' => 'Europe/Zurich', 'label' => 'Europe/Zurich (CH)'],
            ['value' => 'Europe/Brussels', 'label' => 'Europe/Brussels (BE)'],
            ['value' => 'Europe/Luxembourg', 'label' => 'Europe/Luxembourg (LU)'],
        ];
    }

    /**
     * Récupérer les langues disponibles
     */
    public function getAvailableLanguages(): array
    {
        return [
            ['code' => 'fr', 'name' => 'Français'],
            ['code' => 'de', 'name' => 'Deutsch'],
            ['code' => 'en', 'name' => 'English'],
        ];
    }

    /**
     * Récupérer les locales disponibles avec drapeaux
     */
    public function getAvailableLocales(): array
    {
        return [
            ['code' => 'fr', 'name' => 'Français', 'flag' => '🇫🇷'],
            ['code' => 'de', 'name' => 'Deutsch', 'flag' => '🇩🇪'],
            ['code' => 'en', 'name' => 'English', 'flag' => '🇬🇧'],
        ];
    }

    /**
     * Récupérer les partenaires externes
     */
    public function getExternalPartners(): Collection
    {
        return ExternalPartner::query()
            ->select(['id', 'name', 'type', 'email', 'phone', 'is_active'])
            ->orderBy('name')
            ->get();
    }
}
```

### Helper de Paramètres

Si vous utilisez un package comme `spatie/laravel-settings` ou un helper custom :

```php
// app/helpers.php

if (!function_exists('setting')) {
    /**
     * Get / set the specified setting value.
     *
     * @param  array|string|null  $key
     * @param  mixed  $default
     * @return mixed
     */
    function setting($key = null, $default = null)
    {
        if (is_null($key)) {
            return app('settings');
        }

        if (is_array($key)) {
            return app('settings')->set($key);
        }

        return app('settings')->get($key, $default);
    }
}
```

---

## 🔄 Migration

### Étapes de Migration

#### 1. Créer la Route

```php
// routes/admin.php
Route::get('/settings', [SettingsController::class, 'index'])
    ->name('settings.index');
```

#### 2. Rediriger les anciennes routes (optionnel)

```php
// Rediriger les anciennes URLs vers la nouvelle
Route::redirect('/admin/settings/application', '/admin/settings');
Route::redirect('/admin/settings/appearance', '/admin/settings');
```

#### 3. Mettre à jour les liens de navigation

Le `SettingsMenuService.php` a déjà été mis à jour pour pointer vers `/admin/settings`.

#### 4. Tester la nouvelle page

```bash
# Vérifier que la route fonctionne
php artisan route:list | grep settings

# Tester l'accès
curl -X GET http://localhost:8000/admin/settings
```

#### 5. Supprimer les anciennes pages (optionnel)

Une fois la migration validée :

```bash
# Sauvegarder d'abord
git mv resources/js/pages/Admin/Settings/Application.vue resources/js/pages/Admin/Settings/Application.vue.bak
git mv resources/js/pages/Admin/Settings/Appearance.vue resources/js/pages/Admin/Settings/Appearance.vue.bak
git mv resources/js/pages/Admin/Settings/Index.vue resources/js/pages/Admin/Settings/Index.vue.bak
```

---

## 📊 Tableau Récapitulatif

### Comparaison Avant/Après

| Aspect                  | Avant (3 pages)                          | Après (1 page unifiée)                   |
|------------------------|------------------------------------------|------------------------------------------|
| **Nombre de pages**    | 3 (Index, Application, Appearance)       | 1 (Unified)                              |
| **Navigation**         | Menu latéral des paramètres              | Onglets dans la même page                |
| **UX**                 | Navigation entre pages                   | Instantané avec onglets                  |
| **Code**               | ~600 lignes × 3 = 1800 lignes           | ~500 lignes                              |
| **Maintenance**        | 3 fichiers à maintenir                   | 1 fichier à maintenir                    |
| **Performance**        | 3 requêtes HTTP                          | 1 requête HTTP                           |
| **Cohérence UI**       | Risque de divergence                     | Interface unifiée                        |

### Compatibilité

| Fonctionnalité         | Status  | Notes                                     |
|------------------------|---------|-------------------------------------------|
| Paramètres généraux    | ✅ OK   | Intégré dans l'onglet "Général"           |
| Configuration app      | ✅ OK   | Intégré dans l'onglet "Application"       |
| Apparence              | ✅ OK   | Intégré dans l'onglet "Apparence"         |
| Partenaires externes   | ✅ NEW  | Nouvel onglet "Partenaires"               |
| Validation formulaire  | ✅ OK   | Même logique de validation                |
| Permissions            | ✅ OK   | Toujours réservé aux admins               |

---

## 🔐 Sécurité et Permissions

### Permissions Requises

```php
// Middleware appliqué
['auth', 'role:admin']

// Vérification dans le controller
public function index()
{
    $this->authorize('manage-settings');
    // ...
}
```

### Validation des Données

```php
// Toujours valider côté serveur
$validated = $request->validate([
    'clinic_email' => ['nullable', 'email', 'max:255'],
    'facility_type' => ['required', 'in:clinic,private_practice'],
    // ... autres règles
]);
```

### Audit Log

Enregistrer les modifications :

```php
use App\Models\AuditLog;

// Après update()
AuditLog::create([
    'user_id' => auth()->id(),
    'action' => 'settings.update',
    'description' => 'Paramètres mis à jour',
    'old_values' => $oldSettings,
    'new_values' => $validated,
]);
```

---

## 📚 Ressources

### Composants UI

- [shadcn/vue Tabs](https://www.shadcn-vue.com/docs/components/tabs.html)
- [shadcn/vue Switch](https://www.shadcn-vue.com/docs/components/switch.html)
- [shadcn/vue Select](https://www.shadcn-vue.com/docs/components/select.html)

### Packages Recommandés

- [spatie/laravel-settings](https://github.com/spatie/laravel-settings) - Gestion des paramètres
- [arcanedev/laravel-settings](https://github.com/ARCANEDEV/LaravelSettings) - Alternative

### Documentation Laravel

- [Validation](https://laravel.com/docs/validation)
- [Inertia.js](https://inertiajs.com/)
- [Middleware](https://laravel.com/docs/middleware)

---

## ❓ FAQ

### Q1: Comment ajouter un nouveau paramètre ?

1. Ajouter le champ dans le formulaire Vue (`Unified.vue`)
2. Ajouter la validation dans le controller
3. Mettre à jour l'interface TypeScript `Props`
4. Ajouter la valeur par défaut dans `settings`

### Q2: Comment conditionner un module à un type de facilité ?

```typescript
// Dans le template
<div v-if="form.facility_type === 'clinic'" class="space-y-4">
    <!-- Modules réservés aux cliniques -->
    <Switch v-model:checked="form.enable_hospitalizations" />
</div>
```

```php
// Dans le controller
if ($validated['facility_type'] === 'private_practice') {
    $validated['enable_hospitalizations'] = false;
}
```

### Q3: Comment gérer le rechargement après modification ?

```typescript
const submit = () => {
    form.put(route('admin.settings.update'), {
        onSuccess: () => {
            // Recharger si changement critique
            if (form.default_locale !== props.settings.default_locale) {
                window.location.reload();
            }
        },
    });
};
```

### Q4: Comment ajouter un nouvel onglet ?

1. Ajouter le `TabsTrigger` dans `TabsList`
2. Ajouter le `TabsContent` correspondant
3. Ajouter les props nécessaires
4. Mettre à jour le controller pour fournir les données

---

## 📝 Notes de Développement

### Structure Recommandée

```
Settings/
├── Unified.vue           # Page principale
├── partials/             # Composants réutilisables
│   ├── GeneralTab.vue
│   ├── ApplicationTab.vue
│   ├── AppearanceTab.vue
│   └── PartnersTab.vue
└── composables/
    └── useSettings.ts    # Logique métier
```

### Bonnes Pratiques

✅ **À FAIRE:**

- Valider côté serveur ET client
- Utiliser des enums TypeScript
- Documenter chaque paramètre
- Ajouter des tooltips d'aide
- Tester les cas limites

❌ **À ÉVITER:**

- Stocker des secrets en clair
- Permettre la modification de paramètres système
- Oublier la validation
- Mélanger logique métier et UI

---

## 🎓 Conclusion

Le système de paramètres unifié offre une **expérience utilisateur optimale** tout en simplifiant la **maintenance du code**. L'architecture modulaire permet d'ajouter facilement de nouveaux paramètres et fonctionnalités.

### Prochaines Étapes

1. ✅ Créer le controller backend
2. ✅ Tester tous les scénarios
3. ✅ Documenter les cas d'usage
4. ✅ Former les administrateurs

---

**Dernière mise à jour:** 2025-11-04
**Version:** 1.0.0
**Auteur:** Équipe de Développement
