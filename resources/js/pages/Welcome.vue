<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import FeatureCard from '@/components/homepage/FeatureCard.vue';
import MobileMenu from '@/components/homepage/MobileMenu.vue';
import ThemeToggle from '@/components/homepage/ThemeToggle.vue';
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import { Button } from '@/components/ui/button';
import { Separator } from '@/components/ui/separator';
import { useTranslation } from '@/composables/features/useI18n';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, Calendar, Clock, FileText, Heart, Languages, Package, Pill, Receipt, Shield, Users, Zap } from 'lucide-vue-next';
import { onMounted, onUnmounted, ref } from 'vue';

const { t } = useTranslation();

const isScrolled = ref(false);

const handleScroll = () => {
    isScrolled.value = window.scrollY > 20;
};

onMounted(() => {
    window.addEventListener('scroll', handleScroll);
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});

const features = [
    {
        icon: Users,
        titleKey: 'ui.homepage.features.patient_management.title',
        descriptionKey: 'ui.homepage.features.patient_management.description',
    },
    {
        icon: Calendar,
        titleKey: 'ui.homepage.features.appointment_scheduling.title',
        descriptionKey: 'ui.homepage.features.appointment_scheduling.description',
    },
    {
        icon: FileText,
        titleKey: 'ui.homepage.features.medical_records.title',
        descriptionKey: 'ui.homepage.features.medical_records.description',
    },
    {
        icon: Pill,
        titleKey: 'ui.homepage.features.prescriptions.title',
        descriptionKey: 'ui.homepage.features.prescriptions.description',
    },
    {
        icon: Receipt,
        titleKey: 'ui.homepage.features.billing.title',
        descriptionKey: 'ui.homepage.features.billing.description',
    },
    {
        icon: Clock,
        titleKey: 'ui.homepage.features.waiting_room.title',
        descriptionKey: 'ui.homepage.features.waiting_room.description',
    },
    {
        icon: Package,
        titleKey: 'ui.homepage.features.inventory.title',
        descriptionKey: 'ui.homepage.features.inventory.description',
    },
    {
        icon: Languages,
        titleKey: 'ui.homepage.features.multilingual.title',
        descriptionKey: 'ui.homepage.features.multilingual.description',
    },
];

const stats = [
    { value: '50,000+', labelKey: 'ui.homepage.stats.appointments' },
    { value: '10,000+', labelKey: 'ui.homepage.stats.patients' },
    { value: '500+', labelKey: 'ui.homepage.stats.doctors' },
    { value: '99.9%', labelKey: 'ui.homepage.stats.uptime' },
];

const footerSections = [
    {
        titleKey: 'ui.homepage.footer.company',
        links: [
            { labelKey: 'ui.homepage.footer.company_about', href: '#about' },
            { labelKey: 'ui.homepage.footer.company_careers', href: '#careers' },
            { labelKey: 'ui.homepage.footer.company_contact', href: '#contact' },
        ],
    },
    {
        titleKey: 'ui.homepage.footer.product',
        links: [
            { labelKey: 'ui.homepage.footer.product_features', href: '#features' },
            { labelKey: 'ui.homepage.footer.product_pricing', href: '#pricing' },
            { labelKey: 'ui.homepage.footer.product_security', href: '#security' },
            { labelKey: 'ui.homepage.footer.product_integrations', href: '#integrations' },
        ],
    },
    {
        titleKey: 'ui.homepage.footer.resources',
        links: [
            { labelKey: 'ui.homepage.footer.resources_docs', href: '#docs' },
            { labelKey: 'ui.homepage.footer.resources_guides', href: '#guides' },
            { labelKey: 'ui.homepage.footer.resources_api', href: '#api' },
            { labelKey: 'ui.homepage.footer.resources_support', href: '#support' },
        ],
    },
    {
        titleKey: 'ui.homepage.footer.partners',
        links: [
            { labelKey: 'ui.homepage.footer.partners_login', href: '/partner/login' },
            { labelKey: 'ui.homepage.footer.partners_portal', href: '/partner/login' },
        ],
    },
    {
        titleKey: 'ui.homepage.footer.legal',
        links: [
            { labelKey: 'ui.homepage.footer.legal_privacy', href: '#privacy' },
            { labelKey: 'ui.homepage.footer.legal_terms', href: '#terms' },
            { labelKey: 'ui.homepage.footer.legal_gdpr', href: '#gdpr' },
        ],
    },
];
</script>

