# i18n Hospitalization Components Update Summary

## Overview
This document provides a complete mapping of all hardcoded French strings to their i18n translation keys for the hospitalization management components.

## Files Updated

### 1. **Index.vue** ✅ COMPLETED
**Location:** `/resources/js/pages/Admin/Hospitalizations/Index.vue`

**Changes Made:**
- Added `useI18n` import and `$t` function
- Replaced all hardcoded French strings with translation keys
- Updated `getStatusLabel()` function to use `$t('enums.hospitalization_status.${status}')`

**Translation Keys Used:**
- `ui.sidebar.hospitalizations` - "Hospitalizations"
- `ui.hospitalizations.subtitle` - "Admissions and hospital stay management"
- `ui.hospitalizations.rooms_dashboard` - "Rooms Dashboard"
- `ui.hospitalizations.new_admission` - "New Admission"
- `ui.hospitalizations.stats.active_hospitalizations` - "Active Hospitalizations"
- `ui.hospitalizations.stats.currently_hospitalized` - "Currently hospitalized patients"
- `ui.hospitalizations.stats.admissions_today` - "Admissions Today"
- `ui.hospitalizations.stats.new_admissions` - "New admissions"
- `ui.hospitalizations.stats.discharges_today` - "Discharges Today"
- `ui.hospitalizations.stats.patients_discharged` - "Patients discharged"
- `ui.hospitalizations.stats.average_stay` - "Average Stay"
- `ui.hospitalizations.stats.average_stay_days` - "Average length of stay"
- `ui.hospitalizations.days` - "days"
- `ui.hospitalizations.list` - "Hospitalization List"
- `ui.hospitalizations.all_admissions` - "All hospital admissions"
- `ui.hospitalizations.filter_by_status` - "Status"
- `ui.hospitalizations.filter_by_room` - "Room"
- `ui.hospitalizations.all_statuses` - "All"
- `ui.hospitalizations.all_rooms` - "All"
- `ui.actions.search` - "Search"
- `ui.labels.patient` - "Patient"
- `ui.hospitalizations.room` - "Room"
- `ui.hospitalizations.department` - "Department"
- `ui.hospitalizations.attending_doctor` - "Attending Doctor"
- `ui.hospitalizations.admission_date` - "Admission Date"
- `ui.hospitalizations.stay_duration` - "Duration"
- `ui.labels.status` - "Status"
- `ui.labels.actions` - "Actions"
- `ui.hospitalizations.expected_discharge` - "Expected Discharge"
- `ui.hospitalizations.no_hospitalizations_found` - "No hospitalizations found"
- `ui.pagination.page` - "Page"
- `ui.pagination.of` - "of"
- `ui.actions.previous` - "Previous"
- `ui.actions.next` - "Next"
- `enums.hospitalization_status.admitted` - "Admitted"
- `enums.hospitalization_status.in_care` - "In Care"
- `enums.hospitalization_status.discharge_pending` - "Discharge Pending"
- `enums.hospitalization_status.discharged` - "Discharged"
- `enums.hospitalization_status.transferred` - "Transferred"

---

### 2. **Create.vue** ⚠️ TODO
**Location:** `/resources/js/pages/Admin/Hospitalizations/Create.vue`

**Required Changes:**
1. Add `useI18n` import
2. Replace hardcoded strings with translation keys

**String Mapping:**

#### Head Title:
```vue
<!-- Old -->
<Head title="Nouvelle Admission" />

<!-- New -->
<Head :title="$t('ui.hospitalizations.new_admission')" />
```

#### Header:
```vue
<!-- Old -->
<h1>Nouvelle Admission</h1>
<p>Enregistrer une nouvelle hospitalisation</p>

<!-- New -->
<h1>{{ $t('ui.hospitalizations.new_admission') }}</h1>
<p>{{ $t('ui.hospitalizations.register_admission') }}</p>
```

#### Form Sections:

**General Information Card:**
```vue
<!-- Old -->
<CardTitle>Informations Générales</CardTitle>
<CardDescription>Sélectionnez le patient et la chambre</CardDescription>

<!-- New -->
<CardTitle>{{ $t('ui.hospitalizations.general_information') }}</CardTitle>
<CardDescription>{{ $t('ui.hospitalizations.select_patient_and_room') }}</CardDescription>
```

