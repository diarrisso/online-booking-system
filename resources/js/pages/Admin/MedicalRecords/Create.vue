<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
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
    appointment_id: null,
    visit_date: new Date().toISOString().split('T')[0],
    chief_complaint: '',
    history_of_present_illness: '',
    physical_examination: '',
    diagnosis: '',
    diagnosis_code: '',
    treatment_plan: '',
    follow_up_date: '',
    follow_up_instructions: '',
    referral_needed: false,
    referral_specialty: '',
    referral_notes: '',
    lab_tests_ordered: '',
    imaging_ordered: '',
    vital_signs: {},
    height: '',
    weight: '',
    allergies_noted: '',
    current_medications: '',
    private_notes: '',
    patient_consent_given: false,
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
                    <Button variant="outline" size="sm" @click="router.visit(route('admin.medical-records.index'))">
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
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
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
                                    <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">Dr. {{ doctor.user.name }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label for="visit_date">Date de Visite *</Label>
                            <Input id="visit_date" v-model="form.visit_date" type="date" required />
                        </div>

                        <div class="space-y-2">
                            <Label for="chief_complaint">Motif de Consultation *</Label>
                            <Input id="chief_complaint" v-model="form.chief_complaint" placeholder="Ex: Douleur abdominale" required />
                        </div>

                        <div class="space-y-2">
                            <Label for="history_of_present_illness">Histoire de la Maladie</Label>
                            <Textarea
                                id="history_of_present_illness"
                                v-model="form.history_of_present_illness"
                                placeholder="Décrire l'histoire de la maladie actuelle..."
                                rows="3"
                            />
                        </div>

                        <div class="space-y-2">
                            <Label for="physical_examination">Examen Physique</Label>
                            <Textarea
                                id="physical_examination"
                                v-model="form.physical_examination"
                                placeholder="Résultats de l'examen physique..."
                                rows="3"
                            />
                        </div>

                        <div class="space-y-2">
                            <Label for="diagnosis">Diagnostic</Label>
                            <Textarea id="diagnosis" v-model="form.diagnosis" placeholder="Diagnostic du médecin..." rows="3" />
                        </div>

                        <div class="space-y-2">
                            <Label for="treatment_plan">Plan de Traitement</Label>
                            <Textarea id="treatment_plan" v-model="form.treatment_plan" placeholder="Plan de traitement recommandé..." rows="3" />
                        </div>

                        <div class="space-y-2">
                            <Label for="private_notes">Notes Privées</Label>
                            <Textarea id="private_notes" v-model="form.private_notes" placeholder="Notes privées du médecin..." rows="2" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Actions -->
                <div class="flex justify-end gap-4">
                    <Button type="button" variant="outline" @click="router.visit(route('admin.medical-records.index'))"> Annuler </Button>
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? 'Enregistrement...' : 'Enregistrer' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
