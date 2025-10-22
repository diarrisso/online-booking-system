import { computed, type Ref, type ComputedRef } from 'vue';
import type { User } from '@/types';

export interface AvatarOptions {
    size?: number;
    colors?: {
        text: string;
        background: string;
    };
    fallbackUrl?: string;
}

const DEFAULT_OPTIONS: AvatarOptions = {
    size: 40,
    colors: {
        text: '7F9CF5',
        background: 'EBF4FF',
    },
};

/**
 * Avatar URL management with fallback to generated avatars
 *
 * @param user User object (can be ref or computed)
 * @param previewUrl Optional preview URL (for upload preview)
 * @param options Avatar generation options
 * @returns Avatar URL
 *
 * @example
 * ```ts
 * const { avatarUrl } = useAvatar(computed(() => props.user));
 * ```
 *
 * @example With preview
 * ```ts
 * const avatarPreview = ref<string | null>(null);
 * const { avatarUrl } = useAvatar(computed(() => user), avatarPreview);
 * ```
 */
export function useAvatar(
    user: Ref<User | null> | ComputedRef<User | null>,
    previewUrl?: Ref<string | null>,
    options: AvatarOptions = {}
) {
    const opts = { ...DEFAULT_OPTIONS, ...options };

    /**
     * Get avatar URL with fallback logic
     */
    const avatarUrl = computed(() => {
        // 1. Preview (for upload preview)
        if (previewUrl?.value) {
            return previewUrl.value;
        }

        // 2. User's uploaded avatar
        if (user.value && (user.value as any).avatar_url) {
            return (user.value as any).avatar_url;
        }

        // 3. Custom fallback
        if (opts.fallbackUrl) {
            return opts.fallbackUrl;
        }

        // 4. Generated avatar from UI Avatars
        if (user.value?.name) {
            return generateAvatarUrl(user.value.name, opts);
        }

        // 5. Default placeholder
        return generateAvatarUrl('User', opts);
    });

    return {
        avatarUrl,
    };
}

/**
 * Generate avatar URL from UI Avatars API
 */
function generateAvatarUrl(name: string, options: AvatarOptions): string {
    const params = new URLSearchParams({
        name: name,
        color: options.colors?.text || DEFAULT_OPTIONS.colors!.text,
        background: options.colors?.background || DEFAULT_OPTIONS.colors!.background,
        size: String(options.size || DEFAULT_OPTIONS.size),
    });

    return `https://ui-avatars.com/api/?${params.toString()}`;
}

/**
 * Standalone helper for avatar URL generation
 * Useful for one-off avatar URL generation without reactive state
 *
 * @param user User object
 * @param previewUrl Optional preview URL
 * @param options Avatar options
 * @returns Avatar URL string
 *
 * @example
 * ```ts
 * const url = getAvatarUrl(user, null, { size: 100 });
 * ```
 */
export function getAvatarUrl(
    user: User | null,
    previewUrl?: string | null,
    options: AvatarOptions = {}
): string {
    const opts = { ...DEFAULT_OPTIONS, ...options };

    if (previewUrl) return previewUrl;
    if (user && (user as any).avatar_url) return (user as any).avatar_url;
    if (opts.fallbackUrl) return opts.fallbackUrl;
    if (user?.name) return generateAvatarUrl(user.name, opts);
    return generateAvatarUrl('User', opts);
}
