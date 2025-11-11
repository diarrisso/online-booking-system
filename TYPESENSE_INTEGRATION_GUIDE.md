# Typesense - Guide d'Intégration Laravel 12

Guide complet pour intégrer Typesense avec Laravel Scout pour une recherche full-text performante.

## Table des Matières

1. [Pourquoi Typesense ?](#pourquoi-typesense)
2. [Installation et Configuration](#installation-et-configuration)
3. [Configuration des Modèles](#configuration-des-modèles)
4. [Utilisation Basique](#utilisation-basique)
5. [Utilisation Avancée](#utilisation-avancée)
6. [Combinaison avec Spatie Query Builder](#combinaison-avec-spatie-query-builder)
7. [Performance et Scalabilité](#performance-et-scalabilité)

---

## Pourquoi Typesense ?

### Comparaison avec les Alternatives

| Solution | Avantages | Inconvénients |
|----------|-----------|---------------|
| **SQL LIKE** | • Gratuit<br>• Simple<br>• Pas d'infrastructure | • Très lent<br>• Pas de typo tolerance<br>• Pas de ranking |
| **ElasticSearch** | • Très puissant<br>• Écosystème riche | • Complexe à configurer<br>• Gourmand en ressources<br>• Coûteux |
| **Algolia** | • Super rapide<br>• Très simple<br>• Support excellent | • Coûteux ($$$)<br>• Dépendance externe<br>• Limites de volume |
| **Meilisearch** | • Open source<br>• Simple<br>• Rapide | • Moins de features<br>• Communauté plus petite |
| **Typesense** ⭐ | • **Open source**<br>• **Très rapide**<br>• **Typo tolerance**<br>• **Facile à déployer**<br>• **Auto-hébergé** | • Moins mature qu'Elastic<br>• Moins de plugins |

### Cas d'Usage Idéaux

✅ **Utilisez Typesense si:**
- Vous avez > 10,000 patients/rendez-vous
- Les utilisateurs font des fautes de frappe
- Vous voulez une recherche instantanée (< 50ms)
- Vous voulez des filtres dynamiques (facettes)
- Vous préférez auto-héberger

❌ **Restez sur SQL LIKE si:**
- Vous avez < 1,000 enregistrements
- La recherche n'est pas critique
- Vous voulez rester simple
- Budget serveur limité

---

## Installation et Configuration

### Étape 1: Installer Typesense Server

**Option A: Docker (Recommandé pour dev)**

```yaml
# docker-compose.yml
services:
  typesense:
    image: typesense/typesense:27.1
    container_name: typesense
    ports:
      - "8108:8108"
    volumes:
      - ./typesense-data:/data
    environment:
      TYPESENSE_DATA_DIR: /data
      TYPESENSE_API_KEY: ${TYPESENSE_API_KEY}
      TYPESENSE_ENABLE_CORS: true
    command: '--enable-cors'
```

```bash
# Démarrer Typesense
docker-compose up -d typesense
```

**Option B: Installation Native**

```bash
# Ubuntu/Debian
curl -O https://dl.typesense.org/releases/27.1/typesense-server-27.1-linux-amd64.tar.gz
tar -xzf typesense-server-27.1-linux-amd64.tar.gz
./typesense-server --data-dir=/tmp/typesense-data --api-key=your_api_key
```

### Étape 2: Installer Laravel Scout + Typesense Driver

```bash
# Installer Laravel Scout
composer require laravel/scout

# Installer le driver Typesense
composer require typesense/typesense-php

# Publier la configuration
php artisan vendor:publish --provider="Laravel\Scout\ScoutServiceProvider"
```

### Étape 3: Configuration `.env`

```env
# .env
SCOUT_DRIVER=typesense

TYPESENSE_API_KEY=xyz123  # Même clé que le serveur
TYPESENSE_HOST=localhost
TYPESENSE_PORT=8108
TYPESENSE_PROTOCOL=http
TYPESENSE_CONNECTION_TIMEOUT=2
TYPESENSE_SEARCH_TIMEOUT=3
```

### Étape 4: Configuration `config/scout.php`

```php
<?php

return [
    'driver' => env('SCOUT_DRIVER', 'typesense'),

    'typesense' => [
        'api_key' => env('TYPESENSE_API_KEY', ''),
        'nodes' => [
            [
                'host' => env('TYPESENSE_HOST', 'localhost'),
                'port' => env('TYPESENSE_PORT', '8108'),
                'protocol' => env('TYPESENSE_PROTOCOL', 'http'),
            ],
        ],
        'nearest_node' => [
            'host' => env('TYPESENSE_HOST', 'localhost'),
            'port' => env('TYPESENSE_PORT', '8108'),
            'protocol' => env('TYPESENSE_PROTOCOL', 'http'),
        ],
        'connection_timeout_seconds' => env('TYPESENSE_CONNECTION_TIMEOUT', 2),
        'healthcheck_interval_seconds' => 30,
        'num_retries' => 3,
        'retry_interval_seconds' => 1,
    ],

    // Indexation asynchrone via queues (recommandé)
    'queue' => true,

    // Soft deletes
    'soft_delete' => true,
];
```

---

## Configuration des Modèles

### Patient Model avec Typesense

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Patient extends Model
{
    use Searchable;

    /**
     * Nom de l'index Typesense
     */
    public function searchableAs(): string
    {
        return 'patients';
    }

    /**
     * Données à indexer dans Typesense
     */
    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => $this->first_name . ' ' . $this->last_name,
            'email' => $this->user->email ?? '',
            'phone' => $this->phone ?? '',
            'national_id' => $this->national_id ?? '',
            'gender' => $this->gender,
            'blood_type' => $this->blood_type ?? '',
            'city' => $this->city ?? '',
            'date_of_birth' => $this->date_of_birth?->timestamp ?? 0,
            'created_at' => $this->created_at->timestamp,
            'primary_doctor_id' => $this->primary_doctor_id,
            'has_insurance' => !empty($this->insurance_number),
        ];
    }

    /**
     * Configuration du schéma Typesense
     */
    public function getTypesenseSchema(): array
    {
        return [
            'name' => $this->searchableAs(),
            'fields' => [
                ['name' => 'id', 'type' => 'string'],
                ['name' => 'first_name', 'type' => 'string'],
                ['name' => 'last_name', 'type' => 'string'],
                ['name' => 'full_name', 'type' => 'string'],
                ['name' => 'email', 'type' => 'string'],
                ['name' => 'phone', 'type' => 'string'],
                ['name' => 'national_id', 'type' => 'string'],
                ['name' => 'gender', 'type' => 'string', 'facet' => true],
                ['name' => 'blood_type', 'type' => 'string', 'facet' => true],
                ['name' => 'city', 'type' => 'string', 'facet' => true],
                ['name' => 'date_of_birth', 'type' => 'int64'],
                ['name' => 'created_at', 'type' => 'int64'],
                ['name' => 'primary_doctor_id', 'type' => 'int32', 'facet' => true],
                ['name' => 'has_insurance', 'type' => 'bool', 'facet' => true],
            ],
            'default_sorting_field' => 'created_at',
        ];
    }

    /**
     * Définir quelles colonnes chercher
     */
    public function typesenseQueryBy(): array
    {
        return [
            'first_name',
            'last_name',
            'full_name',
            'email',
            'phone',
            'national_id',
        ];
    }

    // ... Vos scopes existants ...
}
```

### Appointment Model avec Typesense

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Appointment extends Model
{
    use Searchable;

    public function searchableAs(): string
    {
        return 'appointments';
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'patient_name' => $this->patient->first_name . ' ' . $this->patient->last_name,
            'patient_email' => $this->patient->user->email ?? '',
            'doctor_name' => $this->doctor->user->name ?? '',
            'appointment_date' => $this->appointment_date->timestamp,
            'status' => $this->status,
            'appointment_type' => $this->appointmentType->name ?? '',
            'doctor_id' => $this->doctor_id,
            'appointment_type_id' => $this->appointment_type_id,
            'has_insurance' => !empty($this->insurance_id),
            'created_at' => $this->created_at->timestamp,
        ];
    }

    public function getTypesenseSchema(): array
    {
        return [
            'name' => $this->searchableAs(),
            'fields' => [
                ['name' => 'id', 'type' => 'string'],
                ['name' => 'patient_name', 'type' => 'string'],
                ['name' => 'patient_email', 'type' => 'string'],
                ['name' => 'doctor_name', 'type' => 'string'],
                ['name' => 'appointment_date', 'type' => 'int64'],
                ['name' => 'status', 'type' => 'string', 'facet' => true],
                ['name' => 'appointment_type', 'type' => 'string', 'facet' => true],
                ['name' => 'doctor_id', 'type' => 'int32', 'facet' => true],
                ['name' => 'appointment_type_id', 'type' => 'int32', 'facet' => true],
                ['name' => 'has_insurance', 'type' => 'bool', 'facet' => true],
                ['name' => 'created_at', 'type' => 'int64'],
            ],
            'default_sorting_field' => 'appointment_date',
        ];
    }

    public function typesenseQueryBy(): array
    {
        return [
            'patient_name',
            'patient_email',
            'doctor_name',
            'appointment_type',
        ];
    }
}
```

---

## Utilisation Basique

### Indexer les Données Existantes

```bash
# Importer tous les patients
php artisan scout:import "App\Models\Patient"

# Importer tous les rendez-vous
php artisan scout:import "App\Models\Appointment"

# Vider et réimporter
php artisan scout:flush "App\Models\Patient"
php artisan scout:import "App\Models\Patient"
```

### Recherche Simple dans le Controller

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        if ($search) {
            // Recherche Typesense (rapide!)
            $patients = Patient::search($search)
                ->paginate(15);
        } else {
            // Requête normale
            $patients = Patient::with(['user', 'primaryDoctor'])
                ->paginate(15);
        }

        return Inertia::render('Admin/Patients/Index', [
            'patients' => $patients,
        ]);
    }
}
```

---

## Utilisation Avancée

### Recherche avec Filtres (Facettes)

```php
<?php

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $gender = $request->get('gender');
        $bloodType = $request->get('blood_type');
        $hasInsurance = $request->get('has_insurance');

        $query = Patient::search($search);

        // Filtrer par genre
        if ($gender) {
            $query->where('gender', $gender);
        }

        // Filtrer par groupe sanguin
        if ($bloodType) {
            $query->where('blood_type', $bloodType);
        }

        // Filtrer par assurance
        if ($hasInsurance) {
            $query->where('has_insurance', true);
        }

        // Tolérance aux fautes (1-2 caractères)
        $patients = $query
            ->options([
                'query_by' => 'first_name,last_name,email,phone,national_id',
                'prefix' => true,  // Support des recherches préfixées
                'num_typos' => 2,  // Tolérer 2 fautes de frappe
                'typo_tokens_threshold' => 1,
                'drop_tokens_threshold' => 2,
            ])
            ->paginate(15);

        return Inertia::render('Admin/Patients/Index', [
            'patients' => $patients,
        ]);
    }
}
```

### Recherche avec Tri

```php
// Tri par pertinence + date
$patients = Patient::search('john')
    ->options([
        'sort_by' => '_text_match:desc,created_at:desc',
    ])
    ->paginate(15);

// Tri par nom
$patients = Patient::search('john')
    ->options([
        'sort_by' => 'last_name:asc,first_name:asc',
    ])
    ->paginate(15);
```

### Recherche avec Highlighting

```php
$patients = Patient::search('john doe')
    ->options([
        'highlight_fields' => 'first_name,last_name,email',
        'highlight_start_tag' => '<mark>',
        'highlight_end_tag' => '</mark>',
    ])
    ->get();

// Dans la vue
@foreach($patients as $patient)
    {!! $patient->searchable_highlights['first_name'] ?? $patient->first_name !!}
@endforeach
```

### Facettes Dynamiques (Filtres avec Compteurs)

```php
<?php

use Typesense\Client;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '*');

        $client = app(Client::class);

        $results = $client->collections['patients']
            ->documents
            ->search([
                'q' => $search,
                'query_by' => 'first_name,last_name,email',
                'facet_by' => 'gender,blood_type,city,has_insurance',
                'max_facet_values' => 10,
            ]);

        // Résultats
        $patients = collect($results['hits'])->map(fn($hit) =>
            Patient::find($hit['document']['id'])
        );

        // Facettes pour les filtres
        $facets = [
            'genders' => $this->formatFacet($results['facet_counts'], 'gender'),
            'blood_types' => $this->formatFacet($results['facet_counts'], 'blood_type'),
            'cities' => $this->formatFacet($results['facet_counts'], 'city'),
        ];

        return Inertia::render('Admin/Patients/Index', [
            'patients' => $patients,
            'facets' => $facets,
            'search' => $search,
        ]);
    }

    private function formatFacet(array $facetCounts, string $field): array
    {
        $facet = collect($facetCounts)
            ->firstWhere('field_name', $field);

        if (!$facet) {
            return [];
        }

        return collect($facet['counts'])
            ->map(fn($count) => [
                'value' => $count['value'],
                'label' => $count['value'],
                'count' => $count['count'],
            ])
            ->toArray();
    }
}
```

---

## Combinaison avec Spatie Query Builder

**Meilleur des deux mondes:**
- Typesense pour la recherche full-text
- Spatie Query Builder pour les filtres et le tri

```php
<?php

