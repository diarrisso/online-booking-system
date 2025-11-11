<script setup>
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useI18n } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { Calendar, CalendarDays, CheckCircle, Clock, Eye, FileText, Filter, XCircle } from 'lucide-vue-next';
import { ref } from 'vue';

const { t } = useI18n();

const props = defineProps({
    appointments: Object,
    filters: Object,
    statistics: Object,
});

const filterForm = ref({
    date: props.filters?.date || '',
    status: props.filters?.status || '',
    start_date: props.filters?.start_date || '',
    end_date: props.filters?.end_date || '',
});

// Apply filters
const applyFilters = () => {
    router.get(route('doctor.appointments.index'), filterForm.value, {
        preserveState: true,
    });
};

const resetFilters = () => {
    filterForm.value = {
        date: '',
        status: '',
        start_date: '',
        end_date: '',
    };
    router.get(route('doctor.appointments.index'));
};

const viewAppointment = (appointment) => {
    router.visit(route('doctor.appointments.show', appointment.id));
};

const formatDateTime = (date) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const formatDate = (date) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const getStatusBadgeVariant = (status) => {
    const variants = {
        confirmed: 'default',
        completed: 'default',
        cancelled: 'destructive',
        pending: 'secondary',
        no_show: 'destructive',
    };
    return variants[status] || 'outline';
};

const getStatusLabel = (status) => {
    return t(`ui.admin.appointments.status_${status}`);
};

const getInitials = (patient) => {
    if (!patient) return '?';
    return `${patient.first_name?.[0] || ''}${patient.last_name?.[0] || ''}`.toUpperCase();
};
</script>

