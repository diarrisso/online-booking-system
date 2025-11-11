import { router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

interface FilterParams {
    search?: string;
    status?: string;
    from_date?: string;
    to_date?: string;
    gender?: string;
    blood_type?: string;
    sort?: string;
    per_page?: number;
    [key: string]: any;
}

/**
 * Composable réutilisable pour gérer les filtres avec Spatie Query Builder
 */
export function useQueryFilters(initialFilters: FilterParams = {}) {
    const filters = ref<FilterParams>({ ...initialFilters });
    const isLoading = ref(false);

    /**
     * Applique les filtres à l'URL et recharge la page
     */
    const applyFilters = (preserveScroll = true) => {
        isLoading.value = true;

        // Nettoyer les valeurs vides
        const cleanFilters = Object.fromEntries(Object.entries(filters.value).filter(([_, value]) => value !== '' && value !== null));

        router.get(window.location.pathname, cleanFilters, {
            preserveState: true,
            preserveScroll,
            onFinish: () => {
                isLoading.value = false;
            },
        });
    };

    /**
     * Réinitialise tous les filtres
     */
    const resetFilters = () => {
        filters.value = {};
        applyFilters(false);
    };

    /**
     * Met à jour un filtre spécifique
     */
    const setFilter = (key: string, value: any) => {
        filters.value[key] = value;
    };

    /**
     * Supprime un filtre spécifique
     */
    const removeFilter = (key: string) => {
        delete filters.value[key];
        applyFilters();
    };

    /**
     * Change le tri
     */
    const sortBy = (column: string) => {
        const currentSort = filters.value.sort || '';

        // Toggle entre asc/desc
        if (currentSort === column) {
            filters.value.sort = `-${column}`; // Descendant
        } else if (currentSort === `-${column}`) {
            delete filters.value.sort; // Retirer le tri
        } else {
            filters.value.sort = column; // Ascendant
        }

        applyFilters();
    };

    /**
     * Génère l'URL avec les filtres actuels
     */
    const buildUrl = (baseUrl: string) => {
        const params = new URLSearchParams();
        Object.entries(filters.value).forEach(([key, value]) => {
            if (value !== null && value !== '') {
                params.append(key, String(value));
            }
        });
        return `${baseUrl}?${params.toString()}`;
    };

    // Watch pour debounce la recherche
    let searchTimeout: NodeJS.Timeout;
    watch(
        () => filters.value.search,
        (newValue) => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                applyFilters();
            }, 500); // Debounce de 500ms
        },
    );

    return {
        filters,
        isLoading,
        applyFilters,
        resetFilters,
        setFilter,
        removeFilter,
        sortBy,
        buildUrl,
    };
}
