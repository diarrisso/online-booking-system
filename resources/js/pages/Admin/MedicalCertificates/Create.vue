<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { useI18n } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save } from 'lucide-vue-next';

const { t } = useI18n();

interface Props {
    patients?: any[];
    doctors?: any[];
    medicalRecords?: any[];
    patientId?: number;
    medicalRecordId?: number;
}

const props = defineProps<Props>();

const form = useForm({
    patient_id: props.patientId || '',
    doctor_id: '',
    medical_record_id: props.medicalRecordId || '',
    certificate_type: 'sick_leave',
    issue_date: new Date().toISOString().split('T')[0],
    valid_from: '',
    valid_until: '',
    duration_days: '',
    diagnosis_summary: '',
    recommendations: '',
    restrictions: '',
    additional_notes: '',
    patient_consent: true,
});

const submit = () => {
    form.post(route('admin.medical-certificates.store'));
};
</script>

<template>
    <Head :title="t('ui.admin.medical_certificates.create')" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="sm" @click="router.visit(route('admin.medical-certificates.index'))">
                    <ArrowLeft class="h-4 w-4" />
                </Button>
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.admin.medical_certificates.create') }}</h1>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <Card>
                    <CardHeader
                        ><CardTitle>{{ t('ui.admin.invoices.information') }}</CardTitle></CardHeader
                    >
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="patient_id">{{ t('ui.admin.medical_certificates.patient') }} *</Label>
                                <select id="patient_id" v-model="form.patient_id" class="w-full rounded-md border px-3 py-2" required>
                                    <option value="">{{ t('ui.actions.select') }}</option>
                                    <option v-for="p in patients" :key="p.id" :value="p.id">{{ p.user.name }}</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <Label for="doctor_id">{{ t('ui.admin.medical_certificates.doctor') }} *</Label>
                                <select id="doctor_id" v-model="form.doctor_id" class="w-full rounded-md border px-3 py-2" required>
                                    <option value="">{{ t('ui.actions.select') }}</option>
                                    <option v-for="d in doctors" :key="d.id" :value="d.id">Dr. {{ d.user.name }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="certificate_type">{{ t('ui.admin.medical_certificates.certificate_type') }} *</Label>
                                <select id="certificate_type" v-model="form.certificate_type" class="w-full rounded-md border px-3 py-2">
                                    <option value="sick_leave">{{ t('ui.admin.medical_certificates.type_sick_leave') }}</option>
                                    <option value="fitness_to_work">{{ t('ui.admin.medical_certificates.type_fitness_to_work') }}</option>
                                    <option value="sports">{{ t('ui.admin.medical_certificates.type_sports') }}</option>
                                    <option value="school">{{ t('ui.admin.medical_certificates.type_school') }}</option>
                                    <option value="general">{{ t('ui.admin.medical_certificates.type_general') }}</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <Label for="issue_date">{{ t('ui.admin.medical_certificates.issue_date') }} *</Label>
                                <Input id="issue_date" v-model="form.issue_date" type="date" required />
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div class="space-y-2">
                                <Label for="valid_from">{{ t('ui.admin.hospitalizations.valid_from') }}</Label>
                                <Input id="valid_from" v-model="form.valid_from" type="date" />
                            </div>
                            <div class="space-y-2">
                                <Label for="valid_until">{{ t('ui.admin.medical_certificates.valid_until') }}</Label>
                                <Input id="valid_until" v-model="form.valid_until" type="date" />
                            </div>
                            <div class="space-y-2">
                                <Label for="duration_days">{{ t('ui.admin.hospitalizations.duration') }}</Label>
                                <Input id="duration_days" v-model="form.duration_days" type="number" />
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label for="diagnosis_summary">{{ t('ui.admin.hospitalizations.diagnosis_summary') }}</Label>
                            <Textarea id="diagnosis_summary" v-model="form.diagnosis_summary" rows="2" />
                        </div>

                        <div class="space-y-2">
                            <Label for="recommendations">{{ t('ui.admin.hospitalizations.recommendations') }}</Label>
                            <Textarea id="recommendations" v-model="form.recommendations" rows="2" />
                        </div>
                    </CardContent>
                </Card>

                <div class="flex justify-end gap-4">
                    <Button type="button" variant="outline" @click="router.visit(route('admin.medical-certificates.index'))">
                        {{ t('ui.actions.cancel') }}
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? t('ui.admin.invoices.saving') : t('ui.actions.save') }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
