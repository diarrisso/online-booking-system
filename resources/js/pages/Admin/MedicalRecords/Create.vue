<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { ArrowLeft, Save } from 'lucide-vue-next';

interface Props {
    patients?: any[];
    doctors?: any[];
    patientId?: number;
}

const props = defineProps<Props>();

const form = useForm({
    patient_id: props.patientId || '',
    doctor_id: '',
    visit_date: new Date().toISOString().split('T')[0],
    chief_complaint: '',
    symptoms: '',
    diagnosis: '',
    treatment_plan: '',
    notes: '',
    vital_signs: {
        temperature: '',
        blood_pressure: '',
        heart_rate: '',
        weight: ''
    }
});

const submit = () => {
    form.post(route('admin.medical-records.store'), {
        onSuccess: () => {
            router.visit(route('admin.medical-records.index'));
        },
    });
};
</script>

<template>
    <Head title="Nouveau Dossier Médical" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button
                        variant="outline"
                        size="sm"
                        @click="router.visit(route('admin.medical-records.index'))"
                    >
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">Nouveau Dossier Médical</h1>
                        <p class="text-muted-foreground">Créer un nouveau dossier de consultation</p>
                    </div>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Informations Principales -->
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
                                    <option value="">Sélectionner un patient</option>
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
                                    <option value="">Sélectionner un médecin</option>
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
                                placeholder="Ex: Douleur abdominale"
                                required
                            />
                        </div>

                        <div class="space-y-2">
                            <Label for="symptoms">Symptômes</Label>
                            <Textarea
                                id="symptoms"
                                v-model="form.symptoms"
                                placeholder="Décrire les symptômes..."
                                rows="3"
                            />
                        </div>

                        <div class="space-y-2">
                            <Label for="diagnosis">Diagnostic</Label>
                            <Textarea
                                id="diagnosis"
                                v-model="form.diagnosis"
                                placeholder="Diagnostic du médecin..."
                                rows="3"
                            />
                        </div>

                        <div class="space-y-2">
                            <Label for="treatment_plan">Plan de Traitement</Label>
                            <Textarea
                                id="treatment_plan"
                                v-model="form.treatment_plan"
                                placeholder="Plan de traitement recommandé..."
                                rows="3"
                            />
                        </div>

                        <div class="space-y-2">
                            <Label for="notes">Notes</Label>
                            <Textarea
                                id="notes"
                                v-model="form.notes"
                                placeholder="Notes additionnelles..."
                                rows="2"
                            />
                        </div>
                    </CardContent>
                </Card>

                <!-- Actions -->
                <div class="flex justify-end gap-4">
                    <Button
                        type="button"
                        variant="outline"
                        @click="router.visit(route('admin.medical-records.index'))"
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
