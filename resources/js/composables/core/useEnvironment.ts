import { computed } from 'vue';

/**
 * Environment detection utilities for SSR-safe code
 *
 * @example
 * ```ts
 * const { isClient, onClient } = useEnvironment();
 *
 * onClient(() => {
 *   console.log('This only runs in the browser');
 * });
 * ```
 */
export function useEnvironment() {
    const isServer = computed(() => typeof window === 'undefined');
    const isClient = computed(() => typeof window !== 'undefined');
    const isBrowser = computed(() => typeof document !== 'undefined');

    /**
     * Execute callback only on client-side
     * @param callback Function to execute on client
     * @param fallback Value to return on server
     * @returns Result of callback or fallback value
     */
    function onClient<T>(callback: () => T, fallback?: T): T | undefined {
        return isClient.value ? callback() : fallback;
    }

    /**
     * Execute callback only on server-side
     * @param callback Function to execute on server
     * @param fallback Value to return on client
     * @returns Result of callback or fallback value
     */
    function onServer<T>(callback: () => T, fallback?: T): T | undefined {
        return isServer.value ? callback() : fallback;
    }

    return {
        isServer,
        isClient,
        isBrowser,
        onClient,
        onServer,
    };
}
