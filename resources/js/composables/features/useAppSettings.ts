import type { AppSettings } from '@/types';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

/**
 * Access application-wide settings configured by admin
 *
 * These settings are centrally managed in the database and shared
 * across all pages via Inertia shared props.
 *
 * @example
 * ```ts
 * const { primaryColor, secondaryColor, appName } = useAppSettings();
 *
 * // Access settings
 * console.log(primaryColor.value); // "204 70% 57%"
 * console.log(appName.value); // "Cabinet Médical"
 * ```
 */
export function useAppSettings() {
    const page = usePage<{ appSettings: AppSettings }>();

    const settings = computed(() => page.props.appSettings);

    const primaryColor = computed(() => settings.value?.primary_color ?? '204 70% 57%');
    const secondaryColor = computed(() => settings.value?.secondary_color ?? '0 0% 92.1%');
    const defaultLocale = computed(() => settings.value?.default_locale ?? 'fr');
    const appName = computed(() => settings.value?.app_name ?? 'Cabinet Médical');
    const timezone = computed(() => settings.value?.timezone ?? 'Europe/Paris');
    const defaultTheme = computed(() => settings.value?.default_theme ?? 'system');

    /**
     * Apply color scheme to CSS variables
     * Useful for dynamic theming
     */
    const applyColorScheme = () => {
        if (typeof document === 'undefined') return;

        const root = document.documentElement;
        root.style.setProperty('--primary', primaryColor.value);
        root.style.setProperty('--secondary', secondaryColor.value);
    };

    /**
     * Get all settings as object
     */
    const all = computed<AppSettings>(() => ({
        primary_color: primaryColor.value,
        secondary_color: secondaryColor.value,
        default_locale: defaultLocale.value,
        app_name: appName.value,
        timezone: timezone.value,
        default_theme: defaultTheme.value,
    }));

    return {
        // Individual settings
        primaryColor,
        secondaryColor,
        defaultLocale,
        appName,
        timezone,
        defaultTheme,

        // All settings
        settings: all,

        // Utilities
        applyColorScheme,
    };
}
