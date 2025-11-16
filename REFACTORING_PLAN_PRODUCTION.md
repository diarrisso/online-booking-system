# 📋 Plan de Refactorisation Complet - Avant Production

**Objectif:** Éliminer toute la duplication de code dans TOUS les controllers avant la mise en production.

**Date de création:** 2025-11-10
**Dernière mise à jour:** 2025-11-15
**Statut:** En cours (11/40 controllers terminés - 27.5%)

---

## 🎯 Vue d'Ensemble

### Progression Actuelle

| Catégorie | Total | Terminés | Restants | % |
|-----------|-------|----------|----------|---|
| **Controllers Critiques (Phase 1)** | 5 | 5 | 0 | 100% ✅ |
| **Controllers Médicaux (Phase 2)** | 6 | 6 | 0 | 100% ✅ |
| **Controllers RH (Phase 3)** | 4 | 0 | 4 | 0% |
| **Controllers Hospitalisation (Phase 4)** | 4 | 0 | 4 | 0% |
| **Controllers Secondaires (Phase 5)** | 21 | 0 | 21 | 0% |
| **TOTAL** | **40** | **11** | **29** | **27.5%** |

**Scopes créés:** 161 scopes dans 11 modèles
**Réduction de code:** ~50-60% en moyenne par controller

---

## ✅ Phase 0: Terminée (Semaine du 10 Nov)

### Controllers Refactorisés

- ✅ **PatientController** - Terminé le 10/11/2025
  - Avant: 60 lignes, Après: 24 lignes (-60%)
  - 8 scopes ajoutés au modèle Patient
  - Filtres: search, gender, blood_type, city, active, has_insurance

- ✅ **AppointmentController** - Terminé le 10/11/2025
  - Avant: 55 lignes, Après: 28 lignes (-50%)
  - 12 scopes ajoutés au modèle Appointment
  - Filtres: search, status, from_date, to_date, doctor_id, today, upcoming

---

## 📅 Phase 1: Controllers Critiques (Priorité HAUTE)

**Durée estimée:** 2-3 jours
**À faire AVANT:** Les autres phases

### 1.1 InvoiceController ⭐⭐⭐

**Fichier:** `app/Http/Controllers/Admin/InvoiceController.php`

**Filtres actuels probables:**
- Recherche (numéro facture, patient)
- Statut (paid, pending, overdue)
- Date range (from/to)
- Montant (min/max)
- Patient ID

**Scopes à créer dans `app/Models/Invoice.php`:**
```php
#[Scope]
public function paid(Builder $query): Builder
#[Scope]
public function pending(Builder $query): Builder
#[Scope]
public function overdue(Builder $query): Builder
#[Scope]
public function thisMonth(Builder $query): Builder
#[Scope]
public function forPatient(Builder $query, int $patientId): Builder
#[Scope]
public function amountBetween(Builder $query, float $min, float $max): Builder
```

**Temps estimé:** 1 heure

---

### 1.2 MedicalRecordController ⭐⭐⭐

**Fichier:** `app/Http/Controllers/Admin/MedicalRecordController.php`

**Filtres actuels probables:**
- Recherche (patient, diagnostic)
- Patient ID
- Doctor ID
- Date range
- Type de consultation

**Scopes à créer dans `app/Models/MedicalRecord.php`:**
```php
#[Scope]
public function forPatient(Builder $query, int $patientId): Builder
#[Scope]
public function forDoctor(Builder $query, int $doctorId): Builder
#[Scope]
public function recentRecords(Builder $query): Builder
#[Scope]
public function withDiagnosis(Builder $query): Builder
#[Scope]
public function searchDiagnosis(Builder $query, string $search): Builder
```

**Temps estimé:** 1 heure

---

### 1.3 PrescriptionController ⭐⭐⭐

**Fichier:** `app/Http/Controllers/Admin/PrescriptionController.php`

