<script setup>
import { computed, ref } from 'vue';
import { Button } from '@/components/ui/button';
import { useTranslation } from '@/composables/features/useI18n';

const { t } = useTranslation();

const props = defineProps({
    user: {
        type: Object,
        default: () => ({})
    },

    loading: {
        type: Boolean,
        default: false
    },
    appointmentId: [Number, String],
    appointmentType: String,
    insurance: String,
    date: String,
    doctor: String,
    time: String,
    hasAppointment: Boolean
});

const emit = defineEmits(['cancel']);
const showConfirmation = ref(false);
const imageError = ref(false);

const hasUser = computed(() => {
    return props.user && Object.keys(props.user).length > 0;
});

const formatDateTime = (dateString, timeString) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    if (isNaN(date.getTime())) return '';
    const weekdayKeys = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
    const weekday = t(`ui.weekdays.${weekdayKeys[date.getDay()]}`);
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = date.getFullYear();
    const timePart = timeString ? ` ${t('ui.appointment_sidebar.at')} ${timeString} ` : '';
    return `${weekday}, ${day}-${month}-${year}${timePart}`;
};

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
    return t('ui.appointment_sidebar.guest');
});



const handleImageError = (event) => {
    event.target.onerror = null;
    imageError.value = true;
};

const confirmCancel = () => {
    showConfirmation.value = true;
};

const cancelAppointment = () => {
    emit('cancel', props.appointmentId);
    showConfirmation.value = false;
};

const closeConfirmation = () => {
    showConfirmation.value = false;
};


</script>

<template>
    <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-4 md:p-6 transition-all">
        <div class="flex flex-col sm:flex-row items-center gap-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg mb-6">
            <div class="w-20 h-20 md:w-16 md:h-16 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-600 flex-shrink-0">
                <img
                    :src="avatarUrl"
                    :alt="`Profilbild von ${userName}`"
                    class="w-full h-full object-cover"
                    @error="handleImageError"
                />
            </div>

            <div class="text-center sm:text-left">
                <h3 class="font-medium text-lg text-foreground dark:text-foreground">{{ userName }}</h3>
                <p v-if="hasUser && props.user.email" class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                    {{ props.user.email }}
                </p>
                <p v-if="hasUser && props.user.phone" class="text-sm text-gray-600 dark:text-gray-400">
                    {{ props.user.phone }}
                </p>
            </div>
        </div>

        <div class="space-y-4">
            <div v-if="hasAppointment" class="border dark:border-gray-700 rounded-lg overflow-hidden">
                <div class="bg-primary dark:bg-primary text-white p-3">
                    <h3 class="font-semibold">{{ t('ui.appointment_sidebar.your_appointment_info') }}</h3>
                </div>


                <div class="p-4 space-y-3 text-xs text-gray-600 dark:text-gray-400 font-medium">
                    <div v-if="appointmentType" class="flex flex-col sm:flex-row sm:justify-between">
                        <span class="font-bold text-black dark:text-white">{{ t('ui.appointment_sidebar.appointment_type') }}</span>
                        <span>{{ appointmentType }}</span>
                    </div>


                    <div v-if="doctor" class="flex flex-col sm:flex-row sm:justify-between">
                        <span class="font-bold text-black dark:text-white" >{{ t('ui.appointment_sidebar.doctor') }}</span>
                        <span>{{ doctor }}</span>
                    </div>


                    <div v-if="date && time" class="flex flex-col sm:flex-row sm:justify-between">
                        <span class="font-bold text-black dark:text-white">{{ t('ui.appointment_sidebar.date') }}</span>
                        <span>{{ formatDateTime(date, time) }}</span>
                    </div>

                    <div v-if="insurance" class="flex flex-col sm:flex-row sm:justify-between">
                        <span class="font-bold text-black dark:text-white">{{ t('ui.appointment_sidebar.insurance') }}</span>
                        <span>{{ insurance }}</span>
                    </div>
                </div>

                <div v-if="date && time"
                     class="p-4 bg-gray-50 dark:bg-gray-700 flex flex-col sm:flex-row justify-center sm:justify-end gap-3">
                    <Button
                        @click="confirmCancel"
                        class="bg-white border border-red-500 text-red-500 hover:bg-red-50 dark:bg-gray-800 dark:border-red-400 dark:text-red-400 dark:hover:bg-red-950"
                        :disabled="loading"
                    >
                        {{ t('ui.appointment_sidebar.cancel_appointment') }}
                    </Button>
                </div>
            </div>

        </div>


        <div v-if="showConfirmation" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full">
                <h3 class="text-lg font-semibold mb-3 text-foreground dark:text-foreground">{{ t('ui.appointment_sidebar.cancel_appointment') }}</h3>
                <p class="text-gray-700 dark:text-gray-300 mb-6">
                    {{ t('ui.appointment_sidebar.cancel_confirmation') }}
                </p>
                <div class="flex flex-col sm:flex-row justify-end gap-3">
                    <Button
                        @click="closeConfirmation"
                        class="bg-gray-200 text-gray-800 hover:bg-gray-300"
                    >
                        {{ t('ui.actions.cancel') }}
                    </Button>
                    <Button
                        @click="cancelAppointment"
                        class="bg-red-500 text-white hover:bg-red-600"
                        :disabled="loading"
                    >
                        <span v-if="loading">{{ t('ui.appointment_sidebar.processing') }}</span>
                        <span v-else>{{ t('ui.appointment_sidebar.yes_cancel') }}</span>
                    </Button>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 flex flex-col items-start gap-2 text-sm text-gray-700 dark:text-gray-300">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 361 139" class="w-80">
            <text x="40" y="90" font-family="Arial, sans-serif" font-size="60" font-weight="bold">
                <tspan fill="#3498db">MA</tspan>
                <tspan fill="#1a1a1a" class="dark-singa-text">SINGA</tspan>
            </text>
            <path d="M30 100 a70 70 0 0 1 135 -40"
                  stroke="#3498db"
                  stroke-width="8"
                  fill="none"
                  stroke-linecap="round"
            />
            <text x="40" y="115" font-family="Arial, sans-serif" font-size="18" fill="#666666" class="dark-medical-text">Medical Practice</text>
        </svg>
        <p class="text-gray-700 dark:text-gray-300">{{ t('ui.appointment_sidebar.footer_text') }}</p>
    </div>
    <style scoped>
    .dark .dark-singa-text {
        fill: #ffffff;
    }
    .dark .dark-medical-text {
        fill: #9ca3af;
    }
    </style>
</template>
