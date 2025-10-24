<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { Download, Eye, FileText, Filter, Search, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';

interface Document {
    id: number;
    title: string;
    file_name: string;
    file_type: string;
    file_size: number;
    document_date: string;
    patient: {
        user: {
            name: string;
        };
    };
    uploadedBy: {
        name: string;
    };
    is_shared_with_patient: boolean;
    created_at: string;
}

interface Props {
    documents: {
        data: Document[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    filters?: {
        search?: string;
        patient_id?: number;
        file_type?: string;
    };
    patients?: any[];
    fileTypes?: Record<string, string>;
}

const props = defineProps<Props>();

const searchQuery = ref(props.filters?.search || '');
const selectedPatient = ref(props.filters?.patient_id || '');
const selectedFileType = ref(props.filters?.file_type || '');

const search = () => {
    router.get(
        route('admin.documents.index'),
        {
            search: searchQuery.value,
            patient_id: selectedPatient.value,
            file_type: selectedFileType.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const downloadDocument = (id: number) => {
    window.location.href = route('admin.documents.download', id);
};

const viewDocument = (id: number) => {
    window.open(route('admin.documents.view', id), '_blank');
};

const deleteDocument = (id: number) => {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce document ?')) {
        router.delete(route('admin.documents.destroy', id), {
            preserveScroll: true,
        });
    }
};

const formatFileSize = (bytes: number) => {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(2) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};
</script>

<template>
    <Head title="Tous les Documents" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Documents</h1>
                    <p class="text-muted-foreground">Gestion de tous les documents patients</p>
                </div>
            </div>

            <!-- Filters -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Filter class="h-5 w-5" />
                        Filtres
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div class="space-y-2">
                            <label class="text-sm font-medium">Recherche</label>
                            <div class="relative">
                                <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                                <Input v-model="searchQuery" placeholder="Titre, description..." class="pl-10" @keyup.enter="search" />
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium">Patient</label>
                            <select v-model="selectedPatient" @change="search" class="w-full rounded-md border px-3 py-2">
                                <option value="">Tous les patients</option>
                                <option v-for="patient in patients" :key="patient.id" :value="patient.id">
                                    {{ patient.user?.name || `${patient.first_name} ${patient.last_name}` }}
                                </option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium">Type de document</label>
                            <select v-model="selectedFileType" @change="search" class="w-full rounded-md border px-3 py-2">
                                <option value="">Tous les types</option>
                                <option v-for="(label, value) in fileTypes" :key="value" :value="value">
                                    {{ label }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-4 flex justify-end">
                        <Button @click="search">
                            <Search class="mr-2 h-4 w-4" />
                            Rechercher
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Documents List -->
            <Card>
                <CardHeader>
                    <CardTitle> Documents ({{ documents.total }}) </CardTitle>
                </CardHeader>
                <CardContent>
                    <div v-if="documents.data.length === 0" class="py-12 text-center">
                        <FileText class="mx-auto h-12 w-12 text-muted-foreground" />
                        <p class="mt-4 text-muted-foreground">Aucun document trouvé</p>
                    </div>

                    <div v-else class="space-y-4">
                        <div
                            v-for="doc in documents.data"
                            :key="doc.id"
                            class="flex items-center justify-between rounded-lg border p-4 transition hover:bg-accent/50"
                        >
                            <div class="flex flex-1 items-center gap-4">
                                <FileText class="h-10 w-10 text-primary" />
                                <div class="flex-1">
                                    <h3 class="font-semibold">{{ doc.title }}</h3>
                                    <div class="mt-1 flex flex-wrap gap-2 text-sm text-muted-foreground">
                                        <span>Patient: {{ doc.patient.user.name }}</span>
                                        <span>•</span>
                                        <span>{{ doc.file_name }}</span>
                                        <span>•</span>
                                        <span>{{ formatFileSize(doc.file_size) }}</span>
                                        <span>•</span>
                                        <span>{{ formatDate(doc.created_at) }}</span>
                                    </div>
                                    <div class="mt-1 flex gap-2">
                                        <span class="rounded bg-primary/10 px-2 py-1 text-xs text-primary">
                                            {{ fileTypes?.[doc.file_type] || doc.file_type }}
                                        </span>
                                        <span
                                            v-if="doc.is_shared_with_patient"
                                            class="rounded bg-green-100 px-2 py-1 text-xs text-green-700 dark:bg-green-900 dark:text-green-200"
                                        >
                                            Partagé avec patient
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <Button variant="ghost" size="sm" @click="viewDocument(doc.id)">
                                    <Eye class="h-4 w-4" />
                                </Button>
                                <Button variant="ghost" size="sm" @click="downloadDocument(doc.id)">
                                    <Download class="h-4 w-4" />
                                </Button>
                                <Button variant="ghost" size="sm" @click="deleteDocument(doc.id)" class="text-destructive">
                                    <Trash2 class="h-4 w-4" />
                                </Button>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="documents.last_page > 1" class="mt-6 flex justify-center gap-2">
                        <Button
                            v-for="page in documents.last_page"
                            :key="page"
                            :variant="page === documents.current_page ? 'default' : 'outline'"
                            size="sm"
                            @click="router.get(route('admin.documents.index', { ...filters, page }))"
                        >
                            {{ page }}
                        </Button>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