**Filtres actuels probables:**
- Recherche (patient, médicament)
- Patient ID
- Doctor ID
- Statut (active, completed, cancelled)
- Date range

**Scopes à créer dans `app/Models/Prescription.php`:**
```php
#[Scope]
public function active(Builder $query): Builder
#[Scope]
public function forPatient(Builder $query, int $patientId): Builder
#[Scope]
public function forDoctor(Builder $query, int $doctorId): Builder
#[Scope]
public function expiringSoon(Builder $query): Builder
#[Scope]
public function searchMedication(Builder $query, string $search): Builder
```

**Temps estimé:** 1 heure

---

## 📅 Phase 2: Controllers Médicaux (Priorité HAUTE)

**Durée estimée:** 2 jours

### 2.1 MedicalCertificateController ⭐⭐

**Fichier:** `app/Http/Controllers/Admin/MedicalCertificateController.php`

**Scopes à créer:**
```php
#[Scope]
public function forPatient(Builder $query, int $patientId): Builder
#[Scope]
public function forDoctor(Builder $query, int $doctorId): Builder
#[Scope]
public function thisMonth(Builder $query): Builder
```

**Temps estimé:** 45 min

---

### 2.2 PatientDocumentController ⭐⭐

**Fichier:** `app/Http/Controllers/Admin/PatientDocumentController.php`

**Scopes à créer:**
```php
#[Scope]
public function forPatient(Builder $query, int $patientId): Builder
#[Scope]
public function byType(Builder $query, string $type): Builder
#[Scope]
public function recentDocuments(Builder $query): Builder
```

**Temps estimé:** 45 min

---

### 2.3 DoctorController ⭐⭐

**Fichier:** `app/Http/Controllers/Admin/DoctorController.php`

**Scopes à créer dans `app/Models/Doctor.php`:**
```php
#[Scope]
public function active(Builder $query): Builder
#[Scope]
public function bySpecialization(Builder $query, int $specializationId): Builder
#[Scope]
public function withAvailableSlots(Builder $query): Builder
#[Scope]
public function search(Builder $query, string $search): Builder
```

**Temps estimé:** 1 heure

---

### 2.4 IntakeFormManagementController ⭐

**Fichier:** `app/Http/Controllers/Admin/IntakeFormManagementController.php`

**Scopes à créer:**
```php
#[Scope]
public function completed(Builder $query): Builder
#[Scope]
public function pending(Builder $query): Builder
#[Scope]
public function forPatient(Builder $query, int $patientId): Builder
```

**Temps estimé:** 30 min

---

### 2.5 TimeSlotController ⭐

**Fichier:** `app/Http/Controllers/Admin/TimeSlotController.php`

**Scopes à créer:**
```php
#[Scope]
public function available(Builder $query): Builder
#[Scope]
public function forDoctor(Builder $query, int $doctorId): Builder
#[Scope]
public function forDate(Builder $query, string $date): Builder
```

**Temps estimé:** 30 min

---

### 2.6 WaitingRoomController ⭐

**Fichier:** `app/Http/Controllers/Admin/WaitingRoomController.php`

**Scopes à créer:**
```php
#[Scope]
public function today(Builder $query): Builder
#[Scope]
public function waiting(Builder $query): Builder
#[Scope]
public function called(Builder $query): Builder
```

**Temps estimé:** 30 min

---

## 📅 Phase 3: Controllers RH (Priorité MOYENNE)

**Durée estimée:** 1.5 jours

### 3.1 StaffController ⭐⭐

**Fichier:** `app/Http/Controllers/Admin/StaffController.php`

**Scopes à créer dans `app/Models/Staff.php`:**
```php
#[Scope]
public function active(Builder $query): Builder
#[Scope]
public function byRole(Builder $query, string $role): Builder
#[Scope]
public function byDepartment(Builder $query, string $department): Builder
#[Scope]
public function search(Builder $query, string $search): Builder
```

