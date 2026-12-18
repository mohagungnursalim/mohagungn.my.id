const CACHE_PREFIX = 'mohagungnursalim-';
const CACHE_NAME = `${CACHE_PREFIX}125`;

self.addEventListener('install', (event) => {
    event.waitUntil(self.skipWaiting());
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames
                    .filter((name) => name.startsWith(CACHE_PREFIX) && name !== CACHE_NAME)
                    .map((name) => caches.delete(name))
            );
        }).then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const requestUrl = new URL(event.request.url);

    if (
        event.request.method !== 'GET' ||
        requestUrl.origin !== self.location.origin ||
        event.request.headers.has('range') ||
        !(
            requestUrl.pathname === '/' ||
            requestUrl.pathname === '/manifest.json' ||
            requestUrl.pathname.startsWith('/img/') ||
            requestUrl.pathname.startsWith('/build/')
        )
    ) {
        return;
    }

    event.respondWith(
        (async () => {
            try {
                const response = await fetch(event.request);

                if (response.ok && response.type === 'basic') {
                    const cache = await caches.open(CACHE_NAME);
                    event.waitUntil(cache.put(event.request, response.clone()));
                }

                return response;
            } catch (error) {
                const cachedResponse = await caches.match(event.request);

                if (cachedResponse) {
                    return cachedResponse;
                }

                if (event.request.mode === 'navigate') {
                    const cachedHome = await caches.match('/');

                    if (cachedHome) {
                        return cachedHome;
                    }
                }

                throw error;
            }
        })()
    );
});
