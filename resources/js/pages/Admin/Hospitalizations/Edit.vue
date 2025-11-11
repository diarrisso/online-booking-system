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

interface Hospitalization {
    id: number;
    patient: {
        user: {
            name: string;
        };
    };
    room: {
        id: number;
        room_number: string;
        department: {
            name: string;
        };
    };
    admitting_doctor: {
        user: {
            name: string;
        };
    };
    attending_doctor: {
        id: number;
        user: {
            name: string;
        };
    };
    room_id: number;
    attending_doctor_id: number;
    expected_discharge_date: string | null;
    diagnosis: string | null;
    treatment_plan: string | null;
    isolation_required: boolean;
    special_requirements: string | null;
    notes: string | null;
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
    status: string;
    department: {
        name: string;
    };
}

interface Props {
    hospitalization: Hospitalization;
    doctors: Doctor[];
    rooms: Room[];
}

const props = defineProps<Props>();

const form = useForm({
    room_id: props.hospitalization.room_id,
    attending_doctor_id: props.hospitalization.attending_doctor_id,
    expected_discharge_date: props.hospitalization.expected_discharge_date || '',
    diagnosis: props.hospitalization.diagnosis || '',
    treatment_plan: props.hospitalization.treatment_plan || '',
    isolation_required: props.hospitalization.isolation_required,
    special_requirements: props.hospitalization.special_requirements || '',
    notes: props.hospitalization.notes || '',
});

const submit = () => {
    form.put(route('admin.hospitalizations.update', props.hospitalization.id), {
        onSuccess: () => {
            // Redirect handled by controller
        },
    });
};

const cancel = () => {
    router.visit(route('admin.hospitalizations.show', props.hospitalization.id));
};
</script>

