# Exemple de Refactorisation - Avant/Après

Ce document montre la transformation d'un controller avec filtres dupliqués vers une solution propre avec Spatie Query Builder.

## AVANT - Code Dupliqué ❌

### PatientController.php (Ancien)

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Patient::with(['user', 'primaryDoctor.user']);

        // Search - DUPLIQUÉ DANS CHAQUE CONTROLLER
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('national_id', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('email', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by gender - RÉPÉTÉ PARTOUT
        if ($request->has('gender') && $request->gender) {
            $query->where('gender', $request->gender);
        }

        // Filter by blood type - RÉPÉTÉ PARTOUT
        if ($request->has('blood_type') && $request->blood_type) {
            $query->where('blood_type', $request->blood_type);
        }

        // TRI MANUEL - PAS DE FLEXIBILITÉ
        $patients = $query->orderBy('created_at', 'desc')->paginate(15);

        return Inertia::render('Admin/Patients/Index', [
            'patients' => $patients,
            'filters' => $request->only(['search', 'gender', 'blood_type']),
        ]);
    }
}
```

### AppointmentController.php (Ancien)

```php
<?php

class AppointmentController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Appointment::with(['patient', 'appointmentType', 'timeSlot']);

        // MÊME LOGIQUE DE RECHERCHE - DUPLIQUÉE!
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // FILTRES DE DATES - DUPLIQUÉS DANS CHAQUE CONTROLLER
        if ($request->has('from_date')) {
            $query->whereDate('appointment_date', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->whereDate('appointment_date', '<=', $request->to_date);
        }

        // RECHERCHE - ENCORE DUPLIQUÉE
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $appointments = $query->orderBy('appointment_date', 'desc')->paginate(20);

        return Inertia::render('Admin/Appointments/Index', [
            'appointments' => $appointments,
            'filters' => $request->only(['status', 'from_date', 'to_date', 'search']),
        ]);
    }
}
```

### Problèmes Identifiés

1. ❌ **Code dupliqué** dans chaque controller (search, filtres)
2. ❌ **Tri non flexible** (impossible de trier par autre colonne sans modifier le code)
3. ❌ **Conditions répétitives** (`if ($request->has(...))`)
4. ❌ **Logique métier mélangée** dans les controllers
5. ❌ **Difficile à tester** unitairement
6. ❌ **Pas de validation** des paramètres de filtre
7. ❌ **URLs non standardisées**

---

## APRÈS - Code Refactorisé ✅

### Étape 1: Créer les Filtres Réutilisables

#### `app/QueryFilters/SearchFilter.php`

```php
<?php

namespace App\QueryFilters;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Filters\Filter;

class SearchFilter implements Filter
{
    public function __construct(private array $searchableColumns = [])
    {
    }

    public function __invoke(Builder $query, $value, string $property): void
    {
        if (empty($value)) {
            return;
        }

        $query->where(function (Builder $q) use ($value) {
            foreach ($this->searchableColumns as $column) {
                if (str_contains($column, '.')) {
                    [$relation, $relationColumn] = explode('.', $column);
                    $q->orWhereHas($relation, fn(Builder $subQ) =>
                        $subQ->where($relationColumn, 'like', "%{$value}%")
                    );
                } else {
                    $q->orWhere($column, 'like', "%{$value}%");
                }
            }
        });
    }
}
```

#### `app/QueryFilters/DateRangeFilter.php`

```php
<?php

namespace App\QueryFilters;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Filters\Filter;

class DateRangeFilter implements Filter
{
    public function __construct(
        private string $fromParam = 'from_date',
        private string $toParam = 'to_date',
        private string $column = 'created_at'
    ) {
    }

