<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { useI18n } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { Bed, Building2, Eye, Home, Plus, Search, TrendingUp, Users } from 'lucide-vue-next';
import { ref } from 'vue';

const { t: $t } = useI18n();

interface Hospitalization {
    id: number;
    patient: {
        id: number;
        user: {
            name: string;
        };
    };
    room: {
        room_number: string;
        department: {
            name: string;
        } | null;
    };
    admitting_doctor: {
        user: {
            name: string;
        };
    };
    attending_doctor: {
        user: {
            name: string;
        };
    };
    admission_datetime: string;
    expected_discharge_date: string | null;
    discharge_datetime: string | null;
    admission_reason: string;
    status: 'admitted' | 'in_care' | 'discharge_pending' | 'discharged' | 'transferred';
}

interface Props {
    hospitalizations: {
        data: Hospitalization[];
        current_page: number;
        last_page: number;
        total: number;
    };
    stats: {
        total_active: number;
        admissions_today: number;
        discharges_today: number;
        average_stay_days: number;
    };
    availableRooms: Array<{
        id: number;
        room_number: string;
        room_type: string;
    }>;
}

const props = defineProps<Props>();

const searchQuery = ref('');
const statusFilter = ref('');
const roomFilter = ref('');

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const formatDateOnly = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const getStatusColor = (status: string) => {
    const colors: Record<string, string> = {
        admitted: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
        in_care: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        discharge_pending: 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200',
        discharged: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        transferred: 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
    };
    return colors[status] || 'bg-gray-100 text-gray-800';
};

const getStatusLabel = (status: string) => {
    return $t(`enums.hospitalization_status.${status}`);
};

const calculateStayDuration = (admission: string, discharge: string | null) => {
    const start = new Date(admission);
    const end = discharge ? new Date(discharge) : new Date();
    const days = Math.floor((end.getTime() - start.getTime()) / (1000 * 60 * 60 * 24));
    return days;
};

