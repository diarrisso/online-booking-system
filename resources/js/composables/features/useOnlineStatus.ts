/**
 * Composable pour gérer le statut de connexion en ligne/hors ligne
 */

import { onMounted, onUnmounted, ref } from 'vue';

export function useOnlineStatus() {
    const isOnline = ref(navigator.onLine);
    const isOffline = ref(!navigator.onLine);
    const lastOnlineTime = ref<Date | null>(null);
    const lastOfflineTime = ref<Date | null>(null);

    /**
     * Mettre à jour le statut online
     */
    const handleOnline = () => {
        isOnline.value = true;
        isOffline.value = false;
        lastOnlineTime.value = new Date();

        console.log('[Online Status] Connexion rétablie');

        // Dispatch custom event
        window.dispatchEvent(new CustomEvent('app:online'));
    };

    /**
     * Mettre à jour le statut offline
     */
    const handleOffline = () => {
        isOnline.value = false;
        isOffline.value = true;
        lastOfflineTime.value = new Date();

        console.log('[Online Status] Connexion perdue');

        // Dispatch custom event
        window.dispatchEvent(new CustomEvent('app:offline'));
    };

    /**
     * Vérifier le statut de connexion (ping)
     */
    const checkConnection = async (): Promise<boolean> => {
        try {
            const response = await fetch('/ping', {
                method: 'HEAD',
                cache: 'no-cache',
            });

            const connected = response.ok;

            if (connected && !isOnline.value) {
                handleOnline();
            } else if (!connected && isOnline.value) {
                handleOffline();
            }

            return connected;
        } catch {
            if (isOnline.value) {
                handleOffline();
            }
            return false;
        }
    };

    /**
     * Obtenir le temps écoulé depuis la dernière connexion/déconnexion
     */
    const getTimeSinceLastChange = (): number => {
        const lastTime = isOnline.value ? lastOnlineTime.value : lastOfflineTime.value;

        if (!lastTime) return 0;

        return Date.now() - lastTime.getTime();
    };

    /**
     * Formater le temps écoulé
     */
    const formatTimeSinceLastChange = (): string => {
        const ms = getTimeSinceLastChange();
        const seconds = Math.floor(ms / 1000);
        const minutes = Math.floor(seconds / 60);
        const hours = Math.floor(minutes / 60);

        if (hours > 0) return `${hours}h`;
        if (minutes > 0) return `${minutes}min`;
        return `${seconds}s`;
    };

    // Setup listeners
    onMounted(() => {
        window.addEventListener('online', handleOnline);
        window.addEventListener('offline', handleOffline);

        // Initialiser les timestamps
        if (isOnline.value) {
            lastOnlineTime.value = new Date();
        } else {
            lastOfflineTime.value = new Date();
        }
    });

    // Cleanup listeners
    onUnmounted(() => {
        window.removeEventListener('online', handleOnline);
        window.removeEventListener('offline', handleOffline);
    });

    return {
        isOnline,
        isOffline,
        lastOnlineTime,
        lastOfflineTime,
        checkConnection,
        getTimeSinceLastChange,
        formatTimeSinceLastChange,
    };
}
