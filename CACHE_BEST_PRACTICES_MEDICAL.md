# 🔐 Bonnes Pratiques Cache - Données Médicales

## ⚠️ RÈGLE FONDAMENTALE RGPD

**NE JAMAIS mettre en cache des données personnelles identifiables (PII) ou des données médicales sensibles !**

---

## ❌ CE QU'IL NE FAUT PAS CACHER

### Données Patients (PII)
```php
// ❌ INTERDIT
Cache::put('patient_' . $id, $patient); // Contient nom, adresse, téléphone
Cache::remember('patient_list', 3600, fn() => Patient::all());
```

### Données Médicales Sensibles
```php
// ❌ INTERDIT
Cache::put('medical_record_' . $id, $medicalRecord);
Cache::put('prescriptions_' . $patientId, $prescriptions);
Cache::put('consultations_' . $patientId, $consultations);
Cache::put('laboratory_results_' . $patientId, $results);
Cache::put('invoices_' . $patientId, $invoices);
```

### Données Personnelles Staff
```php
// ❌ INTERDIT
Cache::put('staff_' . $id, $staff); // Contient salaire, SSN, etc.
```

---

## ✅ CE QUI PEUT ÊTRE CACHÉ (Non-Sensible)

### 1. Listes de Référence (Statiques)

```php
// ✅ OK - Listes publiques sans PII
Cache::remember('appointment_types', 86400, function () {
    return AppointmentType::select('id', 'name', 'duration', 'price')
        ->where('is_active', true)
        ->get();
});

Cache::remember('departments', 86400, function () {
    return Department::select('id', 'name', 'description')->get();
});

Cache::remember('medical_specialties', 86400, function () {
    return Specialty::all();
});
```

### 2. Statistiques Anonymisées (Agrégées)

```php
// ✅ OK - Statistiques sans identification
Cache::remember('dashboard_stats_global', 600, function () {
    return [
        'total_appointments_today' => Appointment::whereDate('date', today())->count(),
        'total_active_patients' => Patient::where('status', 'active')->count(),
        'revenue_this_month' => Invoice::whereMonth('created_at', now()->month)->sum('total'),
        // PAS de noms, emails, ou données identifiables
    ];
});
```

### 3. Configuration Application

```php
// ✅ OK - Configuration système
Cache::remember('application_settings', 3600, function () {
    return ApplicationSettings::current();
});

Cache::remember('business_hours', 86400, function () {
    return ApplicationSettings::current()->business_hours;
});
```

### 4. Listes de Médecins (Informations Publiques Uniquement)

```php
// ✅ OK - Données publiques limitées
Cache::remember('active_doctors_public', 1800, function () {
    return Doctor::with('specialties')
        ->select('id', 'user_id', 'specialization', 'is_available')
        ->where('status', 'active')
        ->get()
        ->map(function ($doctor) {
            return [
                'id' => $doctor->id,
                'name' => $doctor->user->name, // Nom public OK
                'specialization' => $doctor->specialization,
                'is_available' => $doctor->is_available,
                // PAS d'adresse, téléphone personnel, email privé
            ];
        });
});
```

### 5. Créneaux Horaires Disponibles

```php
// ✅ OK - Disponibilités sans données patients
Cache::remember('available_slots_' . $doctorId . '_' . $date, 900, function () use ($doctorId, $date) {
    return TimeSlot::where('doctor_id', $doctorId)
        ->whereDate('date', $date)
        ->where('is_available', true)
        ->select('id', 'start_time', 'end_time')
        ->get();
});
```

### 6. Compteurs et Métriques

```php
// ✅ OK - Métriques agrégées
Cache::remember('appointments_count_today', 300, function () {
    return Appointment::whereDate('date', today())->count();
});

Cache::remember('waiting_room_count', 60, function () {
    return WaitingRoomQueue::where('status', 'waiting')->count();
});
```

---

## 🛡️ Stratégies de Cache Sécurisées

### A. Cache avec Chiffrement (Si Nécessaire)

```php
use Illuminate\Support\Facades\Crypt;

// Si vraiment nécessaire (éviter autant que possible)
$encryptedData = Crypt::encryptString(json_encode($sensitiveData));
Cache::put('encrypted_key_' . $id, $encryptedData, 60); // Courte durée

// Lecture
$decrypted = json_decode(Crypt::decryptString(Cache::get('encrypted_key_' . $id)));
```

### B. Cache Par Utilisateur (Session Scope)

```php
// Cache limité à l'utilisateur authentifié
Cache::remember('user_permissions_' . auth()->id(), 3600, function () {
    return auth()->user()->permissions()->pluck('name');
});

Cache::remember('user_roles_' . auth()->id(), 3600, function () {
    return auth()->user()->roles()->pluck('name');
});
```

### C. Courte Durée pour Données Semi-Sensibles

```php
// Si cache nécessaire, durée très courte (1-5 minutes)
Cache::remember('temp_data_' . $userId, 60, function () use ($userId) {
    // Données avec TTL court
});
```

---

## 📋 Checklist RGPD pour Cache

Avant de mettre des données en cache, vérifier :

