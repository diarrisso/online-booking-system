<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowLeft, Edit, Mail, MapPin, Package, Phone, Trash2, User } from 'lucide-vue-next';
import { ref } from 'vue';

interface InventoryItem {
    id: number;
    name: string;
    category: string;
    sku: string;
    quantity: number;
    unit_price: number;
    status: string;
}

interface Supplier {
    id: number;
    name: string;
    email: string;
    phone: string;
    address: string | null;
    contact_person: string | null;
    notes: string | null;
    is_active: boolean;
    items_count: number;
    created_at: string;
    updated_at: string;
}

interface Props {
    supplier: Supplier;
    items: InventoryItem[];
}

const props = defineProps<Props>();

const deleteDialog = ref(false);

const confirmDelete = () => {
    router.delete(`/admin/suppliers/${props.supplier.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            router.visit('/admin/suppliers');
        },
    });
};

const toggleStatus = () => {
    router.post(
        `/admin/suppliers/${props.supplier.id}/toggle`,
        {},
        {
            preserveScroll: true,
        },
    );
};

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR',
    }).format(amount);
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const getStatusBadge = (status: string) => {
    const variants: Record<string, { class: string; label: string }> = {
        in_stock: { class: 'bg-green-100 text-green-800', label: 'En stock' },
        low_stock: { class: 'bg-amber-100 text-amber-800', label: 'Stock faible' },
        out_of_stock: { class: 'bg-red-100 text-red-800', label: 'Rupture' },
    };
    return variants[status] || variants.in_stock;
};
</script>

<template>
    <Head :title="`${supplier.name} - Fournisseurs`" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-3xl font-bold tracking-tight">{{ supplier.name }}</h1>
                        <Badge
                            :class="
                                supplier.is_active
                                    ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400'
                                    : 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300'
                            "
                        >
                            {{ supplier.is_active ? 'Actif' : 'Inactif' }}
                        </Badge>
                    </div>
                    <p class="text-muted-foreground">Détails du fournisseur</p>
                </div>
                <div class="flex gap-2">
                    <Link href="/admin/suppliers">
                        <Button variant="outline">
                            <ArrowLeft class="mr-2 h-4 w-4" />
                            Retour
                        </Button>
                    </Link>
                    <Button variant="outline" @click="toggleStatus">
                        {{ supplier.is_active ? 'Désactiver' : 'Activer' }}
                    </Button>
                    <Link :href="`/admin/suppliers/${supplier.id}/edit`">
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

            <!-- Quick Stats -->
            <div class="grid gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Articles fournis</CardTitle>
                        <Package class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ supplier.items_count }}</div>
                        <p class="text-xs text-muted-foreground">articles au catalogue</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Statut</CardTitle>
                        <Package class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <Badge
                            :class="
                                supplier.is_active
                                    ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400'
                                    : 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300'
                            "
                        >
                            {{ supplier.is_active ? 'Actif' : 'Inactif' }}
                        </Badge>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Membre depuis</CardTitle>
                        <Package class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-sm font-medium">{{ formatDate(supplier.created_at) }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Dernière mise à jour</CardTitle>
                        <Package class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-sm font-medium">{{ formatDate(supplier.updated_at) }}</div>
                    </CardContent>
                </Card>
            </div>

            <!-- Contact Information -->
            <Card>
                <CardHeader>
                    <CardTitle>Informations de contact</CardTitle>
                    <CardDescription>Coordonnées du fournisseur</CardDescription>
                </CardHeader>
                <CardContent class="grid gap-4">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="flex items-start gap-3">
                            <Mail class="mt-0.5 h-5 w-5 text-muted-foreground" />
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Email</p>
                                <a :href="`mailto:${supplier.email}`" class="text-sm font-semibold text-blue-600 hover:underline">
                                    {{ supplier.email }}
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <Phone class="mt-0.5 h-5 w-5 text-muted-foreground" />
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Téléphone</p>
                                <a :href="`tel:${supplier.phone}`" class="text-sm font-semibold text-blue-600 hover:underline">
                                    {{ supplier.phone }}
                                </a>
                            </div>
                        </div>

                        <div v-if="supplier.contact_person" class="flex items-start gap-3">
                            <User class="mt-0.5 h-5 w-5 text-muted-foreground" />
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Personne de contact</p>
                                <p class="text-sm font-semibold">{{ supplier.contact_person }}</p>
                            </div>
                        </div>

                        <div v-if="supplier.address" class="flex items-start gap-3">
                            <MapPin class="mt-0.5 h-5 w-5 text-muted-foreground" />
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Adresse</p>
                                <p class="text-sm font-semibold">{{ supplier.address }}</p>
                            </div>
                        </div>
                    </div>

                    <div v-if="supplier.notes" class="border-t pt-4">
                        <p class="mb-2 text-sm font-medium text-muted-foreground">Notes</p>
                        <p class="text-sm">{{ supplier.notes }}</p>
                    </div>
                </CardContent>
            </Card>

            <!-- Supplier Items -->
            <Card>
                <CardHeader>
                    <CardTitle>Articles fournis ({{ items.length }})</CardTitle>
                    <CardDescription>Liste des articles fournis par ce fournisseur</CardDescription>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>SKU</TableHead>
                                <TableHead>Nom</TableHead>
                                <TableHead>Catégorie</TableHead>
                                <TableHead>Quantité</TableHead>
                                <TableHead>Prix Unitaire</TableHead>
                                <TableHead>Statut</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="item in items" :key="item.id">
                                <TableCell class="font-medium">{{ item.sku }}</TableCell>
                                <TableCell>{{ item.name }}</TableCell>
                                <TableCell>{{ item.category }}</TableCell>
                                <TableCell>{{ item.quantity }}</TableCell>
                                <TableCell>{{ formatCurrency(item.unit_price) }}</TableCell>
                                <TableCell>
                                    <Badge :class="getStatusBadge(item.status).class">
                                        {{ getStatusBadge(item.status).label }}
                                    </Badge>
                                </TableCell>
                                <TableCell class="text-right">
                                    <Link :href="`/admin/inventory/${item.id}`">
                                        <Button variant="ghost" size="sm"> Voir </Button>
                                    </Link>
                                </TableCell>
                            </TableRow>
                            <TableRow v-if="items.length === 0">
                                <TableCell colspan="7" class="py-8 text-center text-muted-foreground">
                                    Aucun article fourni par ce fournisseur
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
                    <DialogDescription> Êtes-vous sûr de vouloir supprimer "{{ supplier.name }}" ? Cette action est irréversible. </DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <Button variant="outline" @click="deleteDialog = false">Annuler</Button>
                    <Button variant="destructive" @click="confirmDelete">Supprimer</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
