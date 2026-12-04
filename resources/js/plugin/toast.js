import iziToast from 'izitoast';
import 'izitoast/dist/css/iziToast.min.css';

const allowedTypes = ['success', 'error', 'warning', 'info'];

// iziToast inserts title and message as HTML: escape them so a server message that
// echoes user input can never inject markup.
const escapeHtml = (value) => String(value)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');

/**
 * Global toast: window.$toast(message, type = 'success', title).
 * Unknown types fall back to "info"; empty messages are ignored.
 */
if (typeof window.$toast !== 'function') {
    window.$toast = function (message, type = 'success', title) {
        if (message === null || message === undefined || String(message).trim() === '') {
            return;
        }

        const toastType = allowedTypes.includes(type) ? type : 'info';

        iziToast[toastType]({
            position: 'topCenter',
            title: escapeHtml(title ?? toastType.charAt(0).toUpperCase() + toastType.slice(1)),
            message: escapeHtml(message),
            progressBar: true,
            pauseOnHover: true,
        });
    };
}
