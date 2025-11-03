# Import/Export Translation Implementation Summary

## Overview
Added comprehensive i18n support for import/export functionality across all CRUD pages (Patients, Doctors, Appointments, Invoices, Prescriptions).

## Translation Keys Added

### Location: `lang/*/ui.php` - Section: `admin.common.import_export`

All translations added to three language files:
- `/home/masin/phpStormProjects/online-booking-system/lang/fr/ui.php`
- `/home/masin/phpStormProjects/online-booking-system/lang/de/ui.php`
- `/home/masin/phpStormProjects/online-booking-system/lang/en/ui.php`

### Translation Keys Structure

```php
'import_export' => [
    // Button labels
    'export_button' => 'Export / Exporter / Exportieren',
    'import_button' => 'Import / Importer / Importieren',
    'export_excel' => 'Excel (.xlsx)',
    'export_csv' => 'CSV (.csv)',
    'download_template' => 'Download Template / Télécharger le Modèle / Vorlage Herunterladen',
    'cancel' => 'Cancel / Annuler / Abbrechen',
    'import_in_progress' => 'Import in progress... / Import en cours... / Import läuft...',

    // Dialog titles per model
    'import_patients_title' => 'Import Patients / Importer des Patients / Patienten Importieren',
    'import_doctors_title' => 'Import Doctors / Importer des Médecins / Ärzte Importieren',
    'import_appointments_title' => 'Import Appointments / Importer des Rendez-vous / Termine Importieren',
    'import_invoices_title' => 'Import Invoices / Importer des Factures / Rechnungen Importieren',
    'import_prescriptions_title' => 'Import Prescriptions / Importer des Ordonnances / Rezepte Importieren',

    // Dialog content
    'import_description_patients' => 'Import patients from an Excel or CSV file / Importez des patients depuis un fichier Excel ou CSV / Importieren Sie Patienten aus einer Excel- oder CSV-Datei',
    'import_description_doctors' => 'Import doctors from an Excel or CSV file / Importez des médecins depuis un fichier Excel ou CSV / Importieren Sie Ärzte aus einer Excel- oder CSV-Datei',
    'import_description_appointments' => 'Import appointments from an Excel or CSV file / Importez des rendez-vous depuis un fichier Excel ou CSV / Importieren Sie Termine aus einer Excel- oder CSV-Datei',
    'import_description_invoices' => 'Import invoices from an Excel or CSV file / Importez des factures depuis un fichier Excel ou CSV / Importieren Sie Rechnungen aus einer Excel- oder CSV-Datei',
    'import_description_prescriptions' => 'Import prescriptions from an Excel or CSV file / Importez des ordonnances depuis un fichier Excel ou CSV / Importieren Sie Rezepte aus einer Excel- oder CSV-Datei',

    'file_label' => 'File to Import / Fichier à Importer / Zu importierende Datei',
    'file_formats' => 'Accepted formats: .xlsx, .csv, .xls (max 10MB) / Formats acceptés: .xlsx, .csv, .xls (max 10MB) / Akzeptierte Formate: .xlsx, .csv, .xls (max. 10MB)',

    'template_section_title' => 'Need a template? / Besoin d\'un modèle? / Benötigen Sie eine Vorlage?',
    'template_section_description' => 'Download the template file to see the required format. / Téléchargez le fichier modèle pour voir le format requis. / Laden Sie die Vorlagendatei herunter, um das erforderliche Format zu sehen.',

    'warning_title' => 'Warning / Attention / Achtung',
    'warning_duplicates' => 'Duplicates will be ignored / Les doublons seront ignorés / Duplikate werden ignoriert',
    'warning_errors' => 'Errors will be reported / Les erreurs seront rapportées / Fehler werden gemeldet',
],
```

## Vue Components Updated

### Files Modified:
1. ✅ `/home/masin/phpStormProjects/online-booking-system/resources/js/pages/Admin/Patients/Index.vue`
2. ✅ `/home/masin/phpStormProjects/online-booking-system/resources/js/pages/Admin/Doctors/Index.vue`
3. ⏳ `/home/masin/phpStormProjects/online-booking-system/resources/js/pages/Admin/Appointments/Index.vue` (Pending)
4. ⏳ `/home/masin/phpStormProjects/online-booking-system/resources/js/pages/Admin/Invoices/Index.vue` (Pending)
5. ⏳ `/home/masin/phpStormProjects/online-booking-system/resources/js/pages/Admin/Prescriptions/Index.vue` (Pending)

### Changes Made Per Component:

#### 1. Import Statement Addition
```javascript
// Add after other composable imports
import { useI18n } from '@/composables/features/useI18n';
```

#### 2. Script Setup Addition
```javascript
// Add after other composable destructuring
const { t } = useI18n();
```

#### 3. Export Button Template
**Before:**
```vue
<Button variant="outline" size="lg">
    <Download class="mr-2 h-5 w-5" />
    Exporter
</Button>
```

**After:**
```vue
<Button variant="outline" size="lg">
    <Download class="mr-2 h-5 w-5" />
    {{ t('ui.admin.common.import_export.export_button') }}
</Button>
```