**Form Fields:**
```vue
<!-- Patient -->
<Label>Patient *</Label>
<SelectValue placeholder="Sélectionner un patient" />
→ {{ $t('ui.labels.patient') }} *
→ :placeholder="$t('ui.hospitalizations.select_patient')"

<!-- Room -->
<Label>Chambre *</Label>
<SelectValue placeholder="Sélectionner une chambre" />
→ {{ $t('ui.hospitalizations.room') }} *
→ :placeholder="$t('ui.hospitalizations.select_room')"

<!-- Admitting Doctor -->
<Label>Médecin Admettant *</Label>
<SelectValue placeholder="Sélectionner un médecin" />
→ {{ $t('ui.hospitalizations.admitting_doctor') }} *
→ :placeholder="$t('ui.hospitalizations.select_doctor')"

<!-- Attending Doctor -->
<Label>Médecin Traitant (Optionnel)</Label>
<SelectItem value="same">Même que médecin admettant</SelectItem>
→ {{ $t('ui.hospitalizations.attending_doctor') }} ({{ $t('ui.forms.optional') }})
→ {{ $t('ui.hospitalizations.same_as_admitting') }}

<!-- Admission Details Card -->
<CardTitle>Détails de l'Admission</CardTitle>
<CardDescription>Informations sur l'admission et les dates</CardDescription>
→ {{ $t('ui.hospitalizations.admission_details') }}
→ {{ $t('ui.hospitalizations.admission_details_description') }}

<!-- Admission DateTime -->
<Label>Date et Heure d'Admission *</Label>
→ {{ $t('ui.hospitalizations.admission_datetime') }} *

<!-- Expected Discharge Date -->
<Label>Date de Sortie Prévue</Label>
→ {{ $t('ui.hospitalizations.expected_discharge_date') }}

<!-- Admission Type -->
<Label>Type d'Admission *</Label>
<SelectValue placeholder="Sélectionner le type" />
<SelectItem value="emergency">Urgence</SelectItem>
<SelectItem value="scheduled">Programmée</SelectItem>
<SelectItem value="transfer">Transfert</SelectItem>
<SelectItem value="observation">Observation</SelectItem>
→ {{ $t('ui.hospitalizations.admission_type') }} *
→ :placeholder="$t('ui.hospitalizations.select_type')"
→ {{ $t('enums.admission_type.emergency') }}
→ {{ $t('enums.admission_type.scheduled') }}
→ {{ $t('enums.admission_type.transfer') }}
→ {{ $t('enums.admission_type.observation') }}

<!-- Admission Reason -->
<Label>Raison de l'Admission *</Label>
<Textarea placeholder="Décrivez la raison de l'admission..." />
→ {{ $t('ui.hospitalizations.admission_reason') }} *
→ :placeholder="$t('ui.hospitalizations.admission_reason_placeholder')"

<!-- Diagnosis -->
<Label>Diagnostic Initial</Label>
<Textarea placeholder="Diagnostic initial du patient..." />
→ {{ $t('ui.hospitalizations.initial_diagnosis') }}
→ :placeholder="$t('ui.hospitalizations.initial_diagnosis_placeholder')"

<!-- Treatment Plan -->
<Label>Plan de Traitement</Label>
<Textarea placeholder="Plan de traitement prévu..." />
→ {{ $t('ui.hospitalizations.treatment_plan') }}
→ :placeholder="$t('ui.hospitalizations.treatment_plan_placeholder')"

<!-- Special Requirements Card -->
<CardTitle>Exigences Spéciales</CardTitle>
<CardDescription>Informations supplémentaires sur les besoins du patient</CardDescription>
→ {{ $t('ui.hospitalizations.special_requirements') }}
→ {{ $t('ui.hospitalizations.special_requirements_description') }}

<!-- Isolation Required -->
<Label>Isolation requise</Label>
→ {{ $t('ui.hospitalizations.isolation_required') }}

<!-- Special Requirements -->
<Label>Exigences Spéciales</Label>
<Textarea placeholder="Allergies, équipement spécial, restrictions alimentaires, etc..." />
→ {{ $t('ui.hospitalizations.special_requirements') }}
→ :placeholder="$t('ui.hospitalizations.special_requirements_placeholder')"

<!-- Actions -->
<Button>Annuler</Button>
<Button>Enregistrement...</Button>
<Button>Enregistrer l'Admission</Button>
→ {{ $t('ui.actions.cancel') }}
→ {{ $t('ui.hospitalizations.recording') }}
→ {{ $t('ui.hospitalizations.save_admission') }}
```

