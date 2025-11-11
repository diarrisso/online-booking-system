<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { useI18n } from '@/composables/features/useI18n';
import { getStatusColor } from '@/composables/ui/useStatusBadge';
import { useDateFormatter } from '@/composables/utils/useDateFormatter';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { Download, Eye, FileText, Filter, Plus, Search } from 'lucide-vue-next';
import { ref } from 'vue';

const { t } = useI18n();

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
    router.get(
        route('admin.medical-certificates.index'),
        {
            search: searchQuery.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const viewCertificate = (certificateId: number) => {
    router.visit(route('admin.medical-certificates.show', certificateId));
};

const downloadCertificate = (certificateId: number) => {
    window.location.href = route('admin.medical-certificates.download', certificateId);
};

// Use centralized date formatting and status colors
const { formatDate } = useDateFormatter();

const getCertificateTypeLabel = (type: string) => {
    return t(`ui.admin.medical_certificates.type_${type}`);
};

const getStatusBadge = (status: string) => getStatusColor('certificate', status);

const getStatusLabel = (status: string) => {
    return t(`ui.admin.medical_certificates.status_${status}`);
};
</script>

<template>
    <Head :title="t('ui.admin.medical_certificates.title')" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.admin.medical_certificates.title') }}</h1>
                    <p class="text-muted-foreground">{{ t('ui.admin.medical_certificates.subtitle') }}</p>
                </div>
                <Button @click="router.visit(route('admin.medical-certificates.create'))">
                    <Plus class="mr-2 h-4 w-4" />
                    {{ t('ui.admin.medical_certificates.create') }}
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
                                    v-model="searchQuery"
                                    :placeholder="t('ui.admin.medical_certificates.search_placeholder')"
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
                            {{ t('ui.admin.medical_records.advanced_filters') }}
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Certificates List -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.admin.medical_certificates.certificate_list') }}</CardTitle>
                    <CardDescription> {{ certificates.total }} {{ t('ui.admin.medical_certificates.certificate_count') }} </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div
                            v-for="certificate in certificates.data"
                            :key="certificate.id"
                            class="flex items-center justify-between rounded-lg border p-4 transition-colors hover:bg-accent"
                        >
                            <div class="flex-1 space-y-1">
                                <div class="flex items-center gap-2">
                                    <FileText class="h-5 w-5 text-blue-500" />
                                    <p class="text-sm font-medium leading-none">
                                        {{ certificate.certificate_number }} -
                                        {{ certificate.patient?.user?.name || t('ui.admin.patients.unknown_patient') }}
                                    </p>
                                    <span class="rounded-full px-2 py-1 text-xs" :class="getStatusBadge(certificate.status)">
                                        {{ getStatusLabel(certificate.status) }}
                                    </span>
                                </div>
                                <p class="text-sm text-muted-foreground">
                                    <span class="font-medium">{{ t('ui.admin.medical_certificates.certificate_type') }}:</span>
                                    {{ getCertificateTypeLabel(certificate.certificate_type) }}
                                </p>
                                <p class="text-sm text-muted-foreground">
                                    <span class="font-medium">{{ t('ui.admin.medical_certificates.doctor') }}:</span> Dr.
                                    {{ certificate.doctor?.user?.name || t('ui.admin.doctors.unknown_doctor') }} -
                                    {{ formatDate(certificate.issue_date) }}
                                </p>
                                <p v-if="certificate.valid_until" class="text-sm text-muted-foreground">
                                    <span class="font-medium">{{ t('ui.admin.medical_certificates.valid_until') }}:</span>
                                    {{ formatDate(certificate.valid_until) }}
                                </p>
                            </div>
                            <div class="flex gap-2">
                                <Button variant="outline" size="sm" @click="viewCertificate(certificate.id)">
                                    <Eye class="h-4 w-4" />
                                </Button>
                                <Button variant="outline" size="sm" @click="downloadCertificate(certificate.id)">
                                    <Download class="h-4 w-4" />
                                </Button>
                            </div>
                        </div>

                        <div v-if="certificates.data.length === 0" class="py-12 text-center">
                            <FileText class="mx-auto h-12 w-12 text-muted-foreground" />
                            <h3 class="mt-4 text-lg font-semibold">{{ t('ui.admin.medical_certificates.no_certificates_found') }}</h3>
                            <p class="mt-2 text-sm text-muted-foreground">{{ t('ui.admin.medical_certificates.no_certificates_message') }}</p>
                            <Button class="mt-4" @click="router.visit(route('admin.medical-certificates.create'))">
                                <Plus class="mr-2 h-4 w-4" />
                                {{ t('ui.admin.medical_certificates.create_certificate') }}
                            </Button>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="certificates.last_page > 1" class="mt-6 flex items-center justify-between">
                        <div class="text-sm text-muted-foreground">
                            {{ t('ui.admin.common.page') }} {{ certificates.current_page }} {{ t('ui.admin.common.of') }} {{ certificates.last_page }}
                        </div>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="certificates.current_page === 1"
                                @click="router.visit(route('admin.medical-certificates.index', { page: certificates.current_page - 1 }))"
                            >
                                {{ t('ui.admin.common.previous') }}
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="certificates.current_page === certificates.last_page"
                                @click="router.visit(route('admin.medical-certificates.index', { page: certificates.current_page + 1 }))"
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
