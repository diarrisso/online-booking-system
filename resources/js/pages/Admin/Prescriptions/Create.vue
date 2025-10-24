<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Plus, Save } from 'lucide-vue-next';

interface UserRef {
    id: number;
    user?: { name?: string | null } | null;
}

const props = defineProps<{ patients: UserRef[]; doctors: UserRef[] }>();

const form = useForm({
    patient_id: '' as number | string,
    doctor_id: '' as number | string,
    prescription_date: new Date().toISOString().split('T')[0],
    prescription_type: 'initial',
    medications: [{ name: '', dosage: '', frequency: '', duration: '', instructions: '' }] as Array<{
        name: string;
        dosage: string;
        frequency: string;
        duration?: string;
        instructions?: string;
    }>,
    general_instructions: '',
    is_renewable: false,
});

const addMedication = (): void => {
    form.medications.push({ name: '', dosage: '', frequency: '', duration: '', instructions: '' });
};

const submit = (): void => {
    form.post(route('admin.prescriptions.store'), { preserveScroll: true });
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
                <!-- Infos principales -->
                <Card>
                    <CardHeader><CardTitle>Informations</CardTitle></CardHeader>
                    <CardContent class="grid gap-4">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div class="space-y-2">
                                <Label>Patient *</Label>
                                <Select v-model="form.patient_id">
                                    <SelectTrigger>
                                        <SelectValue placeholder="Sélectionner un patient" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="p in patients" :key="p.id" :value="p.id">{{
                                            p.user?.name ?? `Patient #${p.id}`
                                        }}</SelectItem>
                                    </SelectContent>
                                </Select>
                                <div v-if="form.errors.patient_id" class="text-sm text-red-500">{{ form.errors.patient_id }}</div>
                            </div>
                            <div class="space-y-2">
                                <Label>Médecin *</Label>
                                <Select v-model="form.doctor_id">
                                    <SelectTrigger>
                                        <SelectValue placeholder="Sélectionner un médecin" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="d in doctors" :key="d.id" :value="d.id">{{
                                            d.user?.name ?? `Médecin #${d.id}`
                                        }}</SelectItem>
                                    </SelectContent>
                                </Select>
                                <div v-if="form.errors.doctor_id" class="text-sm text-red-500">{{ form.errors.doctor_id }}</div>
                            </div>
                            <div class="space-y-2">
                                <Label>Date *</Label>
                                <Input type="date" v-model="form.prescription_date" />
                                <div v-if="form.errors.prescription_date" class="text-sm text-red-500">{{ form.errors.prescription_date }}</div>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Médicaments -->
                <Card>
                    <CardHeader><CardTitle>Médicaments</CardTitle></CardHeader>
                    <CardContent class="space-y-4">
                        <div v-for="(med, idx) in form.medications" :key="idx" class="space-y-2 rounded border p-4">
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
