<script setup lang="ts">
import AppAppointmentLogo from '@/components/appointment/AppAppointmentLogo.vue';
import ThemeToggle from '@/components/homepage/ThemeToggle.vue';
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import type { BreadcrumbItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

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
        <header class="flex items-center justify-between bg-[#3498db] px-6 py-4 text-white dark:bg-[#1e3a5f]">
            <div class="flex items-center space-x-2">
                <AppAppointmentLogo />
                <h1 class="text-xl font-semibold">{{ title }}</h1>
            </div>

            <nav class="flex items-center gap-3">
                <ThemeToggle />
                <LanguageSwitcher />
                <Link href="/help" class="text-xl font-bold">{{ help }}</Link>
            </nav>
        </header>
    </div>
</template>
