<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import MarketingLayout from '@/layouts/marketing/MarketingLayout.vue';
import FeatureCard from '@/components/homepage/FeatureCard.vue';
import { Button } from '@/components/ui/button';
import { useTranslation } from '@/composables/features/useI18n';
import {
    Users,
    Calendar,
    FileText,
    Pill,
    Receipt,
    Clock,
    Package,
    Shield,
    MessageSquare,
    Video,
    BarChart3,
    Lock,
    Bell,
    FileCheck,
    HeartPulse,
    Database,
    Zap,
    Globe,
} from 'lucide-vue-next';

const { t } = useTranslation();

const featureCategories = [
    {
        titleKey: 'ui.marketing.features.patient_management.title',
        descriptionKey: 'ui.marketing.features.patient_management.description',
        features: [
            {
                icon: Users,
                titleKey: 'ui.marketing.features.patient_management.digital_records',
                descriptionKey: 'ui.marketing.features.patient_management.digital_records_desc',
            },
            {
                icon: HeartPulse,
                titleKey: 'ui.marketing.features.patient_management.family_management',
                descriptionKey: 'ui.marketing.features.patient_management.family_management_desc',
            },
            {
                icon: BarChart3,
                titleKey: 'ui.marketing.features.patient_management.health_tracking',
                descriptionKey: 'ui.marketing.features.patient_management.health_tracking_desc',
            },
            {
                icon: Database,
                titleKey: 'ui.marketing.features.patient_management.secure_storage',
                descriptionKey: 'ui.marketing.features.patient_management.secure_storage_desc',
            },
        ],
    },
    {
        titleKey: 'ui.marketing.features.appointments.title',
        descriptionKey: 'ui.marketing.features.appointments.description',
        features: [
            {
                icon: Calendar,
                titleKey: 'ui.marketing.features.appointments.online_booking',
                descriptionKey: 'ui.marketing.features.appointments.online_booking_desc',
            },
            {
                icon: Bell,
                titleKey: 'ui.marketing.features.appointments.reminders',
                descriptionKey: 'ui.marketing.features.appointments.reminders_desc',
            },
            {
                icon: Clock,
                titleKey: 'ui.marketing.features.appointments.waiting_room',
                descriptionKey: 'ui.marketing.features.appointments.waiting_room_desc',
            },
            {
                icon: Zap,
                titleKey: 'ui.marketing.features.appointments.calendar_sync',
                descriptionKey: 'ui.marketing.features.appointments.calendar_sync_desc',
            },
        ],
    },
    {
        titleKey: 'ui.marketing.features.medical_docs.title',
        descriptionKey: 'ui.marketing.features.medical_docs.description',
        features: [
            {
                icon: Pill,
                titleKey: 'ui.marketing.features.medical_docs.prescriptions',
                descriptionKey: 'ui.marketing.features.medical_docs.prescriptions_desc',
            },
            {
                icon: FileCheck,
                titleKey: 'ui.marketing.features.medical_docs.certificates',
                descriptionKey: 'ui.marketing.features.medical_docs.certificates_desc',
            },
            {
                icon: FileText,
                titleKey: 'ui.marketing.features.medical_docs.lab_results',
                descriptionKey: 'ui.marketing.features.medical_docs.lab_results_desc',
            },
            {
                icon: Receipt,
                titleKey: 'ui.marketing.features.medical_docs.invoices',
                descriptionKey: 'ui.marketing.features.medical_docs.invoices_desc',
            },
        ],
    },
    {
        titleKey: 'ui.marketing.features.communication.title',
        descriptionKey: 'ui.marketing.features.communication.description',
        features: [
            {
                icon: MessageSquare,
                titleKey: 'ui.marketing.features.communication.secure_messaging',
                descriptionKey: 'ui.marketing.features.communication.secure_messaging_desc',
            },
            {
                icon: Video,
                titleKey: 'ui.marketing.features.communication.video_consultations',
                descriptionKey: 'ui.marketing.features.communication.video_consultations_desc',
            },
            {
                icon: Users,
                titleKey: 'ui.marketing.features.communication.patient_portal',
                descriptionKey: 'ui.marketing.features.communication.patient_portal_desc',
            },
            {
                icon: Bell,
                titleKey: 'ui.marketing.features.communication.notifications',
                descriptionKey: 'ui.marketing.features.communication.notifications_desc',
            },
        ],
    },
    {
        titleKey: 'ui.marketing.features.inventory_billing.title',
        descriptionKey: 'ui.marketing.features.inventory_billing.description',
        features: [
            {
                icon: Package,
                titleKey: 'ui.marketing.features.inventory_billing.inventory_tracking',
                descriptionKey: 'ui.marketing.features.inventory_billing.inventory_tracking_desc',
            },
            {
                icon: Receipt,
                titleKey: 'ui.marketing.features.inventory_billing.automated_invoicing',
                descriptionKey: 'ui.marketing.features.inventory_billing.automated_invoicing_desc',
            },
            {
                icon: BarChart3,
                titleKey: 'ui.marketing.features.inventory_billing.payment_processing',
                descriptionKey: 'ui.marketing.features.inventory_billing.payment_processing_desc',
            },
            {
                icon: FileText,
                titleKey: 'ui.marketing.features.inventory_billing.accounting_export',
                descriptionKey: 'ui.marketing.features.inventory_billing.accounting_export_desc',
            },
        ],
    },
    {
        titleKey: 'ui.marketing.features.security.title',
        descriptionKey: 'ui.marketing.features.security.description',
        features: [
            {
                icon: Shield,
                titleKey: 'ui.marketing.features.security.gdpr_compliant',
                descriptionKey: 'ui.marketing.features.security.gdpr_compliant_desc',
            },
            {
                icon: Lock,
                titleKey: 'ui.marketing.features.security.data_encryption',
                descriptionKey: 'ui.marketing.features.security.data_encryption_desc',
            },
            {
                icon: FileText,
                titleKey: 'ui.marketing.features.security.access_logs',
                descriptionKey: 'ui.marketing.features.security.access_logs_desc',
            },
            {
                icon: FileCheck,
                titleKey: 'ui.marketing.features.security.consent_management',
                descriptionKey: 'ui.marketing.features.security.consent_management_desc',
            },
        ],
    },
];
</script>

