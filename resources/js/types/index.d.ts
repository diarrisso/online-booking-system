import type { PageProps } from '@inertiajs/core';
import type Echo from 'laravel-echo';
import type { LucideIcon } from 'lucide-vue-next';
import type Pusher from 'pusher-js';
import type { Config } from 'ziggy-js';

declare global {
    interface Window {
        Echo: Echo;
        Pusher: typeof Pusher;
    }
}

export interface Auth {
    user: User;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavItem {
    title: string;
    href?: string;
    icon?: LucideIcon;
    isActive?: boolean;
    items?: NavItem[];
}

export interface AppSettings {
    primary_color: string;
    secondary_color: string;
    default_locale: 'en' | 'fr' | 'de';
    app_name: string;
    timezone: string;
    default_theme: 'light' | 'dark' | 'system';
}

export interface SharedData extends PageProps {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    ziggy: Config & { location: string };
    sidebarOpen: boolean;
    locale?: string;
    availableLocales?: Array<{
        code: string;
        name: string;
        flag: string;
    }>;
    appSettings: AppSettings;
}

export interface User {
    id: number;
    name: string;
    email: string;
    avatar?: string;
    avatar_url?: string; // Backend accessor for uploaded avatars
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;

    // Extended profile fields
    phone?: string;
    address?: string;
    city?: string;
    state?: string;
    country?: string;
    postal_code?: string;
    timezone?: string;
    locale?: string;
    date_of_birth?: string;

    // Authorization
    roles?: string[];
    permissions?: string[];
    is_admin?: boolean;
}

export type BreadcrumbItemType = BreadcrumbItem;
