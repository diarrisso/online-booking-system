<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { DollarSign, Edit, History, Package, Percent, Plus, Search, TrendingUp, Users } from 'lucide-vue-next';
import { ref } from 'vue';

interface ServicePricing {
    id: number;
    service_code: string;
    service_name: string;
    service_category: string;
    base_price: number;
    vat_rate: number;
    price_with_vat: number;
    currency: string;
    is_active: boolean;
    doctor_overrides_count: number;
    pricing_history_count: number;
}

interface Props {
    services: {
        data: ServicePricing[];
        current_page: number;
        last_page: number;
        total: number;
    };
    packages: any[];
    discounts: any[];
    stats: {
        total_services: number;
        active_services: number;
        total_packages: number;
        active_discounts: number;
        doctor_overrides: number;
    };
    settings: {
        currency: string;
        default_vat_rate: number;
        facility_type: 'clinic' | 'private_practice';
    };
}

const props = defineProps<Props>();

const searchQuery = ref('');

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: props.settings.currency || 'EUR',
    }).format(amount);
};

const getCategoryLabel = (category: string) => {
    const labels: Record<string, string> = {
        consultation: 'Consultation',
        procedure: 'Procédure/Acte',
        surgery: 'Chirurgie',
        delivery: 'Accouchement',
        emergency: 'Urgence',
        hospitalization: 'Hospitalisation',
        imaging: 'Imagerie',
        laboratory: 'Laboratoire',
        other: 'Autre',
    };
    return labels[category] || category;
};

const getCategoryColor = (category: string) => {
    const colors: Record<string, string> = {
        consultation: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        procedure: 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
        surgery: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
        delivery: 'bg-pink-100 text-pink-800 dark:bg-pink-900 dark:text-pink-200',
        emergency: 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200',
        hospitalization: 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200',
        imaging: 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900 dark:text-cyan-200',
        laboratory: 'bg-teal-100 text-teal-800 dark:bg-teal-900 dark:text-teal-200',
        other: 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
    };
    return colors[category] || colors.other;
};

const search = () => {
    router.get(
        route('admin.pricing.index'),
        {
            search: searchQuery.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const createService = () => {
    router.visit(route('admin.pricing.create'));
};

const editService = (serviceId: number) => {
    router.visit(route('video-conferences.join', conferenceId));
};

const viewHistory = () => {
    router.visit(route('admin.pricing.history'));
};

const manageDoctorOverrides = () => {
    router.visit(route('admin.pricing.doctor-overrides'));
};

const manageDiscounts = () => {
    router.visit(route('admin.pricing.discounts'));
};

const managePackages = () => {
    router.visit(route('admin.pricing.packages'));
};
</script>

<template>
    <Head title="Gestion des Tarifs" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Gestion des Tarifs</h1>
                    <p class="text-muted-foreground">
                        Configuration des prix et tarification
                        <span v-if="settings.facility_type === 'clinic'" class="ml-2 text-sm font-medium text-blue-600"> (Clinique) </span>
                        <span v-else class="ml-2 text-sm font-medium text-green-600">(Cabinet Privé)</span>
                    </p>
                </div>
                <div class="flex gap-2">
                    <Button @click="viewHistory" variant="outline">
                        <History class="mr-2 h-4 w-4" />
                        Historique
                    </Button>
                    <Button @click="createService">
                        <Plus class="mr-2 h-4 w-4" />
                        Nouveau Service
                    </Button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-5">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Services</CardTitle>
                        <DollarSign class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_services }}</div>
                        <p class="text-xs text-muted-foreground">{{ stats.active_services }} actifs</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Packages</CardTitle>
                        <Package class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_packages }}</div>
                        <p class="text-xs text-muted-foreground">
                            <button @click="managePackages" class="text-blue-600 hover:underline">Gérer</button>
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Remises</CardTitle>
                        <Percent class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.active_discounts }}</div>
                        <p class="text-xs text-muted-foreground">
                            <button @click="manageDiscounts" class="text-blue-600 hover:underline">Gérer</button>
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Tarifs Médecins</CardTitle>
                        <Users class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.doctor_overrides }}</div>
                        <p class="text-xs text-muted-foreground">
                            <button @click="manageDoctorOverrides" class="text-blue-600 hover:underline">Gérer</button>
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">TVA par défaut</CardTitle>
                        <TrendingUp class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ settings.default_vat_rate }}%</div>
                        <p class="text-xs text-muted-foreground">{{ settings.currency }}</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Services List -->
            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <div>
                            <CardTitle>Services et Tarifs</CardTitle>
                            <CardDescription>Liste de tous les services avec leurs prix et TVA</CardDescription>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="relative">
                                <Search class="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
                                <Input v-model="searchQuery" placeholder="Rechercher..." class="pl-8" @keyup.enter="search" />
                            </div>
                        </div>
                    </div>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Code</TableHead>
                                <TableHead>Service</TableHead>
                                <TableHead>Catégorie</TableHead>
                                <TableHead class="text-right">Prix HT</TableHead>
                                <TableHead class="text-right">TVA</TableHead>
                                <TableHead class="text-right">Prix TTC</TableHead>
                                <TableHead>Statut</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="service in services.data" :key="service.id" class="hover:bg-muted/50">
                                <TableCell class="font-mono text-sm">{{ service.service_code }}</TableCell>
                                <TableCell>
                                    <div class="font-medium">{{ service.service_name }}</div>
                                    <div v-if="service.doctor_overrides_count > 0" class="text-xs text-muted-foreground">
                                        {{ service.doctor_overrides_count }} tarif(s) personnalisé(s)
                                    </div>
                                </TableCell>
                                <TableCell>
                                    <Badge :class="getCategoryColor(service.service_category)">
                                        {{ getCategoryLabel(service.service_category) }}
                                    </Badge>
                                </TableCell>
                                <TableCell class="text-right font-medium">
                                    {{ formatCurrency(service.base_price) }}
                                </TableCell>
                                <TableCell class="text-right">{{ service.vat_rate }}%</TableCell>
                                <TableCell class="text-right font-bold">
                                    {{ formatCurrency(service.price_with_vat) }}
                                </TableCell>
                                <TableCell>
                                    <Badge v-if="service.is_active" class="bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                        Actif
                                    </Badge>
                                    <Badge v-else class="bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200"> Inactif </Badge>
                                </TableCell>
                                <TableCell class="text-right">
                                    <Button @click="editService(service.id)" variant="ghost" size="sm">
                                        <Edit class="h-4 w-4" />
                                    </Button>
                                </TableCell>
                            </TableRow>
                            <TableRow v-if="services.data.length === 0">
                                <TableCell colspan="8" class="text-center text-muted-foreground"> Aucun service trouvé </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>

                    <!-- Pagination -->
                    <div v-if="services.last_page > 1" class="mt-4 flex items-center justify-between">
                        <div class="text-sm text-muted-foreground">
                            Page {{ services.current_page }} sur {{ services.last_page }} ({{ services.total }} services)
                        </div>
                        <div class="flex gap-2">
                            <Button
                                v-if="services.current_page > 1"
                                @click="router.visit(route('admin.pricing.index', { page: services.current_page - 1 }))"
                                variant="outline"
                                size="sm"
                            >
                                Précédent
                            </Button>
                            <Button
                                v-if="services.current_page < services.last_page"
                                @click="router.visit(route('admin.pricing.index', { page: services.current_page + 1 }))"
                                variant="outline"
                                size="sm"
                            >
                                Suivant
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
