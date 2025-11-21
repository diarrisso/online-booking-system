import { router, usePage } from '@inertiajs/vue3';
import { computed, ref, watch, type Ref } from 'vue';

/**
 * Filter configuration for Spatie QueryBuilder integration
 */
export interface FilterConfig {
    /** Filter key (maps to filter[key] in URL) */
    key: string;
    /** Default value */
    default?: any;
    /** Whether to debounce this filter (useful for search) */
    debounce?: boolean;
    /** Custom debounce delay in ms (default: 400) */
    debounceDelay?: number;
}

/**
 * Sort direction indicator
 */
export type SortDirection = 'asc' | 'desc' | null;

/**
 * Sort state for a column
 */
export interface SortState {
    column: string;
    direction: SortDirection;
}

/**
 * Options for the useQueryFilters composable
 */
export interface UseQueryFiltersOptions {
    /** Route name or URL to navigate to when applying filters */
    route?: string;
    /** Default items per page */
    defaultPerPage?: number;
    /** Available per page options */
    perPageOptions?: number[];
    /** Default sort column */
    defaultSort?: string;
    /** Whether to preserve scroll position on filter changes */
    preserveScroll?: boolean;
    /** Callback when filters are applied */
    onFiltersApplied?: () => void;
    /** Callback when filters are reset */
    onFiltersReset?: () => void;
}

/**
 * Production-ready composable for managing filters with Spatie QueryBuilder
 *
 * Features:
 * - Full Spatie QueryBuilder URL format support (filter[key]=value)
 * - Debounced search with configurable delay
 * - Sort state management with ASC/DESC toggle
 * - Pagination helpers
 * - Active filters tracking
 * - URL synchronization
 * - TypeScript support
 *
 * @example
 * ```ts
 * const {
 *   filters,
 *   sort,
 *   perPage,
 *   applyFilters,
 *   resetFilters,
 *   setFilter,
 *   toggleSort,
 *   activeFiltersCount
 * } = useQueryFilters({
 *   defaultPerPage: 20,
 *   defaultSort: '-created_at'
 * });
 *
 * // In template
 * <input v-model="filters.search" @input="applyFiltersDebounced" />
 * <select v-model="filters.status" @change="applyFilters">
 * <button @click="toggleSort('name')">Sort by Name</button>
 * ```
 */
