<script setup lang="ts">
import { computed, ref, watch} from 'vue';
import SelectInput from '@/components/appointment/form/appointment/SelectInput.vue';
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import FormLayout from '@/layouts/appointment/FormLayout.vue';
import AppointmentMembers from './AppointmentMembers.vue';
import { Button } from '@/components/ui/button';
import DatePicker from 'primevue/datepicker';
const isUserSelected = ref(false);
const processing = ref(false);
const formattedBirthDate = ref('');
const selectedFamilyMembers = ref<number[]>([]);


const authData = ref({
    isAuthenticated: true,
    userProfile: {
        id: 1,
        firstName: "Mamadi",
        lastName: "Diarrisso",
        email: "diarrisso49@gmail.com",
        familyMembers: []
    }
});


const errors = ref({
    firstName: '',
    lastname: '',
    gendre: '',
    birthDate: '',
    email: '',
    phone: '',
    message: ''
});

const props = defineProps<{
    firstName: string;
    lastname: string;
    gendre: string;
    birthDate: string;
    email: string;
    phone: string;
    message: string;
    showForm: boolean;
    errors: Record<string, string>;
    title: string;
}>();


const emit = defineEmits<{
    (e: 'update:firstName', value: string): void;
    (e: 'update:lastname', value: string): void;
    (e: 'update:gendre', value: string): void;
    (e: 'update:birthDate', value: string): void;
    (e: 'update:email', value: string): void;
    (e: 'update:phone', value: string): void;
    (e: 'update:message', value: string): void;
    (e: 'update:showForm', value: boolean): void;
    (e: 'submit'): void;
    (e: 'user-selection-change', value: boolean): void;
    (e: 'cancel'): void;
}>();


const gendreOptions = [
    { value: 'Männlich', text: 'Männlich' },
    { value: 'Weiblich', text: 'Weiblich' },
    { value: 'Divers', text: 'Divers' },
];


const firstName = computed({
    get: () => props.firstName,
    set: (val) => emit('update:firstName', val),
});
const lastname = computed({
    get: () => props.lastname,
    set: (val) => emit('update:lastname', val),
});
const gendre = computed({
    get: () => props.gendre,
    set: (val) => emit('update:gendre', val),
});
const birthDate = computed({
    get: () => props.birthDate,
    set: (val) => emit('update:birthDate', val),
});
const email = computed({
    get: () => props.email,
    set: (val) => emit('update:email', val),
});
const phone = computed({
    get: () => props.phone,
    set: (val) => emit('update:phone', val),
});
const message = computed({
    get: () => props.message,
    set: (val) => emit('update:message', val),
});


const formatDate = (dateObj) => {
    if (!dateObj) return '';
    if (typeof dateObj === 'string') return dateObj;

    const year = dateObj.getFullYear();
    const month = String(dateObj.getMonth() + 1).padStart(2, '0');
    const day = String(dateObj.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
};


const handleSubmit = () => {
    if (validateForm()) {
        formattedBirthDate.value = formatDate(birthDate.value);
        emit('submit');
    } else {
        console.log('Formular ungültig, bitte korrigieren Sie die Fehler');
    }
};


const validateForm = () => {
    let isValid = true;
    errors.value = {};

    if (!firstName.value.trim()) {
        errors.value.firstName = 'Vorname ist erforderlich';
        isValid = false;
    }

    if (!lastname.value.trim()) {
        errors.value.lastname = 'Nachname ist erforderlich';
        isValid = false;
    }

    if (!gendre.value) {
        errors.value.gendre = 'Geschlecht ist erforderlich';
        isValid = false;
    }

    if (!birthDate.value) {
        errors.value.birthDate = 'Geburtsdatum ist erforderlich';
        isValid = false;
    }

    if (!email.value.trim()) {
        errors.value.email = 'E-Mail ist erforderlich';
        isValid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
        errors.value.email = 'Bitte geben Sie eine gültige E-Mail-Adresse ein';
        isValid = false;
    }

    if (!phone.value.trim()) {
        errors.value.phone = 'Telefonnummer ist erforderlich';
        isValid = false;
    }

    return isValid;
};


const handleAddMember = (newMember) => {
    console.log('Add New Member:', newMember);
    const newId = Math.max(...authData.value.userProfile.familyMembers.map(m => m.id)) + 1;
    authData.value.userProfile.familyMembers.push({
        id: newId,
        ...newMember
    });
};


const handleUserSubmission = (userId: number) => {
    console.log(`UserId is ${userId}`);
};

const handleSubmitForSelf = (userId) => {
    console.log(`Reservation for me ${userId}`);
    firstName.value = authData.value.userProfile.firstName;
    lastname.value = authData.value.userProfile.lastName;
    email.value = authData.value.userProfile.email;

    isUserSelected.value = true;
    emit('user-selection-change', true);
};

const handleSubmitForFamily = (memberIds) => {
    console.log(`Reservation for family members: ${memberIds}`);
    emit('update:showForm', true);
};


watch(firstName, (newValue) => {
    if (newValue.trim()) {
        errors.value.firstName = '';
    }
});

watch(lastname, (newValue) => {
    if (newValue.trim()) {
        errors.value.lastname = '';
    }
});

watch(gendre, (newValue) => {
    if (newValue) {
        errors.value.gendre = '';
    }
});

watch(birthDate, (newValue) => {
    if (newValue) {
        errors.value.birthDate = '';
    }
});

watch(email, (newValue) => {
    if (newValue.trim()) {
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(newValue)) {
            errors.value.email = 'Bitte geben Sie eine gültige E-Mail-Adresse ein';
        } else {
            errors.value.email = '';
        }
    }
});

