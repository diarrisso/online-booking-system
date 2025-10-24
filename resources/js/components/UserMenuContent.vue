<script setup lang="ts">
import AppearanceTabs from '@/components/AppearanceTabs.vue';
import { DropdownMenuGroup, DropdownMenuItem, DropdownMenuLabel, DropdownMenuSeparator } from '@/components/ui/dropdown-menu';
import UserInfo from '@/components/UserInfo.vue';
import { useTranslation } from '@/composables/features/useI18n';
import type { User } from '@/types';
import { Link } from '@inertiajs/vue3';
import { LogOut, Settings } from 'lucide-vue-next';

// ✨ Wayfinder imports
import { destroy as logout } from '@/actions/App/Http/Controllers/Api/Auth/AuthenticatedSessionController';
import { edit as profileEdit } from '@/actions/App/Http/Controllers/Api/Settings/ProfileController';

interface Props {
    user: User;
}

defineProps<Props>();

const { t } = useTranslation();
</script>

<template>
    <DropdownMenuLabel class="p-0 font-normal">
        <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
            <UserInfo :user="user" :show-email="true" />
        </div>
    </DropdownMenuLabel>
    <DropdownMenuSeparator />
    <div class="px-2 py-2">
        <AppearanceTabs />
    </div>
    <DropdownMenuSeparator />
    <DropdownMenuGroup>
        <DropdownMenuItem :as-child="true">
            <Link class="block w-full" :href="profileEdit()" as="button">
                <Settings class="mr-2 h-4 w-4" />
                {{ t('ui.user_menu.settings') }}
            </Link>
        </DropdownMenuItem>
    </DropdownMenuGroup>
    <DropdownMenuSeparator />
    <DropdownMenuItem :as-child="true">
        <Link class="block w-full" :href="logout()" as="button">
            <LogOut class="mr-2 h-4 w-4" />
            {{ t('ui.user_menu.logout') }}
        </Link>
    </DropdownMenuItem>
</template>