- [ ] Les données ne contiennent aucune PII (nom, email, téléphone, adresse)
- [ ] Les données ne contiennent aucune donnée médicale (diagnostics, prescriptions)
- [ ] Les données ne contiennent aucune donnée financière personnelle (salaires, comptes bancaires)
- [ ] Les données sont publiques ou agrégées/anonymisées
- [ ] La durée de cache est appropriée (courte pour données sensibles)
- [ ] Le cache peut être effacé facilement (compliance RGPD droit à l'oubli)

---

## 🔧 Configuration Redis pour Sécurité Maximale

### 1. Activer Mot de Passe Redis

```bash
# Dans /etc/redis/redis.conf
requirepass VotreMotDePasseComplexe123!
```

### 2. Bind Localhost Uniquement

```bash
bind 127.0.0.1 ::1
protected-mode yes
```

### 3. Désactiver Commandes Dangereuses

```bash
rename-command FLUSHDB ""
rename-command FLUSHALL ""
rename-command KEYS ""
rename-command CONFIG "CONFIG_abc123"
```

### 4. Limite Mémoire

```bash
maxmemory 256mb
maxmemory-policy allkeys-lru
```

---

## 📊 Exemples Complets Par Module

### Module Appointments (Rendez-vous)

```php
// ✅ OK
Cache::remember('appointment_types', 86400, fn() =>
    AppointmentType::select('id', 'name', 'duration')->get()
);

// ❌ INTERDIT
Cache::remember('appointments_patient_' . $patientId, 3600, fn() =>
    Appointment::where('patient_id', $patientId)->with('patient')->get()
);
```

### Module Dashboard

```php
// ✅ OK - Statistiques agrégées
Cache::remember('dashboard_today_stats', 300, function () {
    return [
        'appointments_today' => Appointment::whereDate('date', today())->count(),
        'consultations_completed' => Consultation::whereDate('date', today())
            ->where('status', 'completed')->count(),
        'revenue_today' => Payment::whereDate('created_at', today())->sum('amount'),
        'patients_waiting' => WaitingRoomQueue::where('status', 'waiting')->count(),
    ];
});

// ❌ INTERDIT - Données identifiables
Cache::remember('today_patients', 600, fn() =>
    Patient::whereHas('appointments', fn($q) => $q->whereDate('date', today()))->get()
);
```

### Module Inventory

```php
// ✅ OK - Produits sans lien patient
Cache::remember('low_stock_items', 300, function () {
    return InventoryItem::where('quantity', '<', DB::raw('minimum_quantity'))
        ->select('id', 'name', 'quantity', 'minimum_quantity')
        ->get();
});

Cache::remember('inventory_categories', 3600, fn() =>
    InventoryCategory::select('id', 'name')->get()
);
```

### Module Invoices

```php
// ✅ OK - Statistiques financières anonymisées
Cache::remember('monthly_revenue', 3600, function () {
    return Invoice::selectRaw('MONTH(created_at) as month, SUM(total) as revenue')
        ->whereYear('created_at', now()->year)
        ->groupBy('month')
        ->get();
});

// ❌ INTERDIT - Factures avec données patients
Cache::remember('unpaid_invoices', 600, fn() =>
    Invoice::with('patient')->where('status', 'unpaid')->get()
);
```

---

## 🚨 Gestion Droit à l'Oubli (RGPD)

Quand un patient demande suppression de ses données :

```php
// Effacer TOUT le cache potentiellement lié
public function forgetPatientCache(int $patientId): void
{
    // Effacer les clés spécifiques (si existantes par erreur)
    Cache::forget('patient_' . $patientId);
    Cache::forget('appointments_' . $patientId);
    Cache::forget('medical_records_' . $patientId);

    // Effacer les statistiques qui pourraient inclure ce patient
    Cache::tags(['dashboard', 'stats'])->flush();

    // Log pour audit RGPD
    Log::info('Patient cache cleared for GDPR compliance', [
        'patient_id' => $patientId,
        'requested_by' => auth()->id(),
        'timestamp' => now(),
    ]);
}
```

---

## 📝 Documentation des Clés Cache

Maintenir une liste des clés cache utilisées :

```php
// app/Services/CacheKeyRegistry.php
class CacheKeyRegistry
{
    // ✅ Clés autorisées (non-sensibles)
    public const ALLOWED_CACHE_KEYS = [
        'appointment_types',
        'departments',
        'specialties',
        'application_settings',
        'business_hours',
        'active_doctors_public',
        'dashboard_stats_global',
        'inventory_categories',
        'low_stock_items',
    ];

    // ❌ Patterns interdits
    public const FORBIDDEN_PATTERNS = [
        'patient_*',
        'medical_record_*',
        'prescription_*',
        'consultation_*',
        'invoice_*_patient',
        'staff_*',
    ];
}
```

---

## ✅ Résumé

**Cache Redis = Pour données publiques et statistiques uniquement**

- ✅ Listes de référence (types RDV, départements, spécialités)
- ✅ Statistiques agrégées et anonymisées
- ✅ Configuration application
- ✅ Compteurs et métriques
- ✅ Créneaux horaires disponibles
- ❌ **JAMAIS** données patients identifiables
- ❌ **JAMAIS** dossiers médicaux
- ❌ **JAMAIS** données financières personnelles

**En cas de doute : NE PAS CACHER !**

---

**Conformité RGPD:** Article 32 (Sécurité du traitement)
**Testé avec:** Laravel 12, Redis 7.x
**Date:** 2025-11-04
**Auteur:** Claude Code
