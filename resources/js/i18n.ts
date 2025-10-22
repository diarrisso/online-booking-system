import { createI18n } from 'vue-i18n';

// Create i18n instance with default values
// Actual locale and translations will be loaded in app.ts setup function
export const i18n = createI18n({
    legacy: false, // Use Composition API mode
    locale: 'fr', // Default locale
    fallbackLocale: 'fr',
    messages: {}, // Empty messages, will be populated later
    globalInjection: true,
    missingWarn: false,
    fallbackWarn: false,
});

// Export translation helper for use in components
export function loadLocaleMessages(locale: string, messages: Record<string, any>) {
    i18n.global.setLocaleMessage(locale, messages);
    i18n.global.locale.value = locale;
}