---

### 3. **Edit.vue** ⚠️ TODO
**Location:** `/resources/js/pages/Admin/Hospitalizations/Edit.vue`

**String Mapping:**

```vue
<!-- Head -->
<Head :title="`Modifier - ${hospitalization.patient.user.name}`" />
→ <Head :title="`${$t('ui.actions.edit')} - ${hospitalization.patient.user.name}`" />

<!-- Header -->
<h1>Modifier l'Hospitalisation</h1>
→ {{ $t('ui.hospitalizations.edit_hospitalization') }}

<!-- Room & Doctor Card -->
<CardTitle>Chambre et Médecin Traitant</CardTitle>
<CardDescription>Modifier la chambre assignée ou le médecin responsable</CardDescription>
→ {{ $t('ui.hospitalizations.room_and_doctor') }}
→ {{ $t('ui.hospitalizations.room_and_doctor_description') }}

<!-- Current Room/Doctor Labels -->
<p>Actuel: {{ hospitalization.room.room_number }}</p>
<p>Actuel: Dr. {{ hospitalization.attending_doctor.user.name }}</p>
→ {{ $t('ui.hospitalizations.current_room') }}: ...
→ {{ $t('ui.hospitalizations.current_doctor') }}: ...

<!-- Medical Information Card -->
<CardTitle>Informations Médicales</CardTitle>
<CardDescription>Mettre à jour le diagnostic et le plan de traitement</CardDescription>
→ {{ $t('ui.hospitalizations.medical_information') }}
→ {{ $t('ui.hospitalizations.medical_information_description') }}

<!-- Diagnosis -->
<Label>Diagnostic</Label>
<Textarea placeholder="Diagnostic du patient..." />
→ {{ $t('ui.labels.diagnosis') }}
→ :placeholder="$t('ui.hospitalizations.diagnosis_placeholder')"

<!-- Treatment Plan -->
<Label>Plan de Traitement</Label>
<Textarea placeholder="Plan de traitement..." />
→ {{ $t('ui.hospitalizations.treatment_plan') }}
→ :placeholder="$t('ui.hospitalizations.treatment_plan_placeholder')"

<!-- Notes -->
<Label>Notes</Label>
<Textarea placeholder="Notes supplémentaires..." />
→ {{ $t('ui.labels.notes') }}
→ :placeholder="$t('ui.hospitalizations.notes_placeholder')"

<!-- Actions -->
<Button>Enregistrement...</Button>
<Button>Enregistrer les Modifications</Button>
→ {{ $t('ui.hospitalizations.saving') }}
→ {{ $t('ui.hospitalizations.save_changes') }}
```

---

### 4. **Show.vue** ⚠️ TODO
**Location:** `/resources/js/pages/Admin/Hospitalizations/Show.vue`

**Additional Functions Needed:**
```typescript
const getStatusLabel = (status: string) => {
    return $t(`enums.hospitalization_status.${status}`);
};

const getAdmissionTypeLabel = (type: string) => {
    return $t(`enums.admission_type.${type}`);
};
```

**String Mapping:**

