# Phase 1 i18n Completion Guide - Final Push
**Date:** November 4, 2025
**Status:** Medical Certificates COMPLETE (backend keys added) | Remaining: 17+ files across 4 modules

---

## COMPLETED: Medical Certificates Module ✅

### Backend Translation Keys Added
Successfully added 18 new keys to all three language files (`lang/en/ui.php`, `lang/fr/ui.php`, `lang/de/ui.php`):

```php
// Added to ui.admin.medical_certificates section:
'status_active' => 'Active' / 'Actif' / 'Aktiv',
'status_expired' => 'Expired' / 'Expiré' / 'Abgelaufen',
'status_amended' => 'Amended' / 'Modifié' / 'Geändert',
'status_cancelled' => 'Cancelled' / 'Annulé' / 'Storniert',
'unknown_patient' => 'Unknown Patient' / 'Patient Inconnu' / 'Unbekannter Patient',
'unknown_doctor' => 'Unknown Doctor' / 'Médecin Inconnu' / 'Unbekannter Arzt',
'download_pdf' => 'Download PDF' / 'Télécharger PDF' / 'PDF Herunterladen',
'medical_details' => 'Medical Details' / 'Détails Médicaux' / 'Medizinische Details',
'diagnosis_summary' => 'Diagnosis Summary' / 'Résumé du Diagnostic' / 'Diagnosezusammenfassung',
'medical_findings' => 'Medical Findings' / 'Constatations Médicales' / 'Medizinische Befunde',
'recommendations' => 'Recommendations' / 'Recommandations' / 'Empfehlungen',
'restrictions' => 'Restrictions' / 'Restrictions' / 'Einschränkungen',
'additional_notes' => 'Additional Notes' / 'Notes Additionnelles' / 'Zusätzliche Notizen',
'valid_from' => 'Valid From' / 'Valable à partir du' / 'Gültig ab',
'duration' => 'Duration (days)' / 'Durée (jours)' / 'Dauer (Tage)',
'days' => 'days' / 'jours' / 'Tage',
'send_to_employer' => 'Send to Employer' / 'Envoyer à l\'Employeur' / 'An Arbeitgeber Senden',
'sent_to_employer' => 'Sent to Employer' / 'Envoyé à l\'Employeur' / 'An Arbeitgeber Gesendet',
```

### Frontend Status
Medical Certificates Vue files (`Index.vue`, `Create.vue`, `Show.vue`, `Edit.vue`) **already have `useI18n` implemented** and are using proper translation keys. They are **COMPLETE** and ready to use.

**NOTE:** These files reference some keys from the `hospitalizations` section (like `valid_from`, `diagnosis_summary`). We added these to `medical_certificates` for clarity, but you could also use cross-module references if the hospitalizations section already has these keys.

---

## REMAINING WORK: 4 Modules | 17+ Files

### Module 2: Appointments (2 files) - HIGH PRIORITY 🔴
**Status:** Partially complete - Create.vue has i18n, Index.vue has MANY hardcoded French strings

#### File: `/resources/js/pages/Admin/Appointments/Index.vue`
**Current State:** useI18n imported but ~50+ hardcoded French strings remain
**Hardcoded French Strings Found:**
- Line 191: "Rechercher"
- Line 196: "Patient, médecin..."
- Line 202: "Statut"
- Line 203: "Tous"
- Line 211: "Date Début"
- Line 215: "Date Fin"
- Line 221: "Filtrer"
- Line 224: "Réinitialiser"
- Line 236: "Patient"
- Line 237: "Type"
- Line 238: "Date"
- Line 239: "Heure"
- Line 240: "Médecin"
- Line 241: "Statut"
- Line 242: "Actions"
- Line 310: "Affichage de ... à ... sur ... rendez-vous"
- Line 329: "Aucun rendez-vous trouvé"
- Line 330: "Commencez par créer un nouveau rendez-vous"
- Line 333: "Nouveau Rendez-vous"
- Line 342: "Détails du Rendez-vous"
- Line 351: "Première Visite"
- Line 358: "Patient"
- Line 374: "Date"
- Line 381: "Heure"
- Line 389: "Type de Rendez-vous"
- Line 393: "Médecin"
- Line 403: "Assurance"
- Line 409: "Note"
- Line 420: "Changer le Statut"
- Line 421: "Mettez à jour le statut du rendez-vous"
- Line 425: "Nouveau Statut"
- Line 442: "Annuler"
- Line 443: "Enregistrer"

