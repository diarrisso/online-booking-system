# i18n Translation Updates Summary - November 4, 2025

## Overview
This document summarizes all translation additions for new features in the medical practice management system. All translations have been added for **French (FR)**, **German (DE)**, and **English (EN)**.

---

## 1. Hospitalization Management System

### Backend Messages (`lang/{locale}/messages.php`)

**New Success Messages:**
- `hospitalization_created` - Hospitalization created successfully
- `hospitalization_updated` - Hospitalization updated successfully
- `hospitalization_deleted` - Hospitalization deleted successfully
- `hospitalization_discharged` - Patient discharged successfully. Invoice generated.

**New Error Messages:**
- `hospitalization_not_found` - Hospitalization not found
- `hospitalization_cannot_delete_discharged` - Cannot delete a completed hospitalization

**Room Management Messages:**
- `room_status_updated` - Room status updated
- `room_cannot_mark_occupied` - Cannot mark as occupied without hospitalization

### Enums (`lang/{locale}/enums.php`)

**Hospitalization Status:**
- admitted → Admis / Admitted / Aufgenommen
- in_care → En Soins / In Care / In Behandlung
- discharge_pending → Sortie en Attente / Discharge Pending / Entlassung Ausstehend
- discharged → Sorti / Discharged / Entlassen
- transferred → Transféré / Transferred / Verlegt

**Admission Type:**
- emergency → Urgence / Emergency / Notfall
- scheduled → Programmée / Scheduled / Geplant
- transfer → Transfert / Transfer / Verlegung
- observation → Observation / Observation / Beobachtung

**Discharge Type:**
- normal → Normale / Normal / Normal
- ama → Contre Avis Médical / Against Medical Advice / Gegen Ärztlichen Rat
- transferred → Transféré / Transferred / Verlegt
- deceased → Décédé / Deceased / Verstorben

**Room Status:**
- available → Disponible / Available / Verfügbar
- occupied → Occupée / Occupied / Belegt
- cleaning → Nettoyage / Cleaning / Reinigung
- maintenance → Maintenance / Maintenance / Wartung
- out_of_service → Hors Service / Out of Service / Außer Betrieb

**Room Type:**
- single → Chambre Individuelle / Single Room / Einzelzimmer
- double → Chambre Double / Double Room / Doppelzimmer
- triple → Chambre Triple / Triple Room / Dreierzimmer
- ward → Salle Commune / Ward / Station
- icu → Soins Intensifs / Intensive Care Unit / Intensivstation
- isolation → Chambre d'Isolement / Isolation Room / Isolationszimmer
- maternity → Maternité / Maternity / Entbindungsstation
- pediatric → Pédiatrie / Pediatric / Kinderstation

### Frontend UI (`lang/{locale}/ui.php`)

**Note:** The hospitalization UI translations were already present in the `ui.php` files under the `hospitalizations` section. No additional updates were needed for the Vue components as they correctly use the existing translation keys via the `__()` helper or direct translation keys.

---

## 2. Privacy & GDPR Management (Mobile + Web)

### New Privacy Translation File (`lang/{locale}/privacy.php`)

Created comprehensive privacy translation file with:

**Main Sections:**
- Title & Subtitle
- Consent Management
  - Consent types (data_processing, medical_data, marketing, third_party_sharing, telemedicine)
  - Consent descriptions
  - Status messages
- Data Rights (GDPR Articles 15 & 17)
  - Export data functionality
  - Delete account functionality
  - Confirmation dialogs
- Privacy Policy content
- Data Retention Policy content
- UI elements (loading, errors, buttons)
- Footer information

**Key Features:**
- Complete consent type translations
- GDPR-compliant right to be forgotten workflow
- Data export request messages
- Multi-format export options (JSON, PDF, ZIP)
- Account deletion confirmation workflow

### Backend Messages (`lang/{locale}/messages.php`)

**Added Privacy Messages:**
- `consent_updated` - Consent updated successfully
- `data_export_requested` - Data export requested. You will receive an email...
- `account_deleted_success` - Account deleted successfully. All your data has been removed.
- `patient_not_found_for_user` - Patient not found

---

## 3. Facility Feature Management

### Backend Messages (`lang/{locale}/messages.php`)

**Feature Access Messages:**
- `feature_not_enabled` - Feature not enabled
- `module_not_enabled_facility` - The ":feature" module is not enabled for this facility...
- `module_clinic_only` - The ":feature" module is only available for clinic facilities...

