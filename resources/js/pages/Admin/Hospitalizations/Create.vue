<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { useI18n } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { AlertCircle, ArrowLeft, Save } from 'lucide-vue-next';
import { computed } from 'vue';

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
    <Head :title="$t('ui.hospitalizations.new_admission')" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <Button @click="cancel" variant="ghost" size="sm">
                            <ArrowLeft class="h-4 w-4" />
                        </Button>
                        <h1 class="text-3xl font-bold tracking-tight">{{ $t('ui.hospitalizations.new_admission') }}</h1>
                    </div>
                    <p class="text-muted-foreground">{{ $t('ui.hospitalizations.register_admission') }}</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Patient & Room Selection -->
                <Card>
                    <CardHeader>
                        <CardTitle>{{ $t('ui.hospitalizations.general_information') }}</CardTitle>
                        <CardDescription>{{ $t('ui.hospitalizations.select_patient_and_room') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid gap-4 md:grid-cols-2">
                            <!-- Patient -->
                            <div class="space-y-2">
                                <Label for="patient_id">{{ $t('ui.labels.patient') }} *</Label>
                                <Select v-model="form.patient_id" required>
                                    <SelectTrigger id="patient_id" :class="{ 'border-red-500': form.errors.patient_id }">
                                        <SelectValue :placeholder="$t('ui.hospitalizations.select_patient')" />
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
                                <Label for="room_id">{{ $t('ui.hospitalizations.room') }} *</Label>
                                <Select v-model="form.room_id" required>
                                    <SelectTrigger id="room_id" :class="{ 'border-red-500': form.errors.room_id }">
                                        <SelectValue :placeholder="$t('ui.hospitalizations.select_room')" />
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
                                <Label for="admitting_doctor_id">{{ $t('ui.hospitalizations.admitting_doctor') }} *</Label>
                                <Select v-model="form.admitting_doctor_id" required>
                                    <SelectTrigger id="admitting_doctor_id" :class="{ 'border-red-500': form.errors.admitting_doctor_id }">
                                        <SelectValue :placeholder="$t('ui.hospitalizations.select_doctor')" />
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
                                <Label for="attending_doctor_id"
                                    >{{ $t('ui.hospitalizations.attending_doctor') }} ({{ $t('ui.forms.optional') }})</Label
                                >
                                <Select v-model="form.attending_doctor_id">
                                    <SelectTrigger id="attending_doctor_id">
                                        <SelectValue :placeholder="$t('ui.hospitalizations.select_doctor')" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="same">{{ $t('ui.hospitalizations.same_as_admitting') }}</SelectItem>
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
                        <CardTitle>{{ $t('ui.hospitalizations.admission_details') }}</CardTitle>
                        <CardDescription>{{ $t('ui.hospitalizations.admission_details_description') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid gap-4 md:grid-cols-2">
                            <!-- Admission DateTime -->
                            <div class="space-y-2">
                                <Label for="admission_datetime">{{ $t('ui.hospitalizations.admission_datetime') }} *</Label>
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
                                <Label for="expected_discharge_date">{{ $t('ui.hospitalizations.expected_discharge_date') }}</Label>
                                <Input id="expected_discharge_date" v-model="form.expected_discharge_date" type="date" />
                                <p v-if="form.errors.expected_discharge_date" class="text-sm text-red-500">
                                    {{ form.errors.expected_discharge_date }}
                                </p>
                            </div>
                        </div>

                        <!-- Admission Type -->
                        <div class="space-y-2">
                            <Label for="admission_type">{{ $t('ui.hospitalizations.admission_type') }} *</Label>
                            <Select v-model="form.admission_type" required>
                                <SelectTrigger id="admission_type" :class="{ 'border-red-500': form.errors.admission_type }">
                                    <SelectValue :placeholder="$t('ui.hospitalizations.select_type')" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="emergency">{{ $t('enums.admission_type.emergency') }}</SelectItem>
                                    <SelectItem value="scheduled">{{ $t('enums.admission_type.scheduled') }}</SelectItem>
                                    <SelectItem value="transfer">{{ $t('enums.admission_type.transfer') }}</SelectItem>
                                    <SelectItem value="observation">{{ $t('enums.admission_type.observation') }}</SelectItem>
                                </SelectContent>
                            </Select>
                            <p v-if="form.errors.admission_type" class="text-sm text-red-500">{{ form.errors.admission_type }}</p>
                        </div>

                        <!-- Admission Reason -->
                        <div class="space-y-2">
                            <Label for="admission_reason">{{ $t('ui.hospitalizations.admission_reason') }} *</Label>
                            <Textarea
                                id="admission_reason"
                                v-model="form.admission_reason"
                                :placeholder="$t('ui.hospitalizations.admission_reason_placeholder')"
                                rows="3"
                                required
                                :class="{ 'border-red-500': form.errors.admission_reason }"
                            />
                            <p v-if="form.errors.admission_reason" class="text-sm text-red-500">{{ form.errors.admission_reason }}</p>
                        </div>

                        <!-- Diagnosis -->
                        <div class="space-y-2">
                            <Label for="diagnosis">{{ $t('ui.hospitalizations.initial_diagnosis') }}</Label>
                            <Textarea
                                id="diagnosis"
                                v-model="form.diagnosis"
                                :placeholder="$t('ui.hospitalizations.initial_diagnosis_placeholder')"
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
                        {{ form.processing ? $t('ui.hospitalizations.recording') : $t('ui.hospitalizations.save_admission') }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