**Required Backend Keys** (add to `ui.admin.appointments` section):
```php
// Search and filter labels
'search_label' => 'Search',
'all_statuses' => 'All',
'start_date' => 'Start Date',
'end_date' => 'End Date',
'filter_button' => 'Filter',
'reset_button' => 'Reset',

// Table headers
'table_patient' => 'Patient',
'table_type' => 'Type',
'table_date' => 'Date',
'table_time' => 'Time',
'table_doctor' => 'Doctor',
'table_status' => 'Status',
'table_actions' => 'Actions',

// Pagination
'showing_from_to' => 'Showing :from to :to of :total appointments',

// Empty state
'no_appointments_found' => 'No appointments found',
'no_appointments_message' => 'Start by creating a new appointment',
'new_appointment' => 'New Appointment',

// View modal
'appointment_details' => 'Appointment Details',
'first_visit' => 'First Visit',
'patient_label' => 'Patient',
'date_label' => 'Date',
'time_label' => 'Time',
'appointment_type_label' => 'Appointment Type',
'doctor_label' => 'Doctor',
'insurance_label' => 'Insurance',
'note_label' => 'Note',

// Status modal
'change_status' => 'Change Status',
'update_status_description' => 'Update the appointment status',
'new_status_label' => 'New Status',
'cancel_button' => 'Cancel',
'save_button' => 'Save',
```

**Replacement Pattern for Index.vue:**
```typescript
// Line 191-196: Search input
<Label>{{ t('ui.admin.appointments.search_label') }}</Label>
<Input
    v-model="filterForm.search"
    :placeholder="t('ui.admin.appointments.search_placeholder')"
/>

// Line 202-207: Status filter
<Label>{{ t('ui.admin.appointments.status') }}</Label>
<option value="">{{ t('ui.admin.appointments.all_statuses') }}</option>

// Line 211-217: Date filters
<Label>{{ t('ui.admin.appointments.start_date') }}</Label>
<Label>{{ t('ui.admin.appointments.end_date') }}</Label>

// Line 221-224: Filter buttons
<Button @click="applyFilters">
    <Filter class="mr-2 h-4 w-4" />
    {{ t('ui.admin.appointments.filter_button') }}
</Button>
<Button @click="resetFilters" variant="outline">
    {{ t('ui.admin.appointments.reset_button') }}
</Button>

// Line 236-242: Table headers
<th class="px-4 py-3 text-left">{{ t('ui.admin.appointments.table_patient') }}</th>
<th class="px-4 py-3 text-left">{{ t('ui.admin.appointments.table_type') }}</th>
<th class="px-4 py-3 text-left">{{ t('ui.admin.appointments.table_date') }}</th>
<th class="px-4 py-3 text-left">{{ t('ui.admin.appointments.table_time') }}</th>
<th class="px-4 py-3 text-left">{{ t('ui.admin.appointments.table_doctor') }}</th>
<th class="px-4 py-3 text-left">{{ t('ui.admin.appointments.table_status') }}</th>
<th class="px-4 py-3 text-right">{{ t('ui.admin.appointments.table_actions') }}</th>

// Line 310: Pagination
<div class="text-sm text-muted-foreground">
    {{ t('ui.admin.appointments.showing_from_to', {
        from: appointments.from,
        to: appointments.to,
        total: appointments.total
    }) }}
</div>

// Line 329-333: Empty state
<h3 class="mb-2 text-lg font-semibold">{{ t('ui.admin.appointments.no_appointments_found') }}</h3>
<p class="mb-4 text-muted-foreground">{{ t('ui.admin.appointments.no_appointments_message') }}</p>
<Button @click="router.visit(route('admin.appointments.create'))">
    <Plus class="mr-2 h-4 w-4" />
    {{ t('ui.admin.appointments.new_appointment') }}
</Button>

// Line 342: View modal title
<DialogTitle>{{ t('ui.admin.appointments.appointment_details') }}</DialogTitle>

// Line 351: First visit badge
<Badge v-if="selectedAppointment.is_first_visit" variant="secondary">
    {{ t('ui.admin.appointments.first_visit') }}
</Badge>

// Line 358: Patient section
<h4 class="flex items-center gap-2 text-lg font-semibold">
    <User class="h-5 w-5" />
    {{ t('ui.admin.appointments.patient_label') }}
</h4>

// Continue this pattern for ALL hardcoded strings...
```

