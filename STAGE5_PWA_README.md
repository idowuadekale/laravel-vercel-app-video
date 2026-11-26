# Stage 5: proper PWA

## Apply
1. Copy this zip into the project root (overwrite when asked), then deploy.
2. First visit after deploy: the new worker installs silently (no page reload any more).
3. Check it: Chrome DevTools > Application > Manifest (no errors, 3 icons) and Service Workers
   (status "activated"). On Android Chrome the footer shows "Install the app" when installable.

## What was wrong
- manifest.json was named "LASU CNS PWA" / "Laravel", with ONE 226x223 favicon declared as 192x192,
  white theme, no maskable icon, so the browser would not treat it as properly installable.
- serviceworker.js cached 3 old Bootstrap files and a missing image, always went to the network for pages
  and returned "/" (which was never cached) when offline. So there was no real offline support, and offline.html was never used.
- The layout reloaded the page whenever the worker changed. Because the old worker called clients.claim(),
  that also fired on a visitor's FIRST visit (an extra reload).

## What it does now
- manifest: name "LASU C&S Chapter", short name "LASU C&S", brand colours (#1a1c4f / #faf8f3), real 192 and 512 icons
  plus a maskable 512 icon cut from your seal, and shortcuts (Programs, Announcements, Contact).
- service worker (v4):
  - public pages (home, about, contact, programs + each program, announcements + each one, executives, gallery,
    leaders): network first, but if the network takes more than 4 s it shows the copy you saw last; offline it shows
    that copy, or the branded offline page. Keeps the 30 most recent.
  - CSS, JS and icons: stale-while-revalidate.
  - NEVER touched: admin pages, dashboard, login, profile, forms (all POST/PUT/DELETE) and every other URL.
    (Offline you simply get the offline page for those.)
  - Images from Cloudinary and Google Fonts are left to the browser cache on purpose: caching cross-origin images
    in a service worker can eat a huge amount of device storage.
- offline.html: branded page with Try again / Go to home.
- "Install the app" button in the footer, only when the browser offers installation.
- Registration no longer reloads the page; an updated worker takes over on the next load.
- apple-touch-icon and app meta tags for iPhone "Add to Home Screen".

## Notes
- The admin area is deliberately outside the app experience (no offline admin, nothing sensitive cached).
- If you change the strategy later, bump VERSION in serviceworker.js so old caches are removed.
