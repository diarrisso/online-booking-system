<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { Avatar, AvatarImage, AvatarFallback } from '@/components/ui/avatar'
import { Card, CardHeader, CardTitle, CardDescription, CardContent } from '@/components/ui/card'
import {
    Clock,
    Users,
    UserCheck,
    CheckCircle,
    AlertCircle,
    TrendingUp,
    Activity
} from 'lucide-vue-next'

const props = defineProps({
    waitingQueue: Array,
    inConsultation: Object,
    completedToday: Array,
    statistics: Object,
})

const formatTime = (datetime) => {
    if (!datetime) return 'N/A'
    return new Date(datetime).toLocaleTimeString('fr-FR', {
        hour: '2-digit',
        minute: '2-digit'
    })
}

const formatDuration = (minutes) => {
    if (!minutes) return '0 min'
    return `${Math.round(minutes)} min`
}

const getPriorityBadgeVariant = (priority) => {
    const variants = {
        urgent: 'destructive',
        high: 'destructive',
        normal: 'default',
        low: 'secondary'
    }
    return variants[priority] || 'outline'
}

const getPriorityLabel = (priority) => {
    const labels = {
        urgent: 'Urgent',
        high: 'Prioritaire',
        normal: 'Normal',
        low: 'Bas'
    }
    return labels[priority] || priority
}

const getStatusBadgeVariant = (status) => {
    const variants = {
        checked_in: 'default',
        waiting: 'secondary',
        in_consultation: 'default',
        completed: 'default'
    }
    return variants[status] || 'outline'
}

const getStatusLabel = (status) => {
    const labels = {
        checked_in: 'Enregistré',
        waiting: 'En attente',
        in_consultation: 'En consultation',
        completed: 'Terminé'
    }
    return labels[status] || status
}

const getInitials = (patient) => {
    if (!patient) return '?'
    return `${patient.first_name?.[0] || ''}${patient.last_name?.[0] || ''}`.toUpperCase()
}

const calculateWaitTime = (checkedInAt) => {
    if (!checkedInAt) return 0
    const now = new Date()
    const checkedIn = new Date(checkedInAt)
    const diff = Math.floor((now - checkedIn) / 1000 / 60)
    return diff
}

const viewPatient = (patientId) => {
    router.visit(route('doctor.patients.show', patientId))
}
</script>

