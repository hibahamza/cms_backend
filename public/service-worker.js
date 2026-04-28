// Service Worker for Media Player Offline Support
const CACHE_NAME = 'media-player-v1';
const MEDIA_CACHE_NAME = 'media-files-v1';
const DB_NAME = 'MediaPlayerDB';
const DB_VERSION = 1;
const MEDIA_STORE = 'media';

// Cache storage quota management
const MAX_CACHE_SIZE = 4 * 1024 * 1024 * 1024; // 4GB target (browser may allow less)

// Files to cache on install
const STATIC_CACHE = [
    '/cms/public/display/',
    '/cms/public/display',
    '/display/',
    '/display'
];

// Install event - cache static assets
self.addEventListener('install', (event) => {
    console.log('Service Worker installing...');
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => {
                // Try to cache each static file, but don't fail if one is missing
                return Promise.allSettled(
                    STATIC_CACHE.map(url => {
                        return cache.add(url).catch(err => {
                            console.warn(`Failed to cache ${url}:`, err);
                            return Promise.resolve(); // Don't fail the entire install
                        });
                    })
                );
            })
            .then(() => self.skipWaiting())
    );
});

// Activate event - clean up old caches and request persistent storage
self.addEventListener('activate', (event) => {
    console.log('Service Worker activating...');
    event.waitUntil(
        Promise.all([
            // Clean up old caches
            caches.keys().then(cacheNames => {
                return Promise.all(
                    cacheNames.map(cacheName => {
                        if (cacheName !== CACHE_NAME && cacheName !== MEDIA_CACHE_NAME) {
                            console.log('Deleting old cache:', cacheName);
                            return caches.delete(cacheName);
                        }
                    })
                );
            }),
            // Request persistent storage
            navigator.storage && navigator.storage.persist
                ? navigator.storage.persist().then(granted => {
                    console.log('Persistent storage granted:', granted);
                })
                : Promise.resolve()
        ]).then(() => self.clients.claim())
    );
});

// Fetch event - serve from cache when offline
self.addEventListener('fetch', (event) => {
    const url = new URL(event.request.url);
    
    // Handle media files (images and videos)
    if (url.pathname.includes('/media/devices/')) {
        event.respondWith(
            // Try cache first for faster loading
            caches.match(event.request)
                .then(cachedResponse => {
                    if (cachedResponse) {
                        console.log('📦 Serving from cache:', event.request.url);
                        return cachedResponse;
                    }
                    
                    // If not in cache, fetch from network
                    return fetch(event.request)
                        .then(response => {
                            // Only cache successful responses
                            if (response && response.status === 200) {
                                const responseClone = response.clone();
                                caches.open(MEDIA_CACHE_NAME)
                                    .then(cache => {
                                        cache.put(event.request, responseClone);
                                        console.log('💾 Cached media:', event.request.url);
                                    })
                                    .catch(err => console.error('Cache put error:', err));
                            }
                            return response;
                        })
                        .catch(error => {
                            console.error('Network fetch failed:', error);
                            // Return cached version if available, even if it's stale
                            return caches.match(event.request);
                        });
                })
        );
        return;
    }
    
    // Handle API requests
    if (url.pathname.includes('/api/devices/')) {
        event.respondWith(
            fetch(event.request)
                .then(response => {
                    // Cache successful API responses
                    if (response && response.status === 200) {
                        const responseClone = response.clone();
                        caches.open(CACHE_NAME)
                            .then(cache => cache.put(event.request, responseClone));
                    }
                    return response;
                })
                .catch(() => {
                    // Return cached API response if available
                    return caches.match(event.request);
                })
        );
        return;
    }

    // Display page: cache HTML when loaded so APK works after restart without internet
    const isDisplayPage = event.request.mode === 'navigate' && url.pathname.includes('/display');
    if (isDisplayPage) {
        event.respondWith(
            fetch(event.request)
                .then(response => {
                    // Cache the display page for offline (e.g. when device restarts and APK opens with no network)
                    if (response && response.status === 200 && response.type === 'basic') {
                        const responseClone = response.clone();
                        caches.open(CACHE_NAME).then(cache => {
                            cache.put(event.request, responseClone);
                            console.log('💾 Cached display page for offline:', event.request.url);
                        }).catch(() => {});
                    }
                    return response;
                })
                .catch(() => {
                    return caches.match(event.request).then(cached => {
                        if (cached) {
                            console.log('📡 Serving display page from cache (offline/restart)');
                            return cached;
                        }
                        return new Response(
                            '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Offline</title></head><body><p>No internet. Open this page once with internet to cache it for offline use.</p></body></html>',
                            { headers: { 'Content-Type': 'text/html; charset=utf-8' } }
                        );
                    });
                })
        );
        return;
    }
    
    // Handle other requests - network first, fallback to cache
    event.respondWith(
        fetch(event.request)
            .catch(() => caches.match(event.request))
    );
});

