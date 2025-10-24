<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Building2, Edit, Eye, Plus, Search, ToggleLeft, ToggleRight, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';

interface Supplier {
    id: number;
    name: string;
    email: string;
    phone: string;
    address: string | null;
    contact_person: string | null;
    is_active: boolean;
    items_count: number;
    created_at: string;
}

interface Stats {
    total_suppliers: number;
    active_suppliers: number;
    inactive_suppliers: number;
}

interface Props {
    suppliers: {
        data: Supplier[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    stats: Stats;
    filters: {
        search: string;
    };
}

const props = defineProps<Props>();

const searchQuery = ref(props.filters.search || '');
const deleteDialog = ref(false);
const supplierToDelete = ref<number | null>(null);

const applyFilters = () => {
    router.get(
        '/admin/suppliers',
        {
            search: searchQuery.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const toggleSupplier = (id: number) => {
    router.post(
        `/admin/suppliers/${id}/toggle`,
        {},
        {
            preserveScroll: true,
        },
    );
};

const deleteSupplier = (id: number) => {
    supplierToDelete.value = id;
    deleteDialog.value = true;
};

const confirmDelete = () => {
    if (supplierToDelete.value) {
        router.delete(`/admin/suppliers/${supplierToDelete.value}`, {
            preserveScroll: true,
            onSuccess: () => {
                deleteDialog.value = false;
                supplierToDelete.value = null;
            },
        });
    }
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR');
};
</script>

<template>
    <Head title="Gestion Fournisseurs" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Gestion Fournisseurs</h1>
                    <p class="text-muted-foreground">Gérez vos fournisseurs et leurs coordonnées</p>
                </div>
                <Link href="/admin/suppliers/create">
                    <Button>
                        <Plus class="mr-2 h-4 w-4" />
                        Nouveau Fournisseur
                    </Button>
                </Link>
            </div>

            <!-- Statistics -->
            <div class="grid gap-4 md:grid-cols-3">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Fournisseurs</CardTitle>
                        <Building2 class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_suppliers }}</div>
                        <p class="text-xs text-muted-foreground">fournisseurs enregistrés</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Fournisseurs Actifs</CardTitle>
                        <Building2 class="h-4 w-4 text-green-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-green-600">{{ stats.active_suppliers }}</div>
                        <p class="text-xs text-muted-foreground">actifs</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Fournisseurs Inactifs</CardTitle>
                        <Building2 class="h-4 w-4 text-gray-500 dark:text-gray-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-gray-600 dark:text-gray-400">{{ stats.inactive_suppliers }}</div>
                        <p class="text-xs text-muted-foreground">inactifs</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Search -->
            <Card>
                <CardHeader>
                    <CardTitle>Recherche</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="flex gap-2">
                        <div class="relative flex-1">
                            <Search class="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
                            <Input
                                v-model="searchQuery"
                                placeholder="Rechercher un fournisseur..."
                                class="border-gray-300 bg-white pl-8 text-gray-900 placeholder:text-gray-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                                @keyup.enter="applyFilters"
                            />
                        </div>
                        <Button @click="applyFilters">Rechercher</Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Suppliers Table -->
            <Card>
                <CardHeader>
                    <CardTitle>Fournisseurs ({{ suppliers.total }})</CardTitle>
                    <CardDescription>Liste de tous vos fournisseurs</CardDescription>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Nom</TableHead>
                                <TableHead>Contact</TableHead>
                                <TableHead>Email</TableHead>
                                <TableHead>Téléphone</TableHead>
                                <TableHead>Articles</TableHead>
                                <TableHead>Statut</TableHead>
                                <TableHead>Date création</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="supplier in suppliers.data" :key="supplier.id">
                                <TableCell class="font-medium">{{ supplier.name }}</TableCell>
                                <TableCell>{{ supplier.contact_person || '-' }}</TableCell>
                                <TableCell>{{ supplier.email }}</TableCell>
                                <TableCell>{{ supplier.phone }}</TableCell>
                                <TableCell>
                                    <Badge variant="outline">{{ supplier.items_count }} articles</Badge>
                                </TableCell>
                                <TableCell>
                                    <Badge
                                        :class="
                                            supplier.is_active
                                                ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400'
                                                : 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300'
                                        "
                                    >
                                        {{ supplier.is_active ? 'Actif' : 'Inactif' }}
                                    </Badge>
                                </TableCell>
                                <TableCell>{{ formatDate(supplier.created_at) }}</TableCell>
                                <TableCell class="text-right">
                                    <div class="flex justify-end gap-2">
                                        <Link :href="`/admin/suppliers/${supplier.id}`">
                                            <Button variant="ghost" size="sm">
                                                <Eye class="h-4 w-4" />
                                            </Button>
                                        </Link>
                                        <Link :href="`/admin/suppliers/${supplier.id}/edit`">
                                            <Button variant="ghost" size="sm">
                                                <Edit class="h-4 w-4" />
                                            </Button>
                                        </Link>
                                        <Button variant="ghost" size="sm" @click="toggleSupplier(supplier.id)">
                                            <component :is="supplier.is_active ? ToggleRight : ToggleLeft" class="h-4 w-4" />
                                        </Button>
                                        <Button variant="ghost" size="sm" @click="deleteSupplier(supplier.id)">
                                            <Trash2 class="h-4 w-4 text-red-500" />
                                        </Button>
                                    </div>
                                </TableCell>
                            </TableRow>
                            <TableRow v-if="suppliers.data.length === 0">
                                <TableCell colspan="8" class="py-8 text-center text-muted-foreground"> Aucun fournisseur trouvé </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>

                    <!-- Pagination -->
                    <div v-if="suppliers.last_page > 1" class="mt-4 flex items-center justify-center gap-2">
                        <Button
                            v-for="page in suppliers.last_page"
                            :key="page"
                            :variant="page === suppliers.current_page ? 'default' : 'outline'"
                            size="sm"
                            @click="router.get(`/admin/suppliers?page=${page}`)"
                        >
                            {{ page }}
                        </Button>
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Delete Dialog -->
        <Dialog v-model:open="deleteDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Confirmer la suppression</DialogTitle>
                    <DialogDescription> Êtes-vous sûr de vouloir supprimer ce fournisseur ? Cette action est irréversible. </DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <Button variant="outline" @click="deleteDialog = false">Annuler</Button>
                    <Button variant="destructive" @click="confirmDelete">Supprimer</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
