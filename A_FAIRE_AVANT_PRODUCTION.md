# ⚠️ À FAIRE AVANT PRODUCTION

**Date:** 2025-11-10
**Score Projet:** 72/100
**Temps Total Requis:** 3.5 jours (28.5 heures)

---

## 🎯 RÉSUMÉ EXÉCUTIF

Le projet est à **98% fonctionnellement complet** mais souffre de **problèmes de qualité de code** :

| Problème | Impact | Nombre |
|----------|--------|--------|
| **Code dupliqué** | 🔴 HAUTE | 41/43 controllers |
| **Scopes manquants** | 🔴 HAUTE | 95/100 modèles |
| **Tests manquants** | 🔴 HAUTE | 34/43 controllers |
| **Filtres basiques** | 🟡 MOYENNE | 27/29 pages Vue |
| **Docs manquantes** | 🟡 MOYENNE | 3 guides critiques |

**Recommandation:** Reporter production de **1 SEMAINE** pour corriger.

---

## 📅 PLAN 3.5 JOURS (28.5 HEURES)

### ✅ JOUR 1 - BACKEND CRITIQUE (8h)

#### Matin (4h)
- [ ] **InvoiceController** - Refactoriser avec Spatie QueryBuilder (1h)
  - Remplacer if ($request->status) par allowedFilters
  - Ajouter scopes au modèle Invoice
- [ ] **PrescriptionController** - Refactoriser avec Spatie QueryBuilder (1h)
  - Remplacer filtres manuels
  - Ajouter scopes au modèle Prescription
- [ ] **MedicalRecordController** - Refactoriser avec Spatie QueryBuilder (1h)
  - Remplacer filtres manuels
  - Ajouter scopes au modèle MedicalRecord
- [ ] **MedicalCertificateController** - Refactoriser (45min)
  - Filtres avancés
  - Scopes modèle

#### Après-midi (4h)
- [ ] **Scopes Invoice.php** (30min)
  ```php
  #[Scope] public function pending(Builder $query): Builder
  #[Scope] public function overdue(Builder $query): Builder
  #[Scope] public function paid(Builder $query): Builder
  #[Scope] public function thisMonth(Builder $query): Builder
  #[Scope] public function forPatient(Builder $query, int $id): Builder
  ```

- [ ] **Scopes Prescription.php** (30min)
  ```php
  #[Scope] public function active(Builder $query): Builder
  #[Scope] public function expired(Builder $query): Builder
  #[Scope] public function renewable(Builder $query): Builder
  #[Scope] public function forPatient(Builder $query, int $id): Builder
  #[Scope] public function forDoctor(Builder $query, int $id): Builder
  ```

- [ ] **Scopes MedicalRecord.php** (30min)
  ```php
  #[Scope] public function recent(Builder $query): Builder
  #[Scope] public function withVitals(Builder $query): Builder
  #[Scope] public function forPatient(Builder $query, int $id): Builder
  #[Scope] public function forDoctor(Builder $query, int $id): Builder
  ```

- [ ] **Scopes MedicalCertificate.php** (30min)
  ```php
  #[Scope] public function active(Builder $query): Builder
  #[Scope] public function expired(Builder $query): Builder
  #[Scope] public function byType(Builder $query, string $type): Builder
  ```

- [ ] **Scopes Staff.php** (30min)
  ```php
  #[Scope] public function active(Builder $query): Builder
  #[Scope] public function onLeave(Builder $query): Builder
  #[Scope] public function byPosition(Builder $query, string $position): Builder
  ```

- [ ] **DoctorController** - Refactoriser (1h)
  - Filtres search, specialization, is_active

**Livrable Jour 1:** 6 controllers refactorisés + 5 modèles avec scopes

---

### ✅ JOUR 2 - TESTS CRITIQUE (8h)

#### Matin (4h)

- [ ] **tests/Feature/Admin/InvoiceFilterTest.php** (1h)
  ```php
  it('filters invoices by payment status')
  it('filters invoices by patient')
  it('filters invoices by date range')
  it('searches invoices by number')
  it('sorts invoices by amount')
  ```

- [ ] **tests/Feature/Admin/PrescriptionFilterTest.php** (1h)
  ```php
  it('filters prescriptions by status')
  it('filters active prescriptions')
  it('filters expired prescriptions')
  it('filters by patient')
  it('filters by doctor')
  ```

- [ ] **tests/Feature/Admin/MedicalRecordFilterTest.php** (1h)
  ```php
  it('filters records by patient')
  it('filters records by doctor')
  it('filters recent records')
  it('filters with vitals only')
  it('searches diagnosis')
  ```

- [ ] **tests/Feature/Admin/DoctorFilterTest.php** (1h)
  ```php
  it('filters doctors by specialization')
  it('filters active doctors')
  it('searches doctors by name')
  it('sorts doctors by name')
  ```

#### Après-midi (4h)

- [ ] **tests/Feature/Admin/StaffFilterTest.php** (1h)
  ```php
  it('filters staff by position')
  it('filters active staff')
  it('filters staff on leave')
  it('searches staff by name')
  ```

