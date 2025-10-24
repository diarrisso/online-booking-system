# Translation Quick Reference for Remaining Files

This guide will help you quickly complete the refactoring of the remaining 8 Blade templates.

---

## Common Replacements (Copy-Paste Ready)

### HTML lang Attribute
```php
<!-- BEFORE -->
<html lang="fr">

<!-- AFTER -->
<html lang="{{ app()->getLocale() }}">
```

### Title Tags
```php
<!-- BEFORE -->
<title>Historique Médical - {{ $patient->user->name }}</title>

<!-- AFTER -->
<title>{{ __('pdfs.patient_history.title') }} - {{ $patient->user->name }}</title>
```

### Clinic/App Information
```php
<!-- BEFORE -->
<h1>Cabinet Médical</h1>
<p>Adresse du cabinet</p>
<p>Tél: 01 23 45 67 89</p>
<p>Email: contact@cabinet.fr</p>

<!-- AFTER -->
<h1>{{ config('app.name', __('pdfs.footer.clinic_name')) }}</h1>
<p>{{ config('app.address', __('pdfs.footer.address')) }}</p>
<p>{{ __('pdfs.footer.phone') }}: {{ config('app.phone', '') }}</p>
<p>{{ __('pdfs.footer.email') }}: {{ config('app.email', '') }}</p>
```

### Generated Date Footer
```php
<!-- BEFORE -->
<p>Document généré le {{ now()->format('d/m/Y à H:i') }}</p>

<!-- AFTER -->
<p>{{ __('pdfs.generated_on', ['date' => now()->format('d/m/Y à H:i')]) }}</p>
```

### Confidentiality Notice
```php
<!-- BEFORE -->
<p>Ce document est confidentiel et destiné uniquement au patient.</p>

<!-- AFTER -->
<p>{{ __('pdfs.footer.confidential_notice') }} {{ __('pdfs.footer.unauthorized_access') }}</p>
```

---

## Patient History Template Keys

### Section Titles
```php
"Historique Médical" → {{ __('pdfs.patient_history.title') }}
"Informations Démographiques" → {{ __('pdfs.patient_history.patient_demographics') }}
"Informations Patient" → {{ __('pdfs.patient_history.patient_name') }}
"Date de naissance" → {{ __('pdfs.patient_history.patient_dob') }}
"Âge" → {{ __('pdfs.patient_history.patient_age') }}
"Genre" → {{ __('pdfs.patient_history.patient_gender') }}
"Groupe sanguin" → {{ __('pdfs.patient_history.patient_blood_type') }}
"Contact" → {{ __('pdfs.patient_history.patient_contact') }}
"Contact d'urgence" → {{ __('pdfs.patient_history.emergency_contact') }}

"Informations Assurance" → {{ __('pdfs.patient_history.insurance_info') }}
"Assurance" → {{ __('pdfs.patient_history.insurance_provider') }}
"N° de Police" → {{ __('pdfs.patient_history.policy_number') }}
"N° de Groupe" → {{ __('pdfs.patient_history.group_number') }}
"Type de Couverture" → {{ __('pdfs.patient_history.coverage_type') }}

"Historique Médical" → {{ __('pdfs.patient_history.medical_history') }}
"Conditions Chroniques" → {{ __('pdfs.patient_history.chronic_conditions') }}
"Chirurgies Passées" → {{ __('pdfs.patient_history.past_surgeries') }}
"Hospitalisations" → {{ __('pdfs.patient_history.hospitalizations') }}
"Antécédents Familiaux" → {{ __('pdfs.patient_history.family_history') }}

"Médicaments Actuels" → {{ __('pdfs.patient_history.medications') }}
"Médicament" → {{ __('pdfs.patient_history.medication_name') }}
"Dosage" → {{ __('pdfs.patient_history.dosage') }}
"Prescripteur" → {{ __('pdfs.patient_history.prescriber') }}
"Date de début" → {{ __('pdfs.patient_history.start_date') }}

"Allergies et Réactions Indésirables" → {{ __('pdfs.patient_history.allergies') }}
"Allergène" → {{ __('pdfs.patient_history.allergy_type') }}
"Réaction" → {{ __('pdfs.patient_history.reaction') }}
"Gravité" → {{ __('pdfs.patient_history.severity') }}

"Historique de Vaccination" → {{ __('pdfs.patient_history.immunizations') }}
"Vaccin" → {{ __('pdfs.patient_history.vaccine') }}
"Date d'administration" → {{ __('pdfs.patient_history.date_administered') }}
"Prochaine dose" → {{ __('pdfs.patient_history.next_due') }}

"Visites Récentes" → {{ __('pdfs.patient_history.visits') }}
"Date de visite" → {{ __('pdfs.patient_history.visit_date') }}
"Type" → {{ __('pdfs.patient_history.visit_type') }}
"Praticien" → {{ __('pdfs.patient_history.provider') }}
"Motif principal" → {{ __('pdfs.patient_history.chief_complaint') }}
"Diagnostic" → {{ __('pdfs.patient_history.diagnosis') }}

"Résultats de Laboratoire" → {{ __('pdfs.patient_history.lab_results') }}
"Test" → {{ __('pdfs.patient_history.test_name') }}
"Date" → {{ __('pdfs.patient_history.test_date') }}
"Résultat" → {{ __('pdfs.patient_history.result') }}
"Valeur de référence" → {{ __('pdfs.patient_history.reference_range') }}
"Statut" → {{ __('pdfs.patient_history.status') }}

"Historique des Signes Vitaux" → {{ __('pdfs.patient_history.vital_signs') }}
"Tension Artérielle" → {{ __('pdfs.patient_history.blood_pressure') }}
"Fréquence Cardiaque" → {{ __('pdfs.patient_history.heart_rate') }}
"Température" → {{ __('pdfs.patient_history.temperature') }}
"Poids" → {{ __('pdfs.patient_history.weight') }}
"Taille" → {{ __('pdfs.patient_history.height') }}
"IMC" → {{ __('pdfs.patient_history.bmi') }}

"Informations sur le Mode de Vie" → {{ __('pdfs.patient_history.lifestyle') }}
"Statut Tabagique" → {{ __('pdfs.patient_history.smoking_status') }}
"Consommation d'Alcool" → {{ __('pdfs.patient_history.alcohol_consumption') }}
"Fréquence d'Exercice" → {{ __('pdfs.patient_history.exercise_frequency') }}
```

