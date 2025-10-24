# Guide de Configuration Centralisée des Paramètres d'Apparence

## 📋 Vue d'ensemble

Ce système permet à l'administrateur de configurer de manière centralisée les **couleurs**, la **langue par défaut**, et les **paramètres d'apparence** de l'application depuis le backend. Ces settings s'appliquent automatiquement à tout le système sans modification du code.

---

## 🎯 Fonctionnalités

### Paramètres Configurables

1. **Color Scheme**
   - Couleur principale (Primary) - Format HSL
   - Couleur secondaire (Secondary) - Format HSL
   - Preview en temps réel

2. **Langue par Défaut**
   - Français (FR)
   - Anglais (EN)
   - Allemand (DE)

3. **Thème par Défaut**
   - Clair (Light)
   - Sombre (Dark)
   - Système (System)

4. **Autres Paramètres**
   - Nom de l'application
   - Fuseau horaire
   - Langue de secours

---

## 🏗️ Architecture

### Base de Données

**Table : `app_settings`**
```sql
- id (primary key, always 1 - singleton pattern)
- primary_color (string, HSL: "204 70% 57%")
- secondary_color (string, HSL: "0 0% 92.1%")
- default_locale (enum: 'en', 'fr', 'de')
- fallback_locale (string)
- app_name (string)
- timezone (string)
- default_theme (enum: 'light', 'dark', 'system')
- timestamps
```

### Fichiers Principaux

#### Backend
- **Modèle** : `app/Models/AppSetting.php`
- **Service** : `app/Services/AppSettingsService.php`
- **Controller** : `app/Http/Controllers/Admin/AppearanceSettingsController.php`
- **Form Request** : `app/Http/Requests/Settings/StoreAppSettingsRequest.php`
- **Migration** : `database/migrations/2025_10_23_200128_create_app_settings_table.php`
- **Seeder** : `database/seeders/AppSettingsSeeder.php`

#### Frontend
- **Page Admin** : `resources/js/pages/Admin/Settings/Appearance.vue`
- **Composable** : `resources/js/composables/features/useAppSettings.ts`
- **Types** : `resources/js/types/index.d.ts` (interface `AppSettings`)

#### Middleware
- **SetLocale** : `app/Http/Middleware/SetLocale.php` - Applique default_locale
- **HandleInertiaRequests** : `app/Http/Middleware/HandleInertiaRequests.php` - Partage settings

---

## 🚀 Utilisation

### Côté Administrateur

1. **Accéder aux paramètres**
   ```
   Connexion Admin → Paramètres → Apparence
   URL: /admin/settings/appearance
   ```

2. **Modifier les couleurs**
   - Utiliser les color pickers pour sélectionner les couleurs
   - Preview en temps réel des couleurs
   - Format HSL automatique

3. **Enregistrer**
   - Cliquer sur "Enregistrer"
   - Les changements s'appliquent immédiatement

4. **Réinitialiser**
   - Bouton "Réinitialiser" pour revenir aux valeurs par défaut

### Côté Développeur (Frontend)

**Accéder aux settings dans un composable Vue** :
```typescript
import { useAppSettings } from '@/composables/features/useAppSettings';

const { primaryColor, secondaryColor, appName, defaultLocale } = useAppSettings();

// Utiliser les valeurs
console.log(primaryColor.value); // "204 70% 57%"
console.log(appName.value); // "Cabinet Médical"
```

**Appliquer dynamiquement le color scheme** :
```typescript
import { useAppSettings } from '@/composables/features/useAppSettings';

const { applyColorScheme } = useAppSettings();

onMounted(() => {
    applyColorScheme(); // Applique les couleurs aux CSS variables
});
```

### Côté Développeur (Backend)

**Récupérer les settings** :
```php
use App\Models\AppSetting;

$settings = AppSetting::get();
echo $settings->primary_color; // "204 70% 57%"
echo $settings->default_locale; // "fr"
```

**Récupérer une valeur spécifique** :
```php
$locale = AppSetting::getSetting('default_locale'); // "fr"
$appName = AppSetting::getSetting('app_name', 'Default Name');
```

