/**
 * Service Worker pour le mode offline
 * Stratégies: Cache First, Network First, Stale While Revalidate
 */

const CACHE_VERSION = 'v1.0.0';
const CACHE_PREFIX = 'medical-cabinet';

// Noms des caches
const CACHES = {
    STATIC: `${CACHE_PREFIX}-static-${CACHE_VERSION}`,
    API: `${CACHE_PREFIX}-api-${CACHE_VERSION}`,
    IMAGES: `${CACHE_PREFIX}-images-${CACHE_VERSION}`,
    DOCUMENTS: `${CACHE_PREFIX}-documents-${CACHE_VERSION}`,
};

// Fichiers à mettre en cache lors de l'installation
const STATIC_ASSETS = [
    '/',
    '/offline',
    '/manifest.json',
];

// Durées de cache (en secondes)
const CACHE_DURATIONS = {
    API: 5 * 60, // 5 minutes pour les API
    STATIC: 7 * 24 * 60 * 60, // 7 jours pour les assets statiques
    IMAGES: 30 * 24 * 60 * 60, // 30 jours pour les images
    DOCUMENTS: 7 * 24 * 60 * 60, // 7 jours pour les documents
};

/**
 * Installation du Service Worker
 */
self.addEventListener('install', (event) => {
    console.log('[SW] Installation en cours...');

    event.waitUntil(
        caches.open(CACHES.STATIC).then((cache) => {
            console.log('[SW] Mise en cache des assets statiques');
            return cache.addAll(STATIC_ASSETS);
        }).then(() => {
            console.log('[SW] Installation terminée');
            return self.skipWaiting();
        })
    );
});

/**
 * Activation du Service Worker
 */
self.addEventListener('activate', (event) => {
    console.log('[SW] Activation en cours...');

    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames.map((cacheName) => {
                    // Supprimer les anciens caches
                    if (cacheName.startsWith(CACHE_PREFIX) && !Object.values(CACHES).includes(cacheName)) {
                        console.log('[SW] Suppression de l\'ancien cache:', cacheName);
                        return caches.delete(cacheName);
                    }
                })
            );
        }).then(() => {
            console.log('[SW] Activation terminée');
            return self.clients.claim();
        })
    );
});

/**
 * Interception des requêtes
 */
self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);

    // Ignorer les requêtes non-HTTP
    if (!request.url.startsWith('http')) {
        return;
    }

    // Ignorer les requêtes Chrome extensions
    if (request.url.startsWith('chrome-extension://')) {
        return;
    }

    // Stratégie selon le type de ressource
    if (request.method === 'GET') {
        if (isApiRequest(url)) {
            event.respondWith(networkFirstStrategy(request, CACHES.API));
        } else if (isImageRequest(url)) {
            event.respondWith(cacheFirstStrategy(request, CACHES.IMAGES));
        } else if (isDocumentRequest(url)) {
            event.respondWith(staleWhileRevalidateStrategy(request, CACHES.DOCUMENTS));
        } else if (isStaticAsset(url)) {
            event.respondWith(cacheFirstStrategy(request, CACHES.STATIC));
        } else {
            event.respondWith(networkFirstStrategy(request, CACHES.STATIC));
        }
    } else {
        // POST/PUT/DELETE - Ajouter à la queue si offline
        event.respondWith(
            fetch(request).catch(() => {
                return queueOfflineRequest(request);
            })
        );
    }
});

/**
 * Background Sync - Synchronisation en arrière-plan
 */
self.addEventListener('sync', (event) => {
    console.log('[SW] Background Sync:', event.tag);

    if (event.tag === 'sync-offline-requests') {
        event.waitUntil(syncOfflineRequests());
    }
});

/**
 * Push Notifications
 */
self.addEventListener('push', (event) => {
    console.log('[SW] Push notification reçue');

    const data = event.data ? event.data.json() : {};
    const title = data.title || 'Cabinet Médical';
    const options = {
        body: data.body || 'Nouvelle notification',
        icon: '/icons/icon-192x192.png',
        badge: '/icons/badge-72x72.png',
        tag: data.tag || 'default',
        data: data.data || {},
        actions: data.actions || [],
    };

    event.waitUntil(
        self.registration.showNotification(title, options)
    );
});