<template>
    <Head title="Welcome">
        <meta name="description" :content="t('ui.homepage.hero.subtitle')" />
    </Head>

    <div class="min-h-screen bg-background dark:bg-background">
        <!-- Navigation -->
        <header
            :class="[
                'sticky top-0 z-50 w-full border-b transition-all duration-300',
                isScrolled
                    ? 'border-border/40 bg-background/80 backdrop-blur-lg supports-[backdrop-filter]:bg-background/60 dark:border-border/40 dark:bg-background/80'
                    : 'border-transparent bg-background dark:bg-background',
            ]"
        >
            <div class="container mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <!-- Logo -->
                <Link :href="route('home')" class="flex items-center gap-2 transition-opacity hover:opacity-80">
                    <div
                        class="flex h-9 w-9 items-center justify-center rounded-lg bg-primary text-primary-foreground dark:bg-primary dark:text-primary-foreground"
                    >
                        <AppLogoIcon class="h-5 w-5 fill-current" />
                    </div>
                    <span class="hidden text-lg font-semibold text-foreground dark:text-foreground sm:inline-block">Masinga Medical</span>
                </Link>

                <!-- Desktop Navigation -->
                <nav class="hidden items-center gap-6 lg:flex" aria-label="Main navigation">
                    <a
                        href="#features"
                        class="rounded-sm px-2 py-1 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground focus:text-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 dark:text-gray-300 dark:hover:text-white"
                    >
                        {{ t('ui.homepage.nav.features') }}
                    </a>
                    <a
                        href="#about"
                        class="rounded-sm px-2 py-1 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground focus:text-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 dark:text-gray-300 dark:hover:text-white"
                    >
                        {{ t('ui.homepage.nav.about') }}
                    </a>
                    <a
                        href="#pricing"
                        class="rounded-sm px-2 py-1 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground focus:text-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 dark:text-gray-300 dark:hover:text-white"
                    >
                        {{ t('ui.homepage.nav.pricing') }}
                    </a>
                    <a
                        href="#contact"
                        class="rounded-sm px-2 py-1 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground focus:text-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 dark:text-gray-300 dark:hover:text-white"
                    >
                        {{ t('ui.homepage.nav.contact') }}
                    </a>
                </nav>

                <!-- Actions -->
                <div class="flex items-center gap-2">
                    <ThemeToggle />
                    <LanguageSwitcher />

                    <!-- Desktop Auth Buttons -->
                    <div class="hidden items-center gap-2 lg:flex">
                        <template v-if="$page.props.auth.user">
                            <Link :href="route('dashboard')">
                                <Button variant="default">Dashboard</Button>
                            </Link>
                        </template>
                        <template v-else>
                            <Link :href="route('login')">
                                <Button
                                    variant="ghost"
                                    class="text-foreground hover:bg-accent hover:text-accent-foreground dark:text-foreground dark:hover:bg-accent dark:hover:text-accent-foreground"
                                >
                                    {{ t('ui.homepage.nav.login') }}
                                </Button>
                            </Link>
                            <Link :href="route('register')">
                                <Button variant="default">{{ t('ui.homepage.nav.register') }}</Button>
                            </Link>
                        </template>
                    </div>

                    <!-- Mobile Menu -->
                    <MobileMenu :is-authenticated="!!$page.props.auth.user" />
                </div>
            </div>
        </header>

        <main>
            <!-- Hero Section -->
            <section
                class="relative overflow-hidden bg-gradient-to-b from-primary/5 via-background to-background py-20 dark:from-primary/10 dark:via-background dark:to-background sm:py-32 lg:py-40"
            >
                <div
                    class="absolute inset-0 -z-10 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px] dark:opacity-20"
                ></div>

                <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="mx-auto max-w-3xl text-center">
                        <div
                            class="mb-8 inline-flex items-center gap-2 rounded-full border border-border bg-muted/50 px-4 py-1.5 text-sm dark:border-border dark:bg-muted/30"
                        >
                            <Shield class="h-4 w-4 text-primary dark:text-primary" aria-hidden="true" />
                            <span class="text-foreground dark:text-foreground">GDPR Compliant & Secure</span>
                        </div>

                        <h1 class="mb-6 text-4xl font-bold tracking-tight text-foreground dark:text-foreground sm:text-5xl md:text-6xl lg:text-7xl">
                            {{ t('ui.homepage.hero.title') }}
                        </h1>

                        <p class="mb-10 text-lg text-muted-foreground dark:text-muted-foreground sm:text-xl">
                            {{ t('ui.homepage.hero.subtitle') }}
                        </p>

                        <div class="flex flex-col items-center justify-center gap-4 sm:flex-row">
                            <template v-if="$page.props.auth.user">
                                <Link :href="route('dashboard')">
                                    <Button size="lg" class="group">
                                        Dashboard
                                        <ArrowRight class="ml-2 h-4 w-4 transition-transform group-hover:translate-x-1" aria-hidden="true" />
                                    </Button>
                                </Link>
                            </template>
                            <template v-else>
                                <Link :href="route('register')">
                                    <Button size="lg" class="group">
                                        {{ t('ui.homepage.hero.cta_primary') }}
                                        <ArrowRight class="ml-2 h-4 w-4 transition-transform group-hover:translate-x-1" aria-hidden="true" />
                                    </Button>
                                </Link>
                                <Button
                                    size="lg"
                                    variant="outline"
                                    class="border-border text-foreground hover:bg-accent hover:text-accent-foreground dark:border-border dark:text-foreground dark:hover:bg-accent dark:hover:text-accent-foreground"
                                >
                                    {{ t('ui.homepage.hero.cta_secondary') }}
                                </Button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Decorative elements -->
                <div class="absolute left-1/2 top-0 -z-10 -translate-x-1/2 blur-3xl" aria-hidden="true">
                    <div class="aspect-[1155/678] w-[72.1875rem] bg-gradient-to-tr from-primary/20 to-accent/20 opacity-20 dark:opacity-10"></div>
                </div>
            </section>

            <!-- Stats Section -->
            <section class="border-y border-border bg-muted/30 py-12 dark:border-border dark:bg-muted/10 sm:py-16">
                <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-2 gap-8 md:grid-cols-4">
                        <div v-for="(stat, index) in stats" :key="index" class="text-center">
                            <div class="mb-2 text-3xl font-bold text-foreground dark:text-foreground sm:text-4xl lg:text-5xl">
                                {{ stat.value }}
                            </div>
                            <div class="text-sm text-muted-foreground dark:text-muted-foreground sm:text-base">
                                {{ t(stat.labelKey) }}
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features Section -->
            <section id="features" class="scroll-mt-16 bg-background py-20 dark:bg-background sm:py-32">
                <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="mx-auto mb-16 max-w-2xl text-center">
                        <h2 class="mb-4 text-3xl font-bold tracking-tight text-foreground dark:text-foreground sm:text-4xl md:text-5xl">
                            {{ t('ui.homepage.features.title') }}
                        </h2>
                        <p class="text-lg text-muted-foreground dark:text-muted-foreground">
                            {{ t('ui.homepage.features.subtitle') }}
                        </p>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        <FeatureCard
                            v-for="(feature, index) in features"
                            :key="index"
                            :icon="feature.icon"
                            :title="t(feature.titleKey)"
                            :description="t(feature.descriptionKey)"
                        />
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
                            {{ t('ui.homepage.cta.title') }}
                        </h2>
                        <p class="mb-10 text-lg text-primary-foreground opacity-90">
                            {{ t('ui.homepage.cta.subtitle') }}
                        </p>
                        <Link :href="route('register')">
                            <Button size="lg" variant="secondary" class="group">
                                {{ t('ui.homepage.cta.button') }}
                                <ArrowRight class="ml-2 h-4 w-4 transition-transform group-hover:translate-x-1" aria-hidden="true" />
                            </Button>
                        </Link>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="border-t border-border bg-muted/30 dark:border-border dark:bg-muted/10">
            <div class="container mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
                <div class="grid gap-8 lg:grid-cols-5">
                    <!-- Brand Column -->
                    <div class="lg:col-span-2">
                        <Link :href="route('home')" class="mb-4 flex items-center gap-2">
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-lg bg-primary text-primary-foreground dark:bg-primary dark:text-primary-foreground"
                            >
                                <AppLogoIcon class="h-5 w-5 fill-current" />
                            </div>
                            <span class="text-lg font-semibold text-foreground dark:text-foreground">Masinga Medical</span>
                        </Link>
                        <p class="mb-4 text-sm text-muted-foreground dark:text-muted-foreground">
                            {{ t('ui.homepage.footer.tagline') }}
                        </p>
                        <div class="flex items-center gap-2">
                            <Heart class="h-4 w-4 text-destructive dark:text-destructive" aria-hidden="true" />
                            <Zap class="h-4 w-4 text-primary dark:text-primary" aria-hidden="true" />
                            <Shield class="h-4 w-4 text-primary dark:text-primary" aria-hidden="true" />
                        </div>
                    </div>

                    <!-- Links Columns -->
                    <div v-for="(section, index) in footerSections" :key="index" class="grid gap-4">
                        <h3 class="text-sm font-semibold text-foreground dark:text-foreground">
                            {{ t(section.titleKey) }}
                        </h3>
                        <ul class="grid gap-2">
                            <li v-for="(link, linkIndex) in section.links" :key="linkIndex">
                                <a
                                    :href="link.href"
                                    class="rounded-sm text-sm text-muted-foreground transition-colors hover:text-foreground focus:text-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-ring dark:text-muted-foreground dark:hover:text-foreground"
                                >
                                    {{ t(link.labelKey) }}
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <Separator class="my-8 bg-border dark:bg-border" />

                <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">
                    <p class="text-sm text-muted-foreground dark:text-muted-foreground">
                        {{ t('ui.homepage.footer.copyright', { year: new Date().getFullYear() }) }}
                    </p>
                    <div class="flex items-center gap-4">
                        <LanguageSwitcher />
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>
