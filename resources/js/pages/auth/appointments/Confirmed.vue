<script setup>
const props = defineProps({
    message: {
        type: String,
        default: '',
    },
    appointment: {
        type: Object,
        default: () => null,
    },
});

const formatDate = (dateString) => {
    if (!dateString) return '';

    const date = new Date(dateString);
    // Tableau des jours en français
    const days = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
    // Tableau des mois en français
    const months = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

    return `${days[date.getDay()]} ${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
};

// Fonction pour obtenir le nom du médecin selon les données disponibles
const getMedecin = () => {
    if (props.appointment?.doctor?.name) {
        return props.appointment.doctor.name;
    }

    if (props.appointment?.slot?.doctor) {
        return 'Dr. ' + props.appointment.slot.doctor;
    }

    return 'Non spécifié';
};
</script>

<template>
    <div class="flex min-h-screen flex-col justify-center bg-gray-100 py-12 sm:px-6 lg:px-8">
        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white px-4 py-8 shadow sm:rounded-lg sm:px-10">
                <div class="text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-100">
                        <svg
                            class="h-10 w-10 text-green-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">Rendez-vous confirmé !</h2>

                    <p class="mt-2 text-center text-sm text-gray-600">
                        {{ message || 'Votre rendez-vous a été confirmé avec succès.' }}
                    </p>

                    <div v-if="appointment" class="mt-6">
                        <div class="rounded-md bg-blue-50 p-4">
                            <div class="flex">
                                <div class="ml-3 flex-1 md:flex md:justify-between">
                                    <div class="text-left">
                                        <h3 class="text-sm font-medium text-blue-800">Détails du rendez-vous</h3>
                                        <div class="mt-2 text-sm text-blue-700">
                                            <p v-if="appointment.reference" class="font-medium">N° de référence: {{ appointment.reference }}</p>
                                            <p>Date: {{ formatDate(appointment.date) }}</p>
                                            <p>Heure: {{ appointment.slot?.time || 'Non spécifiée' }}</p>
                                            <p>Médecin: {{ getMedecin() }}</p>
                                            <p v-if="appointment.appointmentType">
                                                Type: {{ appointment.appointmentType.name || 'Consultation standard' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 border-t border-gray-200 pt-6">
                        <p class="mb-4 text-sm text-gray-500">Nous vous enverrons un rappel par email 24 heures avant votre rendez-vous.</p>

                        <div class="flex items-center justify-center space-x-4">
                            <a
                                href="/appointments"
                                class="flex items-center justify-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                            >
                                Mes rendez-vous
                            </a>

                            <a
                                href="/dashboard"
                                class="flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                            >
                                Tableau de bord
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
