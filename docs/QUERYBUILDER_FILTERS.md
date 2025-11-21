# Guide des Filtres QueryBuilder

Ce guide explique comment utiliser le système de filtres Spatie QueryBuilder implémenté dans l'application.

## Vue d'ensemble

Le système utilise [Spatie QueryBuilder](https://spatie.be/docs/laravel-query-builder) pour fournir des filtres, tris et pagination standardisés sur toutes les pages admin.

## Architecture

### Backend (Laravel)

Tous les controllers admin utilisent le pattern suivant :

```php
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;

public function index()
{
    $items = QueryBuilder::for(Model::class)
        ->allowedFilters([
            AllowedFilter::custom('search', new SearchFilter(['name', 'email'])),
            AllowedFilter::exact('status'),
            AllowedFilter::callback('from_date', fn($query, $value) =>
                $query->whereDate('created_at', '>=', $value)
            ),
        ])
        ->allowedSorts(['name', 'created_at'])
        ->defaultSort('-created_at')
        ->paginate(request('per_page', 20))
        ->withQueryString();

    return Inertia::render('Admin/Items/Index', [
        'items' => $items,
    ]);
}
```

### Frontend (Vue.js)

Les pages utilisent le composable `useQueryFilters` :

```typescript
import { useQueryFilters } from '@/composables/features/useQueryFilters';

const {
    filters,           // reactive object pour les valeurs de filtre
    isLoading,         // true pendant les requêtes
    activeFiltersCount, // nombre de filtres actifs
    hasActiveFilters,   // true si au moins un filtre actif
    applyFilters,      // force l'application des filtres
    resetFilters       // réinitialise tous les filtres
} = useQueryFilters({
    defaultPerPage: 20,
    defaultSort: '-created_at',
});
```

## Types de filtres disponibles

### 1. Recherche textuelle (SearchFilter)

Recherche dans plusieurs colonnes avec LIKE :

```php
AllowedFilter::custom('search', new SearchFilter([
    'first_name', 'last_name', 'email', 'phone'
]))
```

**URL:** `?filter[search]=john`

### 2. Filtre exact

Correspondance exacte d'une valeur :

```php
AllowedFilter::exact('status')
AllowedFilter::exact('gender')
```

**URL:** `?filter[status]=active`

### 3. Filtre callback

Logique personnalisée :

```php
AllowedFilter::callback('from_date', function ($query, $value) {
    $query->whereDate('created_at', '>=', $value);
})
```

**URL:** `?filter[from_date]=2024-01-01`

### 4. Filtre scope

Utilise un scope du modèle :

```php
AllowedFilter::scope('low_stock')
AllowedFilter::scope('expiring_soon')
```

**URL:** `?filter[low_stock]=true`

## Tri

Les colonnes autorisées au tri :

```php
->allowedSorts(['name', 'created_at', 'total'])
->defaultSort('-created_at') // - pour DESC
```

**URL:**
- `?sort=name` (ASC)
- `?sort=-name` (DESC)

## Pagination

```php
->paginate(request('per_page', 20))
```

**URL:** `?per_page=50&page=2`

## Utilisation dans les templates Vue

### Input de recherche avec debounce

```vue
<Input
    v-model="filters.search"
    placeholder="Rechercher..."
/>
```

Le debounce est géré automatiquement par useQueryFilters (300ms).

### Select pour filtres exacts

```vue
<select v-model="filters.status">
    <option value="">Tous</option>
    <option value="active">Actif</option>
    <option value="inactive">Inactif</option>
</select>
```

### Bouton de réinitialisation

```vue
<Button
    v-if="hasActiveFilters"
    @click="resetFilters"
    variant="outline"
>
    Reset ({{ activeFiltersCount }})
</Button>
```

### Indicateur de chargement

```vue
<div v-if="isLoading" class="animate-spin ..."></div>
```

## Indexes de base de données

Pour optimiser les performances, des indexes ont été créés pour les colonnes filtrées :

- `patients`: gender, blood_type
- `invoices`: issue_date, due_date, total
- `staff`: department, employment_status
- `prescriptions`: prescribed_date, status
- etc.

Migration : `2025_11_20_091933_add_querybuilder_filter_indexes.php`

## Bonnes pratiques

1. **Toujours utiliser `withQueryString()`** pour conserver les filtres lors de la pagination
2. **Définir un `defaultSort`** pour un comportement prévisible
3. **Utiliser `SearchFilter`** réutilisable pour la recherche multi-colonnes
4. **Ajouter des indexes** sur les colonnes fréquemment filtrées
5. **Utiliser des callbacks** pour les filtres de date range
6. **Valider côté frontend** avant d'envoyer (formats de date, etc.)

## Sécurité

- Les filtres non autorisés sont ignorés silencieusement
- Les injections SQL sont impossible grâce aux bindings PDO
- Les colonnes de tri non autorisées sont ignorées

## Controllers refactorisés

Tous les controllers admin ont été refactorisés avec QueryBuilder :

- PatientController, AppointmentController, InvoiceController
- DoctorController, MedicalRecordController, PrescriptionController
- StaffController, StaffLeaveController, StaffAttendanceController
- MedicalInventoryController, PaymentController, SupplierController
- Et 30+ autres...

## Fichiers clés

- **Composable:** `resources/js/composables/features/useQueryFilters.ts`
- **SearchFilter:** `app/Http/Filters/SearchFilter.php`
- **Tests:** `tests/Feature/QueryBuilderFiltersTest.php`
- **Migration indexes:** `database/migrations/2025_11_20_091933_add_querybuilder_filter_indexes.php`

## Exemples complets

Voir `docs/useQueryFilters-examples.md` pour des exemples détaillés d'utilisation.
