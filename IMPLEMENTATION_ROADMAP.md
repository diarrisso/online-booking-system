# 🗺️ Feuille de Route - Implémentation Complète Clinique/Cabinet

## 📊 État Actuel des Fonctionnalités

### ✅ Déjà Implémentées (Modèles Existants)

**Gestion Hospitalisation:**
- ✅ `Hospitalization` - Gestion des hospitalisations
- ✅ `HospitalRoom` - Salles d'hôpital
- ✅ `HospitalBed` - Lits hospitaliers
- ✅ `HospitalBuilding` - Bâtiments
- ✅ `HospitalDepartment` - Départements
- ✅ `HospitalizationTransfer` - Transferts patients

**Salles Spécialisées:**
- ✅ `OperatingRoom` - Salles d'opération
- ✅ `OperatingRoomSchedule` - Planning salles opération
- ✅ `DeliveryRoom` - Salles d'accouchement
- ✅ `Delivery` - Accouchements
- ✅ `EmergencyRoom` - Salles d'urgence
- ✅ `EmergencyAdmission` - Admissions urgences

**Personnel:**
- ✅ `Staff` - Personnel
- ✅ `StaffSchedule` - Emploi du temps
- ✅ `StaffLeave` - Congés
- ✅ `StaffLeaveBalance` - Soldes congés
- ✅ `StaffAttendance` - Présences
- ✅ `StaffEvaluation` - Évaluations

**Inventaire:**
- ✅ `RoomInventory` - Inventaire des salles
- ✅ `RoomCleaningLog` - Logs nettoyage

**Tarification:**
- ✅ `ServicePricing` - Prix des services
- ✅ `InvoiceAutoGenerationService` - Facturation automatique

**Paramètres Application:**
- ✅ `ApplicationSettings` - Configuration globale (cabinet vs clinique)

---

## 🎯 TODO - Implémentation Complète

### 1️⃣ GESTION DU PERSONNEL (Staff Management)

#### A. Controllers (CRUD Complet)

**Priorité:** 🔴 HAUTE

- [ ] **StaffController** - CRUD personnel
  - [ ] `index()` - Liste du personnel avec filtres
  - [ ] `create()` - Formulaire création
  - [ ] `store()` - Enregistrement avec validation
  - [ ] `show()` - Détails personnel
  - [ ] `edit()` - Formulaire édition
  - [ ] `update()` - Mise à jour
  - [ ] `destroy()` - Suppression (soft delete)

- [ ] **StaffScheduleController** - Emplois du temps
  - [ ] `index()` - Planning hebdomadaire/mensuel
  - [ ] `store()` - Créer horaire
  - [ ] `update()` - Modifier horaire
  - [ ] `destroy()` - Supprimer horaire
  - [ ] `conflict()` - Vérifier conflits

- [ ] **StaffLeaveController** - Gestion congés
  - [ ] `index()` - Liste des demandes
  - [ ] `store()` - Créer demande
  - [ ] `approve()` - Approuver congé
  - [ ] `reject()` - Rejeter congé
  - [ ] `balance()` - Voir soldes congés
  - [ ] `calendar()` - Calendrier des absences

- [ ] **StaffAttendanceController** - Présences
  - [ ] `checkIn()` - Pointer arrivée
  - [ ] `checkOut()` - Pointer départ
  - [ ] `report()` - Rapport de présences
  - [ ] `export()` - Export Excel/PDF

#### B. Views Vue.js

- [ ] `Admin/Staff/Index.vue` - Liste personnel
- [ ] `Admin/Staff/Create.vue` - Créer personnel
- [ ] `Admin/Staff/Edit.vue` - Éditer personnel
- [ ] `Admin/Staff/Show.vue` - Détails personnel
- [ ] `Admin/Staff/Schedule/Index.vue` - Planning
- [ ] `Admin/Staff/Schedule/Calendar.vue` - Vue calendrier
- [ ] `Admin/Staff/Leave/Index.vue` - Gestion congés
- [ ] `Admin/Staff/Leave/Requests.vue` - Demandes en attente
- [ ] `Admin/Staff/Attendance/Index.vue` - Suivi présences
- [ ] `Admin/Staff/Attendance/Report.vue` - Rapports

#### C. Policies (Autorisations)

- [ ] **StaffPolicy**
  - [ ] `viewAny()` - Voir liste
  - [ ] `view()` - Voir détails
  - [ ] `create()` - Créer
  - [ ] `update()` - Modifier
  - [ ] `delete()` - Supprimer
  - [ ] `manageSchedule()` - Gérer horaires
  - [ ] `approveLeave()` - Approuver congés

#### D. Observers (Événements Automatiques)

