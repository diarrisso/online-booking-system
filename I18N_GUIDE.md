# Internationalization (i18n) Guide

This application supports **three languages**: English (EN), French (FR), and German (DE).

## Table of Contents
1. [Overview](#overview)
2. [Backend (Laravel)](#backend-laravel)
3. [Frontend (Vue.js)](#frontend-vuejs)
4. [Language Switching](#language-switching)
5. [Adding New Translations](#adding-new-translations)
6. [Best Practices](#best-practices)

---

## Overview

### Supported Languages
- **English (EN)** - Default language
- **French (FR)** - Français
- **German (DE)** - Deutsch

### Key Features
- User-specific language preferences stored in database
- Session-based language persistence
- Browser language detection fallback
- Real-time language switching without page reload (via Inertia.js reload)
- Comprehensive translations for UI, validation, and system messages

---

## Backend (Laravel)

### File Structure
```
/lang
  /en
    - auth.php          # Authentication messages
    - messages.php      # Success/error/confirmation messages
    - ui.php            # UI labels, navigation, dashboard
    - validation.php    # Form validation messages
  /fr
    - auth.php
    - messages.php
    - ui.php
    - validation.php
  /de
    - auth.php
    - messages.php
    - ui.php
    - validation.php
```

### Configuration

**`config/app.php`**
```php
'locale' => env('APP_LOCALE', 'en'),
'fallback_locale' => 'en',
'available_locales' => ['en', 'fr', 'de'],
```

### Middleware

**SetLocale Middleware** (`app/Http/Middleware/SetLocale.php`)
- Automatically detects and sets the application locale
- Priority order:
  1. Authenticated user's locale preference (from database)
  2. Session locale
  3. Browser Accept-Language header
  4. Default locale (English)

### Using Translations in Laravel

#### In Controllers
```php
use Illuminate\Support\Facades\App;

// Get current locale
$locale = App::getLocale(); // 'en', 'fr', or 'de'

// Translate a key
$message = __('messages.success.patient_created');

// With parameters
$message = __('messages.success.created', ['item' => 'Patient']);
```

#### In Validation
Laravel automatically uses validation translations from `lang/{locale}/validation.php`:

```php
$request->validate([
    'name' => 'required|max:255',
    'email' => 'required|email',
]);
// Error messages are automatically translated based on current locale
```

#### In Blade Views (if used)
```blade
{{ __('ui.nav.dashboard') }}
@lang('messages.success.saved')
```

### Language Switching API

**Endpoint:** `POST /api/language/switch`

**Request:**
```json
{
  "locale": "fr"
}
```

**Response:**
```json
{
  "success": true,
  "locale": "fr",
  "message": "Changes saved successfully"
}
```

**Other Endpoints:**
- `GET /api/language/current` - Get current locale
- `GET /api/language/available` - Get available locales with names and flags

---

## Frontend (Vue.js)

### File Structure
```
/resources/js
  - i18n.ts                         # Vue i18n configuration
  /composables
    - useTranslation.ts              # Translation composable
  /components
    - LanguageSwitcher.vue           # Language switcher component
```

### Configuration

**`resources/js/i18n.ts`**
- Initializes Vue i18n
- Loads translations from Inertia shared props
- Uses Composition API mode

**`resources/js/app.ts`**
- Integrates i18n into Vue app
- Loads initial translations from backend

### Using Translations in Vue Components

#### Method 1: useI18n (Vue i18n)
```vue
<script setup lang="ts">
import { useI18n } from 'vue-i18n';

const { t } = useI18n();
</script>

<template>
  <h1>{{ t('ui.dashboard.title') }}</h1>
  <p>{{ t('ui.dashboard.subtitle') }}</p>
</template>
```

#### Method 2: useTranslation Composable
```vue
<script setup lang="ts">
import { useTranslation } from '@/composables/useTranslation';

const { t, locale, switchLocale, availableLocales } = useTranslation();

// Switch language
const changeLanguage = async (newLocale: string) => {
  await switchLocale(newLocale);
};
</script>

<template>
  <div>
    <p>Current language: {{ locale }}</p>
    <button @click="changeLanguage('fr')">Français</button>
  </div>
</template>
```

#### With Parameters
```vue
<template>
  <!-- Simple parameter -->
  <p>{{ t('messages.success.created', { item: 'Patient' }) }}</p>

  <!-- Multiple parameters -->
  <p>{{ t('pagination.showing', { from: 1, to: 10, total: 100 }) }}</p>
</template>
```

### Translation Keys Structure

The translations follow a nested structure using dot notation:

```
ui.dashboard.title              → "Medical Dashboard"
ui.nav.patients                 → "Patients"
ui.actions.create               → "Create"
ui.appointment_status.pending   → "Pending"
messages.success.patient_created → "Patient registered successfully"
validation.required             → "The :attribute field is required"
```

### Language Switcher Component

The `LanguageSwitcher.vue` component is already integrated into the app header:

```vue
<LanguageSwitcher />
```

Features:
- Dropdown menu with flag icons
- Shows current language with checkmark
- Smooth switching with Inertia reload

---

## Language Switching

### User Flow
1. User clicks language switcher in header
2. Selects desired language (EN, FR, or DE)
3. API call to `/api/language/switch`
4. If authenticated, language preference saved to database
5. Session updated with new locale
6. Page reloads with new translations

### Persistence
- **Authenticated users:** Saved in `users.locale` column
- **Guest users:** Saved in session
- **No preference:** Browser language detection

---

## Adding New Translations

### 1. Add to Backend Translation Files

Edit the appropriate file in `/lang/{locale}/`:

**Example: Adding a new UI translation**

`/lang/en/ui.php`:
```php
'inventory' => [
    'title' => 'Medical Inventory',
    'low_stock' => 'Low Stock Alert',
    'add_item' => 'Add Item',
],
```

`/lang/fr/ui.php`:
```php
'inventory' => [
    'title' => 'Inventaire médical',
    'low_stock' => 'Alerte stock faible',
    'add_item' => 'Ajouter un article',
],
```

`/lang/de/ui.php`:
```php
'inventory' => [
    'title' => 'Medizinisches Inventar',
    'low_stock' => 'Niedrigbestandswarnung',
    'add_item' => 'Artikel hinzufügen',
],
```

### 2. Use in Vue Components

```vue
<template>
  <h1>{{ t('ui.inventory.title') }}</h1>
  <button>{{ t('ui.inventory.add_item') }}</button>
</template>
```

### 3. Use in Laravel

```php
return redirect()->back()->with('success', __('messages.success.inventory_updated'));
```

---

## Best Practices

### 1. Translation Key Naming
- Use snake_case for keys
- Group related translations together
- Be descriptive but concise
- Example: `ui.dashboard.appointments_today` not `ui.dash.apts`

### 2. Avoid Hardcoded Text
❌ **Bad:**
```vue
<button>Create Patient</button>
```

✅ **Good:**
```vue
<button>{{ t('ui.actions.create') }} {{ t('ui.nav.patient') }}</button>
```

### 3. Handle Pluralization
```php
// Laravel
'patients' => '{0} No patients|{1} One patient|[2,*] :count patients',

// Usage
echo trans_choice('patients', $count, ['count' => $count]);
```

### 4. Date and Number Formatting
Use locale-aware formatting:

```javascript
// Dates
const formatDate = (date: string) => {
  return new Date(date).toLocaleDateString(locale.value, {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  });
};

// Currency
const formatCurrency = (amount: number) => {
  return new Intl.NumberFormat(locale.value, {
    style: 'currency',
    currency: 'EUR'
  }).format(amount);
};
```

### 5. Testing Translations
Test all three languages regularly:
- Check UI layout with longer German text
- Verify special characters (é, ä, ö, ü, ß, ç)
- Test language switching
- Validate form error messages

### 6. Medical Terminology
Be precise with medical terms:
- Consult medical dictionaries
- Maintain consistency across languages
- Consider regional variations (European French vs Canadian French)

### 7. Gender and Formality
- **German:** Use formal "Sie" for patients and colleagues
- **French:** Use "vous" for professional contexts
- **English:** Gender-neutral where possible

---

## Common Translation Keys Reference

### Navigation
- `ui.nav.dashboard`
- `ui.nav.patients`
- `ui.nav.doctors`
- `ui.nav.appointments`
- `ui.nav.medical_records`
- `ui.nav.prescriptions`

### Actions
- `ui.actions.create`
- `ui.actions.edit`
- `ui.actions.delete`
- `ui.actions.save`
- `ui.actions.cancel`

### Statuses
- `ui.appointment_status.pending`
- `ui.appointment_status.confirmed`
- `ui.appointment_status.completed`
- `ui.appointment_status.cancelled`

### Messages
- `messages.success.patient_created`
- `messages.error.generic`
- `messages.confirm.delete_patient`

---

## Troubleshooting

### Translation not showing
1. Check if translation key exists in all language files
2. Clear cache: `php artisan config:clear`
3. Verify file syntax (PHP array format)
4. Check browser console for missing translation warnings

### Language not switching
1. Verify user has `locale` column in database
2. Check session is working
3. Verify API endpoint is accessible
4. Check middleware is registered

### Special characters not displaying
1. Ensure database charset is `utf8mb4`
2. Check file encoding is UTF-8
3. Verify HTML meta charset tag

---

## Future Enhancements

- [ ] Add more languages (Spanish, Italian, Dutch)
- [ ] Implement RTL support for Arabic/Hebrew
- [ ] Add translation management UI for admins
- [ ] Export/import translations for translators
- [ ] Automated translation testing
- [ ] Context-aware translations based on user role

---

## Support

For questions or issues related to translations:
1. Check this guide first
2. Review translation files in `/lang/`
3. Test with different locales
4. Consult Vue i18n documentation: https://vue-i18n.intlify.dev/
5. Check Laravel localization docs: https://laravel.com/docs/localization
