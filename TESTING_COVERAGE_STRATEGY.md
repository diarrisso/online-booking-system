# Stratégie de Couverture de Tests Complète

## Vue d'ensemble

Ce document définit la stratégie complète de tests pour le système de gestion de cabinet médical. L'objectif est d'atteindre une couverture de 90%+ avec des tests significatifs suivant les meilleures pratiques Laravel.

## Tests Existants (127 tests)

### ✅ Déjà Testés
- **Admin Controllers**: AppointmentController (14 tests), MedicalRecordController (14 tests), PatientController (17 tests)
- **API Mobile**: AuthTest (8 tests), AppointmentTest (7 tests)
- **Auth**: Login, Registration, Password Reset, Email Verification (18 tests)
- **Settings**: Profile Update, Password Update (6 tests)
- **Features**: Inventory (7 tests), Payment (6 tests), Patient Documents (6 tests)
- **Autres**: Role Permissions, Language Switching, Certificate Verification (27 tests)

## Tests à Créer

### 1. Admin Controllers (Priorité: HAUTE)

#### a) DashboardController
- ✅ Affichage des statistiques (revenus, patients, RDV)
- ✅ Filtrage par période
- ✅ Graphiques de données
- ✅ Autorisation admin uniquement

#### b) InvoiceController
- ✅ Liste des factures avec pagination
- ✅ Création de facture
- ✅ Génération PDF
- ✅ Envoi par email
- ✅ Marquage comme payée
- ✅ Export comptable

#### c) WaitingRoomController
- ✅ Liste des patients en attente
- ✅ Appel d'un patient
- ✅ Marquage comme traité
- ✅ Broadcasting en temps réel

#### d) MedicalInventoryController
- ✅ Gestion du stock
- ✅ Alertes de stock bas
- ✅ Ajustements de stock
- ✅ Historique des transactions

#### e) RecurringInvoiceController
- ✅ Création de facture récurrente
- ✅ Modification de fréquence
- ✅ Désactivation

#### f) AccountingExportController
- ✅ Export CSV
- ✅ Export Excel
- ✅ Filtrage par période

#### g) GdprController
- ✅ Export des données patient
- ✅ Anonymisation
- ✅ Suppression complète

#### h) AccessLogsController
- ✅ Consultation des logs GDPR
- ✅ Filtrage par utilisateur/action

### 2. Doctor Controllers (Priorité: HAUTE)

#### a) DashboardController
- ⬜ Statistiques du médecin
- ⬜ RDV du jour
- ⬜ Patients en attente

#### b) AppointmentController
- ⬜ Liste des RDV du médecin
- ⬜ Détails d'un RDV
- ⬜ Marquage comme complété

#### c) ConsultationController
- ⬜ Création de consultation
- ⬜ Ajout de notes médicales
- ⬜ Messages internes
- ⬜ Finalisation de consultation

#### d) PatientController
- ⬜ Liste des patients du médecin
- ⬜ Dossier médical complet
- ⬜ Historique des consultations

#### e) ProfileController
- ⬜ Mise à jour du profil médecin
- ⬜ Spécialités
- ⬜ Disponibilités

### 3. Patient Controllers (Priorité: MOYENNE)

#### a) PatientDashboardController
- ⬜ Affichage du dashboard patient
- ⬜ Prochains RDV
- ⬜ Documents récents

### 4. API Controllers (Priorité: HAUTE)

#### a) Api/Auth/Appointment/AppointmentController
- ⬜ Liste des types de RDV
- ⬜ Créneaux disponibles
- ⬜ Création de RDV

#### b) Api/Auth/Appointment/AppointmentTypeController
- ⬜ Liste des types avec durées/prix

#### c) Api/Auth/Appointment/InsuranceController
- ⬜ Vérification assurance
- ⬜ Détails assurance

#### d) Api/DoctorController
- ⬜ Liste des médecins disponibles
- ⬜ Disponibilités d'un médecin

#### e) Api/LanguageController
- ⬜ Changement de langue API

#### f) Api/PatientDocumentController
- ⬜ Upload de document
- ⬜ Liste des documents
- ⬜ Téléchargement

#### g) Api/PatientProfileController
- ⬜ Consultation profil
- ⬜ Mise à jour profil

