<script setup>
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { useI18n } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { Calendar, ClipboardList, Clock, LayoutDashboard, TrendingUp, Users } from 'lucide-vue-next';

const { t } = useI18n();

const props = defineProps({
    doctor: Object,
    todayAppointments: Array,
    upcomingAppointments: Array,
    waitingRoomQueue: Array,
    recentPatients: Array,
    statistics: Object,
});

const formatDate = (date) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const formatTime = (date) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleTimeString('fr-FR', {
        hour: '2-digit',
        minute: '2-digit',
    });
};

const formatDateTime = (date) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleString('fr-FR', {
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const getStatusBadgeVariant = (status) => {
    const variants = {
        confirmed: 'default',
        completed: 'default',
        cancelled: 'destructive',
        pending: 'secondary',
        no_show: 'destructive',
        checked_in: 'default',
        waiting: 'secondary',
        in_consultation: 'default',
    };
    return variants[status] || 'outline';
};

const getStatusLabel = (status) => {
    return t(`ui.admin.appointments.status_${status}`) || status;
};

const getInitials = (patient) => {
    if (!patient) return '?';
    return `${patient.first_name?.[0] || ''}${patient.last_name?.[0] || ''}`.toUpperCase();
};

const viewPatient = (patientId) => {
    router.visit(route('doctor.patients.show', patientId));
};

const viewAllPatients = () => {
    router.visit(route('doctor.patients.index'));
};
</script>

<template>
    <AppLayout>
        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="flex items-center gap-3 text-3xl font-bold">
                        <LayoutDashboard class="h-8 w-8 text-primary" />
                        {{ t('ui.doctor.dashboard_title') }} - Dr. {{ doctor.first_name }} {{ doctor.last_name }}
                    </h1>
                    <p class="mt-1 text-muted-foreground">{{ doctor.specialization?.name }}</p>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                <!-- Today's Appointments -->
                <Card>
                    <CardContent class="pt-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-muted-foreground">{{ $t('ui.admin.appointments.appt_today') }}</p>
                                <p class="text-3xl font-bold">{{ statistics.today.total_appointments }}</p>
                                <p class="mt-1 text-xs text-muted-foreground">
                                    {{ statistics.today.completed }} {{ $t('ui.admin.appointments.completed') }}
                                </p>
                            </div>
                            <Calendar class="h-12 w-12 text-primary opacity-20" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Total Patients -->
                <Card>
                    <CardContent class="pt-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-muted-foreground">{{ $t('ui.dashboard.total_patients') }}</p>
                                <p class="text-3xl font-bold">{{ statistics.patients.total }}</p>
                                <p class="mt-1 text-xs text-muted-foreground">
                                    +{{ statistics.patients.new_this_month }} {{ $t('ui.admin.appointments.this_month') }}
                                </p>
                            </div>
                            <Users class="h-12 w-12 text-green-500 opacity-20" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Monthly Appointments -->
                <Card>
                    <CardContent class="pt-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-muted-foreground">{{ $t('ui.admin.appointments.appt_this_month') }}</p>
                                <p class="text-3xl font-bold">{{ statistics.month.total_appointments }}</p>
                                <p class="mt-1 text-xs text-muted-foreground">
                                    {{ statistics.month.completed }} {{ $t('ui.admin.appointments.completed') }}
                                </p>
                            </div>
                            <TrendingUp class="h-12 w-12 text-blue-500 opacity-20" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Waiting Room -->
                <Card>
                    <CardContent class="pt-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-muted-foreground">{{ t('ui.doctor.waiting_queue') }}</p>
                                <p class="text-3xl font-bold">{{ statistics.waiting_room.waiting_count }}</p>
                                <p class="mt-1 text-xs text-muted-foreground">
                                    {{ t('ui.doctor.avg_wait_time') }}: {{ Math.round(statistics.waiting_room.avg_wait_time) }}min
                                </p>
                            </div>
                            <Clock class="h-12 w-12 text-orange-500 opacity-20" />
                        </div>
                    </CardContent>
                </Card>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Today's Appointments -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Calendar class="h-5 w-5 text-primary" />
                            {{ $t('ui.admin.appointments.todays_appointments') }}
                        </CardTitle>
                        <CardDescription>{{ formatDate(new Date()) }}</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div v-if="todayAppointments.length > 0" class="space-y-3">
                            <div
                                v-for="appointment in todayAppointments"
                                :key="appointment.id"
                                class="flex items-center justify-between rounded-lg border p-3 transition-colors hover:bg-muted/50"
                            >
                                <div class="flex items-center gap-3">
                                    <Avatar class="h-10 w-10">
                                        <AvatarImage :src="appointment.patient?.profile_photo_url" />
                                        <AvatarFallback>{{ getInitials(appointment.patient) }}</AvatarFallback>
                                    </Avatar>
                                    <div>
                                        <p class="text-sm font-medium">{{ appointment.patient?.first_name }} {{ appointment.patient?.last_name }}</p>
                                        <p class="text-xs text-muted-foreground">
                                            {{ formatTime(appointment.appointment_date) }} - {{ appointment.appointment_type?.name }}
                                        </p>
                                    </div>
                                </div>
                                <Badge :variant="getStatusBadgeVariant(appointment.status)">
                                    {{ getStatusLabel(appointment.status) }}
                                </Badge>
                            </div>
                        </div>
                        <div v-else class="py-8 text-center text-muted-foreground">
                            <Calendar class="mx-auto mb-2 h-12 w-12 opacity-20" />
                            <p>{{ t('ui.doctor.no_appointments_today') }}</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Waiting Room Queue -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <ClipboardList class="h-5 w-5 text-orange-500" />
                            {{ t('ui.doctor.waiting_queue') }}
                        </CardTitle>
                        <CardDescription>{{ t('ui.doctor.patients_waiting') }}</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div v-if="waitingRoomQueue.length > 0" class="space-y-3">
                            <div
                                v-for="item in waitingRoomQueue"
                                :key="item.id"
                                class="flex items-center justify-between rounded-lg border p-3 transition-colors hover:bg-muted/50"
                            >
                                <div class="flex items-center gap-3">
                                    <div
                                        class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-sm font-bold text-primary-foreground"
                                    >
                                        {{ item.queue_position }}
                                    </div>
                                    <Avatar class="h-10 w-10">
                                        <AvatarImage :src="item.patient?.profile_photo_url" />
                                        <AvatarFallback>{{ getInitials(item.patient) }}</AvatarFallback>
                                    </Avatar>
                                    <div>
                                        <p class="text-sm font-medium">{{ item.patient?.first_name }} {{ item.patient?.last_name }}</p>
                                        <p class="text-xs text-muted-foreground">
                                            {{ t('ui.doctor.arrived_at') }} {{ formatTime(item.checked_in_at) }}
                                        </p>
                                    </div>
                                </div>
                                <Badge :variant="getStatusBadgeVariant(item.status)">
                                    {{ getStatusLabel(item.status) }}
                                </Badge>
                            </div>
                        </div>
                        <div v-else class="py-8 text-center text-muted-foreground">
                            <ClipboardList class="mx-auto mb-2 h-12 w-12 opacity-20" />
                            <p>{{ t('ui.doctor.no_patients_waiting') }}</p>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Upcoming Appointments -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Calendar class="h-5 w-5 text-blue-500" />
                            {{ $t('ui.admin.appointments.upcoming_appointments') }}
                        </CardTitle>
                        <CardDescription>{{ t('ui.doctor.next_7_days') }}</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div v-if="upcomingAppointments.length > 0" class="space-y-3">
                            <div
                                v-for="appointment in upcomingAppointments"
                                :key="appointment.id"
                                class="flex items-center justify-between rounded-lg border p-3 transition-colors hover:bg-muted/50"
                            >
                                <div class="flex items-center gap-3">
                                    <Avatar class="h-10 w-10">
                                        <AvatarImage :src="appointment.patient?.profile_photo_url" />
                                        <AvatarFallback>{{ getInitials(appointment.patient) }}</AvatarFallback>
                                    </Avatar>
                                    <div>
                                        <p class="text-sm font-medium">{{ appointment.patient?.first_name }} {{ appointment.patient?.last_name }}</p>
                                        <p class="text-xs text-muted-foreground">
                                            {{ formatDateTime(appointment.appointment_date) }}
                                        </p>
                                    </div>
                                </div>
                                <Badge :variant="getStatusBadgeVariant(appointment.status)">
                                    {{ getStatusLabel(appointment.status) }}
                                </Badge>
                            </div>
                        </div>
                        <div v-else class="py-8 text-center text-muted-foreground">
                            <Calendar class="mx-auto mb-2 h-12 w-12 opacity-20" />
                            <p>{{ t('ui.doctor.no_upcoming_appointments') }}</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Recent Patients -->
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between">
                        <div>
                            <CardTitle class="flex items-center gap-2">
                                <Users class="h-5 w-5 text-green-500" />
                                {{ t('ui.doctor.recent_patients') }}
                            </CardTitle>
                            <CardDescription>{{ t('ui.doctor.last_consultations') }}</CardDescription>
                        </div>
                        <Button @click="viewAllPatients" variant="outline" size="sm"> {{ t('ui.doctor.view_all_patients') }} </Button>
                    </CardHeader>
                    <CardContent>
                        <div v-if="recentPatients.length > 0" class="space-y-3">
                            <div
                                v-for="patient in recentPatients"
                                :key="patient.id"
                                class="flex cursor-pointer items-center justify-between rounded-lg border p-3 transition-colors hover:bg-muted/50"
                                @click="viewPatient(patient.id)"
                            >
                                <div class="flex items-center gap-3">
                                    <Avatar class="h-10 w-10">
                                        <AvatarImage :src="patient.profile_photo_url" />
                                        <AvatarFallback>{{ getInitials(patient) }}</AvatarFallback>
                                    </Avatar>
                                    <div>
                                        <p class="text-sm font-medium">{{ patient.first_name }} {{ patient.last_name }}</p>
                                        <p class="text-xs text-muted-foreground">
                                            {{ patient.appointments_count }} {{ t('ui.doctor.consultations') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-else class="py-8 text-center text-muted-foreground">
                            <Users class="mx-auto mb-2 h-12 w-12 opacity-20" />
                            <p>{{ t('ui.doctor.no_patients_waiting') }}</p>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