- [ ] **StaffObserver**
  - [ ] `created()` - Email bienvenue + création compte
  - [ ] `updated()` - Log modifications
  - [ ] `deleted()` - Archivage documents

- [ ] **StaffLeaveObserver**
  - [ ] `created()` - Notification manager
  - [ ] `approved()` - Email confirmation + mise à jour solde
  - [ ] `rejected()` - Email rejet + raison

- [ ] **StaffScheduleObserver**
  - [ ] `created()` - Vérifier conflits + notifier
  - [ ] `updated()` - Alerter changements
  - [ ] `deleted()` - Notifier suppression

#### E. Events & Listeners

- [ ] **StaffCreated** → SendWelcomeEmail
- [ ] **LeaveApproved** → UpdateLeaveBalance, NotifyStaff
- [ ] **LeaveRejected** → NotifyStaff
- [ ] **ScheduleConflict** → NotifyAdminAndStaff
- [ ] **AttendanceLate** → NotifyManager

---

### 2️⃣ GESTION HOSPITALISATION (Hospital Management)

#### A. Controllers

**Priorité:** 🔴 HAUTE

- [ ] **HospitalizationController** (déjà existe, à compléter)
  - [ ] `admitPatient()` - Admission patient
  - [ ] `dischargePatient()` - Sortie patient
  - [ ] `transfer()` - Transfert entre services
  - [ ] `updateStatus()` - Mise à jour statut
  - [ ] `billing()` - Facturation hospitalisation

- [ ] **HospitalRoomController** - Gestion salles
  - [ ] `index()` - Liste salles avec disponibilité
  - [ ] `available()` - Salles disponibles
  - [ ] `assignBed()` - Assigner lit à patient
  - [ ] `releaseBed()` - Libérer lit
  - [ ] `cleaning()` - Marquer nettoyage requis
  - [ ] `inventory()` - Gérer inventaire salle

- [ ] **EmergencyAdmissionController** - Urgences
  - [ ] `triage()` - Triage urgences (priorité)
  - [ ] `admit()` - Admission urgence
  - [ ] `transfer()` - Transfert vers hospitalisation
  - [ ] `queue()` - File d'attente urgences

- [ ] **OperatingRoomController** - Salles opération
  - [ ] `schedule()` - Planifier opération
  - [ ] `available()` - Disponibilités
  - [ ] `start()` - Démarrer opération
  - [ ] `complete()` - Terminer opération
  - [ ] `equipment()` - Gérer équipements

- [ ] **DeliveryRoomController** - Salles accouchement
  - [ ] `schedule()` - Planifier accouchement
  - [ ] `available()` - Disponibilités
  - [ ] `recordDelivery()` - Enregistrer accouchement
  - [ ] `postpartum()` - Suivi post-partum

#### B. Views Vue.js

**Hospitalisations:**
- [ ] `Admin/Hospitalizations/Index.vue` - Liste
- [ ] `Admin/Hospitalizations/Admit.vue` - Admission
- [ ] `Admin/Hospitalizations/Details.vue` - Détails
- [ ] `Admin/Hospitalizations/Discharge.vue` - Sortie
- [ ] `Admin/Hospitalizations/Transfer.vue` - Transfert

**Salles:**
- [ ] `Admin/Rooms/Index.vue` - Vue d'ensemble salles
- [ ] `Admin/Rooms/Availability.vue` - Disponibilités temps réel
- [ ] `Admin/Rooms/FloorPlan.vue` - Plan étages (visuel)
- [ ] `Admin/Rooms/Cleaning.vue` - Gestion nettoyage

**Salles Spécialisées:**
- [ ] `Admin/OperatingRooms/Index.vue` - Liste salles opération
- [ ] `Admin/OperatingRooms/Schedule.vue` - Planning opérations
- [ ] `Admin/DeliveryRooms/Index.vue` - Salles accouchement
- [ ] `Admin/Emergency/Dashboard.vue` - Dashboard urgences
- [ ] `Admin/Emergency/Triage.vue` - Triage urgences

#### C. Policies

- [ ] **HospitalizationPolicy**
  - [ ] `admit()` - Autoriser admission
  - [ ] `discharge()` - Autoriser sortie
  - [ ] `transfer()` - Autoriser transfert
  - [ ] `viewMedicalRecords()` - Voir dossiers

- [ ] **RoomPolicy**
  - [ ] `assignBed()` - Assigner lit
  - [ ] `manageCleaning()` - Gérer nettoyage
  - [ ] `manageInventory()` - Gérer inventaire

#### D. Observers

- [ ] **HospitalizationObserver**
  - [ ] `admitted()` - Assigner lit + notifier
  - [ ] `discharged()` - Libérer lit + générer facture + archiver
  - [ ] `transferred()` - Mettre à jour salles + notifier services

