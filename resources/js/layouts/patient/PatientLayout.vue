<script setup lang="ts">
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import { useTranslation } from '@/composables/features/useI18n';
import { useActiveRoute } from '@/composables/useActiveRoute';
import { Link, usePage } from '@inertiajs/vue3';
import { Bell, LogOut, Menu, Settings, User, X } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const { t } = useTranslation();
const { isActive } = useActiveRoute();
const page = usePage();
const user = computed(() => page.props.auth?.user);
const sidebarOpen = ref(false);

const navigation = [
    { name: 'Tableau de Bord', href: '/patient/dashboard', icon: Activity },
    { name: 'Mon Profil', href: '/patient/profile', icon: User },
    // Removed from sidebar: Mes Documents, Mes Rendez-vous, Messages, Ma Famille
    // These sections are accessible via tabs within their respective pages
];
</script>

<template>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
        <!-- Mobile sidebar -->
        <div v-if="sidebarOpen" class="fixed inset-0 z-50 lg:hidden">
            <div class="fixed inset-0 bg-gray-900/80" @click="sidebarOpen = false"></div>
            <div class="fixed inset-y-0 left-0 flex w-64 flex-col bg-white shadow-xl dark:bg-gray-800">
                <div class="flex h-16 items-center justify-between border-b px-4 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Menu Patient</h2>
                    <button @click="sidebarOpen = false" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                        <X :size="24" />
                    </button>
                </div>
                <nav class="mt-4 flex-1 space-y-1 px-2">
                    <Link
                        v-for="item in navigation"
                        :key="item.name"
                        :href="item.href"
                        class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors"
                        :class="
                            isActive(item.href)
                                ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/50 dark:text-blue-300'
                                : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700'
                        "
                    >
                        <component :is="item.icon" :size="20" />
                        {{ item.name }}
                    </Link>
                </nav>
                <div class="space-y-1 border-t p-4 dark:border-gray-700">
                    <div class="mb-3 flex items-center justify-center">
                        <LanguageSwitcher />
                    </div>
                    <Link
                        href="/settings/profile"
                        class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
                    >
                        <Settings :size="20" />
                        Paramètres
                    </Link>
                    <Link
                        href="/logout"
                        method="post"
                        as="button"
                        class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"
                    >
                        <LogOut :size="20" />
                        Déconnexion
                    </Link>
                </div>
            </div>
        </div>

        <!-- Desktop layout -->
        <div class="lg:flex">
            <!-- Sidebar -->
            <div class="hidden lg:fixed lg:inset-y-0 lg:flex lg:w-64 lg:flex-col">
                <div class="flex flex-grow flex-col overflow-y-auto border-r bg-white dark:border-gray-700 dark:bg-gray-800">
                    <!-- Logo -->
                    <div class="flex h-16 items-center border-b px-4 dark:border-gray-700">
                        <div class="flex items-center gap-2">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600">
                                <User :size="20" class="text-white" />
                            </div>
                            <span class="text-lg font-semibold text-gray-900 dark:text-white">Espace Patient</span>
                        </div>
                    </div>

                    <!-- User info -->
                    <div class="border-b p-4 dark:border-gray-700">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900">
                                <span class="font-semibold text-blue-700 dark:text-blue-300">
                                    {{ user?.name?.charAt(0).toUpperCase() }}
                                </span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-gray-900 dark:text-white">
                                    {{ user?.name }}
                                </p>
                                <p class="truncate text-xs text-gray-500 dark:text-gray-400">
                                    {{ user?.email }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <nav class="flex-1 space-y-1 px-2 py-4">
                        <Link
                            v-for="item in navigation"
                            :key="item.name"
                            :href="item.href"
                            class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors"
                            :class="
                                isActive(item.href)
                                    ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/50 dark:text-blue-300'
                                    : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700'
                            "
                        >
                            <component :is="item.icon" :size="20" />
                            {{ item.name }}
                        </Link>
                    </nav>

                    <!-- Bottom actions -->
                    <div class="space-y-1 border-t p-4 dark:border-gray-700">
                        <div class="mb-3 flex items-center justify-center">
                            <LanguageSwitcher />
                        </div>
                        <Link
                            href="/settings/profile"
                            class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
                        >
                            <Settings :size="20" />
                            Paramètres
                        </Link>
                        <Link
                            href="/logout"
                            method="post"
                            as="button"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"
                        >
                            <LogOut :size="20" />
                            Déconnexion
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <div class="flex flex-1 flex-col lg:pl-64">
                <!-- Top bar (mobile) -->
                <div class="sticky top-0 z-10 flex h-16 items-center gap-4 border-b bg-white px-4 dark:border-gray-700 dark:bg-gray-800 lg:hidden">
                    <button @click="sidebarOpen = true" class="text-gray-500 hover:text-gray-700 dark:text-gray-400">
                        <Menu :size="24" />
                    </button>
                    <h1 class="text-lg font-semibold text-gray-900 dark:text-white">Espace Patient</h1>
                    <div class="ml-auto flex items-center gap-2">
                        <LanguageSwitcher />
                        <button class="relative text-gray-500 hover:text-gray-700 dark:text-gray-400">
                            <Bell :size="24" />
                            <span
                                class="absolute -right-1 -top-1 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-xs text-white"
                            >
                                3
                            </span>
                        </button>
                    </div>
                </div>

                <!-- Page content -->
                <main class="flex-1">
                    <slot />
                </main>
            </div>
        </div>
    </div>
</template>
