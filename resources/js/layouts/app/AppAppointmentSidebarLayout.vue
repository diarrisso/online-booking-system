<script setup lang="ts">
import AppShell from '@/components/AppShell.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppSidebarHeader from '@/components/AppSidebarHeader.vue';
import type { BreadcrumbItemType } from '@/types';
import AppAppointmentContent from '@/components/appointment/AppAppointmentContent.vue';

interface Props {
    breadcrumbs?: BreadcrumbItemType[];
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});
</script>

<template>
    <AppShell variant="sidebar">
        <AppSidebar />
        <AppAppointmentContent >
            <AppSidebarHeader :breadcrumbs="breadcrumbs" />
            <slot />
        </AppAppointmentContent>
    </AppShell>
</template>
