<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import SelectInput from '@/components/appointment/form/appointment/SelectInput.vue';
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import FormLayout from '@/layouts/appointment/FormLayout.vue';
import AppointmentMembers from './AppointmentMembers.vue';
import { Button } from '@/components/ui/button';
import DatePicker from 'primevue/datepicker';
import { usePage } from '@inertiajs/vue3';

const page = usePage().props;
const processing = ref(false);
const formattedBirthDate = ref('');
const selectedFamilyMembers = ref<number[]>([]);
const userAuth = computed(() => page.auth?.user);

const userProfile = computed(() => {
    if (userAuth.value) {
        return {
            id: userAuth.value.id,
            name: userAuth.value.name,
            email: userAuth.value.email,
            familyMembers: userAuth.value.family_members || [] 
        };
    }
    return null;
});


// eslint-disable-next-line vue/no-dupe-keys
const errors = ref({
    firstName: '',
    lastname: '',
    gender: '',
    birthDate: '',
    email: '',
    phone: '',
    message: '',
});

const props = defineProps<{
    firstName: string;
    lastname: string;
    gender: string;
    birthDate: string;
    email: string;
    phone: string;
    message: string;
    showForm: boolean;
    errors: Record<string, string>;
    title: string;
    isUserSelected: boolean;
    isAuthenticated: boolean;
    userProfile?: {
        id: number;
        name: string;
        email: string;
        familyMembers: Array<{
            id: number;
            name: string;
            relation: string;
            email?: string;
        }>;
    };
}>();

const emit = defineEmits<{
    (e: 'update:firstName', value: string): void;
    (e: 'update:lastname', value: string): void;
    (e: 'update:gender', value: string): void;
    (e: 'update:birthDate', value: string): void;
    (e: 'update:email', value: string): void;
    (e: 'update:phone', value: string): void;
    (e: 'update:message', value: string): void;
    (e: 'update:showForm', value: boolean): void;
    (e: 'submit-user', userId: number): void;
    (e: 'submit'): void;
    (e: 'user-selection-change', value: boolean): void;
    (e: 'cancel'): void;
    (e: 'update:isUserSelected', value: boolean): void;
}>();

const genderOptions = [
    { value: 'Männlich', name: 'Männlich' },
    { value: 'Weiblich', name: 'Weiblich' },
    { value: 'Divers', name: 'Divers' },
];

