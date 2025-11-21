<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { AlertTriangle, Archive, Edit, Eye, Package, Plus, Search, TrendingDown } from 'lucide-vue-next';
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

interface InventoryItem {
    id: number;
    name: string;
    category: string;
    quantity: number;
    min_quantity: number;
    max_quantity: number;
    reorder_point: number;
    unit_cost: number;
    expiry_date: string;
    is_low_stock: boolean;
    is_expired: boolean;
    is_expiring_soon: boolean;
    storage_location: string;
    created_at: string;
}

interface Props {
    items: {
        data: InventoryItem[];
        current_page: number;
        last_page: number;
        total: number;
    };
    stats: {
        total_items: number;
        low_stock_count: number;
        expired_count: number;
        expiring_soon_count: number;
        total_value: number;
    };
}

const props = defineProps<Props>();

const searchQuery = ref('');
const selectedCategory = ref('all');

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR',
    }).format(amount);
};

const formatDate = (date: string) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const getCategoryLabel = (category: string) => {
    return t(`ui.inventory.categories.${category}`);
};

const getStockLevel = (item: InventoryItem) => {
    const percentage = (item.quantity / item.max_quantity) * 100;
    if (percentage <= 20) return { label: t('ui.inventory.stock_levels.critical'), color: 'bg-red-500 dark:bg-red-600' };
    if (percentage <= 40) return { label: t('ui.inventory.stock_levels.low'), color: 'bg-amber-500 dark:bg-amber-600' };
    if (percentage <= 70) return { label: t('ui.inventory.stock_levels.medium'), color: 'bg-yellow-500 dark:bg-yellow-600' };
    return { label: t('ui.inventory.stock_levels.good'), color: 'bg-green-500 dark:bg-green-600' };
};