---

## GDPR Export Template Keys

### Header and Sections
```php
"Export Données Personnelles RGPD" → {{ __('pdfs.gdpr_export.title') }}
"Article 20 - Droit à la portabilité des données" → {{ __('pdfs.gdpr_export.subtitle') }}
"Date d'export" → {{ __('pdfs.gdpr_export.export_date') }}
"Date de demande" → {{ __('pdfs.gdpr_export.request_date') }}
"Sujet des données" → {{ __('pdfs.gdpr_export.subject_name') }}

"Information RGPD" → {{ __('pdfs.gdpr_export.introduction') }}

"Informations Personnelles" → {{ __('pdfs.gdpr_export.sections.personal_details') }}
"Informations du Compte" → {{ __('pdfs.gdpr_export.sections.account_information') }}
"Dossiers Médicaux" → {{ __('pdfs.gdpr_export.sections.medical_records') }}
"Historique des Rendez-vous" → {{ __('pdfs.gdpr_export.sections.appointments') }}
"Ordonnances" → {{ __('pdfs.gdpr_export.sections.prescriptions') }}
"Factures" → {{ __('pdfs.gdpr_export.sections.invoices') }}
"Documents" → {{ __('pdfs.gdpr_export.sections.documents') }}
"Communications" → {{ __('pdfs.gdpr_export.sections.communications') }}
"Journaux d'Accès" → {{ __('pdfs.gdpr_export.sections.access_logs') }}
"Consentements Donnés" → {{ __('pdfs.gdpr_export.sections.consents') }}

"Catégories de Données Incluses" → {{ __('pdfs.gdpr_export.data_categories') }}
"Politique de Conservation des Données" → {{ __('pdfs.gdpr_export.data_retention') }}
"Informations de Partage des Données" → {{ __('pdfs.gdpr_export.data_sharing') }}
"Vos Droits" → {{ __('pdfs.gdpr_export.your_rights') }}
```

