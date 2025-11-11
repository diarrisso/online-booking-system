<script setup lang="ts">
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Head, router, usePage } from '@inertiajs/vue3';
import { Building2, FileText, LayoutDashboard, LogOut, User } from 'lucide-vue-next';
import { computed } from 'vue';

interface Props {
    title?: string;
}

withDefaults(defineProps<Props>(), {
    title: 'Portail Partenaire',
});

const page = usePage();
const partner = computed(() => page.props.auth?.partner || null);

const logout = () => {
    router.post(route('partner.logout'));
};

const navigationItems = [
    {
        name: 'Dashboard',
        icon: LayoutDashboard,
        route: 'partner.dashboard',
        current: route().current('partner.dashboard'),
    },
    {
        name: 'Résultats',
        icon: FileText,
        route: 'partner.results.index',
        current: route().current('partner.results.*'),
    },
];

const navigate = (routeName: string) => {
    router.visit(route(routeName));
};
</script>

<template>
    <div class="min-h-screen bg-background">
        <Head :title="title" />

        <!-- Top Navigation Bar -->
        <nav class="sticky top-0 z-50 border-b bg-card/95 backdrop-blur supports-[backdrop-filter]:bg-card/60">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <!-- Logo & Brand -->
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary text-primary-foreground">
                        <Building2 class="h-6 w-6" />
                    </div>
                    <div>
                        <h1 class="text-lg font-semibold">Portail Partenaire</h1>
                        <p v-if="partner" class="text-xs text-muted-foreground">{{ partner.name }}</p>
                    </div>
                </div>

                <!-- User Menu -->
                <DropdownMenu>
                    <DropdownMenuTrigger as-child>
                        <Button variant="ghost" size="sm" class="gap-2">
                            <User class="h-4 w-4" />
                            <span class="hidden sm:inline">{{ partner?.contact_name || 'Partenaire' }}</span>
                        </Button>
                    </DropdownMenuTrigger>
                    <DropdownMenuContent align="end" class="w-56">
                        <DropdownMenuLabel>
                            <div class="flex flex-col space-y-1">
                                <p class="text-sm font-medium">{{ partner?.name }}</p>
                                <p class="text-xs text-muted-foreground">{{ partner?.email }}</p>
                            </div>
                        </DropdownMenuLabel>
                        <DropdownMenuSeparator />
                        <DropdownMenuItem @click="logout" class="cursor-pointer text-destructive">
                            <LogOut class="mr-2 h-4 w-4" />
                            Déconnexion
                        </DropdownMenuItem>
                    </DropdownMenuContent>
                </DropdownMenu>
            </div>
        </nav>

        <div class="flex">
            <!-- Sidebar Navigation -->
            <aside class="hidden w-64 border-r bg-card lg:block">
                <div class="sticky top-16 space-y-4 px-3 py-6">
                    <nav class="space-y-1">
                        <button
                            v-for="item in navigationItems"
                            :key="item.name"
                            @click="navigate(item.route)"
                            :class="[
                                'flex w-full items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors',
                                item.current ? 'bg-primary text-primary-foreground' : 'text-muted-foreground hover:bg-muted hover:text-foreground',
                            ]"
                        >
                            <component :is="item.icon" class="h-5 w-5" />
                            {{ item.name }}
                        </button>
                    </nav>

                    <!-- GDPR Notice in Sidebar -->
                    <div
                        class="mt-8 rounded-lg border border-amber-200 bg-amber-50 p-3 text-xs text-amber-800 dark:border-amber-900 dark:bg-amber-950 dark:text-amber-400"
                    >
                        <p class="font-medium">🔒 RGPD</p>
                        <p class="mt-1">Vous ne voyez que les ID patients, conformément au RGPD.</p>
                    </div>
                </div>
            </aside>

            <!-- Mobile Navigation -->
            <div class="fixed bottom-0 left-0 right-0 z-50 border-t bg-card lg:hidden">
                <nav class="flex justify-around px-2 py-2">
                    <button
                        v-for="item in navigationItems"
                        :key="item.name"
                        @click="navigate(item.route)"
                        :class="[
                            'flex flex-col items-center gap-1 rounded-md px-3 py-2 text-xs font-medium transition-colors',
                            item.current ? 'text-primary' : 'text-muted-foreground',
                        ]"
                    >
                        <component :is="item.icon" class="h-5 w-5" />
                        <span>{{ item.name }}</span>
                    </button>
                </nav>
            </div>

            <!-- Main Content -->
            <main class="flex-1">
                <div class="mx-auto max-w-7xl px-4 py-8 pb-20 sm:px-6 lg:px-8 lg:pb-8">
                    <slot />
                </div>
            </main>
        </div>
    </div>
</template>