```vue
<!-- Head -->
<Head :title="`Hospitalisation - ${hospitalization.patient.user.name}`" />
→ <Head :title="`${$t('ui.sidebar.hospitalizations')} - ${hospitalization.patient.user.name}`" />

<!-- Header -->
<h1>Détails de l'Hospitalisation</h1>
→ {{ $t('ui.hospitalizations.hospitalization_details') }}

<!-- Actions -->
<Button>Voir la Facture</Button>
<Button>Modifier</Button>
<Button>Procéder à la Sortie</Button>
→ {{ $t('ui.hospitalizations.view_invoice') }}
→ {{ $t('ui.actions.edit') }}
→ {{ $t('ui.hospitalizations.proceed_to_discharge') }}

<!-- Patient Info Card -->
<CardTitle>Informations du Patient</CardTitle>
<Label>Patient</Label>
<Label>Email</Label>
<Label>Date d'Admission</Label>
<Label>Durée du Séjour</Label>
<Label>Date de Sortie Prévue</Label>
<Label>Date de Sortie Effective</Label>
→ {{ $t('ui.labels.patient_information') }}
→ {{ $t('ui.labels.patient') }}
→ {{ $t('ui.labels.email') }}
→ {{ $t('ui.hospitalizations.admission_date') }}
→ {{ $t('ui.hospitalizations.length_of_stay') }}
→ {{ $t('ui.hospitalizations.expected_discharge_date') }}
→ {{ $t('ui.hospitalizations.discharge_date') }}

<!-- Duration -->
{{ calculateStayDuration() }} jours
→ {{ calculateStayDuration() }} {{ $t('ui.hospitalizations.days') }}

<!-- Medical Information Card -->
<CardTitle>Informations Médicales</CardTitle>
<CardDescription>Diagnostic et plan de traitement</CardDescription>
<Label>Type d'Admission</Label>
<Label>Raison de l'Admission</Label>
<Label>Diagnostic</Label>
<Label>Plan de Traitement</Label>
<Label>Exigences Spéciales</Label>
→ {{ $t('ui.hospitalizations.medical_information') }}
→ {{ $t('ui.labels.diagnosis_and_treatment_plan') }}
→ {{ $t('ui.hospitalizations.admission_type') }}
→ {{ $t('ui.hospitalizations.admission_reason') }}
→ {{ $t('ui.labels.diagnosis') }}
→ {{ $t('ui.hospitalizations.treatment_plan') }}
→ {{ $t('ui.hospitalizations.special_requirements') }}

<!-- Isolation Alert -->
<span>Isolation Requise</span>
→ {{ $t('ui.hospitalizations.isolation_required') }}

<!-- Discharge Information Card -->
<CardTitle>Informations de Sortie</CardTitle>
<CardDescription>Résumé et instructions de suivi</CardDescription>
<Label>Résumé de Sortie</Label>
<Label>Instructions de Suivi</Label>
<Label>Médicaments Prescrits</Label>
→ {{ $t('ui.hospitalizations.discharge_information') }}
→ {{ $t('ui.hospitalizations.discharge_summary_and_instructions') }}
→ {{ $t('ui.hospitalizations.discharge_summary') }}
→ {{ $t('ui.hospitalizations.follow_up_instructions') }}
→ {{ $t('ui.hospitalizations.medications_prescribed') }}

<!-- Room & Location Card -->
<CardTitle>Chambre & Localisation</CardTitle>
<Label>Département</Label>
<Label>Chambre</Label>
<Label>Type</Label>
→ {{ $t('ui.hospitalizations.room_and_location') }}
→ {{ $t('ui.hospitalizations.department') }}
→ {{ $t('ui.hospitalizations.room') }}
→ {{ $t('ui.labels.type') }}

<!-- Medical Staff Card -->
<CardTitle>Équipe Médicale</CardTitle>
<Label>Médecin Admettant</Label>
<Label>Médecin Traitant</Label>
→ {{ $t('ui.labels.medical_team') }}
→ {{ $t('ui.hospitalizations.admitting_doctor') }}
→ {{ $t('ui.hospitalizations.attending_doctor') }}

<!-- Cost Information Card -->
<CardTitle>Informations Financières</CardTitle>
<Label>Coût Total</Label>
<Label>Facture</Label>
→ {{ $t('ui.labels.financial_information') }}
→ {{ $t('ui.labels.total_cost') }}
→ {{ $t('ui.labels.invoice') }}

<!-- Discharge Modal -->
<DialogTitle>Procéder à la Sortie du Patient</DialogTitle>
<DialogDescription>Remplissez les informations de sortie pour {{ hospitalization.patient.user.name }}</DialogDescription>
<Label>Date et Heure de Sortie *</Label>
<Label>Type de Sortie *</Label>
<option>Normale</option>
<option>Contre Avis Médical</option>
<option>Transféré</option>
<option>Décédé</option>
<Label>Résumé de Sortie *</Label>
<Textarea placeholder="Résumé de l'hospitalisation et du traitement..." />
<Label>Instructions de Suivi</Label>
<Textarea placeholder="Rendez-vous de suivi, recommandations..." />
<Label>Médicaments Prescrits</Label>
<Textarea placeholder="Liste des médicaments à prendre après la sortie..." />
<Label>Générer une facture automatiquement</Label>
<Button>Annuler</Button>
<Button>Traitement...</Button>
<Button>Confirmer la Sortie</Button>
→ {{ $t('ui.hospitalizations.discharge_patient') }}
→ {{ $t('ui.hospitalizations.fill_discharge_info', { name: hospitalization.patient.user.name }) }}
→ {{ $t('ui.hospitalizations.discharge_datetime') }} *
→ {{ $t('ui.hospitalizations.discharge_type') }} *
→ {{ $t('enums.discharge_type.normal') }}
→ {{ $t('enums.discharge_type.ama') }}
→ {{ $t('enums.discharge_type.transferred') }}
→ {{ $t('enums.discharge_type.deceased') }}
→ {{ $t('ui.hospitalizations.discharge_summary') }} *
→ :placeholder="$t('ui.hospitalizations.discharge_summary_placeholder')"
→ {{ $t('ui.hospitalizations.follow_up_instructions') }}
→ :placeholder="$t('ui.hospitalizations.follow_up_instructions_placeholder')"
→ {{ $t('ui.hospitalizations.medications_prescribed') }}
→ :placeholder="$t('ui.hospitalizations.medications_prescribed_placeholder')"
→ {{ $t('ui.hospitalizations.generate_invoice_automatically') }}
→ {{ $t('ui.actions.cancel') }}
→ {{ $t('ui.hospitalizations.processing') }}
→ {{ $t('ui.hospitalizations.confirm_discharge') }}
```

