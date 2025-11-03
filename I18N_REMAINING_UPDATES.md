# Remaining i18n Updates for Invoices and Prescriptions

## Status Summary

✅ **Completed:**
1. `/home/masin/phpStormProjects/online-booking-system/lang/fr/ui.php` - All translations added
2. `/home/masin/phpStormProjects/online-booking-system/lang/de/ui.php` - All translations added
3. `/home/masin/phpStormProjects/online-booking-system/lang/en/ui.php` - All translations added
4. `/home/masin/phpStormProjects/online-booking-system/resources/js/pages/Admin/Patients/Index.vue` - Fully updated
5. `/home/masin/phpStormProjects/online-booking-system/resources/js/pages/Admin/Doctors/Index.vue` - Fully updated
6. `/home/masin/phpStormProjects/online-booking-system/resources/js/pages/Admin/Appointments/Index.vue` - Fully updated

⏳ **Remaining:**
1. `/home/masin/phpStormProjects/online-booking-system/resources/js/pages/Admin/Invoices/Index.vue`
2. `/home/masin/phpStormProjects/online-booking-system/resources/js/pages/Admin/Prescriptions/Index.vue`

## Instructions for Invoices/Index.vue

### Step 1: Add import statement
Find line with:
```javascript
import { useDataExportImport } from '@/composables/features/useDataExportImport';
```

Add immediately after it:
```javascript
import { useI18n } from '@/composables/features/useI18n';
```

### Step 2: Add const destructuring
Find the line:
```javascript
    useDataExportImport('invoices');
```

Add BEFORE it:
```javascript
// i18n translation
const { t } = useI18n();
```

### Step 3: Update Export/Import buttons
Replace hardcoded text with translation keys:

**Export Button:**
```vue
{{ t('ui.admin.common.import_export.export_button') }}
```

**Excel Menu Item:**
```vue
{{ t('ui.admin.common.import_export.export_excel') }}
```

**CSV Menu Item:**
```vue
{{ t('ui.admin.common.import_export.export_csv') }}
```

**Import Button:**
```vue
{{ t('ui.admin.common.import_export.import_button') }}
```

### Step 4: Update Import Dialog

**Dialog Title:**
```vue
<DialogTitle>{{ t('ui.admin.common.import_export.import_invoices_title') }}</DialogTitle>
```

**Dialog Description:**
```vue
<DialogDescription>{{ t('ui.admin.common.import_export.import_description_invoices') }}</DialogDescription>
```

**File Label:**
```vue
<Label for="import-file">{{ t('ui.admin.common.import_export.file_label') }}</Label>
```

**File Formats:**
```vue
<p class="text-sm text-muted-foreground">{{ t('ui.admin.common.import_export.file_formats') }}</p>
```

**Template Section Title:**
```vue
<strong>{{ t('ui.admin.common.import_export.template_section_title') }}</strong> {{ t('ui.admin.common.import_export.template_section_description') }}
```

**Download Template Button:**
```vue
{{ t('ui.admin.common.import_export.download_template') }}
```

**Warning Title:**
```vue
<p class="font-medium">{{ t('ui.admin.common.import_export.warning_title') }}</p>
```

**Warning Messages (two list items):**
```vue
<li>{{ t('ui.admin.common.import_export.warning_duplicates') }}</li>
<li>{{ t('ui.admin.common.import_export.warning_errors') }}</li>
```

**Cancel Button:**
```vue
{{ t('ui.admin.common.import_export.cancel') }}
```

**Import Button with Progress:**
```vue
{{ isImporting ? t('ui.admin.common.import_export.import_in_progress') : t('ui.admin.common.import_export.import_button') }}
```

## Instructions for Prescriptions/Index.vue

Follow the exact same steps as Invoices/Index.vue, but replace:
- `import_invoices_title` with `import_prescriptions_title`
- `import_description_invoices` with `import_description_prescriptions`

All other translation keys remain identical.

## Quick Manual Update Procedure

For each file (Invoices and Prescriptions):

1. Open the file in your editor
2. Search for `Exporter` - replace with `{{ t('ui.admin.common.import_export.export_button') }}`
3. Search for `Excel (.xlsx)` - replace with `{{ t('ui.admin.common.import_export.export_excel') }}`
4. Search for `CSV (.csv)` - replace with `{{ t('ui.admin.common.import_export.export_csv') }}`
5. Search for `Importer` (button text, not dialog title) - replace with `{{ t('ui.admin.common.import_export.import_button') }}`
6. Search for `Importer des Factures` / `Importer des Ordonnances` - replace with appropriate title key
7. Search for `Fichier à Importer` - replace with `{{ t('ui.admin.common.import_export.file_label') }}`
8. Search for `Formats acceptés` - replace with `{{ t('ui.admin.common.import_export.file_formats') }}`
9. Search for `Besoin d'un modèle?` - replace with template section keys
10. Search for `Télécharger le Modèle` - replace with `{{ t('ui.admin.common.import_export.download_template') }}`
11. Search for `Attention` (in warning box) - replace with `{{ t('ui.admin.common.import_export.warning_title') }}`
12. Search for `Les doublons` - replace with `{{ t('ui.admin.common.import_export.warning_duplicates') }}`
13. Search for `Les erreurs` - replace with `{{ t('ui.admin.common.import_export.warning_errors') }}`
14. Search for `Annuler` - replace with `{{ t('ui.admin.common.import_export.cancel') }}`
15. Search for `'Import en cours...'` - replace with `t('ui.admin.common.import_export.import_in_progress')`

## Test After Updates

1. Clear Laravel cache: `php artisan cache:clear`
2. Rebuild frontend: `npm run build` or `npm run dev`
3. Test language switching (FR → DE → EN)
4. Test import/export functionality for all models
5. Verify UI layout (German text is typically longer)

## Translation Keys Reference

All keys are under: `ui.admin.common.import_export.*`

- `export_button` - "Export / Exporter / Exportieren"
- `import_button` - "Import / Importer / Importieren"
- `export_excel` - "Excel (.xlsx)"
- `export_csv` - "CSV (.csv)"
- `download_template` - "Download Template / Télécharger le Modèle / Vorlage Herunterladen"
- `cancel` - "Cancel / Annuler / Abbrechen"
- `import_in_progress` - "Import in progress... / Import en cours... / Import läuft..."
- `import_invoices_title` - "Import Invoices / Importer des Factures / Rechnungen Importieren"
- `import_prescriptions_title` - "Import Prescriptions / Importer des Ordonnances / Rezepte Importieren"
- `import_description_invoices` - "Import invoices from an Excel or CSV file / ..."
- `import_description_prescriptions` - "Import prescriptions from an Excel or CSV file / ..."
- `file_label` - "File to Import / Fichier à Importer / Zu importierende Datei"
- `file_formats` - "Accepted formats: .xlsx, .csv, .xls (max 10MB) / ..."
- `template_section_title` - "Need a template? / Besoin d'un modèle? / Benötigen Sie eine Vorlage?"
- `template_section_description` - "Download the template file to see the required format. / ..."
- `warning_title` - "Warning / Attention / Achtung"
- `warning_duplicates` - "Duplicates will be ignored / Les doublons seront ignorés / Duplikate werden ignoriert"
- `warning_errors` - "Errors will be reported / Les erreurs seront rapportées / Fehler werden gemeldet"
