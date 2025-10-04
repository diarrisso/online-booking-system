<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { ArrowLeft, Save, Plus } from 'lucide-vue-next';

const form = useForm({
    patient_id: '',
    doctor_id: '',
    prescription_date: new Date().toISOString().split('T')[0],
    prescription_type: 'initial',
    medications: [{
        name: '',
        dosage: '',
        frequency: '',
        duration: '',
        instructions: ''
    }],
    general_instructions: '',
    is_renewable: false
});

const addMedication = () => {
    form.medications.push({ name: '', dosage: '', frequency: '', duration: '', instructions: '' });
};

const submit = () => {
    form.post(route('admin.prescriptions.store'));
};
</script>

<template>
    <Head title="Nouvelle Ordonnance" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="sm" @click="router.visit(route('admin.prescriptions.index'))">
                    <ArrowLeft class="h-4 w-4" />
                </Button>
                <h1 class="text-3xl font-bold">Nouvelle Ordonnance</h1>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <Card>
                    <CardHeader><CardTitle>Médicaments</CardTitle></CardHeader>
                    <CardContent class="space-y-4">
                        <div v-for="(med, idx) in form.medications" :key="idx" class="border p-4 rounded space-y-2">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <Label>Nom du médicament *</Label>
                                    <Input v-model="med.name" required />
                                </div>
                                <div class="space-y-2">
                                    <Label>Dosage *</Label>
                                    <Input v-model="med.dosage" required />
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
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
                        <Button type="button" variant="outline" @click="addMedication">
                            <Plus class="mr-2 h-4 w-4" />
                            Ajouter un médicament
                        </Button>
                    </CardContent>
                </Card>

                <div class="flex justify-end gap-4">
                    <Button type="button" variant="outline" @click="router.visit(route('admin.prescriptions.index'))">Annuler</Button>
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        Enregistrer
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