#### 4. Export Menu Items
**Before:**
```vue
<DropdownMenuItem @click="exportData('xlsx')">
    <FileDown class="mr-2 h-4 w-4" />
    Excel (.xlsx)
</DropdownMenuItem>
<DropdownMenuItem @click="exportData('csv')">
    <FileDown class="mr-2 h-4 w-4" />
    CSV (.csv)
</DropdownMenuItem>
```

**After:**
```vue
<DropdownMenuItem @click="exportData('xlsx')">
    <FileDown class="mr-2 h-4 w-4" />
    {{ t('ui.admin.common.import_export.export_excel') }}
</DropdownMenuItem>
<DropdownMenuItem @click="exportData('csv')">
    <FileDown class="mr-2 h-4 w-4" />
    {{ t('ui.admin.common.import_export.export_csv') }}
</DropdownMenuItem>
```

#### 5. Import Button
**Before:**
```vue
<Button @click="showImportDialog = true" variant="outline" size="lg">
    <Upload class="mr-2 h-5 w-5" />
    Importer
</Button>
```

**After:**
```vue
<Button @click="showImportDialog = true" variant="outline" size="lg">
    <Upload class="mr-2 h-5 w-5" />
    {{ t('ui.admin.common.import_export.import_button') }}
</Button>
```

#### 6. Import Dialog - Complete Template
**Before:**
```vue
<DialogTitle>Importer des [Model]</DialogTitle>
<DialogDescription>Importez des [model] depuis un fichier Excel ou CSV</DialogDescription>
```

**After (example for appointments):**
```vue
<DialogTitle>{{ t('ui.admin.common.import_export.import_appointments_title') }}</DialogTitle>
<DialogDescription>{{ t('ui.admin.common.import_export.import_description_appointments') }}</DialogDescription>
```

## Remaining Work

### For Appointments/Index.vue:
Replace hardcoded text with:
- `t('ui.admin.common.import_export.import_appointments_title')`
- `t('ui.admin.common.import_export.import_description_appointments')`

### For Invoices/Index.vue:
Replace hardcoded text with:
- `t('ui.admin.common.import_export.import_invoices_title')`
- `t('ui.admin.common.import_export.import_description_invoices')`

### For Prescriptions/Index.vue:
Replace hardcoded text with:
- `t('ui.admin.common.import_export.import_prescriptions_title')`
- `t('ui.admin.common.import_export.import_description_prescriptions')`

## Testing Recommendations

1. **Language Switching Test:**
   - Switch between FR/DE/EN languages
   - Verify all import/export buttons and dialogs update correctly
   - Check text length doesn't break UI layout (German tends to be longer)

2. **Functionality Test:**
   - Ensure import/export still works after translation integration
   - Test all five models (Patients, Doctors, Appointments, Invoices, Prescriptions)

3. **Special Characters Test:**
   - Verify diacritics display correctly (é, ä, ö, ü, ß, ç)
   - Check apostrophes in French text (d'un, l'administration)

## Translation Quality Notes

### German Translations:
- Used formal "Sie" form (appropriate for medical context)
- "Vorlage" for template (standard technical term)
- "Zu importierende Datei" (grammatically correct, professional)
- "Duplikate" instead of "Doppelte" (more technical/precise)

### French Translations:
- Maintained formal tone appropriate for medical software
- "Téléchargez" uses imperative form (standard for UI)
- Consistent with existing French translations in the app

### English Translations:
- Direct, concise language
- Professional medical software terminology
- Consistent with international standards

## Access Translation Keys in Code

```javascript
// In any Vue component with useI18n:
const { t } = useI18n();

// Usage:
t('ui.admin.common.import_export.export_button')
t('ui.admin.common.import_export.import_patients_title')
t('ui.admin.common.import_export.file_formats')
```

## File Locations Summary

### Translation Files:
- French: `/home/masin/phpStormProjects/online-booking-system/lang/fr/ui.php` (lines 1026-1060)
- German: `/home/masin/phpStormProjects/online-booking-system/lang/de/ui.php` (lines 1017-1051)
- English: `/home/masin/phpStormProjects/online-booking-system/lang/en/ui.php` (lines 1017-1051)

### Vue Components:
- Patients: `/home/masin/phpStormProjects/online-booking-system/resources/js/pages/Admin/Patients/Index.vue`
- Doctors: `/home/masin/phpStormProjects/online-booking-system/resources/js/pages/Admin/Doctors/Index.vue`
- Appointments: `/home/masin/phpStormProjects/online-booking-system/resources/js/pages/Admin/Appointments/Index.vue`
- Invoices: `/home/masin/phpStormProjects/online-booking-system/resources/js/pages/Admin/Invoices/Index.vue`
- Prescriptions: `/home/masin/phpStormProjects/online-booking-system/resources/js/pages/Admin/Prescriptions/Index.vue`

---

**Last Updated:** 2025-10-26
**Status:** 2 of 5 components completed (Patients ✅, Doctors ✅)