#### File: `/resources/js/pages/Admin/Appointments/Create.vue`
**Current State:** Has `useI18n` and mostly i18n-ready
**Minor Issues Found:**
- Line 68: `status: 'bestätigt'` - hardcoded default status (not user-facing, OK)
- Line 249: `{{ t('ui.admin.hospitalizations.loading') }}` - uses hospitalizations key, should create `appointments.loading`
- Line 253: `{{ t('ui.admin.patients.select_doctor_and_date') }}` - uses patients key, should create `appointments.select_doctor_and_date`
- Line 257: `{{ t('ui.admin.patients.no_slots_available') }}` - uses patients key, should create `appointments.no_slots_available`
- Line 287: `{{ t('ui.admin.patients.no_insurance') }}` - uses patients key, should create `appointments.no_insurance`

**Backend Keys to Add:**
```php
'loading' => 'Loading...',
'select_doctor_and_date' => 'Please select a doctor and date first',
'no_slots_available' => 'No time slots available for this date',
'no_insurance' => 'No insurance',
```

---

### Module 3: Medical Records (4 files) - MEDIUM PRIORITY 🟡

**Files:**
- `/resources/js/pages/Admin/MedicalRecords/Index.vue`
- `/resources/js/pages/Admin/MedicalRecords/Create.vue`
- `/resources/js/pages/Admin/MedicalRecords/Show.vue`
- `/resources/js/pages/Admin/MedicalRecords/Edit.vue`

**Required Action:**
1. Check each file for `useI18n` import - add if missing
2. Identify all hardcoded French/English/German strings
3. Create backend keys in `ui.admin.medical_records.*` section
4. Replace all strings with `t()` calls

**Backend Keys Needed (estimate):**
```php
'title' => 'Medical Records',
'subtitle' => 'Consultation and patient record management',
'create' => 'New Record',
'edit' => 'Edit Record',
'view' => 'View Record',
'delete_confirm' => 'Are you sure you want to delete this record?',
'no_records_found' => 'No records found',
'no_records_message' => 'Create your first medical record to get started',
'create_record' => 'Create Record',
'record_list' => 'Record List',
'record_count' => 'medical record(s)',
'patient' => 'Patient',
'doctor' => 'Doctor',
'visit_date' => 'Visit Date',
'chief_complaint' => 'Chief Complaint',
'diagnosis' => 'Diagnosis',
'diagnosis_not_provided' => 'Not provided',
'locked' => 'Locked',
'search_placeholder' => 'Search by patient, diagnosis...',
'search_and_filters' => 'Search and Filters',
'advanced_filters' => 'Advanced Filters',
// Add more as needed based on actual file content
```

---

### Module 4: Doctor Portal (9 files) - MEDIUM PRIORITY 🟡

**Files in `/resources/js/pages/Doctor/`:**
1. `Profile.vue`
2. `Patients/Show.vue`
3. `Patients/Index.vue`
4. `Agenda/Index.vue`
5. `Dashboard.vue`
6. `WaitingRoom/Index.vue`
7. `Consultation/InProgress.vue`
8. `Appointments/Index.vue`
9. `Appointments/Show.vue`

