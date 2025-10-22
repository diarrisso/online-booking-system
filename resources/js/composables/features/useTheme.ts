import { onMounted, ref } from 'vue';
import { useEnvironment } from '@/composables/core/useEnvironment';
import { useCookie } from '@/composables/core/useCookie';

type Appearance = 'light' | 'dark' | 'system';

/**
 * Update the document theme based on appearance setting
 */
export function updateTheme(value: Appearance) {
    const { onClient } = useEnvironment();

    onClient(() => {
        if (value === 'system') {
            const mediaQueryList = window.matchMedia('(prefers-color-scheme: dark)');
            const systemTheme = mediaQueryList.matches ? 'dark' : 'light';
            document.documentElement.classList.toggle('dark', systemTheme === 'dark');
        } else {
            document.documentElement.classList.toggle('dark', value === 'dark');
        }
    });
}

/**
 * Get media query for system color scheme
 */
const getMediaQuery = () => {
    const { onClient } = useEnvironment();
    return onClient(() => window.matchMedia('(prefers-color-scheme: dark)'), null);
};

/**
 * Get stored appearance from localStorage
 */
const getStoredAppearance = (): Appearance | null => {
    const { onClient } = useEnvironment();
    return onClient(() => localStorage.getItem('appearance') as Appearance | null, null) ?? null;
};

/**
 * Handle system theme changes
 */
const handleSystemThemeChange = () => {
    const currentAppearance = getStoredAppearance();
    updateTheme(currentAppearance || 'system');
};

/**
 * Initialize theme on app load
 */
export function initializeTheme() {
    const { onClient } = useEnvironment();

    onClient(() => {
        // Initialize theme from saved preference or default to system
        const savedAppearance = getStoredAppearance();
        updateTheme(savedAppearance || 'system');

        // Set up system theme change listener
        getMediaQuery()?.addEventListener('change', handleSystemThemeChange);
    });
}

/**
 * Theme management composable with dark mode support
 *
 * @returns Theme utilities
 *
 * @example
 * ```ts
 * const { appearance, updateAppearance } = useTheme();
 *
 * updateAppearance('dark'); // Switch to dark mode
 * updateAppearance('system'); // Follow system preference
 * ```
 */
export function useTheme() {
    const { setCookie } = useCookie();
    const appearance = ref<Appearance>('system');

    onMounted(() => {
        initializeTheme();

        const savedAppearance = localStorage.getItem('appearance') as Appearance | null;
        if (savedAppearance) {
            appearance.value = savedAppearance;
        }
    });

    function updateAppearance(value: Appearance) {
        appearance.value = value;

        // Store in localStorage for client-side persistence
        localStorage.setItem('appearance', value);

        // Store in cookie for SSR (1 year expiry)
        setCookie('appearance', value, {
            maxAge: 365 * 24 * 60 * 60,
        });

        updateTheme(value);
    }

    return {
        appearance,
        updateAppearance,
    };
}

// Legacy export for backward compatibility
export { useTheme as useAppearance };
