import '../css/app.css';
import './bootstrap';
// import './echo'; // Temporairement désactivé - démarrer le serveur Reverb avec `php artisan reverb:start` pour activer

import { createInertiaApp, router } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import type { DefineComponent } from 'vue';
import { createApp, h } from 'vue';
import { ZiggyVue } from 'ziggy-js';
import { initializeTheme } from './composables/features/useTheme';
import { i18n, loadLocaleMessages } from './i18n';

import Aura from '@primeuix/themes/aura';
import PrimeVue from 'primevue/config';
import ToastService from 'primevue/toastservice';

import 'primeicons/primeicons.css';
import Button from 'primevue/button';
import Calendar from 'primevue/calendar';
import InputText from 'primevue/inputtext';

// ------------------------------------------------

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => resolvePageComponent(`./pages/${name}.vue`, import.meta.glob<DefineComponent>('./pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        const vueApp = createApp({ render: () => h(App, props) });

        // Load translations from Inertia props
        if (props.initialPage.props.translations && props.initialPage.props.locale) {
            loadLocaleMessages(props.initialPage.props.locale as string, props.initialPage.props.translations as Record<string, any>);
        }

        vueApp.use(i18n);
        vueApp.use(ToastService);
        vueApp.use(PrimeVue, {
            theme: {
                preset: Aura,
                options: {
                    prefix: 'p',
                    darkModeSelector: '.dark',
                    cssLayer: false,
                },
            },
        });

        vueApp.component('Calendar', Calendar);
        vueApp.component('InputText', InputText);
        vueApp.component('Button', Button);

        vueApp.use(plugin);
        vueApp.use(ZiggyVue);

        vueApp.mount(el);

        // Listen for Inertia page updates to reload translations dynamically
        router.on('success', (event) => {
            const page = event.detail.page;
            if (page.props.translations && page.props.locale) {
                loadLocaleMessages(page.props.locale as string, page.props.translations as Record<string, any>);
            }
        });
    },
    progress: {
        color: '#4B5563',
    },
});

// 🎨 Gère dark/light mode au chargement
initializeTheme();

// 🔧 Enregistrer le Service Worker pour le mode offline
if ('serviceWorker' in navigator && import.meta.env.PROD) {
    window.addEventListener('load', async () => {
        const { registerServiceWorker } = await import('./utils/registerSW');
        const result = await registerServiceWorker();

        if (result.isRegistered) {
            console.log('✅ PWA activé avec succès - Mode offline disponible');
        }
    });
}