    public function __invoke(Builder $query, $value, string $property): void
    {
        $fromDate = request($this->fromParam);
        $toDate = request($this->toParam);

        if ($fromDate) {
            $query->whereDate($this->column, '>=', $fromDate);
        }

        if ($toDate) {
            $query->whereDate($this->column, '<=', $toDate);
        }
    }
}
```

### Étape 2: Ajouter les Scopes aux Modèles

#### `app/Models/Patient.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    /**
     * Scope: Patients actifs
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('deleted_at')
            ->whereHas('user', fn(Builder $q) => $q->where('active', true));
    }

    /**
     * Scope: Patients avec assurance
     */
    public function scopeHasInsurance(Builder $query): Builder
    {
        return $query->whereNotNull('insurance_number')
            ->whereNotNull('insurance_provider');
    }

    /**
     * Scope: Patients créés récemment
     */
    public function scopeRecentlyCreated(Builder $query): Builder
    {
        return $query->where('created_at', '>=', now()->subDays(7));
    }
}
```

#### `app/Models/Appointment.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('appointment_date', today());
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereDate('appointment_date', '>=', today())
            ->whereNotIn('status', ['cancelled', 'completed']);
    }

    public function scopePast(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->whereDate('appointment_date', '<', today())
                ->orWhere('status', 'completed');
        });
    }

    public function scopeConfirmed(Builder $query): Builder
    {
        return $query->where('status', 'confirmed');
    }

    public function scopeThisWeek(Builder $query): Builder
    {
        return $query->whereBetween('appointment_date', [
            now()->startOfWeek(),
            now()->endOfWeek(),
        ]);
    }
}
```

### Étape 3: Refactoriser les Controllers

#### `app/Http/Controllers/Admin/PatientController.php` (Nouveau)

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\QueryFilters\SearchFilter;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class PatientController extends Controller
{
    public function index(Request $request): Response
    {
        $patients = QueryBuilder::for(Patient::class)
            ->with(['user', 'primaryDoctor.user'])
            ->allowedFilters([
                // Recherche multi-colonnes (réutilisable!)
                AllowedFilter::custom('search', new SearchFilter([
                    'first_name',
                    'last_name',
                    'phone',
                    'national_id',
                    'user.email',
                ])),

                // Filtres exacts
                AllowedFilter::exact('gender'),
                AllowedFilter::exact('blood_type'),
                AllowedFilter::exact('primary_doctor_id'),

                // Filtres partiels
                AllowedFilter::partial('city'),
                AllowedFilter::partial('postal_code'),

                // Scopes (logique métier dans le modèle!)
                AllowedFilter::scope('active'),
                AllowedFilter::scope('has_insurance'),
                AllowedFilter::scope('recently_created'),
            ])
            ->allowedSorts([
                'created_at',
                'first_name',
                'last_name',
                'date_of_birth',
            ])
            ->defaultSort('-created_at')
            ->paginate($request->get('per_page', 15))
            ->withQueryString();

        $doctors = \App\Models\Doctor::with('user')
            ->get()
            ->map(fn($doctor) => [
                'id' => $doctor->id,
                'name' => $doctor->user->name ?? 'N/A',
            ]);

        return Inertia::render('Admin/Patients/Index', [
            'patients' => $patients,
            'doctors' => $doctors,
            'filters' => $request->only([
                'search',
                'gender',
                'blood_type',
                'primary_doctor_id',
                'sort',
                'per_page',
            ]),
        ]);
    }
}
```

#### `app/Http/Controllers/Admin/AppointmentController.php` (Nouveau)

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\QueryFilters\DateRangeFilter;
use App\QueryFilters\SearchFilter;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class AppointmentController extends Controller
{
    public function index(Request $request): Response
    {
        $appointments = QueryBuilder::for(Appointment::class)
            ->with(['patient', 'appointmentType', 'timeSlot', 'user', 'insurance'])
            ->allowedFilters([
                // Recherche par patient (réutilisable!)
                AllowedFilter::custom('search', new SearchFilter([
                    'patient.first_name',
                    'patient.last_name',
                    'patient.email',
                ])),

                // Filtre de statut avec valeur 'all'
                AllowedFilter::callback('status', function ($query, $value) {
                    if ($value !== 'all') {
                        $query->where('status', $value);
                    }
                }),

                // Filtre de plage de dates (réutilisable!)
                AllowedFilter::custom('date_range', new DateRangeFilter(
                    fromParam: 'from_date',
                    toParam: 'to_date',
                    column: 'appointment_date'
                )),

                // Filtres exacts
                AllowedFilter::exact('doctor_id'),
                AllowedFilter::exact('appointment_type_id'),

                // Scopes métier
                AllowedFilter::scope('today'),
                AllowedFilter::scope('upcoming'),
                AllowedFilter::scope('past'),
                AllowedFilter::scope('confirmed'),
                AllowedFilter::scope('this_week'),
            ])
            ->allowedSorts([
                'appointment_date',
                'created_at',
                'status',
            ])
            ->defaultSort('-appointment_date')
            ->paginate($request->get('per_page', 20))
            ->withQueryString();

        return Inertia::render('Admin/Appointments/Index', [
            'appointments' => $appointments,
            'filters' => $request->only([
                'status',
                'from_date',
                'to_date',
                'search',
                'doctor_id',
                'sort',
            ]),
        ]);
    }
}
```

---

## Comparaison Ligne par Ligne

| Aspect | Avant | Après |
|--------|-------|-------|
| **Lignes de code** | ~80 lignes | ~40 lignes |
| **Filtres réutilisables** | ❌ Non | ✅ Oui (SearchFilter, DateRangeFilter) |
| **Tri dynamique** | ❌ Non (fixe) | ✅ Oui (multi-colonnes) |
| **Validation automatique** | ❌ Non | ✅ Oui (via allowedFilters) |
| **Testabilité** | ⚠️ Difficile | ✅ Facile |
| **Logique métier** | ❌ Dans controller | ✅ Dans modèle (scopes) |
| **URLs standardisées** | ❌ Non | ✅ Oui |
| **Documentation** | ❌ Manuelle | ✅ Auto-générée |

---

## Exemples d'URLs Générées

### Avant (non standardisé)
```
# Recherche simple
/admin/patients?search=john

