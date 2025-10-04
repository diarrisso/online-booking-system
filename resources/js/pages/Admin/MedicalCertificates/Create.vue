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
    <Head title="Nouveau Certificat Médical" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="sm" @click="router.visit(route('admin.medical-certificates.index'))">
                    <ArrowLeft class="h-4 w-4" />
                </Button>
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Nouveau Certificat Médical</h1>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <Card>
                    <CardHeader><CardTitle>Informations du Certificat</CardTitle></CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="patient_id">Patient *</Label>
                                <select id="patient_id" v-model="form.patient_id" class="w-full rounded-md border px-3 py-2" required>
                                    <option value="">Sélectionner</option>
                                    <option v-for="p in patients" :key="p.id" :value="p.id">{{ p.user.name }}</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <Label for="doctor_id">Médecin *</Label>
                                <select id="doctor_id" v-model="form.doctor_id" class="w-full rounded-md border px-3 py-2" required>
                                    <option value="">Sélectionner</option>
                                    <option v-for="d in doctors" :key="d.id" :value="d.id">Dr. {{ d.user.name }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="certificate_type">Type *</Label>
                                <select id="certificate_type" v-model="form.certificate_type" class="w-full rounded-md border px-3 py-2">
                                    <option value="sick_leave">Arrêt de travail</option>
                                    <option value="fitness_to_work">Aptitude au travail</option>
                                    <option value="sports">Certificat sport</option>
                                    <option value="school">Certificat scolaire</option>
                                    <option value="general">Général</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <Label for="issue_date">Date d'émission *</Label>
                                <Input id="issue_date" v-model="form.issue_date" type="date" required />
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div class="space-y-2">
                                <Label for="valid_from">Valide du</Label>
                                <Input id="valid_from" v-model="form.valid_from" type="date" />
                            </div>
                            <div class="space-y-2">
                                <Label for="valid_until">Valide jusqu'au</Label>
                                <Input id="valid_until" v-model="form.valid_until" type="date" />
                            </div>
                            <div class="space-y-2">
                                <Label for="duration_days">Durée (jours)</Label>
                                <Input id="duration_days" v-model="form.duration_days" type="number" />
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label for="diagnosis_summary">Résumé du diagnostic</Label>
                            <Textarea id="diagnosis_summary" v-model="form.diagnosis_summary" rows="2" />
                        </div>

                        <div class="space-y-2">
                            <Label for="recommendations">Recommandations</Label>
                            <Textarea id="recommendations" v-model="form.recommendations" rows="2" />
                        </div>
                    </CardContent>
                </Card>

                <div class="flex justify-end gap-4">
                    <Button type="button" variant="outline" @click="router.visit(route('admin.medical-certificates.index'))">
                        Annuler
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? 'Enregistrement...' : 'Enregistrer' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
