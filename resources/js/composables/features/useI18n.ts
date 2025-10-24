import axios from '@/bootstrap';
import { useFormMessages } from '@/composables/forms/useFormMessages';
import { router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useI18n as useVueI18n } from 'vue-i18n';

/**
 * Internationalization composable for multi-language support
 *
 * @returns i18n utilities
 *
 * @example
 * ```ts
 * const { locale, switchLocale, trans } = useI18n();
 *
 * await switchLocale('fr'); // Switch to French
 * const greeting = trans('welcome.message', { name: 'John' });
 * ```
 */
export function useI18n() {
    const page = usePage();
    const { t, locale: i18nLocale } = useVueI18n();
    const { showError } = useFormMessages();

    const locale = computed(() => page.props.locale as string);
    const availableLocales = computed(
        () =>
            page.props.availableLocales as Array<{
                code: string;
                name: string;
                flag: string;
            }>,
    );

    /**
     * Switch the application locale
     * @param newLocale New locale code (e.g., 'en', 'fr', 'de')
     */
    const switchLocale = async (newLocale: string) => {
        try {
            const response = await axios.post(route('language.switch'), {
                locale: newLocale,
            });

            if (response.data.success) {
                // Update vue-i18n locale immediately
                i18nLocale.value = newLocale;

                // Use Inertia visit to reload with new translations (no full page refresh)
                router.visit(window.location.pathname, {
                    preserveScroll: true,
                    preserveState: false,
                    only: ['locale', 'translations'], // Only fetch these props
                    onSuccess: () => {
                        // Translations are automatically reloaded via app.ts setup
                        console.log('Language switched to:', newLocale);
                    },
                });
            }
        } catch (error) {
            console.error('Failed to switch locale:', error);
            showError('Failed to switch language. Please try again.');
        }
    };

    /**
     * Translate a key with parameters
     * @param key Translation key
     * @param params Optional parameters for interpolation
     * @returns Translated string
     */
    const trans = (key: string, params?: Record<string, any>) => {
        return t(key, params);
    };

    /**
     * Check if a translation key exists
     * @param key Translation key
     * @returns True if translation exists
     */
    const hasTranslation = (key: string): boolean => {
        return i18nLocale.value && t(key) !== key;
    };

    /**
     * Get current locale info
     */
    const currentLocaleInfo = computed(() => {
        return (
            availableLocales.value.find((l) => l.code === locale.value) || {
                code: 'en',
                name: 'English',
                flag: '🇬🇧',
            }
        );
    });

    return {
        locale,
        availableLocales,
        currentLocaleInfo,
        switchLocale,
        trans,
        t: trans, // Alias for convenience
        hasTranslation,
    };
}

// Legacy export for backward compatibility
export { useI18n as useTranslation };