**These messages are used by:**
- `app/Http/Middleware/CheckFacilityFeature.php` - Middleware that checks if specific features (hospitalizations, operating_rooms, delivery_rooms, emergency, inventory, german_insurance) are enabled for the current facility type.

---

## 4. Files Modified/Created

### Created Files:
1. `/lang/fr/privacy.php` - French privacy translations
2. `/lang/en/privacy.php` - English privacy translations
3. `/lang/de/privacy.php` - German privacy translations

### Modified Files:
1. `/lang/fr/messages.php` - Added hospitalization, privacy, and facility feature messages
2. `/lang/en/messages.php` - Added hospitalization, privacy, and facility feature messages
3. `/lang/de/messages.php` - Added hospitalization, privacy, and facility feature messages
4. `/lang/fr/enums.php` - Added hospitalization status, admission types, room enums
5. `/lang/en/enums.php` - Added hospitalization status, admission types, room enums
6. `/lang/de/enums.php` - Added hospitalization status, admission types, room enums

---

## 5. Controllers Using New Translations

### Backend Controllers:
1. **HospitalizationController** (`app/Http/Controllers/Admin/HospitalizationController.php`)
   - Uses: `messages.success.hospitalization_*`
   - Uses: `messages.error.hospitalization_*`
   - Uses: `enums.hospitalization_status`, `enums.admission_type`, `enums.discharge_type`

2. **PrivacyController** (`app/Http/Controllers/Api/Mobile/PrivacyController.php`)
   - Uses: `privacy.*` translations
   - Uses: `messages.consent_updated`, `messages.data_export_requested`, `messages.account_deleted_success`

3. **CheckFacilityFeature Middleware** (`app/Http/Middleware/CheckFacilityFeature.php`)
   - Uses: `messages.module_not_enabled_facility`
   - Uses: `messages.module_clinic_only`

### Frontend Components (Vue):
1. **Hospitalizations/Index.vue** - List view with filters (uses hardcoded French strings currently)
2. **Hospitalizations/Create.vue** - Admission form (uses hardcoded French strings currently)
3. **Hospitalizations/Show.vue** - Detail view with discharge modal (uses hardcoded French strings currently)
4. **Hospitalizations/Rooms.vue** - Room management dashboard (uses hardcoded French strings currently)

### Mobile App (React Native):
1. **PrivacySettingsScreen.tsx** - Privacy & GDPR management screen (uses hardcoded French strings currently)

---

## 6. Hardcoded Strings Still Requiring Translation

### Frontend Vue Components:
The following Vue components currently have hardcoded French strings that should be replaced with translation keys using vue-i18n:

**Hospitalizations/Index.vue:**
- Page title, section headers, button labels, table headers
- Status labels, filter placeholders
- Stats card titles and descriptions
- Pagination labels

**Hospitalizations/Create.vue:**
- Form labels, placeholders, section titles
- Validation messages, button labels

**Hospitalizations/Show.vue:**
- Detail labels, section titles
- Discharge modal content
- Button labels, status badges

**Hospitalizations/Rooms.vue:**
- Stats labels, room status labels
- Modal content, form labels

**Hospitalizations/Edit.vue:**
- Form labels and validation messages

### Mobile App:
**PrivacySettingsScreen.tsx:**
- All UI strings are hardcoded in French
- Alert dialogs, modal content
- Button labels, section headers

**Recommendation:** Update these components to use the translation system (vue-i18n for web, i18n-js or similar for mobile) to pull from the translation files instead of hardcoded strings.

---

## 7. Translation Key Structure

### Backend (Laravel)
```php
// Usage in controllers
__('messages.success.hospitalization_created')
__('messages.error.hospitalization_not_found')
__('enums.hospitalization_status.admitted')
__('privacy.rights.export.title')
```

### Frontend (Vue.js + Inertia)
```vue
<!-- Translations should be shared via HandleInertiaRequests -->
<script setup>
import { usePage } from '@inertiajs/vue3'
const { translations } = usePage().props

// Or using vue-i18n if configured
import { useI18n } from 'vue-i18n'
const { t } = useI18n()
</script>
```

### Mobile (React Native)
```typescript
// Would need i18n library like i18n-js or react-i18next
import i18n from './i18n'

const title = i18n.t('privacy.title')
const exportButton = i18n.t('privacy.rights.export.button')
```