#### h) Api/UserAppointmentController
- ⬜ Liste RDV utilisateur
- ⬜ Annulation RDV

#### i) Api/Settings/MessageController
- ⬜ Envoi de message
- ⬜ Liste des messages
- ⬜ Marquage comme lu

#### j) Api/Settings/TwoFactorController
- ⬜ Activation 2FA
- ⬜ Vérification code
- ⬜ Désactivation 2FA

#### k) Api/Settings/VideoConferenceController
- ⬜ Création de salle
- ⬜ Rejoindre consultation vidéo
- ⬜ Fin de consultation

#### l) Api/Mobile/DocumentController
- ⬜ Upload document mobile
- ⬜ Liste documents mobile

#### m) Api/Mobile/ProfileController
- ⬜ Mise à jour profil mobile

### 5. Services (Priorité: HAUTE)

#### a) PdfGeneratorService
- ⬜ Génération de prescription
- ⬜ Génération de certificat médical
- ⬜ Génération de facture
- ⬜ Génération d'ordonnance
- ⬜ QR Code présent
- ⬜ Watermark appliqué

#### b) NotificationService
- ⬜ Envoi email de confirmation RDV
- ⬜ Envoi SMS de rappel
- ⬜ Notification de document
- ⬜ Notification de résultat
- ⬜ Bulk notifications

#### c) SmsService
- ⬜ Envoi SMS simple
- ⬜ Vérification numéro
- ⬜ Gestion des erreurs d'envoi

#### d) CacheService
- ⬜ Mise en cache des données
- ⬜ Invalidation du cache
- ⬜ Cache warmup

#### e) AvatarService
- ⬜ Génération d'avatar
- ⬜ Upload d'avatar
- ⬜ Redimensionnement

### 6. Events & Broadcasting (Priorité: MOYENNE)

#### a) WaitingRoomUpdated
- ⬜ Broadcasting sur bon channel
- ⬜ Données correctes transmises

#### b) PatientCalled
- ⬜ Notification patient
- ⬜ Broadcasting salle d'attente

#### c) PatientCheckedIn
- ⬜ Mise à jour queue
- ⬜ Broadcasting en temps réel

#### d) AppointmentCompleted
- ⬜ Envoi email de confirmation
- ⬜ Mise à jour statut

### 7. Jobs (Priorité: HAUTE)

#### a) SendAppointmentReminders
- ⬜ Envoi reminders 24h avant
- ⬜ Filtrage RDV confirmés
- ⬜ Gestion des erreurs d'envoi
- ⬜ Logging des envois

#### b) GenerateRecurringInvoices
- ⬜ Génération mensuelle
- ⬜ Génération annuelle
- ⬜ Calcul des montants
- ⬜ Envoi automatique

### 8. Middlewares (Priorité: MOYENNE)

#### a) CheckRole
- ⬜ Vérification rôle admin
- ⬜ Vérification rôle doctor
- ⬜ Vérification rôle patient
- ⬜ Redirection si non autorisé

#### b) CheckPermission
- ⬜ Vérification permission spécifique
- ⬜ Blocage si non autorisé

#### c) SetLocale
- ⬜ Application de la locale
- ⬜ Priorité user > session > default

#### d) AppointementConfirmMiddleware
- ⬜ Vérification de disponibilité
- ⬜ Prévention double booking

### 9. Models (Priorité: BASSE)

#### Tests de Relations
- ⬜ Toutes les relations belongsTo
- ⬜ Toutes les relations hasMany
- ⬜ Relations polymorphiques

#### Tests de Scopes
- ⬜ Scopes de filtrage
- ⬜ Scopes de recherche

#### Tests d'Accessors/Mutators
- ⬜ Formatage des données
- ⬜ Calculs automatiques

### 10. Form Requests (Priorité: MOYENNE)

- ⬜ Validation des champs requis
- ⬜ Validation des formats
- ⬜ Messages d'erreur personnalisés
- ⬜ Règles conditionnelles

## Conventions de Tests

### Structure des Tests
```php
it('describes what the test does', function () {
    // Arrange - Setup test data
    $user = User::factory()->create();

    // Act - Perform the action
    $response = $this->actingAs($user)->get('/endpoint');

    // Assert - Verify the result
    $response->assertSuccessful();
});
```

