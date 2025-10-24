<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

import AppearanceTabs from '@/components/AppearanceTabs.vue';
import HeadingSmall from '@/components/HeadingSmall.vue';
import { type BreadcrumbItem } from '@/types';

import { useTranslation } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';

const { t } = useTranslation();

const breadcrumbItems: BreadcrumbItem[] = [
    {
        title: t('ui.settings.appearance'),
        href: '/settings/appearance',
    },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head :title="t('ui.settings.appearance')" />

        <SettingsLayout>
            <div class="space-y-6">
                <HeadingSmall :title="t('ui.settings.appearance')" :description="t('ui.settings.appearance_settings_description')" />
                <AppearanceTabs />
            </div>
        </SettingsLayout>
    </AppLayout>
</template>
