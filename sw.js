/* Author: Vsevolod Zyabkin */

const CACHE_NAME = 'javafit-static-v3';
const OFFLINE_URLS = [
  './',
  './assets/css/reset.css',
  './assets/css/theme.css',
  './assets/css/header.css',
  './assets/js/header.js',
  './assets/img/favicon/web-app-manifest-192x192.png',
  './assets/img/favicon/web-app-manifest-512x512.png',
  './assets/img/favicon/apple-touch-icon.png'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(OFFLINE_URLS)).catch(() => null)
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) => Promise.all(
      keys
        .filter((key) => key !== CACHE_NAME)
        .map((key) => caches.delete(key))
    ))
  );
  self.clients.claim();
});

self.addEventListener('fetch', (event) => {
  if (event.request.method !== 'GET') {
    return;
  }

  const requestUrl = new URL(event.request.url);
  if (requestUrl.origin !== self.location.origin) {
    return;
  }

  const accept = event.request.headers.get('accept') || '';
  const isDocument = event.request.mode === 'navigate' || accept.includes('text/html');
  const pathname = requestUrl.pathname.toLowerCase();
  const isDynamicPage = pathname.endsWith('.php') || !pathname.includes('.', pathname.lastIndexOf('/'));

  if (isDocument || isDynamicPage) {
    event.respondWith(
      fetch(event.request, { cache: 'no-store' })
        .then((response) => response)
        .catch(() => caches.match(event.request).then((cached) => cached || caches.match('./')))
    );
    return;
  }

  event.respondWith(
    caches.match(event.request).then((cached) => {
      if (cached) {
        return cached;
      }

      return fetch(event.request).then((response) => {
        if (!response || response.status !== 200 || response.type !== 'basic') {
          return response;
        }

        const copy = response.clone();
        caches.open(CACHE_NAME).then((cache) => cache.put(event.request, copy)).catch(() => null);
        return response;
      });
    })
  );
});
