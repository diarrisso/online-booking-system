<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { useI18n } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Plus, Save, Trash2 } from 'lucide-vue-next';

const { t } = useI18n();

interface Props {
    prescription: any;
    patients?: any[];
    doctors?: any[];
    medicalRecords?: any[];
}

const props = defineProps<Props>();

const form = useForm({
    patient_id: props.prescription.patient_id,
    doctor_id: props.prescription.doctor_id,
    medical_record_id: props.prescription.medical_record_id || '',
    prescription_date: props.prescription.prescription_date,
    valid_until: props.prescription.valid_until || '',
    prescription_type: props.prescription.prescription_type,
    is_renewable: props.prescription.is_renewable,
    medications: props.prescription.medications || [],
    general_instructions: props.prescription.general_instructions || '',
    warnings: props.prescription.warnings || '',
    status: props.prescription.status,
});

const addMedication = () => {
    form.medications.push({
        name: '',
        dosage: '',
        frequency: '',
        duration: '',
        instructions: '',
    });
};

const removeMedication = (index: number) => {
    form.medications.splice(index, 1);
};

const submit = () => {
    form.put(route('admin.prescriptions.update', props.prescription.id), {
        onSuccess: () => {
            router.visit(route('admin.prescriptions.show', props.prescription.id));
        },
    });
};
</script>

<template>
    <Head :title="t('ui.admin.prescriptions.edit')" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="sm" @click="router.visit(route('admin.prescriptions.show', prescription.id))">
                    <ArrowLeft class="h-4 w-4" />
                </Button>
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.admin.prescriptions.edit') }}</h1>
                    <p class="text-muted-foreground">{{ prescription.prescription_number }}</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <Card>
                    <CardHeader
                        ><CardTitle>{{ t('ui.labels.information') }}</CardTitle></CardHeader
                    >
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="patient_id">{{ t('ui.admin.prescriptions.patient') }} *</Label>
                                <select id="patient_id" v-model="form.patient_id" class="w-full rounded-md border px-3 py-2" required>
                                    <option v-for="p in patients" :key="p.id" :value="p.id">{{ p.user.name }}</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <Label for="doctor_id">{{ t('ui.admin.prescriptions.doctor') }} *</Label>
                                <select id="doctor_id" v-model="form.doctor_id" class="w-full rounded-md border px-3 py-2" required>
                                    <option v-for="d in doctors" :key="d.id" :value="d.id">Dr. {{ d.user.name }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div class="space-y-2">
                                <Label for="prescription_date">{{ t('ui.admin.prescriptions.prescription_date') }} *</Label>
                                <Input id="prescription_date" v-model="form.prescription_date" type="date" required />
                            </div>
                            <div class="space-y-2">
                                <Label for="valid_until">{{ t('ui.admin.prescriptions.valid_until') }}</Label>
                                <Input id="valid_until" v-model="form.valid_until" type="date" />
                            </div>
                            <div class="space-y-2">
                                <Label for="prescription_type">{{ t('ui.labels.type') }} *</Label>
                                <select id="prescription_type" v-model="form.prescription_type" class="w-full rounded-md border px-3 py-2">
                                    <option value="initial">{{ t('ui.admin.prescriptions.type_initial') }}</option>
                                    <option value="renewal">{{ t('ui.admin.prescriptions.type_renewal') }}</option>
                                    <option value="chronic">{{ t('ui.admin.prescriptions.type_chronic') }}</option>
                                    <option value="acute">{{ t('ui.admin.prescriptions.type_acute') }}</option>
                                    <option value="preventive">{{ t('ui.admin.prescriptions.type_preventive') }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="status">{{ t('ui.labels.status') }} *</Label>
                                <select id="status" v-model="form.status" class="w-full rounded-md border px-3 py-2">
                                    <option value="active">{{ t('ui.admin.prescriptions.status_active') }}</option>
                                    <option value="dispensed">{{ t('ui.admin.prescriptions.status_dispensed') }}</option>
                                    <option value="cancelled">{{ t('ui.admin.prescriptions.status_cancelled') }}</option>
                                    <option value="expired">{{ t('ui.admin.prescriptions.status_expired') }}</option>
                                </select>
                            </div>
                            <div class="flex items-center gap-2 pt-6">
                                <input type="checkbox" id="is_renewable" v-model="form.is_renewable" class="h-4 w-4" />
                                <Label for="is_renewable">{{ t('ui.admin.prescriptions.renewable') }}</Label>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Medications -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center justify-between">
                            <CardTitle>{{ t('ui.admin.prescriptions.medications') }}</CardTitle>
                            <Button type="button" variant="outline" size="sm" @click="addMedication">
                                <Plus class="mr-2 h-4 w-4" />
                                {{ t('ui.admin.prescriptions.add_medication') }}
                            </Button>
                        </div>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div v-for="(med, idx) in form.medications" :key="idx" class="relative space-y-3 rounded-lg border p-4">
                            <Button type="button" variant="ghost" size="sm" class="absolute right-2 top-2" @click="removeMedication(idx)">
                                <Trash2 class="h-4 w-4" />
                            </Button>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <Label>{{ t('ui.admin.prescriptions.medication_name') }} *</Label>
                                    <Input v-model="med.name" required />
                                </div>
                                <div class="space-y-2">
                                    <Label>{{ t('ui.admin.prescriptions.dosage') }} *</Label>
                                    <Input v-model="med.dosage" placeholder="Ex: 500mg" required />
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <Label>{{ t('ui.admin.prescriptions.frequency') }} *</Label>
                                    <Input v-model="med.frequency" placeholder="Ex: 3 fois/jour" required />
                                </div>
                                <div class="space-y-2">
                                    <Label>{{ t('ui.admin.prescriptions.duration') }}</Label>
                                    <Input v-model="med.duration" placeholder="Ex: 7 jours" />
                                </div>
                            </div>

                            <div class="space-y-2">
                                <Label>{{ t('ui.admin.prescriptions.instructions') }}</Label>
                                <Textarea v-model="med.instructions" rows="2" :placeholder="t('ui.admin.prescriptions.specific_instructions')" />
                            </div>
                        </div>

                        <div v-if="form.medications.length === 0" class="py-8 text-center text-muted-foreground">
                            {{ t('ui.admin.prescriptions.no_medications') }}
                        </div>
                    </CardContent>
                </Card>

                <!-- Instructions -->
                <Card>
                    <CardHeader
                        ><CardTitle>{{ t('ui.admin.prescriptions.instructions_and_warnings') }}</CardTitle></CardHeader
                    >
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="general_instructions">{{ t('ui.admin.prescriptions.general_instructions') }}</Label>
                            <Textarea id="general_instructions" v-model="form.general_instructions" rows="3" />
                        </div>
                        <div class="space-y-2">
                            <Label for="warnings">{{ t('ui.admin.prescriptions.warnings') }}</Label>
                            <Textarea id="warnings" v-model="form.warnings" rows="2" />
                        </div>
                    </CardContent>
                </Card>

                <div class="flex justify-end gap-4">
                    <Button type="button" variant="outline" @click="router.visit(route('admin.prescriptions.show', prescription.id))">
                        {{ t('ui.actions.cancel') }}
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? t('ui.admin.prescriptions.saving') : t('ui.actions.save') }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