- [ ] **RoomObserver**
  - [ ] `bedAssigned()` - Mettre à jour disponibilité
  - [ ] `bedReleased()` - Déclencher nettoyage
  - [ ] `cleaningCompleted()` - Marquer disponible

#### E. Events

- [ ] **PatientAdmitted** → AssignBed, NotifyNursingStaff, CreateMedicalRecord
- [ ] **PatientDischarged** → ReleaseBed, GenerateInvoice, ArchiveRecords
- [ ] **BedAvailable** → NotifyAdmissions
- [ ] **CleaningRequired** → NotifyHousekeeping
- [ ] **EmergencyTriageHigh** → AlertEmergencyTeam

---

### 3️⃣ PARAMÈTRES APPLICATION (Settings)

#### A. Controller

**Priorité:** 🔴 HAUTE

- [ ] **ApplicationSettingsController** (existe, à compléter)
  - [ ] `index()` - Afficher paramètres actuels
  - [ ] `update()` - Mise à jour avec confirmation modale
  - [ ] `facilityTypeToggle()` - Passer Cabinet ↔ Clinique
  - [ ] `exportSettings()` - Export configuration
  - [ ] `importSettings()` - Import configuration

#### B. View Vue.js

- [ ] `Admin/Settings/Application.vue` (existe, à compléter)
  - [ ] Section "Type d'établissement" (Cabinet vs Clinique)
  - [ ] Section "Modules activés"
    - [ ] Toggle Hospitalisations
    - [ ] Toggle Salles opération
    - [ ] Toggle Salles accouchement
    - [ ] Toggle Urgences
    - [ ] Toggle Inventaire
  - [ ] Section "Tarification"
    - [ ] Taux TVA par défaut
    - [ ] Génération factures automatique
  - [ ] Section "Vacances du cabinet"
    - [ ] Dates de fermeture
    - [ ] Message d'absence
  - [ ] **Confirmation modale** pour chaque changement critique

#### C. Middleware

- [ ] **CheckFacilityFeature** - Vérifier module activé
  ```php
  Route::middleware(['facility:hospitalizations'])->group(...)
  ```

---

### 4️⃣ SYSTÈME DE TARIFICATION (Pricing)

#### A. Améliorer ServicePricing

**Priorité:** 🟡 MOYENNE (déjà partiellement fait)

- [ ] Ajouter catégories de services:
  - [ ] Consultations
  - [ ] Opérations chirurgicales
  - [ ] Accouchements
  - [ ] Examens
  - [ ] Soins infirmiers
  - [ ] Hospitalisation (par jour)

- [ ] Interface admin complète:
  - [ ] `Admin/Pricing/Operations.vue` - Prix opérations
  - [ ] `Admin/Pricing/Procedures.vue` - Prix procédures
  - [ ] `Admin/Pricing/Rooms.vue` - Prix chambres/jour

#### B. Améliorer Facturation Auto

- [ ] Étendre `InvoiceAutoGenerationService`:
  - [ ] Facturation hospitalisation (jours + services)
  - [ ] Facturation opérations
  - [ ] Facturation accouchements
  - [ ] Calcul automatique TVA par catégorie

---

### 5️⃣ SÉCURITÉ & CHIFFREMENT

#### A. Chiffrement Données Personnelles

**Priorité:** 🔴 HAUTE

- [ ] Étendre `PatientDataEncryptionService` (déjà créé)
- [ ] Chiffrer données Staff:
  - [ ] Nom, prénom
  - [ ] Adresse
  - [ ] Téléphone personnel
  - [ ] Numéro sécurité sociale
  - [ ] Coordonnées bancaires

- [ ] Chiffrer données Hospitalisation:
  - [ ] Notes médicales
  - [ ] Diagnostics
  - [ ] Traitements

- [ ] Observer pour chiffrement automatique:
  - [ ] **EncryptPersonalDataObserver**
  - [ ] Chiffrer à la création
  - [ ] Déchiffrer à la lecture (pour utilisateurs autorisés)

#### B. Audit Trail RGPD

- [ ] Créer `DataAccessLog` model
- [ ] Logger tous les accès aux données sensibles:
  - [ ] Qui a accédé
  - [ ] Quelles données
  - [ ] Quand
  - [ ] Pourquoi (contexte)
  - [ ] IP address

---

### 6️⃣ JOBS & CRON TASKS

#### A. Jobs à Créer

**Priorité:** 🟡 MOYENNE

