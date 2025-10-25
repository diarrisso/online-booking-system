<script setup>
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { Calendar, ChevronLeft, ChevronRight, Clock, FileText } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = defineProps({
    date: String,
    appointments: Array,
    weekAppointments: Object,
    weekStart: String,
    weekEnd: String,
});

const selectedDate = ref(props.date);

const changeDate = (days) => {
    const newDate = new Date(selectedDate.value);
    newDate.setDate(newDate.getDate() + days);
    router.get(route('doctor.agenda'), {
        date: newDate.toISOString().split('T')[0],
    });
};

const goToToday = () => {
    router.get(route('doctor.agenda'));
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const formatTime = (datetime) => {
    return new Date(datetime).toLocaleTimeString('fr-FR', {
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
    };
    return variants[status] || 'outline';
};

const getStatusLabel = (status) => {
    const labels = {
        confirmed: 'Confirmé',
        completed: 'Complété',
        cancelled: 'Annulé',
        pending: 'En attente',
        no_show: 'Absent',
    };
    return labels[status] || status;
};

const getInitials = (patient) => {
    if (!patient) return '?';
    return `${patient.first_name?.[0] || ''}${patient.last_name?.[0] || ''}`.toUpperCase();
};

const weekDays = computed(() => {
    const days = [];
    const start = new Date(props.weekStart);
    for (let i = 0; i < 7; i++) {
        const currentDay = new Date(start);
        currentDay.setDate(start.getDate() + i);
        const dateStr = currentDay.toISOString().split('T')[0];
        days.push({
            date: dateStr,
            dayName: currentDay.toLocaleDateString('fr-FR', { weekday: 'short' }),
            dayNumber: currentDay.getDate(),
            isToday: dateStr === new Date().toISOString().split('T')[0],
            isSelected: dateStr === props.date,
            appointments: props.weekAppointments[dateStr] || [],
        });
    }
    return days;
});

const selectDay = (dateStr) => {
    router.get(route('doctor.agenda'), { date: dateStr });
};

const viewAppointment = (appointmentId) => {
    router.visit(route('doctor.appointments.show', appointmentId));
};
</script>

<template>
    <AppLayout>
        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="flex items-center gap-3 text-3xl font-bold">
                        <Calendar class="h-8 w-8 text-primary" />
                        Agenda
                    </h1>
                    <p class="mt-1 text-muted-foreground">{{ formatDate(date) }}</p>
                </div>
                <div class="flex gap-2">
                    <Button @click="changeDate(-1)" variant="outline" size="icon">
                        <ChevronLeft class="h-4 w-4" />
                    </Button>
                    <Button @click="goToToday" variant="outline"> Aujourd'hui </Button>
                    <Button @click="changeDate(1)" variant="outline" size="icon">
                        <ChevronRight class="h-4 w-4" />
                    </Button>
                </div>
            </div>

            <!-- Week View -->
            <Card>
                <CardHeader>
                    <CardTitle>Vue Hebdomadaire</CardTitle>
                    <CardDescription>{{ formatDate(weekStart) }} - {{ formatDate(weekEnd) }}</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="grid grid-cols-7 gap-2">
                        <div
                            v-for="day in weekDays"
                            :key="day.date"
                            @click="selectDay(day.date)"
                            class="cursor-pointer rounded-lg border p-3 transition-all hover:shadow-md"
                            :class="{
                                'bg-primary text-primary-foreground': day.isSelected,
                                'border-2 border-primary': day.isToday && !day.isSelected,
                                'hover:bg-muted': !day.isSelected,
                            }"
                        >
                            <div class="mb-2 text-center">
                                <p class="text-xs font-medium uppercase">{{ day.dayName }}</p>
                                <p class="text-2xl font-bold">{{ day.dayNumber }}</p>
                            </div>
                            <div class="space-y-1">
                                <div
                                    v-for="appointment in day.appointments.slice(0, 3)"
                                    :key="appointment.id"
                                    class="rounded p-1 text-xs"
                                    :class="day.isSelected ? 'bg-primary-foreground/10' : 'bg-muted'"
                                >
                                    <p class="truncate font-medium">
                                        {{ formatTime(appointment.appointment_date) }}
                                    </p>
                                    <p class="truncate opacity-75">{{ appointment.patient?.first_name }} {{ appointment.patient?.last_name }}</p>
                                </div>
                                <p v-if="day.appointments.length > 3" class="text-center text-xs opacity-75">
                                    +{{ day.appointments.length - 3 }} autre(s)
                                </p>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Day Appointments -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ $t('ui.admin.appointments.appointments_of_the_day') }}</CardTitle>
                    <CardDescription>{{ appointments.length }} rendez-vous</CardDescription>
                </CardHeader>
                <CardContent>
                    <div v-if="appointments.length > 0" class="space-y-3">
                        <div
                            v-for="appointment in appointments"
                            :key="appointment.id"
                            @click="viewAppointment(appointment.id)"
                            class="flex cursor-pointer items-center justify-between rounded-lg border p-4 transition-all hover:bg-muted/50 hover:shadow-md"
                        >
                            <div class="flex flex-1 items-center gap-4">
                                <div class="min-w-[60px] text-center">
                                    <Clock class="mx-auto mb-1 h-5 w-5 text-primary" />
                                    <p class="text-sm font-bold">{{ formatTime(appointment.appointment_date) }}</p>
                                    <p v-if="appointment.time_slot" class="text-xs text-muted-foreground">
                                        {{ appointment.time_slot.start_time }} - {{ appointment.time_slot.end_time }}
                                    </p>
                                </div>
                                <div class="h-12 w-px bg-border"></div>
                                <Avatar class="h-12 w-12">
                                    <AvatarImage :src="appointment.patient?.profile_photo_url" />
                                    <AvatarFallback>{{ getInitials(appointment.patient) }}</AvatarFallback>
                                </Avatar>
                                <div class="flex-1">
                                    <div class="mb-1 flex items-center gap-2">
                                        <p class="font-semibold">{{ appointment.patient?.first_name }} {{ appointment.patient?.last_name }}</p>
                                        <Badge :variant="getStatusBadgeVariant(appointment.status)" class="text-xs">
                                            {{ getStatusLabel(appointment.status) }}
                                        </Badge>
                                    </div>
                                    <div class="flex items-center gap-2 text-sm text-muted-foreground">
                                        <FileText class="h-4 w-4" />
                                        <span>{{ appointment.appointment_type?.name || 'Consultation' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else class="py-12 text-center text-muted-foreground">
                        <Calendar class="mx-auto mb-4 h-16 w-16 opacity-20" />
                        <h3 class="mb-2 text-lg font-semibold">Aucun rendez-vous</h3>
                        <p>Vous n'avez pas de rendez-vous prévu pour cette date.</p>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