<template>
    <Head :title="`${$t('ui.actions.edit')} - ${hospitalization.patient.user.name}`" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <Button @click="cancel" variant="ghost" size="sm">
                            <ArrowLeft class="h-4 w-4" />
                        </Button>
                        <h1 class="text-3xl font-bold tracking-tight">{{ $t('ui.hospitalizations.edit_hospitalization') }}</h1>
                    </div>
                    <p class="text-muted-foreground">{{ hospitalization.patient.user.name }}</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Room & Doctor -->
                <Card>
                    <CardHeader>
                        <CardTitle>{{ $t('ui.hospitalizations.room_and_doctor') }}</CardTitle>
                        <CardDescription>{{ $t('ui.hospitalizations.room_and_doctor_description') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid gap-4 md:grid-cols-2">
                            <!-- Room -->
                            <div class="space-y-2">
                                <Label for="room_id">{{ $t('ui.hospitalizations.room') }} *</Label>
                                <Select v-model="form.room_id" required>
                                    <SelectTrigger id="room_id" :class="{ 'border-red-500': form.errors.room_id }">
                                        <SelectValue :placeholder="$t('ui.hospitalizations.select_room')" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="room in rooms" :key="room.id" :value="room.id.toString()">
                                            {{ room.room_number }} - {{ room.department.name }}
                                            <span class="text-muted-foreground">({{ room.status }})</span>
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <p v-if="form.errors.room_id" class="text-sm text-red-500">{{ form.errors.room_id }}</p>
                                <p class="text-sm text-muted-foreground">
                                    {{ $t('ui.hospitalizations.current_room') }}: {{ hospitalization.room.room_number }} -
                                    {{ hospitalization.room.department.name }}
                                </p>
                            </div>

                            <!-- Attending Doctor -->
                            <div class="space-y-2">
                                <Label for="attending_doctor_id">{{ $t('ui.hospitalizations.attending_doctor') }} *</Label>
                                <Select v-model="form.attending_doctor_id" required>
                                    <SelectTrigger id="attending_doctor_id" :class="{ 'border-red-500': form.errors.attending_doctor_id }">
                                        <SelectValue :placeholder="$t('ui.hospitalizations.select_doctor')" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="doctor in doctors" :key="doctor.id" :value="doctor.id.toString()">
                                            Dr. {{ doctor.user.name }} ({{ doctor.specialization }})
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <p v-if="form.errors.attending_doctor_id" class="text-sm text-red-500">
                                    {{ form.errors.attending_doctor_id }}
                                </p>
                                <p class="text-sm text-muted-foreground">
                                    {{ $t('ui.hospitalizations.current_doctor') }}: Dr. {{ hospitalization.attending_doctor.user.name }}
                                </p>
                            </div>
                        </div>

                        <!-- Expected Discharge Date -->
                        <div class="space-y-2">
                            <Label for="expected_discharge_date">{{ $t('ui.hospitalizations.expected_discharge_date') }}</Label>
                            <Input id="expected_discharge_date" v-model="form.expected_discharge_date" type="date" />
                            <p v-if="form.errors.expected_discharge_date" class="text-sm text-red-500">
                                {{ form.errors.expected_discharge_date }}
                            </p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Medical Information -->
                <Card>
                    <CardHeader>
                        <CardTitle>{{ $t('ui.hospitalizations.medical_information') }}</CardTitle>
                        <CardDescription>{{ $t('ui.hospitalizations.medical_information_description') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <!-- Diagnosis -->
                        <div class="space-y-2">
                            <Label for="diagnosis">{{ $t('ui.labels.diagnosis') }}</Label>
                            <Textarea
                                id="diagnosis"
                                v-model="form.diagnosis"
                                :placeholder="$t('ui.hospitalizations.diagnosis_placeholder')"
                                rows="3"
                                :class="{ 'border-red-500': form.errors.diagnosis }"
                            />
                            <p v-if="form.errors.diagnosis" class="text-sm text-red-500">{{ form.errors.diagnosis }}</p>
                        </div>

                        <!-- Treatment Plan -->
                        <div class="space-y-2">
                            <Label for="treatment_plan">{{ $t('ui.hospitalizations.treatment_plan') }}</Label>
                            <Textarea
                                id="treatment_plan"
                                v-model="form.treatment_plan"
                                :placeholder="$t('ui.hospitalizations.treatment_plan_placeholder')"
                                rows="4"
                                :class="{ 'border-red-500': form.errors.treatment_plan }"
                            />
                            <p v-if="form.errors.treatment_plan" class="text-sm text-red-500">{{ form.errors.treatment_plan }}</p>
                        </div>

                        <!-- Notes -->
                        <div class="space-y-2">
                            <Label for="notes">{{ $t('ui.labels.notes') }}</Label>
                            <Textarea id="notes" v-model="form.notes" :placeholder="$t('ui.hospitalizations.notes_placeholder')" rows="3" />
                            <p v-if="form.errors.notes" class="text-sm text-red-500">{{ form.errors.notes }}</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Special Requirements -->
                <Card>
                    <CardHeader>
                        <CardTitle>{{ $t('ui.hospitalizations.special_requirements') }}</CardTitle>
                        <CardDescription>{{ $t('ui.hospitalizations.special_requirements_description') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <!-- Isolation Required -->
                        <div class="flex items-center space-x-2">
                            <Checkbox id="isolation_required" v-model:checked="form.isolation_required" />
                            <Label for="isolation_required" class="cursor-pointer font-normal">
                                <div class="flex items-center gap-2">
                                    <AlertCircle class="h-4 w-4 text-orange-500" />
                                    <span>{{ $t('ui.hospitalizations.isolation_required') }}</span>
                                </div>
                            </Label>
                        </div>

                        <!-- Special Requirements -->
                        <div class="space-y-2">
                            <Label for="special_requirements">{{ $t('ui.hospitalizations.special_requirements') }}</Label>
                            <Textarea
                                id="special_requirements"
                                v-model="form.special_requirements"
                                :placeholder="$t('ui.hospitalizations.special_requirements_placeholder')"
                                rows="4"
                            />
                        </div>
                    </CardContent>
                </Card>

                <!-- Actions -->
                <div class="flex justify-end gap-2">
                    <Button @click="cancel" type="button" variant="outline" :disabled="form.processing">{{ $t('ui.actions.cancel') }}</Button>
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? $t('ui.hospitalizations.saving') : $t('ui.hospitalizations.save_changes') }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
