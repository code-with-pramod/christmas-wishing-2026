const CACHE_NAME = 'christmas-2026-static-v1';
const STATIC_ASSETS = [
  '/offline.html',
  '/assets/css/style.css',
  '/assets/css/responsive.css',
  '/assets/js/main.js',
  '/assets/js/animations.js',
  '/assets/js/sharing.js',
  '/assets/images/logo.svg',
  '/assets/images/favicon.svg',
  '/assets/images/icon-192.png'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_ASSETS)).then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)))
    ).then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', (event) => {
  const req = event.request;
  if (req.method !== 'GET') return;
  const url = new URL(req.url);

  // Never cache admin, api, install, private greetings, or third-party ad requests
  if (
    url.origin !== self.location.origin ||
    url.pathname.startsWith('/admin') ||
    url.pathname.startsWith('/api') ||
    url.pathname.startsWith('/install') ||
    url.pathname.startsWith('/greeting/')
  ) {
    return;
  }

  // Cache-first for static assets
  if (url.pathname.startsWith('/assets/')) {
    event.respondWith(
      caches.match(req).then((cached) => cached || fetch(req).then((res) => {
        if (res.ok) {
          const clone = res.clone();
          caches.open(CACHE_NAME).then((c) => c.put(req, clone));
        }
        return res;
      }))
    );
    return;
  }

  // Network-first with offline fallback for navigation
  if (req.mode === 'navigate') {
    event.respondWith(
      fetch(req).catch(() => caches.match('/offline.html'))
    );
  }
});
