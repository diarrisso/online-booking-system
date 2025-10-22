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
    Send
} from 'lucide-vue-next';

interface MedicalCertificate {
    id: number;
    certificate_number: string;
    patient?: {
        id: number;
        user?: {
            name: string;
        };
    };
    doctor?: {
        user?: {
            name: string;
        };
    };
    certificate_type: string;
    issue_date: string;
    valid_until: string;
    status: string;
}

interface Props {
    certificates: {
        data: MedicalCertificate[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    filters?: {
        search?: string;
        type?: string;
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
    router.get(route('admin.medical-certificates.index'), {
        search: searchQuery.value
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const viewCertificate = (certificateId: number) => {
    router.visit(route('admin.medical-certificates.show', certificateId));
};

const downloadCertificate = (certificateId: number) => {
    window.location.href = route('admin.medical-certificates.download', certificateId);
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

const getCertificateTypeLabel = (type: string) => {
    const types: Record<string, string> = {
        sick_leave: 'Arrêt de travail',
        fitness_to_work: 'Aptitude au travail',
        sports: 'Certificat sport',
        school: 'Certificat scolaire',
        disability: 'Invalidité',
        death: 'Décès',
        birth: 'Naissance',
        vaccination: 'Vaccination',
        general: 'Général',
        driving: 'Permis de conduire',
        travel: 'Voyage'
    };
    return types[type] || type;
};

const getStatusBadge = (status: string) => {
    const badges: Record<string, string> = {
        active: 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
        expired: 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300',
        amended: 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
        cancelled: 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400'
    };
    return badges[status] || 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300';
};

const getStatusLabel = (status: string) => {
    const labels: Record<string, string> = {
        active: 'Actif',
        expired: 'Expiré',
        amended: 'Modifié',
        cancelled: 'Annulé'
    };
    return labels[status] || status;
};
</script>

<template>
    <Head title="Certificats Médicaux" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Certificats Médicaux</h1>
                    <p class="text-muted-foreground">Gestion des certificats médicaux</p>
                </div>
                <Button @click="router.visit(route('admin.medical-certificates.create'))">
                    <Plus class="mr-2 h-4 w-4" />
                    Nouveau Certificat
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
                                    placeholder="Rechercher par numéro de certificat..."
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

            <!-- Certificates List -->
            <Card>
                <CardHeader>
                    <CardTitle>Liste des Certificats</CardTitle>
                    <CardDescription>
                        {{ certificates.total }} certificat(s) médical(aux)
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div
                            v-for="certificate in certificates.data"
                            :key="certificate.id"
                            class="flex items-center justify-between border rounded-lg p-4 hover:bg-accent transition-colors"
                        >
                            <div class="space-y-1 flex-1">
                                <div class="flex items-center gap-2">
                                    <FileText class="h-5 w-5 text-blue-500" />
                                    <p class="text-sm font-medium leading-none">
                                        {{ certificate.certificate_number }} - {{ certificate.patient?.user?.name || 'Patient inconnu' }}
                                    </p>
                                    <span
                                        class="px-2 py-1 text-xs rounded-full"
                                        :class="getStatusBadge(certificate.status)"
                                    >
                                        {{ getStatusLabel(certificate.status) }}
                                    </span>
                                </div>
                                <p class="text-sm text-muted-foreground">
                                    <span class="font-medium">Type:</span> {{ getCertificateTypeLabel(certificate.certificate_type) }}
                                </p>
                                <p class="text-sm text-muted-foreground">
                                    <span class="font-medium">Médecin:</span> Dr. {{ certificate.doctor?.user?.name || 'Médecin inconnu' }} - {{ formatDate(certificate.issue_date) }}
                                </p>
                                <p v-if="certificate.valid_until" class="text-sm text-muted-foreground">
                                    <span class="font-medium">Valide jusqu'au:</span> {{ formatDate(certificate.valid_until) }}
                                </p>
                            </div>
                            <div class="flex gap-2">
                                <Button
                                    variant="outline"
                                    size="sm"
                                    @click="viewCertificate(certificate.id)"
                                >
                                    <Eye class="h-4 w-4" />
                                </Button>
                                <Button
                                    variant="outline"
                                    size="sm"
                                    @click="downloadCertificate(certificate.id)"
                                >
                                    <Download class="h-4 w-4" />
                                </Button>
                            </div>
                        </div>

                        <div v-if="certificates.data.length === 0" class="text-center py-12">
                            <FileText class="mx-auto h-12 w-12 text-muted-foreground" />
                            <h3 class="mt-4 text-lg font-semibold">Aucun certificat trouvé</h3>
                            <p class="mt-2 text-sm text-muted-foreground">
                                Créez votre premier certificat médical pour commencer
                            </p>
                            <Button class="mt-4" @click="router.visit(route('admin.medical-certificates.create'))">
                                <Plus class="mr-2 h-4 w-4" />
                                Créer un Certificat
                            </Button>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="certificates.last_page > 1" class="flex items-center justify-between mt-6">
                        <div class="text-sm text-muted-foreground">
                            Page {{ certificates.current_page }} sur {{ certificates.last_page }}
                        </div>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="certificates.current_page === 1"
                                @click="router.visit(route('admin.medical-certificates.index', { page: certificates.current_page - 1 }))"
                            >
                                Précédent
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="certificates.current_page === certificates.last_page"
                                @click="router.visit(route('admin.medical-certificates.index', { page: certificates.current_page + 1 }))"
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