### Bonnes Pratiques
1. **Un test = une assertion principale**
2. **Noms descriptifs en anglais**
3. **Utiliser les factories pour les données**
4. **Tester les cas limites et erreurs**
5. **Mocker les services externes (email, SMS)**
6. **Utiliser les assertions spécifiques Laravel**
7. **Tester l'autorisation (permissions/rôles)**
8. **Vérifier les side effects (emails, jobs, events)**

### Assertions Laravel à Privilégier
```php
// HTTP Responses
$response->assertSuccessful();        // 2xx
$response->assertOk();                // 200
$response->assertCreated();           // 201
$response->assertNoContent();         // 204
$response->assertForbidden();         // 403
$response->assertNotFound();          // 404
$response->assertUnprocessable();     // 422

// Inertia
$response->assertInertia(fn ($page) => $page
    ->component('Admin/Dashboard')
    ->has('stats')
);

// Database
$this->assertDatabaseHas('patients', ['email' => 'test@example.com']);
$this->assertDatabaseMissing('patients', ['id' => 999]);
$this->assertSoftDeleted('patients', ['id' => 1]);

// Jobs & Events
Queue::assertPushed(SendAppointmentReminders::class);
Event::assertDispatched(WaitingRoomUpdated::class);
Mail::assertSent(AppointmentConfirmationMail::class);
```

### Organisation des Fichiers
```
tests/
├── Feature/
│   ├── Admin/                    # Tests contrôleurs admin
│   ├── Doctor/                   # Tests contrôleurs doctor
│   ├── Patient/                  # Tests contrôleurs patient
│   ├── Api/                      # Tests API
│   │   ├── Auth/                 # Auth API
│   │   ├── Mobile/               # Mobile API
│   │   └── Settings/             # Settings API
│   ├── Services/                 # Tests services
│   ├── Jobs/                     # Tests jobs
│   ├── Events/                   # Tests events
│   └── Middleware/               # Tests middleware
└── Unit/
    ├── Models/                   # Tests models
    ├── Services/                 # Tests unitaires services
    └── Helpers/                  # Tests helpers
```

## Plan d'Exécution

### Phase 1: Tests Critiques (Priorité HAUTE)
1. Admin Controllers manquants (6 contrôleurs)
2. Doctor Controllers (5 contrôleurs)
3. API Auth/Appointments (3 contrôleurs)
4. Services (PdfGenerator, Notification, SMS)
5. Jobs (Reminders, Recurring Invoices)

**Estimation: 150+ tests**

### Phase 2: Tests API (Priorité HAUTE)
1. API Settings (3 contrôleurs)
2. API Documents & Profile (3 contrôleurs)
3. API Mobile manquants (2 contrôleurs)

**Estimation: 40+ tests**

### Phase 3: Tests Système (Priorité MOYENNE)
1. Events & Broadcasting (4 events)
2. Middlewares (4 middlewares)
3. Patient Controllers (1 contrôleur)

**Estimation: 30+ tests**

### Phase 4: Tests Unitaires (Priorité BASSE)
1. Models Relations
2. Form Requests
3. Helpers

**Estimation: 50+ tests**

## Objectifs de Couverture

- **Total tests actuels**: 127
- **Tests à ajouter**: ~270
- **Total visé**: ~400 tests
- **Couverture visée**: 90%+

## Commandes Utiles

```bash
# Exécuter tous les tests
php artisan test

# Tests avec couverture
php artisan test --coverage

# Tests d'un groupe spécifique
php artisan test --group=admin
php artisan test --group=doctor
php artisan test --group=api

# Tests en parallèle
php artisan test --parallel

# Tests avec filtre
php artisan test --filter=AppointmentTest
```

## Notes Importantes

1. **Toujours mocker les services externes** (email, SMS, APIs tierces)
2. **Utiliser RefreshDatabase** pour isolation des tests
3. **Utiliser les factories** pour générer des données
4. **Tester les autorisations** (rôles et permissions)
5. **Vérifier les side effects** (emails envoyés, jobs dispatchés, events broadcastés)
6. **Formatter avec Pint** avant commit: `vendor/bin/pint tests/`

---

**Dernière mise à jour**: 2025-10-22
**Statut**: En cours d'implémentation
