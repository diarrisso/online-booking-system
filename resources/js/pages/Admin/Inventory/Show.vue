<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { ArrowLeft, Edit, Trash2, Package, TrendingUp, TrendingDown, Calendar } from 'lucide-vue-next';

interface Transaction {
    id: number;
    type: 'in' | 'out' | 'adjustment';
    quantity: number;
    reason: string;
    created_at: string;
    user?: {
        name: string;
    };
}

interface InventoryItem {
    id: number;
    name: string;
    category: string;
    sku: string;
    description: string | null;
    quantity: number;
    min_quantity: number;
    unit_price: number;
    supplier?: {
        id: number;
        name: string;
        email: string;
        phone: string;
    };
    expiry_date: string | null;
    location: string | null;
    status: 'in_stock' | 'low_stock' | 'out_of_stock' | 'expired';
    created_at: string;
    updated_at: string;
}

interface Props {
    item: InventoryItem;
    transactions: Transaction[];
}

const props = defineProps<Props>();

const deleteDialog = ref(false);

const confirmDelete = () => {
    router.delete(`/admin/inventory/${props.item.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            router.visit('/admin/inventory');
        },
    });
};

const getStatusBadge = (status: string) => {
    const variants: Record<string, { class: string; label: string }> = {
        in_stock: { class: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200', label: 'En stock' },
        low_stock: { class: 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200', label: 'Stock faible' },
        out_of_stock: { class: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200', label: 'Rupture' },
        expired: { class: 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200', label: 'Expiré' },
    };
    return variants[status] || variants.in_stock;
};

const getTransactionIcon = (type: string) => {
    if (type === 'in') return TrendingUp;
    if (type === 'out') return TrendingDown;
    return Package;
};

const getTransactionClass = (type: string) => {
    if (type === 'in') return 'text-green-600 dark:text-green-400';
    if (type === 'out') return 'text-red-600 dark:text-red-400';
    return 'text-blue-600 dark:text-blue-400';
};

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR'
    }).format(amount);
};

const formatDate = (date: string | null) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const totalValue = ref(props.item.quantity * props.item.unit_price);
</script>

<template>
    <Head :title="`${item.name} - Inventaire`" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ item.name }}</h1>
                    <p class="text-muted-foreground">SKU: {{ item.sku }}</p>
                </div>
                <div class="flex gap-2">
                    <Link href="/admin/inventory">
                        <Button variant="outline">
                            <ArrowLeft class="mr-2 h-4 w-4" />
                            Retour
                        </Button>
                    </Link>
                    <Link :href="`/admin/inventory/${item.id}/edit`">
                        <Button variant="default">
                            <Edit class="mr-2 h-4 w-4" />
                            Modifier
                        </Button>
                    </Link>
                    <Button variant="destructive" @click="deleteDialog = true">
                        <Trash2 class="mr-2 h-4 w-4" />
                        Supprimer
                    </Button>
                </div>
            </div>

            <!-- Status & Quick Stats -->
            <div class="grid gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Statut</CardTitle>
                        <Package class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <Badge :class="getStatusBadge(item.status).class">
                            {{ getStatusBadge(item.status).label }}
                        </Badge>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Quantité</CardTitle>
                        <Package class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ item.quantity }}</div>
                        <p class="text-xs text-muted-foreground">Min: {{ item.min_quantity }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Prix Unitaire</CardTitle>
                        <Package class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatCurrency(item.unit_price) }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Valeur Totale</CardTitle>
                        <Package class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatCurrency(totalValue) }}</div>
                    </CardContent>
                </Card>
            </div>

            <!-- Details -->
            <div class="grid gap-6 md:grid-cols-2">
                <!-- Item Details -->
                <Card>
                    <CardHeader>
                        <CardTitle>Détails de l'article</CardTitle>
                        <CardDescription>Informations complètes</CardDescription>
                    </CardHeader>
                    <CardContent class="grid gap-3">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Catégorie</p>
                                <p class="text-sm font-semibold">{{ item.category }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Emplacement</p>
                                <p class="text-sm font-semibold">{{ item.location || '-' }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Date d'expiration</p>
                                <p class="text-sm font-semibold">{{ formatDate(item.expiry_date) }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Créé le</p>
                                <p class="text-sm font-semibold">{{ formatDate(item.created_at) }}</p>
                            </div>
                        </div>

                        <div v-if="item.description">
                            <p class="text-sm font-medium text-muted-foreground">Description</p>
                            <p class="text-sm">{{ item.description }}</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Supplier Details -->
                <Card>
                    <CardHeader>
                        <CardTitle>Informations Fournisseur</CardTitle>
                        <CardDescription>Détails du fournisseur</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div v-if="item.supplier" class="grid gap-3">
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Nom</p>
                                <Link :href="`/admin/suppliers/${item.supplier.id}`" class="text-sm font-semibold text-blue-600 dark:text-blue-400 hover:underline">
                                    {{ item.supplier.name }}
                                </Link>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Email</p>
                                <p class="text-sm">{{ item.supplier.email }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Téléphone</p>
                                <p class="text-sm">{{ item.supplier.phone }}</p>
                            </div>
                        </div>
                        <div v-else class="text-sm text-muted-foreground">
                            Aucun fournisseur associé
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Transaction History -->
            <Card>
                <CardHeader>
                    <CardTitle>Historique des transactions</CardTitle>
                    <CardDescription>Mouvements de stock pour cet article</CardDescription>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Type</TableHead>
                                <TableHead>Quantité</TableHead>
                                <TableHead>Raison</TableHead>
                                <TableHead>Utilisateur</TableHead>
                                <TableHead>Date</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="transaction in transactions" :key="transaction.id">
                                <TableCell>
                                    <div class="flex items-center gap-2">
                                        <component
                                            :is="getTransactionIcon(transaction.type)"
                                            class="h-4 w-4"
                                            :class="getTransactionClass(transaction.type)"
                                        />
                                        <span class="capitalize">{{ transaction.type === 'in' ? 'Entrée' : transaction.type === 'out' ? 'Sortie' : 'Ajustement' }}</span>
                                    </div>
                                </TableCell>
                                <TableCell :class="getTransactionClass(transaction.type)">
                                    {{ transaction.type === 'out' ? '-' : '+' }}{{ transaction.quantity }}
                                </TableCell>
                                <TableCell>{{ transaction.reason }}</TableCell>
                                <TableCell>{{ transaction.user?.name || '-' }}</TableCell>
                                <TableCell>{{ formatDate(transaction.created_at) }}</TableCell>
                            </TableRow>
                            <TableRow v-if="transactions.length === 0">
                                <TableCell colspan="5" class="text-center text-muted-foreground py-8">
                                    Aucune transaction enregistrée
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>
        </div>

        <!-- Delete Dialog -->
        <Dialog v-model:open="deleteDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Confirmer la suppression</DialogTitle>
                    <DialogDescription>
                        Êtes-vous sûr de vouloir supprimer "{{ item.name }}" ? Cette action est irréversible.
                    </DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <Button variant="outline" @click="deleteDialog = false">Annuler</Button>
                    <Button variant="destructive" @click="confirmDelete">Supprimer</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
