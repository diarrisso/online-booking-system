<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    FileText,
    Search,
    Filter,
    Plus,
    Eye,
    Download,
    CheckCircle
} from 'lucide-vue-next';

interface Prescription {
    id: number;
    prescription_number: string;
    patient: {
        id: number;
        user: {
            name: string;
        };
    };
    doctor: {
        user: {
            name: string;
        };
    };
    prescription_date: string;
    prescription_type: string;
    status: string;
    valid_until?: string;
    is_renewable: boolean;
}

interface Props {
    prescriptions: {
        data: Prescription[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    filters?: {
        search?: string;
        status?: string;
        patient_id?: number;
        doctor_id?: number;
    };
    patients?: any[];
    doctors?: any[];
}

const props = defineProps<Props>();

const searchQuery = ref(props.filters?.search || '');

const search = () => {
    router.get(route('admin.prescriptions.index'), {
        search: searchQuery.value
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const viewPrescription = (prescriptionId: number) => {
    router.visit(route('admin.prescriptions.show', prescriptionId));
};

const downloadPrescription = (prescriptionId: number) => {
    window.location.href = route('admin.prescriptions.download', prescriptionId);
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

const getStatusBadge = (status: string) => {
    const badges: Record<string, string> = {
        active: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        dispensed: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        cancelled: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
        expired: 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200'
    };
    return badges[status] || 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200';
};

const getStatusLabel = (status: string) => {
    const labels: Record<string, string> = {
        active: 'Actif',
        dispensed: 'Délivré',
        cancelled: 'Annulé',
        expired: 'Expiré'
    };
    return labels[status] || status;
};

const getTypeLabel = (type: string) => {
    const labels: Record<string, string> = {
        initial: 'Initial',
        renewal: 'Renouvellement',
        chronic: 'Chronique',
        acute: 'Aigu',
        preventive: 'Préventif'
    };
    return labels[type] || type;
};
</script>

<template>
    <Head title="Ordonnances" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Ordonnances</h1>
                    <p class="text-muted-foreground">Gestion des prescriptions médicales</p>
                </div>
                <Button @click="router.visit(route('admin.prescriptions.create'))">
                    <Plus class="mr-2 h-4 w-4" />
                    Nouvelle Ordonnance
                </Button>
            </div>

            <!-- Filters -->
            <Card>
                <CardHeader>
                    <CardTitle>Recherche et Filtres</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="flex gap-4">
                        <div class="flex-1">
                            <div class="relative">
                                <Search class="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
                                <Input
                                    v-model="searchQuery"
                                    placeholder="Rechercher par numéro d'ordonnance..."
                                    class="pl-8 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder:text-gray-500 dark:placeholder:text-gray-400"
                                    @keyup.enter="search"
                                />
                            </div>
                        </div>
                        <Button @click="search">
                            <Search class="mr-2 h-4 w-4" />
                            Rechercher
                        </Button>
                        <Button variant="outline">
                            <Filter class="mr-2 h-4 w-4" />
                            Filtres Avancés
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Prescriptions List -->
            <Card>
                <CardHeader>
                    <CardTitle>Liste des Ordonnances</CardTitle>
                    <CardDescription>
                        {{ prescriptions.total }} ordonnance(s)
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div
                            v-for="prescription in prescriptions.data"
                            :key="prescription.id"
                            class="flex items-center justify-between border rounded-lg p-4 hover:bg-accent transition-colors"
                        >
                            <div class="space-y-1 flex-1">
                                <div class="flex items-center gap-2">
                                    <FileText class="h-5 w-5 text-purple-500 dark:text-purple-400" />
                                    <p class="text-sm font-medium leading-none">
                                        {{ prescription.prescription_number }} - {{ prescription.patient.user.name }}
                                    </p>
                                    <span
                                        class="px-2 py-1 text-xs rounded-full"
                                        :class="getStatusBadge(prescription.status)"
                                    >
                                        {{ getStatusLabel(prescription.status) }}
                                    </span>
                                    <span
                                        v-if="prescription.is_renewable"
                                        class="px-2 py-1 text-xs rounded-full bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200"
                                    >
                                        Renouvelable
                                    </span>
                                </div>
                                <p class="text-sm text-muted-foreground">
                                    <span class="font-medium">Type:</span> {{ getTypeLabel(prescription.prescription_type) }}
                                </p>
                                <p class="text-sm text-muted-foreground">
                                    <span class="font-medium">Médecin:</span> Dr. {{ prescription.doctor.user.name }} - {{ formatDate(prescription.prescription_date) }}
                                </p>
                                <p v-if="prescription.valid_until" class="text-sm text-muted-foreground">
                                    <span class="font-medium">Valide jusqu'au:</span> {{ formatDate(prescription.valid_until) }}
                                </p>
                            </div>
                            <div class="flex gap-2">
                                <Button
                                    variant="outline"
                                    size="sm"
                                    @click="viewPrescription(prescription.id)"
                                >
                                    <Eye class="h-4 w-4" />
                                </Button>
                                <Button
                                    variant="outline"
                                    size="sm"
                                    @click="downloadPrescription(prescription.id)"
                                >
                                    <Download class="h-4 w-4" />
                                </Button>
                            </div>
                        </div>

                        <div v-if="prescriptions.data.length === 0" class="text-center py-12">
                            <FileText class="mx-auto h-12 w-12 text-muted-foreground" />
                            <h3 class="mt-4 text-lg font-semibold">Aucune ordonnance trouvée</h3>
                            <p class="mt-2 text-sm text-muted-foreground">
                                Créez votre première ordonnance pour commencer
                            </p>
                            <Button class="mt-4" @click="router.visit(route('admin.prescriptions.create'))">
                                <Plus class="mr-2 h-4 w-4" />
                                Créer une Ordonnance
                            </Button>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="prescriptions.last_page > 1" class="flex items-center justify-between mt-6">
                        <div class="text-sm text-muted-foreground">
                            Page {{ prescriptions.current_page }} sur {{ prescriptions.last_page }}
                        </div>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="prescriptions.current_page === 1"
                                @click="router.visit(route('admin.prescriptions.index', { page: prescriptions.current_page - 1 }))"
                            >
                                Précédent
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="prescriptions.current_page === prescriptions.last_page"
                                @click="router.visit(route('admin.prescriptions.index', { page: prescriptions.current_page + 1 }))"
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