watch(phone, (newValue) => {
    if (newValue.trim()) {
        if (!/^\d{10}$/.test(newValue.replace(/\D/g, ''))) {
            errors.value.phone = 'Bitte geben Sie eine gültige Telefonnummer ein';
        } else {
            errors.value.phone = '';
        }
    }
});

watch(message, (newValue) => {
    if (errors.value.message) {
        errors.value.message = '';
    }
});
</script>

<template>
    <FormLayout :description="props.title">
        <div v-if="props.showForm">
            <form @submit.prevent="handleSubmit" class="space-y-6 py-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                    <div class="grid gap-2">
                        <Input
                            id="firstname"
                            type="text"
                            v-model="firstName"
                            autocomplete="given-name"
                            placeholder="Vorname"
                            class="[&::placeholder]:text-lg [&::placeholder]:opacity-100 h-16"
                            :class="{'border-red-500': errors.firstName}"
                        />
                        <InputError :message="errors.firstName" />
                    </div>
                    <div class="grid gap-2">
                        <Input
                            id="lastname"
                            type="text"
                            v-model="lastname"
                            autocomplete="family-name"
                            placeholder="Nachname"
                            class="[&::placeholder]:text-lg [&::placeholder]:opacity-100 h-16"
                            :class="{'border-red-500': errors.lastname}"
                        />
                        <InputError :message="errors.lastname" />
                    </div>
                </div>


                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                    <div class="mb-2">
                        <SelectInput
                            id="gendre"
                            placeholder="Geschlecht"
                            :modelValue="gendre"
                            @update:modelValue="value => gendre = value"
                            :options="gendreOptions"
                            class="h-16 text-lg text-gray-500"
                            :class="{'border-red-500': errors.gendre}"
                        />
                        <InputError :message="errors.gendre" />
                    </div>

                    <div class="grid gap-2">
                        <DatePicker
                            v-model="birthDate"
                            placeholder="Geburtsdatum"
                            :showIcon="true"
                            iconDisplay="input"
                            class="w-full"
                            inputClass="h-16 text-lg w-full rounded-md border border-gray-300"
                            :class="{'border-red-500': errors.birthDate}"
                        />
                        <InputError :message="errors.birthDate" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                    <div class="grid gap-2">
                        <Input
                            id="email"
                            type="email"
                            v-model="email"
                            autocomplete="email"
                            placeholder="Email@example.com"
                            class="h-16 text-lg text-gray-500"
                            :class="{'border-red-500': errors.email}"
                        />
                        <InputError :message="errors.email" />
                    </div>

                    <div class="grid gap-2">
                        <Input
                            id="phone"
                            type="text"
                            v-model="phone"
                            autocomplete="tel"
                            placeholder="Mobiltelefonnummer"
                            class="[&::placeholder]:text-lg [&::placeholder]:opacity-100 h-16"
                            :class="{'border-red-500': errors.phone}"
                        />
                        <InputError :message="errors.phone" />
                    </div>
                </div>

                <div class="grid gap-2">
                    <textarea
                        id="message"
                        v-model="message"
                        rows="4"
                        placeholder="Ihre Mitteilung an uns"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 text-sm [&::placeholder]:text-lg [&::placeholder]:opacity-100"
                        :class="{'border-red-500': errors.message}"
                    ></textarea>
                    <InputError :message="errors.message" />
                </div>

                <div class="flex justify-between gap-3 pt-14">
                    <Button
                        type="button"
                        @click="$emit('cancel')"
                        class="px-6 py-2 bg-orange-500 text-white rounded-md hover:bg-orange-600"
                    >
                        Abbrechen
                    </Button>
                    <Button
                        type="submit"
                        class="px-6 py-2 bg-orange-500 text-white rounded-md hover:bg-orange-600"
                        :disabled="processing"
                    >
                        {{ processing ? 'Wird verarbeitet...' : 'Buchung einrichten' }}
                    </Button>
                </div>
            </form>

            <div class="bg-gray-100 p-4 my-4 rounded">
                <p>Vorname: "{{ firstName }}"</p>
                <p>Nachname: "{{ lastname }}"</p>
                <p>Geschlecht: "{{ gendre }}"</p>
                <p>Geburtsdatum: "{{ formattedBirthDate }}"</p>
                <p>Email: "{{ email }}"</p>
                <p>Telephone: "{{ phone }}"</p>
            </div>
        </div>

        <div v-else>
            <AppointmentMembers
                :is-authenticated="authData.isAuthenticated"
                :user-profile="authData.userProfile"
                @update:selected-members="selectedFamilyMembers = $event"
                @add-member="handleAddMember"
                @submit-user="handleUserSubmission"
                @user-selection-change="isUserSelected = $event"
                @submit-for-self="handleUserSubmission"
                @submit-for-family="handleSubmitForFamily"
            />

            <Button
                @click="$emit('update:showForm', true)"
                class="bg-appointmentCard text-lg text-orange-500 hover:text-orange-700 mb-6"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                Fügen Sie ein neues Mitglied hinzu
            </Button>
        </div>
    </FormLayout>
</template>

<style scoped>
.space-y-6 > :not([hidden]) ~ :not([hidden]) {
    --tw-space-y-reverse: 0;
    margin-top: 0 !important;
    margin-bottom: 0 !important;
}

::placeholder,
input::placeholder,
textarea::placeholder,
select::placeholder {
    color: #6B7280;
    font-size: 1.125rem;
    opacity: 1 !important;
}

</style>