<template>
    <AppLayout>
        <div class="p-6 space-y-6">
            <!-- Header -->
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold flex items-center gap-3">
                        <UserCheck class="w-8 h-8 text-primary" />
                        File d'Attente
                    </h1>
                    <p class="text-muted-foreground mt-1">Gestion de la salle d'attente</p>
                </div>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <Card>
                    <CardContent class="pt-6 text-center">
                        <Users class="w-8 h-8 mx-auto text-orange-500 mb-2" />
                        <p class="text-2xl font-bold">{{ statistics.waiting_count }}</p>
                        <p class="text-xs text-muted-foreground">En attente</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="pt-6 text-center">
                        <Activity class="w-8 h-8 mx-auto text-blue-500 mb-2" />
                        <p class="text-2xl font-bold">{{ statistics.in_consultation_count }}</p>
                        <p class="text-xs text-muted-foreground">En consultation</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="pt-6 text-center">
                        <CheckCircle class="w-8 h-8 mx-auto text-green-500 mb-2" />
                        <p class="text-2xl font-bold">{{ statistics.completed_count }}</p>
                        <p class="text-xs text-muted-foreground">Terminés</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="pt-6 text-center">
                        <Clock class="w-8 h-8 mx-auto text-purple-500 mb-2" />
                        <p class="text-2xl font-bold">{{ formatDuration(statistics.avg_wait_time) }}</p>
                        <p class="text-xs text-muted-foreground">Attente moy.</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="pt-6 text-center">
                        <TrendingUp class="w-8 h-8 mx-auto text-indigo-500 mb-2" />
                        <p class="text-2xl font-bold">{{ formatDuration(statistics.avg_consultation_time) }}</p>
                        <p class="text-xs text-muted-foreground">Consultation moy.</p>
                    </CardContent>
                </Card>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Waiting Queue -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Users class="w-5 h-5 text-orange-500" />
                            Patients en Attente
                        </CardTitle>
                        <CardDescription>{{ waitingQueue.length }} patient(s) en attente</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div v-if="waitingQueue.length > 0" class="space-y-3">
                            <div
                                v-for="item in waitingQueue"
                                :key="item.id"
                                class="flex items-center justify-between p-4 border rounded-lg hover:shadow-md transition-all cursor-pointer hover:bg-muted/50"
                                @click="viewPatient(item.patient.id)"
                            >
                                <div class="flex items-center gap-4 flex-1">
                                    <div class="flex items-center justify-center w-10 h-10 rounded-full bg-primary text-primary-foreground text-lg font-bold">
                                        {{ item.queue_position }}
                                    </div>
                                    <Avatar class="w-12 h-12">
                                        <AvatarImage :src="item.patient?.profile_photo_url" />
                                        <AvatarFallback>{{ getInitials(item.patient) }}</AvatarFallback>
                                    </Avatar>
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <p class="font-semibold">
                                                {{ item.patient?.first_name }} {{ item.patient?.last_name }}
                                            </p>
                                            <Badge v-if="item.priority" :variant="getPriorityBadgeVariant(item.priority)" class="text-xs">
                                                {{ getPriorityLabel(item.priority) }}
                                            </Badge>
                                        </div>
                                        <div class="flex items-center gap-4 text-sm text-muted-foreground">
                                            <div class="flex items-center gap-1">
                                                <Clock class="w-4 h-4" />
                                                <span>{{ formatTime(item.checked_in_at) }}</span>
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <AlertCircle class="w-4 h-4" />
                                                <span>Attente: {{ formatDuration(calculateWaitTime(item.checked_in_at)) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-else class="py-12 text-center text-muted-foreground">
                            <Users class="w-16 h-16 mx-auto mb-4 opacity-20" />
                            <h3 class="text-lg font-semibold mb-2">Aucun patient en attente</h3>
                            <p>La salle d'attente est vide.</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- In Consultation -->
                <div class="space-y-6">
                    <Card>
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <Activity class="w-5 h-5 text-blue-500" />
                                En Consultation
                            </CardTitle>
                            <CardDescription>Patient actuellement en consultation</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div v-if="inConsultation" class="p-4 border rounded-lg bg-blue-50 dark:bg-blue-950/20">
                                <div class="flex items-center gap-4 cursor-pointer" @click="viewPatient(inConsultation.patient.id)">
                                    <Avatar class="w-16 h-16">
                                        <AvatarImage :src="inConsultation.patient?.profile_photo_url" />
                                        <AvatarFallback>{{ getInitials(inConsultation.patient) }}</AvatarFallback>
                                    </Avatar>
                                    <div class="flex-1">
                                        <p class="font-semibold text-lg">
                                            {{ inConsultation.patient?.first_name }} {{ inConsultation.patient?.last_name }}
                                        </p>
                                        <div class="flex items-center gap-2 mt-1 text-sm text-muted-foreground">
                                            <Clock class="w-4 h-4" />
                                            <span>Début: {{ formatTime(inConsultation.consultation_started_at) }}</span>
                                        </div>
                                        <p v-if="inConsultation.appointment?.appointment_type" class="text-sm mt-1">
                                            {{ inConsultation.appointment.appointment_type.name }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="py-12 text-center text-muted-foreground">
                                <Activity class="w-16 h-16 mx-auto mb-4 opacity-20" />
                                <h3 class="text-lg font-semibold mb-2">Aucune consultation en cours</h3>
                                <p>Appelez le prochain patient.</p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Completed Today -->
                    <Card>
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <CheckCircle class="w-5 h-5 text-green-500" />
                                Consultations Terminées
                            </CardTitle>
                            <CardDescription>Patients vus aujourd'hui</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div v-if="completedToday.length > 0" class="space-y-2 max-h-[400px] overflow-y-auto">
                                <div
                                    v-for="item in completedToday"
                                    :key="item.id"
                                    class="flex items-center gap-3 p-3 border rounded-lg hover:bg-muted/50 transition-all cursor-pointer"
                                    @click="viewPatient(item.patient.id)"
                                >
                                    <Avatar class="w-10 h-10">
                                        <AvatarImage :src="item.patient?.profile_photo_url" />
                                        <AvatarFallback>{{ getInitials(item.patient) }}</AvatarFallback>
                                    </Avatar>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-sm truncate">
                                            {{ item.patient?.first_name }} {{ item.patient?.last_name }}
                                        </p>
                                        <div class="flex items-center gap-2 text-xs text-muted-foreground">
                                            <span>{{ formatTime(item.completed_at) }}</span>
                                            <span v-if="item.consultation_duration_minutes">
                                                • {{ formatDuration(item.consultation_duration_minutes) }}
                                            </span>
                                        </div>
                                    </div>
                                    <CheckCircle class="w-5 h-5 text-green-500 flex-shrink-0" />
                                </div>
                            </div>
                            <div v-else class="py-8 text-center text-muted-foreground">
                                <CheckCircle class="w-12 h-12 mx-auto mb-2 opacity-20" />
                                <p class="text-sm">Aucune consultation terminée aujourd'hui</p>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
