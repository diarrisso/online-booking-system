<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { Avatar, AvatarImage, AvatarFallback } from '@/components/ui/avatar'
import { Card, CardHeader, CardTitle, CardDescription, CardContent } from '@/components/ui/card'
import {
    LayoutDashboard,
    Calendar,
    Users,
    Activity,
    Clock,
    TrendingUp,
    AlertCircle,
    CheckCircle,
    XCircle,
    User,
    Stethoscope,
    ClipboardList
} from 'lucide-vue-next'

const props = defineProps({
    doctor: Object,
    todayAppointments: Array,
    upcomingAppointments: Array,
    waitingRoomQueue: Array,
    recentPatients: Array,
    statistics: Object,
})

const formatDate = (date) => {
    if (!date) return 'N/A'
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    })
}

const formatTime = (date) => {
    if (!date) return 'N/A'
    return new Date(date).toLocaleTimeString('fr-FR', {
        hour: '2-digit',
        minute: '2-digit'
    })
}

const formatDateTime = (date) => {
    if (!date) return 'N/A'
    return new Date(date).toLocaleString('fr-FR', {
        month: 'short',
        day: 'numeric',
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
        no_show: 'destructive',
        checked_in: 'default',
        waiting: 'secondary',
        in_consultation: 'default'
    }
    return variants[status] || 'outline'
}

const getStatusLabel = (status) => {
    const labels = {
        confirmed: 'Confirmé',
        completed: 'Complété',
        cancelled: 'Annulé',
        pending: 'En attente',
        no_show: 'Absent',
        checked_in: 'Enregistré',
        waiting: 'En attente',
        in_consultation: 'En consultation'
    }
    return labels[status] || status
}

const getInitials = (patient) => {
    if (!patient) return '?'
    return `${patient.first_name?.[0] || ''}${patient.last_name?.[0] || ''}`.toUpperCase()
}

const viewPatient = (patientId) => {
    router.visit(route('doctor.patients.show', patientId))
}

const viewAllPatients = () => {
    router.visit(route('doctor.patients.index'))
}
</script>

<template>
    <AppLayout>
        <div class="p-6 space-y-6">
            <!-- Header -->
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold flex items-center gap-3">
                        <LayoutDashboard class="w-8 h-8 text-primary" />
                        Tableau de Bord - Dr. {{ doctor.first_name }} {{ doctor.last_name }}
                    </h1>
                    <p class="text-muted-foreground mt-1">{{ doctor.specialization?.name }}</p>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Today's Appointments -->
                <Card>
                    <CardContent class="pt-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-muted-foreground">RDV Aujourd'hui</p>
                                <p class="text-3xl font-bold">{{ statistics.today.total_appointments }}</p>
                                <p class="text-xs text-muted-foreground mt-1">
                                    {{ statistics.today.completed }} complétés
                                </p>
                            </div>
                            <Calendar class="w-12 h-12 text-primary opacity-20" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Total Patients -->
                <Card>
                    <CardContent class="pt-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-muted-foreground">Total Patients</p>
                                <p class="text-3xl font-bold">{{ statistics.patients.total }}</p>
                                <p class="text-xs text-muted-foreground mt-1">
                                    +{{ statistics.patients.new_this_month }} ce mois
                                </p>
                            </div>
                            <Users class="w-12 h-12 text-green-500 opacity-20" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Monthly Appointments -->
                <Card>
                    <CardContent class="pt-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-muted-foreground">RDV ce Mois</p>
                                <p class="text-3xl font-bold">{{ statistics.month.total_appointments }}</p>
                                <p class="text-xs text-muted-foreground mt-1">
                                    {{ statistics.month.completed }} complétés
                                </p>
                            </div>
                            <TrendingUp class="w-12 h-12 text-blue-500 opacity-20" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Waiting Room -->
                <Card>
                    <CardContent class="pt-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-muted-foreground">File d'Attente</p>
                                <p class="text-3xl font-bold">{{ statistics.waiting_room.waiting_count }}</p>
                                <p class="text-xs text-muted-foreground mt-1">
                                    Temps moyen: {{ Math.round(statistics.waiting_room.avg_wait_time) }}min
                                </p>
                            </div>
                            <Clock class="w-12 h-12 text-orange-500 opacity-20" />
                        </div>
                    </CardContent>
                </Card>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Today's Appointments -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Calendar class="w-5 h-5 text-primary" />
                            Rendez-vous d'Aujourd'hui
                        </CardTitle>
                        <CardDescription>{{ formatDate(new Date()) }}</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div v-if="todayAppointments.length > 0" class="space-y-3">
                            <div
                                v-for="appointment in todayAppointments"
                                :key="appointment.id"
                                class="flex items-center justify-between p-3 border rounded-lg hover:bg-muted/50 transition-colors"
                            >
                                <div class="flex items-center gap-3">
                                    <Avatar class="w-10 h-10">
                                        <AvatarImage :src="appointment.patient?.profile_photo_url" />
                                        <AvatarFallback>{{ getInitials(appointment.patient) }}</AvatarFallback>
                                    </Avatar>
                                    <div>
                                        <p class="font-medium text-sm">
                                            {{ appointment.patient?.first_name }} {{ appointment.patient?.last_name }}
                                        </p>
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
                            <Calendar class="w-12 h-12 mx-auto mb-2 opacity-20" />
                            <p>Aucun rendez-vous aujourd'hui</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Waiting Room Queue -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <ClipboardList class="w-5 h-5 text-orange-500" />
                            File d'Attente
                        </CardTitle>
                        <CardDescription>Patients en attente</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div v-if="waitingRoomQueue.length > 0" class="space-y-3">
                            <div
                                v-for="item in waitingRoomQueue"
                                :key="item.id"
                                class="flex items-center justify-between p-3 border rounded-lg hover:bg-muted/50 transition-colors"
                            >
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center justify-center w-8 h-8 rounded-full bg-primary text-primary-foreground text-sm font-bold">
                                        {{ item.queue_position }}
                                    </div>
                                    <Avatar class="w-10 h-10">
                                        <AvatarImage :src="item.patient?.profile_photo_url" />
                                        <AvatarFallback>{{ getInitials(item.patient) }}</AvatarFallback>
                                    </Avatar>
                                    <div>
                                        <p class="font-medium text-sm">
                                            {{ item.patient?.first_name }} {{ item.patient?.last_name }}
                                        </p>
                                        <p class="text-xs text-muted-foreground">
                                            Arrivé à {{ formatTime(item.checked_in_at) }}
                                        </p>
                                    </div>
                                </div>
                                <Badge :variant="getStatusBadgeVariant(item.status)">
                                    {{ getStatusLabel(item.status) }}
                                </Badge>
                            </div>
                        </div>
                        <div v-else class="py-8 text-center text-muted-foreground">
                            <ClipboardList class="w-12 h-12 mx-auto mb-2 opacity-20" />
                            <p>Aucun patient en attente</p>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Upcoming Appointments -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Calendar class="w-5 h-5 text-blue-500" />
                            Prochains Rendez-vous
                        </CardTitle>
                        <CardDescription>7 prochains jours</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div v-if="upcomingAppointments.length > 0" class="space-y-3">
                            <div
                                v-for="appointment in upcomingAppointments"
                                :key="appointment.id"
                                class="flex items-center justify-between p-3 border rounded-lg hover:bg-muted/50 transition-colors"
                            >
                                <div class="flex items-center gap-3">
                                    <Avatar class="w-10 h-10">
                                        <AvatarImage :src="appointment.patient?.profile_photo_url" />
                                        <AvatarFallback>{{ getInitials(appointment.patient) }}</AvatarFallback>
                                    </Avatar>
                                    <div>
                                        <p class="font-medium text-sm">
                                            {{ appointment.patient?.first_name }} {{ appointment.patient?.last_name }}
                                        </p>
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
                            <Calendar class="w-12 h-12 mx-auto mb-2 opacity-20" />
                            <p>Aucun rendez-vous à venir</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Recent Patients -->
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between">
                        <div>
                            <CardTitle class="flex items-center gap-2">
                                <Users class="w-5 h-5 text-green-500" />
                                Patients Récents
                            </CardTitle>
                            <CardDescription>Dernières consultations</CardDescription>
                        </div>
                        <Button @click="viewAllPatients" variant="outline" size="sm">
                            Voir tous
                        </Button>
                    </CardHeader>
                    <CardContent>
                        <div v-if="recentPatients.length > 0" class="space-y-3">
                            <div
                                v-for="patient in recentPatients"
                                :key="patient.id"
                                class="flex items-center justify-between p-3 border rounded-lg hover:bg-muted/50 transition-colors cursor-pointer"
                                @click="viewPatient(patient.id)"
                            >
                                <div class="flex items-center gap-3">
                                    <Avatar class="w-10 h-10">
                                        <AvatarImage :src="patient.profile_photo_url" />
                                        <AvatarFallback>{{ getInitials(patient) }}</AvatarFallback>
                                    </Avatar>
                                    <div>
                                        <p class="font-medium text-sm">
                                            {{ patient.first_name }} {{ patient.last_name }}
                                        </p>
                                        <p class="text-xs text-muted-foreground">
                                            {{ patient.appointments_count }} consultations
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-else class="py-8 text-center text-muted-foreground">
                            <Users class="w-12 h-12 mx-auto mb-2 opacity-20" />
                            <p>Aucun patient récent</p>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
