<script setup lang="ts">
import Steps from '@/components/appointment/step/Steps.vue';
import { Button } from '@/components/ui/button';
import AppAppointmentLayout from '@/layouts/AppAppointmentLayout.vue';
import AppointmentStepConfirm from '@/pages/auth/appointments/steps/AppointmentStepConfirm.vue';
import AppointmentStepSlotTime from '@/pages/auth/appointments/steps/AppointmentStepSlotTime.vue';
import AppointmentStepTimeSlot from '@/pages/auth/appointments/steps/AppointmentStepTimeSlot.vue';
import AppointmentTypeStepSelect from '@/pages/auth/appointments/steps/AppointmentTypeStepSelect.vue';
import { usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { useToast } from 'primevue/usetoast';
import { computed, ref, watch } from 'vue';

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

interface ResourceCollection<T> {
    data: T[];
}

const props = defineProps<{
    timeSlots?: ResourceCollection<TimeSlotsOptions>;
    doctors: ResourceCollection<DoctorsOptions>;
    insurances: ResourceCollection<InsurancesOptions>;
    appointmentTypes?: ResourceCollection<AppointmentTypesOptions>;
    title?: string;
    currentAppointmentDetails?: object;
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

    errorMessage.value = '';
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

const showSuccessMessage = ref(false);
const appointmentReference = ref('');
const redirectCountdown = ref(10);
let countdownInterval: ReturnType<typeof setInterval> | null = null;

const submitAppointment = async () => {
    const appointmentDataAsArray = [appointmentData.value];
    const REDIRECT_URL = route('patient-profile.index');

    try {
        const response = await axios.post(route('appointments.store'), appointmentDataAsArray);

        // Show success state
        showSuccessMessage.value = true;
        appointmentReference.value = response.data.reference || `APT-${Date.now()}`;

        // Success toast notification
        toast.add({
            severity: 'success',
            summary: 'Termin erfolgreich gebucht!',
            detail: response.data.message || 'Ihr Termin wurde erfolgreich erstellt.',
            life: 9000,
            closable: true,
        });

        // Start countdown for redirect
        countdownInterval = setInterval(() => {
            redirectCountdown.value--;
            if (redirectCountdown.value <= 0) {
                if (countdownInterval) clearInterval(countdownInterval);
                window.location.href = REDIRECT_URL;
            }
        }, 1000);
    } catch (error) {
        const errorMessage =
            error.response?.status === 500
                ? `${error.response?.data?.error || 'Server Error'}: ${error.response?.data?.message || ''}`
                : 'An unexpected error occurred';

        toast.add({
            severity: 'error',
            summary: 'Fehler bei der Terminbuchung',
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
        <div class="container mx-auto min-h-screen max-w-5xl bg-background px-4 py-6 dark:bg-background">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="mb-2 text-3xl font-bold text-foreground dark:text-foreground">Termin online buchen</h1>
                <p class="text-gray-600 dark:text-gray-400">Buchen Sie Ihren Termin in wenigen Schritten</p>
            </div>

            <!-- Main Content Card -->
            <div class="w-full overflow-hidden rounded-xl bg-white shadow-lg dark:bg-gray-800">
                <!-- Progress Steps -->
                <div class="bg-gradient-to-r from-primary/10 to-primary/5 px-6 py-8 dark:from-primary/20 dark:to-primary/10">
                    <Steps :steps="bookingSteps" :active-step="currentStep" />
                </div>

                <!-- Form Content -->
                <div class="p-6 md:p-10">
                    <!-- Step 1: Insurance & Appointment Type -->
                    <div v-if="currentStep === 1" class="space-y-6">
                        <div class="mb-6">
                            <h2 class="mb-2 text-xl font-semibold text-foreground dark:text-foreground">Schritt 1: Terminart wählen</h2>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Wählen Sie Ihre Versicherung und die gewünschte Terminart aus</p>
                        </div>

                        <AppointmentTypeStepSelect
                            v-model:insurance="insurance"
                            v-model:appointmentType="appointmentType"
                            :insurancesOptions="insurancesOptions"
                            :appointmentTypeOptions="appointmentTypeOptions"
                            :insurance-error="insuranceError"
                            :appointmentType-error="appointmentTypeError"
                            :disabled="isAppointmentTypeDisabled"
                        />
                    </div>

                    <!-- Step 2: Doctor & Date Selection -->
                    <div v-if="currentStep === 2" class="space-y-6">
                        <div class="mb-6">
                            <h2 class="mb-2 text-xl font-semibold text-foreground dark:text-foreground">Schritt 2: Zeitfenster auswählen</h2>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Wählen Sie Ihren bevorzugten Arzt und ein verfügbares Zeitfenster</p>
                        </div>

                        <AppointmentStepSlotTime
                            v-model:doctor="doctor"
                            :doctorError="doctorError"
                            :noSlots="noSlots"
                            :doctor-options="doctorsOptions"
                            v-model:date="date"
                            :form-submitted="formSubmitted"
                            :availableSlots="filteredSlots"
                        />

                        <div
                            v-if="filteredSlots.length === 0 && formSubmitted && dateError"
                            class="rounded-lg border-l-4 border-red-500 bg-red-50 p-4 dark:bg-red-900/20"
                        >
                            <p class="text-sm font-medium text-red-700 dark:text-red-400">{{ dateError }}</p>
                        </div>

                        <div v-if="loadingSlots" class="flex items-center justify-center p-8">
                            <div class="text-center">
                                <div
                                    class="inline-block h-8 w-8 animate-spin rounded-full border-4 border-solid border-primary border-r-transparent"
                                ></div>
                                <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">Verfügbare Termine werden geladen...</p>
                            </div>
                        </div>

                        <div v-else-if="doctor && date && filteredSlots.length > 0" class="space-y-4">
                            <AppointmentStepTimeSlot
                                :key="date + '-' + doctor + '-' + isSlotSelected"
                                :date="dateISO"
                                :slots="filteredSlots"
                                @select="handleSlotSelect"
                                :dateError="dateError"
                                @update:selected="isSlotSelected = $event"
                                @valid="(isValid) => (isSlotSelected = isValid)"
                            />

                            <Button @click="resetSelection" variant="outline" class="w-full sm:w-auto"> Andere Kombination wählen </Button>

                            <div v-if="errorMessage" class="rounded-lg border-l-4 border-red-500 bg-red-50 p-4 dark:bg-red-900/20">
                                <p class="text-sm font-medium text-red-700 dark:text-red-400">{{ errorMessage }}</p>
                            </div>
                        </div>

                        <div
                            v-else-if="doctor && dateISO && dateISO !== 'dddd' && !loadingSlots"
                            class="rounded-lg border-l-4 border-yellow-500 bg-yellow-50 p-4 dark:bg-yellow-900/20"
                        >
                            <p class="text-sm font-medium text-yellow-700 dark:text-yellow-400">{{ noSlotsMessage }}</p>
                        </div>
                    </div>

                    <!-- Step 3: Confirmation -->
                    <div v-if="currentStep === 3" class="space-y-6">
                        <!-- Success Message -->
                        <div v-if="showSuccessMessage" class="space-y-6">
                            <div class="py-12 text-center">
                                <!-- Success Icon -->
                                <div
                                    class="animate-bounce-once mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-green-100 dark:bg-green-900/30"
                                >
                                    <svg
                                        class="h-12 w-12 text-green-600 dark:text-green-400"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>

                                <!-- Success Title -->
                                <h2 class="mb-3 text-3xl font-bold text-green-600 dark:text-green-400">Termin erfolgreich gebucht!</h2>
                                <p class="mb-6 text-lg text-gray-700 dark:text-gray-300">Ihre Terminbuchung wurde erfolgreich abgeschlossen.</p>

                                <!-- Reference Number -->
                                <div
                                    class="mb-8 inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-gray-100 px-6 py-3 dark:border-gray-700 dark:bg-gray-800"
                                >
                                    <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Referenznummer:</span>
                                    <span class="text-base font-bold text-gray-900 dark:text-white">{{ appointmentReference }}</span>
                                </div>

                                <!-- Appointment Summary -->
                                <div
                                    class="mx-auto mb-8 max-w-md rounded-xl border border-gray-200 bg-white p-6 shadow-lg dark:border-gray-700 dark:bg-gray-800"
                                >
                                    <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Termindetails</h3>
                                    <div class="space-y-3 text-left">
                                        <div class="flex items-center gap-3 text-sm">
                                            <svg
                                                class="h-5 w-5 text-gray-400"
                                                xmlns="http://www.w3.org/2000/svg"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                                />
                                            </svg>
                                            <span class="text-gray-600 dark:text-gray-400">Arzt:</span>
                                            <span class="ml-auto font-semibold text-gray-900 dark:text-white">{{ selecteddoctorName }}</span>
                                        </div>
                                        <div class="flex items-center gap-3 text-sm">
                                            <svg
                                                class="h-5 w-5 text-gray-400"
                                                xmlns="http://www.w3.org/2000/svg"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                                                />
                                            </svg>
                                            <span class="text-gray-600 dark:text-gray-400">Datum:</span>
                                            <span class="ml-auto font-semibold text-gray-900 dark:text-white">{{ dateISO }}</span>
                                        </div>
                                        <div class="flex items-center gap-3 text-sm">
                                            <svg
                                                class="h-5 w-5 text-gray-400"
                                                xmlns="http://www.w3.org/2000/svg"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                                />
                                            </svg>
                                            <span class="text-gray-600 dark:text-gray-400">Uhrzeit:</span>
                                            <span class="ml-auto font-semibold text-gray-900 dark:text-white">{{ slots.time }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Countdown Notice -->
                                <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-900/20">
                                    <div class="flex items-center justify-center gap-2 text-sm text-blue-800 dark:text-blue-200">
                                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                            />
                                        </svg>
                                        <span
                                            >Sie werden in
                                            <strong class="font-bold text-blue-900 dark:text-blue-100">{{ redirectCountdown }}</strong> Sekunden
                                            automatisch weitergeleitet.</span
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Confirmation Form (before submission) -->
                        <div v-else>
                            <div class="mb-6">
                                <h2 class="mb-2 text-xl font-semibold text-foreground dark:text-foreground">Schritt 3: Termin bestätigen</h2>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Überprüfen Sie Ihre Angaben und bestätigen Sie den Termin</p>
                            </div>

                            <!-- Booking Summary Card -->
                            <div
                                v-if="!showForm"
                                class="mb-6 rounded-lg border border-gray-200 bg-gray-50 p-6 dark:border-gray-700 dark:bg-gray-900/50"
                            >
                                <h3 class="mb-4 text-lg font-semibold text-foreground dark:text-foreground">Ihre Terminübersicht</h3>
                                <div class="space-y-3 text-sm">
                                    <div class="flex items-center justify-between border-b border-gray-200 py-2 dark:border-gray-700">
                                        <span class="font-medium text-gray-700 dark:text-gray-300">Versicherung:</span>
                                        <span class="text-foreground dark:text-foreground">{{ getLabel(insurancesOptions, insurance) }}</span>
                                    </div>
                                    <div class="flex items-center justify-between border-b border-gray-200 py-2 dark:border-gray-700">
                                        <span class="font-medium text-gray-700 dark:text-gray-300">Terminart:</span>
                                        <span class="text-foreground dark:text-foreground">{{
                                            getLabel(appointmentTypeOptions, appointmentType)
                                        }}</span>
                                    </div>
                                    <div class="flex items-center justify-between border-b border-gray-200 py-2 dark:border-gray-700">
                                        <span class="font-medium text-gray-700 dark:text-gray-300">Arzt:</span>
                                        <span class="text-foreground dark:text-foreground">{{ selecteddoctorName }}</span>
                                    </div>
                                    <div class="flex items-center justify-between border-b border-gray-200 py-2 dark:border-gray-700">
                                        <span class="font-medium text-gray-700 dark:text-gray-300">Datum & Zeit:</span>
                                        <span class="text-foreground dark:text-foreground">{{ dateISO }} um {{ slots.time }}</span>
                                    </div>
                                </div>
                            </div>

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
                    </div>

                    <!-- Navigation Buttons -->
                    <div
                        v-if="currentStep === 1 || currentStep === 2"
                        class="mt-10 flex flex-col justify-between gap-4 border-t border-gray-200 pt-6 dark:border-gray-700 sm:flex-row"
                    >
                        <Button @click="prevStep" variant="outline" class="w-full min-w-[140px] sm:w-auto" :disabled="currentStep === 1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path
                                    fill-rule="evenodd"
                                    d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                            Zurück
                        </Button>

                        <Button :disabled="currentStep === 2 && !isSlotSelected" @click="nextStep" class="w-full min-w-[140px] sm:w-auto">
                            Weiter
                            <svg xmlns="http://www.w3.org/2000/svg" class="ml-2 h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path
                                    fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                        </Button>
                    </div>

                    <div
                        v-if="currentStep === 3 && !showForm && !isUserSelected"
                        class="flex justify-between border-t border-gray-200 pt-6 dark:border-gray-700"
                    >
                        <Button variant="outline" @click="prevStep" class="w-full sm:w-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path
                                    fill-rule="evenodd"
                                    d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                            Schritt zurück
                        </Button>
                    </div>
                </div>
            </div>

            <!-- Help Section - Only shown if not on success screen -->
            <div v-if="!showSuccessMessage" class="mt-8 rounded-lg border border-blue-200 bg-blue-50 p-6 dark:border-blue-800 dark:bg-blue-900/20">
                <div class="flex flex-col gap-4 md:flex-row md:items-center">
                    <div class="flex flex-1 items-start gap-3">
                        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900/40">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6 text-blue-600 dark:text-blue-400"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="mb-1 font-semibold text-blue-900 dark:text-blue-100">Benötigen Sie Hilfe?</h4>
                            <p class="text-sm text-blue-800 dark:text-blue-200">Bei Fragen zur Terminbuchung stehen wir Ihnen gerne zur Verfügung.</p>
                        </div>
                    </div>
                    <div class="flex flex-col gap-3 sm:flex-row md:ml-auto">
                        <a
                            href="tel:+49123456789"
                            class="inline-flex items-center justify-center gap-2 rounded-lg border border-blue-300 bg-white px-4 py-2.5 text-sm font-medium text-blue-900 transition-colors hover:bg-blue-50 dark:border-blue-700 dark:bg-gray-800 dark:text-blue-100 dark:hover:bg-blue-900/30"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path
                                    d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"
                                />
                            </svg>
                            <span>+49 123 456789</span>
                        </a>
                        <a
                            href="mailto:termin@praxis.de"
                            class="inline-flex items-center justify-center gap-2 rounded-lg border border-blue-600 bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700 dark:border-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                            </svg>
                            <span>E-Mail senden</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </AppAppointmentLayout>
</template>

<style scoped>
@keyframes bounce-once {
    0%,
    100% {
        transform: translateY(0);
    }
    25% {
        transform: translateY(-20px);
    }
    50% {
        transform: translateY(0);
    }
    75% {
        transform: translateY(-10px);
    }
}

.animate-bounce-once {
    animation: bounce-once 0.8s ease-out;
}
</style>
