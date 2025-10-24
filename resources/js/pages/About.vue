<script setup lang="ts">
import StatsSection from '@/components/marketing/StatsSection.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { useTranslation } from '@/composables/features/useI18n';
import MarketingLayout from '@/layouts/marketing/MarketingLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Globe, Heart, Lock, Shield, Users, Zap } from 'lucide-vue-next';

const { t } = useTranslation();

const stats = [
    { value: '98%', label: t('ui.marketing.about.stats.feature_complete') },
    { value: '3', label: t('ui.marketing.about.stats.languages') },
    { value: '100%', label: t('ui.marketing.about.stats.gdpr_compliant') },
    { value: '24/7', label: t('ui.marketing.about.stats.availability') },
];

const values = [
    {
        icon: Heart,
        titleKey: 'ui.marketing.about.values.patient_first.title',
        descriptionKey: 'ui.marketing.about.values.patient_first.description',
    },
    {
        icon: Shield,
        titleKey: 'ui.marketing.about.values.security.title',
        descriptionKey: 'ui.marketing.about.values.security.description',
    },
    {
        icon: Zap,
        titleKey: 'ui.marketing.about.values.innovation.title',
        descriptionKey: 'ui.marketing.about.values.innovation.description',
    },
    {
        icon: Users,
        titleKey: 'ui.marketing.about.values.collaboration.title',
        descriptionKey: 'ui.marketing.about.values.collaboration.description',
    },
    {
        icon: Globe,
        titleKey: 'ui.marketing.about.values.accessibility.title',
        descriptionKey: 'ui.marketing.about.values.accessibility.description',
    },
    {
        icon: Lock,
        titleKey: 'ui.marketing.about.values.privacy.title',
        descriptionKey: 'ui.marketing.about.values.privacy.description',
    },
];

const techStack = [
    { name: 'Laravel 12', category: 'Backend' },
    { name: 'Vue 3', category: 'Frontend' },
    { name: 'Inertia.js', category: 'Integration' },
    { name: 'Tailwind CSS', category: 'Styling' },
    { name: 'MySQL', category: 'Database' },
    { name: 'PHP 8.4', category: 'Language' },
];
</script>

