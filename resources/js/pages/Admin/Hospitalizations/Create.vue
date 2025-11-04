<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { AlertCircle, ArrowLeft, Save } from 'lucide-vue-next';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';

const { t: $t } = useI18n();

interface Patient {
    id: number;
    user: {
        name: string;
        email: string;
    };
}

interface Doctor {
    id: number;
    user: {
        name: string;
    };
    specialization: string;
}

interface Room {
    id: number;
    room_number: string;
    room_type: string;
    department: {
        name: string;
    };
}

interface Props {
    patients: Patient[];
    doctors: Doctor[];
    rooms: Room[];
}

const props = defineProps<Props>();

const form = useForm({
    patient_id: null as number | null,
    room_id: null as number | null,
    admitting_doctor_id: null as number | null,
    attending_doctor_id: null as number | null,
    admission_datetime: '',
    expected_discharge_date: '',
    admission_reason: '',
    diagnosis: '',
    treatment_plan: '',
    admission_type: 'scheduled' as 'emergency' | 'scheduled' | 'transfer' | 'observation',
    isolation_required: false,
    special_requirements: '',
});

const availableRooms = computed(() => {
    return props.rooms.filter((room) => room.room_type);
});

const submit = () => {
    // If attending doctor is "same", set it to null (backend will handle default)
    const formData = {
        ...form.data(),
        attending_doctor_id: form.attending_doctor_id === 'same' ? null : form.attending_doctor_id,
    };

    form.post(route('admin.hospitalizations.store'), {
        data: formData,
        onSuccess: () => {
            // Redirect handled by controller
        },
    });
};

const cancel = () => {
    router.visit(route('admin.hospitalizations.index'));
};
</script>

