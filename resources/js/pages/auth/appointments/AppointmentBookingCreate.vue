<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import SidebarAppointment from '@/components/ui/sidebar/SidebarAppointment.vue';
import Steps from '@/components/appointment/step/Steps.vue';
import AppointmentTypeStepSelect from '@/pages/auth/appointments/steps/AppointmentTypeStepSelect.vue';
import AppointmentStepSlotTime from '@/pages/auth/appointments/steps/AppointmentStepSlotTime.vue';
import AppointmentStepTimeSlot from '@/pages/auth/appointments/steps/AppointmentStepTimeSlot.vue';
import { Button } from '@/components/ui/button';
import AppointmentStepConfirm from '@/pages/auth/appointments/steps/AppointmentStepConfirm.vue';
import AppAppointmentLayout from '@/layouts/AppAppointmentLayout.vue';
import axios from 'axios';
import { useToast } from 'primevue/usetoast';

const page = usePage().props;
const sidebarUser = page.auth.user;
const toast = useToast();
const currentStep = ref(1);
const showButton = ref(true);
const isUserSelected = ref(false);
const formSubmitted = ref(false);
const isSlotSelected = ref(false);
const loadingSlots = ref(false);
const noSlots = ref(false);
const showForm = ref(false);
const insurance = ref('');
const appointmentType = ref('');
const doctor = ref('');
const date = ref('');
const slots = ref({ id: '', time: '', doctor: '' });
const doctorSlots = ref([]);
const insuranceError = ref('');
const appointmentTypeError = ref('');
const doctorError = ref('');
const dateError = ref('');
const errorMessage = ref('');
const userData = ref({
    firstName: '',
    lastname: '',
    gender: '',
    birthDate: '',
    email: '',
    phone: '',
    message: '',
});
const formErrors = ref({
    firstName: '',
    lastname: '',
    gender: '',
    birthDate: '',
    email: '',
    phone: '',
    message: '',
});
interface AppointmentTypesOptions {
    id: number;
    name: string;
}

interface DoctorsOptions {
    id: number;
    name: string;
}

interface InsurancesOptions {
    id: number;
    name: string;
}

interface TimeSlotsOptions {
    id?: number;
    name?: string;
    date?: string;
    time?: string;
    doctor?: string;
}

const props = defineProps<{
    timeSlots: TimeSlotsOptions[];
    doctors: DoctorsOptions[];
    insurances: InsurancesOptions[];
    appointmentTypes?: AppointmentTypesOptions[];
    title: string;
    currentAppointmentDetails: object;
}>();

const appointmentTypeOptions = computed(
    () =>
        page.appointmentTypes?.data?.map((item) => ({
            id: item.id,
            value: item.id,
            name: item.name,
        })) || [],
);

const insurancesOptions = computed(
    () =>
        page.insurances?.data?.map((item) => ({
            id: item.id,
            value: item.id,
            name: item.name,
        })) || [],
);

const doctorsOptions = computed(
    () =>
        page.doctors?.data?.map((item) => ({
            id: item.id,
            value: item.id,
            name: item.name,
        })) || [],
);

const bookingSteps = [
    { id: 1, label: 'Terminart Wählen', completed: true },
    { id: 2, label: 'Zeitfenster Auswählen', icon: '📅' },
    { id: 3, label: 'Termin Bestätigen' },
];

const dateISO = computed(() => {
    if (!date.value) return '';
    const d = new Date(date.value);
    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
});

const getDoctorSlots = async () => {
    if (!doctor.value || !dateISO.value || dateISO.value === '') {
        return;
    }

    loadingSlots.value = true;
    try {
        const response = await axios.get(route('doctor-date-slots'), {
            params: {
                doctorId: doctor.value,
                date: dateISO.value,
            },
        });

        doctorSlots.value = response.data;
        noSlots.value = doctorSlots.value.length === 0;
    } catch (error) {
        console.error('Error:', error);
        doctorSlots.value = [];
        noSlots.value = true;
    } finally {
        loadingSlots.value = false;
    }
};

