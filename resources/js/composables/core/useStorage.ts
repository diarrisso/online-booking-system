import { ref, watch, type Ref } from 'vue';
import { useEnvironment } from './useEnvironment';

/**
 * Reactive localStorage/sessionStorage with SSR support
 *
 * @param key Storage key
 * @param defaultValue Default value if key doesn't exist
 * @param storage Storage type ('local' or 'session')
 * @returns Reactive reference to the stored value
 *
 * @example
 * ```ts
 * const theme = useStorage('theme', 'light');
 * theme.value = 'dark'; // Automatically saved to localStorage
 * ```
 */
export function useStorage<T>(
    key: string,
    defaultValue: T,
    storage: 'local' | 'session' = 'local'
): Ref<T> {
    const { onClient } = useEnvironment();

    const data = ref<T>(defaultValue) as Ref<T>;

    // Load initial value from storage
    onClient(() => {
        const storageObj = storage === 'local' ? localStorage : sessionStorage;
        const stored = storageObj.getItem(key);

        if (stored !== null) {
            try {
                data.value = JSON.parse(stored);
            } catch {
                // If parsing fails, treat it as a string
                data.value = stored as T;
            }
        }
    });

    // Watch for changes and persist to storage
    watch(
        data,
        (newValue) => {
            onClient(() => {
                const storageObj = storage === 'local' ? localStorage : sessionStorage;
                try {
                    storageObj.setItem(key, JSON.stringify(newValue));
                } catch (error) {
                    console.error(`Failed to save to ${storage}Storage:`, error);
                }
            });
        },
        { deep: true }
    );

    return data;
}

/**
 * Remove an item from storage
 *
 * @param key Storage key
 * @param storage Storage type
 */
export function removeStorageItem(key: string, storage: 'local' | 'session' = 'local'): void {
    const { onClient } = useEnvironment();

    onClient(() => {
        const storageObj = storage === 'local' ? localStorage : sessionStorage;
        storageObj.removeItem(key);
    });
}

/**
 * Clear all items from storage
 *
 * @param storage Storage type
 */
export function clearStorage(storage: 'local' | 'session' = 'local'): void {
    const { onClient } = useEnvironment();

    onClient(() => {
        const storageObj = storage === 'local' ? localStorage : sessionStorage;
        storageObj.clear();
    });
}