/**
 * Notification Click
 */
self.addEventListener('notificationclick', (event) => {
    console.log('[SW] Notification cliquée:', event.action);

    event.notification.close();

    const urlToOpen = event.notification.data?.url || '/';

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then((clientList) => {
            // Chercher une fenêtre déjà ouverte
            for (const client of clientList) {
                if (client.url === urlToOpen && 'focus' in client) {
                    return client.focus();
                }
            }
            // Ouvrir une nouvelle fenêtre
            if (clients.openWindow) {
                return clients.openWindow(urlToOpen);
            }
        })
    );
});

/**
 * Messages du client
 */
self.addEventListener('message', (event) => {
    console.log('[SW] Message reçu:', event.data);

    if (event.data.type === 'SKIP_WAITING') {
        self.skipWaiting();
    }

    if (event.data.type === 'CLEAR_CACHE') {
        event.waitUntil(clearAllCaches());
    }

    if (event.data.type === 'GET_CACHE_SIZE') {
        event.waitUntil(
            getCacheSize().then((size) => {
                event.ports[0].postMessage({ type: 'CACHE_SIZE', size });
            })
        );
    }
});

// ====================== STRATÉGIES DE CACHE ======================

/**
 * Network First - API (données fraîches)
 */
async function networkFirstStrategy(request, cacheName) {
    try {
        const response = await fetch(request);

        if (response.ok) {
            const cache = await caches.open(cacheName);
            cache.put(request, response.clone());
        }

        return response;
    } catch (error) {
        console.log('[SW] Network failed, trying cache:', request.url);
        const cached = await caches.match(request);

        if (cached) {
            return cached;
        }

        // Retourner une page offline si disponible
        if (request.mode === 'navigate') {
            const offlinePage = await caches.match('/offline');
            if (offlinePage) {
                return offlinePage;
            }
        }

        throw error;
    }
}

/**
 * Cache First - Assets statiques
 */
async function cacheFirstStrategy(request, cacheName) {
    const cached = await caches.match(request);

    if (cached) {
        return cached;
    }

    try {
        const response = await fetch(request);

        if (response.ok) {
            const cache = await caches.open(cacheName);
            cache.put(request, response.clone());
        }

        return response;
    } catch (error) {
        console.error('[SW] Cache and network failed:', request.url);
        throw error;
    }
}

/**
 * Stale While Revalidate - Documents patients
 */
async function staleWhileRevalidateStrategy(request, cacheName) {
    const cached = await caches.match(request);

    const fetchPromise = fetch(request).then((response) => {
        if (response.ok) {
            const cache = caches.open(cacheName);
            cache.then((c) => c.put(request, response.clone()));
        }
        return response;
    }).catch(() => {
        console.log('[SW] Network failed for:', request.url);
    });

    return cached || fetchPromise;
}

// ====================== HELPERS ======================

/**
 * Vérifier si c'est une requête API
 */
function isApiRequest(url) {
    return url.pathname.startsWith('/api/') ||
           url.pathname.includes('/admin/') ||
           url.pathname.includes('/doctor/') ||
           url.pathname.includes('/patient/');
}

/**
 * Vérifier si c'est une image
 */
function isImageRequest(url) {
    return /\.(jpg|jpeg|png|gif|svg|webp|ico)$/i.test(url.pathname);
}

/**
 * Vérifier si c'est un document
 */
function isDocumentRequest(url) {
    return /\.(pdf|doc|docx|xls|xlsx)$/i.test(url.pathname) ||
           url.pathname.includes('/documents/');
}

/**
 * Vérifier si c'est un asset statique
 */
function isStaticAsset(url) {
    return /\.(js|css|woff|woff2|ttf|eot)$/i.test(url.pathname) ||
           url.pathname.startsWith('/build/');
}

/**
 * Ajouter une requête à la queue offline
 */