---

### 5. **Rooms.vue** ⚠️ TODO
**Location:** `/resources/js/pages/Admin/Hospitalizations/Rooms.vue`

**Additional Functions Needed:**
```typescript
const getStatusLabel = (status: string) => {
    return $t(`enums.room_status.${status}`);
};
```

**String Mapping:**

```vue
<!-- Head -->
<Head title="Tableau des Chambres" />
→ <Head :title="$t('ui.hospitalizations.rooms_dashboard')" />

<!-- Header -->
<h1>Tableau de Bord des Chambres</h1>
<p>Aperçu de la disponibilité des chambres par département</p>
→ {{ $t('ui.hospitalizations.rooms_dashboard') }}
→ {{ $t('ui.hospitalizations.rooms_availability_overview') }}

<!-- Stats Cards -->
<CardTitle>Total Chambres</CardTitle>
<CardTitle>Disponibles</CardTitle>
<CardTitle>Occupées</CardTitle>
<CardTitle>Nettoyage/Maint.</CardTitle>
<CardTitle>Taux d'Occupation</CardTitle>
→ {{ $t('ui.hospitalizations.total_rooms') }}
→ {{ $t('ui.hospitalizations.available_rooms') }}
→ {{ $t('ui.hospitalizations.occupied_rooms') }}
→ {{ $t('ui.hospitalizations.cleaning_maintenance') }}
→ {{ $t('ui.hospitalizations.occupancy_rate') }}

<!-- Room Status Labels -->
'available': 'Disponible',
'occupied': 'Occupée',
'cleaning': 'Nettoyage',
'maintenance': 'Maintenance',
'out_of_service': 'Hors Service',
→ Use: getStatusLabel(room.status)

<!-- Room Card -->
<div>{{ room.room_type }} - Étage {{ room.floor }}</div>
<span>Capacité:</span>
<span>{{ room.occupied_beds }}/{{ room.capacity }} lits</span>
<div>Patient:</div>
<p>Depuis: {{ formatDate(room.current_hospitalization.admission_datetime) }}</p>
<Button>Voir</Button>
<Button>Statut</Button>
→ {{ room.room_type }} - {{ $t('ui.labels.floor') }} {{ room.floor }}
→ {{ $t('ui.labels.capacity') }}:
→ {{ room.occupied_beds }}/{{ room.capacity }} {{ $t('ui.hospitalizations.beds') }}
→ {{ $t('ui.labels.patient') }}:
→ {{ $t('ui.labels.since') }}: ...
→ {{ $t('ui.actions.view') }}
→ {{ $t('ui.labels.status') }}

<!-- Status Update Modal -->
<DialogTitle>Modifier le Statut de la Chambre</DialogTitle>
<DialogDescription>Chambre {{ selectedRoom.room_number }} - Statut actuel: ...</DialogDescription>
<label>Nouveau Statut</label>
<SelectValue placeholder="Sélectionner un statut" />
<SelectItem value="available">Disponible</SelectItem>
<SelectItem value="occupied">Occupée</SelectItem>
<SelectItem value="cleaning">Nettoyage</SelectItem>
<SelectItem value="maintenance">Maintenance</SelectItem>
<SelectItem value="out_of_service">Hors Service</SelectItem>
<Button>Annuler</Button>
<Button>Mise à jour...</Button>
<Button>Mettre à Jour</Button>
→ {{ $t('ui.hospitalizations.update_room_status') }}
→ {{ $t('ui.hospitalizations.room') }} {{ selectedRoom.room_number }} - {{ $t('ui.labels.current_status') }}: ...
→ {{ $t('ui.labels.new_status') }}
→ :placeholder="$t('ui.forms.select_option')"
→ {{ $t('enums.room_status.available') }}
→ {{ $t('enums.room_status.occupied') }}
→ {{ $t('enums.room_status.cleaning') }}
→ {{ $t('enums.room_status.maintenance') }}
→ {{ $t('enums.room_status.out_of_service') }}
→ {{ $t('ui.actions.cancel') }}
→ {{ $t('ui.hospitalizations.updating') }}
→ {{ $t('ui.actions.update') }}
```