**Required Action:**
1. Add `import { useI18n } from '@/composables/features/useI18n';` to each file
2. Add `const { t } = useI18n();` in script setup
3. Identify and replace ALL user-facing strings
4. Create backend keys in `ui.doctor.*` section (may need new subsections)

**Backend Structure Needed:**
```php
'doctor' => [
    'dashboard' => [
        'title' => 'Doctor Dashboard',
        'welcome' => 'Welcome, Dr. :name',
        // ...
    ],
    'appointments' => [
        'title' => 'My Appointments',
        'today' => 'Today\'s Schedule',
        'upcoming' => 'Upcoming',
        // ...
    ],
    'patients' => [
        'title' => 'My Patients',
        'patient_list' => 'Patient List',
        'patient_details' => 'Patient Details',
        // ...
    ],
    'consultation' => [
        'in_progress' => 'Consultation in Progress',
        'start_consultation' => 'Start Consultation',
        'end_consultation' => 'End Consultation',
        'notes' => 'Consultation Notes',
        // ...
    ],
    'waiting_room' => [
        'title' => 'Waiting Room',
        'patients_waiting' => 'Patients Waiting',
        'call_next' => 'Call Next Patient',
        // ...
    ],
    // ...
],
```

---

### Module 5: Patient Portal (2+ files) - MEDIUM PRIORITY 🟡

**Files in `/resources/js/pages/patient/`:**
1. `Dashboard.vue`
2. `Profile.vue`
3. (Check for additional files like `Appointments/Index.vue`, `Documents/Index.vue`, etc.)

**Required Action:**
1. Add `useI18n` to each file
2. Replace all user-facing strings with translation keys
3. Create/verify backend keys in `ui.patient_profile.*` section (already exists, may need expansion)

**Backend Keys (check existing `patient_profile` section, add if missing):**
```php
'patient' => [
    'dashboard' => [
        'title' => 'My Dashboard',
        'welcome' => 'Welcome, :name',
        'upcoming_appointments' => 'Upcoming Appointments',
        'recent_documents' => 'Recent Documents',
        'my_health' => 'My Health Information',
        // ...
    ],
    'appointments' => [
        'title' => 'My Appointments',
        'book_new' => 'Book New Appointment',
        'no_appointments' => 'No appointments scheduled',
        'upcoming' => 'Upcoming',
        'past' => 'Past Appointments',
        // ...
    ],
    // ...
],
```

---

## SYSTEMATIC COMPLETION PROCESS

### Step 1: Backend Keys First
For each module, add ALL required translation keys to all three language files before touching frontend files:

1. Open `/home/masin/phpStormProjects/online-booking-system/lang/en/ui.php`
2. Add keys to appropriate section (e.g., `ui.admin.appointments`)
3. Open `/home/masin/phpStormProjects/online-booking-system/lang/fr/ui.php`
4. Add French translations for the same keys
5. Open `/home/masin/phpStormProjects/online-booking-system/lang/de/ui.php`
6. Add German translations for the same keys

### Step 2: Frontend Updates
For each Vue file:

1. **Read the entire file** to identify ALL hardcoded strings
2. **Add `useI18n` import** if missing:
   ```typescript
   import { useI18n } from '@/composables/features/useI18n';
   const { t } = useI18n();
   ```
3. **Replace strings** one by one:
   - Direct text: `{{ t('ui.admin.module.key') }}`
   - Input placeholders: `:placeholder="t('ui.admin.module.key')"`
   - Button text: `{{ t('ui.actions.save') }}`
4. **Add helper functions** for enum translations:
   ```typescript
   const getStatusLabel = (status: string) => {
       return t(`ui.admin.module.status_${status.toLowerCase()}`);
   };
   ```

### Step 3: Verification
After completing each file:

1. Run `npm run dev` to check for TypeScript errors
2. Navigate to the page in the browser
3. Switch between EN/FR/DE to verify all strings translate
4. Check console for missing translation warnings

---

## PRIORITY ORDER RECOMMENDATION