### Rights List (Array)
```php
<!-- BEFORE -->
<ul>
    <li>Droit d'Accès</li>
    <li>Droit de Rectification</li>
    <li>Droit à l'Effacement</li>
    <li>Droit de Restreindre le Traitement</li>
    <li>Droit à la Portabilité des Données</li>
    <li>Droit d'Opposition</li>
</ul>

<!-- AFTER -->
<ul>
    @foreach(__('pdfs.gdpr_export.rights_list') as $right)
        <li>{{ $right }}</li>
    @endforeach
</ul>
```

---

## Email Templates Keys

### Appointment Confirmation
```php
"Appointment Confirmation" → {{ __('emails.appointment.confirmation.title') }}
"Hello :name" → {{ __('emails.greeting', ['name' => $patient_name]) }}
"Your appointment has been scheduled for" → {{ __('emails.appointment.confirmation.intro') }}
"Appointment Details" → {{ __('emails.appointment.confirmation.details') }}
"Date" → {{ __('emails.appointment.confirmation.date') }}
"Time" → {{ __('emails.appointment.confirmation.time') }}
"Doctor" → {{ __('emails.appointment.confirmation.doctor') }}
"Type" → {{ __('emails.appointment.confirmation.type') }}
"Location" → {{ __('emails.appointment.confirmation.location') }}
"Duration" → {{ __('emails.appointment.confirmation.duration') }}
"What to Bring:" → {{ __('emails.appointment.confirmation.what_to_bring') }}
"Confirm Appointment" → {{ __('emails.action.confirm_appointment') }}
"Thank you for your trust" → {{ __('emails.regards') }}
"The Medical Practice Team" → {{ __('emails.signature', ['app' => config('app.name')]) }}
```

### Appointment Reminder
```php
"Rappel de Rendez-vous" → {{ __('emails.appointment.reminder.title') }}
"Bonjour :name" → {{ __('emails.greeting', ['name' => $patient_name]) }}
"Votre rendez-vous est demain à :time" → {{ __('emails.appointment.reminder.tomorrow', ['time' => $time]) }}
"Votre rendez-vous est aujourd'hui à :time" → {{ __('emails.appointment.reminder.today', ['time' => $time]) }}
"N'oubliez pas d'apporter" → {{ __('emails.appointment.reminder.prepare') }}
```

### Welcome Email
```php
"Welcome to :app" → {{ __('emails.welcome.subject', ['app' => config('app.name')]) }}
"Welcome!" → {{ __('emails.welcome.title') }}
"Thank you for registering with :app" → {{ __('emails.welcome.intro', ['app' => config('app.name')]) }}
"Getting Started:" → {{ __('emails.welcome.getting_started') }}
"Explore your dashboard" → {{ __('emails.welcome.explore') }}
"Support" → {{ __('emails.welcome.support') }}
```

### Features List (Array)
```php
<!-- BEFORE -->
<ul>
    <li>Book appointments online 24/7</li>
    <li>Access your medical records</li>
    <li>Receive appointment reminders</li>
    <li>View test results and prescriptions</li>
    <li>Communicate securely with your healthcare providers</li>
</ul>

<!-- AFTER -->
<ul>
    @foreach(__('emails.welcome.features') as $feature)
        <li>{{ $feature }}</li>
    @endforeach
</ul>
```

### Document Uploaded
```php
"New Document Available" → {{ __('emails.document.uploaded.subject') }}
"New Document Uploaded" → {{ __('emails.document.uploaded.title') }}
"A new document has been uploaded to your account" → {{ __('emails.document.uploaded.intro') }}
"Document Name:" → {{ __('emails.document.uploaded.document_name') }}
"Document Type:" → {{ __('emails.document.uploaded.document_type') }}
"Uploaded By:" → {{ __('emails.document.uploaded.uploaded_by') }}
"Upload Date:" → {{ __('emails.document.uploaded.uploaded_date') }}
"View Document" → {{ __('emails.action.view_document') }}
```

### Appointment Cancelled
```php
"Appointment Cancelled" → {{ __('emails.appointment.cancellation.title') }}
"Your appointment has been cancelled" → {{ __('emails.appointment.cancellation.intro') }}
"Cancellation Reason:" → {{ __('emails.appointment.cancellation.reason') }}
"Would you like to schedule another appointment?" → {{ __('emails.appointment.cancellation.rebook') }}
"Contact us immediately" → {{ __('emails.appointment.cancellation.contact') }}
```

---

## Step-by-Step Process for Each File