- [ ] **tests/Feature/Admin/MedicalCertificateFilterTest.php** (1h)
  ```php
  it('filters certificates by type')
  it('filters active certificates')
  it('filters expired certificates')
  it('filters by patient')
  ```

- [ ] **Tests d'intégration filtres** (2h)
  - Tester combinaisons de filtres
  - Tester performance requêtes
  - Tester tri multi-colonnes
  - Tester pagination avec filtres

**Livrable Jour 2:** 30+ tests Pest, couverture 80%+

---

### ✅ JOUR 3 - FRONTEND CRITIQUE (8h)

#### Matin (4h)

- [ ] **resources/js/pages/Admin/Invoices/Index.vue** (1h)
  ```vue
  <!-- Ajouter filtres avancés -->
  <Select v-model="filters.status" :options="statusOptions" />
  <Select v-model="filters.patient_id" :options="patients" />
  <DatePicker v-model="filters.from_date" />
  <DatePicker v-model="filters.to_date" />
  <Button @click="sortBy('amount')">Trier par montant</Button>
  ```

- [ ] **resources/js/pages/Admin/Prescriptions/Index.vue** (1h)
  ```vue
  <!-- Filtres status, patient, doctor, search -->
  <Select v-model="filters.status" />
  <Select v-model="filters.patient_id" />
  <Select v-model="filters.doctor_id" />
  <Input v-model="filters.search" placeholder="Médicament..." />
  ```

- [ ] **resources/js/pages/Admin/MedicalRecords/Index.vue** (1h)
  ```vue
  <!-- Filtres patient, doctor, date -->
  <Select v-model="filters.patient_id" />
  <Select v-model="filters.doctor_id" />
  <DatePicker v-model="filters.date" />
  <Checkbox v-model="filters.with_vitals">Avec signes vitaux</Checkbox>
  ```

- [ ] **resources/js/pages/Admin/MedicalCertificates/Index.vue** (1h)
  ```vue
  <!-- Filtres type, status, patient -->
  <Select v-model="filters.type" :options="certificateTypes" />
  <Select v-model="filters.status" />
  <Select v-model="filters.patient_id" />
  ```

#### Après-midi (4h)

- [ ] **resources/js/pages/Admin/Doctors/Index.vue** (1h)
  ```vue
  <!-- Filtres search, specialization, active -->
  <Input v-model="filters.search" placeholder="Nom du médecin..." />
  <Select v-model="filters.specialization_id" :options="specializations" />
  <Checkbox v-model="filters.is_active">Actifs uniquement</Checkbox>
  ```

- [ ] **resources/js/pages/Admin/Staff/Index.vue** (1h)
  ```vue
  <!-- Filtres position, status, employment -->
  <Select v-model="filters.position" :options="positions" />
  <Select v-model="filters.status" />
  <Select v-model="filters.employment_type" />
  ```

- [ ] **Tests manuels UI** (2h)
  - Tester chaque page avec filtres
  - Vérifier responsive mobile
  - Tester combinaisons de filtres
  - Vérifier performance (< 300ms)
  - Vérifier UX (loading states, erreurs)

**Livrable Jour 3:** 6 pages Vue avec filtres avancés fonctionnels

---

### ✅ JOUR 4 - DOCUMENTATION (4.5h)

- [ ] **FILTERING_GUIDE.md** (2h)
  ```markdown
  # Guide Complet - Système de Filtrage Spatie Query Builder

  ## Pour les Développeurs
  - Comment ajouter un nouveau filtre
  - Comment créer un scope
  - Exemples de code
  - Bonnes pratiques

  ## Pour les Utilisateurs
  - Comment utiliser les filtres
  - Exemples d'URLs
  - Astuces et raccourcis
  ```

- [ ] **USER_GUIDE_PATIENT.md** (3h)
  ```markdown
  # Guide Utilisateur - Portail Patient

  ## Web
  - Comment prendre rendez-vous
  - Comment consulter mes documents
  - Comment modifier mon profil

  ## Mobile
  - Installation application
  - Fonctionnalités mobiles
  - Notifications push

  ## FAQ
  - Questions fréquentes patients
  - Dépannage
  ```

- [ ] **API_DOCUMENTATION.md** (4h)
  ```markdown
  # Documentation API Mobile

  ## Authentification
  - POST /api/v1/auth/register
  - POST /api/v1/auth/login

  ## Endpoints Patients
  - GET /api/v1/appointments
  - POST /api/v1/appointments

  ## Endpoints Médecins
  - GET /api/v1/doctor/agenda

  ## Exemples cURL
  ## Codes erreurs
  ## Rate limiting
  ```

**Livrable Jour 4:** 3 guides complets

---

## 📋 CHECKLIST COMPLÈTE

### Backend (6 items)
- [ ] InvoiceController refactorisé avec Spatie QB
- [ ] PrescriptionController refactorisé avec Spatie QB
- [ ] MedicalRecordController refactorisé avec Spatie QB
- [ ] MedicalCertificateController refactorisé avec Spatie QB
- [ ] DoctorController refactorisé avec Spatie QB
- [ ] StaffController refactorisé avec Spatie QB

