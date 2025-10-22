<script setup>
import { ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { Avatar, AvatarImage, AvatarFallback } from '@/components/ui/avatar'
import { Card, CardHeader, CardTitle, CardDescription, CardContent } from '@/components/ui/card'
import {
    Calendar,
    ChevronLeft,
    ChevronRight,
    Clock,
    User,
    FileText
} from 'lucide-vue-next'

const props = defineProps({
    date: String,
    appointments: Array,
    weekAppointments: Object,
    weekStart: String,
    weekEnd: String,
})

const selectedDate = ref(props.date)

const changeDate = (days) => {
    const newDate = new Date(selectedDate.value)
    newDate.setDate(newDate.getDate() + days)
    router.get(route('doctor.agenda'), {
        date: newDate.toISOString().split('T')[0]
    })
}

const goToToday = () => {
    router.get(route('doctor.agenda'))
}

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    })
}

const formatTime = (datetime) => {
    return new Date(datetime).toLocaleTimeString('fr-FR', {
        hour: '2-digit',
        minute: '2-digit'
    })
}

const getStatusBadgeVariant = (status) => {
    const variants = {
        confirmed: 'default',
        completed: 'default',
        cancelled: 'destructive',
        pending: 'secondary',
        no_show: 'destructive'
    }
    return variants[status] || 'outline'
}

const getStatusLabel = (status) => {
    const labels = {
        confirmed: 'Confirmé',
        completed: 'Complété',
        cancelled: 'Annulé',
        pending: 'En attente',
        no_show: 'Absent'
    }
    return labels[status] || status
}

const getInitials = (patient) => {
    if (!patient) return '?'
    return `${patient.first_name?.[0] || ''}${patient.last_name?.[0] || ''}`.toUpperCase()
}

const weekDays = computed(() => {
    const days = []
    const start = new Date(props.weekStart)
    for (let i = 0; i < 7; i++) {
        const currentDay = new Date(start)
        currentDay.setDate(start.getDate() + i)
        const dateStr = currentDay.toISOString().split('T')[0]
        days.push({
            date: dateStr,
            dayName: currentDay.toLocaleDateString('fr-FR', { weekday: 'short' }),
            dayNumber: currentDay.getDate(),
            isToday: dateStr === new Date().toISOString().split('T')[0],
            isSelected: dateStr === props.date,
            appointments: props.weekAppointments[dateStr] || []
        })
    }
    return days
})

const selectDay = (dateStr) => {
    router.get(route('doctor.agenda'), { date: dateStr })
}

const viewAppointment = (appointmentId) => {
    router.visit(route('doctor.appointments.show', appointmentId))
}
</script>

<template>
    <AppLayout>
        <div class="p-6 space-y-6">
            <!-- Header -->
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold flex items-center gap-3">
                        <Calendar class="w-8 h-8 text-primary" />
                        Agenda
                    </h1>
                    <p class="text-muted-foreground mt-1">{{ formatDate(date) }}</p>
                </div>
                <div class="flex gap-2">
                    <Button @click="changeDate(-1)" variant="outline" size="icon">
                        <ChevronLeft class="w-4 h-4" />
                    </Button>
                    <Button @click="goToToday" variant="outline">
                        Aujourd'hui
                    </Button>
                    <Button @click="changeDate(1)" variant="outline" size="icon">
                        <ChevronRight class="w-4 h-4" />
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
                            class="p-3 border rounded-lg cursor-pointer transition-all hover:shadow-md"
                            :class="{
                                'bg-primary text-primary-foreground': day.isSelected,
                                'border-primary border-2': day.isToday && !day.isSelected,
                                'hover:bg-muted': !day.isSelected
                            }"
                        >
                            <div class="text-center mb-2">
                                <p class="text-xs font-medium uppercase">{{ day.dayName }}</p>
                                <p class="text-2xl font-bold">{{ day.dayNumber }}</p>
                            </div>
                            <div class="space-y-1">
                                <div
                                    v-for="appointment in day.appointments.slice(0, 3)"
                                    :key="appointment.id"
                                    class="text-xs p-1 rounded"
                                    :class="day.isSelected ? 'bg-primary-foreground/10' : 'bg-muted'"
                                >
                                    <p class="font-medium truncate">
                                        {{ formatTime(appointment.appointment_date) }}
                                    </p>
                                    <p class="truncate opacity-75">
                                        {{ appointment.patient?.first_name }} {{ appointment.patient?.last_name }}
                                    </p>
                                </div>
                                <p v-if="day.appointments.length > 3" class="text-xs text-center opacity-75">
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
                    <CardTitle>Rendez-vous du Jour</CardTitle>
                    <CardDescription>{{ appointments.length }} rendez-vous</CardDescription>
                </CardHeader>
                <CardContent>
                    <div v-if="appointments.length > 0" class="space-y-3">
                        <div
                            v-for="appointment in appointments"
                            :key="appointment.id"
                            @click="viewAppointment(appointment.id)"
                            class="flex items-center justify-between p-4 border rounded-lg hover:shadow-md transition-all cursor-pointer hover:bg-muted/50"
                        >
                            <div class="flex items-center gap-4 flex-1">
                                <div class="text-center min-w-[60px]">
                                    <Clock class="w-5 h-5 mx-auto mb-1 text-primary" />
                                    <p class="text-sm font-bold">{{ formatTime(appointment.appointment_date) }}</p>
                                    <p v-if="appointment.time_slot" class="text-xs text-muted-foreground">
                                        {{ appointment.time_slot.start_time }} - {{ appointment.time_slot.end_time }}
                                    </p>
                                </div>
                                <div class="w-px h-12 bg-border"></div>
                                <Avatar class="w-12 h-12">
                                    <AvatarImage :src="appointment.patient?.profile_photo_url" />
                                    <AvatarFallback>{{ getInitials(appointment.patient) }}</AvatarFallback>
                                </Avatar>
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <p class="font-semibold">
                                            {{ appointment.patient?.first_name }} {{ appointment.patient?.last_name }}
                                        </p>
                                        <Badge :variant="getStatusBadgeVariant(appointment.status)" class="text-xs">
                                            {{ getStatusLabel(appointment.status) }}
                                        </Badge>
                                    </div>
                                    <div class="flex items-center gap-2 text-sm text-muted-foreground">
                                        <FileText class="w-4 h-4" />
                                        <span>{{ appointment.appointment_type?.name || 'Consultation' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else class="py-12 text-center text-muted-foreground">
                        <Calendar class="w-16 h-16 mx-auto mb-4 opacity-20" />
                        <h3 class="text-lg font-semibold mb-2">Aucun rendez-vous</h3>
                        <p>Vous n'avez pas de rendez-vous prévu pour cette date.</p>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
