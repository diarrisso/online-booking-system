# 🏗️ Architecture robuste - Guide complet

Ce document explique l'architecture mise en place pour **éliminer la duplication de code** et suivre les principes **DRY** (Don't Repeat Yourself) dans tout le projet.

---

## 📋 Table des matières

1. [Vue d'ensemble](#vue-densemble)
2. [Trait HasQueryFiltering](#trait-hasqueryfiltering)
3. [DTOs (Data Transfer Objects)](#dtos-data-transfer-objects)
4. [Actions Pattern](#actions-pattern)
5. [Exemples d'utilisation](#exemples-dutilisation)
6. [Migration d'un controller existant](#migration-dun-controller-existant)

---

## 🎯 Vue d'ensemble

### Problème résolu

**Avant :**
```php
// Duplication dans chaque controller
$query = Invoice::with(['patient.user'])->latest();

if ($request->status) {
    $query->where('status', $request->status);
}

if ($request->patient_id) {
    $query->where('patient_id', $request->patient_id);
}

if ($request->search) {
    $query->where('invoice_number', 'like', "%{$request->search}%");
}

$invoices = $query->paginate(15);
```

**Après :**
```php
// Réutilisable, maintenable, DRY
$invoices = $this->buildFilteredQuery(
    modelClass: Invoice::class,
    allowedFilters: [
        AllowedFilter::scope('search'),
        AllowedFilter::exact('status'),
        AllowedFilter::scope('patient_id', 'forPatient'),
    ],
    allowedSorts: ['invoice_number', 'created_at'],
    with: ['patient.user']
);
```

### Composants clés

| Composant | Rôle | Exemple |
|-----------|------|---------|
| **Trait HasQueryFiltering** | Filtrage réutilisable | `buildFilteredQuery()` |
| **DTOs** | Transfert de données typé | `InvoiceData`, `PrescriptionData` |
| **Actions** | Logique métier isolée | `CreateInvoiceAction` |
| **Scopes** | Requêtes réutilisables | `Invoice::paid()`, `Patient::search()` |

---

## 🔧 Trait HasQueryFiltering

### Localisation
```
app/Http/Controllers/Concerns/HasQueryFiltering.php
```

### Utilisation dans un controller

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\HasQueryFiltering;
use App\Models\Patient;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\QueryBuilder\AllowedFilter;

class PatientController extends Controller
{
    use HasQueryFiltering; // ✅ Ajouter le trait

    public function index(Request $request)
    {
        // ✅ Méthode réutilisable
        $patients = $this->buildFilteredQuery(
            modelClass: Patient::class,
            allowedFilters: [
                AllowedFilter::scope('search'),
                AllowedFilter::exact('gender'),
                AllowedFilter::scope('active'),
            ],
            allowedSorts: ['name', 'created_at'],
            with: ['user', 'primaryDoctor'],
            defaultSort: '-created_at',
            perPage: 15
        );

        return Inertia::render('Admin/Patients/Index', compact('patients'));
    }
}
```

### Méthodes disponibles

#### 1. `buildFilteredQuery()` - Requête paginée

```php
$items = $this->buildFilteredQuery(
    modelClass: Invoice::class,
    allowedFilters: [
        AllowedFilter::scope('search'),
        AllowedFilter::exact('status'),
    ],
    allowedSorts: ['created_at', 'total'],
    with: ['patient', 'doctor'],
    defaultSort: '-created_at',
    perPage: 20
);
```

#### 2. `buildFilteredCollection()` - Collection sans pagination

```php
// Pour exports, dropdowns, etc.
$allPatients = $this->buildFilteredCollection(
    modelClass: Patient::class,
    allowedFilters: [AllowedFilter::scope('active')],
    with: ['user']
);
```

#### 3. `buildSimpleQuery()` - Requête rapide

```php
// Pour implémentation rapide
$items = $this->buildSimpleQuery(
    modelClass: MedicalRecord::class,
    searchScopes: ['search', 'forPatient'],
    with: ['doctor.user']
);
```

---

## 📦 DTOs (Data Transfer Objects)

### Localisation
```
app/DataTransferObjects/
├── InvoiceData.php
├── PrescriptionData.php
├── PatientData.php (à créer)
└── AppointmentData.php (à créer)
```

### Avantages

✅ **Type safety** - Propriétés typées avec PHP 8.1+
✅ **Immutabilité** - `readonly` empêche les modifications accidentelles
✅ **Validation centralisée** - Logique de transformation en un seul endroit
✅ **Testabilité** - Facile à mocker avec `::fake()`

### Création d'un DTO

```php
<?php

namespace App\DataTransferObjects;

use Illuminate\Http\Request;

readonly class PatientData
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $email,
        public ?string $phone,
        public \DateTime $dateOfBirth,
        public string $gender,
        public ?string $bloodType,
        public ?string $address,
        public ?int $primaryDoctorId,
    ) {}

    /**
     * Créer depuis une requête validée
     */
    public static function fromRequest(Request $request): self
    {
        $validated = $request->validated();

        return new self(
            firstName: $validated['first_name'],
            lastName: $validated['last_name'],
            email: $validated['email'],
            phone: $validated['phone'] ?? null,
            dateOfBirth: new \DateTime($validated['date_of_birth']),
            gender: $validated['gender'],
            bloodType: $validated['blood_type'] ?? null,
            address: $validated['address'] ?? null,
            primaryDoctorId: $validated['primary_doctor_id'] ?? null,
        );
    }

    /**
     * Convertir en tableau pour Eloquent
     */
    public function toArray(): array
    {
        return [
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'phone' => $this->phone,
            'date_of_birth' => $this->dateOfBirth->format('Y-m-d'),
            'gender' => $this->gender,
            'blood_type' => $this->bloodType,
            'address' => $this->address,
            'primary_doctor_id' => $this->primaryDoctorId,
        ];
    }

    /**
     * Pour les tests
     */
    public static function fake(array $overrides = []): self
    {
        return new self(
            firstName: $overrides['firstName'] ?? 'John',
            lastName: $overrides['lastName'] ?? 'Doe',
            email: $overrides['email'] ?? 'john@example.com',
            phone: $overrides['phone'] ?? '+33612345678',
            dateOfBirth: $overrides['dateOfBirth'] ?? new \DateTime('1990-01-01'),
            gender: $overrides['gender'] ?? 'male',
            bloodType: $overrides['bloodType'] ?? 'A+',
            address: $overrides['address'] ?? '123 Rue Example',
            primaryDoctorId: $overrides['primaryDoctorId'] ?? 1,
        );
    }
}
```

### Utilisation dans un controller

```php
public function store(StorePatientRequest $request)
{
    // ✅ Type-safe data transfer
    $patientData = PatientData::fromRequest($request);

    // ✅ Pass to action
    $patient = app(CreatePatientAction::class)->execute($patientData, auth()->id());

    return redirect()->route('admin.patients.show', $patient);
}
```

---

## ⚡ Actions Pattern

### Localisation
```
app/Actions/
├── Invoices/
│   ├── CreateInvoiceAction.php
│   └── RecordPaymentAction.php
├── Prescriptions/
│   └── CreatePrescriptionAction.php
├── Patients/
│   └── CreatePatientAction.php (à créer)
└── Appointments/
    └── BookAppointmentAction.php (à créer)
```

### Principes

✅ **Single Responsibility** - Une action = une responsabilité
✅ **Réutilisabilité** - Utiliser dans controllers, jobs, commands
✅ **Testabilité** - Facile à tester unitairement
✅ **Transaction safety** - Gestion centralisée des transactions DB

### Exemple d'action

```php
<?php

namespace App\Actions\Patients;

use App\DataTransferObjects\PatientData;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CreatePatientAction
{
    /**
     * Créer un nouveau patient
     *
     * @param PatientData $data
     * @param int $createdBy
     * @return Patient
     */
    public function execute(PatientData $data, int $createdBy): Patient
    {
        return DB::transaction(function () use ($data, $createdBy) {
            // 1. Créer l'utilisateur
            $user = User::create([
                'name' => "{$data->firstName} {$data->lastName}",
                'email' => $data->email,
                'password' => Hash::make('password'), // Temporary
                'email_verified_at' => now(),
            ]);

            // 2. Assigner rôle patient
            $user->roles()->attach(Role::where('name', 'patient')->first());

            // 3. Créer le patient
            $patient = Patient::create([
                ...data->toArray(),
                'user_id' => $user->id,
                'created_by' => $createdBy,
            ]);

            // 4. Log activity
            activity()
                ->causedBy($createdBy)
                ->performedOn($patient)
                ->log('Patient created');

            // 5. Send welcome email (optional)
            // Mail::to($user->email)->send(new WelcomePatientMail($patient));

            return $patient->fresh();
        });
    }
}
```

### Utilisation dans un controller

```php
class PatientController extends Controller
{
    public function __construct(
        protected CreatePatientAction $createPatientAction
    ) {}

    public function store(StorePatientRequest $request)
    {
        $patientData = PatientData::fromRequest($request);

        // ✅ Action handles all business logic
        $patient = $this->createPatientAction->execute($patientData, auth()->id());

        return redirect()
            ->route('admin.patients.show', $patient)
            ->with('success', 'Patient créé avec succès');
    }
}
```

---

## 💡 Exemples d'utilisation

### Controller complet avec toutes les bonnes pratiques

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Invoices\CreateInvoiceAction;
use App\Actions\Invoices\RecordPaymentAction;
use App\DataTransferObjects\InvoiceData;
use App\Http\Controllers\Concerns\HasQueryFiltering;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInvoiceRequest;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\QueryBuilder\AllowedFilter;

class InvoiceController extends Controller
{
    use HasQueryFiltering; // ✅ Trait pour filtrage

    public function __construct(
        protected CreateInvoiceAction $createAction,
        protected RecordPaymentAction $recordPaymentAction
    ) {}

    /**
     * Liste des factures avec filtres
     */
    public function index(Request $request)
    {
        // ✅ Query builder réutilisable
        $invoices = $this->buildFilteredQuery(
            modelClass: Invoice::class,
            allowedFilters: [
                AllowedFilter::scope('search'),
                AllowedFilter::exact('status', 'payment_status'),
                AllowedFilter::scope('patient_id', 'forPatient'),
                AllowedFilter::scope('paid'),
                AllowedFilter::scope('overdue'),
            ],
            allowedSorts: ['invoice_number', 'total', 'created_at'],
            with: ['patient.user', 'doctor.user'],
        );

        return Inertia::render('Admin/Invoices/Index', [
            'invoices' => $invoices,
            'patients' => Patient::with('user')->get(),
            'doctors' => Doctor::with('user')->get(),
        ]);
    }

    /**
     * Créer une facture
     */
    public function store(StoreInvoiceRequest $request)
    {
        // ✅ DTO pour type safety
        $invoiceData = InvoiceData::fromRequest($request);

        // ✅ Action pour logique métier
        $invoice = $this->createAction->execute($invoiceData, auth()->id());

        return redirect()
            ->route('admin.invoices.show', $invoice)
            ->with('success', 'Facture créée avec succès');
    }

    /**
     * Enregistrer un paiement
     */
    public function recordPayment(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,card,transfer',
        ]);

        // ✅ Action pour paiement
        $this->recordPaymentAction->execute(
            invoice: $invoice,
            amount: $validated['amount'],
            method: $validated['payment_method'],
            processedBy: auth()->id()
        );

        return back()->with('success', 'Paiement enregistré');
    }
}
```

---

## 🔄 Migration d'un controller existant

### Étape 1 : Ajouter le trait

```php
use App\Http\Controllers\Concerns\HasQueryFiltering;

class MyController extends Controller
{
    use HasQueryFiltering; // ✅
}
```

### Étape 2 : Remplacer le code dupliqué

**Avant :**
```php
$query = Model::with(['relation'])->latest();

if ($request->search) {
    $query->where('name', 'like', "%{$request->search}%");
}

if ($request->status) {
    $query->where('status', $request->status);
}

$items = $query->paginate(15);
```

**Après :**
```php
$items = $this->buildFilteredQuery(
    modelClass: Model::class,
    allowedFilters: [
        AllowedFilter::scope('search'),
        AllowedFilter::exact('status'),
    ],
    allowedSorts: ['name', 'created_at'],
    with: ['relation']
);
```

### Étape 3 : Créer les scopes (si non existants)

```php
// Dans Model.php
#[Scope]
public function search(Builder $query, string $search): Builder
{
    return $query->where('name', 'like', "%{$search}%");
}
```

### Étape 4 : Créer un DTO (optionnel mais recommandé)

Voir section [DTOs](#dtos-data-transfer-objects)

### Étape 5 : Créer une Action (pour logique complexe)

Voir section [Actions Pattern](#actions-pattern)

---

## ✅ Checklist avant production

- [ ] Tous les controllers utilisent `HasQueryFiltering`
- [ ] Tous les modèles ont leurs scopes avec `#[Scope]`
- [ ] DTOs créés pour les formulaires complexes
- [ ] Actions créées pour la logique métier importante
- [ ] Code formaté avec `vendor/bin/pint`
- [ ] Tests écrits pour les Actions
- [ ] Documentation mise à jour

---

## 📚 Ressources

- **Spatie Query Builder:** https://spatie.be/docs/laravel-query-builder/
- **DTOs in Laravel:** https://stitcher.io/blog/laravel-beyond-crud-03-data-objects
- **Action Pattern:** https://freek.dev/1371-refactoring-to-actions

---

**Dernière mise à jour:** 2025-11-15
**Auteur:** Claude Code
**Version:** 1.0
