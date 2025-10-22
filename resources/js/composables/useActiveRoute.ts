import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

/**
 * Composable for detecting active routes in navigation
 * Supports exact matching and parent route matching
 */
export function useActiveRoute() {
    const page = usePage();

    /**
     * Check if a given URL is the active route
     * @param href - The URL to check
     * @param exact - If true, only exact matches are considered active (default: false)
     */
    const isActive = (href: string | undefined, exact: boolean = false): boolean => {
        if (!href) return false;

        const currentUrl = page.url;

        // Exact match
        if (currentUrl === href) {
            return true;
        }

        // If exact matching is required, stop here
        if (exact) {
            return false;
        }

        // Parent route matching: /admin/patients should be active when on /admin/patients/123
        // Remove trailing slashes for consistent comparison
        const normalizedHref = href.replace(/\/$/, '');
        const normalizedCurrentUrl = currentUrl.replace(/\/$/, '');

        return normalizedCurrentUrl.startsWith(normalizedHref + '/');
    };

    return {
        isActive,
        currentUrl: computed(() => page.url),
    };
}
