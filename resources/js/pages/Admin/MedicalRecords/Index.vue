<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { useI18n } from '@/composables/features/useI18n';
import { useQueryFilters } from '@/composables/features/useQueryFilters';
import { useDateFormatter } from '@/composables/utils/useDateFormatter';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { Download, Eye, FileText, Lock, Plus, Search, X } from 'lucide-vue-next';

const { t } = useI18n();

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

defineProps<Props>();

// Query filters with Spatie QueryBuilder integration
const { filters, isLoading, activeFiltersCount, hasActiveFilters, resetFilters } = useQueryFilters({
    defaultPerPage: 20,
    defaultSort: '-visit_date',
});

// Use centralized date formatting
const { formatDate } = useDateFormatter();

const viewRecord = (recordId: number) => {
    router.visit(route('admin.medical-records.show', recordId));
};

const downloadRecord = (recordId: number) => {
    window.location.href = route('admin.medical-records.download', recordId);
};
</script>

<template>
    <Head :title="t('ui.admin.medical_records.title')" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.admin.medical_records.title') }}</h1>
                    <p class="text-muted-foreground">{{ t('ui.admin.medical_records.subtitle') }}</p>
                </div>
                <Button @click="router.visit(route('admin.medical-records.create'))">
                    <Plus class="mr-2 h-4 w-4" />
                    {{ t('ui.admin.medical_records.create_record') }}
                </Button>
            </div>

            <!-- Filters -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.admin.medical_records.search_and_filters') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="flex gap-4">
                        <div class="flex-1">
                            <div class="relative">
                                <Search class="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
                                <Input
                                    v-model="filters.search"
                                    :placeholder="t('ui.admin.medical_records.search_placeholder')"
                                    class="border-gray-300 bg-white pl-8 text-gray-900 placeholder:text-gray-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                                />
                            </div>
                        </div>
                        <Button v-if="hasActiveFilters" @click="resetFilters" variant="outline" class="text-red-600 hover:text-red-700">
                            <X class="mr-2 h-4 w-4" />
                            Reset ({{ activeFiltersCount }})
                        </Button>
                        <!-- Loading indicator -->
                        <div v-if="isLoading" class="flex items-center">
                            <div class="h-4 w-4 animate-spin rounded-full border-2 border-primary border-t-transparent"></div>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Medical Records List -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.admin.medical_records.record_list') }}</CardTitle>
                    <CardDescription>{{ medicalRecords.total }} {{ t('ui.admin.medical_records.record_count') }}</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div
                            v-for="record in medicalRecords.data"
                            :key="record.id"
                            class="flex items-center justify-between overflow-hidden rounded-lg border p-4 transition-colors hover:bg-accent"
                        >
                            <div class="flex-1 space-y-1">
                                <div class="flex items-center gap-2">
                                    <FileText class="h-5 w-5 text-blue-500" />
                                    <p class="max-w-[40vw] truncate text-sm font-medium leading-none">
                                        {{ record.patient.user.name }}
                                    </p>
                                    <Lock v-if="record.is_locked" class="h-4 w-4 text-amber-500" />
                                </div>
                                <p class="max-w-[60vw] truncate break-words text-sm text-muted-foreground">
                                    <span class="font-medium">{{ t('ui.admin.medical_records.diagnosis') }}:</span>
                                    {{ record.diagnosis || t('ui.admin.medical_records.diagnosis_not_provided') }}
                                </p>
                                <p class="max-w-[60vw] truncate text-sm text-muted-foreground">
                                    <span class="font-medium">{{ t('ui.admin.medical_records.doctor') }}:</span> Dr. {{ record.doctor.user.name }} -
                                    {{ formatDate(record.visit_date) }}
                                </p>
                            </div>
                            <div class="flex gap-2">
                                <Button variant="outline" size="sm" @click="viewRecord(record.id)">
                                    <Eye class="h-4 w-4" />
                                </Button>
                                <Button variant="outline" size="sm" @click="downloadRecord(record.id)">
                                    <Download class="h-4 w-4" />
                                </Button>
                            </div>
                        </div>

                        <div v-if="medicalRecords.data.length === 0" class="py-12 text-center">
                            <FileText class="mx-auto h-12 w-12 text-muted-foreground" />
                            <h3 class="mt-4 text-lg font-semibold">{{ t('ui.admin.medical_records.no_records_found') }}</h3>
                            <p class="mt-2 text-sm text-muted-foreground">{{ t('ui.admin.medical_records.no_records_message') }}</p>
                            <Button class="mt-4" @click="router.visit(route('admin.medical-records.create'))">
                                <Plus class="mr-2 h-4 w-4" />
                                {{ t('ui.admin.medical_records.create_record') }}
                            </Button>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="medicalRecords.last_page > 1" class="mt-6 flex items-center justify-between">
                        <div class="text-sm text-muted-foreground">
                            {{ t('ui.admin.common.page') }} {{ medicalRecords.current_page }} {{ t('ui.admin.common.of') }}
                            {{ medicalRecords.last_page }}
                        </div>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="medicalRecords.current_page === 1"
                                @click="router.visit(route('admin.medical-records.index', { page: medicalRecords.current_page - 1 }))"
                            >
                                {{ t('ui.admin.common.previous') }}
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="medicalRecords.current_page === medicalRecords.last_page"
                                @click="router.visit(route('admin.medical-records.index', { page: medicalRecords.current_page + 1 }))"
                            >
                                {{ t('ui.admin.common.next') }}
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