**Mettre à jour les settings** :
```php
AppSetting::updateSettings([
    'primary_color' => '220 80% 60%',
    'app_name' => 'Mon Cabinet',
]);
```

**Utiliser le service** :
```php
use App\Services\AppSettingsService;

$service = app(AppSettingsService::class);

// Valider une couleur HSL
$isValid = $service->isValidHslColor('204 70% 57%'); // true

// Convertir HEX vers HSL
$hsl = $service->hexToHsl('#4A90E2'); // "208 73% 58%"

// Reset aux valeurs par défaut
$service->resetToDefaults();
```

---

## 🎨 Système de Couleurs

### Format HSL

Les couleurs sont stockées en format **HSL** (Hue, Saturation, Lightness) pour compatibilité avec Tailwind CSS :

```
Format : "H S% L%"
Exemple : "204 70% 57%"
         └─┬──┘ └─┬──┘ └─┬──┘
           │     │      │
           │     │      └─ Lightness (0-100%)
           │     └──────── Saturation (0-100%)
           └────────────── Hue (0-360)
```

### Application Automatique

Les couleurs sont injectées automatiquement via CSS variables dans `resources/views/app.blade.php` :

```html
<style>
:root {
    --primary: {{ $appSettings->primary_color }};
    --secondary: {{ $appSettings->secondary_color }};
}
</style>
```

Cela permet à Tailwind d'utiliser ces couleurs :
```html
<div class="bg-primary text-primary-foreground">
    Contenu avec couleur principale
</div>
```

---

## 🌐 Gestion de la Langue

### Priorité de Détection

Le middleware `SetLocale` détermine la langue dans cet ordre :

1. **User locale** (table `users.locale`) - Préférence utilisateur
2. **Session locale** - Langue sélectionnée dans la session
3. **Browser Accept-Language** - Langue du navigateur
4. **DB default_locale** ← **NOUVEAU** - Langue par défaut admin
5. **Config fallback** - Fallback hardcodé en PHP

### Exemple de Flow

```
Admin configure default_locale = "de"
   ↓
Nouvel utilisateur visite le site (sans session, sans locale user)
   ↓
Middleware détecte : Browser = "en", DB = "de"
   ↓
Browser gagne (priorité 3) → App en "en"
   ↓
Si Browser n'envoie pas Accept-Language
   ↓
DB default_locale est utilisé → App en "de"
```

---

## ⚡ Performance

### Cache Laravel

Les settings sont **automatiquement cachés** pour 24h via Laravel Cache :

```php
// AppSetting.php
public const CACHE_KEY = 'app.settings';
public const CACHE_TTL = 86400; // 24 heures

public static function get(): self
{
    return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
        return self::query()->firstOrCreate([...]);
    });
}
```

### Invalidation Automatique

Le cache est invalidé automatiquement lors de :
- `AppSetting::updateSettings()`
- `AppSetting::save()`
- `AppSetting::delete()`

---

## 🧪 Tests

**Exécuter les tests** :
```bash
php artisan test --filter=AppSettingsTest
```

**Tests couverts** :
- ✅ Récupération des settings depuis DB
- ✅ Cache des settings
- ✅ Accès admin uniquement
- ✅ Mise à jour des settings
- ✅ Validation HSL colors
- ✅ Validation locale
- ✅ Reset aux valeurs par défaut
- ✅ Service validation
- ✅ Conversion HEX → HSL
- ✅ Partage via Inertia middleware
- ✅ Middleware locale

---

## 🔧 Configuration Initiale

### 1. Migration

```bash
php artisan migrate
```

Crée la table `app_settings` avec les valeurs par défaut.

### 2. Seeder

```bash
php artisan db:seed --class=AppSettingsSeeder
```

Insère les settings par défaut :
- Primary: `204 70% 57%` (Bleu)
- Secondary: `0 0% 92.1%` (Gris clair)
- Locale: `fr`
- Theme: `system`

---

## 🛠️ Personnalisation

### Ajouter un Nouveau Setting

1. **Ajouter une colonne à la migration** :
```php
$table->string('new_setting')->default('valeur_defaut');
```

2. **Ajouter au modèle** :
```php
protected $fillable = [
    // ...
    'new_setting',
];
```

