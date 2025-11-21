<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { router, useForm } from '@inertiajs/vue3';
import { Calendar, ChevronLeft, ChevronRight, Clock, Edit, Plus, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';

interface Staff {
    id: number;
    first_name: string;
    last_name: string;
    employee_number: string;
}

interface Schedule {
    id: number;
    staff_id: number;
    date: string;
    start_time: string;
    end_time: string;
    break_start?: string;
    break_end?: string;
    shift_type: string;
    location?: string;
    notes?: string;
    status: string;
    staff: Staff;
}

interface Props {
    schedules: {
        data: Schedule[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        from?: number;
        to?: number;
    };
    staff: Staff[];
    filters: {
        from_date?: string;
        to_date?: string;
        status?: string;
        staff_id?: string;
        shift_type?: string;
        sort?: string;
        per_page?: string;
    };
}

const props = defineProps<Props>();
const { t } = useI18n();

// Filter refs
const statusFilter = ref(props.filters.status || 'all');
const staffFilter = ref(props.filters.staff_id || 'all');
const shiftTypeFilter = ref(props.filters.shift_type || 'all');
const fromDateFilter = ref(props.filters.from_date || '');
const toDateFilter = ref(props.filters.to_date || '');

// Dialog states
const showCreateDialog = ref(false);
const showEditDialog = ref(false);
const showDeleteDialog = ref(false);
const selectedSchedule = ref<Schedule | null>(null);
const scheduleToDelete = ref<Schedule | null>(null);

// Schedule form
const scheduleForm = useForm({
    staff_id: '',
    date: '',
    start_time: '',
    end_time: '',
    break_start: '',
    break_end: '',
    shift_type: '',
    location: '',
    notes: '',
    status: 'scheduled',
});

// Shift type labels
const shiftTypeLabels: Record<string, string> = {
    morning: t('ui.schedule.shift_types.morning', 'Matin'),
    afternoon: t('ui.schedule.shift_types.afternoon', 'Apres-midi'),
    night: t('ui.schedule.shift_types.night', 'Nuit'),
    full_day: t('ui.schedule.shift_types.full_day', 'Journee complete'),
};

// Status labels
const statusLabels: Record<string, string> = {
    scheduled: t('ui.schedule.status.scheduled', 'Planifie'),
    completed: t('ui.schedule.status.completed', 'Termine'),
    cancelled: t('ui.schedule.status.cancelled', 'Annule'),
    no_show: t('ui.schedule.status.no_show', 'Absent'),
};

const statusVariants: Record<string, 'default' | 'secondary' | 'destructive' | 'outline'> = {
    scheduled: 'outline',
    completed: 'default',
    cancelled: 'destructive',
    no_show: 'secondary',
};

// Apply filters
const applyFilters = () => {
    router.get(
        route('admin.staff-schedules.index'),
        {
            'filter[status]': statusFilter.value === 'all' ? '' : statusFilter.value,
            'filter[staff_id]': staffFilter.value === 'all' ? '' : staffFilter.value,
            'filter[shift_type]': shiftTypeFilter.value === 'all' ? '' : shiftTypeFilter.value,
            from_date: fromDateFilter.value,
            to_date: toDateFilter.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

// Reset filters
const resetFilters = () => {
    statusFilter.value = 'all';
    staffFilter.value = 'all';
    shiftTypeFilter.value = 'all';
    fromDateFilter.value = '';
    toDateFilter.value = '';
    router.get(
        route('admin.staff-schedules.index'),
        {},
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

// Submit schedule
const submitSchedule = () => {
    scheduleForm.post(route('admin.staff-schedules.store'), {
        preserveScroll: true,
        onSuccess: () => {
            showCreateDialog.value = false;
            scheduleForm.reset();
        },
    });
};

// Open edit dialog
const openEditDialog = (schedule: Schedule) => {
    selectedSchedule.value = schedule;
    scheduleForm.staff_id = schedule.staff_id.toString();
    scheduleForm.date = schedule.date;
    scheduleForm.start_time = schedule.start_time?.substring(0, 5) || '';
    scheduleForm.end_time = schedule.end_time?.substring(0, 5) || '';
    scheduleForm.break_start = schedule.break_start?.substring(0, 5) || '';
    scheduleForm.break_end = schedule.break_end?.substring(0, 5) || '';
    scheduleForm.shift_type = schedule.shift_type;
    scheduleForm.location = schedule.location || '';
    scheduleForm.notes = schedule.notes || '';
    scheduleForm.status = schedule.status;
    showEditDialog.value = true;
};

// Update schedule
const updateSchedule = () => {
    if (selectedSchedule.value) {
        scheduleForm.put(route('admin.staff-schedules.update', { schedule: selectedSchedule.value.id }), {
            preserveScroll: true,
            onSuccess: () => {
                showEditDialog.value = false;
                scheduleForm.reset();
                selectedSchedule.value = null;
            },
        });
    }
};

// Show delete confirmation
const confirmDelete = (schedule: Schedule) => {
    scheduleToDelete.value = schedule;
    showDeleteDialog.value = true;
};

// Delete schedule
const deleteSchedule = () => {
    if (scheduleToDelete.value) {
        router.delete(route('admin.staff-schedules.destroy', { schedule: scheduleToDelete.value.id }), {
            preserveScroll: true,
            onSuccess: () => {
                showDeleteDialog.value = false;
                scheduleToDelete.value = null;
            },
        });
    }
};

// Format date
const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        weekday: 'short',
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

// Format time
const formatTime = (time: string | undefined) => {
    if (!time) return '-';
    return time.substring(0, 5);
};

// Pagination
const changePage = (page: number) => {
    router.get(
        route('admin.staff-schedules.index'),
        {
            page,
            'filter[status]': statusFilter.value === 'all' ? '' : statusFilter.value,
            'filter[staff_id]': staffFilter.value === 'all' ? '' : staffFilter.value,
            'filter[shift_type]': shiftTypeFilter.value === 'all' ? '' : shiftTypeFilter.value,
            from_date: fromDateFilter.value,
            to_date: toDateFilter.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};
</script>

<template>
    <AppLayout :title="t('ui.schedule.title', 'Planning du personnel')">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.schedule.title', 'Planning du personnel') }}</h1>
                    <p class="mt-2 text-muted-foreground">{{ t('ui.schedule.subtitle', 'Gestion des horaires et plannings') }}</p>
                </div>
                <Button @click="showCreateDialog = true">
                    <Plus class="mr-2 h-4 w-4" />
                    {{ t('ui.schedule.new', 'Nouveau planning') }}
                </Button>
            </div>

            <!-- Filters Card -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.common.filters', 'Filtres') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="grid gap-4 md:grid-cols-6">
                        <!-- Status Filter -->
                        <Select v-model="statusFilter" @update:model-value="applyFilters">
                            <SelectTrigger>
                                <SelectValue :placeholder="t('ui.schedule.filters.all_statuses', 'Tous les statuts')" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">{{ t('ui.schedule.filters.all_statuses', 'Tous les statuts') }}</SelectItem>
                                <SelectItem value="scheduled">{{ t('ui.schedule.status.scheduled', 'Planifie') }}</SelectItem>
                                <SelectItem value="completed">{{ t('ui.schedule.status.completed', 'Termine') }}</SelectItem>
                                <SelectItem value="cancelled">{{ t('ui.schedule.status.cancelled', 'Annule') }}</SelectItem>
                                <SelectItem value="no_show">{{ t('ui.schedule.status.no_show', 'Absent') }}</SelectItem>
                            </SelectContent>
                        </Select>

                        <!-- Staff Filter -->
                        <Select v-model="staffFilter" @update:model-value="applyFilters">
                            <SelectTrigger>
                                <SelectValue :placeholder="t('ui.schedule.filters.all_staff', 'Tous les employes')" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">{{ t('ui.schedule.filters.all_staff', 'Tous les employes') }}</SelectItem>
                                <SelectItem v-for="member in props.staff" :key="member.id" :value="member.id.toString()">
                                    {{ member.first_name }} {{ member.last_name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>

                        <!-- Shift Type Filter -->
                        <Select v-model="shiftTypeFilter" @update:model-value="applyFilters">
                            <SelectTrigger>
                                <SelectValue :placeholder="t('ui.schedule.filters.all_shifts', 'Tous les types')" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">{{ t('ui.schedule.filters.all_shifts', 'Tous les types') }}</SelectItem>
                                <SelectItem value="morning">{{ t('ui.schedule.shift_types.morning', 'Matin') }}</SelectItem>
                                <SelectItem value="afternoon">{{ t('ui.schedule.shift_types.afternoon', 'Apres-midi') }}</SelectItem>
                                <SelectItem value="night">{{ t('ui.schedule.shift_types.night', 'Nuit') }}</SelectItem>
                                <SelectItem value="full_day">{{ t('ui.schedule.shift_types.full_day', 'Journee complete') }}</SelectItem>
                            </SelectContent>
                        </Select>

                        <!-- From Date -->
                        <Input v-model="fromDateFilter" type="date" @change="applyFilters" />

                        <!-- To Date -->
                        <Input v-model="toDateFilter" type="date" @change="applyFilters" />

                        <!-- Reset Button -->
                        <Button variant="outline" @click="resetFilters">
                            {{ t('ui.common.reset', 'Reinitialiser') }}
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Schedules Table -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.schedule.list_title', 'Plannings') }}</CardTitle>
                    <CardDescription>
                        {{ props.schedules.from || 0 }}-{{ props.schedules.to || 0 }} {{ t('ui.common.of', 'sur') }} {{ props.schedules.total }}
                        {{ t('ui.schedule.entries', 'entrees') }}
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b">
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.schedule.columns.employee', 'Employe') }}</th>
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.schedule.columns.date', 'Date') }}</th>
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.schedule.columns.hours', 'Horaires') }}</th>
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.schedule.columns.break', 'Pause') }}</th>
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.schedule.columns.shift', 'Type') }}</th>
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.schedule.columns.location', 'Lieu') }}</th>
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.schedule.columns.status', 'Statut') }}</th>
                                    <th class="pb-3 text-right text-sm font-medium">{{ t('ui.common.actions', 'Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="schedule in props.schedules.data" :key="schedule.id" class="border-b last:border-0 hover:bg-muted/50">
                                    <td class="py-4">
                                        <div>
                                            <p class="font-medium">{{ schedule.staff.first_name }} {{ schedule.staff.last_name }}</p>
                                            <p class="text-sm text-muted-foreground">{{ schedule.staff.employee_number }}</p>
                                        </div>
                                    </td>
                                    <td class="py-4 text-sm">{{ formatDate(schedule.date) }}</td>
                                    <td class="py-4 text-sm">
                                        <div class="flex items-center gap-1">
                                            <Clock class="h-3 w-3 text-muted-foreground" />
                                            {{ formatTime(schedule.start_time) }} - {{ formatTime(schedule.end_time) }}
                                        </div>
                                    </td>
                                    <td class="py-4 text-sm">
                                        <span v-if="schedule.break_start && schedule.break_end">
                                            {{ formatTime(schedule.break_start) }} - {{ formatTime(schedule.break_end) }}
                                        </span>
                                        <span v-else class="text-muted-foreground">-</span>
                                    </td>
                                    <td class="py-4 text-sm">{{ shiftTypeLabels[schedule.shift_type] || schedule.shift_type }}</td>
                                    <td class="py-4 text-sm">{{ schedule.location || '-' }}</td>
                                    <td class="py-4">
                                        <Badge :variant="statusVariants[schedule.status]">
                                            {{ statusLabels[schedule.status] || schedule.status }}
                                        </Badge>
                                    </td>
                                    <td class="py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <Button
                                                variant="ghost"
                                                size="icon"
                                                :title="t('ui.common.edit', 'Modifier')"
                                                @click="openEditDialog(schedule)"
                                            >
                                                <Edit class="h-4 w-4" />
                                            </Button>
                                            <Button
                                                variant="ghost"
                                                size="icon"
                                                :title="t('ui.common.delete', 'Supprimer')"
                                                @click="confirmDelete(schedule)"
                                            >
                                                <Trash2 class="h-4 w-4 text-destructive" />
                                            </Button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Empty State -->
                        <div v-if="props.schedules.data.length === 0" class="flex flex-col items-center justify-center py-12">
                            <Calendar class="h-12 w-12 text-muted-foreground" />
                            <p class="mt-4 text-sm text-muted-foreground">{{ t('ui.schedule.empty', 'Aucun planning trouve') }}</p>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="props.schedules.last_page > 1" class="mt-6 flex items-center justify-between">
                        <div class="text-sm text-muted-foreground">
                            {{ t('ui.common.page', 'Page') }} {{ props.schedules.current_page }} {{ t('ui.common.of', 'sur') }}
                            {{ props.schedules.last_page }}
                        </div>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="props.schedules.current_page === 1"
                                @click="changePage(props.schedules.current_page - 1)"
                            >
                                <ChevronLeft class="h-4 w-4" />
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="props.schedules.current_page === props.schedules.last_page"
                                @click="changePage(props.schedules.current_page + 1)"
                            >
                                <ChevronRight class="h-4 w-4" />
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Create Schedule Dialog -->
        <Dialog v-model:open="showCreateDialog">
            <DialogContent content-class="sm:max-w-2xl">
                <DialogHeader>
                    <DialogTitle>{{ t('ui.schedule.dialog.create_title', 'Nouveau planning') }}</DialogTitle>
                    <DialogDescription>{{
                        t('ui.schedule.dialog.create_description', 'Creer un planning pour un membre du personnel')
                    }}</DialogDescription>
                </DialogHeader>

                <form class="space-y-4" @submit.prevent="submitSchedule">
                    <div class="space-y-2">
                        <Label for="staff_id">{{ t('ui.schedule.form.employee', 'Employe') }} *</Label>
                        <Select v-model="scheduleForm.staff_id" required>
                            <SelectTrigger>
                                <SelectValue :placeholder="t('ui.schedule.form.select_employee', 'Selectionner un employe')" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem v-for="member in props.staff" :key="member.id" :value="member.id.toString()">
                                    {{ member.first_name }} {{ member.last_name }} ({{ member.employee_number }})
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <span v-if="scheduleForm.errors.staff_id" class="text-sm text-destructive">{{ scheduleForm.errors.staff_id }}</span>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <Label for="date">{{ t('ui.schedule.form.date', 'Date') }} *</Label>
                            <Input id="date" v-model="scheduleForm.date" type="date" required />
                            <span v-if="scheduleForm.errors.date" class="text-sm text-destructive">{{ scheduleForm.errors.date }}</span>
                        </div>

                        <div class="space-y-2">
                            <Label for="shift_type">{{ t('ui.schedule.form.shift_type', 'Type de service') }} *</Label>
                            <Select v-model="scheduleForm.shift_type" required>
                                <SelectTrigger>
                                    <SelectValue :placeholder="t('ui.schedule.form.select_shift', 'Selectionner le type')" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="morning">{{ t('ui.schedule.shift_types.morning', 'Matin') }}</SelectItem>
                                    <SelectItem value="afternoon">{{ t('ui.schedule.shift_types.afternoon', 'Apres-midi') }}</SelectItem>
                                    <SelectItem value="night">{{ t('ui.schedule.shift_types.night', 'Nuit') }}</SelectItem>
                                    <SelectItem value="full_day">{{ t('ui.schedule.shift_types.full_day', 'Journee complete') }}</SelectItem>
                                </SelectContent>
                            </Select>
                            <span v-if="scheduleForm.errors.shift_type" class="text-sm text-destructive">{{ scheduleForm.errors.shift_type }}</span>
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <Label for="start_time">{{ t('ui.schedule.form.start_time', 'Heure de debut') }} *</Label>
                            <Input id="start_time" v-model="scheduleForm.start_time" type="time" required />
                            <span v-if="scheduleForm.errors.start_time" class="text-sm text-destructive">{{ scheduleForm.errors.start_time }}</span>
                        </div>

                        <div class="space-y-2">
                            <Label for="end_time">{{ t('ui.schedule.form.end_time', 'Heure de fin') }} *</Label>
                            <Input id="end_time" v-model="scheduleForm.end_time" type="time" required />
                            <span v-if="scheduleForm.errors.end_time" class="text-sm text-destructive">{{ scheduleForm.errors.end_time }}</span>
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <Label for="break_start">{{ t('ui.schedule.form.break_start', 'Debut pause') }}</Label>
                            <Input id="break_start" v-model="scheduleForm.break_start" type="time" />
                        </div>

                        <div class="space-y-2">
                            <Label for="break_end">{{ t('ui.schedule.form.break_end', 'Fin pause') }}</Label>
                            <Input id="break_end" v-model="scheduleForm.break_end" type="time" />
                        </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="location">{{ t('ui.schedule.form.location', 'Lieu') }}</Label>
                        <Input
                            id="location"
                            v-model="scheduleForm.location"
                            :placeholder="t('ui.schedule.form.location_placeholder', 'Ex: Bureau A')"
                        />
                    </div>

                    <div class="space-y-2">
                        <Label for="notes">{{ t('ui.schedule.form.notes', 'Notes') }}</Label>
                        <Textarea
                            id="notes"
                            v-model="scheduleForm.notes"
                            :placeholder="t('ui.schedule.form.notes_placeholder', 'Notes supplementaires')"
                            rows="2"
                        />
                    </div>

                    <DialogFooter>
                        <Button type="button" variant="outline" @click="showCreateDialog = false">{{ t('ui.common.cancel', 'Annuler') }}</Button>
                        <Button type="submit" :disabled="scheduleForm.processing">
                            {{ scheduleForm.processing ? t('ui.common.creating', 'Creation...') : t('ui.schedule.form.submit', 'Creer le planning') }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <!-- Edit Schedule Dialog -->
        <Dialog v-model:open="showEditDialog">
            <DialogContent content-class="sm:max-w-2xl">
                <DialogHeader>
                    <DialogTitle>{{ t('ui.schedule.dialog.edit_title', 'Modifier le planning') }}</DialogTitle>
                    <DialogDescription>{{ t('ui.schedule.dialog.edit_description', 'Modifier les informations du planning') }}</DialogDescription>
                </DialogHeader>

                <form class="space-y-4" @submit.prevent="updateSchedule">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <Label for="edit_date">{{ t('ui.schedule.form.date', 'Date') }} *</Label>
                            <Input id="edit_date" v-model="scheduleForm.date" type="date" required />
                        </div>

                        <div class="space-y-2">
                            <Label for="edit_shift_type">{{ t('ui.schedule.form.shift_type', 'Type de service') }} *</Label>
                            <Select v-model="scheduleForm.shift_type" required>
                                <SelectTrigger>
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="morning">{{ t('ui.schedule.shift_types.morning', 'Matin') }}</SelectItem>
                                    <SelectItem value="afternoon">{{ t('ui.schedule.shift_types.afternoon', 'Apres-midi') }}</SelectItem>
                                    <SelectItem value="night">{{ t('ui.schedule.shift_types.night', 'Nuit') }}</SelectItem>
                                    <SelectItem value="full_day">{{ t('ui.schedule.shift_types.full_day', 'Journee complete') }}</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <Label for="edit_start_time">{{ t('ui.schedule.form.start_time', 'Heure de debut') }} *</Label>
                            <Input id="edit_start_time" v-model="scheduleForm.start_time" type="time" required />
                        </div>

                        <div class="space-y-2">
                            <Label for="edit_end_time">{{ t('ui.schedule.form.end_time', 'Heure de fin') }} *</Label>
                            <Input id="edit_end_time" v-model="scheduleForm.end_time" type="time" required />
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <Label for="edit_break_start">{{ t('ui.schedule.form.break_start', 'Debut pause') }}</Label>
                            <Input id="edit_break_start" v-model="scheduleForm.break_start" type="time" />
                        </div>

                        <div class="space-y-2">
                            <Label for="edit_break_end">{{ t('ui.schedule.form.break_end', 'Fin pause') }}</Label>
                            <Input id="edit_break_end" v-model="scheduleForm.break_end" type="time" />
                        </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="edit_status">{{ t('ui.schedule.form.status', 'Statut') }}</Label>
                        <Select v-model="scheduleForm.status">
                            <SelectTrigger>
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="scheduled">{{ t('ui.schedule.status.scheduled', 'Planifie') }}</SelectItem>
                                <SelectItem value="completed">{{ t('ui.schedule.status.completed', 'Termine') }}</SelectItem>
                                <SelectItem value="cancelled">{{ t('ui.schedule.status.cancelled', 'Annule') }}</SelectItem>
                                <SelectItem value="no_show">{{ t('ui.schedule.status.no_show', 'Absent') }}</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>

                    <div class="space-y-2">
                        <Label for="edit_location">{{ t('ui.schedule.form.location', 'Lieu') }}</Label>
                        <Input id="edit_location" v-model="scheduleForm.location" />
                    </div>

                    <div class="space-y-2">
                        <Label for="edit_notes">{{ t('ui.schedule.form.notes', 'Notes') }}</Label>
                        <Textarea id="edit_notes" v-model="scheduleForm.notes" rows="2" />
                    </div>

                    <DialogFooter>
                        <Button type="button" variant="outline" @click="showEditDialog = false">{{ t('ui.common.cancel', 'Annuler') }}</Button>
                        <Button type="submit" :disabled="scheduleForm.processing">
                            {{ scheduleForm.processing ? t('ui.common.saving', 'Enregistrement...') : t('ui.common.save', 'Enregistrer') }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <!-- Delete Confirmation Dialog -->
        <Dialog v-model:open="showDeleteDialog">
            <DialogContent content-class="sm:max-w-[500px]">
                <DialogHeader>
                    <DialogTitle>{{ t('ui.common.confirm_delete', 'Confirmer la suppression') }}</DialogTitle>
                    <DialogDescription>
                        {{
                            t(
                                'ui.schedule.dialog.delete_description',
                                'Etes-vous sur de vouloir supprimer ce planning ? Cette action ne peut pas etre annulee.',
                            )
                        }}
                    </DialogDescription>
                </DialogHeader>
                <div class="flex justify-end gap-3 pt-4">
                    <Button variant="outline" @click="showDeleteDialog = false">{{ t('ui.common.cancel', 'Annuler') }}</Button>
                    <Button variant="destructive" @click="deleteSchedule">{{ t('ui.common.delete', 'Supprimer') }}</Button>
                </div>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