export function useQueryFilters(options: UseQueryFiltersOptions = {}) {
    const {
        route: routeName,
        defaultPerPage = 20,
        perPageOptions = [10, 20, 50, 100],
        defaultSort = '-created_at',
        preserveScroll = true,
        onFiltersApplied,
        onFiltersReset,
    } = options;

    const page = usePage();

    // Initialize filters from URL or defaults
    const initialFilters = (page.props.filters as Record<string, any>) || {};

    // Parse initial filters - handle both flat and nested formats
    const parseInitialFilters = (): Record<string, any> => {
        const parsed: Record<string, any> = {};

        // Handle filter[key] format from Spatie
        if (initialFilters.filter && typeof initialFilters.filter === 'object') {
            Object.assign(parsed, initialFilters.filter);
        }

        // Handle flat format (legacy support)
        Object.entries(initialFilters).forEach(([key, value]) => {
            if (key !== 'filter' && key !== 'sort' && key !== 'per_page') {
                parsed[key] = value;
            }
        });

        return parsed;
    };

    // State
    const filters: Ref<Record<string, any>> = ref(parseInitialFilters());
    const sort: Ref<string> = ref(initialFilters.sort || defaultSort);
    const perPage: Ref<number> = ref(parseInt(initialFilters.per_page as string) || defaultPerPage);
    const isLoading = ref(false);
    const debounceTimers: Record<string, ReturnType<typeof setTimeout>> = {};

    /**
     * Get the current sort state for a column
     */
    const getSortState = (column: string): SortState => {
        const currentSort = sort.value;
        if (currentSort === column) {
            return { column, direction: 'asc' };
        } else if (currentSort === `-${column}`) {
            return { column, direction: 'desc' };
        }
        return { column, direction: null };
    };

    /**
     * Check if a column is currently sorted
     */
    const isSorted = (column: string): boolean => {
        return sort.value === column || sort.value === `-${column}`;
    };

    /**
     * Get sort direction for a column
     */
    const getSortDirection = (column: string): SortDirection => {
        return getSortState(column).direction;
    };

    /**
     * Count of active filters (excluding empty values and sentinel values)
     */
    const activeFiltersCount = computed(() => {
        return Object.values(filters.value).filter(
            (value) => value !== '' && value !== null && value !== undefined && value !== 'all' && value !== 'none',
        ).length;
    });

    /**
     * Check if any filters are active
     */
    const hasActiveFilters = computed(() => activeFiltersCount.value > 0);

    /**
     * Build URL parameters in Spatie QueryBuilder format
     */
    const buildQueryParams = (): Record<string, any> => {
        const params: Record<string, any> = {};

        // Add filters in filter[key] format
        // Exclude empty strings, null, undefined, and "all" sentinel values
        Object.entries(filters.value).forEach(([key, value]) => {
            if (value !== '' && value !== null && value !== undefined && value !== 'all' && value !== 'none') {
                params[`filter[${key}]`] = value;
            }
        });

        // Add sort
        if (sort.value) {
            params.sort = sort.value;
        }

        // Add pagination
        if (perPage.value !== defaultPerPage) {
            params.per_page = perPage.value;
        }

        return params;
    };

    /**
     * Apply filters and navigate
     */
    const applyFilters = (options: { preserveScroll?: boolean } = {}) => {
        isLoading.value = true;

        const params = buildQueryParams();
        const targetRoute = routeName || window.location.pathname;

        router.get(targetRoute, params, {
            preserveState: true,
            preserveScroll: options.preserveScroll ?? preserveScroll,
            onFinish: () => {
                isLoading.value = false;
                onFiltersApplied?.();
            },
        });
    };

    /**
     * Apply filters with debounce (useful for search inputs)
     */
    const applyFiltersDebounced = (key: string = 'default', delay: number = 400) => {
        if (debounceTimers[key]) {
            clearTimeout(debounceTimers[key]);
        }

        debounceTimers[key] = setTimeout(() => {
            applyFilters();
        }, delay);
    };

    /**
     * Set a single filter value
     */
    const setFilter = (key: string, value: any) => {
        filters.value[key] = value;
    };

    /**
     * Remove a single filter
     */
    const removeFilter = (key: string) => {
        delete filters.value[key];
        applyFilters();
    };

    /**
     * Reset all filters to defaults
     */
    const resetFilters = () => {
        // Clear all debounce timers
        Object.values(debounceTimers).forEach(clearTimeout);

        filters.value = {};
        sort.value = defaultSort;
        perPage.value = defaultPerPage;

        applyFilters({ preserveScroll: false });
        onFiltersReset?.();
    };

    /**
     * Toggle sort for a column (cycles: asc -> desc -> none)
     */
    const toggleSort = (column: string) => {
        const currentState = getSortState(column);

        if (currentState.direction === null) {
            sort.value = column; // ASC
        } else if (currentState.direction === 'asc') {
            sort.value = `-${column}`; // DESC
        } else {
            sort.value = defaultSort; // Reset to default
        }

        applyFilters();
    };

    /**
     * Set sort directly
     */
    const setSort = (column: string, direction: 'asc' | 'desc' = 'asc') => {
        sort.value = direction === 'desc' ? `-${column}` : column;
        applyFilters();
    };

    /**
     * Change items per page
     */
    const setPerPage = (value: number) => {
        perPage.value = value;
        applyFilters({ preserveScroll: false });
    };

    /**
     * Set date range filter
     */
    const setDateRange = (startKey: string, endKey: string, start: string | null, end: string | null) => {
        if (start) {
            filters.value[startKey] = start;
        } else {
            delete filters.value[startKey];
        }

        if (end) {
            filters.value[endKey] = end;
        } else {
            delete filters.value[endKey];
        }

        applyFilters();
    };

    /**
     * Get URL with current filters (useful for export links)
     */
    const getFilteredUrl = (baseUrl: string): string => {
        const params = buildQueryParams();
        const searchParams = new URLSearchParams();

        Object.entries(params).forEach(([key, value]) => {
            searchParams.append(key, String(value));
        });

        const queryString = searchParams.toString();
        return queryString ? `${baseUrl}?${queryString}` : baseUrl;
    };

    /**
     * Watch for search input changes with auto-debounce
     */
    watch(
        () => filters.value.search,
        (newValue, oldValue) => {
            if (newValue !== oldValue) {
                applyFiltersDebounced('search', 400);
            }
        },
    );

    return {
        // State
        filters,
        sort,
        perPage,
        isLoading,

        // Computed
        activeFiltersCount,
        hasActiveFilters,
        perPageOptions,

        // Filter actions
        applyFilters,
        applyFiltersDebounced,
        setFilter,
        removeFilter,
        resetFilters,
        setDateRange,

        // Sort actions
        toggleSort,
        setSort,
        getSortState,
        getSortDirection,
        isSorted,

        // Pagination
        setPerPage,

        // Utilities
        getFilteredUrl,
        buildQueryParams,
    };
}

/**
 * Type helper for filter values
 */
export type FilterValues<T extends Record<string, any>> = {
    [K in keyof T]?: T[K];
};

export default useQueryFilters;
