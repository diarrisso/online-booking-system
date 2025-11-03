<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { useDataExportImport } from '@/composables/features/useDataExportImport';
import { Head, router } from '@inertiajs/vue3';
import { AlertCircle, Download, Eye, FileDown, FileText, FileUp, Filter, Plus, Search, Upload } from 'lucide-vue-next';
import { ref } from 'vue';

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

const { exportData, handleFileChange, importData, downloadTemplate, importFile, isImporting, showImportDialog } =
    useDataExportImport('prescriptions');

const search = () => {
    router.get(
        route('admin.prescriptions.index'),
        {
            search: searchQuery.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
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
        day: 'numeric',
    });
};

const getStatusBadge = (status: string) => {
    const badges: Record<string, string> = {
        active: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        dispensed: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        cancelled: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
        expired: 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
    };
    return badges[status] || 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200';
};

const getStatusLabel = (status: string) => {
    const labels: Record<string, string> = {
        active: 'Actif',
        dispensed: 'Délivré',
        cancelled: 'Annulé',
        expired: 'Expiré',
    };
    return labels[status] || status;
};

const getTypeLabel = (type: string) => {
    const labels: Record<string, string> = {
        initial: 'Initial',
        renewal: 'Renouvellement',
        chronic: 'Chronique',
        acute: 'Aigu',
        preventive: 'Préventif',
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
                <div class="flex gap-2">
                    <!-- Export Dropdown -->
                    <DropdownMenu>
                        <DropdownMenuTrigger as-child>
                            <Button variant="outline" size="lg">
                                <Download class="mr-2 h-5 w-5" />
                                Exporter
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end">
                            <DropdownMenuItem @click="exportData('xlsx')">
                                <FileDown class="mr-2 h-4 w-4" />
                                Excel (.xlsx)
                            </DropdownMenuItem>
                            <DropdownMenuItem @click="exportData('csv')">
                                <FileDown class="mr-2 h-4 w-4" />
                                CSV (.csv)
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>

                    <!-- Import Button -->
                    <Button @click="showImportDialog = true" variant="outline" size="lg">
                        <Upload class="mr-2 h-5 w-5" />
                        Importer
                    </Button>

                    <!-- Create Button -->
                    <Button @click="router.visit(route('admin.prescriptions.create'))" size="lg">
                        <Plus class="mr-2 h-5 w-5" />
                        Nouvelle Ordonnance
                    </Button>
                </div>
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
                                    class="border-gray-300 bg-white pl-8 text-gray-900 placeholder:text-gray-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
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
                    <CardDescription> {{ prescriptions.total }} ordonnance(s) </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div
                            v-for="prescription in prescriptions.data"
                            :key="prescription.id"
                            class="flex items-center justify-between rounded-lg border p-4 transition-colors hover:bg-accent"
                        >
                            <div class="flex-1 space-y-1">
                                <div class="flex items-center gap-2">
                                    <FileText class="h-5 w-5 text-purple-500 dark:text-purple-400" />
                                    <p class="text-sm font-medium leading-none">
                                        {{ prescription.prescription_number }} - {{ prescription.patient.user.name }}
                                    </p>
                                    <span class="rounded-full px-2 py-1 text-xs" :class="getStatusBadge(prescription.status)">
                                        {{ getStatusLabel(prescription.status) }}
                                    </span>
                                    <span
                                        v-if="prescription.is_renewable"
                                        class="rounded-full bg-indigo-100 px-2 py-1 text-xs text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200"
                                    >
                                        Renouvelable
                                    </span>
                                </div>
                                <p class="text-sm text-muted-foreground">
                                    <span class="font-medium">Type:</span> {{ getTypeLabel(prescription.prescription_type) }}
                                </p>
                                <p class="text-sm text-muted-foreground">
                                    <span class="font-medium">Médecin:</span> Dr. {{ prescription.doctor.user.name }} -
                                    {{ formatDate(prescription.prescription_date) }}
                                </p>
                                <p v-if="prescription.valid_until" class="text-sm text-muted-foreground">
                                    <span class="font-medium">Valide jusqu'au:</span> {{ formatDate(prescription.valid_until) }}
                                </p>
                            </div>
                            <div class="flex gap-2">
                                <Button variant="outline" size="sm" @click="viewPrescription(prescription.id)">
                                    <Eye class="h-4 w-4" />
                                </Button>
                                <Button variant="outline" size="sm" @click="downloadPrescription(prescription.id)">
                                    <Download class="h-4 w-4" />
                                </Button>
                            </div>
                        </div>

                        <div v-if="prescriptions.data.length === 0" class="py-12 text-center">
                            <FileText class="mx-auto h-12 w-12 text-muted-foreground" />
                            <h3 class="mt-4 text-lg font-semibold">Aucune ordonnance trouvée</h3>
                            <p class="mt-2 text-sm text-muted-foreground">Créez votre première ordonnance pour commencer</p>
                            <Button class="mt-4" @click="router.visit(route('admin.prescriptions.create'))">
                                <Plus class="mr-2 h-4 w-4" />
                                Créer une Ordonnance
                            </Button>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="prescriptions.last_page > 1" class="mt-6 flex items-center justify-between">
                        <div class="text-sm text-muted-foreground">Page {{ prescriptions.current_page }} sur {{ prescriptions.last_page }}</div>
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

            <!-- Import Dialog -->
            <Dialog v-model:open="showImportDialog">
                <DialogContent class="sm:max-w-[500px]">
                    <DialogHeader>
                        <DialogTitle>Importer des Ordonnances</DialogTitle>
                        <DialogDescription> Importez des ordonnances depuis un fichier Excel ou CSV </DialogDescription>
                    </DialogHeader>

                    <div class="space-y-4 py-4">
                        <div class="space-y-2">
                            <Label for="import-file">Fichier à Importer</Label>
                            <Input
                                id="import-file"
                                type="file"
                                accept=".xlsx,.csv,.xls"
                                @change="handleFileChange"
                                class="cursor-pointer"
                            />
                            <p class="text-sm text-muted-foreground">Formats acceptés: .xlsx, .csv, .xls (max 10MB)</p>
                        </div>

                        <div class="rounded-lg bg-blue-50 p-3 dark:bg-blue-950">
                            <p class="text-sm text-blue-900 dark:text-blue-100">
                                <strong>Besoin d'un modèle?</strong> Téléchargez le fichier modèle pour voir le format
                                requis.
                            </p>
                            <Button @click="downloadTemplate" variant="outline" size="sm" class="mt-2">
                                <Download class="mr-2 h-3 w-3" />
                                Télécharger le Modèle
                            </Button>
                        </div>

                        <div class="rounded-lg bg-orange-50 p-3 dark:bg-orange-950">
                            <div class="flex gap-2">
                                <AlertCircle class="h-5 w-5 text-orange-600" />
                                <div class="text-sm text-orange-900 dark:text-orange-100">
                                    <p class="font-medium">Attention</p>
                                    <ul class="ml-4 mt-1 list-disc space-y-1">
                                        <li>Les doublons seront ignorés</li>
                                        <li>Les erreurs seront rapportées</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <DialogFooter>
                        <Button variant="outline" @click="showImportDialog = false"> Annuler </Button>
                        <Button @click="importData" :disabled="!importFile || isImporting">
                            <FileUp class="mr-2 h-4 w-4" />
                            {{ isImporting ? 'Import en cours...' : 'Importer' }}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>
