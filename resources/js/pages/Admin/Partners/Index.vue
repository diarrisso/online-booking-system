<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuTrigger } from '@/components/ui/dropdown-menu';
import { Input } from '@/components/ui/input';
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { Building2, ChevronLeft, ChevronRight, Edit, Eye, Filter, Key, MoreVertical, Plus, Power, Search, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    partners: {
        data: Array<any>;
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        from: number;
        to: number;
    };
    filters: {
        search?: string;
        status?: string;
        type?: string;
    };
}>();

const searchQuery = ref(props.filters.search || '');
const statusFilter = ref(props.filters.status || '');
const typeFilter = ref(props.filters.type || '');
const showDeleteDialog = ref(false);
const partnerToDelete = ref<any>(null);

// Partner type labels
const partnerTypes = {
    laboratory: 'Laboratoire',
    pharmacy: 'Pharmacie',
    imaging_center: "Centre d'Imagerie",
    supplier: 'Fournisseur',
    other: 'Autre',
};

// Status badge variants
const getStatusVariant = (status: string) => {
    return status === 'active' ? 'success' : 'secondary';
};

// Search function
const handleSearch = () => {
    router.get(
        route('admin.partners.index'),
        {
            search: searchQuery.value,
            status: statusFilter.value,
            type: typeFilter.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

// Navigate to pages
const goToPage = (page: number) => {
    router.get(
        route('admin.partners.index', { page }),
        {
            search: searchQuery.value,
            status: statusFilter.value,
            type: typeFilter.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

// Create partner
const createPartner = () => {
    router.visit(route('admin.partners.create'));
};

// View partner
const viewPartner = (id: number) => {
    router.visit(route('admin.partners.show', id));
};

// Edit partner
const editPartner = (id: number) => {
    router.visit(route('admin.partners.edit', id));
};

// Toggle status
const toggleStatus = (id: number) => {
    router.post(
        route('admin.partners.toggle-status', id),
        {},
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

// Reset password
const resetPassword = (id: number) => {
    if (confirm('Êtes-vous sûr de vouloir réinitialiser le mot de passe de ce partenaire ?')) {
        router.post(
            route('admin.partners.reset-password', id),
            {},
            {
                preserveState: true,
                preserveScroll: true,
            },
        );
    }
};

// Delete partner
const confirmDelete = (partner: any) => {
    partnerToDelete.value = partner;
    showDeleteDialog.value = true;
};

const deletePartner = () => {
    if (partnerToDelete.value) {
        router.delete(route('admin.partners.destroy', partnerToDelete.value.id), {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                showDeleteDialog.value = false;
                partnerToDelete.value = null;
            },
        });
    }
};
</script>

<template>
    <AppLayout title="Gestion des Partenaires">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold tracking-tight">Partenaires Externes</h2>
                    <p class="text-muted-foreground">Gestion des laboratoires et centres d'imagerie</p>
                </div>
                <Button @click="createPartner" size="lg">
                    <Plus class="mr-2 h-4 w-4" />
                    Nouveau Partenaire
                </Button>
            </div>

            <!-- Stats Cards -->
            <div class="grid gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Partenaires</CardTitle>
                        <Building2 class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ partners.total }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Actifs</CardTitle>
                        <Power class="h-4 w-4 text-green-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ partners.data.filter((p: any) => p.status === 'active').length }}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Laboratoires</CardTitle>
                        <Building2 class="h-4 w-4 text-blue-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ partners.data.filter((p: any) => p.type === 'laboratory').length }}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Centres Imagerie</CardTitle>
                        <Building2 class="h-4 w-4 text-purple-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ partners.data.filter((p: any) => p.type === 'imaging_center').length }}
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Filters Card -->
            <Card>
                <CardContent class="pt-6">
                    <div class="flex flex-col gap-4 md:flex-row md:items-end">
                        <div class="flex-1">
                            <label class="mb-2 block text-sm font-medium">Recherche</label>
                            <div class="relative">
                                <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                                <Input v-model="searchQuery" placeholder="Nom, email, SIRET..." class="pl-10" @keyup.enter="handleSearch" />
                            </div>
                        </div>

                        <div class="w-full md:w-48">
                            <label class="mb-2 block text-sm font-medium">Type</label>
                            <select
                                v-model="typeFilter"
                                class="w-full rounded-md border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                @change="handleSearch"
                            >
                                <option value="">Tous les types</option>
                                <option value="laboratory">Laboratoire</option>
                                <option value="pharmacy">Pharmacie</option>
                                <option value="imaging_center">Centre d'Imagerie</option>
                                <option value="supplier">Fournisseur</option>
                                <option value="other">Autre</option>
                            </select>
                        </div>

                        <div class="w-full md:w-48">
                            <label class="mb-2 block text-sm font-medium">Statut</label>
                            <select
                                v-model="statusFilter"
                                class="w-full rounded-md border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                @change="handleSearch"
                            >
                                <option value="">Tous les statuts</option>
                                <option value="active">Actif</option>
                                <option value="inactive">Inactif</option>
                            </select>
                        </div>

                        <Button @click="handleSearch">
                            <Filter class="mr-2 h-4 w-4" />
                            Filtrer
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Partners Table -->
            <Card>
                <CardHeader>
                    <CardTitle>Liste des Partenaires</CardTitle>
                    <CardDescription> {{ partners.from }}-{{ partners.to }} sur {{ partners.total }} partenaires </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="border-b">
                                <tr class="text-left">
                                    <th class="pb-3 text-sm font-medium">Nom / Entreprise</th>
                                    <th class="pb-3 text-sm font-medium">Type</th>
                                    <th class="pb-3 text-sm font-medium">Contact</th>
                                    <th class="pb-3 text-sm font-medium">Email Connexion</th>
                                    <th class="pb-3 text-sm font-medium">Statut</th>
                                    <th class="pb-3 text-sm font-medium">Dernière Connexion</th>
                                    <th class="pb-3 text-right text-sm font-medium">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                <tr v-for="partner in partners.data" :key="partner.id" class="group hover:bg-muted/50">
                                    <td class="py-4">
                                        <div>
                                            <div class="font-medium">{{ partner.name }}</div>
                                            <div class="text-sm text-muted-foreground">{{ partner.company_name }}</div>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <Badge variant="outline">{{ partnerTypes[partner.type] || partner.type }}</Badge>
                                    </td>
                                    <td class="py-4">
                                        <div class="text-sm">
                                            <div>{{ partner.contact_name }}</div>
                                            <div class="text-muted-foreground">{{ partner.contact_phone }}</div>
                                        </div>
                                    </td>
                                    <td class="py-4 text-sm">{{ partner.email }}</td>
                                    <td class="py-4">
                                        <Badge :variant="getStatusVariant(partner.status)">
                                            {{ partner.status === 'active' ? 'Actif' : 'Inactif' }}
                                        </Badge>
                                    </td>
                                    <td class="py-4 text-sm text-muted-foreground">
                                        {{ partner.last_login_at || 'Jamais connecté' }}
                                    </td>
                                    <td class="py-4">
                                        <div class="flex justify-end gap-2">
                                            <Button variant="ghost" size="icon" @click="viewPartner(partner.id)">
                                                <Eye class="h-4 w-4" />
                                            </Button>

                                            <DropdownMenu>
                                                <DropdownMenuTrigger as-child>
                                                    <Button variant="ghost" size="icon">
                                                        <MoreVertical class="h-4 w-4" />
                                                    </Button>
                                                </DropdownMenuTrigger>
                                                <DropdownMenuContent align="end">
                                                    <DropdownMenuItem @click="editPartner(partner.id)">
                                                        <Edit class="mr-2 h-4 w-4" />
                                                        Modifier
                                                    </DropdownMenuItem>
                                                    <DropdownMenuItem @click="toggleStatus(partner.id)">
                                                        <Power class="mr-2 h-4 w-4" />
                                                        {{ partner.status === 'active' ? 'Désactiver' : 'Activer' }}
                                                    </DropdownMenuItem>
                                                    <DropdownMenuItem @click="resetPassword(partner.id)">
                                                        <Key class="mr-2 h-4 w-4" />
                                                        Réinitialiser MDP
                                                    </DropdownMenuItem>
                                                    <DropdownMenuItem class="text-destructive" @click="confirmDelete(partner)">
                                                        <Trash2 class="mr-2 h-4 w-4" />
                                                        Supprimer
                                                    </DropdownMenuItem>
                                                </DropdownMenuContent>
                                            </DropdownMenu>
                                        </div>
                                    </td>
                                </tr>

                                <tr v-if="partners.data.length === 0">
                                    <td colspan="7" class="py-12 text-center text-muted-foreground">Aucun partenaire trouvé</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div v-if="partners.last_page > 1" class="mt-6 flex items-center justify-between">
                        <p class="text-sm text-muted-foreground">Page {{ partners.current_page }} sur {{ partners.last_page }}</p>
                        <div class="flex gap-2">
                            <Button variant="outline" size="sm" :disabled="partners.current_page === 1" @click="goToPage(partners.current_page - 1)">
                                <ChevronLeft class="h-4 w-4" />
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="partners.current_page === partners.last_page"
                                @click="goToPage(partners.current_page + 1)"
                            >
                                <ChevronRight class="h-4 w-4" />
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Delete Confirmation Dialog -->
        <Dialog v-model:open="showDeleteDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Confirmer la suppression</DialogTitle>
                    <DialogDescription>
                        Êtes-vous sûr de vouloir supprimer le partenaire "{{ partnerToDelete?.name }}" ? Cette action ne peut pas être annulée.
                    </DialogDescription>
                </DialogHeader>
                <div class="flex justify-end gap-3 pt-4">
                    <Button variant="outline" @click="showDeleteDialog = false">Annuler</Button>
                    <Button variant="destructive" @click="deletePartner">Supprimer</Button>
                </div>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