const search = () => {
    router.get(
        route('admin.hospitalizations.index'),
        {
            search: searchQuery.value,
            status: statusFilter.value === 'all' ? '' : statusFilter.value,
            room_id: roomFilter.value === 'all' ? '' : roomFilter.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const createHospitalization = () => {
    router.visit(route('admin.hospitalizations.create'));
};

const viewHospitalization = (id: number) => {
    router.visit(route('admin.hospitalizations.show', id));
};

const viewRoomsDashboard = () => {
    router.visit(route('admin.hospitalizations.rooms.dashboard'));
};
</script>

<template>
    <Head :title="$t('ui.sidebar.hospitalizations')" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ $t('ui.sidebar.hospitalizations') }}</h1>
                    <p class="text-muted-foreground">{{ $t('ui.hospitalizations.subtitle') }}</p>
                </div>
                <div class="flex gap-2">
                    <Button @click="viewRoomsDashboard" variant="outline">
                        <Building2 class="mr-2 h-4 w-4" />
                        {{ $t('ui.hospitalizations.rooms_dashboard') }}
                    </Button>
                    <Button @click="createHospitalization">
                        <Plus class="mr-2 h-4 w-4" />
                        {{ $t('ui.hospitalizations.new_admission') }}
                    </Button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ $t('ui.hospitalizations.stats.active_hospitalizations') }}</CardTitle>
                        <Bed class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_active }}</div>
                        <p class="text-xs text-muted-foreground">{{ $t('ui.hospitalizations.stats.currently_hospitalized') }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ $t('ui.hospitalizations.stats.admissions_today') }}</CardTitle>
                        <Users class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.admissions_today }}</div>
                        <p class="text-xs text-muted-foreground">{{ $t('ui.hospitalizations.stats.new_admissions') }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ $t('ui.hospitalizations.stats.discharges_today') }}</CardTitle>
                        <Home class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.discharges_today }}</div>
                        <p class="text-xs text-muted-foreground">{{ $t('ui.hospitalizations.stats.patients_discharged') }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ $t('ui.hospitalizations.stats.average_stay') }}</CardTitle>
                        <TrendingUp class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.average_stay_days?.toFixed(1) || 0 }} {{ $t('ui.hospitalizations.days') }}</div>
                        <p class="text-xs text-muted-foreground">{{ $t('ui.hospitalizations.stats.average_stay_days') }}</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Filters & Search -->
            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <div>
                            <CardTitle>{{ $t('ui.hospitalizations.list') }}</CardTitle>
                            <CardDescription>{{ $t('ui.hospitalizations.all_admissions') }}</CardDescription>
                        </div>
                        <div class="flex items-center gap-2">
                            <Select v-model="statusFilter" @update:model-value="search">
                                <SelectTrigger class="w-[150px]">
                                    <SelectValue :placeholder="$t('ui.hospitalizations.filter_by_status')" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="all">{{ $t('ui.hospitalizations.all_statuses') }}</SelectItem>
                                    <SelectItem value="admitted">{{ $t('enums.hospitalization_status.admitted') }}</SelectItem>
                                    <SelectItem value="in_care">{{ $t('enums.hospitalization_status.in_care') }}</SelectItem>
                                    <SelectItem value="discharge_pending">{{ $t('enums.hospitalization_status.discharge_pending') }}</SelectItem>
                                    <SelectItem value="discharged">{{ $t('enums.hospitalization_status.discharged') }}</SelectItem>
                                    <SelectItem value="transferred">{{ $t('enums.hospitalization_status.transferred') }}</SelectItem>
                                </SelectContent>
                            </Select>

                            <Select v-model="roomFilter" @update:model-value="search">
                                <SelectTrigger class="w-[150px]">
                                    <SelectValue :placeholder="$t('ui.hospitalizations.filter_by_room')" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="all">{{ $t('ui.hospitalizations.all_rooms') }}</SelectItem>
                                    <SelectItem v-for="room in availableRooms" :key="room.id" :value="room.id.toString()">
                                        {{ room.room_number }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>

                            <div class="relative">
                                <Search class="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
                                <Input v-model="searchQuery" :placeholder="$t('ui.actions.search') + '...'" class="pl-8" @keyup.enter="search" />
                            </div>
                        </div>
                    </div>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>{{ $t('ui.labels.patient') }}</TableHead>
                                <TableHead>{{ $t('ui.hospitalizations.room') }}</TableHead>
                                <TableHead>{{ $t('ui.hospitalizations.department') }}</TableHead>
                                <TableHead>{{ $t('ui.hospitalizations.attending_doctor') }}</TableHead>
                                <TableHead>{{ $t('ui.hospitalizations.admission_date') }}</TableHead>
                                <TableHead>{{ $t('ui.hospitalizations.stay_duration') }}</TableHead>
                                <TableHead>{{ $t('ui.labels.status') }}</TableHead>
                                <TableHead class="text-right">{{ $t('ui.labels.actions') }}</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="hospitalization in hospitalizations.data" :key="hospitalization.id" class="hover:bg-muted/50">
                                <TableCell>
                                    <div class="font-medium">{{ hospitalization.patient.user.name }}</div>
                                    <div class="text-sm text-muted-foreground">{{ hospitalization.admission_reason }}</div>
                                </TableCell>
                                <TableCell>
                                    <div class="flex items-center gap-2">
                                        <Bed class="h-4 w-4 text-muted-foreground" />
                                        <span class="font-mono font-medium">{{ hospitalization.room.room_number }}</span>
                                    </div>
                                </TableCell>
                                <TableCell>
                                    {{ hospitalization.room.department?.name || 'N/A' }}
                                </TableCell>
                                <TableCell> Dr. {{ hospitalization.attending_doctor.user.name }} </TableCell>
                                <TableCell>
                                    <div class="text-sm">{{ formatDate(hospitalization.admission_datetime) }}</div>
                                    <div v-if="hospitalization.expected_discharge_date" class="text-xs text-muted-foreground">
                                        {{ $t('ui.hospitalizations.expected_discharge') }}:
                                        {{ formatDateOnly(hospitalization.expected_discharge_date) }}
                                    </div>
                                </TableCell>
                                <TableCell>
                                    <span class="font-medium">
                                        {{ calculateStayDuration(hospitalization.admission_datetime, hospitalization.discharge_datetime) }}
                                        {{ $t('ui.hospitalizations.days') }}
                                    </span>
                                </TableCell>
                                <TableCell>
                                    <Badge :class="getStatusColor(hospitalization.status)">
                                        {{ getStatusLabel(hospitalization.status) }}
                                    </Badge>
                                </TableCell>
                                <TableCell class="text-right">
                                    <Button @click="viewHospitalization(hospitalization.id)" variant="ghost" size="sm">
                                        <Eye class="h-4 w-4" />
                                    </Button>
                                </TableCell>
                            </TableRow>
                            <TableRow v-if="hospitalizations.data.length === 0">
                                <TableCell colspan="8" class="text-center text-muted-foreground">
                                    {{ $t('ui.hospitalizations.no_hospitalizations_found') }}
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>

                    <!-- Pagination -->
                    <div v-if="hospitalizations.last_page > 1" class="mt-4 flex items-center justify-between">
                        <div class="text-sm text-muted-foreground">
                            {{ $t('ui.pagination.page') }} {{ hospitalizations.current_page }} {{ $t('ui.pagination.of') }}
                            {{ hospitalizations.last_page }} ({{ hospitalizations.total }} {{ $t('ui.sidebar.hospitalizations').toLowerCase() }})
                        </div>
                        <div class="flex gap-2">
                            <Button
                                v-if="hospitalizations.current_page > 1"
                                @click="router.visit(route('admin.hospitalizations.index', { page: hospitalizations.current_page - 1 }))"
                                variant="outline"
                                size="sm"
                            >
                                {{ $t('ui.actions.previous') }}
                            </Button>
                            <Button
                                v-if="hospitalizations.current_page < hospitalizations.last_page"
                                @click="router.visit(route('admin.hospitalizations.index', { page: hospitalizations.current_page + 1 }))"
                                variant="outline"
                                size="sm"
                            >
                                {{ $t('ui.actions.next') }}
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