const firstName = computed({
    get: () => props.firstName,
    set: (val) => emit('update:firstName', val),
});
const lastname = computed({
    get: () => props.lastname,
    set: (val) => emit('update:lastname', val),
});
const gender = computed({
    get: () => props.gender,
    set: (val) => emit('update:gender', val),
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

const isUserSelected = computed({
    get: () => props.isUserSelected,
    set: (val) => emit('update:isUserSelected', val),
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

    if (!gender.value) {
        errors.value.gender = 'Geschlecht ist erforderlich';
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
    if (userProfile.value && userProfile.value.familyMembers) {
        const ids = userProfile.value.familyMembers.map(m => m.id);
        const newId = ids.length > 0 ? Math.max(...ids) + 1 : 1;
        userProfile.value.familyMembers.push({
            id: newId,
            ...newMember
        });
    }
};

const handleUserSubmission = (userId: number) => {
    emit('submit-user', userId);
    emit('user-selection-change', true);
    console.log(`UserId is ${userId}`);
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

watch(gender, (newValue) => {
    if (newValue) {
        errors.value.gender = '';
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

    // Removed duplicate declaration of isAuthenticated

</script>

<template>
    <FormLayout :description="props.title">
        <!-- New Member Form -->
        <div v-if="props.showForm">
            <div class="mb-6 p-4 rounded-lg bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800">
                <div class="flex items-start gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600 dark:text-blue-400 flex-shrink-0 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    <p class="text-sm text-blue-800 dark:text-blue-200">Bitte füllen Sie die folgenden Felder aus, um einen Termin für ein neues Familienmitglied zu buchen.</p>
                </div>
            </div>

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <!-- Name Fields -->
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="firstname" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Vorname <span class="text-red-500">*</span>
                        </label>
                        <Input
                            id="firstname"
                            type="text"
                            v-model="firstName"
                            autocomplete="given-name"
                            placeholder="Max"
                            class="h-12"
                            :class="{ 'border-red-500 focus:border-red-500': errors.firstName }"
                            aria-required="true"
                            :aria-invalid="!!errors.firstName"
                            :aria-describedby="errors.firstName ? 'firstname-error' : undefined"
                        />
                        <InputError id="firstname-error" :message="errors.firstName" />
                    </div>

                    <div class="space-y-2">
                        <label for="lastname" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Nachname <span class="text-red-500">*</span>
                        </label>
                        <Input
                            id="lastname"
                            type="text"
                            v-model="lastname"
                            autocomplete="family-name"
                            placeholder="Mustermann"
                            class="h-12"
                            :class="{ 'border-red-500 focus:border-red-500': errors.lastname }"
                            aria-required="true"
                            :aria-invalid="!!errors.lastname"
                            :aria-describedby="errors.lastname ? 'lastname-error' : undefined"
                        />
                        <InputError id="lastname-error" :message="errors.lastname" />
                    </div>
                </div>

                <!-- Gender & Birth Date -->
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="gender" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Geschlecht <span class="text-red-500">*</span>
                        </label>
                        <SelectInput
                            id="gender"
                            label="Geschlecht"
                            placeholder="Bitte auswählen"
                            :modelValue="gender"
                            @update:modelValue="(value) => (gender = value)"
                            :options="genderOptions"
                            class="h-12"
                            :class="{ 'border-red-500': errors.gender }"
                            aria-required="true"
                        />
                        <InputError :message="errors.gender" />
                    </div>

                    <div class="space-y-2">
                        <label for="birthDate" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Geburtsdatum <span class="text-red-500">*</span>
                        </label>
                        <DatePicker
                            id="birthDate"
                            v-model="birthDate"
                            placeholder="TT.MM.JJJJ"
                            :showIcon="true"
                            iconDisplay="input"
                            class="w-full"
                            inputClass="h-12 w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder:text-gray-500 dark:placeholder:text-gray-400"
                            :class="{ 'border-red-500': errors.birthDate }"
                            aria-required="true"
                        />
                        <InputError :message="errors.birthDate" />
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            E-Mail-Adresse <span class="text-red-500">*</span>
                        </label>
                        <Input
                            id="email"
                            type="email"
                            v-model="email"
                            autocomplete="email"
                            placeholder="max.mustermann@beispiel.de"
                            class="h-12"
                            :class="{ 'border-red-500 focus:border-red-500': errors.email }"
                            aria-required="true"
                            :aria-invalid="!!errors.email"
                            :aria-describedby="errors.email ? 'email-error' : undefined"
                        />
                        <InputError id="email-error" :message="errors.email" />
                    </div>

                    <div class="space-y-2">
                        <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Telefonnummer <span class="text-red-500">*</span>
                        </label>
                        <Input
                            id="phone"
                            type="tel"
                            v-model="phone"
                            autocomplete="tel"
                            placeholder="+49 123 456789"
                            class="h-12"
                            :class="{ 'border-red-500 focus:border-red-500': errors.phone }"
                            aria-required="true"
                            :aria-invalid="!!errors.phone"
                            :aria-describedby="errors.phone ? 'phone-error' : undefined"
                        />
                        <InputError id="phone-error" :message="errors.phone" />
                    </div>
                </div>

                <!-- Message -->
                <div class="space-y-2">
                    <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Nachricht (optional)
                    </label>
                    <textarea
                        id="message"
                        v-model="message"
                        rows="4"
                        placeholder="Teilen Sie uns weitere Informationen mit..."
                        class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary placeholder:text-gray-500 dark:placeholder:text-gray-400"
                        :class="{ 'border-red-500 focus:border-red-500': errors.message }"
                        :aria-describedby="errors.message ? 'message-error' : undefined"
                    ></textarea>
                    <InputError id="message-error" :message="errors.message" />
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row justify-between gap-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Button
                        type="button"
                        @click="$emit('cancel')"
                        variant="outline"
                        class="w-full sm:w-auto min-w-[140px]"
                    >
                        Abbrechen
                    </Button>
                    <Button
                        type="submit"
                        class="w-full sm:w-auto min-w-[140px]"
                        :disabled="processing"
                    >
                        <span v-if="processing" class="flex items-center gap-2">
                            <div class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-solid border-white border-r-transparent"></div>
                            Wird verarbeitet...
                        </span>
                        <span v-else>Termin buchen</span>
                    </Button>
                </div>
            </form>
        </div>

        <!-- User Selection -->
        <div v-else>
            <AppointmentMembers
                :is-authenticated="isAuthenticated"
                @update:selected-members="selectedFamilyMembers = $event"
                @add-member="handleAddMember"
                @submit-user="handleUserSubmission"
                @user-selection-change="isUserSelected = $event"
                @submit-for-self="handleUserSubmission"
                @submit-for-family="handleSubmitForFamily"
                :user-profile="userProfile"
            />

            <Button
                v-if="!isUserSelected"
                @click="$emit('update:showForm', true)"
                variant="outline"
                class="w-full sm:w-auto mt-6 border-dashed border-2"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path
                        fill-rule="evenodd"
                        d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
                        clip-rule="evenodd"
                    />
                </svg>
                Neues Familienmitglied hinzufügen
            </Button>
        </div>
    </FormLayout>
</template>

<style scoped>
::placeholder,
input::placeholder,
textarea::placeholder,
select::placeholder {
    opacity: 1 !important;
}
</style>
