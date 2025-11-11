# i18n Implementation - Next Steps
**Priority Action Plan**
**Date:** November 4, 2025

---

## ✅ Completed Work

### Hospitalization Module (100% Complete)
- ✅ `pages/Admin/Hospitalizations/Index.vue`
- ✅ `pages/Admin/Hospitalizations/Show.vue`
- ✅ `pages/Admin/Hospitalizations/Create.vue`
- ✅ `pages/Admin/Hospitalizations/Edit.vue`
- ✅ `pages/Admin/Hospitalizations/Rooms.vue`

**Backend translations added:**
- ✅ `lang/en/ui.php` - `hospitalizations` section (153 lines)
- ✅ `lang/fr/ui.php` - Complete French translations
- ✅ `lang/de/ui.php` - Complete German translations

---

## 🎯 Phase 1: Next Priority Files

### Week 1A: Invoices Module (3 files, ~38 strings)

#### 1. `pages/Admin/Invoices/Index.vue` (18 strings)
**Common Patterns to Replace:**
```javascript
// Headers
"Gestion des Factures" → t('ui.admin.invoices.title')
"Gérer les factures du cabinet" → t('ui.admin.invoices.subtitle')

// Actions
"Nouvelle Facture" → t('ui.admin.invoices.create_invoice')
"Rechercher" → t('ui.actions.search')
"Filtrer" → t('ui.actions.filter')

// Status
"Brouillon" → t('ui.admin.invoices.status_draft')
"En attente" → t('ui.admin.invoices.status_pending')
"Payée" → t('ui.admin.invoices.status_paid')
"En retard" → t('ui.admin.invoices.status_overdue')
"Annulée" → t('ui.admin.invoices.status_cancelled')
```

**Backend Keys Already Available:**
```php
'admin' => [
    'invoices' => [
        'title' => 'Invoices',
        'subtitle' => 'Invoice and billing management',
        'create' => 'New Invoice',
        'create_invoice' => 'Create Invoice',
        'invoice_list' => 'Invoice List',
        'status_draft' => 'Draft',
        'status_pending' => 'Pending',
        'status_paid' => 'Paid',
        'status_overdue' => 'Overdue',
        // ... 30+ more keys available
    ],
],
```

#### 2. `pages/Admin/Invoices/Show.vue` (14 strings)
**Focus Areas:**
- Invoice header details
- Line items display
- Payment information
- Action buttons (Download PDF, Send Email, Mark as Paid)

#### 3. `pages/Admin/Invoices/Create.vue` + `Edit.vue` (11 strings combined)
**Focus Areas:**
- Form labels
- Validation messages
- Success/error messages

**Estimated Time:** 3-4 hours

---

### Week 1B: Prescriptions Module (4 files, ~50 strings)

#### 1. `pages/Admin/Prescriptions/Index.vue` (17 strings)
**Common Patterns:**
```javascript
"Gestion des Ordonnances" → t('ui.admin.prescriptions.title')
"Nouvelle Ordonnance" → t('ui.admin.prescriptions.create_prescription')
"Active" → t('ui.admin.prescriptions.status_active')
"Distribuée" → t('ui.admin.prescriptions.status_dispensed')
"Expirée" → t('ui.admin.prescriptions.status_expired')
```

**Backend Keys Available:**
```php
'admin' => [
    'prescriptions' => [
        'title' => 'Prescriptions',
        'subtitle' => 'Prescription management',
        'create_prescription' => 'Create Prescription',
        'prescription_list' => 'Prescription List',
        'status_active' => 'Active',
        'status_dispensed' => 'Dispensed',
        'status_cancelled' => 'Cancelled',
        'status_expired' => 'Expired',
        // ... 20+ more keys
    ],
],
```

#### 2. `pages/Admin/Prescriptions/Edit.vue` (13 strings)
#### 3. `pages/Admin/Prescriptions/Show.vue` (10 strings)
#### 4. `pages/Admin/Prescriptions/Create.vue` (10 strings)

**Estimated Time:** 4-5 hours

---

### Week 1C: Medical Certificates Module (4 files, ~51 strings)

#### Files to Convert:
1. `pages/Admin/MedicalCertificates/Show.vue` (15 strings)
2. `pages/Admin/MedicalCertificates/Edit.vue` (13 strings)
3. `pages/Admin/MedicalCertificates/Index.vue` (13 strings)
4. `pages/Admin/MedicalCertificates/Create.vue` (10 strings)

**Common Patterns:**
```javascript
"Certificats Médicaux" → t('ui.admin.medical_certificates.title')
"Nouveau Certificat" → t('ui.admin.medical_certificates.create_certificate')
"Arrêt de travail" → t('ui.admin.medical_certificates.type_sick_leave')
"Aptitude au travail" → t('ui.admin.medical_certificates.type_fitness_to_work')
```

