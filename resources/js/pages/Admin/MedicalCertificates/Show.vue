<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { useI18n } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ArrowLeft, Download, Edit, Send, Trash2 } from 'lucide-vue-next';

const { t } = useI18n();

interface Props {
    certificate: any;
}

const props = defineProps<Props>();

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const getCertificateTypeLabel = (type: string) => {
    return t(`ui.admin.medical_certificates.type_${type}`);
};

const getStatusBadge = (status: string) => {
    const badges: Record<string, string> = {
        active: 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
        expired: 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300',
        amended: 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
        cancelled: 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
    };
    return badges[status] || 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300';
};

const deleteCertificate = () => {
    if (confirm(t('ui.admin.medical_certificates.delete_confirm'))) {
        router.delete(route('admin.medical-certificates.destroy', props.certificate.id));
    }
};

const downloadPdf = () => {
    window.location.href = route('admin.medical-certificates.download', props.certificate.id);
};

const sendToEmployer = () => {
    router.post(route('admin.medical-certificates.send-employer', props.certificate.id));
};

const sendToInsurance = () => {
    router.post(route('admin.medical-certificates.send-insurance', props.certificate.id));
};
</script>

<template>
    <Head :title="`${t('ui.admin.medical_certificates.view')} ${certificate.certificate_number}`" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="outline" size="sm" @click="router.visit(route('admin.medical-certificates.index'))">
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.admin.medical_certificates.view') }}</h1>
                        <p class="text-muted-foreground">{{ certificate.certificate_number }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Button variant="outline" @click="downloadPdf">
                        <Download class="mr-2 h-4 w-4" />
                        {{ t('ui.admin.invoices.download_pdf') }}
                    </Button>
                    <Button variant="outline" @click="router.visit(route('admin.medical-certificates.edit', certificate.id))">
                        <Edit class="mr-2 h-4 w-4" />
                        {{ t('ui.actions.edit') }}
                    </Button>
                    <Button variant="destructive" @click="deleteCertificate">
                        <Trash2 class="mr-2 h-4 w-4" />
                        {{ t('ui.actions.delete') }}
                    </Button>
                </div>
            </div>

            <!-- Certificate Info -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.admin.invoices.information') }}</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.medical_certificates.patient') }}</p>
                            <p class="text-lg">{{ certificate.patient?.user?.name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.medical_certificates.doctor') }}</p>
                            <p class="text-lg">Dr. {{ certificate.doctor?.user?.name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.medical_certificates.certificate_type') }}</p>
                            <p class="text-lg">{{ getCertificateTypeLabel(certificate.certificate_type) }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.medical_certificates.issue_date') }}</p>
                            <p class="text-lg">{{ formatDate(certificate.issue_date) }}</p>
                        </div>
                        <div v-if="certificate.valid_from">
                            <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.hospitalizations.valid_from') }}</p>
                            <p class="text-lg">{{ formatDate(certificate.valid_from) }}</p>
                        </div>
                        <div v-if="certificate.valid_until">
                            <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.medical_certificates.valid_until') }}</p>
                            <p class="text-lg">{{ formatDate(certificate.valid_until) }}</p>
                        </div>
                    </div>

                    <div v-if="certificate.duration_days">
                        <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.hospitalizations.duration') }}</p>
                        <p class="text-lg">{{ certificate.duration_days }} {{ t('ui.admin.hospitalizations.days') }}</p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.medical_certificates.status') }}</p>
                        <span class="mt-1 inline-block rounded-full px-3 py-1 text-sm" :class="getStatusBadge(certificate.status)">
                            {{ t(`ui.admin.medical_certificates.status_${certificate.status}`) }}
                        </span>
                    </div>
                </CardContent>
            </Card>

            <!-- Medical Details -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.admin.hospitalizations.medical_details') }}</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div v-if="certificate.diagnosis_summary">
                        <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.hospitalizations.diagnosis_summary') }}</p>
                        <p class="mt-1 whitespace-pre-line">{{ certificate.diagnosis_summary }}</p>
                    </div>

                    <div v-if="certificate.medical_findings">
                        <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.hospitalizations.medical_findings') }}</p>
                        <p class="mt-1 whitespace-pre-line">{{ certificate.medical_findings }}</p>
                    </div>

                    <div v-if="certificate.recommendations">
                        <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.hospitalizations.recommendations') }}</p>
                        <p class="mt-1 whitespace-pre-line">{{ certificate.recommendations }}</p>
                    </div>

                    <div v-if="certificate.restrictions">
                        <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.hospitalizations.restrictions') }}</p>
                        <p class="mt-1 whitespace-pre-line">{{ certificate.restrictions }}</p>
                    </div>

                    <div v-if="certificate.additional_notes">
                        <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.hospitalizations.additional_notes') }}</p>
                        <p class="mt-1 whitespace-pre-line">{{ certificate.additional_notes }}</p>
                    </div>
                </CardContent>
            </Card>

            <!-- Actions -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.admin.invoices.actions') }}</CardTitle>
                </CardHeader>
                <CardContent class="flex gap-4">
                    <Button
                        v-if="certificate.certificate_type === 'sick_leave'"
                        variant="outline"
                        @click="sendToEmployer"
                        :disabled="certificate.sent_to_employer"
                    >
                        <Send class="mr-2 h-4 w-4" />
                        {{
                            certificate.sent_to_employer
                                ? t('ui.admin.hospitalizations.sent_to_employer')
                                : t('ui.admin.hospitalizations.send_to_employer')
                        }}
                    </Button>
                    <Button variant="outline" @click="sendToInsurance" :disabled="certificate.sent_to_insurance">
                        <Send class="mr-2 h-4 w-4" />
                        {{ certificate.sent_to_insurance ? t('ui.admin.invoices.sent_to_insurance') : t('ui.admin.invoices.send_to_insurance') }}
                    </Button>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