<template>
    <AppLayout>
        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="flex items-center gap-3 text-3xl font-bold">
                        <Calendar class="h-8 w-8 text-primary" />
                        {{ $t('ui.admin.appointments.my_appointments') }}
                    </h1>
                    <p class="mt-1 text-muted-foreground">{{ t('ui.admin.appointments.subtitle') }}</p>
                </div>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-2 gap-4 md:grid-cols-5">
                <Card>
                    <CardContent class="pt-6 text-center">
                        <Calendar class="mx-auto mb-2 h-8 w-8 text-primary" />
                        <p class="text-2xl font-bold">{{ statistics.total }}</p>
                        <p class="text-xs text-muted-foreground">{{ t('ui.dashboard.total') }}</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="pt-6 text-center">
                        <CalendarDays class="mx-auto mb-2 h-8 w-8 text-blue-500" />
                        <p class="text-2xl font-bold">{{ statistics.today }}</p>
                        <p class="text-xs text-muted-foreground">{{ t('ui.dashboard.today') }}</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="pt-6 text-center">
                        <Clock class="mx-auto mb-2 h-8 w-8 text-orange-500" />
                        <p class="text-2xl font-bold">{{ statistics.upcoming }}</p>
                        <p class="text-xs text-muted-foreground">{{ t('ui.dashboard.upcoming') }}</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="pt-6 text-center">
                        <CheckCircle class="mx-auto mb-2 h-8 w-8 text-green-500" />
                        <p class="text-2xl font-bold">{{ statistics.completed }}</p>
                        <p class="text-xs text-muted-foreground">{{ t('ui.admin.appointments.completed') }}</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="pt-6 text-center">
                        <XCircle class="mx-auto mb-2 h-8 w-8 text-red-500" />
                        <p class="text-2xl font-bold">{{ statistics.cancelled }}</p>
                        <p class="text-xs text-muted-foreground">{{ t('ui.admin.appointments.status_cancelled') }}</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Filters -->
            <Card>
                <CardContent class="pt-6">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                        <div>
                            <Label>{{ t('ui.admin.appointments.appointment_date') }}</Label>
                            <Input v-model="filterForm.date" type="date" />
                        </div>
                        <div>
                            <Label>{{ t('ui.admin.appointments.status') }}</Label>
                            <select v-model="filterForm.status" class="w-full rounded-md border bg-white px-3 py-2 dark:bg-gray-800">
                                <option value="">{{ t('ui.admin.appointments.all_statuses') }}</option>
                                <option value="pending">{{ t('ui.admin.appointments.status_pending') }}</option>
                                <option value="confirmed">{{ t('ui.admin.appointments.status_confirmed') }}</option>
                                <option value="completed">{{ t('ui.admin.appointments.status_completed') }}</option>
                                <option value="cancelled">{{ t('ui.admin.appointments.status_cancelled') }}</option>
                                <option value="no_show">{{ t('ui.admin.hospitalizations.no_show') }}</option>
                            </select>
                        </div>
                        <div>
                            <Label>{{ t('ui.admin.appointments.filter_by_date_from') }}</Label>
                            <Input v-model="filterForm.start_date" type="date" />
                        </div>
                        <div>
                            <Label>{{ t('ui.admin.appointments.filter_by_date_to') }}</Label>
                            <Input v-model="filterForm.end_date" type="date" />
                        </div>
                    </div>
                    <div class="mt-4 flex gap-2">
                        <Button @click="applyFilters">
                            <Filter class="mr-2 h-4 w-4" />
                            {{ t('ui.actions.filter') }}
                        </Button>
                        <Button @click="resetFilters" variant="outline"> {{ t('ui.admin.common.reset') }} </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Appointments List -->
            <div class="space-y-4">
                <Card
                    v-for="appointment in appointments.data"
                    :key="appointment.id"
                    class="cursor-pointer transition-shadow hover:shadow-lg"
                    @click="viewAppointment(appointment)"
                >
                    <CardContent class="pt-6">
                        <div class="flex items-start justify-between">
                            <div class="flex flex-1 items-center gap-4">
                                <Avatar class="h-12 w-12">
                                    <AvatarImage :src="appointment.patient?.profile_photo_url" />
                                    <AvatarFallback>{{ getInitials(appointment.patient) }}</AvatarFallback>
                                </Avatar>
                                <div class="flex-1">
                                    <div class="mb-1 flex items-center gap-2">
                                        <p class="text-lg font-semibold">
                                            {{ appointment.patient?.first_name }} {{ appointment.patient?.last_name }}
                                        </p>
                                        <Badge :variant="getStatusBadgeVariant(appointment.status)">
                                            {{ getStatusLabel(appointment.status) }}
                                        </Badge>
                                    </div>
                                    <div class="grid grid-cols-1 gap-2 text-sm text-muted-foreground md:grid-cols-3">
                                        <div class="flex items-center gap-2">
                                            <Calendar class="h-4 w-4" />
                                            <span>{{ formatDateTime(appointment.appointment_date) }}</span>
                                        </div>
                                        <div v-if="appointment.appointment_type" class="flex items-center gap-2">
                                            <FileText class="h-4 w-4" />
                                            <span>{{ appointment.appointment_type.name }}</span>
                                        </div>
                                        <div v-if="appointment.time_slot" class="flex items-center gap-2">
                                            <Clock class="h-4 w-4" />
                                            <span>{{ appointment.time_slot.start_time }} - {{ appointment.time_slot.end_time }}</span>
                                        </div>
                                    </div>
                                    <p v-if="appointment.notes" class="mt-2 text-sm text-muted-foreground">
                                        {{ appointment.notes }}
                                    </p>
                                </div>
                            </div>
                            <Button @click.stop="viewAppointment(appointment)" variant="outline" size="sm">
                                <Eye class="mr-2 h-4 w-4" />
                                {{ t('ui.actions.view') }}
                            </Button>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Pagination -->
            <div v-if="appointments.data.length > 0" class="flex items-center justify-between">
                <div class="text-sm text-muted-foreground">
                    {{ t('ui.admin.appointments.showing_results') }} {{ appointments.from }} {{ t('ui.admin.common.to') }} {{ appointments.to }}
                    {{ t('ui.admin.common.of') }} {{ appointments.total }} {{ t('ui.nav.appointments').toLowerCase() }}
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
                    <Calendar class="mx-auto mb-4 h-16 w-16 text-muted-foreground" />
                    <h3 class="mb-2 text-lg font-semibold">{{ t('ui.admin.appointments.no_appointments_found') }}</h3>
                    <p class="text-muted-foreground">{{ t('ui.admin.appointments.no_appointments_message') }}</p>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