**Backend Keys Available:**
```php
'admin' => [
    'medical_certificates' => [
        'title' => 'Medical Certificates',
        'create_certificate' => 'Create Certificate',
        'type_sick_leave' => 'Sick Leave',
        'type_fitness_to_work' => 'Fitness to Work',
        'type_sports' => 'Sports Certificate',
        'type_school' => 'School Certificate',
        // ... 25+ more keys
    ],
],
```

**Estimated Time:** 4-5 hours

---

## 📋 Quick Reference: Translation Patterns

### Common Replacements

#### Page Headers
```vue
<!-- Before -->
<h1>Gestion des Patients</h1>
<p>Gérer tous les patients du cabinet</p>

<!-- After -->
<h1>{{ t('ui.admin.patients.title') }}</h1>
<p>{{ t('ui.admin.patients.subtitle') }}</p>
```

#### Action Buttons
```vue
<!-- Before -->
<Button>Nouveau</Button>
<Button>Modifier</Button>
<Button>Supprimer</Button>
<Button>Enregistrer</Button>

<!-- After -->
<Button>{{ t('ui.actions.create') }}</Button>
<Button>{{ t('ui.actions.edit') }}</Button>
<Button>{{ t('ui.actions.delete') }}</Button>
<Button>{{ t('ui.actions.save') }}</Button>
```

#### Status Badges
```vue
<!-- Before -->
<Badge>En attente</Badge>
<Badge>Confirmé</Badge>
<Badge>Annulé</Badge>

<!-- After -->
<Badge>{{ t('ui.appointment_status.pending') }}</Badge>
<Badge>{{ t('ui.appointment_status.confirmed') }}</Badge>
<Badge>{{ t('ui.appointment_status.cancelled') }}</Badge>
```

#### Form Labels
```vue
<!-- Before -->
<Label>Nom</Label>
<Label>Email</Label>
<Label>Téléphone</Label>

<!-- After -->
<Label>{{ t('ui.labels.name') }}</Label>
<Label>{{ t('ui.labels.email') }}</Label>
<Label>{{ t('ui.labels.phone') }}</Label>
```

#### Confirmation Dialogs
```vue
<!-- Before -->
if (confirm('Êtes-vous sûr de vouloir supprimer ?')) {
  // delete
}

<!-- After -->
if (confirm(t('ui.messages.confirm.delete', { item: 'patient' }))) {
  // delete
}
```

#### Search/Filter Placeholders
```vue
<!-- Before -->
<Input placeholder="Rechercher par nom, email..." />

<!-- After -->
<Input :placeholder="t('ui.admin.patients.search_placeholder')" />
```

---

## 🔧 Implementation Template

For each new file, follow this structure:

```vue
<script setup lang="ts">
// 1. Import i18n composable
import { useI18n } from '@/composables/features/useI18n';

// 2. Existing imports
import { Button } from '@/components/ui/button';
// ... other imports

// 3. Initialize i18n
const { t } = useI18n();

// 4. Rest of component logic
// ...
</script>

<template>
  <AppLayout>
    <!-- Replace all French text with t() calls -->
    <h1>{{ t('ui.admin.MODULE.title') }}</h1>

    <!-- For dynamic values, use interpolation -->
    <p>{{ t('ui.messages.success.created', { item: 'invoice' }) }}</p>

    <!-- For attributes, use : binding -->
    <Input :placeholder="t('ui.actions.search')" />
  </AppLayout>
</template>
```

---

## ⚠️ Common Pitfalls to Avoid

### 1. Forgetting to Import useI18n
```javascript
// ❌ Wrong - missing import
const { t } = useI18n();  // Error: useI18n is not defined

// ✅ Correct
import { useI18n } from '@/composables/features/useI18n';
const { t } = useI18n();
```

### 2. Using Hardcoded String in Confirm Dialogs
```javascript
// ❌ Wrong
if (confirm('Êtes-vous sûr ?')) { }

// ✅ Correct
if (confirm(t('ui.messages.confirm.delete', { item: 'patient' }))) { }
```

### 3. Missing Translation Key
```javascript
// ❌ Wrong - key doesn't exist
t('ui.some.missing.key')  // Will show key as text

// ✅ Correct - check backend ui.php first
t('ui.admin.patients.title')  // Key exists in ui.php
```

### 4. Not Binding Placeholder Attributes
```vue
<!-- ❌ Wrong - Vue treats as literal string -->
<Input placeholder="t('ui.actions.search')" />

<!-- ✅ Correct - use : binding -->
<Input :placeholder="t('ui.actions.search')" />
```

---

## 📊 Progress Tracking

### Phase 1 Progress

