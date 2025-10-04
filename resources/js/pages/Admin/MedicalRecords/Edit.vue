<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { ArrowLeft, Save } from 'lucide-vue-next';

interface Props {
    medicalRecord: any;
    patients?: any[];
    doctors?: any[];
}

const props = defineProps<Props>();

const form = useForm({
    patient_id: props.medicalRecord.patient_id,
    doctor_id: props.medicalRecord.doctor_id,
    visit_date: props.medicalRecord.visit_date,
    chief_complaint: props.medicalRecord.chief_complaint || '',
    symptoms: props.medicalRecord.symptoms || '',
    diagnosis: props.medicalRecord.diagnosis || '',
    treatment_plan: props.medicalRecord.treatment_plan || '',
    notes: props.medicalRecord.notes || '',
});

const submit = () => {
    form.put(route('admin.medical-records.update', props.medicalRecord.id), {
        onSuccess: () => {
            router.visit(route('admin.medical-records.show', props.medicalRecord.id));
        },
    });
};
</script>

<template>
    <Head title="Modifier Dossier Médical" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button
                        variant="outline"
                        size="sm"
                        @click="router.visit(route('admin.medical-records.show', medicalRecord.id))"
                    >
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">Modifier Dossier Médical</h1>
                        <p class="text-muted-foreground">{{ medicalRecord.patient?.user?.name }}</p>
                    </div>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle>Informations de la Consultation</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="patient_id">Patient *</Label>
                                <select
                                    id="patient_id"
                                    v-model="form.patient_id"
                                    class="w-full rounded-md border border-input bg-background px-3 py-2"
                                    required
                                >
                                    <option v-for="patient in patients" :key="patient.id" :value="patient.id">
                                        {{ patient.user.name }}
                                    </option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <Label for="doctor_id">Médecin *</Label>
                                <select
                                    id="doctor_id"
                                    v-model="form.doctor_id"
                                    class="w-full rounded-md border border-input bg-background px-3 py-2"
                                    required
                                >
                                    <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                                        Dr. {{ doctor.user.name }}
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label for="visit_date">Date de Visite *</Label>
                            <Input
                                id="visit_date"
                                v-model="form.visit_date"
                                type="date"
                                required
                            />
                        </div>

                        <div class="space-y-2">
                            <Label for="chief_complaint">Motif de Consultation *</Label>
                            <Input
                                id="chief_complaint"
                                v-model="form.chief_complaint"
                                required
                            />
                        </div>

                        <div class="space-y-2">
                            <Label for="symptoms">Symptômes</Label>
                            <Textarea
                                id="symptoms"
                                v-model="form.symptoms"
                                rows="3"
                            />
                        </div>

                        <div class="space-y-2">
                            <Label for="diagnosis">Diagnostic</Label>
                            <Textarea
                                id="diagnosis"
                                v-model="form.diagnosis"
                                rows="3"
                            />
                        </div>

                        <div class="space-y-2">
                            <Label for="treatment_plan">Plan de Traitement</Label>
                            <Textarea
                                id="treatment_plan"
                                v-model="form.treatment_plan"
                                rows="3"
                            />
                        </div>

                        <div class="space-y-2">
                            <Label for="notes">Notes</Label>
                            <Textarea
                                id="notes"
                                v-model="form.notes"
                                rows="2"
                            />
                        </div>
                    </CardContent>
                </Card>

                <div class="flex justify-end gap-4">
                    <Button
                        type="button"
                        variant="outline"
                        @click="router.visit(route('admin.medical-records.show', medicalRecord.id))"
                    >
                        Annuler
                    </Button>
                    <Button
                        type="submit"
                        :disabled="form.processing"
                    >
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? 'Enregistrement...' : 'Enregistrer' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
