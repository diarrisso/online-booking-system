<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    currentPatientProfile: {
        type: Array,
        required: true,
    },
});

const hasProfile = computed(() => {
    return props.currentPatientProfile && props.currentPatientProfile.length > 0;
});

const patientProfile = computed(() => {
    return hasProfile.value ? props.currentPatientProfile[0] : null;
});
const hasAnyMedicalInfo = computed(() => {
    if (!patientProfile.value) return false;
    return !!(
        patientProfile.value.primary_insurance ||
        patientProfile.value.doctor ||
        patientProfile.value.allergies ||
        patientProfile.value.comment
    );
});

const getInitials = (firstName, lastName) => {
    const first = firstName ? firstName.charAt(0).toUpperCase() : '';
    const last = lastName ? lastName.charAt(0).toUpperCase() : '';
    return first + last;
};

const formatDate = (dateString) => {
    if (!dateString) return 'Non renseigné';
    const date = new Date(dateString);
    return date.toLocaleDateString('de-DE', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
    });
};

const formatDateTime = (dateString) => {
    if (!dateString) return 'Non renseigné';
    const date = new Date(dateString);
    return date.toLocaleDateString('de-DE', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const calculateAge = (dateString) => {
    if (!dateString) return '-';
    const birthDate = new Date(dateString);
    const today = new Date();
    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDiff = today.getMonth() - birthDate.getMonth();

    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }

    return age;
};

const formatGender = (gender) => {
    if (!gender) return '';

    const genderMap = {
        M: 'Masculin',
        F: 'Féminin',
        O: 'Autre',
        male: 'Masculin',
        female: 'Féminin',
        other: 'Autre',
        Divers: 'Divers',
    };

    return genderMap[gender] || gender;
};

const formatAddress = (patient) => {
    if (!patient || !patient.address) return '';

    let address = patient.address;

    if (patient.city || patient.postal_code) {
        address += ', ';
        if (patient.postal_code) address += patient.postal_code + ' ';
        if (patient.city) address += patient.city;
    }

    if (patient.state || patient.country) {
        address += ', ';
        if (patient.state) address += patient.state + ', ';
        if (patient.country) address += patient.country;
    }

    return address;
};
</script>

<template>
    <div class="min-h-screen bg-gray-50 py-8 dark:bg-gray-900">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="mb-8 overflow-hidden rounded-lg bg-white shadow-md dark:bg-gray-800">
                <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-4">
                    <h1 class="text-2xl font-bold text-white">Patient</h1>
                </div>

                <div v-if="!hasProfile" class="border-l-4 border-yellow-400 bg-yellow-50 p-6 dark:bg-yellow-900/20">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path
                                    fill-rule="evenodd"
                                    d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700 dark:text-yellow-400">
                                You have not yet created your patient profile. Please complete your information to continue.
                            </p>
                            <div class="mt-4">
                                <Link
                                    :href="route('patient-profile.create')"
                                    class="rounded-md bg-blue-500 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-600"
                                >
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else class="divide-y divide-gray-200 dark:divide-gray-700">
                    <div class="p-6">
                        <h2 class="mb-4 text-lg font-medium text-gray-900 dark:text-white">Private Information</h2>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <div class="mb-6 flex items-center">
                                    <div
                                        class="mr-4 flex h-16 w-16 items-center justify-center rounded-full bg-gradient-to-r from-blue-400 to-indigo-500 text-xl font-bold text-white"
                                    >
                                        {{ getInitials(patientProfile.first_name, patientProfile.last_name) }}
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-800 dark:text-white">
                                            {{ patientProfile.first_name }} {{ patientProfile.last_name }}
                                        </h3>
                                        <p class="text-sm text-gray-800 dark:text-gray-300"></p>
                                    </div>
                                </div>

                                <div class="space-y-3">
                                    <div class="flex">
                                        <span class="w-32 text-sm font-medium text-gray-800 dark:text-gray-300">Gender:</span>
                                        <span class="text-sm text-gray-900 dark:text-white">{{ formatGender(patientProfile.gender) }}</span>
                                    </div>
                                    <div class="flex">
                                        <span class="w-32 text-sm font-medium text-gray-800 dark:text-gray-300">Date of birthday:</span>
                                        <span class="text-sm text-gray-900 dark:text-white">{{ formatDate(patientProfile.date_of_birth) }}</span>
                                    </div>
                                    <div class="flex">
                                        <span class="w-32 text-sm font-medium text-gray-800 dark:text-gray-300">Old:</span>
                                        <span class="text-sm text-gray-900 dark:text-white"
                                            >{{ calculateAge(patientProfile.date_of_birth) }} ans</span
                                        >
                                    </div>
                                    <div class="flex" v-if="patientProfile.blood_type">
                                        <span class="w-32 text-sm font-medium text-gray-800 dark:text-gray-300">Groupe sanguine:</span>
                                        <span class="text-sm text-gray-900 dark:text-white">{{ patientProfile.blood_type }}</span>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="space-y-3">
                                    <div class="flex">
                                        <span class="w-32 text-sm font-medium text-gray-800 dark:text-gray-300">Email:</span>
                                        <span class="text-sm text-gray-900 dark:text-white">{{ patientProfile.email }}</span>
                                    </div>
                                    <div class="flex">
                                        <span class="w-32 text-sm font-medium text-gray-800 dark:text-gray-300">Telephone:</span>
                                        <span class="text-sm text-gray-900 dark:text-white">{{ patientProfile.phone }}</span>
                                    </div>
                                    <div class="flex" v-if="patientProfile.address">
                                        <span class="w-32 text-sm font-medium text-gray-800 dark:text-gray-300">Address:</span>
                                        <span class="text-sm text-gray-900 dark:text-white">{{ formatAddress(patientProfile) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6" v-if="hasAnyMedicalInfo">
                        <h2 class="mb-4 text-lg font-medium text-gray-900 dark:text-white">Information medicals</h2>
                        <div class="space-y-4">
                            <div v-if="patientProfile.primary_insurance">
                                <span class="text-sm font-medium text-gray-800 dark:text-gray-300">Insurance :</span>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ patientProfile.primary_insurance }}</p>
                            </div>

                            <div v-if="patientProfile.doctor">
                                <span class="text-sm font-medium text-gray-800 dark:text-gray-300">Doctor:</span>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ patientProfile.doctor }}</p>
                            </div>

                            <div v-if="patientProfile.allergies">
                                <span class="text-sm font-medium text-gray-800 dark:text-gray-300">Allergies:</span>
                                <div class="mt-1 rounded-md bg-red-50 p-3 dark:bg-red-900/20">
                                    <p class="text-sm text-red-700 dark:text-red-400">{{ patientProfile.allergies }}</p>
                                </div>
                            </div>

                            <div v-if="patientProfile.comment">
                                <span class="text-sm font-medium text-gray-800 dark:text-gray-300">Notes medical:</span>
                                <p class="mt-1 whitespace-pre-line text-sm text-gray-900 dark:text-white">{{ patientProfile.comment }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-between p-6">
                        <div class="text-sm text-gray-800 dark:text-gray-300">Latest Update: {{ formatDateTime(patientProfile.updated_at) }}</div>
                        <div class="flex space-x-3">
                            <Link
                                :href="route('patient-profile.edit', patientProfile.id)"
                                class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                            >
                                <svg
                                    class="-ml-1 mr-2 h-5 w-5 text-gray-700 dark:text-gray-300"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20"
                                    fill="currentColor"
                                >
                                    <path
                                        d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"
                                    />
                                </svg>
                                Update
                            </Link>
                            <Link
                                :href="route('appointments.create')"
                                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                            >
                                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path
                                        fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                                Make new appointment
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
