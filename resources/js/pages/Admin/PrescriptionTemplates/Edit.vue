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
    prescriptionTemplate: any;
    doctors?: any[];
}

const props = defineProps<Props>();

const form = useForm({
    name: props.prescriptionTemplate.name || '',
    description: props.prescriptionTemplate.description || '',
    doctor_id: props.prescriptionTemplate.doctor_id || '',
    category: props.prescriptionTemplate.category || 'common',
    prescription_type: props.prescriptionTemplate.prescription_type || 'initial',
    is_renewable: props.prescriptionTemplate.is_renewable || false,
    is_public: props.prescriptionTemplate.is_public !== undefined ? props.prescriptionTemplate.is_public : true,
    is_active: props.prescriptionTemplate.is_active !== undefined ? props.prescriptionTemplate.is_active : true,
    medications: props.prescriptionTemplate.medications && props.prescriptionTemplate.medications.length > 0
        ? props.prescriptionTemplate.medications
        : [{
            name: '',
            dosage: '',
            frequency: '',
            duration: '',
            instructions: ''
        }],
    general_instructions: props.prescriptionTemplate.general_instructions || '',
    warnings: props.prescriptionTemplate.warnings || '',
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
    form.put(route('admin.prescription-templates.update', props.prescriptionTemplate.id));
};
</script>

<template>
    <Head title="Modifier Modèle d'Ordonnance" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="sm" @click="router.visit(route('admin.prescription-templates.index'))">
                    <ArrowLeft class="h-4 w-4" />
                </Button>
                <h1 class="text-3xl font-bold">Modifier Modèle d'Ordonnance</h1>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <Card>
                    <CardHeader><CardTitle>Informations du Modèle</CardTitle></CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label>Nom du modèle *</Label>
                            <Input v-model="form.name" placeholder="Ex: Antibiothérapie standard" required />
                        </div>
                        <div class="space-y-2">
                            <Label>Description</Label>
                            <Textarea v-model="form.description" rows="2" />
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label>Médecin (optionnel)</Label>
                                <select v-model="form.doctor_id" class="w-full rounded-md border px-3 py-2">
                                    <option value="">Tous les médecins</option>
                                    <option v-for="d in doctors" :key="d.id" :value="d.id">Dr. {{ d.user.name }}</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <Label>Catégorie</Label>
                                <select v-model="form.category" class="w-full rounded-md border px-3 py-2">
                                    <option value="common">Commun</option>
                                    <option value="chronic">Chronique</option>
                                    <option value="seasonal">Saisonnier</option>
                                    <option value="specialty">Spécialité</option>
                                    <option value="other">Autre</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" v-model="form.is_renewable" class="h-4 w-4" />
                                <Label>Renouvelable</Label>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="checkbox" v-model="form.is_public" class="h-4 w-4" />
                                <Label>Public</Label>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="checkbox" v-model="form.is_active" class="h-4 w-4" />
                                <Label>Actif</Label>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <div class="flex justify-between items-center">
                            <CardTitle>Médicaments</CardTitle>
                            <Button type="button" variant="outline" size="sm" @click="addMedication">
                                <Plus class="mr-2 h-4 w-4" />
                                Ajouter
                            </Button>
                        </div>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div v-for="(med, idx) in form.medications" :key="idx" class="border rounded p-4 relative">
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
                                    <Label>Médicament *</Label>
                                    <Input v-model="med.name" required />
                                </div>
                                <div class="space-y-2">
                                    <Label>Dosage *</Label>
                                    <Input v-model="med.dosage" required />
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 mt-3">
                                <div class="space-y-2">
                                    <Label>Fréquence *</Label>
                                    <Input v-model="med.frequency" required />
                                </div>
                                <div class="space-y-2">
                                    <Label>Durée</Label>
                                    <Input v-model="med.duration" />
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <div class="flex justify-end gap-4">
                    <Button type="button" variant="outline" @click="router.visit(route('admin.prescription-templates.index'))">Annuler</Button>
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        Enregistrer
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
