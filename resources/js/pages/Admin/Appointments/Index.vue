<script setup>
import axios from 'axios'
import { ref, computed } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogDescription } from '@/components/ui/dialog'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Textarea } from '@/components/ui/textarea'
import { Badge } from '@/components/ui/badge'
import { Card, CardHeader, CardTitle, CardDescription, CardContent } from '@/components/ui/card'
import {
    Calendar,
    Plus,
    Trash2,
    Edit,
    Search,
    Filter,
    Eye,
    Clock,
    User,
    CheckCircle,
    XCircle,
    AlertCircle,
    CalendarCheck,
    DollarSign
} from 'lucide-vue-next'

const props = defineProps({
    appointments: Object,
    filters: Object,
})

const showViewModal = ref(false)
const showStatusModal = ref(false)
const selectedAppointment = ref(null)
const newStatus = ref('')

const filterForm = ref({
    search: props.filters?.search || '',
    status: props.filters?.status || '',
    from_date: props.filters?.from_date || '',
    to_date: props.filters?.to_date || '',
})

const statusOptions = [
    { value: 'ausstehend', label: 'En Attente', color: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200', icon: AlertCircle },
    { value: 'bestätigt', label: 'Confirmé', color: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200', icon: CheckCircle },
    { value: 'abgeschlossen', label: 'Terminé', color: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200', icon: CalendarCheck },
    { value: 'cancelled', label: 'Annulé', color: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200', icon: XCircle },
]

// View appointment details
const viewAppointment = (appointment) => {
    selectedAppointment.value = appointment
    showViewModal.value = true
}

// Open status change modal
const openStatusModal = (appointment) => {
    selectedAppointment.value = appointment
    newStatus.value = appointment.status
    showStatusModal.value = true
}

// Update status
const updateStatus = async () => {
    try {
        await axios.patch(route('admin.appointments.update-status', selectedAppointment.value.id), {
            status: newStatus.value
        })
        showStatusModal.value = false
        router.reload()
    } catch (error) {
        console.error('Error updating status:', error)
    }
}

// Delete appointment
const deleteAppointment = async (id) => {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce rendez-vous ?')) return

    try {
        await axios.delete(route('admin.appointments.destroy', id))
        router.reload()
    } catch (error) {
        console.error('Error deleting appointment:', error)
    }
}

// Apply filters
const applyFilters = () => {
    router.get(route('admin.appointments.index'), filterForm.value, {
        preserveState: true,
    })
}

const resetFilters = () => {
    filterForm.value = {
        search: '',
        status: '',
        from_date: '',
        to_date: '',
    }
    router.get(route('admin.appointments.index'))
}

const getStatusConfig = (status) => {
    return statusOptions.find(s => s.value === status) || statusOptions[0]
}

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        day: '2-digit',
        month: 'long',
        year: 'numeric'
    })
}

const formatTime = (time) => {
    return time?.substring(0, 5) || ''
}
</script>

<template>
    <AppLayout>
        <div class="p-6 space-y-6">
            <!-- Header -->
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold flex items-center gap-3">
                        <CalendarCheck class="w-8 h-8 text-primary" />
                        Gestion des Rendez-vous
                    </h1>
                    <p class="text-muted-foreground mt-1">Gérez tous les rendez-vous du cabinet</p>
                </div>
                <Button @click="router.visit(route('admin.appointments.create'))" size="lg">
                    <Plus class="w-5 h-5 mr-2" />
                    Nouveau Rendez-vous
                </Button>
            </div>

            <!-- Filters -->
            <Card>
                <CardContent class="pt-6">
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <div class="md:col-span-2">
                            <Label>Rechercher</Label>
                            <div class="relative">
                                <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground" />
                                <Input
                                    v-model="filterForm.search"
                                    placeholder="Patient, médecin..."
                                    class="pl-10 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder:text-gray-500 dark:placeholder:text-gray-400"
                                />
                            </div>
                        </div>
                        <div>
                            <Label>Statut</Label>
                            <select v-model="filterForm.status" class="w-full border rounded-md px-3 py-2">
                                <option value="">Tous</option>
                                <option v-for="status in statusOptions" :key="status.value" :value="status.value">
                                    {{ status.label }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <Label>Date Début</Label>
                            <Input v-model="filterForm.from_date" type="date" />
                        </div>
                        <div>
                            <Label>Date Fin</Label>
                            <Input v-model="filterForm.to_date" type="date" />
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

            <!-- Appointments Table -->
            <Card>
                <CardContent class="p-0">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-muted">
                                <tr>
                                    <th class="px-4 py-3 text-left">Patient</th>
                                    <th class="px-4 py-3 text-left">Type</th>
                                    <th class="px-4 py-3 text-left">Date</th>
                                    <th class="px-4 py-3 text-left">Heure</th>
                                    <th class="px-4 py-3 text-left">Médecin</th>
                                    <th class="px-4 py-3 text-left">Statut</th>
                                    <th class="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="appointment in appointments.data"
                                    :key="appointment.id"
                                    class="border-t hover:bg-muted/50"
                                >
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <User class="w-4 h-4 text-muted-foreground" />
                                            <span class="font-medium">
                                                {{ appointment.patient?.first_name }} {{ appointment.patient?.last_name }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <Badge variant="outline">
                                            {{ appointment.appointment_type?.name }}
                                        </Badge>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <Calendar class="w-4 h-4 text-muted-foreground" />
                                            {{ formatDate(appointment.appointment_date) }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <Clock class="w-4 h-4 text-muted-foreground" />
                                            {{ formatTime(appointment.time_slot?.start_time) }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        Dr. {{ appointment.time_slot?.doctor?.first_name }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <Badge
                                            :class="getStatusConfig(appointment.status).color"
                                            @click="openStatusModal(appointment)"
                                            class="cursor-pointer hover:opacity-80"
                                        >
                                            <component :is="getStatusConfig(appointment.status).icon" class="w-3 h-3 mr-1" />
                                            {{ getStatusConfig(appointment.status).label }}
                                        </Badge>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="flex justify-end gap-2">
                                            <Button @click="viewAppointment(appointment)" size="sm" variant="outline">
                                                <Eye class="w-4 h-4" />
                                            </Button>
                                            <Button
                                                @click="router.visit(route('admin.appointments.edit', appointment.id))"
                                                size="sm"
                                                variant="outline"
                                            >
                                                <Edit class="w-4 h-4" />
                                            </Button>
                                            <Button @click="deleteAppointment(appointment.id)" size="sm" variant="destructive">
                                                <Trash2 class="w-4 h-4" />
                                            </Button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </CardContent>
            </Card>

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
                    <CalendarCheck class="w-16 h-16 mx-auto text-muted-foreground mb-4" />
                    <h3 class="text-lg font-semibold mb-2">Aucun rendez-vous trouvé</h3>
                    <p class="text-muted-foreground mb-4">Commencez par créer un nouveau rendez-vous</p>
                    <Button @click="router.visit(route('admin.appointments.create'))">
                        <Plus class="w-4 h-4 mr-2" />
                        Nouveau Rendez-vous
                    </Button>
                </CardContent>
            </Card>

            <!-- View Modal -->
            <Dialog v-model:open="showViewModal">
                <DialogContent class="max-w-2xl">
                    <DialogHeader>
                        <DialogTitle>Détails du Rendez-vous</DialogTitle>
                    </DialogHeader>
                    <div v-if="selectedAppointment" class="space-y-6">
                        <!-- Status Badge -->
                        <div class="flex justify-between items-center">
                            <Badge
                                :class="getStatusConfig(selectedAppointment.status).color"
                                class="px-4 py-2 text-lg"
                            >
                                <component :is="getStatusConfig(selectedAppointment.status).icon" class="w-5 h-5 mr-2" />
                                {{ getStatusConfig(selectedAppointment.status).label }}
                            </Badge>
                            <Badge v-if="selectedAppointment.is_first_visit" variant="secondary">
                                Première Visite
                            </Badge>
                        </div>

                        <!-- Patient Info -->
                        <div class="space-y-2">
                            <h4 class="font-semibold text-lg flex items-center gap-2">
                                <User class="w-5 h-5" />
                                Patient
                            </h4>
                            <div class="pl-7 space-y-1">
                                <p class="font-medium">
                                    {{ selectedAppointment.patient?.first_name }} {{ selectedAppointment.patient?.last_name }}
                                </p>
                                <p class="text-sm text-muted-foreground">
                                    {{ selectedAppointment.patient?.user?.email }}
                                </p>
                                <p class="text-sm text-muted-foreground">
                                    {{ selectedAppointment.patient?.phone }}
                                </p>
                            </div>
                        </div>

                        <!-- Appointment Info -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label class="text-muted-foreground">Date</Label>
                                <p class="font-medium flex items-center gap-2 mt-1">
                                    <Calendar class="w-4 h-4" />
                                    {{ formatDate(selectedAppointment.appointment_date) }}
                                </p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">Heure</Label>
                                <p class="font-medium flex items-center gap-2 mt-1">
                                    <Clock class="w-4 h-4" />
                                    {{ formatTime(selectedAppointment.time_slot?.start_time) }} -
                                    {{ formatTime(selectedAppointment.time_slot?.end_time) }}
                                </p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">Type de Rendez-vous</Label>
                                <p class="font-medium mt-1">{{ selectedAppointment.appointment_type?.name }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">Médecin</Label>
                                <p class="font-medium mt-1">
                                    Dr. {{ selectedAppointment.time_slot?.doctor?.first_name }}
                                    {{ selectedAppointment.time_slot?.doctor?.last_name }}
                                </p>
                            </div>
                        </div>

                        <!-- Insurance -->
                        <div v-if="selectedAppointment.insurance">
                            <Label class="text-muted-foreground">Assurance</Label>
                            <p class="font-medium mt-1">{{ selectedAppointment.insurance?.name }}</p>
                        </div>

                        <!-- Note -->
                        <div v-if="selectedAppointment.note">
                            <Label class="text-muted-foreground">Note</Label>
                            <p class="mt-2 p-3 bg-muted rounded-md">{{ selectedAppointment.note }}</p>
                        </div>
                    </div>
                </DialogContent>
            </Dialog>

            <!-- Status Change Modal -->
            <Dialog v-model:open="showStatusModal">
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle>Changer le Statut</DialogTitle>
                        <DialogDescription>Mettez à jour le statut du rendez-vous</DialogDescription>
                    </DialogHeader>
                    <div class="space-y-4 py-4">
                        <div class="space-y-2">
                            <Label>Nouveau Statut</Label>
                            <div class="grid grid-cols-2 gap-3">
                                <Button
                                    v-for="status in statusOptions"
                                    :key="status.value"
                                    @click="newStatus = status.value"
                                    :variant="newStatus === status.value ? 'default' : 'outline'"
                                    :class="newStatus === status.value ? status.color : ''"
                                    class="h-auto py-3 flex flex-col items-center gap-2"
                                >
                                    <component :is="status.icon" class="w-6 h-6" />
                                    <span class="text-sm">{{ status.label }}</span>
                                </Button>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2">
                        <Button @click="showStatusModal = false" variant="outline">Annuler</Button>
                        <Button @click="updateStatus">Enregistrer</Button>
                    </div>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>
