/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */

import axios from 'axios';

// Set default axios headers
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Get CSRF token from meta tag and set it as default header
const setCSRFToken = () => {
    const token = document.head.querySelector<HTMLMetaElement>('meta[name="csrf-token"]');

    if (token?.content) {
        axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
    } else {
        console.error('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
    }
};

// Wait for DOM to be fully ready before setting CSRF token
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setCSRFToken);
} else if (document.readyState === 'interactive' || document.readyState === 'complete') {
    // DOM is ready, but give it a microtask to ensure head is fully parsed
    queueMicrotask(setCSRFToken);
} else {
    setCSRFToken();
}

// Refresh CSRF token on Inertia navigation to prevent stale token errors
import { router } from '@inertiajs/vue3';

router.on('navigate', () => {
    setCSRFToken();
});

// Handle CSRF errors globally - reload page to get fresh token
window.addEventListener('unhandledrejection', (event) => {
    if (event.reason?.response?.status === 419) {
        console.warn('CSRF token mismatch detected, reloading page...');
        window.location.reload();
    }
});

export default axios;
