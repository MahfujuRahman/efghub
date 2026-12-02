/**
 * Shared by both Vite entries (app.js for the Vue SPA, admin.js for the Blade admin portal).
 * Sets the axios defaults, SweetAlert2 and the global toast once.
 * Ziggy is deliberately not loaded: it would expose admin route names to the public SPA.
 */
import axios from 'axios';
import Swal from 'sweetalert2';
import './plugin/toast.js';

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios.defaults.headers.common.Accept = 'application/json';
window.axios.defaults.withCredentials = true;

const csrfToken = document.querySelector('meta[name="csrf-token"]');

if (csrfToken) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken.content;
}

window.Swal = Swal;
