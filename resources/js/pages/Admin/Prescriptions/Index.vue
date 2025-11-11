<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuTrigger } from '@/components/ui/dropdown-menu';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useDataExportImport } from '@/composables/features/useDataExportImport';
import { useI18n } from '@/composables/features/useI18n';
import { getStatusColor } from '@/composables/ui/useStatusBadge';
import { useDateFormatter } from '@/composables/utils/useDateFormatter';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { AlertCircle, Download, Eye, FileDown, FileText, FileUp, Filter, Plus, Search, Upload } from 'lucide-vue-next';
import { ref } from 'vue';

const { t } = useI18n();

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

// Use centralized date formatting and status colors
const { formatDate } = useDateFormatter();
const getStatusBadge = (status: string) => getStatusColor('prescription', status);

const getStatusLabel = (status: string) => {
    return t(`ui.admin.prescriptions.status_${status}`);
};

const getTypeLabel = (type: string) => {
    return t(`ui.admin.prescriptions.prescription_type`);
};
</script>

<template>
    <Head :title="t('ui.admin.prescriptions.title')" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.admin.prescriptions.title') }}</h1>
                    <p class="text-muted-foreground">{{ t('ui.admin.prescriptions.subtitle') }}</p>
                </div>
                <div class="flex gap-2">
                    <!-- Export Dropdown -->
                    <DropdownMenu>
                        <DropdownMenuTrigger as-child>
                            <Button variant="outline" size="lg">
                                <Download class="mr-2 h-5 w-5" />
                                {{ t('ui.admin.common.import_export.export_button') }}
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end">
                            <DropdownMenuItem @click="exportData('xlsx')">
                                <FileDown class="mr-2 h-4 w-4" />
                                {{ t('ui.admin.common.import_export.export_excel') }}
                            </DropdownMenuItem>
                            <DropdownMenuItem @click="exportData('csv')">
                                <FileDown class="mr-2 h-4 w-4" />
                                {{ t('ui.admin.common.import_export.export_csv') }}
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>

                    <!-- Import Button -->
                    <Button @click="showImportDialog = true" variant="outline" size="lg">
                        <Upload class="mr-2 h-5 w-5" />
                        {{ t('ui.admin.common.import_export.import_button') }}
                    </Button>

                    <!-- Create Button -->
                    <Button @click="router.visit(route('admin.prescriptions.create'))" size="lg">
                        <Plus class="mr-2 h-5 w-5" />
                        {{ t('ui.admin.prescriptions.create') }}
                    </Button>
                </div>
            </div>

            <!-- Filters -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.actions.search') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="flex gap-4">
                        <div class="flex-1">
                            <div class="relative">
                                <Search class="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
                                <Input
                                    v-model="searchQuery"
                                    :placeholder="t('ui.admin.prescriptions.search_placeholder')"
                                    class="border-gray-300 bg-white pl-8 text-gray-900 placeholder:text-gray-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                                    @keyup.enter="search"
                                />
                            </div>
                        </div>
                        <Button @click="search">
                            <Search class="mr-2 h-4 w-4" />
                            {{ t('ui.actions.search') }}
                        </Button>
                        <Button variant="outline">
                            <Filter class="mr-2 h-4 w-4" />
                            {{ t('ui.actions.filter') }}
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Prescriptions List -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.admin.prescriptions.prescription_list') }}</CardTitle>
                    <CardDescription> {{ prescriptions.total }} {{ t('ui.admin.prescriptions.prescription_count') }} </CardDescription>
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
                                        {{ t('ui.admin.prescriptions.renewable') }}
                                    </span>
                                </div>
                                <p class="text-sm text-muted-foreground">
                                    <span class="font-medium">{{ t('ui.labels.type') }}:</span> {{ getTypeLabel(prescription.prescription_type) }}
                                </p>
                                <p class="text-sm text-muted-foreground">
                                    <span class="font-medium">{{ t('ui.admin.prescriptions.doctor') }}:</span> Dr.
                                    {{ prescription.doctor.user.name }} -
                                    {{ formatDate(prescription.prescription_date) }}
                                </p>
                                <p v-if="prescription.valid_until" class="text-sm text-muted-foreground">
                                    <span class="font-medium">{{ t('ui.admin.prescriptions.valid_until') }}:</span>
                                    {{ formatDate(prescription.valid_until) }}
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
                            <h3 class="mt-4 text-lg font-semibold">{{ t('ui.admin.prescriptions.no_prescriptions_found') }}</h3>
                            <p class="mt-2 text-sm text-muted-foreground">{{ t('ui.admin.prescriptions.no_prescriptions_message') }}</p>
                            <Button class="mt-4" @click="router.visit(route('admin.prescriptions.create'))">
                                <Plus class="mr-2 h-4 w-4" />
                                {{ t('ui.admin.prescriptions.create_prescription') }}
                            </Button>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="prescriptions.last_page > 1" class="mt-6 flex items-center justify-between">
                        <div class="text-sm text-muted-foreground">
                            {{ t('ui.admin.common.page') }} {{ prescriptions.current_page }} {{ t('ui.admin.common.of') }}
                            {{ prescriptions.last_page }}
                        </div>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="prescriptions.current_page === 1"
                                @click="router.visit(route('admin.prescriptions.index', { page: prescriptions.current_page - 1 }))"
                            >
                                {{ t('ui.admin.common.previous') }}
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="prescriptions.current_page === prescriptions.last_page"
                                @click="router.visit(route('admin.prescriptions.index', { page: prescriptions.current_page + 1 }))"
                            >
                                {{ t('ui.admin.common.next') }}
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Import Dialog -->
            <Dialog v-model:open="showImportDialog">
                <DialogContent class="sm:max-w-[500px]">
                    <DialogHeader>
                        <DialogTitle>{{ t('ui.admin.common.import_export.import_prescriptions_title') }}</DialogTitle>
                        <DialogDescription> {{ t('ui.admin.common.import_export.import_description_prescriptions') }} </DialogDescription>
                    </DialogHeader>

                    <div class="space-y-4 py-4">
                        <div class="space-y-2">
                            <Label for="import-file">{{ t('ui.admin.common.import_export.file_label') }}</Label>
                            <Input id="import-file" type="file" accept=".xlsx,.csv,.xls" @change="handleFileChange" class="cursor-pointer" />
                            <p class="text-sm text-muted-foreground">{{ t('ui.admin.common.import_export.file_formats') }}</p>
                        </div>

                        <div class="rounded-lg bg-blue-50 p-3 dark:bg-blue-950">
                            <p class="text-sm text-blue-900 dark:text-blue-100">
                                <strong>{{ t('ui.admin.common.import_export.template_section_title') }}</strong>
                                {{ t('ui.admin.common.import_export.template_section_description') }}
                            </p>
                            <Button @click="downloadTemplate" variant="outline" size="sm" class="mt-2">
                                <Download class="mr-2 h-3 w-3" />
                                {{ t('ui.admin.common.import_export.download_template') }}
                            </Button>
                        </div>

                        <div class="rounded-lg bg-orange-50 p-3 dark:bg-orange-950">
                            <div class="flex gap-2">
                                <AlertCircle class="h-5 w-5 text-orange-600" />
                                <div class="text-sm text-orange-900 dark:text-orange-100">
                                    <p class="font-medium">{{ t('ui.admin.common.import_export.warning_title') }}</p>
                                    <ul class="ml-4 mt-1 list-disc space-y-1">
                                        <li>{{ t('ui.admin.common.import_export.warning_duplicates') }}</li>
                                        <li>{{ t('ui.admin.common.import_export.warning_errors') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <DialogFooter>
                        <Button variant="outline" @click="showImportDialog = false"> {{ t('ui.actions.cancel') }} </Button>
                        <Button @click="importData" :disabled="!importFile || isImporting">
                            <FileUp class="mr-2 h-4 w-4" />
                            {{
                                isImporting ? t('ui.admin.common.import_export.import_in_progress') : t('ui.admin.common.import_export.import_button')
                            }}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>