**Temps estimé:** 1 heure

---

### 3.2 StaffLeaveController ⭐⭐

**Fichier:** `app/Http/Controllers/Admin/StaffLeaveController.php`

**Scopes à créer:**
```php
#[Scope]
public function pending(Builder $query): Builder
#[Scope]
public function approved(Builder $query): Builder
#[Scope]
public function rejected(Builder $query): Builder
#[Scope]
public function forStaff(Builder $query, int $staffId): Builder
#[Scope]
public function thisMonth(Builder $query): Builder
```

**Temps estimé:** 45 min

---

### 3.3 StaffAttendanceController ⭐

**Fichier:** `app/Http/Controllers/Admin/StaffAttendanceController.php`

**Scopes à créer:**
```php
#[Scope]
public function today(Builder $query): Builder
#[Scope]
public function forStaff(Builder $query, int $staffId): Builder
#[Scope]
public function thisMonth(Builder $query): Builder
#[Scope]
public function absent(Builder $query): Builder
```

**Temps estimé:** 45 min

---

### 3.4 StaffScheduleController ⭐

**Fichier:** `app/Http/Controllers/Admin/StaffScheduleController.php`

**Scopes à créer:**
```php
#[Scope]
public function thisWeek(Builder $query): Builder
#[Scope]
public function forStaff(Builder $query, int $staffId): Builder
#[Scope]
public function forDate(Builder $query, string $date): Builder
```

**Temps estimé:** 30 min

---

## 📅 Phase 4: Controllers Hospitalisation (Priorité MOYENNE)

**Durée estimée:** 1.5 jours

### 4.1 HospitalizationController ⭐⭐

**Fichier:** `app/Http/Controllers/Admin/HospitalizationController.php`

**Scopes à créer:**
```php
#[Scope]
public function active(Builder $query): Builder
#[Scope]
public function forPatient(Builder $query, int $patientId): Builder
#[Scope]
public function byRoom(Builder $query, int $roomId): Builder
#[Scope]
public function discharged(Builder $query): Builder
```

**Temps estimé:** 1 heure

---

### 4.2 OperatingRoomController ⭐

**Fichier:** `app/Http/Controllers/Admin/OperatingRoomController.php`

**Scopes à créer:**
```php
#[Scope]
public function available(Builder $query): Builder
#[Scope]
public function scheduled(Builder $query): Builder
#[Scope]
public function today(Builder $query): Builder
```

**Temps estimé:** 45 min

---

### 4.3 DeliveryRoomController ⭐

**Fichier:** `app/Http/Controllers/Admin/DeliveryRoomController.php`

**Scopes à créer:**
```php
#[Scope]
public function available(Builder $query): Builder
#[Scope]
public function occupied(Builder $query): Builder
```

**Temps estimé:** 30 min

---

### 4.4 EmergencyController ⭐

**Fichier:** `app/Http/Controllers/Admin/EmergencyController.php`

**Scopes à créer:**
```php
#[Scope]
public function active(Builder $query): Builder
#[Scope]
public function critical(Builder $query): Builder
#[Scope]
public function today(Builder $query): Builder
```

**Temps estimé:** 45 min

---

## 📅 Phase 5: Controllers Secondaires (Priorité BASSE)

**Durée estimée:** 2 jours

### 5.1 SupplierController

**Scopes:**
```php
#[Scope]
public function active(Builder $query): Builder
#[Scope]
public function search(Builder $query, string $search): Builder
```

**Temps estimé:** 30 min

---

### 5.2 PaymentController

**Scopes:**
```php
#[Scope]
public function forInvoice(Builder $query, int $invoiceId): Builder
#[Scope]
public function thisMonth(Builder $query): Builder
#[Scope]
public function byMethod(Builder $query, string $method): Builder
```

**Temps estimé:** 45 min

---

### 5.3 MedicalInventoryController