<template>
    <MarketingLayout>
        <Head :title="t('ui.marketing.features.page_title')">
            <meta
                name="description"
                :content="t('ui.marketing.features.page_description')"
            />
        </Head>

        <!-- Hero Section -->
        <section class="relative overflow-hidden bg-gradient-to-b from-primary/5 via-background to-background py-20 sm:py-32 dark:from-primary/10 dark:via-background dark:to-background">
            <div class="absolute inset-0 -z-10 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px] dark:opacity-20"></div>

            <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-3xl text-center">
                    <h1 class="mb-6 text-4xl font-bold tracking-tight text-foreground sm:text-5xl md:text-6xl dark:text-foreground">
                        {{ t('ui.marketing.features.hero_title') }}
                    </h1>
                    <p class="mb-10 text-lg text-muted-foreground sm:text-xl dark:text-muted-foreground">
                        {{ t('ui.marketing.features.hero_subtitle') }}
                    </p>
                </div>
            </div>
        </section>

        <!-- Features Categories -->
        <section
            v-for="(category, categoryIndex) in featureCategories"
            :key="categoryIndex"
            :class="[
                'py-20 sm:py-24',
                categoryIndex % 2 === 0 ? 'bg-background dark:bg-background' : 'bg-muted/30 dark:bg-muted/10'
            ]"
        >
            <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto mb-16 max-w-2xl text-center">
                    <h2 class="mb-4 text-3xl font-bold tracking-tight text-foreground sm:text-4xl dark:text-foreground">
                        {{ t(category.titleKey) }}
                    </h2>
                    <p class="text-lg text-muted-foreground dark:text-muted-foreground">
                        {{ t(category.descriptionKey) }}
                    </p>
                </div>

                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <FeatureCard
                        v-for="(feature, index) in category.features"
                        :key="index"
                        :icon="feature.icon"
                        :title="t(feature.titleKey)"
                        :description="t(feature.descriptionKey)"
                    />
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="relative overflow-hidden bg-primary py-20 text-primary-foreground sm:py-32 dark:bg-primary">
            <div class="absolute inset-0 -z-10 bg-[linear-gradient(to_right,#ffffff12_1px,transparent_1px),linear-gradient(to_bottom,#ffffff12_1px,transparent_1px)] bg-[size:24px_24px] dark:opacity-20"></div>

            <div class="container relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="mb-6 text-3xl font-bold tracking-tight sm:text-4xl md:text-5xl text-primary-foreground">
                        {{ t('ui.marketing.features.cta_title') }}
                    </h2>
                    <p class="mb-10 text-lg opacity-90 text-primary-foreground">
                        {{ t('ui.marketing.features.cta_subtitle') }}
                    </p>
                    <div class="flex flex-col items-center justify-center gap-4 sm:flex-row">
                        <Button
                            as="a"
                            :href="route('register')"
                            size="lg"
                            variant="secondary"
                            class="group"
                        >
                            {{ t('ui.marketing.features.cta_button') }}
                        </Button>
                        <Button
                            as="a"
                            :href="route('pricing')"
                            size="lg"
                            variant="outline"
                            class="border-primary-foreground/20 text-primary-foreground hover:bg-primary-foreground/10"
                        >
                            {{ t('ui.marketing.features.cta_pricing') }}
                        </Button>
                    </div>
                </div>
            </div>
        </section>
    </MarketingLayout>
</template>
