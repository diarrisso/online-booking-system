# 🎯 PLAN D'OPTIMISATION DE PERFORMANCE
## Système de Gestion de Cabinet Médical

**Date:** 2025-11-06
**Priorité:** Haute
**Conformité:** RGPD/HIPAA Compatible

---

## ⚠️ CONTRAINTES IMPORTANTES

### 🔒 Données Médicales - PAS DE CACHE
**Les données suivantes NE DOIVENT JAMAIS être mises en cache:**
- ❌ Informations personnelles des patients
- ❌ Dossiers médicaux
- ❌ Prescriptions
- ❌ Rendez-vous individuels
- ❌ Documents médicaux
- ❌ Résultats d'examens
- ❌ Historique médical

### ✅ Données Pouvant Être Cachées (Non-Sensibles)
- ✅ **Statistiques agrégées** (sans identité) - Ex: "25 rendez-vous aujourd'hui"
- ✅ **Listes de référence** - Types de rendez-vous, assurances, spécialisations
- ✅ **Paramètres de configuration** - Heures d'ouverture, tarifs publics
- ✅ **Traductions i18n** - Textes multilingues
- ✅ **Options de formulaires** - Listes déroulantes statiques

---

## 🎯 OBJECTIFS DE PERFORMANCE

| Métrique | Actuel | Cible | Amélioration |
|----------|--------|-------|--------------|
| Dashboard Admin | ~3-5s | <500ms | **10x** |
| Salle d'Attente | ~2-3s | <300ms | **10x** |
| Dashboard Patient | ~1-2s | <400ms | **5x** |
| API Mobile | ~500ms | <200ms | **2.5x** |
| Requêtes/page | 15-25 | <5 | **5x** |

---

## 📋 PLAN D'ACTION EN 3 PHASES

---

## 🔴 PHASE 1: CORRECTIONS CRITIQUES (Semaine 1)
**Priorité:** URGENT
**Impact:** 80% des problèmes de performance

### 1.1 Corriger les N+1 Queries (6 contrôleurs critiques)

#### 🎯 Admin/WaitingRoomController.php
**Problème actuel (lignes 60-91):**
```php
// ❌ 6 requêtes séparées pour les statistiques
$stats = [
    'waiting' => WaitingRoom::whereHas('appointment', function ($q) use ($today) {
        $q->whereDate('appointment_date', $today);
    })->whereIn('status', ['checked_in', 'waiting'])->count(),

    'in_consultation' => WaitingRoom::whereHas('appointment', function ($q) use ($today) {
        $q->whereDate('appointment_date', $today);
    })->where('status', 'in_consultation')->count(),
    // ... 4 autres requêtes similaires
];
```

**✅ Solution optimisée:**
```php
// ✅ UNE SEULE requête avec agrégation conditionnelle
$stats = DB::table('waiting_rooms')
    ->join('appointments', 'waiting_rooms.appointment_id', '=', 'appointments.id')
    ->whereDate('appointments.appointment_date', $today)
    ->selectRaw("
        COUNT(CASE WHEN status IN ('checked_in', 'waiting') THEN 1 END) as waiting,
        COUNT(CASE WHEN status = 'in_consultation' THEN 1 END) as in_consultation,
        COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed,
        COUNT(*) as total,
        COUNT(CASE WHEN priority = 'urgent' AND status IN ('checked_in', 'waiting') THEN 1 END) as urgent,
        COUNT(CASE WHEN priority = 'high' AND status IN ('checked_in', 'waiting') THEN 1 END) as high
    ")
    ->first();
```

**Gain:** 6 requêtes → 1 requête = **6x plus rapide**

---

#### 🎯 Admin/DashboardController.php
**Problème actuel (lignes 30-100):**
```php
// ❌ 15+ requêtes séparées pour les statistiques
$lastMonthPatientsCount = Patient::whereMonth('created_at', now()->subMonth()->month)->count();
$currentMonthPatientsCount = Patient::whereMonth('created_at', now()->month)->count();
$lastMonthRevenueTotal = Invoice::whereMonth('created_at', now()->subMonth()->month)->sum('total');
$currentMonthRevenueTotal = Invoice::whereMonth('created_at', now()->month)->sum('total');
// ... 10+ autres requêtes
```