const search = () => {
    router.get(
        route('admin.inventory.index'),
        {
            search: searchQuery.value,
            category: selectedCategory.value !== 'all' ? selectedCategory.value : undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const viewItem = (itemId: number) => {
    router.visit(route('video-conferences.join', conferenceId));
};

const editItem = (itemId: number) => {
    router.visit(route('video-conferences.join', conferenceId));
};
</script>

<template>
    <Head :title="t('ui.inventory.title')" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.inventory.title') }}</h1>
                    <p class="text-muted-foreground">{{ t('ui.inventory.description') }}</p>
                </div>
                <Button @click="router.visit(route('admin.inventory.create'))">
                    <Plus class="mr-2 h-4 w-4" />
                    {{ t('ui.inventory.add_item') }}
                </Button>
            </div>

            <!-- Statistics Cards -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.inventory.stats.total_items') }}</CardTitle>
                        <Package class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_items }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('ui.inventory.stats.items_in_stock') }}</p>
                    </CardContent>
                </Card>

                <Card class="border-amber-500 dark:border-amber-600">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.inventory.stats.low_stock') }}</CardTitle>
                        <TrendingDown class="h-4 w-4 text-amber-500 dark:text-amber-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-amber-600 dark:text-amber-400">{{ stats.low_stock_count }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('ui.inventory.stats.to_reorder') }}</p>
                    </CardContent>
                </Card>

                <Card class="border-red-500 dark:border-red-600">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.inventory.stats.expired_items') }}</CardTitle>
                        <AlertTriangle class="h-4 w-4 text-red-500 dark:text-red-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-red-600 dark:text-red-400">{{ stats.expired_count }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('ui.inventory.stats.to_remove') }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.inventory.stats.total_value') }}</CardTitle>
                        <Archive class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatCurrency(stats.total_value) }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('ui.inventory.stats.inventory_value') }}</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Search and Filters -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.inventory.search_filters') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="flex gap-4">
                        <div class="flex-1">
                            <div class="relative">
                                <Search class="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
                                <Input
                                    v-model="searchQuery"
                                    :placeholder="t('ui.inventory.search_placeholder')"
                                    class="border-gray-300 bg-white pl-8 text-gray-900 placeholder:text-gray-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                                    @keyup.enter="search"
                                />
                            </div>
                        </div>
                        <select v-model="selectedCategory" class="rounded-md border px-3 py-2" @change="search">
                            <option value="all">{{ t('ui.inventory.all_categories') }}</option>
                            <option value="medication">{{ t('ui.inventory.categories.medication') }}</option>
                            <option value="consumable">{{ t('ui.inventory.categories.consumable') }}</option>
                            <option value="equipment">{{ t('ui.inventory.categories.equipment') }}</option>
                            <option value="vaccine">{{ t('ui.inventory.categories.vaccine') }}</option>
                        </select>
                        <Button @click="search">
                            <Search class="mr-2 h-4 w-4" />
                            {{ t('ui.common.search') }}
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Inventory List -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.inventory.items_list') }}</CardTitle>
                    <CardDescription> {{ t('ui.inventory.items_count', { count: items.total }) }} </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div
                            v-for="item in items.data"
                            :key="item.id"
                            :class="[
                                'flex items-center justify-between rounded-lg border p-4 transition-colors',
                                item.is_expired
                                    ? 'border-red-500 bg-red-50 dark:border-red-600 dark:bg-red-950'
                                    : item.is_low_stock
                                      ? 'border-amber-500 bg-amber-50 dark:border-amber-600 dark:bg-amber-950'
                                      : 'hover:bg-accent',
                            ]"
                        >
                            <div class="flex-1 space-y-1">
                                <div class="flex items-center gap-2">
                                    <Package class="h-5 w-5 text-blue-500 dark:text-blue-400" />
                                    <p class="text-sm font-medium leading-none">
                                        {{ item.name }}
                                    </p>
                                    <span class="rounded bg-gray-100 px-2 py-1 text-xs dark:bg-gray-800">
                                        {{ getCategoryLabel(item.category) }}
                                    </span>
                                    <AlertTriangle v-if="item.is_expired" class="h-4 w-4 text-red-500 dark:text-red-400" />
                                    <TrendingDown v-else-if="item.is_low_stock" class="h-4 w-4 text-amber-500 dark:text-amber-400" />
                                </div>
                                <div class="flex gap-4 text-sm text-muted-foreground">
                                    <span>
                                        <span class="font-medium">{{ t('ui.inventory.fields.quantity') }}:</span>
                                        <span :class="item.is_low_stock ? 'font-bold text-amber-600 dark:text-amber-400' : ''">
                                            {{ item.quantity }}
                                        </span>
                                        / {{ item.max_quantity }}
                                    </span>
                                    <span
                                        ><span class="font-medium">{{ t('ui.inventory.fields.min') }}:</span> {{ item.min_quantity }}</span
                                    >
                                    <span
                                        ><span class="font-medium">{{ t('ui.inventory.fields.threshold') }}:</span> {{ item.reorder_point }}</span
                                    >
                                    <span
                                        ><span class="font-medium">{{ t('ui.inventory.fields.unit_price') }}:</span>
                                        {{ formatCurrency(item.unit_cost) }}</span
                                    >
                                    <span :class="item.is_expired ? 'font-bold text-red-600 dark:text-red-400' : ''">
                                        <span class="font-medium">{{ t('ui.inventory.fields.expiration') }}:</span> {{ formatDate(item.expiry_date) }}
                                    </span>
                                </div>
                                <div class="mt-2 flex items-center gap-2">
                                    <div class="h-2 flex-1 rounded-full bg-gray-200 dark:bg-gray-700">
                                        <div
                                            :class="['h-2 rounded-full transition-all', getStockLevel(item).color]"
                                            :style="{ width: `${(item.quantity / item.max_quantity) * 100}%` }"
                                        ></div>
                                    </div>
                                    <span class="text-xs font-medium">
                                        {{ getStockLevel(item).label }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <Button variant="outline" size="sm" @click="viewItem(item.id)">
                                    <Eye class="h-4 w-4" />
                                </Button>
                                <Button variant="outline" size="sm" @click="editItem(item.id)">
                                    <Edit class="h-4 w-4" />
                                </Button>
                            </div>
                        </div>

                        <div v-if="items.data.length === 0" class="py-12 text-center">
                            <Package class="mx-auto h-12 w-12 text-muted-foreground" />
                            <h3 class="mt-4 text-lg font-semibold">{{ t('ui.inventory.no_items_found') }}</h3>
                            <p class="mt-2 text-sm text-muted-foreground">{{ t('ui.inventory.add_first_item') }}</p>
                            <Button class="mt-4" @click="router.visit(route('admin.inventory.create'))">
                                <Plus class="mr-2 h-4 w-4" />
                                {{ t('ui.inventory.add_item') }}
                            </Button>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="items.last_page > 1" class="mt-6 flex items-center justify-between">
                        <div class="text-sm text-muted-foreground">
                            {{ t('ui.common.page_of', { current: items.current_page, total: items.last_page }) }}
                        </div>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="items.current_page === 1"
                                @click="router.visit(route('admin.inventory.index', { page: items.current_page - 1 }))"
                            >
                                {{ t('ui.common.previous') }}
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="items.current_page === items.last_page"
                                @click="router.visit(route('admin.inventory.index', { page: items.current_page + 1 }))"
                            >
                                {{ t('ui.common.next') }}
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