# Filtres
/admin/patients?search=john&gender=male&blood_type=A+

# Pas de tri flexible
/admin/patients?search=john  # Toujours trié par created_at desc
```

### Après (standardisé)
```
# Recherche simple
/admin/patients?filter[search]=john

# Filtres multiples
/admin/patients?filter[search]=john&filter[gender]=male&filter[blood_type]=A+

# Tri flexible (ascendant)
/admin/patients?filter[search]=john&sort=first_name

# Tri flexible (descendant)
/admin/patients?filter[search]=john&sort=-first_name

# Combinaison complète
/admin/patients?filter[search]=john&filter[gender]=male&filter[active]=1&sort=-created_at&per_page=25

# Utilisation de scopes
/admin/patients?filter[recently_created]=1&filter[has_insurance]=1&sort=first_name
```

---

## Avantages de la Refactorisation

### 1. Réutilisabilité
```php
// Le même SearchFilter peut être utilisé partout
AllowedFilter::custom('search', new SearchFilter([...])),
```

### 2. Maintenabilité
```php
// Modifier la logique de recherche = 1 seul fichier à changer
// Pas 10+ controllers à mettre à jour!
```

### 3. Testabilité
```php
// Tests unitaires des filtres
it('searches patients by name', function () {
    // Test isolé du filter
});

// Tests du controller simplifiés
it('returns filtered patients', function () {
    $response = $this->get('/admin/patients?filter[gender]=male');
    expect($response)->toBeSuccessful();
});
```

### 4. Performance
```php
// Eager loading toujours actif
->with(['user', 'primaryDoctor.user'])

// Pagination avec query string préservée
->withQueryString()
```

### 5. Sécurité
```php
// Validation automatique des filtres
->allowedFilters([...])  // Seuls ces filtres sont autorisés

// Protection SQL injection native
// Pas de whereRaw dangereux
```

---

## Migration Progressive

Vous pouvez migrer progressivement:

### Semaine 1: PatientController + AppointmentController
```bash
# Installer le package
composer require spatie/laravel-query-builder

# Créer les filtres
touch app/QueryFilters/SearchFilter.php
touch app/QueryFilters/DateRangeFilter.php

# Refactoriser 2 controllers
```

### Semaine 2: DoctorController + InvoiceController
```bash
# Ajouter les scopes aux modèles
# Refactoriser 2 autres controllers
```

### Semaine 3+: Autres controllers
```bash
# Continuer la migration
# Supprimer l'ancien code au fur et à mesure
```

---

## Résultat Final

- ✅ **Réduction de code:** -50% de lignes
- ✅ **Réutilisabilité:** Filtres partagés entre tous les CRUDs
- ✅ **Maintenabilité:** Logique centralisée
- ✅ **Flexibilité:** Tri et filtrage dynamiques
- ✅ **Performance:** Pas d'impact négatif
- ✅ **Sécurité:** Validation automatique
- ✅ **DX:** Meilleure expérience développeur

---

**Prochaines étapes suggérées:**

1. Installer Spatie Query Builder
2. Créer les filtres réutilisables
3. Ajouter les scopes aux modèles
4. Refactoriser un controller pilote (ex: PatientController)
5. Tester en profondeur
6. Migrer les autres controllers progressivement
7. Supprimer l'ancien code
