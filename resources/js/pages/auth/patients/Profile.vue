<script lang="ts" setup>
import { usePatientForm } from '@/composables/forms/usePatientForm';
import { useToast } from 'primevue/usetoast';

const { form, loading, successMessage, errorMessage, saveProfile, resetForm, clearMessages } = usePatientForm();

const toast = useToast();
async function handleSubmit() {
    const success = await saveProfile();

    if (success) {
        toast.add({
            severity: 'success',
            summary: 'Success',
            detail: successMessage,
            life: 3000,
            closable: true,
        });

        console.log('Form submitted successfully');
    }

    toast.add({
        severity: 'error',
        summary: 'Error',
        detail: successMessage,
        life: 3000,
        closable: true,
    });

    console.log('Form submitted error');
}
</script>

<template>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
        <!-- Header -->
        <header class="bg-white shadow-md dark:bg-gray-800 dark:shadow-gray-900">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-20 items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"
                            />
                        </svg>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Patient Registration Form</h1>
                    </div>
                </div>
            </div>
        </header>

        <div class="container mx-auto px-4 pt-6">
            <div
                v-if="successMessage"
                class="mb-6 flex items-center justify-between rounded-lg border-l-4 border-green-500 bg-green-50 p-4 shadow-sm"
            >
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mr-3 h-5 w-5 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                        <path
                            fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    <span class="text-green-700">{{ successMessage }}</span>
                </div>
                <button @click="clearMessages" class="text-green-600 hover:text-green-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path
                            fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"
                        />
                    </svg>
                </button>
            </div>

            <div v-if="errorMessage" class="mb-6 flex items-center justify-between rounded-lg border-l-4 border-red-500 bg-red-50 p-4 shadow-sm">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mr-3 h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                        <path
                            fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    <span class="text-red-700">{{ errorMessage }}</span>
                </div>
                <button @click="clearMessages" class="text-red-600 hover:text-red-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path
                            fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"
                        />
                    </svg>
                </button>
            </div>
        </div>

        <div v-if="loading" class="flex items-center justify-center py-12">
            <div
                class="h-12 w-12 animate-spin rounded-full border-4 border-gray-200 border-t-blue-600 dark:border-gray-700 dark:border-t-blue-400"
            ></div>
        </div>

        <div v-else class="container mx-auto px-4 pb-12">
            <div class="overflow-hidden rounded-lg bg-white shadow-lg dark:bg-gray-800 dark:shadow-gray-900">
                <div class="border-b border-gray-200 bg-gray-50 px-6 py-5 dark:border-gray-700 dark:bg-gray-800">
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-white">Patient Information</h2>
                    <p class="mt-1 text-sm text-gray-800 dark:text-gray-300">
                        Please complete all required fields (*) before scheduling an appointment.
                    </p>
                </div>

                <form @submit.prevent="handleSubmit" class="px-6 py-6">
                    <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                        <div>
                            <label for="first_name" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">First Name*</label>
                            <input
                                id="first_name"
                                type="text"
                                v-model="form.first_name"
                                class="block w-full rounded-md border border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm transition placeholder:text-gray-500 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                                placeholder="Your first name"
                                required
                            />
                        </div>

                        <div>
                            <label for="last_name" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Last Name*</label>
                            <input
                                id="last_name"
                                type="text"
                                v-model="form.last_name"
                                class="block w-full rounded-md border border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm transition placeholder:text-gray-500 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                                placeholder="Your last name"
                                required
                            />
                        </div>

                        <div>
                            <label for="date_of_birth" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Date of Birth*</label>
                            <input
                                id="date_of_birth"
                                type="date"
                                v-model="form.date_of_birth"
                                class="block w-full rounded-md border border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                                required
                            />
                        </div>

                        <div>
                            <label for="gender" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Gender*</label>
                            <select
                                id="gender"
                                v-model="form.gender"
                                class="block w-full rounded-md border border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                                required
                            >
                                <option value="">Select</option>
                                <option value="Männlich">Männlich</option>
                                <option value="Weiblich">Weiblich</option>
                                <option value="Divers">Divers</option>
                            </select>
                        </div>

                        <div>
                            <label for="email" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Email*</label>
                            <input
                                id="email"
                                type="email"
                                v-model="form.email"
                                class="block w-full rounded-md border border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm transition placeholder:text-gray-500 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                                placeholder="your.email@example.com"
                                required
                            />
                        </div>

                        <div>
                            <label for="phone" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Phone Number*</label>
                            <input
                                id="phone"
                                type="tel"
                                v-model="form.phone"
                                class="block w-full rounded-md border border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm transition placeholder:text-gray-500 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                                placeholder="Your phone number"
                                required
                            />
                        </div>

                        <div class="md:col-span-2">
                            <label for="address" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Address</label>
                            <input
                                id="address"
                                type="text"
                                v-model="form.address"
                                class="block w-full rounded-md border border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm transition placeholder:text-gray-500 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                                placeholder="Your street address"
                            />
                        </div>

                        <div class="mt-6 md:col-span-2">
                            <h3 class="mb-4 text-lg font-medium text-gray-800 dark:text-white">Medical Information</h3>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div>
                                    <label for="blood_type" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Blood Type</label>
                                    <select
                                        id="blood_type"
                                        v-model="form.blood_type"
                                        class="block w-full rounded-md border border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                                    >
                                        <option value="">Select</option>
                                        <option value="A+">A+</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B-">B-</option>
                                        <option value="AB+">AB+</option>
                                        <option value="AB-">AB-</option>
                                        <option value="O+">O+</option>
                                        <option value="O-">O-</option>
                                        <option value="Unknown">Unknown</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="allergies" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Allergies</label>
                                    <input
                                        id="allergies"
                                        type="text"
                                        v-model="form.allergies"
                                        class="block w-full rounded-md border border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm transition placeholder:text-gray-500 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                                        placeholder="List any allergies, or type 'None'"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 flex justify-end space-x-4 border-t border-gray-200 pt-6">
                        <button
                            type="button"
                            @click="resetForm"
                            class="rounded-md border border-gray-300 bg-white px-6 py-3 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                        >
                            Reset Form
                        </button>
                        <button
                            type="submit"
                            class="rounded-md bg-blue-600 px-6 py-3 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            Save and Continue
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
