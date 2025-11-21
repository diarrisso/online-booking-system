<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { useI18n } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { Download, Eye, FileText, Filter, Lock, Search, Share2, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';

const { t } = useI18n();

interface Document {
    id: number;
    title: string;
    file_name: string;
    file_type: string;
    file_size: number;
    document_date: string;
    description?: string;
    is_encrypted: boolean;
    is_shared_with_patient: boolean;
    patient: {
        id: number;
        first_name: string;
        last_name: string;
        user: {
            name: string;
        };
    };
    uploadedBy: {
        name: string;
    };
    created_at: string;
}

interface Props {
    documents: {
        data: Document[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        from: number;
        to: number;
        links: Array<{ url: string | null; label: string; active: boolean }>;
    };
    filters?: {
        search?: string;
        patient_id?: number;
        file_type?: string;
    };
    patients?: Array<{
        id: number;
        first_name: string;
        last_name: string;
        user: { name: string };
    }>;
    fileTypes?: Record<string, string>;
}

const props = defineProps<Props>();

const searchQuery = ref(props.filters?.search || '');
const selectedPatient = ref(props.filters?.patient_id?.toString() || '');
const selectedFileType = ref(props.filters?.file_type || '');

const applyFilters = () => {
    router.get(
        route('admin.documents.index'),
        {
            search: searchQuery.value,
            patient_id: selectedPatient.value === 'all' ? '' : selectedPatient.value,
            file_type: selectedFileType.value === 'all' ? '' : selectedFileType.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const resetFilters = () => {
    searchQuery.value = '';
    selectedPatient.value = '';
    selectedFileType.value = '';
    router.get(route('admin.documents.index'));
};

const downloadDocument = (id: number) => {
    window.location.href = route('video-conferences.join', conferenceId);
};

const viewDocument = (id: number) => {
    window.open(route('video-conferences.join', conferenceId), '_blank');
};

const deleteDocument = (id: number) => {
    if (confirm(t('ui.documents.confirm_delete'))) {
        router.delete(route('video-conferences.join', conferenceId), {
            preserveScroll: true,
        });
    }
};

const toggleVisibility = (id: number) => {
    router.patch(
        route('video-conferences.join', conferenceId),
        {},
        {
            preserveScroll: true,
        },
    );
};

const formatFileSize = (bytes: number) => {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(2) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const getFileTypeColor = (type: string) => {
    const colors: Record<string, string> = {
        medical_report: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        lab_result: 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
        prescription: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        invoice: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
        imaging: 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200',
        consent_form: 'bg-pink-100 text-pink-800 dark:bg-pink-900 dark:text-pink-200',
        insurance: 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900 dark:text-cyan-200',
        other: 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
    };
    return colors[type] || colors.other;
};
</script>

<template>
    <Head :title="t('ui.documents.patient_documents')" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="flex items-center gap-3 text-3xl font-bold">
                        <FileText class="h-8 w-8 text-primary" />
                        {{ t('ui.documents.patient_documents') }}
                    </h1>
                    <p class="mt-1 text-muted-foreground">{{ t('ui.documents.manage_documents') }}</p>
                </div>
            </div>

            <!-- Filters -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Filter class="h-5 w-5" />
                        {{ t('ui.documents.filters') }}
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div class="space-y-2">
                            <Label>{{ t('ui.actions.search') }}</Label>
                            <div class="relative">
                                <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                                <Input
                                    v-model="searchQuery"
                                    :placeholder="t('ui.documents.search_placeholder')"
                                    class="pl-10"
                                    @keyup.enter="applyFilters"
                                />
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label>{{ t('ui.labels.patient') }}</Label>
                            <Select v-model:modelValue="selectedPatient">
                                <SelectTrigger>
                                    <SelectValue :placeholder="t('ui.documents.all_patients')" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="all">{{ t('ui.documents.all_patients') }}</SelectItem>
                                    <SelectItem v-for="patient in patients" :key="patient.id" :value="patient.id.toString()">
                                        {{ patient.first_name }} {{ patient.last_name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <div class="space-y-2">
                            <Label>{{ t('ui.documents.document_type') }}</Label>
                            <Select v-model:modelValue="selectedFileType">
                                <SelectTrigger>
                                    <SelectValue :placeholder="t('ui.documents.all_types')" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="all">{{ t('ui.documents.all_types') }}</SelectItem>
                                    <SelectItem v-for="(label, value) in fileTypes" :key="value" :value="value">
                                        {{ label }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2">
                        <Button @click="applyFilters">
                            <Search class="mr-2 h-4 w-4" />
                            {{ t('ui.actions.search') }}
                        </Button>
                        <Button @click="resetFilters" variant="outline">{{ t('ui.actions.reset') }}</Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Documents Table -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.documents.title') }} ({{ documents.total }})</CardTitle>
                </CardHeader>
                <CardContent>
                    <div v-if="documents.data.length === 0" class="py-12 text-center">
                        <FileText class="mx-auto h-16 w-16 text-muted-foreground" />
                        <h3 class="mt-4 text-lg font-semibold">{{ t('ui.documents.no_documents') }}</h3>
                        <p class="mt-1 text-muted-foreground">{{ t('ui.documents.no_documents_message') }}</p>
                    </div>

                    <div v-else class="overflow-x-auto">
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>{{ t('ui.labels.patient') }}</TableHead>
                                    <TableHead>{{ t('ui.labels.title') }}</TableHead>
                                    <TableHead>{{ t('ui.labels.type') }}</TableHead>
                                    <TableHead>{{ t('ui.documents.size') }}</TableHead>
                                    <TableHead>{{ t('ui.labels.date') }}</TableHead>
                                    <TableHead>{{ t('ui.labels.status') }}</TableHead>
                                    <TableHead class="text-right">{{ t('ui.labels.actions') }}</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow v-for="doc in documents.data" :key="doc.id">
                                    <TableCell class="font-medium"> {{ doc.patient.first_name }} {{ doc.patient.last_name }} </TableCell>
                                    <TableCell>
                                        <div>
                                            <p class="font-medium">{{ doc.title }}</p>
                                            <p class="text-xs text-muted-foreground">{{ doc.file_name }}</p>
                                        </div>
                                    </TableCell>
                                    <TableCell>
                                        <Badge :class="getFileTypeColor(doc.file_type)" variant="secondary">
                                            {{ fileTypes?.[doc.file_type] || doc.file_type }}
                                        </Badge>
                                    </TableCell>
                                    <TableCell class="text-sm text-muted-foreground">
                                        {{ formatFileSize(doc.file_size) }}
                                    </TableCell>
                                    <TableCell class="text-sm text-muted-foreground">
                                        {{ formatDate(doc.created_at) }}
                                    </TableCell>
                                    <TableCell>
                                        <div class="flex gap-1">
                                            <Badge
                                                v-if="doc.is_encrypted"
                                                variant="outline"
                                                class="border-green-300 text-green-700 dark:border-green-700 dark:text-green-300"
                                            >
                                                <Lock class="mr-1 h-3 w-3" />
                                                {{ t('ui.documents.encrypted') }}
                                            </Badge>
                                            <Badge
                                                v-if="doc.is_shared_with_patient"
                                                variant="outline"
                                                class="border-blue-300 text-blue-700 dark:border-blue-700 dark:text-blue-300"
                                            >
                                                <Share2 class="mr-1 h-3 w-3" />
                                                {{ t('ui.documents.shared') }}
                                            </Badge>
                                        </div>
                                    </TableCell>
                                    <TableCell class="text-right">
                                        <div class="flex justify-end gap-1">
                                            <Button variant="ghost" size="sm" @click="viewDocument(doc.id)" title="Voir">
                                                <Eye class="h-4 w-4" />
                                            </Button>
                                            <Button variant="ghost" size="sm" @click="downloadDocument(doc.id)" title="Télécharger">
                                                <Download class="h-4 w-4" />
                                            </Button>
                                            <Button
                                                variant="ghost"
                                                size="sm"
                                                @click="toggleVisibility(doc.id)"
                                                :title="doc.is_shared_with_patient ? 'Masquer au patient' : 'Partager avec patient'"
                                            >
                                                <Share2 :class="doc.is_shared_with_patient ? 'text-blue-600' : 'text-gray-400'" class="h-4 w-4" />
                                            </Button>
                                            <Button
                                                variant="ghost"
                                                size="sm"
                                                @click="deleteDocument(doc.id)"
                                                class="text-destructive"
                                                title="Supprimer"
                                            >
                                                <Trash2 class="h-4 w-4" />
                                            </Button>
                                        </div>
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>

                    <!-- Pagination -->
                    <div v-if="documents.data.length > 0" class="mt-6 flex items-center justify-between">
                        <div class="text-sm text-muted-foreground">
                            {{ t('ui.admin.common.showing_from_to', { from: documents.from, to: documents.to, total: documents.total }) }}
                        </div>
                        <div class="flex gap-2">
                            <Button
                                v-for="link in documents.links"
                                :key="link.label"
                                @click="link.url && router.get(link.url)"
                                :disabled="!link.url"
                                :variant="link.active ? 'default' : 'outline'"
                                size="sm"
                                v-html="link.label"
                            />
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