use App\Models\Patient;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('filter.search');

        // Si recherche full-text, utiliser Typesense
        if ($search) {
            $patientIds = Patient::search($search)
                ->options(['num_typos' => 2])
                ->keys()
                ->all();

            // Puis appliquer les filtres SQL
            $patients = QueryBuilder::for(Patient::class)
                ->whereIn('id', $patientIds)
                ->with(['user', 'primaryDoctor.user'])
                ->allowedFilters([
                    AllowedFilter::exact('gender'),
                    AllowedFilter::exact('blood_type'),
                    AllowedFilter::scope('has_insurance'),
                ])
                ->allowedSorts(['first_name', 'last_name', 'created_at'])
                ->defaultSort('-created_at')
                ->paginate(15)
                ->withQueryString();
        } else {
            // Pas de recherche, filtres SQL normaux
            $patients = QueryBuilder::for(Patient::class)
                ->with(['user', 'primaryDoctor.user'])
                ->allowedFilters([
                    AllowedFilter::exact('gender'),
                    AllowedFilter::exact('blood_type'),
                    AllowedFilter::scope('has_insurance'),
                ])
                ->allowedSorts(['first_name', 'last_name', 'created_at'])
                ->defaultSort('-created_at')
                ->paginate(15)
                ->withQueryString();
        }

        return Inertia::render('Admin/Patients/Index', [
            'patients' => $patients,
        ]);
    }
}
```

---

## Performance et Scalabilité

### Benchmark: SQL LIKE vs Typesense

| Métrique | SQL LIKE | Typesense |
|----------|----------|-----------|
| **10,000 patients** | ~500ms | ~5ms |
| **100,000 patients** | ~5s | ~15ms |
| **1,000,000 patients** | ~50s | ~50ms |
| **Typo tolerance** | ❌ | ✅ |
| **Ranking** | ❌ | ✅ |

### Optimisations

**1. Indexation Asynchrone**

```php
// config/scout.php
'queue' => true,  // Indexation via queues

