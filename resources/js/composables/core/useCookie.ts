import { useEnvironment } from './useEnvironment';

export interface CookieOptions {
    path?: string;
    maxAge?: number;
    expires?: Date;
    domain?: string;
    secure?: boolean;
    sameSite?: 'Strict' | 'Lax' | 'None';
}

/**
 * Cookie management utilities with SSR support
 *
 * @example
 * ```ts
 * const { setCookie, getCookie } = useCookie();
 *
 * setCookie('theme', 'dark', { maxAge: 365 * 24 * 60 * 60 });
 * const theme = getCookie('theme');
 * ```
 */
export function useCookie() {
    const { onClient } = useEnvironment();

    /**
     * Set a cookie with proper options
     * @param name Cookie name
     * @param value Cookie value
     * @param options Cookie options
     */
    function setCookie(
        name: string,
        value: string,
        options: CookieOptions = {}
    ): void {
        onClient(() => {
            const {
                path = '/',
                maxAge,
                expires,
                domain,
                secure,
                sameSite = 'Lax'
            } = options;

            let cookieString = `${encodeURIComponent(name)}=${encodeURIComponent(value)}`;

            if (path) cookieString += `;path=${path}`;
            if (maxAge !== undefined) cookieString += `;max-age=${maxAge}`;
            if (expires) cookieString += `;expires=${expires.toUTCString()}`;
            if (domain) cookieString += `;domain=${domain}`;
            if (secure) cookieString += ';secure';
            if (sameSite) cookieString += `;SameSite=${sameSite}`;

            document.cookie = cookieString;
        });
    }

    /**
     * Get cookie value by name
     * @param name Cookie name
     * @returns Cookie value or null if not found
     */
    function getCookie(name: string): string | null {
        return onClient(() => {
            const matches = document.cookie.match(
                new RegExp(`(?:^|; )${encodeURIComponent(name)}=([^;]*)`)
            );
            return matches ? decodeURIComponent(matches[1]) : null;
        }, null) ?? null;
    }

    /**
     * Delete a cookie
     * @param name Cookie name
     * @param options Cookie options (path and domain should match the original cookie)
     */
    function deleteCookie(name: string, options: Pick<CookieOptions, 'path' | 'domain'> = {}): void {
        setCookie(name, '', {
            ...options,
            maxAge: -1,
        });
    }

    /**
     * Check if a cookie exists
     * @param name Cookie name
     * @returns True if cookie exists
     */
    function hasCookie(name: string): boolean {
        return getCookie(name) !== null;
    }

    return {
        setCookie,
        getCookie,
        deleteCookie,
        hasCookie,
    };
}
