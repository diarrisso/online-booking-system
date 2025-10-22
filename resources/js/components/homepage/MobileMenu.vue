<script setup lang="ts">
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Sheet, SheetContent, SheetTrigger } from '@/components/ui/sheet';
import { Button } from '@/components/ui/button';
import { Separator } from '@/components/ui/separator';
import { Menu, X } from 'lucide-vue-next';
import { useTranslation } from '@/composables/features/useI18n';

// ✨ Wayfinder imports
import { index as patientDashboardIndex } from '@/actions/App/Http/Controllers/Patient/PatientDashboardController';
import { create as loginCreate } from '@/actions/App/Http/Controllers/Api/Auth/AuthenticatedSessionController';
import { create as registerCreate } from '@/actions/App/Http/Controllers/Api/Auth/RegisteredUserController';

interface Props {
    isAuthenticated: boolean;
}

defineProps<Props>();

const { t } = useTranslation();
const isOpen = ref(false);

const navLinks = [
    { label: 'homepage.nav.features', href: '#features' },
    { label: 'homepage.nav.about', href: '#about' },
    { label: 'homepage.nav.pricing', href: '#pricing' },
    { label: 'homepage.nav.contact', href: '#contact' },
];

const closeMenu = () => {
    isOpen.value = false;
};

const scrollToSection = (href: string) => {
    closeMenu();
    if (href.startsWith('#')) {
        const element = document.querySelector(href);
        if (element) {
            element.scrollIntoView({ behavior: 'smooth' });
        }
    }
};
</script>

<template>
    <Sheet v-model:open="isOpen">
        <SheetTrigger as-child>
            <Button
                variant="outline"
                size="icon"
                class="lg:hidden border-border bg-background/80 backdrop-blur-sm hover:bg-accent hover:text-accent-foreground dark:border-border dark:bg-background/80 dark:hover:bg-accent dark:hover:text-accent-foreground"
            >
                <Menu class="h-5 w-5 text-foreground dark:text-foreground" aria-hidden="true" />
                <span class="sr-only">Open menu</span>
            </Button>
        </SheetTrigger>
        <SheetContent side="right" class="w-[300px] sm:w-[400px] bg-background dark:bg-background border-border dark:border-border">
            <nav class="flex flex-col gap-4" aria-label="Mobile navigation">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-lg font-semibold text-foreground dark:text-foreground">Menu</span>
                </div>

                <div class="flex flex-col gap-2">
                    <button
                        v-for="link in navLinks"
                        :key="link.href"
                        @click="scrollToSection(link.href)"
                        class="w-full text-left px-4 py-3 rounded-md text-sm font-medium text-foreground transition-colors hover:bg-accent hover:text-accent-foreground focus:bg-accent focus:text-accent-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-ring dark:text-foreground dark:hover:bg-accent dark:hover:text-accent-foreground"
                    >
                        {{ t(link.label) }}
                    </button>
                </div>

                <Separator class="my-4 bg-border dark:bg-border" />

                <div class="flex flex-col gap-2">
                    <template v-if="isAuthenticated">
                        <Link
                            :href="patientDashboardIndex.url()"
                            @click="closeMenu"
                            class="inline-flex items-center justify-center rounded-md px-4 py-3 text-sm font-medium transition-colors bg-primary text-primary-foreground hover:bg-primary/90 focus:bg-primary/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-ring dark:bg-primary dark:text-primary-foreground dark:hover:bg-primary/90"
                        >
                            Dashboard
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            :href="loginCreate.url()"
                            @click="closeMenu"
                            class="inline-flex items-center justify-center rounded-md px-4 py-3 text-sm font-medium text-foreground transition-colors hover:bg-accent hover:text-accent-foreground focus:bg-accent focus:outline-none focus-visible:ring-2 focus-visible:ring-ring dark:text-foreground dark:hover:bg-accent dark:hover:text-accent-foreground"
                        >
                            {{ t('homepage.nav.login') }}
                        </Link>
                        <Link
                            :href="registerCreate.url()"
                            @click="closeMenu"
                            class="inline-flex items-center justify-center rounded-md px-4 py-3 text-sm font-medium transition-colors bg-primary text-primary-foreground hover:bg-primary/90 focus:bg-primary/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-ring dark:bg-primary dark:text-primary-foreground dark:hover:bg-primary/90"
                        >
                            {{ t('homepage.nav.register') }}
                        </Link>
                    </template>
                </div>
            </nav>
        </SheetContent>
    </Sheet>
</template>