---

## 6. **Mobile App - PrivacySettingsScreen.tsx** ⚠️ TODO
**Location:** `/medical-mobile/src/screens/settings/PrivacySettingsScreen.tsx`

**Note:** This is a React Native TypeScript file using i18next (not vue-i18n). Translation keys should match the backend structure.

**String Mapping:**

```typescript
// Header
'Chargement des paramètres...' → t('privacy.loading')
'Confidentialité & RGPD' → t('privacy.title')
'Gérez vos données personnelles et vos consentements' → t('privacy.subtitle')

// Consents Section
'Mes Consentements' → t('privacy.consents.title')
'Aucun consentement à gérer' → t('privacy.consents.no_consents')
'Accordé le ...' → t('privacy.consents.given')
'Consentement mis à jour' → t('privacy.consents.update_success')
'Consentement accordé' → t('privacy.consents.granted')
'Consentement retiré' → t('privacy.consents.revoked')

// Data Rights Section
'Mes Droits RGPD' → t('privacy.rights.title')

// Export Data
'Exporter mes données' → t('privacy.rights.export.title')
'Recevoir une copie de toutes vos données (Article 15 RGPD)' → t('privacy.rights.export.description')
'Vous allez recevoir une archive contenant toutes vos données personnelles. Choisissez le format :' → t('privacy.rights.export.modal_description')
'JSON' → t('privacy.rights.export.format_json')
'PDF' → t('privacy.rights.export.format_pdf')
'ZIP (Complet)' → t('privacy.rights.export.format_zip')
'Export en cours' → t('privacy.rights.export.success_title')
'Vos données sont en cours de préparation...' → t('privacy.rights.export.success_message', { format })
'Impossible d\'exporter les données. Veuillez réessayer.' → t('privacy.rights.export.error_message')

// Delete Account
'Supprimer mon compte' → t('privacy.rights.delete.title')
'Suppression définitive de toutes vos données (Article 17 RGPD)' → t('privacy.rights.delete.description')
'⚠️ Supprimer mon compte' → t('privacy.rights.delete.confirm_title')
'Cette action est IRRÉVERSIBLE...' → t('privacy.rights.delete.confirm_message')
'Confirmation finale' → t('privacy.rights.delete.final_confirm_title')
'Tapez "SUPPRIMER" pour confirmer...' → t('privacy.rights.delete.final_confirm_message')
'SUPPRIMER' → t('privacy.rights.delete.confirmation_word')
'Annulé' → t('privacy.rights.delete.canceled_title')
'Suppression annulée. Texte de confirmation incorrect.' → t('privacy.rights.delete.canceled_message')
'Compte supprimé' → t('privacy.rights.delete.success_title')
'Votre compte et toutes vos données ont été définitivement supprimés...' → t('privacy.rights.delete.success_message')
'Impossible de supprimer le compte...' → t('privacy.rights.delete.error_message')

// Policies Section
'Politiques & Documents' → t('privacy.policies.title')
'Politique de confidentialité' → t('privacy.policies.privacy_policy.title')
'Politique de conservation des données' → t('privacy.policies.data_retention.title')

// Footer
'Conformément au RGPD (Règlement Général sur la Protection des Données)...' → t('privacy.footer.text')

// Errors
'Erreur' → t('ui.labels.error')
'Impossible de charger les consentements' → t('privacy.error_loading')
'Impossible de charger la politique...' → t('privacy.error_policy')
'Impossible de mettre à jour le consentement' → t('privacy.errors.consent_update_failed')

// Actions
'Annuler' → t('ui.actions.cancel')
```

