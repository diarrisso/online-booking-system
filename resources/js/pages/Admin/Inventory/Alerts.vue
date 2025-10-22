<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { ArrowLeft, AlertTriangle, Package, Calendar, TrendingDown, Eye } from 'lucide-vue-next';

interface InventoryItem {
    id: number;
    name: string;
    category: string;
    sku: string;
    quantity: number;
    min_quantity: number;
    unit_price: number;
    expiry_date: string | null;
    status: 'low_stock' | 'out_of_stock' | 'expired' | 'expiring_soon';
    supplier?: {
        name: string;
    };
}

interface AlertStats {
    low_stock: number;
    out_of_stock: number;
    expired: number;
    expiring_soon: number;
}

interface Props {
    lowStockItems: InventoryItem[];
    outOfStockItems: InventoryItem[];
    expiredItems: InventoryItem[];
    expiringSoonItems: InventoryItem[];
    stats: AlertStats;
}

const props = defineProps<Props>();

const activeTab = ref<'low_stock' | 'out_of_stock' | 'expired' | 'expiring_soon'>('low_stock');

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR'
    }).format(amount);
};

const formatDate = (date: string | null) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('fr-FR');
};

const getDaysUntilExpiry = (expiryDate: string | null) => {
    if (!expiryDate) return null;
    const today = new Date();
    const expiry = new Date(expiryDate);
    const diff = Math.ceil((expiry.getTime() - today.getTime()) / (1000 * 60 * 60 * 24));
    return diff;
};
</script>