1. **Appointments Index.vue** (Highest impact - most visible page with most hardcoded strings)
2. **Medical Records** (Complete all 4 files as a batch)
3. **Doctor Portal** (9 files - systematically complete)
4. **Patient Portal** (2-3 files - final cleanup)

---

## TEMPLATE FOR COMPLETION REPORTS

After completing each module, create a report like this:

```markdown
## Module: Appointments - COMPLETED ✅

### Backend Keys Added
- Added 25 new keys to `ui.admin.appointments` section
- Languages: EN, FR, DE all synchronized

### Frontend Files Updated
1. `/resources/js/pages/Admin/Appointments/Index.vue`
   - Added `useI18n` import
   - Replaced 52 hardcoded French strings
   - Added `getStatusLabel()` helper function
   - Verified in browser: EN/FR/DE switching works

2. `/resources/js/pages/Admin/Appointments/Create.vue`
   - Updated 4 cross-module key references
   - All strings now use `ui.admin.appointments.*` keys

### Testing Performed
- Viewed appointment list in all 3 languages
- Created new appointment - form labels translate correctly
- Status badges display in correct language
- Empty state messages work

### Issues Found
- None

### Next Module
Medical Records (4 files estimated 2 hours)
```

---

## FINAL DELIVERABLE CHECKLIST

When ALL modules are complete:

✅ All backend keys added to EN/FR/DE
✅ All Vue files have `useI18n` imported
✅ No hardcoded user-facing strings remain
✅ All pages tested in 3 languages
✅ No console warnings for missing translations
✅ Cross-module key references minimized
✅ Helper functions created for enum translations
✅ Completion report written

---

## COMMON PATTERNS TO FOLLOW

### Pattern 1: Table Headers
```vue
<th>{{ t('ui.admin.module.table_column_name') }}</th>
```

### Pattern 2: Form Labels with Required Indicator
```vue
<Label for="field">
    {{ t('ui.admin.module.field_label') }}
    <span class="text-destructive">*</span>
</Label>
```

### Pattern 3: Input Placeholders
```vue
<Input
    v-model="form.field"
    :placeholder="t('ui.admin.module.field_placeholder')"
/>
```

### Pattern 4: Status Badges with Helper Function
```typescript
const getStatusBadge = (status: string) => {
    const badges: Record<string, string> = {
        active: 'bg-green-100 text-green-800',
        // ...
    };
    return badges[status] || 'bg-gray-100';
};

const getStatusLabel = (status: string) => {
    return t(`ui.admin.module.status_${status.toLowerCase()}`);
};
```

```vue
<Badge :class="getStatusBadge(item.status)">
    {{ getStatusLabel(item.status) }}
</Badge>
```

### Pattern 5: Parameterized Translations
```vue
{{ t('ui.pagination.showing_from_to', {
    from: data.from,
    to: data.to,
    total: data.total
}) }}
```

### Pattern 6: Modal Titles and Descriptions
```vue
<DialogTitle>{{ t('ui.admin.module.modal_title') }}</DialogTitle>
<DialogDescription>{{ t('ui.admin.module.modal_description') }}</DialogDescription>
```

---

## ESTIMATED COMPLETION TIME

- **Appointments:** 3-4 hours (Index.vue is complex with 50+ strings)
- **Medical Records:** 3-4 hours (4 files)
- **Doctor Portal:** 6-8 hours (9 files)
- **Patient Portal:** 2-3 hours (2-3 files)

**Total:** 14-19 hours for complete Phase 1 i18n implementation

---

## NOTES

- **Cross-Module References:** Some files use keys from other modules (e.g., Appointments using `hospitalizations.loading`). While functional, it's better to create module-specific keys for clarity and maintainability.
- **Backend Keys Already Exist:** Many needed keys may already exist in other sections. Search first before creating duplicates.
- **Consistency is Key:** Use the same key naming pattern across all modules: `{module}.{context}_{action/label}`
- **Test Frequently:** Switch languages after every 5-10 string replacements to catch issues early

---

**END OF GUIDE**
