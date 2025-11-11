# Guide Complet - Système de Filtrage Laravel 12

Ce guide présente les meilleures pratiques pour implémenter un système de filtrage réutilisable dans votre application Laravel 12.

## Table des Matières

1. [Solution 1: Spatie Query Builder (Recommandé)](#solution-1-spatie-query-builder)
2. [Solution 2: Pipeline Pattern](#solution-2-pipeline-pattern)
3. [Solution 3: Trait Filterable](#solution-3-trait-filterable)
4. [Comparaison des Solutions](#comparaison-des-solutions)
5. [Exemples d'Utilisation](#exemples-dutilisation)

---

## Solution 1: Spatie Query Builder ⭐ (RECOMMANDÉ)

### Avantages
- ✅ Package maintenu et testé
- ✅ Support des relations
- ✅ Tri automatique
- ✅ Pagination intégrée
- ✅ Documentation complète
- ✅ Protection contre les mass assignment

### Installation

```bash
composer require spatie/laravel-query-builder
```

### Structure des Fichiers

```
app/
├── QueryFilters/
│   ├── SearchFilter.php          # Filtre de recherche réutilisable
│   ├── DateRangeFilter.php       # Filtre de plage de dates
│   └── ...autres filtres...
├── Models/
│   ├── Patient.php               # Avec scopes Laravel 12
│   └── Appointment.php
└── Http/Controllers/Admin/
    ├── PatientController.php
    └── AppointmentController.php
```

### Exemple: PatientController

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Models\Patient;
use App\QueryFilters\SearchFilter;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class PatientController extends Controller
{
    public function index(Request $request): Response
    {
        $patients = QueryBuilder::for(Patient::class)
            ->with(['user', 'primaryDoctor.user'])
            ->allowedFilters([
                // Recherche multi-colonnes (custom filter)
                AllowedFilter::custom('search', new SearchFilter([
                    'first_name',
                    'last_name',
                    'phone',
                    'national_id',
                    'user.email', // Relations supportées!
                ])),

                // Filtres exacts
                AllowedFilter::exact('gender'),
                AllowedFilter::exact('blood_type'),
                AllowedFilter::exact('primary_doctor_id'),

                // Filtres partiels (LIKE)
                AllowedFilter::partial('city'),
                AllowedFilter::partial('postal_code'),

                // Scopes du modèle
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

        return Inertia::render('Admin/Patients/Index', [
            'patients' => $patients,
            'filters' => $request->only(['search', 'gender', 'blood_type', 'sort']),
        ]);
    }
}
```

### Exemples d'URLs

```
# Recherche simple
/admin/patients?filter[search]=john

# Filtre par genre et groupe sanguin
/admin/patients?filter[gender]=male&filter[blood_type]=A+

# Tri par nom (ascendant)
/admin/patients?sort=first_name

# Tri par date de création (descendant)
/admin/patients?sort=-created_at

# Combinaison de filtres
/admin/patients?filter[search]=doe&filter[gender]=female&filter[active]=1&sort=-created_at&per_page=25

# Utilisation de scopes
/admin/patients?filter[recently_created]=1&filter[has_insurance]=1
```

### Scopes Laravel 12 (Dans le Modèle)

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    /**
     * Scope: Patients actifs
     * Usage: Patient::active()->get()
     * URL: /patients?filter[active]=1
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
     * Scope: Patients créés récemment (7 derniers jours)
     */
    public function scopeRecentlyCreated(Builder $query): Builder
    {
        return $query->where('created_at', '>=', now()->subDays(7));
    }

    /**
     * Scope: Filtrer par tranche d'âge
     * Usage: Patient::ageRange(18, 65)->get()
     */
    public function scopeAgeRange(Builder $query, int $minAge, int $maxAge): Builder
    {
        return $query->whereBetween('date_of_birth', [
            now()->subYears($maxAge)->format('Y-m-d'),
            now()->subYears($minAge)->format('Y-m-d'),
        ]);
    }
}
```

---

## Solution 2: Pipeline Pattern

### Avantages
- ✅ Pas de dépendance externe
- ✅ Contrôle total sur la logique
- ✅ Facile à personnaliser

### Structure

```
app/
└── Filters/
    ├── QueryFilter.php          # Classe de base abstraite
    ├── PatientFilters.php       # Filtres spécifiques aux patients
    └── AppointmentFilters.php   # Filtres spécifiques aux rendez-vous
```

### Exemple d'Utilisation

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Filters\PatientFilters;
use App\Models\Patient;

class PatientController extends Controller
{
    public function index(Request $request, PatientFilters $filters): Response
    {
        $patients = $filters->apply(
            Patient::query()->with(['user', 'primaryDoctor.user'])
        )
        ->orderBy('created_at', 'desc')
        ->paginate(15);

        return Inertia::render('Admin/Patients/Index', [
            'patients' => $patients,
            'filters' => $request->only(['search', 'gender', 'blood_type']),
        ]);
    }
}
```

---

## Solution 3: Trait Filterable

### Avantages
- ✅ Simple et léger
- ✅ Réutilisable sur tous les modèles
- ✅ Compatible avec les scopes Laravel 12

### Utilisation

**1. Ajouter le trait au modèle:**

```php
<?php

namespace App\Models;

use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use Filterable;

    // Vos scopes ici...
}
```

**2. Utiliser dans le controller:**

```php
<?php

class PatientController extends Controller
{
    public function index(Request $request): Response
    {
        $patients = Patient::query()
            ->with(['user', 'primaryDoctor.user'])
            ->filter($request->all()) // ✨ Magic!
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return Inertia::render('Admin/Patients/Index', [
            'patients' => $patients,
            'filters' => $request->only(['search', 'gender', 'blood_type']),
        ]);
    }
}
```

---

## Comparaison des Solutions

| Critère | Spatie QB | Pipeline | Trait |
|---------|-----------|----------|-------|
| **Complexité** | Moyenne | Moyenne | Faible |
| **Dépendances** | 1 package | Aucune | Aucune |
| **Maintenabilité** | ⭐⭐⭐⭐⭐ | ⭐⭐⭐⭐ | ⭐⭐⭐ |
| **Flexibilité** | ⭐⭐⭐⭐⭐ | ⭐⭐⭐⭐ | ⭐⭐⭐ |
| **Performance** | ⭐⭐⭐⭐ | ⭐⭐⭐⭐⭐ | ⭐⭐⭐⭐ |
| **Documentation** | ⭐⭐⭐⭐⭐ | ⭐⭐ | ⭐⭐ |
| **Learning Curve** | Faible | Moyenne | Très faible |

### Recommandation

**🏆 Utilisez Spatie Query Builder si:**
- Vous avez des filtres complexes
- Vous voulez un tri et une pagination automatiques
- Vous préférez une solution standard et testée
- Vous travaillez en équipe

**🔧 Utilisez Pipeline Pattern si:**
- Vous préférez le contrôle total
- Vous avez des règles métier complexes
- Vous ne voulez pas de dépendances externes

**✨ Utilisez Trait Filterable si:**
- Vous avez des filtres simples
- Vous voulez une solution minimaliste
- Vous utilisez principalement des scopes

---

## Frontend - Composable Vue 3

### Fichier: `useQueryFilters.ts`

Le composable `useQueryFilters` gère automatiquement:
- ✅ Synchronisation des filtres avec l'URL
- ✅ Debounce pour la recherche
- ✅ Tri dynamique (asc/desc)
- ✅ Reset des filtres
- ✅ Préservation de l'état de scroll

### Exemple d'Utilisation

```vue
<script setup lang="ts">
import { useQueryFilters } from '@/composables/features/useQueryFilters'

const props = defineProps<{
  patients: any
  filters: any
}>()

// Initialiser avec les filtres du serveur
const { filters, applyFilters, resetFilters, sortBy } = useQueryFilters(props.filters)
</script>

<template>
  <div>
    <!-- Barre de recherche avec debounce automatique -->
    <Input v-model="filters.search" placeholder="Rechercher..." />

    <!-- Select avec application automatique -->
    <Select v-model="filters.gender" @update:model-value="applyFilters()">
      <SelectItem value="male">Homme</SelectItem>
      <SelectItem value="female">Femme</SelectItem>
    </Select>

    <!-- Tri par colonne -->
    <th @click="sortBy('first_name')">
      Nom
      <span v-if="filters.sort === 'first_name'">↑</span>
      <span v-if="filters.sort === '-first_name'">↓</span>
    </th>

    <!-- Reset -->
    <Button @click="resetFilters()">Réinitialiser</Button>
  </div>
</template>
```

---

## Exemples d'URLs Complètes

### Spatie Query Builder (format recommandé)

```
# Format standard
/patients?filter[search]=john&filter[gender]=male&sort=-created_at

# Avec pagination
/patients?filter[search]=john&page=2&per_page=25

# Filtres multiples
/patients?filter[active]=1&filter[has_insurance]=1&filter[age_min]=18&filter[age_max]=65
```

### Pipeline / Trait (format simple)

```
# Format simplifié
/patients?search=john&gender=male&sort=-created_at

# Avec pagination
/patients?search=john&page=2&per_page=25
```

---

## Tests

### Test d'un Controller avec Filtres

```php
it('filters patients by gender', function () {
    Patient::factory()->create(['gender' => 'male']);
    Patient::factory()->create(['gender' => 'female']);

    $response = $this->actingAs($admin)
        ->get('/admin/patients?filter[gender]=male');

    $response->assertSuccessful();
    expect($response->props('patients')['data'])->toHaveCount(1);
});

it('searches patients by name', function () {
    Patient::factory()->create(['first_name' => 'John', 'last_name' => 'Doe']);
    Patient::factory()->create(['first_name' => 'Jane', 'last_name' => 'Smith']);

    $response = $this->actingAs($admin)
        ->get('/admin/patients?filter[search]=john');

    $response->assertSuccessful();
    expect($response->props('patients')['data'])->toHaveCount(1);
});
```

---

## Bonnes Pratiques

### ✅ À FAIRE

1. **Toujours retourner Builder dans les scopes**
   ```php
   public function scopeActive(Builder $query): Builder
   {
       return $query->where('active', true);
   }
   ```

2. **Utiliser le type hinting**
   ```php
   public function scopeAgeRange(Builder $query, int $minAge, int $maxAge): Builder
   ```

3. **Nettoyer les valeurs vides côté frontend**
   ```typescript
   const cleanFilters = Object.fromEntries(
     Object.entries(filters.value).filter(([_, value]) => value !== '' && value !== null)
   )
   ```

4. **Utiliser `withQueryString()` pour la pagination**
   ```php
   ->paginate(15)->withQueryString()
   ```

### ❌ À ÉVITER

1. **Ne pas utiliser `void` pour les scopes**
   ```php
   // ❌ Mauvais
   public function scopeActive(Builder $query): void

   // ✅ Bon
   public function scopeActive(Builder $query): Builder
   ```

2. **Ne pas dupliquer la logique de filtrage**
   ```php
   // ❌ Mauvais - dupliquer dans chaque controller
   if ($request->has('search')) {
       $query->where('name', 'like', "%{$request->search}%");
   }

   // ✅ Bon - utiliser un scope ou filtre réutilisable
   $query->search($request->search);
   ```

3. **Ne pas oublier la protection SQL injection**
   ```php
   // ❌ Danger
   $query->whereRaw("name LIKE '%{$search}%'");

   // ✅ Sécurisé
   $query->where('name', 'like', "%{$search}%");
   ```

---

## Migration du Code Existant

### Étape 1: Installer Spatie Query Builder

```bash
composer require spatie/laravel-query-builder
```

### Étape 2: Créer les Scopes dans les Modèles

Voir exemples dans `app/Models/Patient_LARAVEL12_EXAMPLE.php`

### Étape 3: Refactoriser les Controllers

**Avant:**
```php
$query = Patient::with(['user', 'primaryDoctor.user']);

if ($request->has('search') && $request->search) {
    $search = $request->search;
    $query->where(function ($q) use ($search) {
        $q->where('first_name', 'like', "%{$search}%")
          ->orWhere('last_name', 'like', "%{$search}%");
    });
}

if ($request->has('gender') && $request->gender) {
    $query->where('gender', $request->gender);
}

$patients = $query->orderBy('created_at', 'desc')->paginate(15);
```

**Après:**
```php
$patients = QueryBuilder::for(Patient::class)
    ->with(['user', 'primaryDoctor.user'])
    ->allowedFilters([
        AllowedFilter::custom('search', new SearchFilter([
            'first_name', 'last_name', 'phone', 'user.email'
        ])),
        AllowedFilter::exact('gender'),
        AllowedFilter::exact('blood_type'),
    ])
    ->defaultSort('-created_at')
    ->paginate(15)
    ->withQueryString();
```

### Étape 4: Mettre à Jour le Frontend

Utiliser le composable `useQueryFilters` pour gérer les filtres côté Vue.

---

## Ressources

- [Documentation Spatie Query Builder](https://spatie.be/docs/laravel-query-builder)
- [Laravel 12 Eloquent Documentation](https://laravel.com/docs/12.x/eloquent)
- [Pipeline Pattern in Laravel](https://jeffochoa.me/understanding-laravel-pipelines)

---

**Dernière mise à jour:** 2025-11-10
**Version Laravel:** 12.x