### Scopes (5 modèles)
- [ ] Invoice.php - 5 scopes (#[Scope])
- [ ] Prescription.php - 5 scopes (#[Scope])
- [ ] MedicalRecord.php - 4 scopes (#[Scope])
- [ ] MedicalCertificate.php - 3 scopes (#[Scope])
- [ ] Staff.php - 3 scopes (#[Scope])

### Tests (6 fichiers)
- [ ] InvoiceFilterTest.php - 5+ tests
- [ ] PrescriptionFilterTest.php - 5+ tests
- [ ] MedicalRecordFilterTest.php - 5+ tests
- [ ] DoctorFilterTest.php - 4+ tests
- [ ] StaffFilterTest.php - 4+ tests
- [ ] MedicalCertificateFilterTest.php - 4+ tests

### Frontend (6 pages)
- [ ] Invoices/Index.vue - filtres avancés
- [ ] Prescriptions/Index.vue - filtres avancés
- [ ] MedicalRecords/Index.vue - filtres avancés
- [ ] MedicalCertificates/Index.vue - filtres avancés
- [ ] Doctors/Index.vue - filtres avancés
- [ ] Staff/Index.vue - filtres avancés

### Documentation (3 guides)
- [ ] FILTERING_GUIDE.md
- [ ] USER_GUIDE_PATIENT.md
- [ ] API_DOCUMENTATION.md

---

## 🚨 CRITÈRES DE VALIDATION

### Avant de passer en production:

**Code Quality:**
- [ ] Aucun if ($request->has(...)) dans les 6 controllers critiques
- [ ] Tous les scopes utilisent #[Scope]
- [ ] Code formaté avec `vendor/bin/pint`

**Tests:**
- [ ] `php artisan test` → 100% success
- [ ] Couverture tests filtres > 80%
- [ ] Aucune régression détectée

**Performance:**
- [ ] Temps réponse index pages < 300ms
- [ ] Requêtes DB < 200ms
- [ ] Pagination fluide avec filtres

**UX:**
- [ ] Filtres fonctionnent sans rechargement page
- [ ] Loading states visibles
- [ ] Messages d'erreur clairs
- [ ] Responsive mobile OK

**Documentation:**
- [ ] Tous les endpoints API documentés
- [ ] Guide patient complet
- [ ] Guide filtrage développeur complet

---

## 📊 MÉTRIQUES DE SUCCÈS

| Métrique | Avant | Objectif | Validation |
|----------|-------|----------|------------|
| **Code dupliqué** | 95% | <10% | grep "if (\$request->has" |
| **Scopes manquants** | 95% | <20% | grep "#\[Scope\]" |
| **Tests filtres** | 0% | 80%+ | php artisan test --coverage |
| **Temps réponse** | ~500ms | <300ms | Chrome DevTools |
| **Documentation** | 85% | 100% | Checklist manuelle |

---

## 🎯 PRIORITÉS SI MANQUE DE TEMPS

### Minimum Viable (2 jours - 16h)

**Jour 1:**
- [ ] InvoiceController + scopes + tests (3h)
- [ ] PrescriptionController + scopes + tests (3h)
- [ ] MedicalRecordController + scopes + tests (3h)

**Jour 2:**
- [ ] Frontend: Invoices/Index.vue (1h)
- [ ] Frontend: Prescriptions/Index.vue (1h)
- [ ] Frontend: MedicalRecords/Index.vue (1h)
- [ ] Documentation API (2h)
- [ ] Tests manuels (2h)

### Idéal (3.5 jours - 28h)
Tout ce document ✅

---

## 🔗 RÉFÉRENCES

**Guides techniques:**
- `REFACTORING_PLAN_PRODUCTION.md` - Plan complet 40 controllers
- `SPATIE_QUERY_BUILDER_IMPLEMENTATION.md` - Exemples Patient/Appointment
- `FILTERING_GUIDE.md` - Guide technique (à créer)

**Exemples de code:**
- `app/Http/Controllers/Admin/PatientController.php` - ✅ Exemple parfait
- `app/Http/Controllers/Admin/AppointmentController.php` - ✅ Exemple parfait

**Documentation Spatie:**
- https://spatie.be/docs/laravel-query-builder

---

## 📞 AIDE

**Si tu bloques:**

1. Regarde `PatientController.php` (déjà refactorisé)
2. Copie-colle le pattern
3. Adapte les champs spécifiques
4. Teste avec `php artisan test`

**Pattern à suivre:**
```php
QueryBuilder::for(Model::class)
    ->allowedFilters([
        AllowedFilter::custom('search', new SearchFilter([...])),
        AllowedFilter::exact('status'),
        AllowedFilter::scope('active'),
    ])
    ->allowedSorts([...])
    ->paginate();
```

---

**Créé le:** 2025-11-10
**Dernière mise à jour:** 2025-11-10
**Statut:** 0/20 items (0%)
**Temps restant:** 28.5 heures