- [ ] **SendStaffScheduleReminder** - Rappel planning (veille)
- [ ] **ProcessPendingLeaveRequests** - Alerter demandes en attente
- [ ] **CleanExpiredSessions** - Nettoyer sessions expirées
- [ ] **GenerateMonthlyReports** - Rapports mensuels auto
- [ ] **BackupDatabase** - Backup auto quotidien
- [ ] **CleanOldLogs** - Nettoyer vieux logs (> 90 jours)
- [ ] **SendBirthdayWishes** - Anniversaires personnel/patients
- [ ] **CheckRoomAvailability** - Vérifier disponibilités salles
- [ ] **ProcessHospitalizationBilling** - Facturation hospitalisations
- [ ] **SendAppointmentReminders** - Rappels RDV (déjà existe?)

#### B. Cron Schedule

```php
// Dans app/Console/Kernel.php

protected function schedule(Schedule $schedule)
{
    // Quotidien
    $schedule->job(new SendStaffScheduleReminder)->daily()->at('18:00');
    $schedule->job(new CleanExpiredSessions)->daily()->at('02:00');
    $schedule->job(new BackupDatabase)->daily()->at('03:00');
    $schedule->job(new ProcessHospitalizationBilling)->daily()->at('06:00');

    // Hebdomadaire
    $schedule->job(new CleanOldLogs)->weekly()->sundays()->at('04:00');
    $schedule->job(new GenerateMonthlyReports)->monthlyOn(1, '08:00');

    // Toutes les heures
    $schedule->job(new ProcessPendingLeaveRequests)->hourly();
    $schedule->job(new CheckRoomAvailability)->hourly();

    // Toutes les 15 minutes
    $schedule->job(new SendAppointmentReminders)->everyFifteenMinutes();
}
```

---

### 7️⃣ REDIS & QUEUES

#### A. Configuration Redis

**Priorité:** 🟡 MOYENNE

- [ ] Configurer Redis comme cache
- [ ] Configurer Redis comme session store
- [ ] Configurer Redis pour queues

```env
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

#### B. Jobs en Queue

- [ ] Tous les emails → Queue `emails`
- [ ] Notifications → Queue `notifications`
- [ ] Rapports → Queue `reports`
- [ ] Backups → Queue `backups`

```php
// Priorités de queues
php artisan queue:work --queue=high,default,low,emails
```

#### C. Failed Jobs Handler

- [ ] Créer `FailedJobHandler`
- [ ] Retry automatique (3 tentatives)
- [ ] Notification admin si échec permanent
- [ ] Dashboard failed jobs

---

### 8️⃣ DISPATCHERS & EVENTS

#### A. Event Service Provider

- [ ] Enregistrer tous les events/listeners
- [ ] Créer `EventServiceProvider` centralisé

```php
protected $listen = [
    StaffCreated::class => [
        SendWelcomeEmail::class,
        CreateUserAccount::class,
        NotifyManager::class,
    ],

    PatientAdmitted::class => [
        AssignHospitalBed::class,
        NotifyNursingStaff::class,
        CreateMedicalFile::class,
    ],

    LeaveApproved::class => [
        UpdateLeaveBalance::class,
        SendApprovalEmail::class,
        UpdateSchedule::class,
    ],

    RoomCleaningCompleted::class => [
        MarkRoomAvailable::class,
        NotifyAdmissions::class,
    ],
];
```

#### B. Dispatchers

- [ ] Utiliser `dispatch()` pour jobs asynchrones
- [ ] Utiliser `event()` pour événements
- [ ] Utiliser `broadcast()` pour temps réel

---

## 📅 PLANNING D'IMPLÉMENTATION

### Phase 1: Fondations (Semaine 1-2)
1. Paramètres Application (Settings)
2. Sécurité & Chiffrement
3. Redis & Queues
4. Policies de base

### Phase 2: Gestion Personnel (Semaine 3-4)
1. CRUD Staff complet
2. Emplois du temps
3. Gestion congés
4. Présences

### Phase 3: Gestion Hospitalisation (Semaine 5-7)
1. Admissions/Sorties
2. Gestion salles & lits
3. Salles opération
4. Salles accouchement
5. Urgences

### Phase 4: Automatisation (Semaine 8-9)
1. Observers
2. Events & Listeners
3. Cron Jobs
4. Rapports automatiques

### Phase 5: Tests & Documentation (Semaine 10)
1. Tests unitaires
2. Tests d'intégration
3. Documentation complète
4. Formation utilisateurs

---

## ✅ CHECKLIST DE VÉRIFICATION

Avant de commencer chaque module:
- [ ] Vérifier si modèle existe
- [ ] Vérifier si migration existe
- [ ] Vérifier si contrôleur existe
- [ ] Créer Policy
- [ ] Créer Observer si nécessaire
- [ ] Créer Events/Listeners
- [ ] Créer Views Vue.js
- [ ] Créer Tests
- [ ] Mettre à jour documentation

---

**Date de création:** 03 Novembre 2025
**Estimation totale:** 10 semaines
**Complexité:** 🔴 Élevée
**Priorité globale:** 🔴 HAUTE
