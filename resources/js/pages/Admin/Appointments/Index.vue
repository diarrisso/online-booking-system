<script setup>
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogScrollContentFullWidth,
    DialogTitle,
} from '@/components/ui/dialog';
import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuTrigger } from '@/components/ui/dropdown-menu';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useDataExportImport } from '@/composables/features/useDataExportImport';
import { useI18n } from '@/composables/features/useI18n';
import { useDateFormatter } from '@/composables/utils/useDateFormatter';
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import {
    AlertCircle,
    Calendar,
    CalendarCheck,
    CheckCircle,
    Clock,
    Download,
    Edit,
    Eye,
    FileDown,
    FileUp,
    Filter,
    Plus,
    Search,
    Trash2,
    Upload,
    User,
    XCircle,
} from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps({
    appointments: Object,
    filters: Object,
});

const showViewModal = ref(false);
const showStatusModal = ref(false);
const selectedAppointment = ref(null);
const newStatus = ref('');

// i18n translation
const { t } = useI18n();

// Export/Import functionality
const { exportData, handleFileChange, importData, downloadTemplate, importFile, isImporting, showImportDialog } = useDataExportImport('appointments');

const filterForm = ref({
    search: props.filters?.search || '',
    status: props.filters?.status || '',
    from_date: props.filters?.from_date || '',
    to_date: props.filters?.to_date || '',
});

const getStatusOptions = () => [
    {
        value: 'ausstehend',
        label: t('ui.admin.appointments.status_pending'),
        color: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
        icon: AlertCircle,
    },
    {
        value: 'bestätigt',
        label: t('ui.admin.appointments.status_confirmed'),
        color: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        icon: CheckCircle,
    },
    {
        value: 'abgeschlossen',
        label: t('ui.admin.appointments.status_completed'),
        color: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        icon: CalendarCheck,
    },
    {
        value: 'cancelled',
        label: t('ui.admin.appointments.status_cancelled'),
        color: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
        icon: XCircle,
    },
];

const statusOptions = getStatusOptions();

// View appointment details
const viewAppointment = (appointment) => {
    selectedAppointment.value = appointment;
    showViewModal.value = true;
};

// Open status change modal
const openStatusModal = (appointment) => {
    selectedAppointment.value = appointment;
    newStatus.value = appointment.status;
    showStatusModal.value = true;
};

// Update status
const updateStatus = async () => {
    try {
        await axios.patch(route('admin.appointments.update-status', selectedAppointment.value.id), {
            status: newStatus.value,
        });
        showStatusModal.value = false;
        router.reload();
    } catch (error) {
        console.error('Error updating status:', error);
    }
};

// Delete appointment
const deleteAppointment = async (id) => {
    if (!confirm(t('ui.admin.appointments.delete_confirm'))) return;

    try {
        await axios.delete(route('admin.appointments.destroy', id));
        router.reload();
    } catch (error) {
        console.error('Error deleting appointment:', error);
    }
};

// Apply filters
const applyFilters = () => {
    router.get(route('admin.appointments.index'), filterForm.value, {
        preserveState: true,
    });
};

const resetFilters = () => {
    filterForm.value = {
        search: '',
        status: '',
        from_date: '',
        to_date: '',
    };
    router.get(route('admin.appointments.index'));
};

const getStatusConfig = (status) => {
    return statusOptions.find((s) => s.value === status) || statusOptions[0];
};

// Use centralized date/time formatting
const { formatDate: formatDateFn, formatTime: formatTimeFn } = useDateFormatter();

const formatDate = (date) => {
    return formatDateFn(date, {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
    });
};

const formatTime = (time) => {
    return formatTimeFn(time);
};
</script>

