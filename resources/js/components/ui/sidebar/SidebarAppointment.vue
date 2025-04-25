<script setup>
import { computed, ref } from 'vue';
import { Button } from '@/components/ui/button';

const props = defineProps({
    user: {
        type: Object,
        default: () => ({})
    },
    appointmentDetails: {
        type: Object,
        default: () => ({})
    },
    loading: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['cancel']);


const showConfirmation = ref(false);
const imageError = ref(false);

const hasUser = computed(() => {
    return props.user && Object.keys(props.user).length > 0;
});

const hasAppointmentDetails = computed(() => {
    return props.appointmentDetails && Object.keys(props.appointmentDetails).length > 0;
});


const hasAppointmentDetails = () => {

};







const formatDateTime = (dateString, timeString) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    if (isNaN(date.getTime())) return '';
    const weekdays = ['Sonntag', 'Montag', 'Dienstag', 'Mittwoch', 'Donnerstag', 'Freitag', 'Samstag'];
    const weekday = weekdays[date.getDay()];
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = date.getFullYear();
    const timePart = timeString ? ` um ${timeString} ` : '';
    return `${weekday}, ${day}-${month}-${year}${timePart}`;
};






console.log("hasAppointmentDetails", +  hasAppointmentDetails);
const avatarUrl = computed(() => {
    if (hasUser.value && props.user.avatar) {
        return props.user.avatar;
    }

    return 'https://i.pravatar.cc/100';
});


const userName = computed(() => {
    if (hasUser.value) {
        if (props.user.name) {
            return props.user.name;
        } else if (props.user.firstName && props.user.lastName) {
            return `${props.user.firstName} ${props.user.lastName}`;
        } else if (props.user.firstName) {
            return props.user.firstName;
        } else if (props.user.lastName) {
            return props.user.lastName;
        }
    }
    return 'Gast';
});



const handleImageError = (event) => {
    event.target.onerror = null;
    imageError.value = true;
};

const confirmCancel = () => {
    showConfirmation.value = true;
};

const cancelAppointment = () => {
    emit('cancel', props.appointmentDetails?.id);
    showConfirmation.value = false;
};

const closeConfirmation = () => {
    showConfirmation.value = false;
};


</script>

<template>
    <div class="bg-white shadow-md rounded-lg p-4 md:p-6 transition-all">
        <div class="flex flex-col sm:flex-row items-center gap-4 p-4 bg-gray-50 rounded-lg mb-6">
            <div class="w-20 h-20 md:w-16 md:h-16 overflow-hidden rounded-full bg-gray-200 flex-shrink-0">
                <img
                    :src="avatarUrl"
                    :alt="`Profilbild von ${userName}`"
                    class="w-full h-full object-cover"
                    @error="handleImageError"
                />
            </div>

            <div class="text-center sm:text-left">
                <h3 class="font-medium text-lg">{{ userName }}</h3>
                <p v-if="hasUser && props.user.email" class="text-sm text-gray-600 mt-1">
                    {{ props.user.email }}
                </p>
                <p v-if="hasUser && props.user.phone" class="text-sm text-gray-600">
                    {{ props.user.phone }}
                </p>
            </div>
        </div>

        <div class="space-y-4">
            <div v-if="hasAppointmentDetails" class="border rounded-lg overflow-hidden">
                <div class="bg-primary text-white p-3">
                    <h3 class="font-semibold">Ihre Termininformationen:</h3>
                </div>


                <div class="p-4 space-y-3 text-xs text-gray-600 font-medium">
                    <div v-if="appointmentDetails.appointementType" class="flex flex-col sm:flex-row sm:justify-between">
                        <span class="font-bold text-black">Terminart:</span>
                        <span>{{ appointmentDetails.appointementType }}</span>
                    </div>


                    <div v-if="appointmentDetails.doctor" class="flex flex-col sm:flex-row sm:justify-between">
                        <span class="font-bold text-black" >Arzt:</span>
                        <span >{{ appointmentDetails.doctor }}</span>
                    </div>


                    <div v-if="appointmentDetails.date" class="flex flex-col sm:flex-row sm:justify-between" >
                        <span class="font-bold text-black">Datum:</span>
                        <span>{{ formatDateTime(appointmentDetails.date, appointmentDetails.time) }}</span>
                    </div>

                    <div v-if="appointmentDetails.insurance" class="flex flex-col sm:flex-row sm:justify-between">
                        <span class="font-bold text-black">Versicherung:</span>
                        <span>{{ appointmentDetails.insurance }}</span>
                    </div>
                </div>

                <div v-if="appointmentDetails.date && appointmentDetails.time" class="p-4 bg-gray-50 flex flex-col sm:flex-row justify-center sm:justify-end gap-3">
                    <Button
                        @click="confirmCancel"
                        class="bg-white border border-red-500 text-red-500 hover:bg-red-50"
                        :disabled="loading"
                    >
                        Termin absagen
                    </Button>
                </div>
            </div>

        </div>


        <div v-if="showConfirmation" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg p-6 max-w-md w-full">
                <h3 class="text-lg font-semibold mb-3">Termin absagen</h3>
                <p class="text-gray-700 mb-6">
                    Sind Sie sicher, dass Sie diesen Termin absagen möchten? Diese Aktion kann nicht rückgängig gemacht werden.
                </p>
                <div class="flex flex-col sm:flex-row justify-end gap-3">
                    <Button
                        @click="closeConfirmation"
                        class="bg-gray-200 text-gray-800 hover:bg-gray-300"
                    >
                        Abbrechen
                    </Button>
                    <Button
                        @click="cancelAppointment"
                        class="bg-red-500 text-white hover:bg-red-600"
                        :disabled="loading"
                    >
                        <span v-if="loading">Wird bearbeitet...</span>
                        <span v-else>Ja, Termin absagen</span>
                    </Button>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 flex items-center gap-2 text-sm text-gray-700 ">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 361 139" class="w-80">
            <text x="40" y="90" font-family="Arial, sans-serif" font-size="60" font-weight="bold">
                <tspan fill="#3498db">MA</tspan>
                <tspan fill="#1a1a1a">SINGA</tspan>
            </text>
            <path d="M30 100 a70 70 0 0 1 135 -40"
                  stroke="#3498db"
                  stroke-width="8"
                  fill="none"
                  stroke-linecap="round"
            />
            <text x="40" y="115" font-family="Arial, sans-serif" font-size="18" fill="#666666">Medical Practice</text>
        </svg>
        <p>Online appointment management is an offer from the Masinga Practice.</p>
    </div>
</template>
