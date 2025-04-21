<script lang="ts" setup>
import { ref } from 'vue';

interface Patient {
    first_name: string;
    last_name: string;
    date_of_birth: string;
    gender: string;
    email?: string;
    phone?: string;
    doctor?: string;
    primary_insurance?: string;
    relation?: string;
    comment?: string;
    address?: string;
    city?: string;
    state?: string;
    country?: string;
    postal_code?: string;
}

interface Consultation {
    id: number;
    date: string;
    doctor: string;
    reason: string;
}

interface Appointment {
    id: number;
    date: string;
    time_slot: string;
    doctor: string;
    type: string;
    reason?: string;
    insurance?: string;
    status?: string;
    confirmed_at?: string;
    reference?: string;
    is_first_visit?: boolean;
    note?: string;
    user?: string;
}

const props = defineProps<{
    patient: Patient[];
    upcomingAppointment: Appointment | null;
}>();

const editMode = ref(false);
const loading = ref(false);
const successMessage = ref('');

const form = ref({
    email: 'teste@gmail.com',
    phone: '017678588859',
    current_password: '',
    password: '',
    password_confirmation: '',
});

//const patientFullName = computed(() => `${props.patient.last_name} ${props.patient.first_name}`)

function formatDate(dateStr: string): string {
    const date = new Date(dateStr);
    return date.toLocaleDateString();
}

function saveProfile() {
    loading.value = true;
    setTimeout(() => {
        loading.value = false;
        successMessage.value = 'Profile successfully updated!';
        editMode.value = false;
    }, 1000);
}
</script>

<template>
    <div class="min-h-screen bg-gray-100">
        <div class="mb-10 bg-white shadow">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 justify-between">
                    <div class="flex items-center">
                        <h1 class="text-2xl font-bold text-gray-900">My Profile</h1>
                    </div>
                    <div class="flex items-center">
                        <button
                            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
                            @click="editMode = !editMode"
                        >
                            {{ editMode ? 'Cancel' : 'Edit Profile' }}
                        </button>
                        <button
                            v-if="editMode"
                            class="ml-3 rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700"
                            @click="saveProfile"
                        >
                            Save
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="successMessage" class="container relative mx-auto mb-4 rounded border border-green-400 bg-green-100 px-4 py-3 text-green-700">
            {{ successMessage }}
            <button @click="successMessage = ''" class="absolute right-0 top-0 p-3">
                <span class="text-green-500">&times;</span>
            </button>
        </div>

        <div v-if="loading" class="flex items-center justify-center py-12">
            <div class="h-12 w-12 animate-spin rounded-full border-b-2 border-blue-500"></div>
        </div>

        <div v-else class="grid grid-cols-1 gap-6 md:grid-cols-3">
            <div class="md:col-span-2">
                <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <h2 class="text-lg font-medium leading-6 text-gray-900">Personal Information</h2>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">Basic and contact information</p>
                    </div>

                    <div class="border-t border-gray-200">
                        <dl>
                            <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">Masingacite Diarrisso</dd>
                            </div>

                            <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0"></dd>
                            </div>

                            <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500">Gender</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0"></dd>
                            </div>

                            <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500">Email Address</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                                    <div v-if="!editMode"></div>
                                    <div v-else>
                                        <input
                                            type="email"
                                            v-model="form.email"
                                            class="block w-full rounded-md border border-gray-300 p-2 focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                            placeholder="Email"
                                        />
                                    </div>
                                </dd>
                            </div>

                            <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500">Phone Number</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                                    <div v-if="!editMode"></div>
                                    <div v-else>
                                        <input
                                            type="tel"
                                            v-model="form.phone"
                                            class="block w-full rounded-md border border-gray-300 p-2 focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                            placeholder="Phone"
                                        />
                                    </div>
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
