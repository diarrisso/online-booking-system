# useQueryFilters - Guide d'utilisation

Composable Vue 3 pour intégrer les filtres Spatie QueryBuilder dans les pages Admin.

## Installation

Le composable est déjà exporté depuis `@/composables`:

```typescript
import { useQueryFilters } from '@/composables';
```

## Utilisation basique

```vue
<script setup lang="ts">
import { useQueryFilters } from '@/composables';

const {
    filters,
    sort,
    perPage,
    isLoading,
    activeFiltersCount,
    applyFilters,
    resetFilters,
    toggleSort,
    setPerPage
} = useQueryFilters({
    defaultPerPage: 20,
    defaultSort: '-created_at'
});
</script>

<template>
    <div class="filters">
        <!-- Recherche avec debounce automatique -->
        <input
            v-model="filters.search"
            placeholder="Rechercher..."
            class="input"
        />

        <!-- Filtre select -->
        <select v-model="filters.status" @change="applyFilters()">
            <option value="">Tous les statuts</option>
            <option value="active">Actif</option>
            <option value="inactive">Inactif</option>
        </select>

        <!-- Bouton reset -->
        <button
            v-if="activeFiltersCount > 0"
            @click="resetFilters"
        >
            Réinitialiser ({{ activeFiltersCount }})
        </button>
    </div>

    <!-- Table avec tri -->
    <table>
        <thead>
            <tr>
                <th @click="toggleSort('name')" class="cursor-pointer">
                    Nom
                    <SortIcon :direction="getSortDirection('name')" />
                </th>
                <th @click="toggleSort('created_at')" class="cursor-pointer">
                    Date
                    <SortIcon :direction="getSortDirection('created_at')" />
                </th>
            </tr>
        </thead>
        <tbody>
            <!-- ... -->
        </tbody>
    </table>

    <!-- Pagination -->
    <select v-model="perPage" @change="setPerPage(perPage)">
        <option v-for="option in [10, 20, 50, 100]" :key="option" :value="option">
            {{ option }} par page
        </option>
    </select>
</template>
```

## Exemple complet - Page Patients

```vue
<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { useQueryFilters } from '@/composables';
import { ChevronUp, ChevronDown, X } from 'lucide-vue-next';

interface Props {
    patients: {
        data: Patient[];
        meta: PaginationMeta;
    };
    filters: Record<string, any>;
}

const props = defineProps<Props>();

const {
    filters,
    isLoading,
    activeFiltersCount,
    hasActiveFilters,
    applyFilters,
    resetFilters,
    toggleSort,
    getSortDirection,
    setDateRange,
    getFilteredUrl
} = useQueryFilters({
    defaultPerPage: 20,
    defaultSort: '-created_at',
    onFiltersApplied: () => {
        console.log('Filtres appliqués');
    }
});

// Export avec filtres actuels
const exportUrl = computed(() => getFilteredUrl('/admin/patients/export'));
</script>

<template>
    <Head title="Patients" />

    <div class="space-y-4">
        <!-- Barre de filtres -->
        <div class="flex gap-4 items-center">
            <div class="flex-1">
                <input
                    v-model="filters.search"
                    type="search"
                    placeholder="Rechercher par nom, email, téléphone..."
                    class="w-full rounded-md border-gray-300"
                />
            </div>

            <select
                v-model="filters.gender"
                @change="applyFilters()"
                class="rounded-md border-gray-300"
            >
                <option value="">Tous genres</option>
                <option value="male">Homme</option>
                <option value="female">Femme</option>
            </select>

            <select
                v-model="filters.blood_type"
                @change="applyFilters()"
                class="rounded-md border-gray-300"
            >
                <option value="">Groupe sanguin</option>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
            </select>

            <!-- Date range -->
            <input
                type="date"
                v-model="filters.from_date"
                @change="applyFilters()"
                class="rounded-md border-gray-300"
            />
            <input
                type="date"
                v-model="filters.to_date"
                @change="applyFilters()"
                class="rounded-md border-gray-300"
            />

            <!-- Reset -->
            <button
                v-if="hasActiveFilters"
                @click="resetFilters"
                class="flex items-center gap-1 text-red-600"
            >
                <X class="w-4 h-4" />
                Réinitialiser ({{ activeFiltersCount }})
            </button>

            <!-- Export -->
            <a
                :href="exportUrl"
                class="btn btn-secondary"
            >
                Exporter
            </a>
        </div>

        <!-- Loading indicator -->
        <div v-if="isLoading" class="text-center py-4">
            Chargement...
        </div>

        <!-- Table -->
        <table class="min-w-full">
            <thead>
                <tr>
                    <th
                        @click="toggleSort('name')"
                        class="cursor-pointer hover:bg-gray-100"
                    >
                        <div class="flex items-center gap-1">
                            Nom
                            <template v-if="getSortDirection('name')">
                                <ChevronUp v-if="getSortDirection('name') === 'asc'" class="w-4 h-4" />
                                <ChevronDown v-else class="w-4 h-4" />
                            </template>
                        </div>
                    </th>
                    <th
                        @click="toggleSort('email')"
                        class="cursor-pointer hover:bg-gray-100"
                    >
                        Email
                    </th>
                    <th
                        @click="toggleSort('created_at')"
                        class="cursor-pointer hover:bg-gray-100"
                    >
                        Créé le
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="patient in patients.data" :key="patient.id">
                    <td>{{ patient.user.name }}</td>
                    <td>{{ patient.user.email }}</td>
                    <td>{{ patient.created_at }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
```

