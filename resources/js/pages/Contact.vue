<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import MarketingLayout from '@/layouts/marketing/MarketingLayout.vue';
import ContactForm from '@/components/marketing/ContactForm.vue';
import { Card, CardContent } from '@/components/ui/card';
import { useTranslation } from '@/composables/features/useI18n';
import { Mail, Phone, MapPin, Clock } from 'lucide-vue-next';

const { t } = useTranslation();

const contactInfo = [
    {
        icon: Mail,
        titleKey: 'ui.marketing.contact.info.email.title',
        value: 'contact@masinga-medical.com',
        href: 'mailto:contact@masinga-medical.com',
    },
    {
        icon: Phone,
        titleKey: 'ui.marketing.contact.info.phone.title',
        value: '+49 (0) 30 1234 5678',
        href: 'tel:+493012345678',
    },
    {
        icon: MapPin,
        titleKey: 'ui.marketing.contact.info.address.title',
        value: 'Alexanderplatz 1, 10178 Berlin, Germany',
        href: '#',
    },
    {
        icon: Clock,
        titleKey: 'ui.marketing.contact.info.hours.title',
        value: t('ui.marketing.contact.info.hours.value'),
        href: '#',
    },
];
</script>

<template>
    <MarketingLayout>
        <Head :title="t('ui.marketing.contact.page_title')">
            <meta
                name="description"
                :content="t('ui.marketing.contact.page_description')"
            />
        </Head>

        <!-- Hero Section -->
        <section class="relative overflow-hidden bg-gradient-to-b from-primary/5 via-background to-background py-20 sm:py-32 dark:from-primary/10 dark:via-background dark:to-background">
            <div class="absolute inset-0 -z-10 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px] dark:opacity-20"></div>

            <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-3xl text-center">
                    <h1 class="mb-6 text-4xl font-bold tracking-tight text-foreground sm:text-5xl md:text-6xl dark:text-foreground">
                        {{ t('ui.marketing.contact.hero_title') }}
                    </h1>
                    <p class="mb-10 text-lg text-muted-foreground sm:text-xl dark:text-muted-foreground">
                        {{ t('ui.marketing.contact.hero_subtitle') }}
                    </p>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="py-20 sm:py-32 bg-background dark:bg-background">
            <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-12 lg:grid-cols-5">
                    <!-- Contact Information -->
                    <div class="lg:col-span-2">
                        <h2 class="mb-6 text-2xl font-bold tracking-tight text-foreground sm:text-3xl dark:text-foreground">
                            {{ t('ui.marketing.contact.info.title') }}
                        </h2>
                        <p class="mb-8 text-base text-muted-foreground dark:text-muted-foreground">
                            {{ t('ui.marketing.contact.info.subtitle') }}
                        </p>

                        <div class="space-y-6">
                            <Card
                                v-for="(info, index) in contactInfo"
                                :key="index"
                                class="border-border/50 bg-card transition-all duration-300 hover:border-primary/30 hover:shadow-md dark:bg-card dark:border-border/50"
                            >
                                <CardContent class="p-4">
                                    <div class="flex items-start gap-4">
                                        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-primary/20 dark:text-primary">
                                            <component :is="info.icon" class="h-5 w-5" aria-hidden="true" />
                                        </div>
                                        <div>
                                            <h3 class="mb-1 text-sm font-semibold text-foreground dark:text-foreground">
                                                {{ t(info.titleKey) }}
                                            </h3>
                                            <a
                                                v-if="info.href !== '#'"
                                                :href="info.href"
                                                class="text-sm text-muted-foreground transition-colors hover:text-primary dark:text-muted-foreground dark:hover:text-primary"
                                            >
                                                {{ info.value }}
                                            </a>
                                            <p
                                                v-else
                                                class="text-sm text-muted-foreground dark:text-muted-foreground"
                                            >
                                                {{ info.value }}
                                            </p>
                                        </div>
                                    </div>
                                </CardContent>
                            </Card>
                        </div>

                        <!-- Additional Information -->
                        <Card class="mt-8 border-border/50 bg-muted/50 dark:bg-muted/20 dark:border-border/50">
                            <CardContent class="p-6">
                                <h3 class="mb-3 text-base font-semibold text-foreground dark:text-foreground">
                                    {{ t('ui.marketing.contact.info.note.title') }}
                                </h3>
                                <p class="text-sm leading-relaxed text-muted-foreground dark:text-muted-foreground">
                                    {{ t('ui.marketing.contact.info.note.message') }}
                                </p>
                            </CardContent>
                        </Card>
                    </div>

                    <!-- Contact Form -->
                    <div class="lg:col-span-3">
                        <Card class="border-border/50 bg-card dark:bg-card dark:border-border/50">
                            <CardContent class="p-6 sm:p-8">
                                <h2 class="mb-6 text-2xl font-bold tracking-tight text-foreground dark:text-foreground">
                                    {{ t('ui.marketing.contact.form.title') }}
                                </h2>
                                <p class="mb-8 text-sm text-muted-foreground dark:text-muted-foreground">
                                    {{ t('ui.marketing.contact.form.subtitle') }}
                                </p>
                                <ContactForm />
                            </CardContent>
                        </Card>
                    </div>
                </div>
            </div>
        </section>

        <!-- Map Placeholder Section (Optional) -->
        <section class="py-12 bg-muted/30 dark:bg-muted/10">
            <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <Card class="overflow-hidden border-border/50 bg-card dark:bg-card dark:border-border/50">
                    <CardContent class="p-0">
                        <div class="relative h-96 bg-muted dark:bg-muted">
                            <!-- Placeholder for Map -->
                            <div class="flex h-full items-center justify-center">
                                <div class="text-center">
                                    <MapPin class="mx-auto mb-4 h-12 w-12 text-muted-foreground dark:text-muted-foreground" aria-hidden="true" />
                                    <p class="text-sm text-muted-foreground dark:text-muted-foreground">
                                        {{ t('ui.marketing.contact.map.placeholder') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </section>
    </MarketingLayout>
</template>
