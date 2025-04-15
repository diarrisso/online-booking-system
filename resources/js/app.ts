import '../css/app.css';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import type { DefineComponent } from 'vue';
import { createApp, h } from 'vue';
import { ZiggyVue } from 'ziggy-js';
import { initializeTheme } from './composables/useAppearance';

import PrimeVue from 'primevue/config';
import Aura from '@primeuix/themes/aura';
import ToastService from 'primevue/toastservice';

import Calendar from 'primevue/calendar'
import InputText from 'primevue/inputtext'
import Button from 'primevue/button'
import 'primeicons/primeicons.css';

// ------------------------------------------------

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(`./pages/${name}.vue`, import.meta.glob<DefineComponent>('./pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        const vueApp = createApp({ render: () => h(App, props) });

        vueApp.use(ToastService);
        vueApp.use(PrimeVue, {
            theme: {
                preset: Aura,
                options: {
                    prefix: 'p',
                    darkModeSelector: false || 'none',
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
    },
    progress: {
        color: '#4B5563',
    },
});

// 🎨 Gère dark/light mode au chargement
initializeTheme();