async function queueOfflineRequest(request) {
    console.log('[SW] Ajout à la queue offline:', request.url);

    const queue = await getOfflineQueue();

    const requestData = {
        url: request.url,
        method: request.method,
        headers: [...request.headers.entries()],
        body: request.method !== 'GET' ? await request.text() : null,
        timestamp: Date.now(),
    };

    queue.push(requestData);
    await saveOfflineQueue(queue);

    // Enregistrer un sync event
    if ('sync' in self.registration) {
        await self.registration.sync.register('sync-offline-requests');
    }

    return new Response(
        JSON.stringify({
            success: false,
            queued: true,
            message: 'Requête ajoutée à la queue offline'
        }),
        {
            status: 202,
            headers: { 'Content-Type': 'application/json' }
        }
    );
}

/**
 * Synchroniser les requêtes offline
 */
async function syncOfflineRequests() {
    console.log('[SW] Synchronisation des requêtes offline...');

    const queue = await getOfflineQueue();

    if (queue.length === 0) {
        console.log('[SW] Aucune requête à synchroniser');
        return;
    }

    const results = await Promise.allSettled(
        queue.map((requestData) => {
            const request = new Request(requestData.url, {
                method: requestData.method,
                headers: new Headers(requestData.headers),
                body: requestData.body,
            });

            return fetch(request);
        })
    );

    const successCount = results.filter(r => r.status === 'fulfilled').length;
    console.log(`[SW] ${successCount}/${queue.length} requêtes synchronisées`);

    // Vider la queue si toutes les requêtes ont réussi
    if (successCount === queue.length) {
        await saveOfflineQueue([]);
    }

    // Notifier le client
    const clients = await self.clients.matchAll();
    clients.forEach((client) => {
        client.postMessage({
            type: 'SYNC_COMPLETE',
            success: successCount,
            total: queue.length,
        });
    });
}

/**
 * Récupérer la queue offline depuis IndexedDB
 */
async function getOfflineQueue() {
    const db = await openDB();
    const transaction = db.transaction(['offlineQueue'], 'readonly');
    const store = transaction.objectStore('offlineQueue');
    const request = store.get('queue');

    return new Promise((resolve, reject) => {
        request.onsuccess = () => resolve(request.result || []);
        request.onerror = () => reject(request.error);
    });
}

/**
 * Sauvegarder la queue offline dans IndexedDB
 */
async function saveOfflineQueue(queue) {
    const db = await openDB();
    const transaction = db.transaction(['offlineQueue'], 'readwrite');
    const store = transaction.objectStore('offlineQueue');
    store.put(queue, 'queue');

    return new Promise((resolve, reject) => {
        transaction.oncomplete = () => resolve();
        transaction.onerror = () => reject(transaction.error);
    });
}

/**
 * Ouvrir la base de données IndexedDB
 */
function openDB() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open('MedicalCabinetDB', 1);

        request.onupgradeneeded = (event) => {
            const db = event.target.result;
            if (!db.objectStoreNames.contains('offlineQueue')) {
                db.createObjectStore('offlineQueue');
            }
        };

        request.onsuccess = () => resolve(request.result);
        request.onerror = () => reject(request.error);
    });
}

/**
 * Vider tous les caches
 */
async function clearAllCaches() {
    const cacheNames = await caches.keys();
    await Promise.all(
        cacheNames.map((cacheName) => {
            if (cacheName.startsWith(CACHE_PREFIX)) {
                return caches.delete(cacheName);
            }
        })
    );
    console.log('[SW] Tous les caches supprimés');
}

/**
 * Calculer la taille du cache
 */
async function getCacheSize() {
    const cacheNames = await caches.keys();
    let totalSize = 0;

    for (const cacheName of cacheNames) {
        if (cacheName.startsWith(CACHE_PREFIX)) {
            const cache = await caches.open(cacheName);
            const keys = await cache.keys();

            for (const request of keys) {
                const response = await cache.match(request);
                const blob = await response.blob();
                totalSize += blob.size;
            }
        }
    }

    return totalSize;
}

console.log('[SW] Service Worker chargé, version:', CACHE_VERSION);
