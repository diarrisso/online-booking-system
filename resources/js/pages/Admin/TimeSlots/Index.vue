<script setup>
import axios from 'axios'
import { ref, computed } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogDescription } from '@/components/ui/dialog'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import { Badge } from '@/components/ui/badge'
import { Calendar, Clock, Plus, Trash2, Edit, Filter, Download } from 'lucide-vue-next'

const props = defineProps({
    timeSlots: Object,
    doctors: Array,
    filters: Object,
})

const page = usePage()
const showCreateModal = ref(false)
const showBulkModal = ref(false)
const showEditModal = ref(false)
const selectedSlot = ref(null)

// Form data
const createForm = ref({
    doctor_id: '',
    date: '',
    start_time: '',
    end_time: '',
    is_available: true,
})

const bulkForm = ref({
    doctor_id: '',
    start_date: '',
    end_date: '',
    working_days: [1, 2, 3, 4, 5], // Lundi à Vendredi
    time_slots: [
        { start_time: '08:00', end_time: '08:30' },
        { start_time: '08:30', end_time: '09:00' },
        { start_time: '09:00', end_time: '09:30' },
        { start_time: '09:30', end_time: '10:00' },
        { start_time: '10:00', end_time: '10:30' },
        { start_time: '10:30', end_time: '11:00' },
        { start_time: '11:00', end_time: '11:30' },
        { start_time: '11:30', end_time: '12:00' },
        { start_time: '14:00', end_time: '14:30' },
        { start_time: '14:30', end_time: '15:00' },
        { start_time: '15:00', end_time: '15:30' },
        { start_time: '15:30', end_time: '16:00' },
        { start_time: '16:00', end_time: '16:30' },
        { start_time: '16:30', end_time: '17:00' },
        { start_time: '17:00', end_time: '17:30' },
        { start_time: '17:30', end_time: '18:00' },
    ],
})

const filterForm = ref({
    doctor_id: props.filters?.doctor_id || '',
    date: props.filters?.date || '',
    is_available: props.filters?.is_available || '',
})

// Create time slot
const createTimeSlot = async () => {
    try {
        await axios.post(route('admin.time-slots.store'), createForm.value)
        showCreateModal.value = false
        router.reload()
        resetCreateForm()
    } catch (error) {
        console.error('Error creating time slot:', error)
    }
}

// Bulk create
const bulkCreate = async () => {
    try {
        await axios.post(route('admin.time-slots.bulk'), bulkForm.value)
        showBulkModal.value = false
        router.reload()
    } catch (error) {
        console.error('Error bulk creating:', error)
    }
}

// Delete time slot
const deleteSlot = async (id) => {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce créneau ?')) return

    try {
        await axios.delete(route('admin.time-slots.destroy', id))
        router.reload()
    } catch (error) {
        console.error('Error deleting:', error)
    }
}

// Edit time slot
const openEditModal = (slot) => {
    selectedSlot.value = { ...slot }
    showEditModal.value = true
}

const updateTimeSlot = async () => {
    try {
        await axios.put(route('admin.time-slots.update', selectedSlot.value.id), {
            is_available: selectedSlot.value.is_available,
            start_time: selectedSlot.value.start_time,
            end_time: selectedSlot.value.end_time,
        })
        showEditModal.value = false
        router.reload()
    } catch (error) {
        console.error('Error updating:', error)
    }
}

// Apply filters
const applyFilters = () => {
    router.get(route('admin.time-slots.index'), filterForm.value, {
        preserveState: true,
    })
}

const resetFilters = () => {
    filterForm.value = {
        doctor_id: '',
        date: '',
        is_available: '',
    }
    router.get(route('admin.time-slots.index'))
}

const resetCreateForm = () => {
    createForm.value = {
        doctor_id: '',
        date: '',
        start_time: '',
        end_time: '',
        is_available: true,
    }
}

const weekDays = [
    { value: 0, label: 'Dimanche' },
    { value: 1, label: 'Lundi' },
    { value: 2, label: 'Mardi' },
    { value: 3, label: 'Mercredi' },
    { value: 4, label: 'Jeudi' },
    { value: 5, label: 'Vendredi' },
    { value: 6, label: 'Samedi' },
]

const toggleWorkingDay = (day) => {
    const index = bulkForm.value.working_days.indexOf(day)
    if (index > -1) {
        bulkForm.value.working_days.splice(index, 1)
    } else {
        bulkForm.value.working_days.push(day)
    }
}
</script>