<template>
    <AppLayout>
        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="flex items-center gap-3 text-3xl font-bold">
                        <CalendarCheck class="h-8 w-8 text-primary" />
                        {{ t('ui.admin.appointments.title') }}
                    </h1>
                    <p class="mt-1 text-muted-foreground">{{ t('ui.admin.appointments.subtitle') }}</p>
                </div>
                <div class="flex gap-2">
                    <!-- Export Dropdown -->
                    <DropdownMenu>
                        <DropdownMenuTrigger as-child>
                            <Button variant="outline" size="lg">
                                <Download class="mr-2 h-5 w-5" />
                                {{ t('ui.admin.common.import_export.export_button') }}
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end">
                            <DropdownMenuItem @click="exportData('xlsx')">
                                <FileDown class="mr-2 h-4 w-4" />
                                {{ t('ui.admin.common.import_export.export_excel') }}
                            </DropdownMenuItem>
                            <DropdownMenuItem @click="exportData('csv')">
                                <FileDown class="mr-2 h-4 w-4" />
                                {{ t('ui.admin.common.import_export.export_csv') }}
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>

                    <!-- Import Button -->
                    <Button @click="showImportDialog = true" variant="outline" size="lg">
                        <Upload class="mr-2 h-5 w-5" />
                        {{ t('ui.admin.common.import_export.import_button') }}
                    </Button>

                    <!-- Create Button -->
                    <Button @click="router.visit(route('admin.appointments.create'))" size="lg">
                        <Plus class="mr-2 h-5 w-5" />
                        {{ t('ui.admin.appointments.create_appointment') }}
                    </Button>
                </div>
            </div>

            <!-- Filters -->
            <Card>
                <CardContent class="pt-6">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-5">
                        <div class="md:col-span-2">
                            <Label>{{ t('ui.admin.appointments.search_label') }}</Label>
                            <div class="relative">
                                <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                                <Input
                                    v-model="filterForm.search"
                                    :placeholder="t('ui.admin.appointments.search_placeholder')"
                                    class="border-gray-300 bg-white pl-10 text-gray-900 placeholder:text-gray-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                                />
                            </div>
                        </div>
                        <div>
                            <Label>{{ t('ui.admin.appointments.status') }}</Label>
                            <select v-model="filterForm.status" class="w-full rounded-md border px-3 py-2">
                                <option value="">{{ t('ui.admin.appointments.all_statuses') }}</option>
                                <option v-for="status in statusOptions" :key="status.value" :value="status.value">
                                    {{ status.label }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <Label>{{ t('ui.admin.appointments.filter_by_date_from') }}</Label>
                            <Input v-model="filterForm.from_date" type="date" />
                        </div>
                        <div>
                            <Label>{{ t('ui.admin.appointments.filter_by_date_to') }}</Label>
                            <Input v-model="filterForm.to_date" type="date" />
                        </div>
                    </div>
                    <div class="mt-4 flex gap-2">
                        <Button @click="applyFilters">
                            <Filter class="mr-2 h-4 w-4" />
                            {{ t('ui.admin.appointments.filter_button') }}
                        </Button>
                        <Button @click="resetFilters" variant="outline">{{ t('ui.admin.appointments.reset_button') }}</Button>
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
                                    <th class="px-4 py-3 text-left">{{ t('ui.admin.appointments.table_patient') }}</th>
                                    <th class="px-4 py-3 text-left">{{ t('ui.admin.appointments.table_type') }}</th>
                                    <th class="px-4 py-3 text-left">{{ t('ui.admin.appointments.table_date') }}</th>
                                    <th class="px-4 py-3 text-left">{{ t('ui.admin.appointments.table_time') }}</th>
                                    <th class="px-4 py-3 text-left">{{ t('ui.admin.appointments.table_doctor') }}</th>
                                    <th class="px-4 py-3 text-left">{{ t('ui.admin.appointments.table_status') }}</th>
                                    <th class="px-4 py-3 text-right">{{ t('ui.admin.appointments.table_actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="appointment in appointments.data" :key="appointment.id" class="border-t hover:bg-muted/50">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <User class="h-4 w-4 text-muted-foreground" />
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
                                            <Calendar class="h-4 w-4 text-muted-foreground" />
                                            {{ formatDate(appointment.appointment_date) }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <Clock class="h-4 w-4 text-muted-foreground" />
                                            {{ formatTime(appointment.time_slot?.start_time) }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">Dr. {{ appointment.time_slot?.doctor?.first_name }}</td>
                                    <td class="px-4 py-3">
                                        <Badge
                                            :class="getStatusConfig(appointment.status).color"
                                            @click="openStatusModal(appointment)"
                                            class="cursor-pointer hover:opacity-80"
                                        >
                                            <component :is="getStatusConfig(appointment.status).icon" class="mr-1 h-3 w-3" />
                                            {{ getStatusConfig(appointment.status).label }}
                                        </Badge>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="flex justify-end gap-2">
                                            <Button @click="viewAppointment(appointment)" size="sm" variant="outline">
                                                <Eye class="h-4 w-4" />
                                            </Button>
                                            <Button
                                                @click="router.visit(route('admin.appointments.edit', appointment.id))"
                                                size="sm"
                                                variant="outline"
                                            >
                                                <Edit class="h-4 w-4" />
                                            </Button>
                                            <Button @click="deleteAppointment(appointment.id)" size="sm" variant="destructive">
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
            <div v-if="appointments.data.length > 0" class="flex items-center justify-between">
                <div class="text-sm text-muted-foreground">
                    {{ t('ui.admin.appointments.showing_from_to', { from: appointments.from, to: appointments.to, total: appointments.total }) }}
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
                    <CalendarCheck class="mx-auto mb-4 h-16 w-16 text-muted-foreground" />
                    <h3 class="mb-2 text-lg font-semibold">{{ t('ui.admin.appointments.no_appointments_found') }}</h3>
                    <p class="mb-4 text-muted-foreground">{{ t('ui.admin.appointments.no_appointments_message') }}</p>
                    <Button @click="router.visit(route('admin.appointments.create'))">
                        <Plus class="mr-2 h-4 w-4" />
                        {{ t('ui.admin.appointments.create_appointment') }}
                    </Button>
                </CardContent>
            </Card>

            <!-- View Modal -->
            <Dialog v-model:open="showViewModal">
                <DialogScrollContentFullWidth class="max-w-2xl">
                    <DialogHeader>
                        <DialogTitle>{{ t('ui.admin.appointments.appointment_details') }}</DialogTitle>
                    </DialogHeader>
                    <div v-if="selectedAppointment" class="space-y-6">
                        <!-- Status Badge -->
                        <div class="flex items-center justify-between">
                            <Badge :class="getStatusConfig(selectedAppointment.status).color" class="px-4 py-2 text-lg">
                                <component :is="getStatusConfig(selectedAppointment.status).icon" class="mr-2 h-5 w-5" />
                                {{ getStatusConfig(selectedAppointment.status).label }}
                            </Badge>
                            <Badge v-if="selectedAppointment.is_first_visit" variant="secondary">{{ t('ui.admin.appointments.first_visit') }}</Badge>
                        </div>

                        <!-- Patient Info -->
                        <div class="space-y-2">
                            <h4 class="flex items-center gap-2 text-lg font-semibold">
                                <User class="h-5 w-5" />
                                {{ t('ui.admin.appointments.patient_label') }}
                            </h4>
                            <div class="space-y-1 pl-7">
                                <p class="font-medium">{{ selectedAppointment.patient?.first_name }} {{ selectedAppointment.patient?.last_name }}</p>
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
                                <Label class="text-muted-foreground">{{ t('ui.admin.appointments.date_label') }}</Label>
                                <p class="mt-1 flex items-center gap-2 font-medium">
                                    <Calendar class="h-4 w-4" />
                                    {{ formatDate(selectedAppointment.appointment_date) }}
                                </p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">{{ t('ui.admin.appointments.time_label') }}</Label>
                                <p class="mt-1 flex items-center gap-2 font-medium">
                                    <Clock class="h-4 w-4" />
                                    {{ formatTime(selectedAppointment.time_slot?.start_time) }} -
                                    {{ formatTime(selectedAppointment.time_slot?.end_time) }}
                                </p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">{{ t('ui.admin.appointments.appointment_type_label') }}</Label>
                                <p class="mt-1 font-medium">{{ selectedAppointment.appointment_type?.name }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">{{ t('ui.admin.appointments.doctor_label') }}</Label>
                                <p class="mt-1 font-medium">
                                    Dr. {{ selectedAppointment.time_slot?.doctor?.first_name }}
                                    {{ selectedAppointment.time_slot?.doctor?.last_name }}
                                </p>
                            </div>
                        </div>

                        <!-- Insurance -->
                        <div v-if="selectedAppointment.insurance">
                            <Label class="text-muted-foreground">{{ t('ui.admin.appointments.insurance_label') }}</Label>
                            <p class="mt-1 font-medium">{{ selectedAppointment.insurance?.name }}</p>
                        </div>

                        <!-- Note -->
                        <div v-if="selectedAppointment.note">
                            <Label class="text-muted-foreground">{{ t('ui.admin.appointments.note_label') }}</Label>
                            <p class="mt-2 rounded-md bg-muted p-3">{{ selectedAppointment.note }}</p>
                        </div>
                    </div>
                </DialogScrollContentFullWidth>
            </Dialog>

            <!-- Status Change Modal -->
            <Dialog v-model:open="showStatusModal">
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle>{{ t('ui.admin.appointments.change_status') }}</DialogTitle>
                        <DialogDescription>{{ t('ui.admin.appointments.update_status_description') }}</DialogDescription>
                    </DialogHeader>
                    <div class="space-y-4 py-4">
                        <div class="space-y-2">
                            <Label>{{ t('ui.admin.appointments.new_status_label') }}</Label>
                            <div class="grid grid-cols-2 gap-3">
                                <Button
                                    v-for="status in statusOptions"
                                    :key="status.value"
                                    @click="newStatus = status.value"
                                    :variant="newStatus === status.value ? 'default' : 'outline'"
                                    :class="newStatus === status.value ? status.color : ''"
                                    class="flex h-auto flex-col items-center gap-2 py-3"
                                >
                                    <component :is="status.icon" class="h-6 w-6" />
                                    <span class="text-sm">{{ status.label }}</span>
                                </Button>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2">
                        <Button @click="showStatusModal = false" variant="outline">{{ t('ui.admin.appointments.cancel_button') }}</Button>
                        <Button @click="updateStatus">{{ t('ui.admin.appointments.save_button') }}</Button>
                    </div>
                </DialogContent>
            </Dialog>

            <!-- Import Dialog -->
            <Dialog v-model:open="showImportDialog">
                <DialogContent class="sm:max-w-[500px]">
                    <DialogHeader>
                        <DialogTitle>{{ t('ui.admin.common.import_export.import_appointments_title') }}</DialogTitle>
                        <DialogDescription>{{ t('ui.admin.common.import_export.import_description_appointments') }}</DialogDescription>
                    </DialogHeader>

                    <div class="space-y-4 py-4">
                        <div class="space-y-2">
                            <Label for="import-file">{{ t('ui.admin.common.import_export.file_label') }}</Label>
                            <Input id="import-file" type="file" accept=".xlsx,.csv,.xls" @change="handleFileChange" class="cursor-pointer" />
                            <p class="text-sm text-muted-foreground">{{ t('ui.admin.common.import_export.file_formats') }}</p>
                        </div>

                        <div class="rounded-lg bg-blue-50 p-3 dark:bg-blue-950">
                            <p class="text-sm text-blue-900 dark:text-blue-100">
                                <strong>{{ t('ui.admin.common.import_export.template_section_title') }}</strong>
                                {{ t('ui.admin.common.import_export.template_section_description') }}
                            </p>
                            <Button @click="downloadTemplate" variant="outline" size="sm" class="mt-2">
                                <Download class="mr-2 h-3 w-3" />
                                {{ t('ui.admin.common.import_export.download_template') }}
                            </Button>
                        </div>

                        <div class="rounded-lg bg-orange-50 p-3 dark:bg-orange-950">
                            <div class="flex gap-2">
                                <AlertCircle class="h-5 w-5 text-orange-600" />
                                <div class="text-sm text-orange-900 dark:text-orange-100">
                                    <p class="font-medium">{{ t('ui.admin.common.import_export.warning_title') }}</p>
                                    <ul class="ml-4 mt-1 list-disc space-y-1">
                                        <li>{{ t('ui.admin.common.import_export.warning_duplicates') }}</li>
                                        <li>{{ t('ui.admin.common.import_export.warning_errors') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <DialogFooter>
                        <Button variant="outline" @click="showImportDialog = false">{{ t('ui.admin.common.import_export.cancel') }}</Button>
                        <Button @click="importData" :disabled="!importFile || isImporting">
                            <FileUp class="mr-2 h-4 w-4" />
                            {{
                                isImporting ? t('ui.admin.common.import_export.import_in_progress') : t('ui.admin.common.import_export.import_button')
                            }}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>
