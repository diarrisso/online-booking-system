<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { useToast } from 'primevue/usetoast';

const props = defineProps({
    appointment: Object
});


const isResending = ref(false);
const toast = useToast();
const formatDate = (dateStr) => {
    if (!dateStr) return '';
    const date = new Date(dateStr);
    return new Intl.DateTimeFormat('fr-FR', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    }).format(date);
};
const formatTime = (dateStr) => {
    if (!dateStr) return '';
    const date = new Date(dateStr);
    return new Intl.DateTimeFormat('fr-FR', {
        hour: '2-digit',
        minute: '2-digit'
    }).format(date);
};

const resendConfirmation = () => {
    isResending.value = true;

    router.post(route('appointment.resend-confirmation', { reference: props.appointment.reference }), {}, {
        onSuccess: () => {
            isResending.value = false;
            toast.add({
                severity: 'success',
                summary: 'Email Resend ',
                detail: 'A new confirmation email has been sent. Please check your reception box.',
                life: 5000,
                closable: true
            });
        },
        onError: (errors) => {
            isResending.value = false;
            toast.add({
                severity: 'error',
                summary: 'Erreur',
                detail: 'An error occurred when sending the email. Please try again.',
                life: 5000,
                closable: true
            });
        }
    });
};
</script>

<template>
    <div class="flex items-center justify-center min-h-screen bg-gray-100">
        <div class="bg-white rounded-lg shadow-xl p-8 max-w-md w-full">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-yellow-100">
                    <svg class="h-6 w-6 text-yellow-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>

                <h2 class="mt-3 text-xl font-medium text-gray-900">Confirmation of required appointments/h2>

                    <div class="mt-4">
                        <p class="text-sm text-gray-500">
                            Before accessing your profile, you must confirm your appointment. Please check your email
                            for the confirmation link.
                        </p>

                        <div v-if="appointment" class="mt-4 bg-yellow-50 p-4 rounded-md">
                            <div class="text-sm text-yellow-700">
                                <p class="font-medium">Details of the Appointment :</p>
                                <p>Référence : {{ appointment.reference }}</p>
                                <p>Date : {{ formatDate(appointment.appointment_date) }}</p>
                                <p>Heure : {{ formatTime(appointment.appointment_date) }}</p>
                                <p v-if="appointment.doctor_name">Médecin : Dr. {{ appointment.doctor_name }}</p>
                            </div>
                        </div>
                        <div v-else class="mt-4 bg-red-50 p-4 rounded-md">
                            <p class="text-sm text-red-700">
                                No appointments found. Please make an appointment.
                            </p>
                        </div>

                        <div class="mt-6">
                            <p class="text-sm text-gray-500 mb-4">
                                If you have not received the confirmation email, you can request a new :
                                <p>

                                    <div v-if="appointment" class="space-y-4">
                                        <button
                                            @click="resendConfirmation"
                                            :disabled="isResending"
                                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
                                        >
                                            <span v-if="isResending">Sending In progress...</span>
                                            <span v-else>Resend the confirmation email</span>
                                        </button>

                                        <Link
                                            :href="route('appointments.index')"
                                            class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                        >
                                            Back to appointments
                                        </Link>
                                    </div>
                                    <div v-else>
                                        <Link
                                            :href="route('appointments.create')"
                                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                                        >
                                            Make an appointment
                                        </Link>
                                    </div>
                        </div>

                        <div class="mt-6">
                            <p class="text-xs text-red-500">
                                <strong>Warming :</strong>Your appointment will be automatically canceled if it is not
                                confirmed within 24 hours.
                            </p>
                        </div>
                    </div>
            </div>
        </div>
    </div>
</template>
