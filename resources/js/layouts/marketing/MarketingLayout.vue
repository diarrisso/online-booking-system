<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import MobileMenu from '@/components/homepage/MobileMenu.vue';
import ThemeToggle from '@/components/homepage/ThemeToggle.vue';
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import { Button } from '@/components/ui/button';
import { Separator } from '@/components/ui/separator';
import { useTranslation } from '@/composables/features/useI18n';
import { Link } from '@inertiajs/vue3';
import { Heart, Shield, Zap } from 'lucide-vue-next';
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

const footerSections = [
    {
        titleKey: 'ui.homepage.footer.company',
        links: [
            { labelKey: 'ui.homepage.footer.company_about', href: '/about' },
            { labelKey: 'ui.homepage.footer.company_contact', href: '/contact' },
        ],
    },
    {
        titleKey: 'ui.homepage.footer.product',
        links: [
            { labelKey: 'ui.homepage.footer.product_features', href: '/features' },
            { labelKey: 'ui.homepage.footer.product_pricing', href: '/pricing' },
            { labelKey: 'ui.homepage.footer.product_security', href: '#security' },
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
                    <Link
                        :href="route('features')"
                        class="rounded-sm px-2 py-1 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground focus:text-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 dark:text-gray-300 dark:hover:text-white"
                    >
                        {{ t('ui.homepage.nav.features') }}
                    </Link>
                    <Link
                        :href="route('about')"
                        class="rounded-sm px-2 py-1 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground focus:text-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 dark:text-gray-300 dark:hover:text-white"
                    >
                        {{ t('ui.homepage.nav.about') }}
                    </Link>
                    <Link
                        :href="route('pricing')"
                        class="rounded-sm px-2 py-1 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground focus:text-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 dark:text-gray-300 dark:hover:text-white"
                    >
                        {{ t('ui.homepage.nav.pricing') }}
                    </Link>
                    <Link
                        :href="route('contact')"
                        class="rounded-sm px-2 py-1 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground focus:text-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 dark:text-gray-300 dark:hover:text-white"
                    >
                        {{ t('ui.homepage.nav.contact') }}
                    </Link>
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

        <!-- Main Content Slot -->
        <main>
            <slot />
        </main>

        <!-- Footer -->
        <footer class="border-t border-border bg-muted/30 dark:border-border dark:bg-muted/10">
            <div class="container mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
                <div class="grid gap-8 lg:grid-cols-4">
                    <!-- Brand Column -->
                    <div class="lg:col-span-1">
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
                                <Link
                                    :href="link.href"
                                    class="rounded-sm text-sm text-muted-foreground transition-colors hover:text-foreground focus:text-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-ring dark:text-muted-foreground dark:hover:text-foreground"
                                >
                                    {{ t(link.labelKey) }}
                                </Link>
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