<template>
    <Head title="Nouvelle Admission" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <Button @click="cancel" variant="ghost" size="sm">
                            <ArrowLeft class="h-4 w-4" />
                        </Button>
                        <h1 class="text-3xl font-bold tracking-tight">Nouvelle Admission</h1>
                    </div>
                    <p class="text-muted-foreground">Enregistrer une nouvelle hospitalisation</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Patient & Room Selection -->
                <Card>
                    <CardHeader>
                        <CardTitle>Informations Générales</CardTitle>
                        <CardDescription>Sélectionnez le patient et la chambre</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid gap-4 md:grid-cols-2">
                            <!-- Patient -->
                            <div class="space-y-2">
                                <Label for="patient_id">Patient *</Label>
                                <Select v-model="form.patient_id" required>
                                    <SelectTrigger id="patient_id" :class="{ 'border-red-500': form.errors.patient_id }">
                                        <SelectValue placeholder="Sélectionner un patient" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="patient in patients" :key="patient.id" :value="patient.id.toString()">
                                            {{ patient.user.name }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <p v-if="form.errors.patient_id" class="text-sm text-red-500">{{ form.errors.patient_id }}</p>
                            </div>

                            <!-- Room -->
                            <div class="space-y-2">
                                <Label for="room_id">Chambre *</Label>
                                <Select v-model="form.room_id" required>
                                    <SelectTrigger id="room_id" :class="{ 'border-red-500': form.errors.room_id }">
                                        <SelectValue placeholder="Sélectionner une chambre" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="room in availableRooms" :key="room.id" :value="room.id.toString()">
                                            {{ room.room_number }} - {{ room.department.name }} ({{ room.room_type }})
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <p v-if="form.errors.room_id" class="text-sm text-red-500">{{ form.errors.room_id }}</p>
                            </div>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            <!-- Admitting Doctor -->
                            <div class="space-y-2">
                                <Label for="admitting_doctor_id">Médecin Admettant *</Label>
                                <Select v-model="form.admitting_doctor_id" required>
                                    <SelectTrigger id="admitting_doctor_id" :class="{ 'border-red-500': form.errors.admitting_doctor_id }">
                                        <SelectValue placeholder="Sélectionner un médecin" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="doctor in doctors" :key="doctor.id" :value="doctor.id.toString()">
                                            Dr. {{ doctor.user.name }} ({{ doctor.specialization }})
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <p v-if="form.errors.admitting_doctor_id" class="text-sm text-red-500">
                                    {{ form.errors.admitting_doctor_id }}
                                </p>
                            </div>

                            <!-- Attending Doctor (Optional) -->
                            <div class="space-y-2">
                                <Label for="attending_doctor_id">Médecin Traitant (Optionnel)</Label>
                                <Select v-model="form.attending_doctor_id">
                                    <SelectTrigger id="attending_doctor_id">
                                        <SelectValue placeholder="Sélectionner un médecin" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="same">Même que médecin admettant</SelectItem>
                                        <SelectItem v-for="doctor in doctors" :key="doctor.id" :value="doctor.id.toString()">
                                            Dr. {{ doctor.user.name }} ({{ doctor.specialization }})
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Admission Details -->
                <Card>
                    <CardHeader>
                        <CardTitle>Détails de l'Admission</CardTitle>
                        <CardDescription>Informations sur l'admission et les dates</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid gap-4 md:grid-cols-2">
                            <!-- Admission DateTime -->
                            <div class="space-y-2">
                                <Label for="admission_datetime">Date et Heure d'Admission *</Label>
                                <Input
                                    id="admission_datetime"
                                    v-model="form.admission_datetime"
                                    type="datetime-local"
                                    required
                                    :class="{ 'border-red-500': form.errors.admission_datetime }"
                                />
                                <p v-if="form.errors.admission_datetime" class="text-sm text-red-500">{{ form.errors.admission_datetime }}</p>
                            </div>

                            <!-- Expected Discharge Date -->
                            <div class="space-y-2">
                                <Label for="expected_discharge_date">Date de Sortie Prévue</Label>
                                <Input id="expected_discharge_date" v-model="form.expected_discharge_date" type="date" />
                                <p v-if="form.errors.expected_discharge_date" class="text-sm text-red-500">
                                    {{ form.errors.expected_discharge_date }}
                                </p>
                            </div>
                        </div>

                        <!-- Admission Type -->
                        <div class="space-y-2">
                            <Label for="admission_type">Type d'Admission *</Label>
                            <Select v-model="form.admission_type" required>
                                <SelectTrigger id="admission_type" :class="{ 'border-red-500': form.errors.admission_type }">
                                    <SelectValue placeholder="Sélectionner le type" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="emergency">Urgence</SelectItem>
                                    <SelectItem value="scheduled">Programmée</SelectItem>
                                    <SelectItem value="transfer">Transfert</SelectItem>
                                    <SelectItem value="observation">Observation</SelectItem>
                                </SelectContent>
                            </Select>
                            <p v-if="form.errors.admission_type" class="text-sm text-red-500">{{ form.errors.admission_type }}</p>
                        </div>

                        <!-- Admission Reason -->
                        <div class="space-y-2">
                            <Label for="admission_reason">Raison de l'Admission *</Label>
                            <Textarea
                                id="admission_reason"
                                v-model="form.admission_reason"
                                placeholder="Décrivez la raison de l'admission..."
                                rows="3"
                                required
                                :class="{ 'border-red-500': form.errors.admission_reason }"
                            />
                            <p v-if="form.errors.admission_reason" class="text-sm text-red-500">{{ form.errors.admission_reason }}</p>
                        </div>

                        <!-- Diagnosis -->
                        <div class="space-y-2">
                            <Label for="diagnosis">Diagnostic Initial</Label>
                            <Textarea
                                id="diagnosis"
                                v-model="form.diagnosis"
                                placeholder="Diagnostic initial du patient..."
                                rows="3"
                                :class="{ 'border-red-500': form.errors.diagnosis }"
                            />
                            <p v-if="form.errors.diagnosis" class="text-sm text-red-500">{{ form.errors.diagnosis }}</p>
                        </div>

                        <!-- Treatment Plan -->
                        <div class="space-y-2">
                            <Label for="treatment_plan">Plan de Traitement</Label>
                            <Textarea
                                id="treatment_plan"
                                v-model="form.treatment_plan"
                                placeholder="Plan de traitement prévu..."
                                rows="4"
                                :class="{ 'border-red-500': form.errors.treatment_plan }"
                            />
                            <p v-if="form.errors.treatment_plan" class="text-sm text-red-500">{{ form.errors.treatment_plan }}</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Special Requirements -->
                <Card>
                    <CardHeader>
                        <CardTitle>Exigences Spéciales</CardTitle>
                        <CardDescription>Informations supplémentaires sur les besoins du patient</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <!-- Isolation Required -->
                        <div class="flex items-center space-x-2">
                            <Checkbox id="isolation_required" v-model:checked="form.isolation_required" />
                            <Label for="isolation_required" class="cursor-pointer font-normal">
                                <div class="flex items-center gap-2">
                                    <AlertCircle class="h-4 w-4 text-orange-500" />
                                    <span>Isolation requise</span>
                                </div>
                            </Label>
                        </div>

                        <!-- Special Requirements -->
                        <div class="space-y-2">
                            <Label for="special_requirements">Exigences Spéciales</Label>
                            <Textarea
                                id="special_requirements"
                                v-model="form.special_requirements"
                                placeholder="Allergies, équipement spécial, restrictions alimentaires, etc..."
                                rows="4"
                            />
                        </div>
                    </CardContent>
                </Card>

                <!-- Actions -->
                <div class="flex justify-end gap-2">
                    <Button @click="cancel" type="button" variant="outline" :disabled="form.processing">Annuler</Button>
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? 'Enregistrement...' : "Enregistrer l'Admission" }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