// Cache management functions
async function manageCacheSize() {
    try {
        const cache = await caches.open(MEDIA_CACHE_NAME);
        const keys = await cache.keys();
        
        // Check storage quota
        const estimate = await navigator.storage.estimate();
        const currentUsage = estimate.usage || 0;
        const quota = estimate.quota || 0;
        
        // If usage exceeds 80% of quota, clean old entries
        if (currentUsage > (quota * 0.8)) {
            console.log('🧹 Cache size limit reached, cleaning old entries...');
            
            // Delete oldest entries (simple FIFO approach)
            const entriesToDelete = Math.floor(keys.length * 0.2); // Delete 20%
            for (let i = 0; i < entriesToDelete && i < keys.length; i++) {
                await cache.delete(keys[i]);
                console.log('🗑️ Deleted old cache entry:', keys[i].url);
            }
        }
    } catch (error) {
        console.error('Error managing cache size:', error);
    }
}

// Listen for messages from the main thread
self.addEventListener('message', (event) => {
    if (event.data && event.data.type === 'CACHE_MEDIA') {
        const { url } = event.data;
        caches.open(MEDIA_CACHE_NAME)
            .then(async cache => {
                try {
                    // Check cache size before adding new item
                    await manageCacheSize();
                    
                    const response = await fetch(url);
                    if (response && response.status === 200) {
                        await cache.put(url, response.clone());
                        console.log('✅ Manually cached media:', url);
                        event.ports[0].postMessage({ success: true, url });
                    } else {
                        event.ports[0].postMessage({ success: false, url, error: 'Invalid response' });
                    }
                } catch (error) {
                    event.ports[0].postMessage({ success: false, url, error: error.message });
                }
            })
            .catch(error => {
                event.ports[0].postMessage({ success: false, url, error: error.message });
            });
    }
    
    if (event.data && event.data.type === 'CLEAR_CACHE') {
        caches.delete(MEDIA_CACHE_NAME).then(() => {
            console.log('🧹 Cleared all cached media');
            event.ports[0].postMessage({ success: true });
        });
    }
    
    if (event.data && event.data.type === 'GET_STORAGE_ESTIMATE') {
        navigator.storage.estimate().then(estimate => {
            event.ports[0].postMessage({
                usage: estimate.usage,
                quota: estimate.quota,
                usageGB: (estimate.usage / (1024 * 1024 * 1024)).toFixed(2),
                quotaGB: (estimate.quota / (1024 * 1024 * 1024)).toFixed(2),
                percentUsed: ((estimate.usage / estimate.quota) * 100).toFixed(1)
            });
        });
    }
    
    if (event.data && event.data.type === 'GET_CACHE_INFO') {
        caches.open(MEDIA_CACHE_NAME).then(async cache => {
            const keys = await cache.keys();
            const cacheSize = keys.length;
            
            event.ports[0].postMessage({
                cacheSize,
                cachedItems: keys.map(key => key.url)
            });
        });
    }
});