<template>
    <AppLayout>
        <div class="p-6 space-y-6">
            <!-- Header -->
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-foreground dark:text-foreground">Gestion des Créneaux Horaires</h1>
                    <p class="text-muted-foreground dark:text-muted-foreground mt-1">Gérez les disponibilités des médecins</p>
                </div>
                <div class="flex gap-3">
                    <Button @click="showBulkModal = true" variant="outline">
                        <Download class="w-4 h-4 mr-2" />
                        Création en masse
                    </Button>
                    <Button @click="showCreateModal = true">
                        <Plus class="w-4 h-4 mr-2" />
                        Nouveau Créneau
                    </Button>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-card dark:bg-card border dark:border-border rounded-lg p-4">
                <div class="flex items-end gap-4">
                    <div class="flex-1">
                        <Label>Médecin</Label>
                        <select v-model="filterForm.doctor_id" class="w-full border dark:border-input rounded px-3 py-2 bg-background dark:bg-background text-foreground dark:text-foreground">
                            <option value="">Tous les médecins</option>
                            <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                                {{ doctor.user?.name || (doctor.first_name ? 'Dr. ' + doctor.first_name : doctor.full_name || 'N/A') }}
                            </option>
                        </select>
                    </div>
                    <div class="flex-1">
                        <Label>Date</Label>
                        <Input v-model="filterForm.date" type="date" />
                    </div>
                    <div class="flex-1">
                        <Label>Disponibilité</Label>
                        <select v-model="filterForm.is_available" class="w-full border dark:border-input rounded px-3 py-2 bg-background dark:bg-background text-foreground dark:text-foreground">
                            <option value="">Tous</option>
                            <option value="1">Disponible</option>
                            <option value="0">Occupé</option>
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <Button @click="applyFilters">
                            <Filter class="w-4 h-4 mr-2" />
                            Filtrer
                        </Button>
                        <Button @click="resetFilters" variant="outline">
                            Réinitialiser
                        </Button>
                    </div>
                </div>
            </div>

            <!-- Time Slots Table -->
            <div class="bg-card dark:bg-card border dark:border-border rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-muted dark:bg-muted">
                            <tr>
                                <th class="px-4 py-3 text-left text-foreground dark:text-foreground">Médecin</th>
                                <th class="px-4 py-3 text-left text-foreground dark:text-foreground">Date</th>
                                <th class="px-4 py-3 text-left text-foreground dark:text-foreground">Heure Début</th>
                                <th class="px-4 py-3 text-left text-foreground dark:text-foreground">Heure Fin</th>
                                <th class="px-4 py-3 text-left text-foreground dark:text-foreground">Statut</th>
                                <th class="px-4 py-3 text-right text-foreground dark:text-foreground">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="slot in timeSlots.data" :key="slot.id" class="border-t dark:border-border hover:bg-muted/50 dark:hover:bg-muted/50">
                                <td class="px-4 py-3 text-foreground dark:text-foreground">
                                    {{ slot.doctor?.user?.name || (slot.doctor?.first_name ? 'Dr. ' + slot.doctor.first_name : slot.doctor?.full_name || 'Non assigné') }}
                                </td>
                                <td class="px-4 py-3 text-foreground dark:text-foreground">
                                    <div class="flex items-center gap-2">
                                        <Calendar class="w-4 h-4 text-muted-foreground dark:text-muted-foreground" />
                                        {{ new Date(slot.date).toLocaleDateString('fr-FR') }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-foreground dark:text-foreground">
                                    <div class="flex items-center gap-2">
                                        <Clock class="w-4 h-4 text-muted-foreground dark:text-muted-foreground" />
                                        {{ slot.start_time }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-foreground dark:text-foreground">{{ slot.end_time }}</td>
                                <td class="px-4 py-3">
                                    <Badge :variant="slot.is_available ? 'default' : 'secondary'">
                                        {{ slot.is_available ? 'Disponible' : 'Occupé' }}
                                    </Badge>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex justify-end gap-2">
                                        <Button @click="openEditModal(slot)" size="sm" variant="outline">
                                            <Edit class="w-4 h-4" />
                                        </Button>
                                        <Button @click="deleteSlot(slot.id)" size="sm" variant="destructive">
                                            <Trash2 class="w-4 h-4" />
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="timeSlots.data.length > 0" class="px-4 py-3 border-t dark:border-border flex justify-between items-center">
                    <div class="text-sm text-muted-foreground dark:text-muted-foreground">
                        Affichage de {{ timeSlots.from }} à {{ timeSlots.to }} sur {{ timeSlots.total }} créneaux
                    </div>
                    <div class="flex gap-2">
                        <Button
                            v-for="link in timeSlots.links"
                            :key="link.label"
                            @click="router.get(link.url)"
                            :disabled="!link.url"
                            :variant="link.active ? 'default' : 'outline'"
                            size="sm"
                            v-html="link.label"
                        />
                    </div>
                </div>
            </div>

            <!-- Create Modal -->
            <Dialog v-model:open="showCreateModal">
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle>Créer un Créneau Horaire</DialogTitle>
                        <DialogDescription>Ajoutez un nouveau créneau horaire pour un médecin</DialogDescription>
                    </DialogHeader>
                    <div class="space-y-4 py-4">
                        <div>
                            <Label>Médecin *</Label>
                            <select v-model="createForm.doctor_id" required class="w-full border dark:border-input rounded px-3 py-2 bg-background dark:bg-background text-foreground dark:text-foreground">
                                <option value="">Sélectionner un médecin</option>
                                <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                                    {{ doctor.user?.name || (doctor.first_name ? 'Dr. ' + doctor.first_name : doctor.full_name || 'N/A') }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <Label>Date *</Label>
                            <Input v-model="createForm.date" type="date" required />
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label>Heure Début *</Label>
                                <Input v-model="createForm.start_time" type="time" required />
                            </div>
                            <div>
                                <Label>Heure Fin *</Label>
                                <Input v-model="createForm.end_time" type="time" required />
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <input v-model="createForm.is_available" type="checkbox" id="available" class="rounded" />
                            <Label for="available">Disponible</Label>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2">
                        <Button @click="showCreateModal = false" variant="outline">Annuler</Button>
                        <Button @click="createTimeSlot">Créer</Button>
                    </div>
                </DialogContent>
            </Dialog>

            <!-- Bulk Create Modal -->
            <Dialog v-model:open="showBulkModal">
                <DialogContent class="max-w-2xl">
                    <DialogHeader>
                        <DialogTitle>Création en Masse</DialogTitle>
                        <DialogDescription>Créez plusieurs créneaux automatiquement pour une période</DialogDescription>
                    </DialogHeader>
                    <div class="space-y-4 py-4">
                        <div>
                            <Label>Médecin *</Label>
                            <select v-model="bulkForm.doctor_id" required class="w-full border dark:border-input rounded px-3 py-2 bg-background dark:bg-background text-foreground dark:text-foreground">
                                <option value="">Sélectionner un médecin</option>
                                <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                                    {{ doctor.user?.name || (doctor.first_name ? 'Dr. ' + doctor.first_name : doctor.full_name || 'N/A') }}
                                </option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label>Date de Début *</Label>
                                <Input v-model="bulkForm.start_date" type="date" required />
                            </div>
                            <div>
                                <Label>Date de Fin *</Label>
                                <Input v-model="bulkForm.end_date" type="date" required />
                            </div>
                        </div>
                        <div>
                            <Label>Jours de Travail</Label>
                            <div class="flex flex-wrap gap-2 mt-2">
                                <Button
                                    v-for="day in weekDays"
                                    :key="day.value"
                                    @click="toggleWorkingDay(day.value)"
                                    :variant="bulkForm.working_days.includes(day.value) ? 'default' : 'outline'"
                                    size="sm"
                                >
                                    {{ day.label }}
                                </Button>
                            </div>
                        </div>
                        <div>
                            <Label>Créneaux Horaires ({{ bulkForm.time_slots.length }} créneaux)</Label>
                            <p class="text-sm text-muted-foreground dark:text-muted-foreground">Les créneaux standards sont pré-configurés</p>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2">
                        <Button @click="showBulkModal = false" variant="outline">Annuler</Button>
                        <Button @click="bulkCreate">Créer</Button>
                    </div>
                </DialogContent>
            </Dialog>

            <!-- Edit Modal -->
            <Dialog v-model:open="showEditModal">
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle>Modifier le Créneau</DialogTitle>
                    </DialogHeader>
                    <div v-if="selectedSlot" class="space-y-4 py-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label>Heure Début</Label>
                                <Input v-model="selectedSlot.start_time" type="time" />
                            </div>
                            <div>
                                <Label>Heure Fin</Label>
                                <Input v-model="selectedSlot.end_time" type="time" />
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <input v-model="selectedSlot.is_available" type="checkbox" id="edit-available" class="rounded" />
                            <Label for="edit-available">Disponible</Label>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2">
                        <Button @click="showEditModal = false" variant="outline">Annuler</Button>
                        <Button @click="updateTimeSlot">Enregistrer</Button>
                    </div>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>
