<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { useI18n } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ArrowLeft, CheckCircle, Download, Edit, RotateCw, Trash2 } from 'lucide-vue-next';

const { t } = useI18n();

interface Props {
    prescription: any;
}

const props = defineProps<Props>();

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

const deletePrescription = () => {
    if (confirm(t('ui.admin.prescriptions.delete_confirm'))) {
        router.delete(route('admin.prescriptions.destroy', props.prescription.id));
    }
};

const downloadPdf = () => {
    window.location.href = route('admin.prescriptions.download', props.prescription.id);
};

const markAsDispensed = () => {
    router.post(route('admin.prescriptions.dispensed', props.prescription.id));
};

const renewPrescription = () => {
    router.post(route('admin.prescriptions.renew', props.prescription.id));
};
</script>

<template>
    <Head :title="`${t('ui.admin.prescriptions.title')} ${prescription.prescription_number}`" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="outline" size="sm" @click="router.visit(route('admin.prescriptions.index'))">
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.admin.prescriptions.title') }}</h1>
                        <p class="text-muted-foreground">{{ prescription.prescription_number }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Button variant="outline" @click="downloadPdf">
                        <Download class="mr-2 h-4 w-4" />
                        {{ t('ui.actions.download') }} PDF
                    </Button>
                    <Button variant="outline" @click="router.visit(route('admin.prescriptions.edit', prescription.id))">
                        <Edit class="mr-2 h-4 w-4" />
                        {{ t('ui.actions.edit') }}
                    </Button>
                    <Button variant="destructive" @click="deletePrescription">
                        <Trash2 class="mr-2 h-4 w-4" />
                        {{ t('ui.actions.delete') }}
                    </Button>
                </div>
            </div>

            <!-- Prescription Info -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.admin.prescriptions.prescription_details') }}</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.prescriptions.patient') }}</p>
                            <p class="text-lg">{{ prescription.patient?.user?.name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.prescriptions.doctor') }}</p>
                            <p class="text-lg">Dr. {{ prescription.doctor?.user?.name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">{{ t('ui.labels.type') }}</p>
                            <p class="text-lg capitalize">{{ prescription.prescription_type }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.prescriptions.prescription_date') }}</p>
                            <p class="text-lg">{{ formatDate(prescription.prescription_date) }}</p>
                        </div>
                        <div v-if="prescription.valid_until">
                            <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.prescriptions.valid_until') }}</p>
                            <p class="text-lg">{{ formatDate(prescription.valid_until) }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">{{ t('ui.labels.status') }}</p>
                            <span class="mt-1 inline-block rounded-full px-3 py-1 text-sm" :class="getStatusBadge(prescription.status)">
                                {{ prescription.status === 'active' ? t('ui.admin.prescriptions.status_active') : prescription.status }}
                            </span>
                        </div>
                        <div v-if="prescription.is_renewable">
                            <span
                                class="inline-block rounded-full bg-indigo-100 px-3 py-1 text-sm text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200"
                            >
                                {{ t('ui.admin.prescriptions.renewable') }}
                            </span>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Medications -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.admin.prescriptions.medications_prescribed') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div v-for="(medication, index) in prescription.medications" :key="index" class="rounded-lg border p-4">
                            <h3 class="text-lg font-semibold">{{ medication.name }}</h3>
                            <div class="mt-2 grid grid-cols-2 gap-4 md:grid-cols-3">
                                <div>
                                    <p class="text-sm text-muted-foreground">{{ t('ui.admin.prescriptions.dosage') }}</p>
                                    <p>{{ medication.dosage }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-muted-foreground">{{ t('ui.admin.prescriptions.frequency') }}</p>
                                    <p>{{ medication.frequency }}</p>
                                </div>
                                <div v-if="medication.duration">
                                    <p class="text-sm text-muted-foreground">{{ t('ui.admin.prescriptions.duration') }}</p>
                                    <p>{{ medication.duration }}</p>
                                </div>
                            </div>
                            <div v-if="medication.instructions" class="mt-2">
                                <p class="text-sm text-muted-foreground">{{ t('ui.admin.prescriptions.instructions') }}</p>
                                <p class="text-sm">{{ medication.instructions }}</p>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Instructions & Notes -->
            <Card v-if="prescription.general_instructions || prescription.warnings">
                <CardHeader>
                    <CardTitle>{{ t('ui.admin.prescriptions.instructions') }}</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div v-if="prescription.general_instructions">
                        <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.prescriptions.general_instructions') }}</p>
                        <p class="mt-1 whitespace-pre-line">{{ prescription.general_instructions }}</p>
                    </div>
                    <div v-if="prescription.warnings">
                        <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.prescriptions.warnings') }}</p>
                        <p class="mt-1 whitespace-pre-line text-red-600 dark:text-red-400">{{ prescription.warnings }}</p>
                    </div>
                </CardContent>
            </Card>

            <!-- Actions -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.actions.actions') }}</CardTitle>
                </CardHeader>
                <CardContent class="flex gap-4">
                    <Button v-if="prescription.status === 'active' && !prescription.dispensed_at" variant="outline" @click="markAsDispensed">
                        <CheckCircle class="mr-2 h-4 w-4" />
                        {{ t('ui.admin.prescriptions.mark_as_dispensed') }}
                    </Button>
                    <Button v-if="prescription.is_renewable" variant="outline" @click="renewPrescription">
                        <RotateCw class="mr-2 h-4 w-4" />
                        {{ t('ui.admin.prescriptions.renew_prescription') }}
                    </Button>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
