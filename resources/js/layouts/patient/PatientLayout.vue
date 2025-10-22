<script setup lang="ts">
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { useTranslation } from '@/composables/features/useI18n';
import { useActiveRoute } from '@/composables/useActiveRoute';
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import {
    User,
    LogOut,
    Menu,
    X,
    Bell,
    Settings
} from 'lucide-vue-next';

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
            <div class="fixed inset-y-0 left-0 w-64 bg-white dark:bg-gray-800 shadow-xl flex flex-col">
                <div class="flex h-16 items-center justify-between px-4 border-b dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Menu Patient</h2>
                    <button @click="sidebarOpen = false" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                        <X :size="24" />
                    </button>
                </div>
                <nav class="flex-1 mt-4 px-2 space-y-1">
                    <Link
                        v-for="item in navigation"
                        :key="item.name"
                        :href="item.href"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors"
                        :class="isActive(item.href)
                            ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/50 dark:text-blue-300'
                            : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700'"
                    >
                        <component :is="item.icon" :size="20" />
                        {{ item.name }}
                    </Link>
                </nav>
                <div class="p-4 border-t dark:border-gray-700 space-y-1">
                    <div class="flex items-center justify-center mb-3">
                        <LanguageSwitcher />
                    </div>
                    <Link
                        href="/settings/profile"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700 transition-colors"
                    >
                        <Settings :size="20" />
                        Paramètres
                    </Link>
                    <Link
                        href="/logout"
                        method="post"
                        as="button"
                        class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20 transition-colors"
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
                <div class="flex flex-col flex-grow bg-white dark:bg-gray-800 border-r dark:border-gray-700 overflow-y-auto">
                    <!-- Logo -->
                    <div class="flex items-center h-16 px-4 border-b dark:border-gray-700">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                                <User :size="20" class="text-white" />
                            </div>
                            <span class="text-lg font-semibold text-gray-900 dark:text-white">Espace Patient</span>
                        </div>
                    </div>

                    <!-- User info -->
                    <div class="p-4 border-b dark:border-gray-700">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center">
                                <span class="text-blue-700 dark:text-blue-300 font-semibold">
                                    {{ user?.name?.charAt(0).toUpperCase() }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                    {{ user?.name }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">
                                    {{ user?.email }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <nav class="flex-1 px-2 py-4 space-y-1">
                        <Link
                            v-for="item in navigation"
                            :key="item.name"
                            :href="item.href"
                            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors"
                            :class="isActive(item.href)
                                ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/50 dark:text-blue-300'
                                : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700'"
                        >
                            <component :is="item.icon" :size="20" />
                            {{ item.name }}
                        </Link>
                    </nav>

                    <!-- Bottom actions -->
                    <div class="p-4 border-t dark:border-gray-700 space-y-1">
                        <div class="flex items-center justify-center mb-3">
                            <LanguageSwitcher />
                        </div>
                        <Link
                            href="/settings/profile"
                            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700 transition-colors"
                        >
                            <Settings :size="20" />
                            Paramètres
                        </Link>
                        <Link
                            href="/logout"
                            method="post"
                            as="button"
                            class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20 transition-colors"
                        >
                            <LogOut :size="20" />
                            Déconnexion
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <div class="lg:pl-64 flex flex-col flex-1">
                <!-- Top bar (mobile) -->
                <div class="sticky top-0 z-10 lg:hidden flex h-16 items-center gap-4 bg-white dark:bg-gray-800 border-b dark:border-gray-700 px-4">
                    <button @click="sidebarOpen = true" class="text-gray-500 hover:text-gray-700 dark:text-gray-400">
                        <Menu :size="24" />
                    </button>
                    <h1 class="text-lg font-semibold text-gray-900 dark:text-white">Espace Patient</h1>
                    <div class="ml-auto flex items-center gap-2">
                        <LanguageSwitcher />
                        <button class="relative text-gray-500 hover:text-gray-700 dark:text-gray-400">
                            <Bell :size="24" />
                            <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full text-xs text-white flex items-center justify-center">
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