const filteredSlots = computed(() => {
    if (doctorSlots.value.length > 0) {
        return doctorSlots.value;
    }

    return page.timeSlots?.data?.filter((slot) => slot.date === dateISO.value && (!doctor.value || doctorNames.value.includes(slot.doctor))) || [];
});

const selecteddoctorName = computed(() => {
    const selected = doctorsOptions.value.find((name) => String(name.value) === String(doctor.value));
    return selected ? selected.name : '';
});

const doctorNames = computed(() => page.doctors?.data?.map((doctor) => doctor.name) || []);

const noSlotsMessage = computed(() => {
    const name = selecteddoctorName.value;
    const formattedDate = dateISO.value ? dateISO.value : '';
    return `Keine Slots für diesen Tag verfügbar für ${name} am ${formattedDate}`;
});

// Accès sécurisé à l'utilisateur
const user = usePage().props.auth?.user;
// Le ? assure que si auth est undefined, il ne tentera pas d'accéder à user

// Vérifiez si l'utilisateur existe avant d'utiliser ses propriétés
console.log('User exists:', usePage().props?.currentAppointmentDetails);
if (user) {
    console.log('User ID:', user.id);
}

const appointmentData = ref({
    insurance: '',
    user: '',
    selectedUserId: null,
    appointmentType: '',
    doctor: '',
    doctorName: '',
    date: '',
    slot: {
        id: '',
        time: '',
        doctor: '',
        date: '',
    },
    firstName: '',
    lastname: '',
    gender: '',
    birthDate: '',
    email: '',
    phone: '',
    message: '',
});

const appointmentDetails = computed(() => usePage().props.currentAppointmentDetails?.data);
const hasAppointment = computed(() => Boolean(appointmentDetails.value));
const appointment_Type = computed(() => appointmentDetails.value?.appointmentType?.name);
const appointment_insurance = computed(() => appointmentDetails.value?.insurance?.name);
const appointment_date = computed(() => appointmentDetails.value?.time?.date); // Ajustez selon votre structure
const appointment_doctor = computed(() => appointmentDetails.value?.time?.doctor); // Ajustez selon votre structure
const appointment_time = computed(() => appointmentDetails.value?.time?.time); // Ajustez selon votre structure
const appointmentId = computed(() => appointmentDetails.value?.id);

const isAppointmentTypeDisabled = computed(() => {
    return !insurance.value;
});

