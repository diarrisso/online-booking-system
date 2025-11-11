/**
 * Composable pour gérer le mode offline et la synchronisation
 */

import { clearCache, getCacheSize, getServiceWorkerRegistration } from '@/utils/registerSW';
import { computed, onMounted, onUnmounted, ref } from 'vue';

export interface OfflineAction {
    id: string;
    type: 'POST' | 'PUT' | 'PATCH' | 'DELETE';
    url: string;
    data?: any;
    timestamp: number;
    retries: number;
}

export function useOffline() {
    const pendingActions = ref<OfflineAction[]>([]);
    const cacheSize = ref(0);
    const isSyncing = ref(false);
    const lastSyncTime = ref<Date | null>(null);
    const syncErrors = ref<string[]>([]);

    /**
     * Ajouter une action à la queue offline
     */
    const queueAction = (action: Omit<OfflineAction, 'id' | 'timestamp' | 'retries'>): void => {
        const newAction: OfflineAction = {
            ...action,
            id: `${Date.now()}-${Math.random()}`,
            timestamp: Date.now(),
            retries: 0,
        };

        pendingActions.value.push(newAction);
        saveToStorage();

        console.log('[Offline] Action ajoutée à la queue:', newAction);
    };

    /**
     * Synchroniser les actions offline
     */
    const syncActions = async (): Promise<{ success: number; failed: number }> => {
        if (pendingActions.value.length === 0) {
            console.log('[Offline] Aucune action à synchroniser');
            return { success: 0, failed: 0 };
        }

        if (!navigator.onLine) {
            console.log('[Offline] Pas de connexion - synchronisation annulée');
            return { success: 0, failed: 0 };
        }

        isSyncing.value = true;
        syncErrors.value = [];

        let successCount = 0;
        let failedCount = 0;

        for (const action of pendingActions.value) {
            try {
                const response = await fetch(action.url, {
                    method: action.type,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: action.data ? JSON.stringify(action.data) : undefined,
                });

                if (response.ok) {
                    successCount++;
                    console.log('[Offline] Action synchronisée:', action.id);
                } else {
                    failedCount++;
                    syncErrors.value.push(`${action.type} ${action.url}: ${response.statusText}`);
                    console.error('[Offline] Échec de synchronisation:', action.id, response.statusText);
                }
            } catch (error) {
                failedCount++;
                action.retries++;
                syncErrors.value.push(`${action.type} ${action.url}: ${error}`);
                console.error('[Offline] Erreur de synchronisation:', action.id, error);
            }
        }

        // Supprimer les actions réussies
        if (successCount > 0) {
            pendingActions.value = pendingActions.value.filter((action) => {
                return syncErrors.value.some((error) => error.includes(action.url));
            });
            saveToStorage();
        }

        isSyncing.value = false;
        lastSyncTime.value = new Date();

        console.log(`[Offline] Synchronisation terminée: ${successCount} réussies, ${failedCount} échouées`);

        return { success: successCount, failed: failedCount };
    };

    /**
     * Supprimer une action de la queue
     */
    const removeAction = (actionId: string): void => {
        pendingActions.value = pendingActions.value.filter((a) => a.id !== actionId);
        saveToStorage();
    };

    /**
     * Vider la queue
     */
    const clearQueue = (): void => {
        pendingActions.value = [];
        saveToStorage();
    };

    /**
     * Obtenir la taille du cache
     */
    const updateCacheSize = async (): Promise<void> => {
        try {
            const size = await getCacheSize();
            cacheSize.value = size;
        } catch (error) {
            console.error('[Offline] Erreur lors du calcul de la taille du cache:', error);
        }
    };

    /**
     * Vider le cache
     */
    const clearAllCache = async (): Promise<void> => {
        try {
            await clearCache();
            cacheSize.value = 0;
            console.log('[Offline] Cache vidé');
        } catch (error) {
            console.error('[Offline] Erreur lors du vidage du cache:', error);
        }
    };

    /**
     * Sauvegarder dans localStorage
     */
    const saveToStorage = (): void => {
        try {
            localStorage.setItem('offline_actions', JSON.stringify(pendingActions.value));
        } catch (error) {
            console.error('[Offline] Erreur lors de la sauvegarde:', error);
        }
    };

    /**
     * Charger depuis localStorage
     */
    const loadFromStorage = (): void => {
        try {
            const stored = localStorage.getItem('offline_actions');
            if (stored) {
                pendingActions.value = JSON.parse(stored);
            }
        } catch (error) {
            console.error('[Offline] Erreur lors du chargement:', error);
        }
    };

    /**
     * Formater la taille du cache
     */
    const formatCacheSize = computed(() => {
        if (cacheSize.value === 0) return '0 Bytes';

        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(cacheSize.value) / Math.log(k));

        return parseFloat((cacheSize.value / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    });

    /**
     * Vérifier si le service worker est actif
     */
    const isServiceWorkerActive = computed(() => {
        const reg = getServiceWorkerRegistration();
        return reg !== null && reg.active !== null;
    });

    /**
     * Gérer la synchronisation automatique lors du retour online
     */
    const handleOnlineEvent = () => {
        console.log('[Offline] Connexion rétablie - synchronisation automatique');
        syncActions();
    };

    // Setup
    onMounted(() => {
        loadFromStorage();
        updateCacheSize();

        // Écouter le retour online
        window.addEventListener('app:online', handleOnlineEvent);

        // Mettre à jour la taille du cache toutes les 5 minutes
        const interval = setInterval(updateCacheSize, 5 * 60 * 1000);

        // Cleanup
        onUnmounted(() => {
            window.removeEventListener('app:online', handleOnlineEvent);
            clearInterval(interval);
        });
    });

    return {
        pendingActions,
        cacheSize,
        formatCacheSize,
        isSyncing,
        lastSyncTime,
        syncErrors,
        isServiceWorkerActive,
        queueAction,
        syncActions,
        removeAction,
        clearQueue,
        updateCacheSize,
        clearAllCache,
    };
}