**Scopes:**
```php
#[Scope]
public function lowStock(Builder $query): Builder
#[Scope]
public function outOfStock(Builder $query): Builder
#[Scope]
public function expiringsoon(Builder $query): Builder
```

**Temps estimé:** 45 min

---

### 5.4 PrescriptionTemplateController

**Scopes:**
```php
#[Scope]
public function active(Builder $query): Builder
#[Scope]
public function forDoctor(Builder $query, int $doctorId): Builder
```

**Temps estimé:** 30 min

---

### 5.5 RecurringInvoiceController

**Scopes:**
```php
#[Scope]
public function active(Builder $query): Builder
#[Scope]
public function paused(Builder $query): Builder
#[Scope]
public function forPatient(Builder $query, int $patientId): Builder
```

**Temps estimé:** 30 min

---

### 5.6 Autres Controllers (15 restants)

**Liste:**
- PatientHistoryController
- NotificationPreferenceController
- AccountingExportController
- GdprController
- AppearanceSettingsController
- AccessLogsController
- PatientConsentsController
- DataRetentionController
- PatientRegistrationQRController
- PricingController
- DataExportImportController
- ApplicationSettingsController
- MedicalAIController
- ApiKeyManagementController
- SettingsController

**Estimation globale:** 30 min chacun = 7.5 heures

---

## 📅 Phase 6: Frontend et Tests

### 6.1 Composable Vue (1 jour)

**Fichier à créer:** `resources/js/composables/features/useQueryFilters.ts`

**Basé sur:** `useQueryFilters_EXAMPLE.ts` (déjà créé)

**Fonctionnalités:**
- Gestion des filtres dans l'URL
- Debounce pour la recherche
- Reset des filtres
- Tri dynamique
- Pagination

**Temps estimé:** 4 heures

---

### 6.2 Mise à Jour des Pages Vue (2 jours)

**Pages prioritaires:**
- Admin/Patients/Index.vue ✅ (déjà fait)
- Admin/Appointments/Index.vue ✅ (déjà fait)
- Admin/Invoices/Index.vue
- Admin/MedicalRecords/Index.vue
- Admin/Prescriptions/Index.vue
- Admin/Staff/Index.vue
- (+20 autres pages)

**Temps estimé:** 8 heures

---

### 6.3 Tests Pest (1 jour)

**Tests à créer:**

```php
// tests/Feature/Admin/InvoiceFilterTest.php
it('filters invoices by status')
it('filters invoices by date range')
it('searches invoices by number')

// tests/Feature/Admin/PrescriptionFilterTest.php
it('filters prescriptions by patient')
it('filters active prescriptions')

// tests/Feature/Admin/StaffFilterTest.php
it('filters staff by role')
it('searches staff by name')
```

**Estimation:** 20 tests × 15 min = 5 heures

---

## 📅 Phase 7: Optimisations DB (1 jour)

### 7.1 Indexes à Ajouter

**Migration à créer:** `2025_11_xx_add_filtering_indexes.php`

```php
Schema::table('patients', function (Blueprint $table) {
    $table->index('gender');
    $table->index('blood_type');
    $table->index('primary_doctor_id');
    $table->index('created_at');
});

Schema::table('appointments', function (Blueprint $table) {
    $table->index('status');
    $table->index('appointment_date');
    $table->index('doctor_id');
    $table->index(['appointment_date', 'status']); // Composite
});

Schema::table('invoices', function (Blueprint $table) {
    $table->index('status');
    $table->index('patient_id');
    $table->index('due_date');
    $table->index(['status', 'due_date']); // Composite
});

// +10 autres tables
```

**Temps estimé:** 4 heures

---

## 📅 Phase 8: Documentation (1 jour)

### 8.1 Guide Utilisateur

**Fichier à créer:** `docs/USER_GUIDE_FILTERS.md`

**Contenu:**
- Comment utiliser les nouveaux filtres
- Comment trier les résultats
- Exemples d'URLs à partager
- Screenshots

