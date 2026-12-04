/**
 * Registers the service worker that makes the website installable (PWA).
 * Browsers only allow it over HTTPS (and on localhost while developing).
 */
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(() => {
            // Not installable in this browser; the website keeps working normally.
        });
    });
}
