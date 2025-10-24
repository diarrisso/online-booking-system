import type { User } from '@/types';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

/**
 * Unified authentication and authorization composable
 * Combines user data access with permission and role checks
 *
 * @returns Auth utilities and user data
 *
 * @example
 * ```ts
 * const { user, isAuthenticated, hasPermission, hasRole } = useAuth();
 *
 * if (hasPermission('patients.create')) {
 *   // Show create patient button
 * }
 *
 * if (hasRole('doctor')) {
 *   // Show doctor-specific UI
 * }
 * ```
 */
export function useAuth() {
    const page = usePage();

    // User data
    const user = computed(() => page.props.auth?.user as User | null);
    const isAuthenticated = computed(() => !!user.value);

    // Authorization collections
    const permissions = computed(() => user.value?.permissions || []);
    const roles = computed(() => user.value?.roles || []);
    const isAdmin = computed(() => user.value?.is_admin || false);

    // Permission checks
    function hasPermission(permission: string): boolean {
        if (isAdmin.value) return true;
        return permissions.value.includes(permission);
    }

    function hasAnyPermission(perms: string[]): boolean {
        if (isAdmin.value) return true;
        return perms.some((p) => permissions.value.includes(p));
    }

    function hasAllPermissions(perms: string[]): boolean {
        if (isAdmin.value) return true;
        return perms.every((p) => permissions.value.includes(p));
    }

    // Role checks
    function hasRole(role: string): boolean {
        if (isAdmin.value) return true;
        return roles.value.includes(role);
    }

    function hasAnyRole(rolesList: string[]): boolean {
        if (isAdmin.value) return true;
        return rolesList.some((r) => roles.value.includes(r));
    }

    function hasAllRoles(rolesList: string[]): boolean {
        if (isAdmin.value) return true;
        return rolesList.every((r) => roles.value.includes(r));
    }

    // User info helpers
    const userName = computed(() => user.value?.name || '');
    const userEmail = computed(() => user.value?.email || '');
    const userId = computed(() => user.value?.id || null);

    return {
        // Core
        user,
        isAuthenticated,
        isAdmin,

        // Collections
        permissions,
        roles,

        // Permission checks
        hasPermission,
        hasAnyPermission,
        hasAllPermissions,

        // Role checks
        hasRole,
        hasAnyRole,
        hasAllRoles,

        // Helpers
        userName,
        userEmail,
        userId,
    };
}