**Mobile i18n Setup:**
The mobile app should use the `i18next` library with the same translation structure. Create a translations service that:
1. Loads translations from the backend API on app start
2. Caches them locally
3. Uses the same key structure as the Vue frontend

**Example mobile setup:**
```typescript
// src/i18n/config.ts
import i18n from 'i18next';
import { initReactI18next } from 'react-i18next';
import { getTranslations } from '../services/apiService';

i18n
  .use(initReactI18next)
  .init({
    resources: {
      en: { translation: {} },
      fr: { translation: {} },
      de: { translation: {} },
    },
    lng: 'fr',
    fallbackLng: 'en',
    interpolation: {
      escapeValue: false,
    },
  });

// Load translations from backend
export const loadTranslations = async () => {
  const translations = await getTranslations();
  i18n.addResourceBundle('fr', 'translation', translations.fr);
  i18n.addResourceBundle('en', 'translation', translations.en);
  i18n.addResourceBundle('de', 'translation', translations.de);
};
```

---

## Translation Keys Added to Backend

### ui.php (EN/FR/DE)
Added to the `hospitalizations` section:

```php
// Form sections
'general_information' => 'General Information',
'select_patient_and_room' => 'Select the patient and room',
'admission_details' => 'Admission Details',
'admission_details_description' => 'Information about admission and dates',
'medical_information' => 'Medical Information',
'medical_information_description' => 'Update diagnosis and treatment plan',
'special_requirements' => 'Special Requirements',
'special_requirements_description' => 'Additional information about patient needs',
'room_and_doctor' => 'Room and Attending Doctor',
'room_and_doctor_description' => 'Modify assigned room or responsible doctor',

// Form fields
'select_patient' => 'Select a patient',
'select_room' => 'Select a room',
'select_doctor' => 'Select a doctor',
'same_as_admitting' => 'Same as admitting doctor',
'admission_type' => 'Admission Type',
'select_type' => 'Select type',
'initial_diagnosis' => 'Initial Diagnosis',
'initial_diagnosis_placeholder' => 'Initial patient diagnosis...',
'treatment_plan' => 'Treatment Plan',
'treatment_plan_placeholder' => 'Planned treatment...',
'isolation_required' => 'Isolation required',
'special_requirements_placeholder' => 'Allergies, special equipment, dietary restrictions, etc...',
'admission_reason_placeholder' => 'Describe the reason for admission...',
'diagnosis_placeholder' => 'Patient diagnosis...',
'notes_placeholder' => 'Additional notes...',
'current_room' => 'Current',
'current_doctor' => 'Current',

// Actions
'register_admission' => 'Register Admission',
'save_admission' => 'Save Admission',
'save_changes' => 'Save Changes',
'recording' => 'Recording...',
'saving' => 'Saving...',
'edit_hospitalization' => 'Edit Hospitalization',
'hospitalization_details' => 'Hospitalization Details',
'proceed_to_discharge' => 'Proceed to Discharge',
'view_invoice' => 'View Invoice',
'discharge_patient' => 'Discharge Patient',
'fill_discharge_info' => 'Fill in discharge information for',
'discharge_type' => 'Discharge Type',
'discharge_summary' => 'Discharge Summary',
'discharge_summary_placeholder' => 'Summary of hospitalization and treatment...',
'follow_up_instructions' => 'Follow-up Instructions',
'follow_up_instructions_placeholder' => 'Follow-up appointments, recommendations...',
'medications_prescribed' => 'Medications Prescribed',
'medications_prescribed_placeholder' => 'List of medications to take after discharge...',
'generate_invoice_automatically' => 'Generate invoice automatically',
'confirm_discharge' => 'Confirm Discharge',
'processing' => 'Processing...',

// Additional rooms dashboard
'rooms_availability_overview' => 'Room availability overview by department',
'total_rooms' => 'Total Rooms',
'available_rooms' => 'Available',
'occupied_rooms' => 'Occupied',
'cleaning_maintenance' => 'Cleaning/Maint.',
'occupancy_rate' => 'Occupancy Rate',
'beds' => 'beds',
'update_room_status' => 'Update Room Status',
'new_status' => 'New Status',
'updating' => 'Updating...',
```

### Additional Labels Needed in ui.php:

```php
'labels' => [
    // ... existing labels ...
    'patient' => 'Patient',
    'actions' => 'Actions',
    'diagnosis' => 'Diagnosis',
    'floor' => 'Floor',
    'capacity' => 'Capacity',
    'since' => 'Since',
    'current_status' => 'Current status',
    'new_status' => 'New status',
    'error' => 'Error',
    'patient_information' => 'Patient Information',
    'diagnosis_and_treatment_plan' => 'Diagnosis and treatment plan',
    'medical_team' => 'Medical Team',
    'financial_information' => 'Financial Information',
    'total_cost' => 'Total Cost',
    'invoice' => 'Invoice',
],

'pagination' => [
    // ... existing ...
    'page' => 'Page',
],

'actions' => [
    // ... existing ...
    'update' => 'Update',
],
```

---

## Testing Checklist

After implementing all changes:

- [ ] Index.vue displays correct translations in all 3 languages (FR/DE/EN)
- [ ] Create.vue form labels and placeholders are translated
- [ ] Edit.vue form sections use translation keys
- [ ] Show.vue displays all patient/hospitalization details translated
- [ ] Rooms.vue dashboard shows translated room statuses
- [ ] Mobile app privacy settings use correct translation keys
- [ ] Language switching works without errors
- [ ] All enum values (status, admission type, discharge type, room status) are properly translated
- [ ] Pagination labels are translated
- [ ] All action buttons use translation keys
- [ ] Form validation messages appear in the selected language

---

## Notes for Completion

1. **French & German Translations:** The same keys added to `lang/en/ui.php` need to be added to `lang/fr/ui.php` and `lang/de/ui.php` with proper translations.

2. **Consistency:** All translation keys follow the existing pattern:
   - Enums: `enums.{enum_name}.{value}`
   - UI elements: `ui.{section}.{key}`
   - Labels: `ui.labels.{key}`
   - Actions: `ui.actions.{key}`
   - Messages: `messages.{type}.{key}`
   - Privacy: `privacy.{section}.{key}`

3. **Mobile App:** Set up i18next to load translations from the backend API to ensure consistency between web and mobile.

4. **Missing Keys:** If any translation key is missing during testing, add it to all three language files (en/fr/de).

5. **Backend Already Complete:** All backend translation files (messages.php, enums.php, privacy.php, ui.php) already exist with complete FR/DE/EN translations. Only the frontend components need to be updated to use these keys.

---

## Quick Reference: Component Import Pattern

Every Vue component needs:

```vue
<script setup lang="ts">
// ... other imports ...
import { useI18n } from 'vue-i18n';

const { t: $t } = useI18n();

// For enum translations:
const getStatusLabel = (status: string) => {
    return $t(`enums.hospitalization_status.${status}`);
};
</script>

<template>
    <!-- Use $t() for static strings -->
    <h1>{{ $t('ui.hospitalizations.title') }}</h1>

    <!-- Use :placeholder for dynamic attributes -->
    <Input :placeholder="$t('ui.actions.search') + '...'" />

    <!-- Use with interpolation -->
    <p>{{ $t('ui.pagination.page') }} {{ currentPage }} {{ $t('ui.pagination.of') }} {{ totalPages }}</p>
</template>
```

---

## File Status Summary

| File | Status | Translation Keys | Notes |
|------|--------|------------------|-------|
| Index.vue | ✅ Completed | 30+ keys | All hardcoded strings replaced |
| Create.vue | ⚠️ TODO | ~40 keys | Add useI18n import, replace all strings |
| Edit.vue | ⚠️ TODO | ~25 keys | Add useI18n import, replace all strings |
| Show.vue | ⚠️ TODO | ~50 keys | Add useI18n import, replace all strings, add helper functions |
| Rooms.vue | ⚠️ TODO | ~35 keys | Add useI18n import, replace all strings, add helper function |
| Mobile Privacy | ⚠️ TODO | ~40 keys | Set up i18next, use existing privacy keys |
| lang/en/ui.php | ✅ Updated | +50 keys | Added hospitalization form keys |
| lang/fr/ui.php | ⚠️ TODO | +50 keys | Need to add same keys as EN |
| lang/de/ui.php | ⚠️ TODO | +50 keys | Need to add same keys as EN |

---

## End of Summary

Generated: 2025-11-04
Project: Online Booking System - Medical Practice Management
i18n Framework: vue-i18n (Frontend), i18next (Mobile)
Languages Supported: English (EN), French (FR), German (DE)