3. **Mettre à jour le controller** :
```php
'appSettings' => [
    // ...
    'new_setting' => $settings->new_setting,
]
```

4. **Ajouter au frontend (TypeScript)** :
```typescript
export interface AppSettings {
    // ...
    new_setting: string;
}
```

5. **Mettre à jour le composable** :
```typescript
const newSetting = computed(() => settings.value?.new_setting ?? 'default');
```

---

## 📝 Routes API

### Admin Routes

```php
// GET - Afficher la page des paramètres
GET /admin/settings/appearance

// PUT - Mettre à jour les paramètres
PUT /admin/settings/appearance

// POST - Réinitialiser aux valeurs par défaut
POST /admin/settings/appearance/reset
```

### Exemple de Requête PUT

```javascript
fetch('/admin/settings/appearance', {
    method: 'PUT',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
        primary_color: '220 80% 60%',
        secondary_color: '10 90% 50%',
        default_locale: 'en',
        app_name: 'My Clinic',
        timezone: 'America/New_York',
        default_theme: 'dark'
    })
})
```

---

## ⚠️ Points d'Attention

### 1. Format HSL Strict

La validation regex vérifie strictement le format :
```regex
/^\d+\s+\d+%\s+\d+%$/
```

✅ Valide : `"204 70% 57%"`
❌ Invalide : `"hsl(204, 70%, 57%)"`, `"204 70 57"`

### 2. Singleton Pattern

La table `app_settings` ne contient **qu'un seul enregistrement** (id=1). Ne pas insérer manuellement plusieurs enregistrements.

### 3. Cache

Après modification directe en DB, vider le cache :
```php
AppSetting::clearCache();
```

### 4. Production

En production, n'oubliez pas de :
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 🌍 Traductions

Les traductions pour l'interface admin sont dans :
- `lang/fr/ui.php`
- `lang/de/ui.php`
- `lang/en/ui.php`

Clés de traduction ajoutées :
```php
'ui.settings.color_scheme'
'ui.settings.primary_color'
'ui.settings.secondary_color'
'ui.settings.preview'
'ui.settings.default_theme'
'ui.settings.theme_light'
'ui.settings.theme_dark'
'ui.settings.theme_system'
'ui.settings.confirm_reset'
'ui.settings.settings_reset'
```

---

## 💡 Cas d'Usage Réels

### Cas 1 : Cabinet avec Identité Visuelle

Un cabinet médical veut utiliser ses couleurs de marque :

```
1. Admin se connecte
2. Va dans Paramètres > Apparence
3. Change Primary à sa couleur corporate : #2ECC71 (vert)
4. Change Secondary à #34495E (gris foncé)
5. Enregistre
→ Toute l'application utilise désormais ces couleurs
```

### Cas 2 : Cabinet Multilingue

Un cabinet en Suisse alémanique veut l'allemand par défaut :

```
1. Admin configure default_locale = "de"
2. Les nouveaux patients voient l'interface en allemand
3. Chaque patient peut changer sa langue personnelle si besoin
4. Mais par défaut, c'est l'allemand
```

### Cas 3 : Thème Sombre par Défaut

Un cabinet préfère le dark mode :

```
1. Admin configure default_theme = "dark"
2. Nouveaux utilisateurs voient l'interface en mode sombre
3. Chaque utilisateur peut switcher individuellement
```

---

## 🔗 Références

- **Laravel Cache** : https://laravel.com/docs/12.x/cache
- **Inertia.js Shared Data** : https://inertiajs.com/shared-data
- **Tailwind CSS Variables** : https://tailwindcss.com/docs/customizing-colors
- **HSL Colors** : https://developer.mozilla.org/en-US/docs/Web/CSS/color_value/hsl

---

## 📞 Support

En cas de problème :
1. Vérifier les logs : `storage/logs/laravel.log`
2. Vider le cache : `php artisan cache:clear`
3. Réexécuter le seeder : `php artisan db:seed --class=AppSettingsSeeder`

---

**Date de création** : 23 Octobre 2025
**Version** : 1.0.0
**Auteur** : Équipe Développement