// Puis lancer le worker
php artisan queue:work
```

**2. Caching des Résultats**

```php
$patients = Cache::remember(
    "patients_search_{$search}_{$page}",
    now()->addMinutes(5),
    fn() => Patient::search($search)->paginate(15)
);
```

**3. Indexation Sélective**

```php
// Ne pas indexer les soft deleted
public function shouldBeSearchable(): bool
{
    return !$this->trashed() && $this->user->active;
}
```

---

## Commandes Utiles

```bash
# Importer les données
php artisan scout:import "App\Models\Patient"

# Vider l'index
php artisan scout:flush "App\Models\Patient"

# Réindexer tout
php artisan scout:flush "App\Models\Patient"
php artisan scout:import "App\Models\Patient"

# Sync incrémental (uniquement les changements)
php artisan scout:sync-index-settings
```

---

## Frontend Vue - Composable Typesense

```typescript
// composables/features/useTypesenseSearch.ts
import { ref, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import { debounce } from 'lodash-es'

export function useTypesenseSearch(initialSearch = '') {
  const search = ref(initialSearch)
  const isSearching = ref(false)

  const performSearch = debounce(() => {
    isSearching.value = true

    router.get(
      window.location.pathname,
      { search: search.value },
      {
        preserveState: true,
        preserveScroll: true,
        onFinish: () => {
          isSearching.value = false
        },
      }
    )
  }, 300)

  watch(search, () => {
    performSearch()
  })

  return {
    search,
    isSearching,
  }
}
```

---

## Conclusion

### Quand utiliser quoi ?

**Petite Application (< 10K enregistrements):**
```php
// Spatie Query Builder seul suffit
QueryBuilder::for(Patient::class)
    ->allowedFilters([...])
    ->paginate();
```

**Application Moyenne (10K - 100K enregistrements):**
```php
// Typesense pour la recherche, SQL pour les filtres
if ($search) {
    $ids = Patient::search($search)->keys();
    QueryBuilder::for(Patient::class)->whereIn('id', $ids)...
} else {
    QueryBuilder::for(Patient::class)...
}
```

**Grande Application (> 100K enregistrements):**
```php
// Typesense pour tout (recherche + filtres via facettes)
$client->collections['patients']
    ->documents
    ->search([
        'q' => $search,
        'filter_by' => 'gender:male AND has_insurance:true',
    ]);
```

---

**Prochaines étapes:**

1. ✅ Installer Docker + Typesense
2. ✅ Configurer Laravel Scout
3. ✅ Ajouter `Searchable` trait aux modèles
4. ✅ Définir le schéma Typesense
5. ✅ Importer les données existantes
6. ✅ Tester les performances
7. ✅ Déployer en production

**Ressources:**
- [Typesense Documentation](https://typesense.org/docs/)
- [Laravel Scout](https://laravel.com/docs/scout)
- [Typesense PHP Client](https://github.com/typesense/typesense-php)
