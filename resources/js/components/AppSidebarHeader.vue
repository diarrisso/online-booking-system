<script setup lang="ts">
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import QuickPatientSearch from '@/components/QuickPatientSearch.vue';
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import { SidebarTrigger } from '@/components/ui/sidebar';
import type { BreadcrumbItemType } from '@/types';
import { usePermissions } from '@/composables/features/usePermissions';

const { hasAnyPermission, isAdmin } = usePermissions();

defineProps<{
    breadcrumbs?: BreadcrumbItemType[];
}>();
</script>

<template>
    <header
        class="flex h-16 shrink-0 items-center gap-2 border-b border-sidebar-border/70 px-6 transition-[width,height] ease-linear group-has-[[data-collapsible=icon]]/sidebar-wrapper:h-12 md:px-4"
    >
        <div class="flex items-center justify-between w-full gap-4">
            <div class="flex items-center gap-2">
                <SidebarTrigger class="-ml-1" />
                <template v-if="breadcrumbs && breadcrumbs.length > 0">
                    <Breadcrumbs :breadcrumbs="breadcrumbs" />
                </template>
            </div>

            <!-- Quick Patient Search & Language Switcher -->
            <div class="flex items-center gap-2">
                <div v-if="isAdmin || hasAnyPermission(['view_patients', 'manage_patients'])" class="flex-shrink-0">
                    <QuickPatientSearch />
                </div>
                <LanguageSwitcher />
            </div>
        </div>
    </header>
</template>
