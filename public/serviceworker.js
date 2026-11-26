/* LASU C&S service worker
 *  - public pages: network first (4 s), fall back to the last copy you visited, then /offline.html
 *  - CSS / JS / icons: stale-while-revalidate
 *  - admin, forms, logins and every non-GET request: never touched (offline.html only if the network is down)
 *  Bump VERSION when this file's strategy changes; old caches are deleted on activate.
 */
const VERSION = 'v5';
const STATIC = `static-${VERSION}`;
const PAGES = `pages-${VERSION}`;
const KEEP = [STATIC, PAGES];
const PRECACHE = ['/offline.html', '/icons/icon-192.png', '/icons/icon-512.png'];

// Only these public pages are stored for offline use (everything else, including admin, is network-only)
const PUBLIC_PAGE = /^\/(?:aboutus|contact|executives|galleries|programs|program\/[^/]+|announcements|announcements\/[^/]+\/show|leaders|birthdays)?$/;

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(STATIC)
            .then((cache) => Promise.allSettled(PRECACHE.map((url) => cache.add(url))))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys.filter((k) => !KEEP.includes(k)).map((k) => caches.delete(k))))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('message', (event) => {
    if (event.data && event.data.type === 'SKIP_WAITING') self.skipWaiting();
});

self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') return;

    const url = new URL(req.url);
    if (url.origin !== self.location.origin) return; // fonts, Cloudinary, etc. use the browser's own cache

    if (req.mode === 'navigate') {
        event.respondWith(PUBLIC_PAGE.test(url.pathname) ? publicPage(req) : networkOrOffline(req));
        return;
    }

    if (/^\/(?:assets|build|icons)\//.test(url.pathname)) {
        event.respondWith(staleWhileRevalidate(req));
    }
});

async function offlinePage() {
    return (await caches.match('/offline.html')) || new Response('You are offline.', { status: 503, headers: { 'Content-Type': 'text/plain' } });
}

async function networkOrOffline(req) {
    try {
        return await fetch(req);
    } catch (e) {
        return offlinePage();
    }
}

async function publicPage(req) {
    const cache = await caches.open(PAGES);
    const store = (res) => {
        if (res && res.ok && res.type === 'basic' && !res.redirected) {
            cache.put(req, res.clone()).then(() => trim(PAGES, 30));
        }
        return res;
    };

    const network = fetch(req);
    const outcome = await Promise.race([
        network.then((res) => ({ res }), () => ({ failed: true })),
        new Promise((resolve) => setTimeout(() => resolve({ slow: true }), 4000)),
    ]);

    if (outcome.res) return store(outcome.res);

    const cached = await cache.match(req);
    if (outcome.failed) return cached || offlinePage();

    // slow connection: show the saved copy now if we have one, otherwise keep waiting for the network
    if (cached) {
        network.then(store).catch(() => {});
        return cached;
    }
    try {
        return store(await network);
    } catch (e) {
        return offlinePage();
    }
}

async function staleWhileRevalidate(req) {
    const cache = await caches.open(STATIC);
    const cached = await cache.match(req);
    const refresh = fetch(req)
        .then((res) => {
            if (res && res.ok && res.type === 'basic') cache.put(req, res.clone()).then(() => trim(STATIC, 60));
            return res;
        })
        .catch(() => null);
    return cached || (await refresh) || Response.error();
}

async function trim(name, max) {
    const cache = await caches.open(name);
    const keys = await cache.keys();
    for (let i = 0; i < keys.length - max; i++) await cache.delete(keys[i]);
}
