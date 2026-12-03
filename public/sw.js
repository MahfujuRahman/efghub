/*
 * Service worker for the installable website (PWA, SPEC §3).
 *
 * Security rule: only the built design files (/build/*), the icons and the offline
 * page are ever stored on the device. API answers, admin pages and anything behind
 * a sign-in always go to the network and are never cached.
 */
const CACHE = 'site-static-v1';
const OFFLINE_URL = '/offline.html';
const PRECACHE = [OFFLINE_URL, '/icons/icon-192.png', '/icons/icon-512.png'];

const NEVER_CACHE = [/^\/api\//, /^\/sanctum\//, /^\/admin/, /^\/storage\//, /^\/up$/];

self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(CACHE).then((cache) => cache.addAll(PRECACHE)));
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys.filter((key) => key !== CACHE).map((key) => caches.delete(key))))
            .then(() => self.clients.claim()),
    );
});

self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);

    if (request.method !== 'GET' || url.origin !== self.location.origin || NEVER_CACHE.some((rule) => rule.test(url.pathname))) {
        return; // straight to the network, nothing stored
    }

    // Page navigations: always the network; the offline page only when there is no connection.
    if (request.mode === 'navigate') {
        event.respondWith(fetch(request).catch(() => caches.match(OFFLINE_URL)));

        return;
    }

    // Built assets have hashed names and never change: cache first.
    if (url.pathname.startsWith('/build/') || url.pathname.startsWith('/icons/')) {
        event.respondWith(
            caches.match(request).then((cached) => cached ?? fetch(request).then((response) => {
                if (response.ok) {
                    const copy = response.clone();
                    caches.open(CACHE).then((cache) => cache.put(request, copy));
                }

                return response;
            })),
        );
    }
});
