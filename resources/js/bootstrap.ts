/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */

import axios from 'axios';

// Set default axios headers
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Get CSRF token from meta tag and set it as default header
// We need to ensure the DOM is ready before querying for the CSRF token
const setCSRFToken = () => {
    const token = document.head.querySelector<HTMLMetaElement>('meta[name="csrf-token"]');

    if (token) {
        axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
    } else {
        console.error('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
    }
};

// If DOM is already loaded, set the token immediately
if (document.readyState === 'loading') {
    // DOM is still loading, wait for it
    document.addEventListener('DOMContentLoaded', setCSRFToken);
} else {
    // DOM is already ready, set token now
    setCSRFToken();
}

export default axios;