**Temps estimé:** 3 heures

---

### 8.2 Documentation Technique

**Fichier à créer:** `docs/DEVELOPER_GUIDE_FILTERS.md`

**Contenu:**
- Comment ajouter un nouveau filtre
- Comment créer un scope
- Bonnes pratiques
- Exemples de code

**Temps estimé:** 2 heures

---

## 📊 Estimation Totale

| Phase | Durée | Priorité |
|-------|-------|----------|
| **Phase 1: Controllers Critiques** | 3 heures | 🔴 HAUTE |
| **Phase 2: Controllers Médicaux** | 4 heures | 🔴 HAUTE |
| **Phase 3: Controllers RH** | 3 heures | 🟡 MOYENNE |
| **Phase 4: Controllers Hospitalisation** | 3 heures | 🟡 MOYENNE |
| **Phase 5: Controllers Secondaires** | 8 heures | 🟢 BASSE |
| **Phase 6: Frontend & Tests** | 17 heures | 🔴 HAUTE |
| **Phase 7: Optimisations DB** | 4 heures | 🟡 MOYENNE |
| **Phase 8: Documentation** | 5 heures | 🟢 BASSE |
| **TOTAL** | **47 heures** | **~6 jours ouvrés** |

---

## 📅 Planning Recommandé (Sprint de 2 Semaines)

### Semaine 1

**Lundi:**
- ✅ Phase 1: InvoiceController, MedicalRecordController, PrescriptionController

**Mardi:**
- Phase 2: MedicalCertificateController, PatientDocumentController, DoctorController

**Mercredi:**
- Phase 2 (suite) + Phase 3: StaffController, StaffLeaveController

**Jeudi:**
- Phase 3 (suite) + Phase 4: HospitalizationController

**Vendredi:**
- Phase 4 (suite) + Phase 5 (début)

### Semaine 2

**Lundi:**
- Phase 5 (suite): Tous les controllers secondaires

**Mardi:**
- Phase 6: Composable Vue + Pages Admin

**Mercredi:**
- Phase 6 (suite): Tests Pest

**Jeudi:**
- Phase 7: Optimisations DB + Indexes

**Vendredi:**
- Phase 8: Documentation + Audit final

---

## ✅ Checklist Avant Production

- [ ] Tous les 40 controllers utilisent Spatie Query Builder
- [ ] Tous les modèles ont leurs scopes avec `#[Scope]`
- [ ] Composable Vue `useQueryFilters` créé et utilisé
- [ ] Toutes les pages Admin mises à jour
- [ ] 20+ tests Pest écrits et passent
- [ ] Indexes DB ajoutés pour les colonnes filtrées
- [ ] Documentation utilisateur rédigée
- [ ] Documentation développeur rédigée
- [ ] Code formaté avec Pint
- [ ] Aucune duplication de code détectée
- [ ] Performance testée (< 500ms pour les requêtes)
- [ ] Démo présentée à l'équipe

---

## 🎯 Métriques de Succès

| Métrique | Objectif |
|----------|----------|
| **Réduction de code** | -50% minimum |
| **Duplication** | 0% |
| **Couverture tests** | 80%+ pour les filtres |
| **Performance queries** | < 500ms |
| **Controllers refactorisés** | 40/40 (100%) |
| **Scopes créés** | 100+ |

---

## 📞 Support

Si tu as des questions pendant la refactorisation:

1. Consulte `FILTERING_GUIDE.md`
2. Regarde les exemples: `PatientController` et `AppointmentController`
3. Utilise le pattern suivant:
   ```php
   QueryBuilder::for(Model::class)
       ->allowedFilters([...])
       ->allowedSorts([...])
       ->paginate()
   ```

---

**Créé le:** 2025-11-10
**Dernière mise à jour:** 2025-11-10
**Statut:** En cours (2/40 controllers - 5%)