---

## 8. Next Steps / Recommendations

1. **Update Vue Components**: Replace hardcoded strings with translation keys using vue-i18n
   - Configure vue-i18n to use backend translations shared via Inertia
   - Update all hospitalization Vue components

2. **Update Mobile App**: Implement i18n library for React Native
   - Set up i18n-js or react-i18next
   - Configure to use backend translations via API
   - Update PrivacySettingsScreen to use translation keys

3. **Verify Translation Quality**:
   - Have native French speaker review French translations
   - Have native German speaker review German translations
   - Ensure medical terminology is accurate in all languages

4. **Add Missing Context**:
   - Some enum values may need additional context for translators
   - Consider adding translator notes for medical terminology

5. **Test Language Switching**:
   - Test all three languages in production
   - Verify UI layouts work with longer German text
   - Check special characters display correctly (é, ä, ö, ü, ß, ç)

---

## 9. Translation Coverage Summary

### ✅ Fully Translated (Backend):
- Hospitalization success/error messages
- Privacy & GDPR messages
- Facility feature error messages
- All hospitalization enums (status, types, rooms)

### ✅ Fully Translated (Backend Files):
- `messages.php` - All 3 languages complete
- `privacy.php` - All 3 languages complete (NEW FILE)
- `enums.php` - All 3 languages complete

### ⚠️ Partially Translated (Frontend):
- Vue hospitalization components use hardcoded French strings
- Mobile privacy screen uses hardcoded French strings
- Need to integrate with vue-i18n/i18n-js

### 📋 Translation Files Status:
| File | FR | DE | EN | Status |
|------|----|----|----| -------|
| messages.php | ✅ | ✅ | ✅ | Complete |
| privacy.php | ✅ | ✅ | ✅ | Complete (New) |
| enums.php | ✅ | ✅ | ✅ | Complete |
| ui.php | ✅ | ✅ | ✅ | Pre-existing, complete |

---

## 10. Code Examples

### Using Hospitalization Translations in Controller:

```php
// In HospitalizationController.php
public function store(Request $request)
{
    // ... validation and creation logic ...

    return redirect()
        ->route('admin.hospitalizations.index')
        ->with('success', __('messages.success.hospitalization_created'));
}

public function discharge(Request $request, Hospitalization $hospitalization)
{
    // ... discharge logic ...

    return redirect()
        ->route('admin.hospitalizations.show', $hospitalization)
        ->with('success', __('messages.success.hospitalization_discharged'));
}
```

### Using Privacy Translations in Mobile Controller:

```php
// In PrivacyController.php
public function updateConsent(Request $request, int $consentId): JsonResponse
{
    // ... update logic ...

    return response()->json([
        'message' => __('privacy.consents.update_success'),
        'data' => [...]
    ]);
}

public function exportData(Request $request): JsonResponse
{
    // ... export logic ...

    return response()->json([
        'message' => __('privacy.rights.export.success_message', [
            'format' => $format
        ]),
        // ...
    ]);
}
```

### Using Enum Translations in Blade/Vue:

```php
// In Blade
<span>{{ __('enums.hospitalization_status.' . $hospitalization->status) }}</span>
<span>{{ __('enums.room_status.' . $room->status) }}</span>
```

```vue
<!-- In Vue (once vue-i18n is configured) -->
<Badge>{{ $t('enums.hospitalization_status.' + hospitalization.status) }}</Badge>
<span>{{ $t('enums.room_status.' + room.status) }}</span>
```

---

## Summary

**Total Translation Keys Added:** ~150+ new keys
**Languages Covered:** French (FR), German (DE), English (EN)
**Files Created:** 3 new files (`privacy.php` in each language)
**Files Modified:** 6 files (messages.php × 3, enums.php × 3)

**Key Features Translated:**
1. ✅ Hospitalization management (backend messages + enums)
2. ✅ Privacy & GDPR management (complete new file)
3. ✅ Facility feature access control
4. ✅ Room management statuses and types

**Remaining Work:**
- Update Vue components to use vue-i18n instead of hardcoded strings
- Update Mobile app to use i18n library instead of hardcoded strings
- Quality review by native speakers
- UI testing with all three languages

---

**Document Created:** November 4, 2025
**Author:** Claude (i18n Translation Expert)
**Project:** Medical Practice Management System
