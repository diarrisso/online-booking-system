<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import EncryptedField from '@/components/ui/EncryptedField.vue';
import { useI18n } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ArrowLeft, Edit, Trash2 } from 'lucide-vue-next';

const { t } = useI18n();

interface Props {
    medicalRecord: any;
}

const props = defineProps<Props>();

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const deleteRecord = () => {
    if (confirm(t('ui.admin.medical_records.delete_confirm'))) {
        router.delete(route('admin.medical-records.destroy', props.medicalRecord.id));
    }
};
</script>

<template>
    <Head :title="`${t('ui.admin.medical_records.title')} #${medicalRecord.id}`" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="outline" size="sm" @click="router.visit(route('admin.medical-records.index'))">
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.admin.medical_records.view') }}</h1>
                        <p class="text-muted-foreground">{{ medicalRecord.patient?.user?.name }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Button variant="outline" @click="router.visit(route('admin.medical-records.edit', medicalRecord.id))">
                        <Edit class="mr-2 h-4 w-4" />
                        {{ t('ui.actions.edit') }}
                    </Button>
                    <Button variant="destructive" @click="deleteRecord">
                        <Trash2 class="mr-2 h-4 w-4" />
                        {{ t('ui.actions.delete') }}
                    </Button>
                </div>
            </div>

            <!-- Patient Info -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.admin.patients.personal_information') }}</CardTitle>
                </CardHeader>
                <CardContent class="space-y-2">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.medical_records.patient') }}</p>
                            <p class="text-lg">{{ medicalRecord.patient?.user?.name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.medical_records.doctor') }}</p>
                            <p class="text-lg">Dr. {{ medicalRecord.doctor?.user?.name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">{{ t('ui.admin.medical_records.visit_date') }}</p>
                            <p class="text-lg">{{ formatDate(medicalRecord.visit_date) }}</p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Consultation Details -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.admin.medical_records.subtitle') }}</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <EncryptedField
                        v-if="medicalRecord.chief_complaint"
                        :value="medicalRecord.chief_complaint"
                        :label="t('ui.admin.medical_records.chief_complaint')"
                        variant="card"
                    />

                    <EncryptedField
                        v-if="medicalRecord.symptoms"
                        :value="medicalRecord.symptoms"
                        :label="t('ui.labels.description')"
                        variant="card"
                    />

                    <EncryptedField
                        v-if="medicalRecord.diagnosis"
                        :value="medicalRecord.diagnosis"
                        :label="t('ui.admin.medical_records.diagnosis')"
                        variant="card"
                    />

                    <EncryptedField
                        v-if="medicalRecord.treatment_plan"
                        :value="medicalRecord.treatment_plan"
                        :label="t('ui.hospitalizations.treatment_plan')"
                        variant="card"
                    />

                    <EncryptedField v-if="medicalRecord.notes" :value="medicalRecord.notes" :label="t('ui.labels.notes')" variant="card" />
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