### 1. Open the file
```bash
nano resources/views/pdfs/patient-history.blade.php
```

### 2. Update HTML lang attribute
Find: `<html lang="fr">`
Replace: `<html lang="{{ app()->getLocale() }}">`

### 3. Update title tag
Use appropriate translation key from above

### 4. Replace clinic information
Use config() with translation fallbacks

### 5. Replace section titles
Use translation keys for each section heading

### 6. Replace field labels
Use translation keys for each field label

### 7. Replace footer text
Use translation keys for generated date and confidentiality notice

### 8. Save and test
```bash
# Check for remaining hardcoded strings
grep -n "Cabinet\|Facture\|Ordonnance\|Historique" resources/views/pdfs/patient-history.blade.php
```

---

## Testing Commands

### Check for Hardcoded Strings
```bash
# Check all PDF templates
grep -r "Cabinet Médical\|Facture\|Ordonnance\|Historique\|Certificat" resources/views/pdfs/*.blade.php

# Check all email templates
grep -r "Appointment\|Welcome\|Document\|Hello\|Thank you" resources/views/emails/**/*.blade.php
```

### Count Remaining Work
```bash
# Count lines with hardcoded strings
grep -c "Cabinet Médical\|Facture\|Ordonnance" resources/views/pdfs/*.blade.php
grep -c "Appointment\|Welcome" resources/views/emails/**/*.blade.php
```

---

## Common Pitfalls to Avoid

1. ❌ **Don't translate variable names**
   ```php
   <!-- WRONG -->
   {{ __('pdfs.prescription') }}->doctor->user->name

   <!-- CORRECT -->
   {{ $prescription->doctor->user->name }}
   ```

2. ❌ **Don't translate CSS classes**
   ```php
   <!-- WRONG -->
   <div class="{{ __('header') }}">

   <!-- CORRECT -->
   <div class="header">
   ```

3. ❌ **Don't translate HTML attributes**
   ```php
   <!-- WRONG -->
   <img alt="{{ __('alt_text') }}">

   <!-- CORRECT (only if user-facing) -->
   <img alt="QR Code">
   ```

4. ❌ **Don't forget parameterized translations**
   ```php
   <!-- WRONG -->
   {{ __('pdfs.generated_on') }} {{ now()->format('d/m/Y') }}

   <!-- CORRECT -->
   {{ __('pdfs.generated_on', ['date' => now()->format('d/m/Y')]) }}
   ```

---

## Verification Checklist

For each file you refactor:

- [ ] Changed `<html lang="fr">` to `<html lang="{{ app()->getLocale() }}">`
- [ ] Updated `<title>` tag with translation key
- [ ] Replaced clinic information with config() + translation fallbacks
- [ ] Replaced all section titles with translation keys
- [ ] Replaced all field labels with translation keys
- [ ] Replaced footer text with translation keys
- [ ] Preserved HTML structure and CSS classes
- [ ] Preserved PHP variables and logic
- [ ] No syntax errors (check with `php artisan view:clear`)
- [ ] Ran grep to verify no hardcoded strings remain

---

## Keyboard Shortcuts for VS Code / PHPStorm

**Find and Replace:**
- macOS: `Cmd + F` (Find), `Cmd + Alt + F` (Find and Replace)
- Windows/Linux: `Ctrl + F` (Find), `Ctrl + H` (Find and Replace)

**Multi-cursor Editing:**
- macOS: `Cmd + D` (Select next occurrence)
- Windows/Linux: `Ctrl + D` (Select next occurrence)

---

## Estimated Time per File

- **patient-history.blade.php:** 45 minutes
- **certificate.blade.php:** 25 minutes
- **gdpr-export.blade.php:** 35 minutes
- **Email templates (each):** 15-20 minutes

**Total estimated time:** 3-4 hours

---

## Need Help?

If you encounter issues:

1. Check `TRANSLATION_REFACTORING_REPORT.md` for detailed examples
2. Look at completed files: prescription.blade.php, invoice.blade.php, medical-certificate.blade.php
3. Verify translation keys exist in `lang/en/pdfs.php` and `lang/en/emails.php`
4. Run `php artisan view:clear` to clear view cache
5. Test PDF generation with `php artisan tinker` and generate a test PDF

**Good luck with the refactoring!** 🚀
