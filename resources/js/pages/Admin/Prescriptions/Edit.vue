<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { ArrowLeft, Save, Plus, Trash2 } from 'lucide-vue-next';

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
        instructions: ''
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
    <Head title="Modifier Ordonnance" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="sm" @click="router.visit(route('admin.prescriptions.show', prescription.id))">
                    <ArrowLeft class="h-4 w-4" />
                </Button>
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Modifier Ordonnance</h1>
                    <p class="text-muted-foreground">{{ prescription.prescription_number }}</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <Card>
                    <CardHeader><CardTitle>Informations de Base</CardTitle></CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="patient_id">Patient *</Label>
                                <select id="patient_id" v-model="form.patient_id" class="w-full rounded-md border px-3 py-2" required>
                                    <option v-for="p in patients" :key="p.id" :value="p.id">{{ p.user.name }}</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <Label for="doctor_id">Médecin *</Label>
                                <select id="doctor_id" v-model="form.doctor_id" class="w-full rounded-md border px-3 py-2" required>
                                    <option v-for="d in doctors" :key="d.id" :value="d.id">Dr. {{ d.user.name }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div class="space-y-2">
                                <Label for="prescription_date">Date *</Label>
                                <Input id="prescription_date" v-model="form.prescription_date" type="date" required />
                            </div>
                            <div class="space-y-2">
                                <Label for="valid_until">Valide jusqu'au</Label>
                                <Input id="valid_until" v-model="form.valid_until" type="date" />
                            </div>
                            <div class="space-y-2">
                                <Label for="prescription_type">Type *</Label>
                                <select id="prescription_type" v-model="form.prescription_type" class="w-full rounded-md border px-3 py-2">
                                    <option value="initial">Initial</option>
                                    <option value="renewal">Renouvellement</option>
                                    <option value="chronic">Chronique</option>
                                    <option value="acute">Aigu</option>
                                    <option value="preventive">Préventif</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="status">Statut *</Label>
                                <select id="status" v-model="form.status" class="w-full rounded-md border px-3 py-2">
                                    <option value="active">Actif</option>
                                    <option value="dispensed">Délivré</option>
                                    <option value="cancelled">Annulé</option>
                                    <option value="expired">Expiré</option>
                                </select>
                            </div>
                            <div class="flex items-center gap-2 pt-6">
                                <input type="checkbox" id="is_renewable" v-model="form.is_renewable" class="h-4 w-4" />
                                <Label for="is_renewable">Ordonnance renouvelable</Label>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Medications -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center justify-between">
                            <CardTitle>Médicaments</CardTitle>
                            <Button type="button" variant="outline" size="sm" @click="addMedication">
                                <Plus class="mr-2 h-4 w-4" />
                                Ajouter un médicament
                            </Button>
                        </div>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div
                            v-for="(med, idx) in form.medications"
                            :key="idx"
                            class="border rounded-lg p-4 space-y-3 relative"
                        >
                            <Button
                                type="button"
                                variant="ghost"
                                size="sm"
                                class="absolute top-2 right-2"
                                @click="removeMedication(idx)"
                            >
                                <Trash2 class="h-4 w-4" />
                            </Button>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <Label>Nom du médicament *</Label>
                                    <Input v-model="med.name" required />
                                </div>
                                <div class="space-y-2">
                                    <Label>Dosage *</Label>
                                    <Input v-model="med.dosage" placeholder="Ex: 500mg" required />
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <Label>Fréquence *</Label>
                                    <Input v-model="med.frequency" placeholder="Ex: 3 fois/jour" required />
                                </div>
                                <div class="space-y-2">
                                    <Label>Durée</Label>
                                    <Input v-model="med.duration" placeholder="Ex: 7 jours" />
                                </div>
                            </div>

                            <div class="space-y-2">
                                <Label>Instructions</Label>
                                <Textarea v-model="med.instructions" rows="2" placeholder="Instructions spécifiques..." />
                            </div>
                        </div>

                        <div v-if="form.medications.length === 0" class="text-center py-8 text-muted-foreground">
                            Aucun médicament ajouté
                        </div>
                    </CardContent>
                </Card>

                <!-- Instructions -->
                <Card>
                    <CardHeader><CardTitle>Instructions et Avertissements</CardTitle></CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="general_instructions">Instructions Générales</Label>
                            <Textarea id="general_instructions" v-model="form.general_instructions" rows="3" />
                        </div>
                        <div class="space-y-2">
                            <Label for="warnings">Avertissements</Label>
                            <Textarea id="warnings" v-model="form.warnings" rows="2" />
                        </div>
                    </CardContent>
                </Card>

                <div class="flex justify-end gap-4">
                    <Button type="button" variant="outline" @click="router.visit(route('admin.prescriptions.show', prescription.id))">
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
