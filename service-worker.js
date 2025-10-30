

importScripts('idb.js');

const CACHE_NAME = 'site-cache-v4';
const DB_NAME = 'offline-media-db';
const PAGE_STORE = 'pages';
const MEDIA_STORE = 'medias';

const staticAssets = [
  '/',
  '/offline.html',
  '/logo/logo1.png',
  '/Campus/assets/css/bootstrap.min.css',
  '/Campus/assets/css/swiper-bundle.min.css',
  '/Campus/assets/css/jquery.datetimepicker.css',
  '/Campus/assets/css/jquery-ui.min.css',
  '/Campus/assets/css/common.css',
  '/Campus/assets/css/animations.css',
  '/Campus/assets/css/welcome.css',
  '/Campus/assets/css/home.css',
  '/Campus/assets/js/jquery-3.6.1.min.js',
  '/Campus/assets/js/bootstrap.bundle.min.js',
  '/Campus/assets/js/jquery-ui.js',
  '/Campus/assets/js/mixitup.min.js',
  '/Campus/assets/js/swiper-bundle.min.js',
  '/Campus/assets/js/jquery.datetimepicker.full.js',
  '/Campus/assets/js/script.js',
  '/online.js'
];

// 👉 Liste des pages dynamiques à pré-cacher (à personnaliser selon ton site)
const dynamicPages = [
  '/Campus/home',
  '/Campus/cohabitation',
  '/Campus/devoir',
  '/Campus/correction',
  '/Campus/information',
  '/Campus/paiement',
  '/Campus/abonement-valide',
  '/Campus/paramètre',
  '/Campus/covoiturage',
  '/Campus/article',
  '/Campus/formation',
  '/Campus/valide',
  '/Campus/jobs',
  '/Campus/mes-activité',
  '/Campus/micro-service',
  '/Campus/micro-crédit',
  '/Campus/divertissement',
  '/Campus/investissement',
  '/Campus/tontinCash',
  '/Campus/autre'
];

const dbPromise = idb.openDB(DB_NAME, 1, {
  upgrade(db) {
    if (!db.objectStoreNames.contains(PAGE_STORE)) {
      db.createObjectStore(PAGE_STORE);
    }
    if (!db.objectStoreNames.contains(MEDIA_STORE)) {
      db.createObjectStore(MEDIA_STORE);
    }
  }
});

self.addEventListener('install', event => {
  event.waitUntil(
    (async () => {
      // Pré-cache des fichiers statiques
      const cache = await caches.open(CACHE_NAME);
      await cache.addAll(staticAssets);

      // Pré-cache des pages dynamiques dans IndexedDB
      const db = await dbPromise;
      for (const pageUrl of dynamicPages) {
        try {
          const response = await fetch(pageUrl);
          const html = await response.text();
          await db.put(PAGE_STORE, html, pageUrl);
        } catch (err) {
          console.warn(`⚠️ Échec du pré-cache de ${pageUrl}`, err);
        }
      }
    })()
  );
  self.skipWaiting();
});

self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(keys =>
      Promise.all(keys.filter(key => key !== CACHE_NAME).map(key => caches.delete(key)))
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', event => {
  const request = event.request;
  const url = new URL(request.url);
  const pathname = url.pathname;

  const isFromCampus = pathname.startsWith('/Campus') || pathname.includes('/Campus/');
  const isMedia = request.destination === 'image' || pathname.match(/\.(png|jpg|jpeg|svg|webp|pdf|mp4)$/);
  const isCSSOrJS = request.destination === 'style' || request.destination === 'script';

  if (isMedia) {
    // 📦 Gestion des médias avec IndexedDB
    event.respondWith(
      dbPromise.then(async db => {
        try {
          const response = await fetch(request);
          const buffer = await response.clone().arrayBuffer();
          await db.put(MEDIA_STORE, buffer, pathname);
          return response;
        } catch {
          const cached = await db.get(MEDIA_STORE, pathname);
          if (cached) return new Response(cached);
        }
        return new Response('Média non disponible', { status: 404 });
      })
    );
  } else if (isCSSOrJS) {
    // 📦 CSS/JS dans le cache classique
    event.respondWith(
      caches.open(CACHE_NAME).then(async cache => {
        const cached = await cache.match(request);
        if (cached) return cached;
        try {
          const response = await fetch(request);
          if (response.ok) {
            cache.put(request, response.clone());
            return response;
          }
        } catch {}
        return new Response('', { status: 404 });
      })
    );
  } else if (isFromCampus && request.headers.get('accept')?.includes('text/html')) {
    // 📄 Pages HTML de /Campus dans IndexedDB
    event.respondWith(
      dbPromise.then(async db => {
        try {
          const response = await fetch(request);
          const html = await response.clone().text();
          await db.put(PAGE_STORE, html, pathname);
          return response;
        } catch {
          const cached = await db.get(PAGE_STORE, pathname);
          if (cached) {
            return new Response(cached, {
              headers: { 'Content-Type': 'text/html' }
            });
          }
          return caches.match('/offline.html');
        }
      })
    );
  }
});