## API Reference

### Options

| Option | Type | Default | Description |
|--------|------|---------|-------------|
| `route` | `string` | URL actuelle | Route pour la navigation |
| `defaultPerPage` | `number` | 20 | Items par page par défaut |
| `perPageOptions` | `number[]` | [10,20,50,100] | Options de pagination |
| `defaultSort` | `string` | '-created_at' | Tri par défaut |
| `preserveScroll` | `boolean` | true | Préserver le scroll |
| `onFiltersApplied` | `() => void` | - | Callback après application |
| `onFiltersReset` | `() => void` | - | Callback après reset |

### Retours

| Propriété | Type | Description |
|-----------|------|-------------|
| `filters` | `Ref<Record>` | Valeurs des filtres |
| `sort` | `Ref<string>` | Colonne de tri actuelle |
| `perPage` | `Ref<number>` | Items par page |
| `isLoading` | `Ref<boolean>` | État de chargement |
| `activeFiltersCount` | `ComputedRef<number>` | Nombre de filtres actifs |
| `hasActiveFilters` | `ComputedRef<boolean>` | Si des filtres sont actifs |

### Méthodes

| Méthode | Description |
|---------|-------------|
| `applyFilters()` | Applique les filtres et recharge |
| `applyFiltersDebounced(key, delay)` | Applique avec délai |
| `setFilter(key, value)` | Définit un filtre |
| `removeFilter(key)` | Supprime un filtre |
| `resetFilters()` | Réinitialise tout |
| `toggleSort(column)` | Toggle tri ASC/DESC/none |
| `setSort(column, direction)` | Définit le tri |
| `getSortDirection(column)` | Obtient la direction |
| `setPerPage(value)` | Change la pagination |
| `setDateRange(startKey, endKey, start, end)` | Définit une plage de dates |
| `getFilteredUrl(baseUrl)` | URL avec filtres pour export |

## Format URL Spatie

Le composable génère automatiquement les URLs au format Spatie QueryBuilder:

```
/admin/patients?filter[search]=john&filter[status]=active&sort=-created_at&per_page=20
```

## Bonnes pratiques

1. **Debounce automatique** - La recherche est automatiquement debounced (400ms)
2. **Nettoyage** - Les valeurs vides sont automatiquement retirées
3. **Préservation d'état** - Le scroll et l'état Inertia sont préservés
4. **Type-safe** - Utiliser les interfaces TypeScript fournies

## Migration depuis l'ancien système

Si vous avez des filtres manuels:

```typescript
// Avant
const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');

const applyFilters = () => {
    router.get(route('admin.patients.index'), {
        search: search.value,
        status: status.value,
    });
};

// Après
const { filters, applyFilters } = useQueryFilters();
// filters.search et filters.status sont automatiquement initialisés depuis props
```