<template>
    <MarketingLayout>
        <Head :title="t('ui.marketing.about.page_title')">
            <meta name="description" :content="t('ui.marketing.about.page_description')" />
        </Head>

        <!-- Hero Section -->
        <section
            class="relative overflow-hidden bg-gradient-to-b from-primary/5 via-background to-background py-20 dark:from-primary/10 dark:via-background dark:to-background sm:py-32"
        >
            <div
                class="absolute inset-0 -z-10 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px] dark:opacity-20"
            ></div>

            <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-3xl text-center">
                    <h1 class="mb-6 text-4xl font-bold tracking-tight text-foreground dark:text-foreground sm:text-5xl md:text-6xl">
                        {{ t('ui.marketing.about.hero_title') }}
                    </h1>
                    <p class="mb-10 text-lg text-muted-foreground dark:text-muted-foreground sm:text-xl">
                        {{ t('ui.marketing.about.hero_subtitle') }}
                    </p>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="border-y border-border bg-muted/30 py-16 dark:border-border dark:bg-muted/10 sm:py-20">
            <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <StatsSection :stats="stats" />
            </div>
        </section>

        <!-- Mission Section -->
        <section class="bg-background py-20 dark:bg-background sm:py-32">
            <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-3xl">
                    <h2 class="mb-6 text-3xl font-bold tracking-tight text-foreground dark:text-foreground sm:text-4xl">
                        {{ t('ui.marketing.about.mission.title') }}
                    </h2>
                    <div class="space-y-4 text-lg leading-relaxed text-muted-foreground dark:text-muted-foreground">
                        <p>{{ t('ui.marketing.about.mission.paragraph1') }}</p>
                        <p>{{ t('ui.marketing.about.mission.paragraph2') }}</p>
                        <p>{{ t('ui.marketing.about.mission.paragraph3') }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Values Section -->
        <section class="bg-muted/30 py-20 dark:bg-muted/10 sm:py-32">
            <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto mb-16 max-w-2xl text-center">
                    <h2 class="mb-4 text-3xl font-bold tracking-tight text-foreground dark:text-foreground sm:text-4xl">
                        {{ t('ui.marketing.about.values.title') }}
                    </h2>
                    <p class="text-lg text-muted-foreground dark:text-muted-foreground">
                        {{ t('ui.marketing.about.values.subtitle') }}
                    </p>
                </div>

                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    <Card
                        v-for="(value, index) in values"
                        :key="index"
                        class="border-border/50 bg-card transition-all duration-300 hover:border-primary/30 hover:shadow-lg dark:border-border/50 dark:bg-card"
                    >
                        <CardContent class="p-6">
                            <div
                                class="mb-4 flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-primary/20 dark:text-primary"
                            >
                                <component :is="value.icon" class="h-6 w-6" aria-hidden="true" />
                            </div>
                            <h3 class="mb-2 text-lg font-semibold text-foreground dark:text-foreground">
                                {{ t(value.titleKey) }}
                            </h3>
                            <p class="text-sm leading-relaxed text-muted-foreground dark:text-muted-foreground">
                                {{ t(value.descriptionKey) }}
                            </p>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </section>

        <!-- Technology Stack Section -->
        <section class="bg-background py-20 dark:bg-background sm:py-32">
            <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto mb-16 max-w-2xl text-center">
                    <h2 class="mb-4 text-3xl font-bold tracking-tight text-foreground dark:text-foreground sm:text-4xl">
                        {{ t('ui.marketing.about.tech_stack.title') }}
                    </h2>
                    <p class="text-lg text-muted-foreground dark:text-muted-foreground">
                        {{ t('ui.marketing.about.tech_stack.subtitle') }}
                    </p>
                </div>

                <div class="mx-auto max-w-4xl">
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <Card v-for="(tech, index) in techStack" :key="index" class="border-border/50 bg-card dark:border-border/50 dark:bg-card">
                            <CardContent class="p-4">
                                <div class="flex items-center justify-between">
                                    <span class="font-semibold text-foreground dark:text-foreground">{{ tech.name }}</span>
                                    <span class="text-xs text-muted-foreground dark:text-muted-foreground">{{ tech.category }}</span>
                                </div>
                            </CardContent>
                        </Card>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="relative overflow-hidden bg-primary py-20 text-primary-foreground dark:bg-primary sm:py-32">
            <div
                class="absolute inset-0 -z-10 bg-[linear-gradient(to_right,#ffffff12_1px,transparent_1px),linear-gradient(to_bottom,#ffffff12_1px,transparent_1px)] bg-[size:24px_24px] dark:opacity-20"
            ></div>

            <div class="container relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="mb-6 text-3xl font-bold tracking-tight text-primary-foreground sm:text-4xl md:text-5xl">
                        {{ t('ui.marketing.about.cta_title') }}
                    </h2>
                    <p class="mb-10 text-lg text-primary-foreground opacity-90">
                        {{ t('ui.marketing.about.cta_subtitle') }}
                    </p>
                    <div class="flex flex-col items-center justify-center gap-4 sm:flex-row">
                        <Button as="a" :href="route('contact')" size="lg" variant="secondary">
                            {{ t('ui.marketing.about.cta_button') }}
                        </Button>
                        <Button
                            as="a"
                            :href="route('features')"
                            size="lg"
                            variant="outline"
                            class="border-primary-foreground/20 text-primary-foreground hover:bg-primary-foreground/10"
                        >
                            {{ t('ui.marketing.about.cta_features') }}
                        </Button>
                    </div>
                </div>
            </div>
        </section>
    </MarketingLayout>
</template>
