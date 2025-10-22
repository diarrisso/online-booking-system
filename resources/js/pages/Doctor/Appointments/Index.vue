<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Badge } from '@/components/ui/badge'
import { Avatar, AvatarImage, AvatarFallback } from '@/components/ui/avatar'
import { Card, CardHeader, CardTitle, CardDescription, CardContent } from '@/components/ui/card'
import {
    Calendar,
    Search,
    Filter,
    Eye,
    Clock,
    User,
    FileText,
    CheckCircle,
    XCircle,
    AlertCircle,
    CalendarDays
} from 'lucide-vue-next'

const props = defineProps({
    appointments: Object,
    filters: Object,
    statistics: Object,
})

const filterForm = ref({
    date: props.filters?.date || '',
    status: props.filters?.status || '',
    start_date: props.filters?.start_date || '',
    end_date: props.filters?.end_date || '',
})

// Apply filters
const applyFilters = () => {
    router.get(route('doctor.appointments.index'), filterForm.value, {
        preserveState: true,
    })
}

const resetFilters = () => {
    filterForm.value = {
        date: '',
        status: '',
        start_date: '',
        end_date: '',
    }
    router.get(route('doctor.appointments.index'))
}

const viewAppointment = (appointment) => {
    router.visit(route('doctor.appointments.show', appointment.id))
}

const formatDateTime = (date) => {
    if (!date) return 'N/A'
    return new Date(date).toLocaleString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    })
}

const formatDate = (date) => {
    if (!date) return 'N/A'
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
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
</script>

<template>
    <AppLayout>
        <div class="p-6 space-y-6">
            <!-- Header -->
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold flex items-center gap-3">
                        <Calendar class="w-8 h-8 text-primary" />
                        Mes Rendez-vous
                    </h1>
                    <p class="text-muted-foreground mt-1">Gérez vos rendez-vous</p>
                </div>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <Card>
                    <CardContent class="pt-6 text-center">
                        <Calendar class="w-8 h-8 mx-auto text-primary mb-2" />
                        <p class="text-2xl font-bold">{{ statistics.total }}</p>
                        <p class="text-xs text-muted-foreground">Total</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="pt-6 text-center">
                        <CalendarDays class="w-8 h-8 mx-auto text-blue-500 mb-2" />
                        <p class="text-2xl font-bold">{{ statistics.today }}</p>
                        <p class="text-xs text-muted-foreground">Aujourd'hui</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="pt-6 text-center">
                        <Clock class="w-8 h-8 mx-auto text-orange-500 mb-2" />
                        <p class="text-2xl font-bold">{{ statistics.upcoming }}</p>
                        <p class="text-xs text-muted-foreground">À venir</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="pt-6 text-center">
                        <CheckCircle class="w-8 h-8 mx-auto text-green-500 mb-2" />
                        <p class="text-2xl font-bold">{{ statistics.completed }}</p>
                        <p class="text-xs text-muted-foreground">Complétés</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="pt-6 text-center">
                        <XCircle class="w-8 h-8 mx-auto text-red-500 mb-2" />
                        <p class="text-2xl font-bold">{{ statistics.cancelled }}</p>
                        <p class="text-xs text-muted-foreground">Annulés</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Filters -->
            <Card>
                <CardContent class="pt-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <Label>Date</Label>
                            <Input
                                v-model="filterForm.date"
                                type="date"
                            />
                        </div>
                        <div>
                            <Label>Statut</Label>
                            <select v-model="filterForm.status" class="w-full border rounded-md px-3 py-2 bg-white dark:bg-gray-800">
                                <option value="">Tous</option>
                                <option value="pending">En attente</option>
                                <option value="confirmed">Confirmé</option>
                                <option value="completed">Complété</option>
                                <option value="cancelled">Annulé</option>
                                <option value="no_show">Absent</option>
                            </select>
                        </div>
                        <div>
                            <Label>Date début</Label>
                            <Input
                                v-model="filterForm.start_date"
                                type="date"
                            />
                        </div>
                        <div>
                            <Label>Date fin</Label>
                            <Input
                                v-model="filterForm.end_date"
                                type="date"
                            />
                        </div>
                    </div>
                    <div class="flex gap-2 mt-4">
                        <Button @click="applyFilters">
                            <Filter class="w-4 h-4 mr-2" />
                            Filtrer
                        </Button>
                        <Button @click="resetFilters" variant="outline">
                            Réinitialiser
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Appointments List -->
            <div class="space-y-4">
                <Card
                    v-for="appointment in appointments.data"
                    :key="appointment.id"
                    class="hover:shadow-lg transition-shadow cursor-pointer"
                    @click="viewAppointment(appointment)"
                >
                    <CardContent class="pt-6">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-4 flex-1">
                                <Avatar class="w-12 h-12">
                                    <AvatarImage :src="appointment.patient?.profile_photo_url" />
                                    <AvatarFallback>{{ getInitials(appointment.patient) }}</AvatarFallback>
                                </Avatar>
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <p class="font-semibold text-lg">
                                            {{ appointment.patient?.first_name }} {{ appointment.patient?.last_name }}
                                        </p>
                                        <Badge :variant="getStatusBadgeVariant(appointment.status)">
                                            {{ getStatusLabel(appointment.status) }}
                                        </Badge>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2 text-sm text-muted-foreground">
                                        <div class="flex items-center gap-2">
                                            <Calendar class="w-4 h-4" />
                                            <span>{{ formatDateTime(appointment.appointment_date) }}</span>
                                        </div>
                                        <div v-if="appointment.appointment_type" class="flex items-center gap-2">
                                            <FileText class="w-4 h-4" />
                                            <span>{{ appointment.appointment_type.name }}</span>
                                        </div>
                                        <div v-if="appointment.time_slot" class="flex items-center gap-2">
                                            <Clock class="w-4 h-4" />
                                            <span>{{ appointment.time_slot.start_time }} - {{ appointment.time_slot.end_time }}</span>
                                        </div>
                                    </div>
                                    <p v-if="appointment.notes" class="text-sm mt-2 text-muted-foreground">
                                        {{ appointment.notes }}
                                    </p>
                                </div>
                            </div>
                            <Button @click.stop="viewAppointment(appointment)" variant="outline" size="sm">
                                <Eye class="w-4 h-4 mr-2" />
                                Voir
                            </Button>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Pagination -->
            <div v-if="appointments.data.length > 0" class="flex justify-between items-center">
                <div class="text-sm text-muted-foreground">
                    Affichage de {{ appointments.from }} à {{ appointments.to }} sur {{ appointments.total }} rendez-vous
                </div>
                <div class="flex gap-2">
                    <Button
                        v-for="link in appointments.links"
                        :key="link.label"
                        @click="router.get(link.url)"
                        :disabled="!link.url"
                        :variant="link.active ? 'default' : 'outline'"
                        size="sm"
                        v-html="link.label"
                    />
                </div>
            </div>

            <!-- Empty State -->
            <Card v-if="appointments.data.length === 0">
                <CardContent class="py-12 text-center">
                    <Calendar class="w-16 h-16 mx-auto text-muted-foreground mb-4" />
                    <h3 class="text-lg font-semibold mb-2">Aucun rendez-vous trouvé</h3>
                    <p class="text-muted-foreground">Aucun rendez-vous ne correspond aux critères de recherche.</p>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