const formatDate = (inputDate) => {
    if (!inputDate) return '';
    if (typeof inputDate === 'string') return inputDate;

    const year = inputDate.getFullYear();
    const month = String(inputDate.getMonth() + 1).padStart(2, '0');
    const day = String(inputDate.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
};

const getLabel = (options, selectedValue) => {
    if (!options || !Array.isArray(options) || options.length === 0) {
        return '';
    }

    const foundValue = options.find((option) => String(option.value) === String(selectedValue));
    if (!foundValue) {
        return '';
    }

    if (foundValue.label) return foundValue.label;
    if (foundValue.name) return foundValue.name;

    return '';
};

const handleSlotSelect = (slot: { time: string; doctor: string; date: string }) => {
    slots.value = slot;
    isSlotSelected.value = true;
};

const nextStep = () => {
    if (currentStep.value === 2 && doctor.value && date.value && filteredSlots.value.length > 0 && !isSlotSelected.value) {
        toast.add({
            severity: 'warn',
            summary: 'Achtung',
            detail: 'Bitte wählen Sie einen Zeitslot aus',
            life: 3000,
        });

        return;
    }

    errorMessage.value = null;
    formSubmitted.value = true;

    if (validateStep(currentStep.value)) {
        currentStep.value++;
        if (currentStep.value > 1) {
            bookingSteps[currentStep.value - 2].completed = true;
        }
    }

    if (currentStep.value === 3) {
        showForm.value = false;
        console.log('showForm initialized to:', showForm.value);
    }
};

const resetStep2Data = () => {
    doctorSlots.value = [];
    slots.value = { id: '', time: '', doctor: '' };
    isSlotSelected.value = false;
    date.value = '';
    doctor.value = '';
    loadingSlots.value = false;
    noSlots.value = false;
    appointmentData.value.date = '';
    appointmentData.value.doctor = '';
    doctorError.value = '';
    showForm.value = false;
};

const resetStep3Data = () => {
    userData.value = {
        firstName: '',
        lastname: '',
        gender: '',
        birthDate: '',
        email: '',
        phone: '',
        message: '',
    };
    isUserSelected.value = false;
    showForm.value = false;
};

const resetErrors = () => {
    dateError.value = '';
    doctorError.value = '';
    appointmentTypeError.value = '';
    insuranceError.value = '';
    errorMessage.value = '';
    formSubmitted.value = false;
};

const prevStep = () => {
    if (currentStep.value > 1) {
        if (currentStep.value === 3) {
            resetStep3Data();
        } else if (currentStep.value === 2) {
            resetStep2Data();
        }

        currentStep.value--;

        if (currentStep.value === 1) {
            resetStep2Data();
        }

        resetErrors();
        isSlotSelected.value = false;
        showButton.value = !showButton.value;
        showForm.value = false;
    }
};

const resetSelection = () => {
    doctor.value = '';
    date.value = '';
    doctorSlots.value = [];
    noSlots.value = false;
    doctorError.value = '';
    dateError.value = '';
};

const validateStep = (step: number): boolean => {
    let isValid = true;

    if (step === 1) {
        if (!insurance.value) {
            insuranceError.value = 'Bitte wählen Sie eine versicherungsart aus.';
            isValid = false;
        } else {
            insuranceError.value = '';
        }

        if (!appointmentType.value) {
            appointmentTypeError.value = 'Bitte wählen Sie eine terminart aus.';
            isValid = false;
        } else {
            appointmentTypeError.value = '';
        }
    }

    if (step === 2) {
        if (!doctor.value) {
            doctorError.value = 'Bitte wählen Sie eine doctor aus.';
            isValid = false;
        } else {
            doctorError.value = '';
        }

        if (isNaN(Date.parse(dateISO.value))) {
            dateError.value = 'Bitte wählen Sie ein gültiges Datum aus.';
            isValid = false;
            formSubmitted.value = true;
        } else {
            dateError.value = '';
        }

        if (filteredSlots.value.length === 0) {
            noSlots.value = true;
            dateError.value = 'Bitte wählen Sie ein gültiges Datum aus.';
            isValid = false;
        } else {
            noSlots.value = false;
        }

        if (!slots.value.time || !slots.value.doctor) {
            errorMessage.value = 'Bitte wählen Sie einen Slot aus.';
            isValid = false;
        } else {
            errorMessage.value = '';
        }
    }

    if (step === 3) {
        if (!userData.value.firstName) {
            formErrors.value.firstName = 'Vorname ist erforderlich.';
            isValid = false;
        } else {
            formErrors.value.firstName = '';
        }

        if (!userData.value.lastname) {
            formErrors.value.lastname = 'Nachname ist erforderlich.';
            isValid = false;
        } else {
            formErrors.value.lastname = '';
        }

        if (!userData.value.email) {
            formErrors.value.email = 'E-Mail ist erforderlich.';
            isValid = false;
        } else {
            formErrors.value.email = '';
        }

        if (!userData.value.phone) {
            formErrors.value.phone = 'Telefonnummer ist erforderlich.';
            isValid = false;
        } else {
            formErrors.value.phone = '';
        }
    }

    return isValid;
};

const updateAppointmentData = () => {
    appointmentData.value.insurance = insurance.value;
    appointmentData.value.user = page.auth.user;
    appointmentData.value.appointmentType = appointmentType.value;
    appointmentData.value.doctor = doctor.value;
    appointmentData.value.date = dateISO.value;
    appointmentData.value.slot = slots.value;
    appointmentData.value.firstName = userData.value.firstName;
    appointmentData.value.lastname = userData.value.lastname;
    appointmentData.value.gender = userData.value.gender;
    appointmentData.value.birthDate = userData.value.birthDate ? formatDate(userData.value.birthDate) : '';
    appointmentData.value.email = userData.value.email;
    appointmentData.value.phone = userData.value.phone;
    appointmentData.value.message = userData.value.message;
};

const handleSubmit = () => {
    const isValidStep1 = validateStep(1);
    const isValidStep2 = validateStep(2);
    const isValidStep3 = validateStep(3);

    if (isValidStep1 && isValidStep2 && isValidStep3) {
        updateAppointmentData();
        submitAppointment();
    }
};

const handleUserSubmit = (userId: number) => {
    appointmentData.value.insurance = insurance.value;
    appointmentData.value.user = page.auth.user;
    appointmentData.value.appointmentType = appointmentType.value;
    appointmentData.value.doctor = doctor.value;
    appointmentData.value.date = dateISO.value;
    appointmentData.value.slot = slots.value;
    appointmentData.value.selectedUserId = userId;
    showForm.value = false;
    isUserSelected.value = true;
    console.log('user-self-appointe', +appointmentData.value.selectedUserId);
    submitAppointment();
};

const submitAppointment = async () => {
    const appointmentDataAsArray = [appointmentData.value];
    const REDIRECT_URL = route('patient-profile.index');
    const REDIRECT_DELAY = 10000;

    try {
        const response = await axios.post(route('appointments.store'), appointmentDataAsArray);

        alert('Appointment created successfully!');
        toast.add({
            severity: response.data ? 'success' : 'warn',
            summary: response.data ? 'Success' : 'Warning',
            detail: response.data.message,
            life: 9900,
            closable: true,
        });

        setTimeout(() => {
            window.location.href = REDIRECT_URL;
        }, REDIRECT_DELAY);
    } catch (error) {
        const errorMessage =
            error.response?.status === 500
                ? `${error.response?.data?.error || 'Server Error'}: ${error.response?.data?.message || ''}`
                : 'An unexpected error occurred';

        toast.add({
            severity: 'error',
            summary: 'Error',
            detail: errorMessage,
            life: 9900,
            closable: true,
        });
    }
};

const handleCancel = () => {
    resetStep3Data();
    currentStep.value = 2;
};

const appointmentCurrentUserDetails = ref([]);
const getCurrentUserAppointmentDetail = async () => {
    loadingSlots.value = true;
    try {
        const response = await axios.get(route('detail-appointment-user-current'), {
            params: {
                userId: page.auth.user.id,
            },
        });

        appointmentCurrentUserDetails.value = response.data;
    } catch (error) {
        console.error('Error:', error);
    } finally {
        loadingSlots.value = false;
    }
};

const hasAppointmentDetails = computed(() => {
    return appointmentCurrentUserDetails.value.length > 0;
});

console.log('hasAppointmentDetails', +hasAppointmentDetails.value);

watch([doctor, dateISO], ([newDoctor, newDate]) => {
    if (newDoctor && newDate && newDate !== 'null') {
        getDoctorSlots();
    } else {
        doctorSlots.value = [];
    }
});

watch(isUserSelected, (isUserSelected) => {
    console.log('isUserSelected Booking Create', +isUserSelected);
});
</script>

<template>
    <Head>
        <title>Online Termin Management</title>
    </Head>
    <AppAppointmentLayout title="Termin Online Buchen" help="HELP">
        <div class="container mx-auto max-w-7xl px-4">
            <h1 class="my-5 text-2xl font-semibold">Termin online buchen</h1>
            <div class="flex flex-col items-start justify-center gap-6 lg:flex-row">
                <div class="w-full rounded-lg bg-white p-4 shadow-md md:p-8 lg:w-2/3">
                    <Steps :steps="bookingSteps" :active-step="currentStep" />
                    <div>
                        <AppointmentTypeStepSelect
                            v-if="currentStep === 1"
                            v-model:insurance="insurance"
                            v-model:appointmentType="appointmentType"
                            :insurancesOptions="insurancesOptions"
                            :appointmentTypeOptions="appointmentTypeOptions"
                            :insurance-error="insuranceError"
                            :appointmentType-error="appointmentTypeError"
                            :disabled="isAppointmentTypeDisabled"
                        />

                        <div v-if="currentStep === 2">
                            <AppointmentStepSlotTime
                                v-if="filteredSlots.length === 0"
                                v-model:doctor="doctor"
                                :doctorError="doctorError"
                                :noSlots="noSlots"
                                :doctor-options="doctorsOptions"
                                v-model:date="date"
                                :form-submitted="formSubmitted"
                            />

                            <div v-if="filteredSlots.length === 0" class="mt-1 text-sm text-red-600">
                                {{ dateError }}
                            </div>

                            <div v-if="loadingSlots" class="mt-4 p-4 text-center">
                                <p class="text-gray-600">loadingTerminslots...</p>
                            </div>

                            <div v-else-if="doctor && date && filteredSlots.length > 0" class="mt-4">
                                <AppointmentStepTimeSlot
                                    :key="date + '-' + doctor + '-' + isSlotSelected"
                                    :date="dateISO"
                                    :slots="filteredSlots"
                                    @select="handleSlotSelect"
                                    :dateError="dateError"
                                    @update:selected="isSlotSelected = $event"
                                    @valid="(isValid) => (isSlotSelected = isValid)"
                                />
                                <Button @click="resetSelection" class="my-6 border-primary bg-primary text-sm text-white hover:underline">
                                    Andere Kombination wählen
                                </Button>

                                <div v-if="errorMessage" class="mt-4 rounded-md bg-red-100 p-3 text-red-700">
                                    {{ errorMessage }}
                                </div>
                            </div>

                            <div v-else-if="doctor && dateISO && dateISO !== 'dddd' && !loadingSlots" class="mt-4 rounded border bg-yellow-50 p-4">
                                <p class="text-amber-700">
                                    {{ noSlotsMessage }}
                                </p>
                            </div>
                        </div>

                        <div v-if="currentStep === 3">
                            <AppointmentStepConfirm
                                v-model:firstName="userData.firstName"
                                v-model:lastname="userData.lastname"
                                v-model:gender="userData.gender"
                                v-model:birthDate="userData.birthDate"
                                v-model:email="userData.email"
                                v-model:phone="userData.phone"
                                v-model:message="userData.message"
                                :errors="formErrors"
                                :show-form="showForm"
                                @update:show-form="showForm = $event"
                                @submit="handleSubmit"
                                @submit-user="handleUserSubmit"
                                :is-user-selected="isUserSelected"
                                v-model:isUserSelected="isUserSelected"
                                @update:isUserSelected="(value) => (isUserSelected = value)"
                                @cancel="handleCancel"
                                :title="!showForm ? '' : ''"
                                :isAuthenticated="true"
                                :user-profile="sidebarUser"
                            />
                        </div>

                        <div v-if="currentStep === 1 || currentStep === 2" class="mt-10 flex justify-between">
                            <Button
                                @click="prevStep"
                                class="px-4 py-2"
                                :class="[currentStep === 1 ? 'bg-gray-400' : 'border-primary bg-primary text-white']"
                            >
                                Zurück
                            </Button>

                            <Button
                                :disabled="currentStep === 2 && !isSlotSelected"
                                @click="nextStep"
                                class="rounded border-primary bg-primary px-4 py-2 text-white"
                            >
                                Weiter
                            </Button>
                        </div>

                        <div v-if="currentStep === 3 && !showForm && !isUserSelected" class="flex justify-between pt-10">
                            <Button v-if="!isUserSelected" class="border-primary text-white" @click="prevStep"> Schritt zurück </Button>
                        </div>
                    </div>
                </div>

                <div class="mt-6 w-full lg:mt-0 lg:w-1/3">
                    <div class="lg:sticky lg:top-10">
                        <sidebar-appointment
                            :user="sidebarUser"
                            :appointment-id="appointmentId"
                            :appointment-type="appointment_Type"
                            :insurance="appointment_insurance"
                            :date="appointment_date"
                            :doctor="appointment_doctor"
                            :time="appointment_time"
                            :has-appointment="hasAppointment"
                            @cancel="handleCancelAppointment"
                        />
                    </div>
                </div>
            </div>
        </div>
    </AppAppointmentLayout>
</template>
