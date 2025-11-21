<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Separator } from '@/components/ui/separator';
import { useTranslation } from '@/composables/features/useI18n';
import { useActiveRoute } from '@/composables/useActiveRoute';
import { type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const { t } = useTranslation();
const page = usePage();

// Get settings menu from shared data (role-based)
const sidebarNavItems = computed<NavItem[]>(() => {
    const menuItems = (page.props.settingsMenu as any[]) || [];
    return menuItems.map((item) => ({
        title: item.title,
        href: item.href,
    }));
});

const { isActive } = useActiveRoute();
</script>

<template>
    <div class="px-4 py-6">
        <Heading :title="t('ui.settings.title')" :description="t('ui.settings.description')" />

        <div class="flex flex-col space-y-8 md:space-y-0 lg:flex-row lg:space-x-12 lg:space-y-0">
            <aside class="w-full max-w-xl lg:w-48">
                <nav class="flex flex-col space-x-0 space-y-1">
                    <Button
                        v-for="item in sidebarNavItems"
                        :key="item.href"
                        variant="ghost"
                        :class="['w-full justify-start', { 'bg-muted': isActive(item.href, true) }]"
                        as-child
                    >
                        <Link :href="item.href">
                            {{ item.title }}
                        </Link>
                    </Button>
                </nav>
            </aside>

            <Separator class="my-6 md:hidden" />

            <div class="flex-1 md:max-w-2xl">
                <section class="max-w-xl space-y-12">
                    <slot />
                </section>
            </div>
        </div>
    </div>
</template>
