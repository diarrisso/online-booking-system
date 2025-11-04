<script setup>
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { router, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { Calendar, Check, Clock, Download, Edit, Filter, Plus, Trash2 } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = defineProps({
    timeSlots: Object,
    doctors: Array,
    filters: Object,
});

const page = usePage();
const showCreateModal = ref(false);
const showBulkModal = ref(false);
const showEditModal = ref(false);
const selectedSlot = ref(null);
const bulkModalStep = ref(1);

// Form data
const createForm = ref({
    doctor_id: '',
    date: '',
    start_time: '',
    end_time: '',
    is_available: true,
});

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
});

const filterForm = ref({
    doctor_id: props.filters?.doctor_id || '',
    date: props.filters?.date || '',
    is_available: props.filters?.is_available || '',
});

// Create time slot
const createTimeSlot = async () => {
    try {
        await axios.post(route('admin.time-slots.store'), createForm.value);
        showCreateModal.value = false;
        router.reload();
        resetCreateForm();
    } catch (error) {
        console.error('Error creating time slot:', error);
    }
};

// Bulk create
const bulkCreate = async () => {
    try {
        await axios.post(route('admin.time-slots.bulk'), bulkForm.value);
        showBulkModal.value = false;
        router.reload();
    } catch (error) {
        console.error('Error bulk creating:', error);
    }
};

// Delete time slot
const deleteSlot = async (id) => {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce créneau ?')) return;

    try {
        await axios.delete(route('admin.time-slots.destroy', id));
        router.reload();
    } catch (error) {
        console.error('Error deleting:', error);
    }
};

// Edit time slot
const openEditModal = (slot) => {
    selectedSlot.value = { ...slot };
    showEditModal.value = true;
};

const updateTimeSlot = async () => {
    try {
        await axios.put(route('admin.time-slots.update', selectedSlot.value.id), {
            is_available: selectedSlot.value.is_available,
            start_time: selectedSlot.value.start_time,
            end_time: selectedSlot.value.end_time,
        });
        showEditModal.value = false;
        router.reload();
    } catch (error) {
        console.error('Error updating:', error);
    }
};

// Apply filters
const applyFilters = () => {
    router.get(route('admin.time-slots.index'), filterForm.value, {
        preserveState: true,
    });
};

const resetFilters = () => {
    filterForm.value = {
        doctor_id: '',
        date: '',
        is_available: '',
    };
    router.get(route('admin.time-slots.index'));
};

const resetCreateForm = () => {
    createForm.value = {
        doctor_id: '',
        date: '',
        start_time: '',
        end_time: '',
        is_available: true,
    };
};

const weekDays = [
    { value: 0, label: 'Dimanche' },
    { value: 1, label: 'Lundi' },
    { value: 2, label: 'Mardi' },
    { value: 3, label: 'Mercredi' },
    { value: 4, label: 'Jeudi' },
    { value: 5, label: 'Vendredi' },
    { value: 6, label: 'Samedi' },
];

const toggleWorkingDay = (day) => {
    const index = bulkForm.value.working_days.indexOf(day);
    if (index > -1) {
        bulkForm.value.working_days.splice(index, 1);
    } else {
        bulkForm.value.working_days.push(day);
    }
};

// Bulk modal step navigation
const canProceedToStep2 = computed(() => {
    return bulkForm.value.doctor_id && bulkForm.value.start_date && bulkForm.value.end_date;
});

const canProceedToStep3 = computed(() => {
    return bulkForm.value.working_days.length > 0;
});

const nextBulkStep = () => {
    if (bulkModalStep.value < 3) {
        bulkModalStep.value++;
    }
};

const prevBulkStep = () => {
    if (bulkModalStep.value > 1) {
        bulkModalStep.value--;
    }
};

const resetBulkModal = () => {
    bulkModalStep.value = 1;
    bulkForm.value = {
        doctor_id: '',
        start_date: '',
        end_date: '',
        working_days: [1, 2, 3, 4, 5],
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
    };
};
</script>

