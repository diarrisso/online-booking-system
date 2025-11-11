/**
 * Service Worker Registration
 * Enregistre le service worker et gère les événements lifecycle
 */

export interface SWRegistration {
    registration: ServiceWorkerRegistration | null;
    isSupported: boolean;
    isRegistered: boolean;
}

let swRegistration: ServiceWorkerRegistration | null = null;

/**
 * Vérifier si le navigateur supporte les Service Workers
 */
export function isServiceWorkerSupported(): boolean {
    return 'serviceWorker' in navigator;
}

/**
 * Enregistrer le Service Worker
 */
export async function registerServiceWorker(): Promise<SWRegistration> {
    if (!isServiceWorkerSupported()) {
        console.warn('[SW] Service Workers ne sont pas supportés par ce navigateur');
        return {
            registration: null,
            isSupported: false,
            isRegistered: false,
        };
    }

    try {
        // Enregistrer le service worker
        const registration = await navigator.serviceWorker.register('/sw.js', {
            scope: '/',
        });

        swRegistration = registration;

        console.log('[SW] Service Worker enregistré avec succès');
        console.log('[SW] Scope:', registration.scope);

        // Gérer les événements du service worker
        setupServiceWorkerEvents(registration);

        // Vérifier les mises à jour
        checkForUpdates(registration);

        return {
            registration,
            isSupported: true,
            isRegistered: true,
        };
    } catch (error) {
        console.error("[SW] Erreur lors de l'enregistrement du Service Worker:", error);
        return {
            registration: null,
            isSupported: true,
            isRegistered: false,
        };
    }
}

/**
 * Configurer les événements du service worker
 */
function setupServiceWorkerEvents(registration: ServiceWorkerRegistration): void {
    // Écouter l'état du service worker
    registration.addEventListener('updatefound', () => {
        const newWorker = registration.installing;
        console.log('[SW] Nouvelle version détectée');

        if (newWorker) {
            newWorker.addEventListener('statechange', () => {
                console.log('[SW] État du service worker:', newWorker.state);

                if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                    // Une nouvelle version est disponible
                    notifyNewVersion();
                }
            });
        }
    });

    // Écouter les messages du service worker
    navigator.serviceWorker.addEventListener('message', (event) => {
        console.log('[SW] Message reçu:', event.data);

        if (event.data.type === 'SYNC_COMPLETE') {
            notifySyncComplete(event.data.success, event.data.total);
        }

        if (event.data.type === 'CACHE_SIZE') {
            console.log('[SW] Taille du cache:', formatBytes(event.data.size));
        }
    });

    // Écouter les changements de contrôleur
    navigator.serviceWorker.addEventListener('controllerchange', () => {
        console.log('[SW] Contrôleur changé - rechargement de la page');
        window.location.reload();
    });
}

/**
 * Vérifier les mises à jour du service worker
 */
function checkForUpdates(registration: ServiceWorkerRegistration): void {
    // Vérifier les mises à jour toutes les heures
    setInterval(
        () => {
            registration.update().then(() => {
                console.log('[SW] Vérification des mises à jour effectuée');
            });
        },
        60 * 60 * 1000,
    ); // 1 heure
}

/**
 * Notifier l'utilisateur qu'une nouvelle version est disponible
 */
function notifyNewVersion(): void {
    const shouldUpdate = confirm("Une nouvelle version de l'application est disponible. Voulez-vous la charger maintenant ?");

    if (shouldUpdate && swRegistration) {
        const waitingWorker = swRegistration.waiting;
        if (waitingWorker) {
            waitingWorker.postMessage({ type: 'SKIP_WAITING' });
        }
    }
}

/**
 * Notifier la fin de la synchronisation
 */
function notifySyncComplete(success: number, total: number): void {
    console.log(`[SW] Synchronisation terminée: ${success}/${total} requêtes synchronisées`);

    // Vous pouvez afficher une notification toast ici
    if (typeof window !== 'undefined' && (window as any).toast) {
        (window as any).toast.success(`${success}/${total} actions synchronisées`);
    }
}

/**
 * Désenregistrer le service worker
 */
export async function unregisterServiceWorker(): Promise<boolean> {
    if (!isServiceWorkerSupported()) {
        return false;
    }

    try {
        const registration = await navigator.serviceWorker.getRegistration();
        if (registration) {
            const unregistered = await registration.unregister();
            console.log('[SW] Service Worker désenregistré:', unregistered);
            return unregistered;
        }
        return false;
    } catch (error) {
        console.error('[SW] Erreur lors du désenregistrement:', error);
        return false;
    }
}

/**
 * Vider tout le cache
 */
export async function clearCache(): Promise<void> {
    if (!swRegistration || !swRegistration.active) {
        console.warn('[SW] Aucun service worker actif');
        return;
    }

    swRegistration.active.postMessage({ type: 'CLEAR_CACHE' });
    console.log('[SW] Demande de vidage du cache envoyée');
}

/**
 * Obtenir la taille du cache
 */
export async function getCacheSize(): Promise<number> {
    if (!swRegistration || !swRegistration.active) {
        return 0;
    }

    return new Promise((resolve) => {
        const messageChannel = new MessageChannel();

        messageChannel.port1.onmessage = (event) => {
            if (event.data.type === 'CACHE_SIZE') {
                resolve(event.data.size);
            }
        };

        swRegistration.active!.postMessage({ type: 'GET_CACHE_SIZE' }, [messageChannel.port2]);

        // Timeout après 5 secondes
        setTimeout(() => resolve(0), 5000);
    });
}

/**
 * Formater les bytes en format lisible
 */
function formatBytes(bytes: number, decimals = 2): string {
    if (bytes === 0) return '0 Bytes';

    const k = 1024;
    const dm = decimals < 0 ? 0 : decimals;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];

    const i = Math.floor(Math.log(bytes) / Math.log(k));

    return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
}

/**
 * Obtenir le statut de la connexion
 */
export function getOnlineStatus(): boolean {
    return navigator.onLine;
}

/**
 * Obtenir l'enregistrement du service worker
 */
export function getServiceWorkerRegistration(): ServiceWorkerRegistration | null {
    return swRegistration;
}
