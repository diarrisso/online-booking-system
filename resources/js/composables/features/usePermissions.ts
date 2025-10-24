import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

export function usePermissions() {
    const page = usePage();

    const user = computed(() => page.props.auth.user);
    const permissions = computed(() => user.value?.permissions || []);
    const roles = computed(() => user.value?.roles || []);
    const isAdmin = computed(() => user.value?.is_admin || false);

    const hasPermission = (permission: string): boolean => {
        if (isAdmin.value) return true;
        return permissions.value.includes(permission);
    };

    const hasAnyPermission = (perms: string[]): boolean => {
        if (isAdmin.value) return true;
        return perms.some((p) => permissions.value.includes(p));
    };

    const hasRole = (role: string): boolean => {
        if (isAdmin.value) return true;
        return roles.value.includes(role);
    };

    const hasAnyRole = (rolesList: string[]): boolean => {
        if (isAdmin.value) return true;
        return rolesList.some((r) => roles.value.includes(r));
    };

    return {
        user,
        permissions,
        roles,
        isAdmin,
        hasPermission,
        hasAnyPermission,
        hasRole,
        hasAnyRole,
    };
}
