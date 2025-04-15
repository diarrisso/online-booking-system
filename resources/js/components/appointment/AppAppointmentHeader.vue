<script setup lang="ts">
import type { BreadcrumbItem, NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppAppointmentLogo from '@/components/appointment/AppAppointmentLogo.vue';

interface Props {
    breadcrumbs?: BreadcrumbItem[];
    title?: string;
    help?: string;
}

const props = withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});

const page = usePage();
const auth = computed(() => page.props.auth);

</script>

<template>
    <div>
        <header class="bg-orange-600 text-white px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <AppAppointmentLogo/>
                <h1 class="text-xl font-semibold">{{ title}}</h1>
            </div>

            <nav class=" flex space-x-4 justify-between gap-4">
                <Link href="/help" class="text-xl font-bold">{{ help }}</Link>
            </nav>
        </header>
    </div>
</template>