| Module | Files | Strings | Status | Time |
|--------|-------|---------|--------|------|
| Hospitalizations | 5 | ~45 | ✅ Complete | 3h |
| Invoices | 3 | ~38 | ⬜ Todo | 4h est. |
| Prescriptions | 4 | ~50 | ⬜ Todo | 5h est. |
| Medical Certificates | 4 | ~51 | ⬜ Todo | 5h est. |
| Appointments | 2 | ~35 | ⬜ Todo | 3h est. |
| Medical Records | 3 | ~30 | ⬜ Todo | 3h est. |
| Doctor Portal | 3 | ~35 | ⬜ Todo | 3h est. |
| **Total Phase 1** | **24** | **~284** | **4% Done** | **26h est.** |

### Overall Project Progress

- **Total Files:** 124
- **Completed:** 5 (4%)
- **Remaining:** 119 (96%)
- **Total Estimated Time:** 46-62 hours
- **Time Spent:** ~3 hours
- **Time Remaining:** ~43-59 hours

---

## 🚀 Quick Start Commands

### Check for Hardcoded French Strings
```bash
# In a specific file
grep -n "Gestion\|Ajouter\|Modifier\|Patient\|Médecin" resources/js/pages/Admin/Invoices/Index.vue

# Count remaining strings
grep -o "Gestion\|Ajouter\|Modifier" resources/js/pages/Admin/Invoices/Index.vue | wc -l
```

### Test Language Switching
```bash
# Start dev server
npm run dev

# In browser console, test:
localStorage.setItem('locale', 'en');  // Switch to English
localStorage.setItem('locale', 'fr');  // Switch to French
localStorage.setItem('locale', 'de');  // Switch to German
location.reload();
```

### Verify Translation Keys Exist
```bash
# Search for a specific key in backend
grep -r "status_pending" lang/en/ui.php
grep -r "status_pending" lang/fr/ui.php
grep -r "status_pending" lang/de/ui.php
```

---

## 📚 Resources

### Documentation
- **i18n Guide:** `/I18N_GUIDE.md` (project root)
- **Full Audit Report:** `/I18N_AUDIT_REPORT_04NOV2025.md`
- **Vue i18n Docs:** https://vue-i18n.intlify.dev/

### Translation Files
- **English:** `/lang/en/ui.php` (1,679 lines)
- **French:** `/lang/fr/ui.php` (1,573 lines)
- **German:** `/lang/de/ui.php` (1,955 lines)

### Key Backend Sections
- `ui.actions` - Common actions (create, edit, delete, save, etc.)
- `ui.labels` - Form labels (name, email, phone, etc.)
- `ui.admin.patients` - Patient management
- `ui.admin.doctors` - Doctor management
- `ui.admin.appointments` - Appointments
- `ui.admin.invoices` - Invoices
- `ui.admin.prescriptions` - Prescriptions
- `ui.admin.medical_certificates` - Medical certificates
- `ui.admin.medical_records` - Medical records
- `ui.messages.success` - Success messages
- `ui.messages.error` - Error messages
- `ui.messages.confirm` - Confirmation dialogs

---

## 🎯 Success Criteria for Each Module

Before marking a module as complete, verify:

- [ ] All user-facing text uses `t()` function
- [ ] No hardcoded French strings visible in UI
- [ ] All three languages (EN/FR/DE) display correctly
- [ ] No console errors about missing translation keys
- [ ] Placeholders and attributes use `:placeholder` binding
- [ ] Confirmation dialogs are translated
- [ ] Form validation messages are translated
- [ ] Success/error toasts are translated
- [ ] Modal/dialog titles and descriptions are translated
- [ ] Button labels are translated
- [ ] Status badges are translated
- [ ] Table headers and empty states are translated

---

## 💡 Tips for Efficiency

1. **Use Find & Replace:**
   - Search: `>Gestion des Patients<`
   - Replace: `>{{ t('ui.admin.patients.title') }}<`

2. **Check Backend First:**
   - Before adding new keys, search existing `ui.php` file
   - Most common phrases already have keys

3. **Group Similar Changes:**
   - Do all status badges at once
   - Do all button labels together
   - Do all form labels in one pass

4. **Test Incrementally:**
   - Save and test after each section
   - Don't wait until the end to test language switching

5. **Use IDE Features:**
   - VS Code: Multi-cursor editing (Alt+Click)
   - Find in Files (Ctrl+Shift+F) to locate similar patterns
   - Regex replace for repetitive patterns

---

## 📅 Recommended Schedule

### Week 1 (12 hours)
- **Monday:** Invoices module (4h)
- **Wednesday:** Prescriptions module (5h)
- **Friday:** Medical Certificates module (3h)

### Week 2 (14 hours)
- **Monday:** Appointments module (3h)
- **Tuesday:** Medical Records module (3h)
- **Thursday:** Doctor Portal (3h)
- **Friday:** Complete partial i18n files (5h)

### Week 3+ (Continue with medium priority)
- Admin configuration pages
- External interfaces
- Staff management
- Low priority pages

---

**Last Updated:** November 4, 2025 22:50 UTC
**Next Review:** After completing Invoices, Prescriptions, and Medical Certificates modules
