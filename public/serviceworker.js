const CACHE_NAME = 'lite-cache-v3';
const FILES_TO_CACHE = [
    '/assets/css/bootstrap.min.css',
    '/assets/css/style.css',
    '/assets/css/custom.css',
    '/assets/img/iconp.png',
    '/assets/img/favicon.png',
];

// Install - cache only static assets
self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME).then(cache => {
            return Promise.allSettled(
                FILES_TO_CACHE.map(file =>
                    cache.add(file).catch(err => console.warn('Failed to cache:', file, err))
                )
            );
        })
    );
    self.skipWaiting();
});

// Activate - clean old caches
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(keys =>
            Promise.all(keys.map(key => key !== CACHE_NAME && caches.delete(key)))
        )
    );
    self.clients.claim();
});

// Fetch - NEVER cache HTML, always from network
self.addEventListener('fetch', event => {
    const request = event.request;
    const url = new URL(request.url);

    // ✅ Always fetch HTML from network (your Laravel pages)
    if (request.headers.get('Accept') && request.headers.get('Accept').includes('text/html')) {
        event.respondWith(
            fetch(request).catch(() => caches.match('/'))
        );
        return;
    }

    // ✅ Serve static assets from cache
    if (FILES_TO_CACHE.includes(url.pathname)) {
        event.respondWith(
            caches.match(request).then(resp => resp || fetch(request))
        );
        return;
    }

    // Everything else — network first
    event.respondWith(
        fetch(request).catch(() => caches.match(request))
    );
});

// Message listener
self.addEventListener('message', event => {
    if (event.data && event.data.type === 'SKIP_WAITING') {
        self.skipWaiting();
    }
});