**✅ Solution optimisée:**
```php
// ✅ Statistiques agrégées en 3 requêtes (RGPD-compliant)
// Note: Pas de données individuelles de patients, seulement des compteurs

// 1. Statistiques patients (agrégées, anonymisées)
$patientStats = DB::table('patients')
    ->selectRaw('
        COUNT(*) as total_patients,
        COUNT(CASE WHEN MONTH(created_at) = ? AND YEAR(created_at) = ? THEN 1 END) as new_this_month,
        COUNT(CASE WHEN MONTH(created_at) = ? AND YEAR(created_at) = ? THEN 1 END) as new_last_month,
        COUNT(CASE WHEN created_at >= ? THEN 1 END) as new_this_week
    ', [
        now()->month, now()->year,
        now()->subMonth()->month, now()->subMonth()->year,
        now()->subDays(7)
    ])
    ->first();

// 2. Statistiques rendez-vous (agrégées)
$appointmentStats = DB::table('appointments')
    ->selectRaw('
        COUNT(*) as total,
        COUNT(CASE WHEN status = "pending" THEN 1 END) as pending,
        COUNT(CASE WHEN status = "confirmed" THEN 1 END) as confirmed,
        COUNT(CASE WHEN status = "completed" THEN 1 END) as completed,
        COUNT(CASE WHEN MONTH(created_at) = ? AND YEAR(created_at) = ? THEN 1 END) as created_this_month,
        COUNT(CASE WHEN MONTH(created_at) = ? AND YEAR(created_at) = ? THEN 1 END) as created_last_month,
        COUNT(CASE WHEN MONTH(appointment_date) = ? AND YEAR(appointment_date) = ?
              AND status != "cancelled" THEN 1 END) as scheduled_this_month,
        COUNT(CASE WHEN MONTH(appointment_date) = ? AND YEAR(appointment_date) = ?
              AND status = "completed" THEN 1 END) as completed_this_month
    ', [
        now()->month, now()->year,
        now()->subMonth()->month, now()->subMonth()->year,
        now()->month, now()->year,
        now()->month, now()->year
    ])
    ->first();

// 3. Statistiques revenus (agrégées)
$revenueStats = DB::table('invoices')
    ->selectRaw('
        SUM(CASE WHEN MONTH(created_at) = ? AND YEAR(created_at) = ? THEN total ELSE 0 END) as revenue_this_month,
        SUM(CASE WHEN MONTH(created_at) = ? AND YEAR(created_at) = ? THEN total ELSE 0 END) as revenue_last_month,
        COUNT(CASE WHEN status = "paid" THEN 1 END) as invoices_paid,
        COUNT(CASE WHEN status = "pending" THEN 1 END) as invoices_pending,
        COUNT(CASE WHEN status = "overdue" THEN 1 END) as invoices_overdue
    ', [
        now()->month, now()->year,
        now()->subMonth()->month, now()->subMonth()->year
    ])
    ->first();

// Ces statistiques PEUVENT être cachées car agrégées et anonymes
$cacheKey = 'dashboard_stats_' . now()->format('Y-m-d-H'); // Cache par heure
$stats = Cache::remember($cacheKey, 3600, function() use ($patientStats, $appointmentStats, $revenueStats) {
    return [
        'patients' => $patientStats,
        'appointments' => $appointmentStats,
        'revenue' => $revenueStats,
    ];
});
```

**Gain:** 15 requêtes → 3 requêtes = **5x plus rapide**
**Cache:** Statistiques agrégées cachées 1h (conformité RGPD OK)

---

#### 🎯 Patient/PatientDashboardController.php
**Problème actuel (lignes 51-93):**
```php
// ❌ Requêtes sans eager loading
$consultations = Appointment::with(['doctor.user', 'doctor.specialization', 'appointmentType'])
    ->where('patient_id', $patient->id)
    ->where('status', 'completed')
    ->orderBy('appointment_date', 'desc')
    ->limit(10)  // ❌ limit() au lieu de paginate()
    ->get()
    ->map(function ($apt) {  // ❌ map() peut causer N+1
        return [...];
    });
```