<template>
    <AppLayout>
        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-foreground dark:text-foreground">Gestion des Créneaux Horaires</h1>
                    <p class="mt-1 text-muted-foreground dark:text-muted-foreground">Gérez les disponibilités des médecins</p>
                </div>
                <div class="flex gap-3">
                    <Button @click="showBulkModal = true" variant="outline">
                        <Download class="mr-2 h-4 w-4" />
                        Création en masse
                    </Button>
                    <Button @click="showCreateModal = true">
                        <Plus class="mr-2 h-4 w-4" />
                        Nouveau Créneau
                    </Button>
                </div>
            </div>

            <!-- Filters -->
            <div class="rounded-lg border bg-card p-4 dark:border-border dark:bg-card">
                <div class="flex items-end gap-4">
                    <div class="flex-1">
                        <Label>Médecin</Label>
                        <select
                            v-model="filterForm.doctor_id"
                            class="w-full rounded border bg-background px-3 py-2 text-foreground dark:border-input dark:bg-background dark:text-foreground"
                        >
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
                        <select
                            v-model="filterForm.is_available"
                            class="w-full rounded border bg-background px-3 py-2 text-foreground dark:border-input dark:bg-background dark:text-foreground"
                        >
                            <option value="">Tous</option>
                            <option value="1">Disponible</option>
                            <option value="0">Occupé</option>
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <Button @click="applyFilters">
                            <Filter class="mr-2 h-4 w-4" />
                            Filtrer
                        </Button>
                        <Button @click="resetFilters" variant="outline"> Réinitialiser </Button>
                    </div>
                </div>
            </div>

            <!-- Time Slots Table -->
            <div class="overflow-hidden rounded-lg border bg-card dark:border-border dark:bg-card">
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
                            <tr
                                v-for="slot in timeSlots.data"
                                :key="slot.id"
                                class="border-t hover:bg-muted/50 dark:border-border dark:hover:bg-muted/50"
                            >
                                <td class="px-4 py-3 text-foreground dark:text-foreground">
                                    {{
                                        slot.doctor?.user?.name ||
                                        (slot.doctor?.first_name ? 'Dr. ' + slot.doctor.first_name : slot.doctor?.full_name || 'Non assigné')
                                    }}
                                </td>
                                <td class="px-4 py-3 text-foreground dark:text-foreground">
                                    <div class="flex items-center gap-2">
                                        <Calendar class="h-4 w-4 text-muted-foreground dark:text-muted-foreground" />
                                        {{ new Date(slot.date).toLocaleDateString('fr-FR') }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-foreground dark:text-foreground">
                                    <div class="flex items-center gap-2">
                                        <Clock class="h-4 w-4 text-muted-foreground dark:text-muted-foreground" />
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
                                            <Edit class="h-4 w-4" />
                                        </Button>
                                        <Button @click="deleteSlot(slot.id)" size="sm" variant="destructive">
                                            <Trash2 class="h-4 w-4" />
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="timeSlots.data.length > 0" class="flex items-center justify-between border-t px-4 py-3 dark:border-border">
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
                    <div class="space-y-5 py-4">
                        <div>
                            <Label class="mb-2 block text-sm font-medium">Médecin *</Label>
                            <select
                                v-model="createForm.doctor_id"
                                required
                                class="w-full rounded-md border bg-background px-4 py-2.5 text-foreground transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 dark:border-input dark:bg-background dark:text-foreground"
                            >
                                <option value="">Sélectionner un médecin</option>
                                <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                                    {{ doctor.user?.name || (doctor.first_name ? 'Dr. ' + doctor.first_name : doctor.full_name || 'N/A') }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <Label class="mb-2 block text-sm font-medium">Date *</Label>
                            <Input v-model="createForm.date" type="date" required class="py-2.5" />
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label class="mb-2 block text-sm font-medium">Heure Début *</Label>
                                <Input v-model="createForm.start_time" type="time" required class="py-2.5" />
                            </div>
                            <div>
                                <Label class="mb-2 block text-sm font-medium">Heure Fin *</Label>
                                <Input v-model="createForm.end_time" type="time" required class="py-2.5" />
                            </div>
                        </div>
                        <div class="flex items-center gap-3 rounded-lg border bg-muted/30 p-3 dark:border-border dark:bg-muted/30">
                            <input v-model="createForm.is_available" type="checkbox" id="available" class="h-4 w-4 rounded border-gray-300" />
                            <Label for="available" class="cursor-pointer text-sm font-medium">Marquer comme disponible</Label>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 border-t pt-4 dark:border-border">
                        <Button @click="showCreateModal = false" variant="outline" size="lg">Annuler</Button>
                        <Button @click="createTimeSlot" size="lg">Créer le créneau</Button>
                    </div>
                </DialogContent>
            </Dialog>

            <!-- Bulk Create Modal -->
            <Dialog v-model:open="showBulkModal" @update:open="(open) => !open && resetBulkModal()">
                <DialogContent class="max-w-3xl">
                    <DialogHeader>
                        <DialogTitle>Création en Masse de Créneaux</DialogTitle>
                        <DialogDescription>Configurez et créez plusieurs créneaux automatiquement</DialogDescription>
                    </DialogHeader>

                    <!-- Step Indicator -->
                    <div class="mb-6 mt-2">
                        <div class="flex items-center justify-between">
                            <div
                                v-for="step in [1, 2, 3]"
                                :key="step"
                                class="flex flex-1 items-center"
                                :class="{ 'justify-end': step === 3 }"
                            >
                                <div class="flex items-center gap-3">
                                    <div
                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-2 transition-all duration-200"
                                        :class="{
                                            'border-primary bg-primary text-primary-foreground': bulkModalStep >= step,
                                            'border-muted bg-muted text-muted-foreground': bulkModalStep < step,
                                        }"
                                    >
                                        <Check v-if="bulkModalStep > step" class="h-5 w-5" />
                                        <span v-else class="text-sm font-semibold">{{ step }}</span>
                                    </div>
                                    <div class="hidden sm:block">
                                        <p
                                            class="text-sm font-medium transition-colors"
                                            :class="{
                                                'text-foreground': bulkModalStep >= step,
                                                'text-muted-foreground': bulkModalStep < step,
                                            }"
                                        >
                                            {{
                                                step === 1
                                                    ? 'Médecin & Période'
                                                    : step === 2
                                                      ? 'Jours de travail'
                                                      : 'Confirmation'
                                            }}
                                        </p>
                                    </div>
                                </div>
                                <div v-if="step < 3" class="mx-4 h-[2px] flex-1 bg-border transition-colors" :class="{ 'bg-primary': bulkModalStep > step }" />
                            </div>
                        </div>
                    </div>

                    <!-- Step 1: Doctor & Period Selection -->
                    <div v-show="bulkModalStep === 1" class="space-y-6 py-4">
                        <div>
                            <Label class="text-base">Sélectionner le médecin *</Label>
                            <p class="mb-3 text-sm text-muted-foreground dark:text-muted-foreground">
                                Choisissez le médecin pour lequel créer les créneaux
                            </p>
                            <select
                                v-model="bulkForm.doctor_id"
                                required
                                class="w-full rounded-md border bg-background px-4 py-2.5 text-foreground transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 dark:border-input dark:bg-background dark:text-foreground"
                            >
                                <option value="">Sélectionner un médecin</option>
                                <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                                    {{ doctor.user?.name || (doctor.first_name ? 'Dr. ' + doctor.first_name : doctor.full_name || 'N/A') }}
                                </option>
                            </select>
                        </div>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <Label class="text-base">Date de début *</Label>
                                <p class="mb-3 text-sm text-muted-foreground dark:text-muted-foreground">Première date de la période</p>
                                <Input v-model="bulkForm.start_date" type="date" required class="py-2.5" />
                            </div>
                            <div>
                                <Label class="text-base">Date de fin *</Label>
                                <p class="mb-3 text-sm text-muted-foreground dark:text-muted-foreground">Dernière date de la période</p>
                                <Input v-model="bulkForm.end_date" type="date" required class="py-2.5" />
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Working Days Selection -->
                    <div v-show="bulkModalStep === 2" class="space-y-6 py-4">
                        <div>
                            <Label class="text-base">Jours de travail</Label>
                            <p class="mb-4 text-sm text-muted-foreground dark:text-muted-foreground">
                                Sélectionnez les jours de la semaine où créer les créneaux
                            </p>
                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 md:grid-cols-7">
                                <Button
                                    v-for="day in weekDays"
                                    :key="day.value"
                                    @click="toggleWorkingDay(day.value)"
                                    :variant="bulkForm.working_days.includes(day.value) ? 'default' : 'outline'"
                                    size="lg"
                                    class="h-auto flex-col gap-1 py-4"
                                >
                                    <span class="text-xs font-normal">{{ day.label.substring(0, 3) }}</span>
                                    <span class="text-sm font-semibold">{{ day.label }}</span>
                                </Button>
                            </div>
                        </div>
                        <div class="rounded-lg border bg-muted/50 p-4 dark:border-border dark:bg-muted/50">
                            <p class="text-sm font-medium text-foreground dark:text-foreground">
                                <span class="font-semibold">{{ bulkForm.working_days.length }}</span> jour(s) sélectionné(s)
                            </p>
                        </div>
                    </div>

                    <!-- Step 3: Review & Confirm -->
                    <div v-show="bulkModalStep === 3" class="space-y-6 py-4">
                        <div class="rounded-lg border bg-card p-6 dark:border-border dark:bg-card">
                            <h3 class="mb-4 text-lg font-semibold text-foreground dark:text-foreground">Résumé de la création</h3>
                            <div class="space-y-4">
                                <div class="flex items-start justify-between border-b pb-3 dark:border-border">
                                    <span class="text-sm text-muted-foreground dark:text-muted-foreground">Médecin</span>
                                    <span class="text-sm font-medium text-foreground dark:text-foreground">
                                        {{
                                            doctors.find((d) => d.id === bulkForm.doctor_id)?.user?.name ||
                                            (doctors.find((d) => d.id === bulkForm.doctor_id)?.first_name
                                                ? 'Dr. ' + doctors.find((d) => d.id === bulkForm.doctor_id).first_name
                                                : 'N/A')
                                        }}
                                    </span>
                                </div>
                                <div class="flex items-start justify-between border-b pb-3 dark:border-border">
                                    <span class="text-sm text-muted-foreground dark:text-muted-foreground">Période</span>
                                    <span class="text-sm font-medium text-foreground dark:text-foreground">
                                        {{ new Date(bulkForm.start_date).toLocaleDateString('fr-FR') }} -
                                        {{ new Date(bulkForm.end_date).toLocaleDateString('fr-FR') }}
                                    </span>
                                </div>
                                <div class="flex items-start justify-between border-b pb-3 dark:border-border">
                                    <span class="text-sm text-muted-foreground dark:text-muted-foreground">Jours de travail</span>
                                    <span class="text-sm font-medium text-foreground dark:text-foreground">{{ bulkForm.working_days.length }} jour(s)</span>
                                </div>
                                <div class="flex items-start justify-between">
                                    <span class="text-sm text-muted-foreground dark:text-muted-foreground">Créneaux par jour</span>
                                    <span class="text-sm font-medium text-foreground dark:text-foreground">{{ bulkForm.time_slots.length }} créneaux</span>
                                </div>
                            </div>
                        </div>
                        <div class="rounded-lg border border-primary/20 bg-primary/5 p-4 dark:border-primary/20 dark:bg-primary/5">
                            <p class="text-sm text-foreground dark:text-foreground">
                                Environ
                                <span class="font-bold">{{
                                    Math.floor(
                                        ((new Date(bulkForm.end_date) - new Date(bulkForm.start_date)) / (1000 * 60 * 60 * 24) + 1) *
                                            (bulkForm.working_days.length / 7) *
                                            bulkForm.time_slots.length,
                                    )
                                }}</span>
                                créneaux seront créés
                            </p>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="flex items-center justify-between border-t pt-4 dark:border-border">
                        <Button v-if="bulkModalStep > 1" @click="prevBulkStep" variant="outline" size="lg">
                            <span>Précédent</span>
                        </Button>
                        <div v-else />
                        <div class="flex gap-2">
                            <Button @click="showBulkModal = false" variant="ghost">Annuler</Button>
                            <Button v-if="bulkModalStep < 3" @click="nextBulkStep" :disabled="bulkModalStep === 1 ? !canProceedToStep2 : !canProceedToStep3" size="lg">
                                Suivant
                            </Button>
                            <Button v-else @click="bulkCreate" size="lg" class="min-w-[120px]">
                                <Download class="mr-2 h-4 w-4" />
                                Créer
                            </Button>
                        </div>
                    </div>
                </DialogContent>
            </Dialog>

            <!-- Edit Modal -->
            <Dialog v-model:open="showEditModal">
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle>Modifier le Créneau</DialogTitle>
                        <DialogDescription>Modifiez les détails du créneau horaire</DialogDescription>
                    </DialogHeader>
                    <div v-if="selectedSlot" class="space-y-5 py-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label class="mb-2 block text-sm font-medium">Heure Début</Label>
                                <Input v-model="selectedSlot.start_time" type="time" class="py-2.5" />
                            </div>
                            <div>
                                <Label class="mb-2 block text-sm font-medium">Heure Fin</Label>
                                <Input v-model="selectedSlot.end_time" type="time" class="py-2.5" />
                            </div>
                        </div>
                        <div class="flex items-center gap-3 rounded-lg border bg-muted/30 p-3 dark:border-border dark:bg-muted/30">
                            <input v-model="selectedSlot.is_available" type="checkbox" id="edit-available" class="h-4 w-4 rounded border-gray-300" />
                            <Label for="edit-available" class="cursor-pointer text-sm font-medium">Marquer comme disponible</Label>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 border-t pt-4 dark:border-border">
                        <Button @click="showEditModal = false" variant="outline" size="lg">Annuler</Button>
                        <Button @click="updateTimeSlot" size="lg">Enregistrer les modifications</Button>
                    </div>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>
