<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { useI18n } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { AlertCircle, CheckCircle, Clock, UserCheck, Users } from 'lucide-vue-next';
import { onMounted, onUnmounted, ref } from 'vue';

const { t } = useI18n();

interface WaitingPatient {
    id: number;
    patient: {
        user: {
            name: string;
        };
    };
    appointment: {
        appointment_date: string;
        appointment_type: {
            name: string;
        };
    };
    doctor: {
        user: {
            name: string;
        };
    };
    check_in_time: string;
    status: string;
    priority: string;
}

interface Props {
    waitingPatients?: WaitingPatient[];
}

const props = defineProps<Props>();

const waitingPatients = ref<WaitingPatient[]>(props.waitingPatients || []);

const getStatusBadge = (status: string) => {
    const badges: Record<string, string> = {
        waiting: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
        in_consultation: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        completed: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        cancelled: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
    };
    return badges[status] || 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200';
};

const getStatusLabel = (status: string) => {
    return t(`ui.admin.waiting_room.status_${status}`);
};

const getPriorityBadge = (priority: string) => {
    const badges: Record<string, string> = {
        urgent: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
        high: 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200',
        normal: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        low: 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
    };
    return badges[priority] || 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200';
};

const callPatient = (patientId: number) => {
    // Logique pour appeler un patient
    console.log('Appeler patient:', patientId);
};

const markAsInConsultation = (patientId: number) => {
    // Logique pour marquer comme en consultation
    console.log('En consultation:', patientId);
};

const formatTime = (date: string) => {
    return new Date(date).toLocaleTimeString('fr-FR', {
        hour: '2-digit',
        minute: '2-digit',
    });
};

const getWaitingTime = (checkInTime: string) => {
    const now = new Date();
    const checkIn = new Date(checkInTime);
    const diffMinutes = Math.floor((now.getTime() - checkIn.getTime()) / (1000 * 60));
    return diffMinutes;
};

// Real-time broadcasting
onMounted(() => {
    // Only initialize Echo listeners if Echo is available
    if (window.Echo) {
        // Listen to waiting room updates
        window.Echo.channel('waiting-room')
            .listen('.waiting-room.updated', (data: any) => {
                console.log('Waiting room updated:', data);
                // Reload the page to get fresh data
                router.reload({ only: ['waitingPatients'] });
            })
            .listen('.patient.checked-in', (data: any) => {
                console.log('Patient checked in:', data);
                // Reload the page to get fresh data
                router.reload({ only: ['waitingPatients'] });
            })
            .listen('.patient.called', (data: any) => {
                console.log('Patient called:', data);
                // Reload the page to get fresh data
                router.reload({ only: ['waitingPatients'] });
            });
    } else {
        console.warn('Laravel Echo not initialized. Real-time updates disabled. Start Reverb server with: php artisan reverb:start');
    }
});

onUnmounted(() => {
    // Leave the channel when component is destroyed
    if (window.Echo) {
        window.Echo.leave('waiting-room');
    }
});
</script>

