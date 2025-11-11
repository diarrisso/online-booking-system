<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { useI18n } from '@/composables/features/useI18n';
import { Head } from '@inertiajs/vue3';
import { CloudOff, RefreshCw, Wifi, WifiOff } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';

const { t } = useI18n();

const isOnline = ref(navigator.onLine);
const retrying = ref(false);

const updateOnlineStatus = () => {
    isOnline.value = navigator.onLine;
};

const retry = () => {
    retrying.value = true;
    setTimeout(() => {
        if (navigator.onLine) {
            window.location.reload();
        } else {
            retrying.value = false;
        }
    }, 1000);
};

onMounted(() => {
    window.addEventListener('online', updateOnlineStatus);
    window.addEventListener('offline', updateOnlineStatus);

    // Vérifier automatiquement la connexion toutes les 5 secondes
    const interval = setInterval(() => {
        if (navigator.onLine && !retrying.value) {
            window.location.reload();
        }
    }, 5000);

    // Cleanup
    return () => {
        window.removeEventListener('online', updateOnlineStatus);
        window.removeEventListener('offline', updateOnlineStatus);
        clearInterval(interval);
    };
});
</script>

<template>
    <Head title="Mode Hors Ligne" />

    <div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-gray-50 to-gray-100 p-4 dark:from-gray-900 dark:to-gray-950">
        <Card class="w-full max-w-lg shadow-2xl">
            <CardHeader class="text-center">
                <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900">
                    <WifiOff v-if="!isOnline" class="h-10 w-10 text-orange-600 dark:text-orange-400" />
                    <Wifi v-else class="h-10 w-10 text-green-600 dark:text-green-400" />
                </div>

                <CardTitle class="text-2xl font-bold">
                    {{ isOnline ? t('ui.offline.reconnected_title') : t('ui.offline.title') }}
                </CardTitle>

                <CardDescription class="text-base">
                    {{ isOnline ? t('ui.offline.reconnected_subtitle') : t('ui.offline.subtitle') }}
                </CardDescription>
            </CardHeader>

            <CardContent class="space-y-6">
                <!-- Status -->
                <div
                    class="flex items-center justify-center gap-3 rounded-lg border p-4"
                    :class="
                        isOnline
                            ? 'border-green-200 bg-green-50 dark:border-green-800 dark:bg-green-950'
                            : 'border-orange-200 bg-orange-50 dark:border-orange-800 dark:bg-orange-950'
                    "
                >
                    <CloudOff v-if="!isOnline" class="h-5 w-5 text-orange-600 dark:text-orange-400" />
                    <Wifi v-else class="h-5 w-5 text-green-600 dark:text-green-400" />
                    <p class="font-medium" :class="isOnline ? 'text-green-900 dark:text-green-100' : 'text-orange-900 dark:text-orange-100'">
                        {{ isOnline ? t('ui.offline.status_online') : t('ui.offline.status_offline') }}
                    </p>
                </div>

                <!-- Info -->
                <div class="space-y-3 rounded-lg bg-blue-50 p-4 dark:bg-blue-950">
                    <p class="text-sm font-medium text-blue-900 dark:text-blue-100">
                        {{ t('ui.offline.info_title') }}
                    </p>
                    <ul class="space-y-2 text-sm text-blue-800 dark:text-blue-200">
                        <li class="flex items-start gap-2">
                            <span class="mt-0.5 block h-1.5 w-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                            {{ t('ui.offline.info_cache') }}
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-0.5 block h-1.5 w-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                            {{ t('ui.offline.info_sync') }}
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-0.5 block h-1.5 w-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                            {{ t('ui.offline.info_reconnect') }}
                        </li>
                    </ul>
                </div>

                <!-- Actions -->
                <div class="space-y-3">
                    <Button @click="retry" :disabled="retrying" class="w-full" size="lg" :variant="isOnline ? 'default' : 'outline'">
                        <RefreshCw class="mr-2 h-5 w-5" :class="{ 'animate-spin': retrying }" />
                        {{ retrying ? t('ui.offline.reconnecting') : t('ui.offline.retry') }}
                    </Button>

                    <Button @click="() => window.history.back()" variant="ghost" class="w-full" size="lg">
                        {{ t('ui.actions.go_back') }}
                    </Button>
                </div>

                <!-- Tips -->
                <div class="rounded-lg border-l-4 border-amber-500 bg-amber-50 p-3 dark:bg-amber-950">
                    <p class="text-xs font-medium text-amber-900 dark:text-amber-100">
                        {{ t('ui.offline.tip_title') }}
                    </p>
                    <p class="mt-1 text-xs text-amber-800 dark:text-amber-200">
                        {{ t('ui.offline.tip_description') }}
                    </p>
                </div>
            </CardContent>
        </Card>
    </div>
</template>
