// Service Worker for WPPoland Theme - Essential Caching Only
const STATIC_CACHE = 'wppoland-static-v1';
const DYNAMIC_CACHE = 'wppoland-dynamic-v1';

// Critical assets to cache immediately
const STATIC_ASSETS = [
    '/',
    '/wp-content/themes/wppoland/style.css',
    '/wp-content/themes/wppoland/js/main.js'
];

// Install event - cache critical assets
self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(STATIC_CACHE)
            .then(cache => cache.addAll(STATIC_ASSETS))
            .then(() => self.skipWaiting())
    );
});

// Activate event - clean up old caches
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(cacheNames => {
            return Promise.all(
                cacheNames.map(cacheName => {
                    if (cacheName !== STATIC_CACHE && cacheName !== DYNAMIC_CACHE) {
                        return caches.delete(cacheName);
                    }
                })
            );
        }).then(() => self.clients.claim())
    );
});

// Fetch event - cache first strategy
self.addEventListener('fetch', event => {
    const { request } = event;
    const url = new URL(request.url);

    // Skip non-GET requests and admin pages
    if (request.method !== 'GET' || 
        url.pathname.includes('/wp-admin/') || 
        url.pathname.includes('/wp-login.php')) {
        return;
    }

    event.respondWith(
        caches.match(request).then(response => {
            // Return cached version if available
            if (response) {
                return response;
            }

            // Fetch from network and cache
            return fetch(request).then(response => {
                // Only cache successful responses
                if (!response || response.status !== 200 || response.type !== 'basic') {
                    return response;
                }

                // Cache the response
                const responseToCache = response.clone();
                caches.open(DYNAMIC_CACHE).then(cache => {
                    cache.put(request, responseToCache);
                });

                return response;
            }).catch(() => {
                // Return offline page for navigation requests
                if (request.destination === 'document') {
                    return caches.match('/');
                }
            });
        })
    );
});