<template>
    <Head :title="t('ui.admin.waiting_room.title')" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.admin.waiting_room.title') }}</h1>
                    <p class="text-muted-foreground">{{ t('ui.admin.waiting_room.subtitle') }}</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <p class="text-sm text-muted-foreground">{{ t('ui.admin.waiting_room.patients_waiting') }}</p>
                        <p class="text-2xl font-bold">{{ waitingPatients.filter((p) => p.status === 'waiting').length }}</p>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.admin.waiting_room.waiting') }}</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">
                            {{ waitingPatients.filter((p) => p.status === 'waiting').length }}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.admin.waiting_room.in_consultation') }}</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                            {{ waitingPatients.filter((p) => p.status === 'in_consultation').length }}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.admin.waiting_room.completed_today') }}</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-green-600 dark:text-green-400">
                            {{ waitingPatients.filter((p) => p.status === 'completed').length }}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.admin.waiting_room.average_wait_time') }}</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">~15 min</div>
                    </CardContent>
                </Card>
            </div>

            <!-- Waiting Patients List -->
            <Card>
                <CardHeader>
                    <div class="flex items-center gap-2">
                        <Users class="h-5 w-5 text-blue-500 dark:text-blue-400" />
                        <CardTitle>{{ t('ui.admin.waiting_room.patients_waiting') }}</CardTitle>
                    </div>
                    <CardDescription>{{ t('ui.admin.waiting_room.registered_patients_list') }}</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div
                            v-for="patient in waitingPatients.filter((p) => p.status === 'waiting')"
                            :key="patient.id"
                            class="flex items-center justify-between rounded-lg border p-4 transition-colors hover:bg-accent"
                        >
                            <div class="flex-1 space-y-1">
                                <div class="flex items-center gap-2">
                                    <UserCheck class="h-5 w-5 text-blue-500 dark:text-blue-400" />
                                    <p class="text-sm font-medium leading-none">
                                        {{ patient.patient.user.name }}
                                    </p>
                                    <span class="rounded-full px-2 py-1 text-xs" :class="getStatusBadge(patient.status)">
                                        {{ getStatusLabel(patient.status) }}
                                    </span>
                                    <span
                                        v-if="patient.priority !== 'normal'"
                                        class="rounded-full px-2 py-1 text-xs"
                                        :class="getPriorityBadge(patient.priority)"
                                    >
                                        {{ patient.priority === 'urgent' ? 'URGENT' : patient.priority }}
                                    </span>
                                </div>
                                <p class="text-sm text-muted-foreground">
                                    <span class="font-medium">{{ t('ui.admin.waiting_room.doctor') }}:</span> Dr. {{ patient.doctor.user.name }}
                                </p>
                                <p class="text-sm text-muted-foreground">
                                    <Clock class="mr-1 inline h-4 w-4" />
                                    <span class="font-medium">{{ t('ui.admin.waiting_room.arrival') }}:</span> {{ formatTime(patient.check_in_time) }}
                                    <span class="ml-2 font-medium text-orange-600 dark:text-orange-400">
                                        ({{ getWaitingTime(patient.check_in_time) }} min)
                                    </span>
                                </p>
                            </div>
                            <div class="flex gap-2">
                                <Button variant="outline" size="sm" @click="callPatient(patient.id)">
                                    <AlertCircle class="mr-2 h-4 w-4" />
                                    {{ t('ui.admin.waiting_room.call') }}
                                </Button>
                                <Button variant="default" size="sm" @click="markAsInConsultation(patient.id)">
                                    <CheckCircle class="mr-2 h-4 w-4" />
                                    {{ t('ui.admin.waiting_room.start') }}
                                </Button>
                            </div>
                        </div>

                        <div v-if="waitingPatients.filter((p) => p.status === 'waiting').length === 0" class="py-12 text-center">
                            <Users class="mx-auto h-12 w-12 text-muted-foreground" />
                            <h3 class="mt-4 text-lg font-semibold">{{ t('ui.admin.waiting_room.no_patients_waiting') }}</h3>
                            <p class="mt-2 text-sm text-muted-foreground">{{ t('ui.admin.waiting_room.queue_empty') }}</p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Patients in Consultation -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.admin.waiting_room.in_consultation') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div
                            v-for="patient in waitingPatients.filter((p) => p.status === 'in_consultation')"
                            :key="patient.id"
                            class="flex items-center justify-between rounded-lg border bg-blue-50 p-4 dark:bg-blue-950"
                        >
                            <div class="flex-1 space-y-1">
                                <div class="flex items-center gap-2">
                                    <UserCheck class="h-5 w-5 text-blue-500 dark:text-blue-400" />
                                    <p class="text-sm font-medium">{{ patient.patient.user.name }}</p>
                                    <span class="rounded-full bg-blue-100 px-2 py-1 text-xs text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                        {{ t('ui.admin.waiting_room.in_consultation') }}
                                    </span>
                                </div>
                                <p class="text-sm text-muted-foreground">Dr. {{ patient.doctor.user.name }}</p>
                            </div>
                        </div>

                        <div v-if="waitingPatients.filter((p) => p.status === 'in_consultation').length === 0" class="py-6 text-center">
                            <p class="text-sm text-muted-foreground">{{ t('ui.admin.waiting_room.no_consultation_in_progress') }}</p>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