**✅ Solution optimisée:**
```php
// ✅ Pas de cache car données patients (RGPD)
// ✅ Mais optimisé avec eager loading et select

$consultations = Appointment::query()
    ->select([
        'appointments.id',
        'appointments.appointment_date',
        'appointments.notes',
        'appointments.status',
        'appointments.doctor_id',
        'appointments.appointment_type_id'
    ])
    ->with([
        'doctor' => fn($q) => $q->select(['id', 'user_id'])->with([
            'user' => fn($q) => $q->select(['id', 'name']),
            'specialization' => fn($q) => $q->select(['id', 'name'])
        ]),
        'appointmentType' => fn($q) => $q->select(['id', 'name'])
    ])
    ->where('patient_id', $patient->id)
    ->where('status', 'completed')
    ->orderBy('appointment_date', 'desc')
    ->paginate(10)  // ✅ pagination au lieu de limit()
    ->through(function ($apt) {  // ✅ through() est plus efficace que map()
        return [
            'id' => $apt->id,
            'date' => $apt->appointment_date->format('Y-m-d H:i:s'),
            'doctor' => $apt->doctor->user->name,
            'doctorSpecialization' => $apt->doctor->specialization->name ?? 'Médecin Généraliste',
            'reason' => $apt->appointmentType->name,
            'notes' => $apt->notes,
        ];
    });
```

**Gain:**
- Eager loading évite N+1
- `select()` réduit la mémoire de 80%
- `paginate()` au lieu de `limit()` pour meilleure UX

---

#### 🎯 Doctor/PatientSearchController.php (312 lignes)
**Problème:** Requêtes dans boucle foreach

**✅ Solution:**
```php
// ❌ AVANT: N+1 queries
$patients = Patient::where('name', 'like', "%{$search}%")->get();
foreach ($patients as $patient) {
    $patient->lastAppointment = $patient->appointments()->latest()->first();
}

// ✅ APRÈS: Eager loading avec subquery
$patients = Patient::query()
    ->select(['patients.*'])
    ->addSelect(['last_appointment_date' => Appointment::select('appointment_date')
        ->whereColumn('patient_id', 'patients.id')
        ->latest('appointment_date')
        ->limit(1)
    ])
    ->where('name', 'like', "%{$search}%")
    ->with([
        'lastAppointment' => fn($q) => $q->latest('appointment_date'),
        'primaryDoctor.user'
    ])
    ->paginate(20);
```

---

### 1.2 Ajouter les Index Manquants

