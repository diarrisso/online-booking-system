<script setup>
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogScrollContentFullWidth, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useI18n } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { router, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { Calendar, Check, Clock, Download, Edit, Filter, Plus, Trash2 } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const { t } = useI18n();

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
    if (!confirm(t('ui.time_slots.delete_slot_confirm'))) return;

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

const weekDays = computed(() => [
    { value: 0, label: t('ui.time_slots.sunday') },
    { value: 1, label: t('ui.time_slots.monday') },
    { value: 2, label: t('ui.time_slots.tuesday') },
    { value: 3, label: t('ui.time_slots.wednesday') },
    { value: 4, label: t('ui.time_slots.thursday') },
    { value: 5, label: t('ui.time_slots.friday') },
    { value: 6, label: t('ui.time_slots.saturday') },
]);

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
                    <h1 class="flex items-center gap-3 text-3xl font-bold">
                        <Clock class="h-8 w-8 text-primary" />
                        {{ t('ui.time_slots.title') }}
                    </h1>
                    <p class="mt-1 text-muted-foreground">{{ t('ui.time_slots.subtitle') }}</p>
                </div>
                <div class="flex gap-2">
                    <Button @click="showBulkModal = true" variant="outline" size="lg">
                        <Download class="mr-2 h-5 w-5" />
                        {{ t('ui.time_slots.bulk_create') }}
                    </Button>
                    <Button @click="router.visit(route('admin.time-slots.create'))" size="lg">
                        <Plus class="mr-2 h-5 w-5" />
                        {{ t('ui.time_slots.create_slot') }}
                    </Button>
                </div>
            </div>

            <!-- Filters -->
            <Card>
                <CardContent class="pt-6">
                    <div class="flex items-end gap-4">
                        <div class="flex-1">
                            <Label>{{ t('ui.time_slots.doctor') }}</Label>
                            <select v-model="filterForm.doctor_id" class="w-full rounded-md border px-3 py-2">
                                <option value="">{{ t('ui.time_slots.all_doctors') }}</option>
                                <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                                    {{ doctor.user?.name || (doctor.first_name ? 'Dr. ' + doctor.first_name : doctor.full_name || 'N/A') }}
                                </option>
                            </select>
                        </div>
                        <div class="flex-1">
                            <Label>{{ t('ui.labels.date') }}</Label>
                            <Input v-model="filterForm.date" type="date" />
                        </div>
                        <div class="flex-1">
                            <Label>{{ t('ui.time_slots.availability') }}</Label>
                            <select v-model="filterForm.is_available" class="w-full rounded-md border px-3 py-2">
                                <option value="">{{ t('ui.labels.all') }}</option>
                                <option value="1">{{ t('ui.time_slots.available') }}</option>
                                <option value="0">{{ t('ui.time_slots.occupied') }}</option>
                            </select>
                        </div>
                        <div class="flex gap-2">
                            <Button @click="applyFilters">
                                <Filter class="mr-2 h-4 w-4" />
                                {{ t('ui.actions.filter') }}
                            </Button>
                            <Button @click="resetFilters" variant="outline">{{ t('ui.actions.reset') }}</Button>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Time Slots Table -->
            <Card>
                <CardContent class="p-0">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-muted">
                                <tr>
                                    <th class="px-4 py-3 text-left">{{ t('ui.time_slots.doctor') }}</th>
                                    <th class="px-4 py-3 text-left">{{ t('ui.labels.date') }}</th>
                                    <th class="px-4 py-3 text-left">{{ t('ui.time_slots.start_time') }}</th>
                                    <th class="px-4 py-3 text-left">{{ t('ui.time_slots.end_time') }}</th>
                                    <th class="px-4 py-3 text-left">{{ t('ui.labels.status') }}</th>
                                    <th class="px-4 py-3 text-right">{{ t('ui.labels.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="slot in timeSlots.data" :key="slot.id" class="border-t hover:bg-muted/50">
                                    <td class="px-4 py-3">
                                        {{
                                            slot.doctor?.user?.name ||
                                            (slot.doctor?.first_name ? 'Dr. ' + slot.doctor.first_name : slot.doctor?.full_name || 'Non assigné')
                                        }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <Calendar class="h-4 w-4 text-muted-foreground" />
                                            {{ new Date(slot.date).toLocaleDateString('fr-FR') }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <Clock class="h-4 w-4 text-muted-foreground" />
                                            {{ slot.start_time }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">{{ slot.end_time }}</td>
                                    <td class="px-4 py-3">
                                        <Badge :variant="slot.is_available ? 'default' : 'secondary'">
                                            {{ slot.is_available ? t('ui.time_slots.available') : t('ui.time_slots.occupied') }}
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
                </CardContent>
            </Card>

            <!-- Pagination -->
            <div v-if="timeSlots.data.length > 0" class="flex items-center justify-between">
                <div class="text-sm text-muted-foreground">
                    {{ t('ui.admin.common.showing_from_to', { from: timeSlots.from, to: timeSlots.to, total: timeSlots.total }) }}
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

            <!-- Empty State -->
            <Card v-if="timeSlots.data.length === 0">
                <CardContent class="py-12 text-center">
                    <Clock class="mx-auto mb-4 h-16 w-16 text-muted-foreground" />
                    <h3 class="mb-2 text-lg font-semibold">{{ t('ui.time_slots.no_slots_configured') }}</h3>
                    <p class="mb-4 text-muted-foreground">{{ t('ui.time_slots.configure_slots_message') }}</p>
                    <Button @click="router.visit(route('admin.time-slots.create'))">
                        <Plus class="mr-2 h-4 w-4" />
                        {{ t('ui.time_slots.create_slot') }}
                    </Button>
                </CardContent>
            </Card>

            <!-- Create Modal -->
            <Dialog v-model:open="showCreateModal">
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle>{{ t('ui.time_slots.create_slot') }}</DialogTitle>
                        <DialogDescription>{{ t('ui.time_slots.create_slot_description') }}</DialogDescription>
                    </DialogHeader>
                    <div class="space-y-5 py-4">
                        <div>
                            <Label class="mb-2 block text-sm font-medium">{{ t('ui.time_slots.doctor') }} *</Label>
                            <select
                                v-model="createForm.doctor_id"
                                required
                                class="w-full rounded-md border px-4 py-2.5 transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                            >
                                <option value="">{{ t('ui.time_slots.select_doctor') }}</option>
                                <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                                    {{ doctor.user?.name || (doctor.first_name ? 'Dr. ' + doctor.first_name : doctor.full_name || 'N/A') }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <Label class="mb-2 block text-sm font-medium">{{ t('ui.labels.date') }} *</Label>
                            <Input v-model="createForm.date" type="date" required class="py-2.5" />
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label class="mb-2 block text-sm font-medium">{{ t('ui.time_slots.start_time') }} *</Label>
                                <Input v-model="createForm.start_time" type="time" required class="py-2.5" />
                            </div>
                            <div>
                                <Label class="mb-2 block text-sm font-medium">{{ t('ui.time_slots.end_time') }} *</Label>
                                <Input v-model="createForm.end_time" type="time" required class="py-2.5" />
                            </div>
                        </div>
                        <div class="flex items-center gap-3 rounded-lg border bg-muted/30 p-3">
                            <input v-model="createForm.is_available" type="checkbox" id="available" class="h-4 w-4 rounded border-gray-300" />
                            <Label for="available" class="cursor-pointer text-sm font-medium">{{ t('ui.time_slots.mark_as_available') }}</Label>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 border-t pt-4">
                        <Button @click="showCreateModal = false" variant="outline" size="lg">{{ t('ui.actions.cancel') }}</Button>
                        <Button @click="createTimeSlot" size="lg">{{ t('ui.time_slots.create_slot') }}</Button>
                    </div>
                </DialogContent>
            </Dialog>

            <!-- Bulk Create Modal -->
            <Dialog v-model:open="showBulkModal" @update:open="(open) => !open && resetBulkModal()">
                <DialogScrollContentFullWidth class="max-w-3xl">
                    <DialogHeader>
                        <DialogTitle>{{ t('ui.time_slots.bulk_create') }}</DialogTitle>
                        <DialogDescription>{{ t('ui.time_slots.bulk_create_description') }}</DialogDescription>
                    </DialogHeader>

                    <!-- Step Indicator -->
                    <div class="mb-6 mt-2">
                        <div class="flex items-center justify-between">
                            <div v-for="step in [1, 2, 3]" :key="step" class="flex flex-1 items-center" :class="{ 'justify-end': step === 3 }">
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
                                                    ? t('ui.time_slots.step_doctor_period')
                                                    : step === 2
                                                      ? t('ui.time_slots.step_working_days')
                                                      : t('ui.time_slots.step_confirmation')
                                            }}
                                        </p>
                                    </div>
                                </div>
                                <div
                                    v-if="step < 3"
                                    class="mx-4 h-[2px] flex-1 bg-border transition-colors"
                                    :class="{ 'bg-primary': bulkModalStep > step }"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Step 1: Doctor & Period Selection -->
                    <div v-show="bulkModalStep === 1" class="space-y-6 py-4">
                        <div>
                            <Label class="text-base">{{ t('ui.time_slots.select_doctor') }} *</Label>
                            <p class="mb-3 text-sm text-muted-foreground">{{ t('ui.time_slots.select_doctor_hint') }}</p>
                            <select
                                v-model="bulkForm.doctor_id"
                                required
                                class="w-full rounded-md border px-4 py-2.5 transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                            >
                                <option value="">{{ t('ui.time_slots.select_doctor') }}</option>
                                <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                                    {{ doctor.user?.name || (doctor.first_name ? 'Dr. ' + doctor.first_name : doctor.full_name || 'N/A') }}
                                </option>
                            </select>
                        </div>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <Label class="text-base">{{ t('ui.time_slots.start_date') }} *</Label>
                                <p class="mb-3 text-sm text-muted-foreground">{{ t('ui.time_slots.first_date_period') }}</p>
                                <Input v-model="bulkForm.start_date" type="date" required class="py-2.5" />
                            </div>
                            <div>
                                <Label class="text-base">{{ t('ui.time_slots.end_date') }} *</Label>
                                <p class="mb-3 text-sm text-muted-foreground">{{ t('ui.time_slots.last_date_period') }}</p>
                                <Input v-model="bulkForm.end_date" type="date" required class="py-2.5" />
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Working Days Selection -->
                    <div v-show="bulkModalStep === 2" class="space-y-6 py-4">
                        <div>
                            <Label class="text-base">{{ t('ui.time_slots.working_days') }}</Label>
                            <p class="mb-4 text-sm text-muted-foreground">{{ t('ui.time_slots.select_working_days_hint') }}</p>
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
                        <div class="rounded-lg border bg-muted/50 p-4">
                            <p class="text-sm font-medium">
                                <span class="font-semibold">{{ bulkForm.working_days.length }}</span> {{ t('ui.time_slots.days_selected') }}
                            </p>
                        </div>
                    </div>

                    <!-- Step 3: Review & Confirm -->
                    <div v-show="bulkModalStep === 3" class="space-y-6 py-4">
                        <div class="rounded-lg border p-6">
                            <h3 class="mb-4 text-lg font-semibold">{{ t('ui.time_slots.creation_summary') }}</h3>
                            <div class="space-y-4">
                                <div class="flex items-start justify-between border-b pb-3">
                                    <span class="text-sm text-muted-foreground">{{ t('ui.time_slots.doctor') }}</span>
                                    <span class="text-sm font-medium">
                                        {{
                                            doctors.find((d) => d.id === bulkForm.doctor_id)?.user?.name ||
                                            (doctors.find((d) => d.id === bulkForm.doctor_id)?.first_name
                                                ? 'Dr. ' + doctors.find((d) => d.id === bulkForm.doctor_id).first_name
                                                : 'N/A')
                                        }}
                                    </span>
                                </div>
                                <div class="flex items-start justify-between border-b pb-3">
                                    <span class="text-sm text-muted-foreground">{{ t('ui.time_slots.period') }}</span>
                                    <span class="text-sm font-medium">
                                        {{ new Date(bulkForm.start_date).toLocaleDateString() }} -
                                        {{ new Date(bulkForm.end_date).toLocaleDateString() }}
                                    </span>
                                </div>
                                <div class="flex items-start justify-between border-b pb-3">
                                    <span class="text-sm text-muted-foreground">{{ t('ui.time_slots.working_days') }}</span>
                                    <span class="text-sm font-medium">{{ bulkForm.working_days.length }} {{ t('ui.time_slots.days_label') }}</span>
                                </div>
                                <div class="flex items-start justify-between">
                                    <span class="text-sm text-muted-foreground">{{ t('ui.time_slots.slots_per_day') }}</span>
                                    <span class="text-sm font-medium">{{ bulkForm.time_slots.length }} {{ t('ui.time_slots.slots_label') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="rounded-lg border border-primary/20 bg-primary/5 p-4">
                            <p class="text-sm">
                                {{ t('ui.time_slots.approximately') }}
                                <span class="font-bold">{{
                                    Math.floor(
                                        ((new Date(bulkForm.end_date) - new Date(bulkForm.start_date)) / (1000 * 60 * 60 * 24) + 1) *
                                            (bulkForm.working_days.length / 7) *
                                            bulkForm.time_slots.length,
                                    )
                                }}</span>
                                {{ t('ui.time_slots.slots_will_be_created') }}
                            </p>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="flex items-center justify-between border-t pt-4">
                        <Button v-if="bulkModalStep > 1" @click="prevBulkStep" variant="outline" size="lg">
                            <span>{{ t('ui.actions.previous') }}</span>
                        </Button>
                        <div v-else />
                        <div class="flex gap-2">
                            <Button @click="showBulkModal = false" variant="ghost">{{ t('ui.actions.cancel') }}</Button>
                            <Button
                                v-if="bulkModalStep < 3"
                                @click="nextBulkStep"
                                :disabled="bulkModalStep === 1 ? !canProceedToStep2 : !canProceedToStep3"
                                size="lg"
                            >
                                {{ t('ui.actions.next') }}
                            </Button>
                            <Button v-else @click="bulkCreate" size="lg" class="min-w-[120px]">
                                <Download class="mr-2 h-4 w-4" />
                                {{ t('ui.actions.create') }}
                            </Button>
                        </div>
                    </div>
                </DialogScrollContentFullWidth>
            </Dialog>

            <!-- Edit Modal -->
            <Dialog v-model:open="showEditModal">
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle>{{ t('ui.time_slots.edit_slot') }}</DialogTitle>
                        <DialogDescription>{{ t('ui.time_slots.edit_slot_description') }}</DialogDescription>
                    </DialogHeader>
                    <div v-if="selectedSlot" class="space-y-5 py-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label class="mb-2 block text-sm font-medium">{{ t('ui.time_slots.start_time') }}</Label>
                                <Input v-model="selectedSlot.start_time" type="time" class="py-2.5" />
                            </div>
                            <div>
                                <Label class="mb-2 block text-sm font-medium">{{ t('ui.time_slots.end_time') }}</Label>
                                <Input v-model="selectedSlot.end_time" type="time" class="py-2.5" />
                            </div>
                        </div>
                        <div class="flex items-center gap-3 rounded-lg border bg-muted/30 p-3">
                            <input v-model="selectedSlot.is_available" type="checkbox" id="edit-available" class="h-4 w-4 rounded border-gray-300" />
                            <Label for="edit-available" class="cursor-pointer text-sm font-medium">{{ t('ui.time_slots.mark_as_available') }}</Label>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 border-t pt-4">
                        <Button @click="showEditModal = false" variant="outline" size="lg">{{ t('ui.actions.cancel') }}</Button>
                        <Button @click="updateTimeSlot" size="lg">{{ t('ui.actions.save') }}</Button>
                    </div>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>
