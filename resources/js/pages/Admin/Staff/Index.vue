<script setup lang="ts">
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/Admin/AdminLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Search, UserPlus, Edit, Trash2, Eye, Users, Clock, Calendar } from 'lucide-vue-next';
import { index, create, show, edit, destroy } from '@/actions/App/Http/Controllers/Admin/StaffController';

interface Staff {
    id: number;
    first_name: string;
    last_name: string;
    email: string;
    phone: string;
    employee_number: string;
    position: string;
    employment_type: string;
    status: string;
    hire_date: string;
    user?: {
        id: number;
        email: string;
    };
}

interface Props {
    staff: {
        data: Staff[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    stats: {
        total: number;
        active: number;
        on_leave: number;
        full_time: number;
    };
    filters: {
        search?: string;
        position?: string;
        status?: string;
        employment_type?: string;
    };
}

const props = defineProps<Props>();

// Filters
const searchQuery = ref(props.filters.search || '');
const positionFilter = ref(props.filters.position || 'all');
const statusFilter = ref(props.filters.status || 'all');
const employmentTypeFilter = ref(props.filters.employment_type || 'all');

// Position translations
const positionLabels: Record<string, string> = {
    nurse: 'Infirmier(ère)',
    receptionist: 'Réceptionniste',
    technician: 'Technicien(ne)',
    administrator: 'Administrateur/trice',
    cleaner: 'Agent d\'entretien',
    security: 'Agent de sécurité',
    other: 'Autre',
};

// Employment type translations
const employmentTypeLabels: Record<string, string> = {
    full_time: 'Temps plein',
    part_time: 'Temps partiel',
    contract: 'Contractuel',
    intern: 'Stagiaire',
};

// Status translations
const statusLabels: Record<string, string> = {
    active: 'Actif',
    on_leave: 'En congé',
    suspended: 'Suspendu',
    terminated: 'Licencié',
};

const statusVariants: Record<string, 'default' | 'secondary' | 'destructive' | 'outline'> = {
    active: 'default',
    on_leave: 'secondary',
    suspended: 'outline',
    terminated: 'destructive',
};

// Search and filter
const search = () => {
    router.get(
        index.url(),
        {
            search: searchQuery.value,
            position: positionFilter.value === 'all' ? '' : positionFilter.value,
            status: statusFilter.value === 'all' ? '' : statusFilter.value,
            employment_type: employmentTypeFilter.value === 'all' ? '' : employmentTypeFilter.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        }
    );
};

const resetFilters = () => {
    searchQuery.value = '';
    positionFilter.value = 'all';
    statusFilter.value = 'all';
    employmentTypeFilter.value = 'all';
    search();
};

// Actions
const handleCreate = () => {
    router.visit(create.url());
};

const handleShow = (staffId: number) => {
    router.visit(show.url({ staff: staffId }));
};

const handleEdit = (staffId: number) => {
    router.visit(edit.url({ staff: staffId }));
};

const handleDelete = (staffId: number, staffName: string) => {
    if (confirm(`Êtes-vous sûr de vouloir supprimer ${staffName} ?`)) {
        router.delete(destroy.url({ staff: staffId }), {
            preserveScroll: true,
        });
    }
};

// Pagination
const changePage = (page: number) => {
    router.get(
        index.url(),
        {
            page,
            search: searchQuery.value,
            position: positionFilter.value === 'all' ? '' : positionFilter.value,
            status: statusFilter.value === 'all' ? '' : statusFilter.value,
            employment_type: employmentTypeFilter.value === 'all' ? '' : employmentTypeFilter.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        }
    );
};
</script>

<template>
    <AdminLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Gestion du Personnel</h1>
                    <p class="mt-2 text-muted-foreground">
                        Gérez les employés, leurs horaires, congés et présences
                    </p>
                </div>
                <Button @click="handleCreate">
                    <UserPlus class="mr-2 h-4 w-4" />
                    Nouveau membre
                </Button>
            </div>

            <!-- Stats Cards -->
            <div class="grid gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Personnel</CardTitle>
                        <Users class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ props.stats.total }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Actifs</CardTitle>
                        <Users class="h-4 w-4 text-green-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ props.stats.active }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">En congé</CardTitle>
                        <Calendar class="h-4 w-4 text-orange-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ props.stats.on_leave }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Temps plein</CardTitle>
                        <Clock class="h-4 w-4 text-blue-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ props.stats.full_time }}</div>
                    </CardContent>
                </Card>
            </div>

            <!-- Filters -->
            <Card>
                <CardHeader>
                    <CardTitle>Filtres</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="grid gap-4 md:grid-cols-5">
                        <!-- Search -->
                        <div class="relative md:col-span-2">
                            <Search class="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />
                            <Input
                                v-model="searchQuery"
                                placeholder="Rechercher par nom, email, numéro..."
                                class="pl-9"
                                @keyup.enter="search"
                            />
                        </div>

