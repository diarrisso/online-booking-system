<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import MarketingLayout from '@/layouts/marketing/MarketingLayout.vue';
import PricingCard from '@/components/marketing/PricingCard.vue';
import { Card, CardContent } from '@/components/ui/card';
import { useTranslation } from '@/composables/features/useI18n';
import { Check, HelpCircle } from 'lucide-vue-next';

const { t } = useTranslation();

const pricingTiers = [
    {
        name: t('ui.marketing.pricing.starter.name'),
        price: 49,
        period: t('ui.marketing.pricing.period'),
        description: t('ui.marketing.pricing.starter.description'),
        features: [
            t('ui.marketing.pricing.starter.features.doctors'),
            t('ui.marketing.pricing.starter.features.patients'),
            t('ui.marketing.pricing.starter.features.basic'),
            t('ui.marketing.pricing.starter.features.support'),
            t('ui.marketing.pricing.starter.features.storage'),
        ],
        ctaText: t('ui.marketing.pricing.starter.cta'),
        ctaLink: '/register',
        popular: false,
    },
    {
        name: t('ui.marketing.pricing.professional.name'),
        price: 149,
        period: t('ui.marketing.pricing.period'),
        description: t('ui.marketing.pricing.professional.description'),
        features: [
            t('ui.marketing.pricing.professional.features.doctors'),
            t('ui.marketing.pricing.professional.features.patients'),
            t('ui.marketing.pricing.professional.features.all_features'),
            t('ui.marketing.pricing.professional.features.priority_support'),
            t('ui.marketing.pricing.professional.features.video'),
            t('ui.marketing.pricing.professional.features.storage'),
            t('ui.marketing.pricing.professional.features.integrations'),
        ],
        ctaText: t('ui.marketing.pricing.professional.cta'),
        ctaLink: '/register',
        popular: true,
    },
    {
        name: t('ui.marketing.pricing.enterprise.name'),
        price: t('ui.marketing.pricing.enterprise.price'),
        description: t('ui.marketing.pricing.enterprise.description'),
        features: [
            t('ui.marketing.pricing.enterprise.features.unlimited_doctors'),
            t('ui.marketing.pricing.enterprise.features.unlimited_patients'),
            t('ui.marketing.pricing.enterprise.features.custom_integrations'),
            t('ui.marketing.pricing.enterprise.features.dedicated_support'),
            t('ui.marketing.pricing.enterprise.features.sla'),
            t('ui.marketing.pricing.enterprise.features.custom_training'),
            t('ui.marketing.pricing.enterprise.features.unlimited_storage'),
        ],
        ctaText: t('ui.marketing.pricing.enterprise.cta'),
        ctaLink: '/contact',
        popular: false,
    },
];

const comparisonFeatures = [
    {
        category: t('ui.marketing.pricing.comparison.core_features'),
        features: [
            { name: t('ui.marketing.pricing.comparison.patient_management'), starter: true, professional: true, enterprise: true },
            { name: t('ui.marketing.pricing.comparison.appointments'), starter: true, professional: true, enterprise: true },
            { name: t('ui.marketing.pricing.comparison.medical_records'), starter: true, professional: true, enterprise: true },
            { name: t('ui.marketing.pricing.comparison.prescriptions'), starter: true, professional: true, enterprise: true },
            { name: t('ui.marketing.pricing.comparison.invoicing'), starter: true, professional: true, enterprise: true },
        ],
    },
    {
        category: t('ui.marketing.pricing.comparison.advanced_features'),
        features: [
            { name: t('ui.marketing.pricing.comparison.video_consultations'), starter: false, professional: true, enterprise: true },
            { name: t('ui.marketing.pricing.comparison.inventory_management'), starter: false, professional: true, enterprise: true },
            { name: t('ui.marketing.pricing.comparison.custom_integrations'), starter: false, professional: false, enterprise: true },
            { name: t('ui.marketing.pricing.comparison.api_access'), starter: false, professional: true, enterprise: true },
            { name: t('ui.marketing.pricing.comparison.advanced_reporting'), starter: false, professional: true, enterprise: true },
        ],
    },
];

const faqs = [
    {
        questionKey: 'ui.marketing.pricing.faq.trial.question',
        answerKey: 'ui.marketing.pricing.faq.trial.answer',
    },
    {
        questionKey: 'ui.marketing.pricing.faq.payment.question',
        answerKey: 'ui.marketing.pricing.faq.payment.answer',
    },
    {
        questionKey: 'ui.marketing.pricing.faq.cancel.question',
        answerKey: 'ui.marketing.pricing.faq.cancel.answer',
    },
    {
        questionKey: 'ui.marketing.pricing.faq.data.question',
        answerKey: 'ui.marketing.pricing.faq.data.answer',
    },
    {
        questionKey: 'ui.marketing.pricing.faq.support.question',
        answerKey: 'ui.marketing.pricing.faq.support.answer',
    },
    {
        questionKey: 'ui.marketing.pricing.faq.upgrade.question',
        answerKey: 'ui.marketing.pricing.faq.upgrade.answer',
    },
];
</script>

