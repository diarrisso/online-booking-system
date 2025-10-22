<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import { router, useForm } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Textarea } from '@/components/ui/textarea'
import { Calendar, User, Clock, FileText, ArrowLeft, Save, Loader2 } from 'lucide-vue-next'
import axios from 'axios'

interface Patient {
    id: number
    first_name: string
    last_name: string
    email?: string
    phone?: string
    user?: {
        email: string
    }
}

interface Doctor {
    id: number
    first_name: string
    last_name: string
}

interface AppointmentType {
    id: number
    name: string
    duration: number
}

interface Insurance {
    id: number
    name: string
}

interface TimeSlot {
    id: number
    doctor_id: number
    start_time: string
    end_time: string
    date: string
    is_available: boolean
    doctor?: Doctor
}

const props = defineProps<{
    patients: Patient[]
    doctors: Doctor[]
    appointmentTypes: AppointmentType[]
    insurances: Insurance[]
}>()

const form = useForm({
    patient_id: '',
    appointment_type_id: '',
    appointment_date: '',
    time_slot_id: '',
    insurance_id: '',
    note: '',
    status: 'bestätigt',
})

const selectedDoctor = ref<number | null>(null)
const loadingSlots = ref(false)
const availableSlots = ref<any[]>([])

// Fetch time slots by doctor and date via API
const fetchTimeSlots = async () => {
    if (!selectedDoctor.value || !form.appointment_date) {
        availableSlots.value = []
        return
    }

    loadingSlots.value = true
    try {
        const response = await axios.get('/doctor-date-slots', {
            params: {
                doctorId: selectedDoctor.value,
                date: form.appointment_date
            }
        })

        availableSlots.value = response.data || []
    } catch (error) {
        console.error('Error fetching time slots:', error)
        availableSlots.value = []
    } finally {
        loadingSlots.value = false
    }
}

// Watch for doctor and date changes
watch([selectedDoctor, () => form.appointment_date], () => {
    form.time_slot_id = ''
    fetchTimeSlots()
})

const formatSlotTime = (slot: any) => {
    // The API returns time in format "HH:mm Uhr"
    if (slot.time) {
        return slot.time
    }
    return ''
}

const submit = () => {
    form.post(route('admin.appointments.store'), {
        onSuccess: () => {
            router.visit(route('admin.appointments.index'))
        },
        onError: (errors) => {
            console.error('Validation errors:', errors)
        }
    })
}