                        <!-- Position Filter -->
                        <Select v-model="positionFilter" @update:model-value="search">
                            <SelectTrigger>
                                <SelectValue placeholder="Tous les postes" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">Tous les postes</SelectItem>
                                <SelectItem value="nurse">Infirmier(ère)</SelectItem>
                                <SelectItem value="receptionist">Réceptionniste</SelectItem>
                                <SelectItem value="technician">Technicien(ne)</SelectItem>
                                <SelectItem value="administrator">Administrateur/trice</SelectItem>
                                <SelectItem value="cleaner">Agent d'entretien</SelectItem>
                                <SelectItem value="security">Agent de sécurité</SelectItem>
                                <SelectItem value="other">Autre</SelectItem>
                            </SelectContent>
                        </Select>

                        <!-- Status Filter -->
                        <Select v-model="statusFilter" @update:model-value="search">
                            <SelectTrigger>
                                <SelectValue placeholder="Tous les statuts" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">Tous les statuts</SelectItem>
                                <SelectItem value="active">Actif</SelectItem>
                                <SelectItem value="on_leave">En congé</SelectItem>
                                <SelectItem value="suspended">Suspendu</SelectItem>
                                <SelectItem value="terminated">Licencié</SelectItem>
                            </SelectContent>
                        </Select>

                        <!-- Employment Type Filter -->
                        <Select v-model="employmentTypeFilter" @update:model-value="search">
                            <SelectTrigger>
                                <SelectValue placeholder="Tous les types" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">Tous les types</SelectItem>
                                <SelectItem value="full_time">Temps plein</SelectItem>
                                <SelectItem value="part_time">Temps partiel</SelectItem>
                                <SelectItem value="contract">Contractuel</SelectItem>
                                <SelectItem value="intern">Stagiaire</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>

                    <div class="mt-4 flex justify-end">
                        <Button variant="outline" @click="resetFilters">Réinitialiser</Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Staff Table -->
            <Card>
                <CardContent class="pt-6">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b">
                                    <th class="pb-3 text-left text-sm font-medium">N° Employé</th>
                                    <th class="pb-3 text-left text-sm font-medium">Nom</th>
                                    <th class="pb-3 text-left text-sm font-medium">Email</th>
                                    <th class="pb-3 text-left text-sm font-medium">Téléphone</th>
                                    <th class="pb-3 text-left text-sm font-medium">Poste</th>
                                    <th class="pb-3 text-left text-sm font-medium">Type</th>
                                    <th class="pb-3 text-left text-sm font-medium">Statut</th>
                                    <th class="pb-3 text-right text-sm font-medium">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="member in props.staff.data"
                                    :key="member.id"
                                    class="border-b last:border-0 hover:bg-muted/50"
                                >
                                    <td class="py-4 text-sm">{{ member.employee_number }}</td>
                                    <td class="py-4 text-sm font-medium">
                                        {{ member.first_name }} {{ member.last_name }}
                                    </td>
                                    <td class="py-4 text-sm text-muted-foreground">{{ member.email }}</td>
                                    <td class="py-4 text-sm text-muted-foreground">{{ member.phone }}</td>
                                    <td class="py-4 text-sm">{{ positionLabels[member.position] }}</td>
                                    <td class="py-4 text-sm">{{ employmentTypeLabels[member.employment_type] }}</td>
                                    <td class="py-4">
                                        <Badge :variant="statusVariants[member.status]">
                                            {{ statusLabels[member.status] }}
                                        </Badge>
                                    </td>
                                    <td class="py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <Button
                                                variant="ghost"
                                                size="icon"
                                                @click="handleShow(member.id)"
                                            >
                                                <Eye class="h-4 w-4" />
                                            </Button>
                                            <Button
                                                variant="ghost"
                                                size="icon"
                                                @click="handleEdit(member.id)"
                                            >
                                                <Edit class="h-4 w-4" />
                                            </Button>
                                            <Button
                                                variant="ghost"
                                                size="icon"
                                                @click="handleDelete(member.id, `${member.first_name} ${member.last_name}`)"
                                            >
                                                <Trash2 class="h-4 w-4 text-destructive" />
                                            </Button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Empty State -->
                        <div
                            v-if="props.staff.data.length === 0"
                            class="flex flex-col items-center justify-center py-12"
                        >
                            <Users class="h-12 w-12 text-muted-foreground" />
                            <p class="mt-4 text-sm text-muted-foreground">Aucun membre du personnel trouvé</p>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div
                        v-if="props.staff.last_page > 1"
                        class="mt-4 flex items-center justify-between"
                    >
                        <div class="text-sm text-muted-foreground">
                            Page {{ props.staff.current_page }} sur {{ props.staff.last_page }} ({{ props.staff.total }} résultats)
                        </div>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="props.staff.current_page === 1"
                                @click="changePage(props.staff.current_page - 1)"
                            >
                                Précédent
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="props.staff.current_page === props.staff.last_page"
                                @click="changePage(props.staff.current_page + 1)"
                            >
                                Suivant
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AdminLayout>
</template>