<template>
    <MarketingLayout>
        <Head :title="t('ui.marketing.pricing.page_title')">
            <meta
                name="description"
                :content="t('ui.marketing.pricing.page_description')"
            />
        </Head>

        <!-- Hero Section -->
        <section class="relative overflow-hidden bg-gradient-to-b from-primary/5 via-background to-background py-20 sm:py-32 dark:from-primary/10 dark:via-background dark:to-background">
            <div class="absolute inset-0 -z-10 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px] dark:opacity-20"></div>

            <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-3xl text-center">
                    <h1 class="mb-6 text-4xl font-bold tracking-tight text-foreground sm:text-5xl md:text-6xl dark:text-foreground">
                        {{ t('ui.marketing.pricing.hero_title') }}
                    </h1>
                    <p class="mb-10 text-lg text-muted-foreground sm:text-xl dark:text-muted-foreground">
                        {{ t('ui.marketing.pricing.hero_subtitle') }}
                    </p>
                </div>
            </div>
        </section>

        <!-- Pricing Tiers -->
        <section class="py-20 sm:py-32 bg-background dark:bg-background">
            <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-8 lg:grid-cols-3">
                    <PricingCard
                        v-for="(tier, index) in pricingTiers"
                        :key="index"
                        :name="tier.name"
                        :price="tier.price"
                        :period="tier.period"
                        :description="tier.description"
                        :features="tier.features"
                        :popular="tier.popular"
                        :cta-text="tier.ctaText"
                        :cta-link="tier.ctaLink"
                    />
                </div>
            </div>
        </section>

        <!-- Feature Comparison Table -->
        <section class="py-20 sm:py-32 bg-muted/30 dark:bg-muted/10">
            <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto mb-16 max-w-2xl text-center">
                    <h2 class="mb-4 text-3xl font-bold tracking-tight text-foreground sm:text-4xl dark:text-foreground">
                        {{ t('ui.marketing.pricing.comparison.title') }}
                    </h2>
                    <p class="text-lg text-muted-foreground dark:text-muted-foreground">
                        {{ t('ui.marketing.pricing.comparison.subtitle') }}
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <div class="min-w-[600px]">
                        <div
                            v-for="(category, catIndex) in comparisonFeatures"
                            :key="catIndex"
                            class="mb-8"
                        >
                            <h3 class="mb-4 text-lg font-semibold text-foreground dark:text-foreground">
                                {{ category.category }}
                            </h3>
                            <Card class="border-border/50 bg-card dark:bg-card dark:border-border/50">
                                <CardContent class="p-0">
                                    <div class="divide-y divide-border dark:divide-border">
                                        <div
                                            v-for="(feature, featIndex) in category.features"
                                            :key="featIndex"
                                            class="grid grid-cols-4 gap-4 p-4 items-center"
                                        >
                                            <div class="col-span-1 text-sm font-medium text-foreground dark:text-foreground">
                                                {{ feature.name }}
                                            </div>
                                            <div class="text-center">
                                                <Check
                                                    v-if="feature.starter"
                                                    class="h-5 w-5 mx-auto text-primary dark:text-primary"
                                                    aria-label="Included"
                                                />
                                                <span v-else class="text-muted-foreground dark:text-muted-foreground">-</span>
                                            </div>
                                            <div class="text-center">
                                                <Check
                                                    v-if="feature.professional"
                                                    class="h-5 w-5 mx-auto text-primary dark:text-primary"
                                                    aria-label="Included"
                                                />
                                                <span v-else class="text-muted-foreground dark:text-muted-foreground">-</span>
                                            </div>
                                            <div class="text-center">
                                                <Check
                                                    v-if="feature.enterprise"
                                                    class="h-5 w-5 mx-auto text-primary dark:text-primary"
                                                    aria-label="Included"
                                                />
                                                <span v-else class="text-muted-foreground dark:text-muted-foreground">-</span>
                                            </div>
                                        </div>
                                    </div>
                                </CardContent>
                            </Card>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="py-20 sm:py-32 bg-background dark:bg-background">
            <div class="container mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto mb-16 max-w-2xl text-center">
                    <h2 class="mb-4 text-3xl font-bold tracking-tight text-foreground sm:text-4xl dark:text-foreground">
                        {{ t('ui.marketing.pricing.faq.title') }}
                    </h2>
                    <p class="text-lg text-muted-foreground dark:text-muted-foreground">
                        {{ t('ui.marketing.pricing.faq.subtitle') }}
                    </p>
                </div>

                <div class="space-y-6">
                    <Card
                        v-for="(faq, index) in faqs"
                        :key="index"
                        class="border-border/50 bg-card dark:bg-card dark:border-border/50"
                    >
                        <CardContent class="p-6">
                            <div class="flex items-start gap-4">
                                <HelpCircle class="h-6 w-6 flex-shrink-0 text-primary dark:text-primary mt-0.5" aria-hidden="true" />
                                <div>
                                    <h3 class="mb-2 text-lg font-semibold text-foreground dark:text-foreground">
                                        {{ t(faq.questionKey) }}
                                    </h3>
                                    <p class="text-sm leading-relaxed text-muted-foreground dark:text-muted-foreground">
                                        {{ t(faq.answerKey) }}
                                    </p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </section>
    </MarketingLayout>
</template>