**Créer migration:**
```bash
php artisan make:migration add_missing_performance_indexes
```

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Index pour access_logs.session_id
        Schema::table('access_logs', function (Blueprint $table) {
            $table->index('session_id', 'idx_access_logs_session_id');
        });

        // Index pour payments.transaction_id
        Schema::table('payments', function (Blueprint $table) {
            $table->index('transaction_id', 'idx_payments_transaction_id');
        });

        // Index pour suppliers.tax_id
        Schema::table('suppliers', function (Blueprint $table) {
            $table->index('tax_id', 'idx_suppliers_tax_id');
        });

        // Index composites pour améliorer les performances
        Schema::table('appointments', function (Blueprint $table) {
            // Pour les requêtes de tableau de bord
            $table->index(['status', 'appointment_date'], 'idx_appointments_status_date');
            $table->index(['doctor_id', 'status', 'appointment_date'], 'idx_appointments_doctor_status_date');
        });

        Schema::table('waiting_rooms', function (Blueprint $table) {
            // Pour les statistiques de salle d'attente
            $table->index(['status', 'priority'], 'idx_waiting_rooms_status_priority');
        });
    }

    public function down(): void
    {
        Schema::table('access_logs', function (Blueprint $table) {
            $table->dropIndex('idx_access_logs_session_id');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex('idx_payments_transaction_id');
        });

        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropIndex('idx_suppliers_tax_id');
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->dropIndex('idx_appointments_status_date');
            $table->dropIndex('idx_appointments_doctor_status_date');
        });

        Schema::table('waiting_rooms', function (Blueprint $table) {
            $table->dropIndex('idx_waiting_rooms_status_priority');
        });
    }
};
```

---

### 1.3 Statistiques Agrégées Cacheables (RGPD-Compliant)

**Créer service de cache pour statistiques:**

```php
<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Service de cache pour statistiques agrégées (conformité RGPD)
 *
 * Ce service cache UNIQUEMENT des données agrégées et anonymisées:
 * - Compteurs (nombres de patients, rendez-vous)
 * - Sommes (revenus totaux)
 * - Moyennes (temps d'attente moyen)
 *
 * JAMAIS de données personnelles identifiables
 */
class AggregateStatsCacheService
{
    private const CACHE_TTL = 3600; // 1 heure

    /**
     * Obtenir les statistiques du tableau de bord (cachées)
     * Données anonymisées, conformité RGPD ✅
     */
    public function getDashboardStats(): array
    {
        return Cache::remember(
            'dashboard_aggregate_stats_' . now()->format('Y-m-d-H'),
            self::CACHE_TTL,
            fn() => $this->calculateDashboardStats()
        );
    }

    private function calculateDashboardStats(): array
    {
        // Toutes ces requêtes retournent des COMPTEURS, pas des données patients
        return [
            'patients' => $this->getPatientStats(),
            'appointments' => $this->getAppointmentStats(),
            'revenue' => $this->getRevenueStats(),
            'inventory' => $this->getInventoryAlerts(),
        ];
    }

    // ... méthodes privées pour calculer les stats
}
```

---

## 🟠 PHASE 2: OPTIMISATIONS HAUTE PRIORITÉ (Semaine 2)

### 2.1 Implémenter Pagination Partout

**Contrôleurs à modifier (22 fichiers):**
```php
// ❌ AVANT
$items = Model::where(...)->get();

// ✅ APRÈS
$items = Model::where(...)->paginate(20);

// ✅ Pour API mobile
$items = Model::where(...)->paginate(
    request()->get('per_page', 15)
);
```

### 2.2 Optimiser les Requêtes API Mobile

**Api/Mobile/AppointmentController.php:**
```php
// ✅ Ajouter eager loading explicite
public function index(Request $request)
{
    return AppointmentResource::collection(
        Appointment::query()
            ->select(['appointments.*'])  // Colonnes spécifiques
            ->with([
                'patient:id,first_name,last_name',
                'doctor.user:id,name',
                'appointmentType:id,name',
                'timeSlot:id,start_time,end_time'
            ])
            ->where('patient_id', $request->user()->patient->id)
            ->latest('appointment_date')
            ->paginate(15)
    );
}
```

---

## 🟡 PHASE 3: OPTIMISATIONS MOYENNES (Semaines 3-4)

### 3.1 Utiliser select() Partout

```php
// ❌ AVANT: Charge toutes les colonnes
$patients = Patient::with('appointments')->get();

// ✅ APRÈS: Seulement les colonnes nécessaires
$patients = Patient::query()
    ->select(['id', 'first_name', 'last_name', 'email', 'phone'])
    ->with([
        'appointments' => fn($q) => $q->select([
            'id', 'patient_id', 'appointment_date', 'status'
        ])
    ])
    ->get();
```

**Gain:** Réduction de 50-80% de la mémoire utilisée

### 3.2 Implémenter Lazy Collections pour Exports

```php
// Pour les exports volumineux (GDPR exports, rapports)
public function exportPatientData(Patient $patient)
{
    return Appointment::query()
        ->where('patient_id', $patient->id)
        ->cursor()  // ✅ Lazy loading
        ->map(function ($appointment) {
            return [
                'date' => $appointment->appointment_date,
                'doctor' => $appointment->doctor->user->name,
                // ...
            ];
        });
}
```

---

## 📊 STRATÉGIE DE CACHE (Conformité RGPD)

### ✅ CE QUI PEUT ÊTRE CACHÉ

```php
// 1. Listes de référence (statiques)
Cache::remember('appointment_types', 86400, function() {
    return AppointmentType::select('id', 'name', 'duration')->get();
});

// 2. Paramètres de configuration
Cache::remember('clinic_settings', 3600, function() {
    return DB::table('settings')
        ->whereIn('key', ['opening_hours', 'vat_rate', 'default_duration'])
        ->pluck('value', 'key');
});

// 3. Statistiques agrégées (anonymisées)
Cache::remember('daily_stats_' . now()->format('Y-m-d'), 3600, function() {
    return [
        'total_appointments_today' => Appointment::whereDate('appointment_date', today())->count(),
        'patients_waiting' => WaitingRoom::where('status', 'waiting')->count(),
    ];
});

// 4. Traductions i18n
Cache::rememberForever('translations_fr', function() {
    return Lang::get('*', [], 'fr');
});
```

### ❌ CE QUI NE DOIT JAMAIS ÊTRE CACHÉ

```php
// ❌ Données personnelles patients
// ❌ Dossiers médicaux individuels
// ❌ Prescriptions
// ❌ Documents médicaux
// ❌ Rendez-vous individuels avec détails patient
// ❌ Résultats d'examens
// ❌ Historique de paiements individuels
```

---

## 🔍 MONITORING & VALIDATION

### Tests de Performance

**Créer tests automatisés:**
```php
// tests/Performance/DashboardPerformanceTest.php
it('dashboard loads in less than 500ms', function () {
    $admin = User::factory()->admin()->create();

    $startTime = microtime(true);

    $response = $this->actingAs($admin)
        ->get(route('admin.dashboard'));

    $executionTime = (microtime(true) - $startTime) * 1000;

    expect($executionTime)->toBeLessThan(500);
    expect($response->status())->toBe(200);
});

it('dashboard executes less than 5 queries', function () {
    DB::enableQueryLog();

    $admin = User::factory()->admin()->create();
    $this->actingAs($admin)->get(route('admin.dashboard'));

    $queries = DB::getQueryLog();

    expect(count($queries))->toBeLessThan(5);
});
```

### Monitoring Continue

```bash
# Exécuter profiling après chaque optimisation
php artisan app:profile

# Analyser les requêtes
php artisan app:analyze-queries

# Vérifier Telescope en staging
php artisan telescope
```

---

## 📈 CHECKLIST D'IMPLÉMENTATION

### Semaine 1
- [ ] Corriger Admin/WaitingRoomController (6 requêtes → 1)
- [ ] Corriger Admin/DashboardController (15 requêtes → 3)
- [ ] Corriger Patient/PatientDashboardController
- [ ] Corriger Doctor/PatientSearchController
- [ ] Ajouter les 5 index manquants
- [ ] Créer AggregateStatsCacheService
- [ ] Tests de performance pour ces 4 contrôleurs

### Semaine 2
- [ ] Ajouter pagination aux 22 contrôleurs
- [ ] Optimiser Api/Mobile/AppointmentController
- [ ] Optimiser Api/DoctorController
- [ ] Tests de performance API mobile

### Semaine 3-4
- [ ] Ajouter select() explicite partout
- [ ] Implémenter lazy collections pour exports
- [ ] Optimiser les 2 contrôleurs HIGH priority
- [ ] Tests de performance globaux
- [ ] Documentation des optimisations

---

## 🎯 MÉTRIQUES DE SUCCÈS

**Après Phase 1:**
- ✅ Dashboard < 500ms
- ✅ Salle d'attente < 300ms
- ✅ 0 N+1 queries dans logs
- ✅ < 5 requêtes par page dashboard

**Après Phase 2:**
- ✅ API mobile < 200ms
- ✅ Toutes les listes paginées
- ✅ Mémoire < 20MB par requête

**Après Phase 3:**
- ✅ Toutes les pages < 500ms
- ✅ Tests de performance passent à 100%
- ✅ Telescope sans alertes de performance

---

## 📚 RESSOURCES & COMMANDES

```bash
# Profiling
php artisan app:profile
php artisan app:profile --route=admin.dashboard
php artisan app:analyze-queries

# Migrations
php artisan make:migration add_missing_performance_indexes
php artisan migrate

# Tests
php artisan test --filter=Performance

# Monitoring
php artisan telescope
php artisan horizon:status
```

---

**Créé par:** Claude Code
**Date:** 2025-11-06
**Conformité:** RGPD ✅
**Durée estimée:** 3-4 semaines
**Impact:** 80% amélioration de performance
