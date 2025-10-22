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
    Lock
} from 'lucide-vue-next';

interface MedicalRecord {
    id: number;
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
    visit_date: string;
    chief_complaint: string;
    diagnosis: string;
    is_locked: boolean;
    created_at: string;
}

interface Props {
    medicalRecords: {
        data: MedicalRecord[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    filters?: {
        search?: string;
        patient_id?: number;
        doctor_id?: number;
        from_date?: string;
        to_date?: string;
    };
}

const props = defineProps<Props>();

const searchQuery = ref(props.filters?.search || '');

const search = () => {
    router.get(route('admin.medical-records.index'), {
        search: searchQuery.value
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const viewRecord = (recordId: number) => {
    router.visit(route('admin.medical-records.show', recordId));
};

const downloadRecord = (recordId: number) => {
    window.location.href = route('admin.medical-records.download', recordId);
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};
</script>

<template>
    <Head title="Dossiers Médicaux" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Dossiers Médicaux</h1>
                    <p class="text-muted-foreground">Gestion des consultations et dossiers patients</p>
                </div>
                <Button @click="router.visit(route('admin.medical-records.create'))">
                    <Plus class="mr-2 h-4 w-4" />
                    Nouveau Dossier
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
                                    placeholder="Rechercher par patient, diagnostic..."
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

            <!-- Medical Records List -->
            <Card>
                <CardHeader>
                    <CardTitle>Liste des Dossiers</CardTitle>
                    <CardDescription>
                        {{ medicalRecords.total }} dossier(s) médical(aux)
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div
                            v-for="record in medicalRecords.data"
                            :key="record.id"
                            class="flex items-center justify-between border rounded-lg p-4 hover:bg-accent transition-colors overflow-hidden"
                        >
                            <div class="space-y-1 flex-1">
                                <div class="flex items-center gap-2">
                                    <FileText class="h-5 w-5 text-blue-500" />
                                    <p class="text-sm font-medium leading-none truncate max-w-[40vw]">
                                        {{ record.patient.user.name }}
                                    </p>
                                    <Lock v-if="record.is_locked" class="h-4 w-4 text-amber-500" />
                                </div>
                                <p class="text-sm text-muted-foreground truncate break-words max-w-[60vw]">
                                    <span class="font-medium">Diagnostic:</span> {{ record.diagnosis || 'Non renseigné' }}
                                </p>
                                <p class="text-sm text-muted-foreground truncate max-w-[60vw]">
                                    <span class="font-medium">Médecin:</span> Dr. {{ record.doctor.user.name }} - {{ formatDate(record.visit_date) }}
                                </p>
                            </div>
                            <div class="flex gap-2">
                                <Button
                                    variant="outline"
                                    size="sm"
                                    @click="viewRecord(record.id)"
                                >
                                    <Eye class="h-4 w-4" />
                                </Button>
                                <Button
                                    variant="outline"
                                    size="sm"
                                    @click="downloadRecord(record.id)"
                                >
                                    <Download class="h-4 w-4" />
                                </Button>
                            </div>
                        </div>

                        <div v-if="medicalRecords.data.length === 0" class="text-center py-12">
                            <FileText class="mx-auto h-12 w-12 text-muted-foreground" />
                            <h3 class="mt-4 text-lg font-semibold">Aucun dossier trouvé</h3>
                            <p class="mt-2 text-sm text-muted-foreground">
                                Créez votre premier dossier médical pour commencer
                            </p>
                            <Button class="mt-4" @click="router.visit(route('admin.medical-records.create'))">
                                <Plus class="mr-2 h-4 w-4" />
                                Créer un Dossier
                            </Button>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="medicalRecords.last_page > 1" class="flex items-center justify-between mt-6">
                        <div class="text-sm text-muted-foreground">
                            Page {{ medicalRecords.current_page }} sur {{ medicalRecords.last_page }}
                        </div>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="medicalRecords.current_page === 1"
                                @click="router.visit(route('admin.medical-records.index', { page: medicalRecords.current_page - 1 }))"
                            >
                                Précédent
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="medicalRecords.current_page === medicalRecords.last_page"
                                @click="router.visit(route('admin.medical-records.index', { page: medicalRecords.current_page + 1 }))"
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