<template>
    <Head title="Alertes Inventaire" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Alertes Inventaire</h1>
                    <p class="text-muted-foreground">Gestion des alertes de stock et d'expiration</p>
                </div>
                <Link href="/admin/inventory">
                    <Button variant="outline">
                        <ArrowLeft class="mr-2 h-4 w-4" />
                        Retour à l'inventaire
                    </Button>
                </Link>
            </div>

            <!-- Alert Statistics -->
            <div class="grid gap-4 md:grid-cols-4">
                <Card
                    class="cursor-pointer transition-colors hover:bg-muted/50"
                    :class="{ 'border-amber-500 bg-amber-50 dark:border-amber-600 dark:bg-amber-950': activeTab === 'low_stock' }"
                    @click="activeTab = 'low_stock'"
                >
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Stock Faible</CardTitle>
                        <TrendingDown class="h-4 w-4 text-amber-500 dark:text-amber-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-amber-600 dark:text-amber-400">{{ stats.low_stock }}</div>
                        <p class="text-xs text-muted-foreground">articles à réapprovisionner</p>
                    </CardContent>
                </Card>

                <Card
                    class="cursor-pointer transition-colors hover:bg-muted/50"
                    :class="{ 'border-red-500 bg-red-50 dark:border-red-600 dark:bg-red-950': activeTab === 'out_of_stock' }"
                    @click="activeTab = 'out_of_stock'"
                >
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Rupture de Stock</CardTitle>
                        <AlertTriangle class="h-4 w-4 text-red-500 dark:text-red-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-red-600 dark:text-red-400">{{ stats.out_of_stock }}</div>
                        <p class="text-xs text-muted-foreground">articles en rupture</p>
                    </CardContent>
                </Card>

                <Card
                    class="cursor-pointer transition-colors hover:bg-muted/50"
                    :class="{ 'border-gray-500 bg-gray-50 dark:border-gray-600 dark:bg-gray-950': activeTab === 'expired' }"
                    @click="activeTab = 'expired'"
                >
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Articles Expirés</CardTitle>
                        <Package class="h-4 w-4 text-gray-500 dark:text-gray-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-gray-600 dark:text-gray-400">{{ stats.expired }}</div>
                        <p class="text-xs text-muted-foreground">articles à retirer</p>
                    </CardContent>
                </Card>

                <Card
                    class="cursor-pointer transition-colors hover:bg-muted/50"
                    :class="{ 'border-orange-500 bg-orange-50 dark:border-orange-600 dark:bg-orange-950': activeTab === 'expiring_soon' }"
                    @click="activeTab = 'expiring_soon'"
                >
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Expire Bientôt</CardTitle>
                        <Calendar class="h-4 w-4 text-orange-500 dark:text-orange-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-orange-600 dark:text-orange-400">{{ stats.expiring_soon }}</div>
                        <p class="text-xs text-muted-foreground">dans les 30 jours</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Low Stock Items -->
            <Card v-if="activeTab === 'low_stock'">
                <CardHeader>
                    <CardTitle>Articles en Stock Faible</CardTitle>
                    <CardDescription>Articles nécessitant un réapprovisionnement</CardDescription>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>SKU</TableHead>
                                <TableHead>Nom</TableHead>
                                <TableHead>Catégorie</TableHead>
                                <TableHead>Quantité</TableHead>
                                <TableHead>Fournisseur</TableHead>
                                <TableHead>Prix Unitaire</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="item in lowStockItems" :key="item.id">
                                <TableCell class="font-medium">{{ item.sku }}</TableCell>
                                <TableCell>{{ item.name }}</TableCell>
                                <TableCell>{{ item.category }}</TableCell>
                                <TableCell>
                                    <span class="text-amber-600 dark:text-amber-400 font-semibold">
                                        {{ item.quantity }} / {{ item.min_quantity }}
                                    </span>
                                </TableCell>
                                <TableCell>{{ item.supplier?.name || '-' }}</TableCell>
                                <TableCell>{{ formatCurrency(item.unit_price) }}</TableCell>
                                <TableCell class="text-right">
                                    <Link :href="`/admin/inventory/${item.id}`">
                                        <Button variant="ghost" size="sm">
                                            <Eye class="h-4 w-4" />
                                        </Button>
                                    </Link>
                                </TableCell>
                            </TableRow>
                            <TableRow v-if="lowStockItems.length === 0">
                                <TableCell colspan="7" class="text-center text-muted-foreground py-8">
                                    Aucun article en stock faible
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

            <!-- Out of Stock Items -->
            <Card v-if="activeTab === 'out_of_stock'">
                <CardHeader>
                    <CardTitle>Articles en Rupture de Stock</CardTitle>
                    <CardDescription>Articles actuellement indisponibles</CardDescription>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>SKU</TableHead>
                                <TableHead>Nom</TableHead>
                                <TableHead>Catégorie</TableHead>
                                <TableHead>Fournisseur</TableHead>
                                <TableHead>Prix Unitaire</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="item in outOfStockItems" :key="item.id">
                                <TableCell class="font-medium">{{ item.sku }}</TableCell>
                                <TableCell>{{ item.name }}</TableCell>
                                <TableCell>{{ item.category }}</TableCell>
                                <TableCell>{{ item.supplier?.name || '-' }}</TableCell>
                                <TableCell>{{ formatCurrency(item.unit_price) }}</TableCell>
                                <TableCell class="text-right">
                                    <Link :href="`/admin/inventory/${item.id}`">
                                        <Button variant="ghost" size="sm">
                                            <Eye class="h-4 w-4" />
                                        </Button>
                                    </Link>
                                </TableCell>
                            </TableRow>
                            <TableRow v-if="outOfStockItems.length === 0">
                                <TableCell colspan="6" class="text-center text-muted-foreground py-8">
                                    Aucun article en rupture de stock
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

            <!-- Expired Items -->
            <Card v-if="activeTab === 'expired'">
                <CardHeader>
                    <CardTitle>Articles Expirés</CardTitle>
                    <CardDescription>Articles à retirer de l'inventaire</CardDescription>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>SKU</TableHead>
                                <TableHead>Nom</TableHead>
                                <TableHead>Catégorie</TableHead>
                                <TableHead>Quantité</TableHead>
                                <TableHead>Date d'expiration</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="item in expiredItems" :key="item.id">
                                <TableCell class="font-medium">{{ item.sku }}</TableCell>
                                <TableCell>{{ item.name }}</TableCell>
                                <TableCell>{{ item.category }}</TableCell>
                                <TableCell>{{ item.quantity }}</TableCell>
                                <TableCell class="text-red-600 dark:text-red-400">{{ formatDate(item.expiry_date) }}</TableCell>
                                <TableCell class="text-right">
                                    <Link :href="`/admin/inventory/${item.id}`">
                                        <Button variant="ghost" size="sm">
                                            <Eye class="h-4 w-4" />
                                        </Button>
                                    </Link>
                                </TableCell>
                            </TableRow>
                            <TableRow v-if="expiredItems.length === 0">
                                <TableCell colspan="6" class="text-center text-muted-foreground py-8">
                                    Aucun article expiré
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

            <!-- Expiring Soon Items -->
            <Card v-if="activeTab === 'expiring_soon'">
                <CardHeader>
                    <CardTitle>Articles Expirant Bientôt</CardTitle>
                    <CardDescription>Articles expirant dans les 30 prochains jours</CardDescription>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>SKU</TableHead>
                                <TableHead>Nom</TableHead>
                                <TableHead>Catégorie</TableHead>
                                <TableHead>Quantité</TableHead>
                                <TableHead>Date d'expiration</TableHead>
                                <TableHead>Jours restants</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="item in expiringSoonItems" :key="item.id">
                                <TableCell class="font-medium">{{ item.sku }}</TableCell>
                                <TableCell>{{ item.name }}</TableCell>
                                <TableCell>{{ item.category }}</TableCell>
                                <TableCell>{{ item.quantity }}</TableCell>
                                <TableCell class="text-orange-600 dark:text-orange-400">{{ formatDate(item.expiry_date) }}</TableCell>
                                <TableCell>
                                    <Badge class="bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200">
                                        {{ getDaysUntilExpiry(item.expiry_date) }} jours
                                    </Badge>
                                </TableCell>
                                <TableCell class="text-right">
                                    <Link :href="`/admin/inventory/${item.id}`">
                                        <Button variant="ghost" size="sm">
                                            <Eye class="h-4 w-4" />
                                        </Button>
                                    </Link>
                                </TableCell>
                            </TableRow>
                            <TableRow v-if="expiringSoonItems.length === 0">
                                <TableCell colspan="7" class="text-center text-muted-foreground py-8">
                                    Aucun article expirant bientôt
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