const getPatientDisplay = (patient: Patient) => {
    const email = patient.user?.email || patient.email || ''
    return `${patient.first_name} ${patient.last_name}${email ? ' - ' + email : ''}`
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
                        Nouveau Rendez-vous
                    </h1>
                    <p class="text-muted-foreground mt-1">Créer un nouveau rendez-vous pour un patient</p>
                </div>
                <Button @click="router.visit(route('admin.appointments.index'))" variant="outline">
                    <ArrowLeft class="w-4 h-4 mr-2" />
                    Retour
                </Button>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit">
                <Card>
                    <CardHeader>
                        <CardTitle>Détails du Rendez-vous</CardTitle>
                        <CardDescription>Remplissez tous les champs requis pour créer le rendez-vous</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-6">
                        <!-- Patient Selection -->
                        <div class="space-y-2">
                            <Label for="patient_id">
                                <User class="w-4 h-4 inline mr-1" />
                                Patient <span class="text-destructive">*</span>
                            </Label>
                            <select
                                id="patient_id"
                                v-model="form.patient_id"
                                class="w-full border rounded-md px-3 py-2 bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600"
                                :class="{ 'border-destructive': form.errors.patient_id }"
                                required
                            >
                                <option value="">Sélectionner un patient</option>
                                <option v-for="patient in patients" :key="patient.id" :value="patient.id">
                                    {{ getPatientDisplay(patient) }}
                                </option>
                            </select>
                            <p v-if="form.errors.patient_id" class="text-sm text-destructive">
                                {{ form.errors.patient_id }}
                            </p>
                        </div>

                        <!-- Appointment Type -->
                        <div class="space-y-2">
                            <Label for="appointment_type_id">
                                <FileText class="w-4 h-4 inline mr-1" />
                                Type de Rendez-vous <span class="text-destructive">*</span>
                            </Label>
                            <select
                                id="appointment_type_id"
                                v-model="form.appointment_type_id"
                                class="w-full border rounded-md px-3 py-2 bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600"
                                :class="{ 'border-destructive': form.errors.appointment_type_id }"
                                required
                            >
                                <option value="">Sélectionner un type</option>
                                <option v-for="type in appointmentTypes" :key="type.id" :value="type.id">
                                    {{ type.name }}
                                </option>
                            </select>
                            <p v-if="form.errors.appointment_type_id" class="text-sm text-destructive">
                                {{ form.errors.appointment_type_id }}
                            </p>
                        </div>

                        <!-- Doctor and Date Row -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Doctor Selection -->
                            <div class="space-y-2">
                                <Label for="doctor_id">
                                    Médecin <span class="text-destructive">*</span>
                                </Label>
                                <select
                                    id="doctor_id"
                                    v-model="selectedDoctor"
                                    class="w-full border rounded-md px-3 py-2 bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600"
                                    required
                                >
                                    <option :value="null">Sélectionner un médecin</option>
                                    <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                                        Dr. {{ doctor.first_name }} {{ doctor.last_name }}
                                    </option>
                                </select>
                            </div>

                            <!-- Date -->
                            <div class="space-y-2">
                                <Label for="appointment_date">
                                    <Calendar class="w-4 h-4 inline mr-1" />
                                    Date <span class="text-destructive">*</span>
                                </Label>
                                <Input
                                    id="appointment_date"
                                    v-model="form.appointment_date"
                                    type="date"
                                    :class="{ 'border-destructive': form.errors.appointment_date }"
                                    required
                                />
                                <p v-if="form.errors.appointment_date" class="text-sm text-destructive">
                                    {{ form.errors.appointment_date }}
                                </p>
                            </div>
                        </div>

                        <!-- Time Slot Selection -->
                        <div class="space-y-2">
                            <Label for="time_slot_id">
                                <Clock class="w-4 h-4 inline mr-1" />
                                Créneau Horaire <span class="text-destructive">*</span>
                            </Label>

                            <div v-if="loadingSlots" class="flex items-center justify-center py-8">
                                <Loader2 class="w-6 h-6 animate-spin text-primary" />
                                <span class="ml-2">Chargement des créneaux...</span>
                            </div>

                            <div v-else-if="!selectedDoctor || !form.appointment_date" class="text-sm text-muted-foreground py-4">
                                Veuillez d'abord sélectionner un médecin et une date
                            </div>

                            <div v-else-if="availableSlots.length === 0" class="text-sm text-muted-foreground py-4">
                                Aucun créneau disponible pour cette date
                            </div>

                            <div v-else class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                <Button
                                    v-for="slot in availableSlots"
                                    :key="slot.id"
                                    type="button"
                                    @click="form.time_slot_id = slot.id"
                                    :variant="form.time_slot_id === slot.id ? 'default' : 'outline'"
                                    class="h-auto py-3 flex flex-col items-center"
                                >
                                    <Clock class="w-4 h-4 mb-1" />
                                    <span class="text-sm font-medium">{{ formatSlotTime(slot) }}</span>
                                </Button>
                            </div>

                            <p v-if="form.errors.time_slot_id" class="text-sm text-destructive">
                                {{ form.errors.time_slot_id }}
                            </p>
                        </div>

                        <!-- Insurance (Optional) -->
                        <div class="space-y-2">
                            <Label for="insurance_id">Assurance</Label>
                            <select
                                id="insurance_id"
                                v-model="form.insurance_id"
                                class="w-full border rounded-md px-3 py-2 bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600"
                            >
                                <option value="">Aucune assurance</option>
                                <option v-for="insurance in insurances" :key="insurance.id" :value="insurance.id">
                                    {{ insurance.name }}
                                </option>
                            </select>
                        </div>

                        <!-- Status -->
                        <div class="space-y-2">
                            <Label for="status">Statut <span class="text-destructive">*</span></Label>
                            <select
                                id="status"
                                v-model="form.status"
                                class="w-full border rounded-md px-3 py-2 bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600"
                                required
                            >
                                <option value="ausstehend">En Attente</option>
                                <option value="bestätigt">Confirmé</option>
                                <option value="abgeschlossen">Terminé</option>
                                <option value="cancelled">Annulé</option>
                            </select>
                        </div>

                        <!-- Note -->
                        <div class="space-y-2">
                            <Label for="note">Note / Remarques</Label>
                            <Textarea
                                id="note"
                                v-model="form.note"
                                placeholder="Ajoutez une note ou des remarques..."
                                rows="4"
                            />
                        </div>

                        <!-- Actions -->
                        <div class="flex justify-end gap-3 pt-4">
                            <Button
                                type="button"
                                @click="router.visit(route('admin.appointments.index'))"
                                variant="outline"
                                :disabled="form.processing"
                            >
                                Annuler
                            </Button>
                            <Button type="submit" :disabled="form.processing">
                                <Loader2 v-if="form.processing" class="w-4 h-4 mr-2 animate-spin" />
                                <Save v-else class="w-4 h-4 mr-2" />
                                Créer le Rendez-vous
                            </Button>
                        </div>
                    </CardContent>
                </Card>
            </form>
        </div>
    </AppLayout>
</template>
