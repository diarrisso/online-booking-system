<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { useI18n } from '@/composables/features/useI18n';
import { useOffline } from '@/composables/features/useOffline';
import { useOnlineStatus } from '@/composables/features/useOnlineStatus';
import { CloudOff, RefreshCw, Trash2, Wifi, WifiOff } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const { t } = useI18n();
const { isOnline, isOffline, formatTimeSinceLastChange } = useOnlineStatus();
const { pendingActions, formatCacheSize, isSyncing, syncActions, clearQueue, clearAllCache, lastSyncTime } = useOffline();

const showDialog = ref(false);

const statusColor = computed(() => (isOnline.value ? 'bg-green-500' : 'bg-orange-500'));
const statusText = computed(() => (isOnline.value ? t('ui.offline.status_online') : t('ui.offline.status_offline')));

const handleSync = async () => {
    const result = await syncActions();

    if (result.success > 0) {
        console.log(`✅ ${result.success} actions synchronisées`);
    }
    if (result.failed > 0) {
        console.log(`❌ ${result.failed} actions échouées`);
    }
};

const handleClearCache = async () => {
    if (confirm(t('ui.offline.clear_cache') + ' ?')) {
        await clearAllCache();
    }
};

const handleClearQueue = () => {
    if (confirm('Vider la queue des actions offline ?')) {
        clearQueue();
    }
};
</script>

<template>
    <div class="relative">
        <!-- Indicateur Badge -->
        <button
            @click="showDialog = true"
            class="flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-medium transition-all hover:opacity-80"
            :class="
                isOnline
                    ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
                    : 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200'
            "
        >
            <span class="relative flex h-2 w-2">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full opacity-75" :class="statusColor"></span>
                <span class="relative inline-flex h-2 w-2 rounded-full" :class="statusColor"></span>
            </span>

            <span>{{ statusText }}</span>

            <Badge v-if="pendingActions.length > 0" variant="destructive" class="ml-1 h-5 min-w-5 px-1.5">
                {{ pendingActions.length }}
            </Badge>
        </button>

        <!-- Dialog Détails -->
        <Dialog v-model:open="showDialog">
            <DialogContent class="sm:max-w-[500px]">
                <DialogHeader>
                    <DialogTitle class="flex items-center gap-2">
                        <Wifi v-if="isOnline" class="h-5 w-5 text-green-600 dark:text-green-400" />
                        <WifiOff v-else class="h-5 w-5 text-orange-600 dark:text-orange-400" />
                        {{ t('ui.offline.title') }}
                    </DialogTitle>
                    <DialogDescription>
                        {{ isOnline ? t('ui.offline.reconnected_subtitle') : t('ui.offline.subtitle') }}
                    </DialogDescription>
                </DialogHeader>

                <div class="space-y-4">
                    <!-- Statut -->
                    <Card>
                        <CardHeader class="pb-3">
                            <CardTitle class="text-sm">Connexion</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-muted-foreground">Statut</span>
                                <div class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full" :class="statusColor"></span>
                                    <span class="font-medium">{{ statusText }}</span>
                                </div>
                            </div>
                            <div v-if="!isOnline" class="mt-2 flex items-center justify-between">
                                <span class="text-sm text-muted-foreground">Hors ligne depuis</span>
                                <span class="font-medium">{{ formatTimeSinceLastChange() }}</span>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Actions en attente -->
                    <Card v-if="pendingActions.length > 0">
                        <CardHeader class="pb-3">
                            <div class="flex items-center justify-between">
                                <CardTitle class="text-sm">{{ t('ui.offline.sync_pending', { count: pendingActions.length }) }}</CardTitle>
                                <Button @click="handleClearQueue" size="sm" variant="ghost" class="h-7">
                                    <Trash2 class="h-3 w-3" />
                                </Button>
                            </div>
                            <CardDescription>{{ t('ui.offline.info_sync') }}</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div class="space-y-2">
                                <div
                                    v-for="action in pendingActions.slice(0, 5)"
                                    :key="action.id"
                                    class="flex items-center gap-2 rounded-md border p-2 text-xs"
                                >
                                    <CloudOff class="h-3 w-3 text-orange-500" />
                                    <span class="flex-1 truncate">{{ action.type }} {{ action.url }}</span>
                                    <span class="text-muted-foreground">{{ new Date(action.timestamp).toLocaleTimeString() }}</span>
                                </div>
                                <p v-if="pendingActions.length > 5" class="text-center text-xs text-muted-foreground">
                                    +{{ pendingActions.length - 5 }} autres...
                                </p>
                            </div>

                            <Button @click="handleSync" :disabled="!isOnline || isSyncing" class="mt-3 w-full" size="sm">
                                <RefreshCw class="mr-2 h-3 w-3" :class="{ 'animate-spin': isSyncing }" />
                                {{ isSyncing ? t('ui.offline.reconnecting') : t('ui.offline.retry') }}
                            </Button>
                        </CardContent>
                    </Card>

                    <!-- Cache -->
                    <Card>
                        <CardHeader class="pb-3">
                            <CardTitle class="text-sm">Cache</CardTitle>
                            <CardDescription>{{ t('ui.offline.cache_size', { size: formatCacheSize }) }}</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <Button @click="handleClearCache" variant="outline" size="sm" class="w-full">
                                <Trash2 class="mr-2 h-3 w-3" />
                                {{ t('ui.offline.clear_cache') }}
                            </Button>
                        </CardContent>
                    </Card>

                    <!-- Dernière synchronisation -->
                    <div v-if="lastSyncTime" class="flex items-center justify-between text-xs text-muted-foreground">
                        <span>{{ t('ui.offline.sync_complete') }}</span>
                        <span>{{ lastSyncTime.toLocaleTimeString() }}</span>
                    </div>
                </div>
            </DialogContent>
        </Dialog>
    </div>
</template>
