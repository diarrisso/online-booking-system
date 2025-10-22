<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { onMounted, computed } from 'vue';
import { useI18n } from 'vue-i18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import LineChart from '@/components/charts/LineChart.vue';
import BarChart from '@/components/charts/BarChart.vue';
import DoughnutChart from '@/components/charts/DoughnutChart.vue';
import {
    Users,
    Calendar,
    FileText,
    DollarSign,
    Activity,
    AlertTriangle,
    Clock,
    TrendingUp,
    Package
} from 'lucide-vue-next';

const { t } = useI18n();

interface Stats {
    total_patients: number;
    new_patients_this_month: number;
    patients_trend: number;
    total_appointments: number;
    appointments_this_month: number;
    appointments_trend: number;
    attendance_rate: number;
    total_doctors: number;
    total_medical_records: number;
    total_prescriptions: number;
    prescriptions_this_month: number;
    total_revenue: number;
    revenue_this_month: number;
    revenue_trend: number;
    pending_payments: number;
    today_appointments: number;
    today_consultations: number;
    waiting_patients: number;
    low_stock_items: number;
    expired_items: number;
    overdue_invoices: number;
}

interface Props {
    stats: Stats;
    recentAppointments: any[];
    todayAppointments: any[];
    recentPatients: any[];
    waitingRoom: any[];
    recentAccessLogs?: any[];
    recentDocuments?: any[];
    appointmentsByDay: any[];
    revenueByMonth: any[];
    appointmentsByStatus?: Record<string, number>;
    topAppointmentTypes?: any[];
    lowStockItemsList?: any[];
}

const props = defineProps<Props>();

// Computed properties for undefined arrays
const flaggedAccess = computed(() => {
    return props.recentAccessLogs?.filter((log: any) => log.is_flagged) || [];
});

const lowStockItems = computed(() => {
    return props.lowStockItemsList || [];
});

// Trend indicator helper
const getTrendColor = (trend: number) => {
    if (trend > 0) return 'text-green-600 dark:text-green-400';
    if (trend < 0) return 'text-red-600 dark:text-red-400';
    return 'text-muted-foreground';
};

const getTrendIcon = (trend: number) => {
    if (trend > 0) return '↗';
    if (trend < 0) return '↘';
    return '→';
};

// Prepare chart data
const appointmentChartData = computed(() => {
    const labels = props.appointmentsByDay?.map((item: any) => {
        const date = new Date(item.date);
        return date.toLocaleDateString('fr-FR', { month: 'short', day: 'numeric' });
    }) || [];

    const data = props.appointmentsByDay?.map((item: any) => item.count) || [];

    return { labels, data };
});

const revenueChartData = computed(() => {
    const labels = props.revenueByMonth?.map((item: any) => {
        if (!item.month) return '';
        const [year, month] = item.month.split('-');
        return new Date(parseInt(year), parseInt(month) - 1).toLocaleDateString('fr-FR', { month: 'short', year: 'numeric' });
    }).filter(label => label !== '') || [];

    const revenue = props.revenueByMonth?.map((item: any) => parseFloat(item.revenue) || 0) || [];
    const pending = props.revenueByMonth?.map((item: any) => parseFloat(item.pending) || 0) || [];

    return { labels, revenue, pending };
});

const statusChartData = computed(() => {
    if (!props.appointmentsByStatus) {
        return { labels: [], data: [] };
    }

    const labels = Object.keys(props.appointmentsByStatus).map(key =>
        t(`ui.appointment_status.${key}`)
    );
    const data = Object.values(props.appointmentsByStatus);

    return { labels, data };
});

onMounted(() => {
    console.log('Dashboard mounted');
});

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR'
    }).format(amount);
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>

<template>
    <Head :title="t('ui.dashboard.title')" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-4 sm:gap-6 p-4 sm:p-6">
            <!-- Header -->
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">{{ t('ui.dashboard.title') }}</h1>
                <p class="text-sm sm:text-base text-muted-foreground">{{ t('ui.dashboard.subtitle') }}</p>
            </div>

            <!-- Key Statistics -->
            <div class="grid gap-3 sm:gap-4 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Patients -->
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-xs sm:text-sm font-medium">{{ t('ui.dashboard.total_patients') }}</CardTitle>
                        <Users class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-xl sm:text-2xl font-bold">{{ stats.total_patients }}</div>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2">
                            <p class="text-xs text-muted-foreground">
                                +{{ stats.new_patients_this_month }} {{ t('ui.dashboard.this_month') }}
                            </p>
                            <span v-if="stats.patients_trend !== 0" :class="['text-xs font-semibold', getTrendColor(stats.patients_trend)]">
                                {{ getTrendIcon(stats.patients_trend) }} {{ Math.abs(stats.patients_trend) }}%
                            </span>
                        </div>
                    </CardContent>
                </Card>

                <!-- Appointments This Month -->
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-xs sm:text-sm font-medium">{{ t('ui.dashboard.appointments_this_month') }}</CardTitle>
                        <Calendar class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-xl sm:text-2xl font-bold">{{ stats.appointments_this_month }}</div>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2">
                            <p class="text-xs text-muted-foreground">
                                {{ stats.attendance_rate }}% {{ t('ui.dashboard.attendance_rate') }}
                            </p>
                            <span v-if="stats.appointments_trend !== 0" :class="['text-xs font-semibold', getTrendColor(stats.appointments_trend)]">
                                {{ getTrendIcon(stats.appointments_trend) }} {{ Math.abs(stats.appointments_trend) }}%
                            </span>
                        </div>
                    </CardContent>
                </Card>

                <!-- Revenue This Month -->
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-xs sm:text-sm font-medium">{{ t('ui.dashboard.revenue_this_month') }}</CardTitle>
                        <DollarSign class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-xl sm:text-2xl font-bold">{{ formatCurrency(stats.revenue_this_month) }}</div>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2">
                            <p class="text-xs text-muted-foreground">
                                {{ formatCurrency(stats.pending_payments) }} {{ t('ui.dashboard.pending') }}
                            </p>
                            <span v-if="stats.revenue_trend !== 0" :class="['text-xs font-semibold', getTrendColor(stats.revenue_trend)]">
                                {{ getTrendIcon(stats.revenue_trend) }} {{ Math.abs(stats.revenue_trend) }}%
                            </span>
                        </div>
                    </CardContent>
                </Card>

                <!-- Waiting Room -->
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-xs sm:text-sm font-medium">{{ t('ui.dashboard.waiting_room') }}</CardTitle>
                        <Clock class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-xl sm:text-2xl font-bold">{{ stats.waiting_patients }}</div>
                        <p class="text-xs text-muted-foreground">
                            {{ stats.today_appointments }} {{ t('ui.dashboard.appointments_today') }}
                        </p>
                    </CardContent>
                </Card>
            </div>

            <!-- Alerts -->
            <div v-if="stats.low_stock_items > 0 || stats.expired_items > 0 || stats.overdue_invoices > 0 || flaggedAccess.length > 0" class="grid gap-3 sm:gap-4 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Low Stock Alert -->
                <Card v-if="stats.low_stock_items > 0" class="border-amber-500 dark:border-amber-600">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.dashboard.low_stock') }}</CardTitle>
                        <Package class="h-4 w-4 text-amber-500 dark:text-amber-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-amber-600 dark:text-amber-400">{{ stats.low_stock_items }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('ui.dashboard.items_to_reorder') }}</p>
                    </CardContent>
                </Card>

                <!-- Expired Items Alert -->
                <Card v-if="stats.expired_items > 0" class="border-red-500 dark:border-red-600">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.dashboard.expired_items') }}</CardTitle>
                        <AlertTriangle class="h-4 w-4 text-red-500 dark:text-red-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-red-600 dark:text-red-400">{{ stats.expired_items }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('ui.dashboard.items_to_remove') }}</p>
                    </CardContent>
                </Card>

                <!-- Overdue Invoices Alert -->
                <Card v-if="stats.overdue_invoices > 0" class="border-orange-500 dark:border-orange-600">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.dashboard.overdue_invoices') }}</CardTitle>
                        <DollarSign class="h-4 w-4 text-orange-500 dark:text-orange-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-orange-600 dark:text-orange-400">{{ stats.overdue_invoices }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('ui.dashboard.unpaid_invoices') }}</p>
                    </CardContent>
                </Card>

                <!-- Security Alert -->
                <Card v-if="flaggedAccess.length > 0" class="border-red-500 dark:border-red-600">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.dashboard.suspicious_access') }}</CardTitle>
                        <AlertTriangle class="h-4 w-4 text-red-500 dark:text-red-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-red-600 dark:text-red-400">{{ flaggedAccess.length }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('ui.dashboard.flagged_access') }}</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Charts Section -->
            <div class="grid gap-3 sm:gap-4 grid-cols-1 lg:grid-cols-2">
                <!-- Appointments by Day Chart -->
                <Card>
                    <CardHeader>
                        <CardTitle>{{ t('ui.dashboard.appointments_last_30_days') }}</CardTitle>
                        <CardDescription>{{ t('ui.dashboard.appointment_evolution') }}</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <LineChart
                            v-if="appointmentChartData.labels.length > 0"
                            :labels="appointmentChartData.labels"
                            :datasets="[
                                {
                                    label: t('ui.sidebar.appointments'),
                                    data: appointmentChartData.data,
                                    borderColor: 'rgb(59, 130, 246)',
                                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                }
                            ]"
                            :height="300"
                        />
                        <div v-else class="flex h-[300px] items-center justify-center text-muted-foreground">
                            {{ t('ui.dashboard.no_data_available') }}
                        </div>
                    </CardContent>
                </Card>

                <!-- Revenue by Month Chart -->
                <Card>
                    <CardHeader>
                        <CardTitle>{{ t('ui.dashboard.revenue_last_12_months') }}</CardTitle>
                        <CardDescription>{{ t('ui.dashboard.revenue_and_pending') }}</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <BarChart
                            v-if="revenueChartData.labels.length > 0"
                            :labels="revenueChartData.labels"
                            :datasets="[
                                {
                                    label: t('ui.sidebar.payments'),
                                    data: revenueChartData.revenue,
                                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                                },
                                {
                                    label: t('ui.dashboard.pending_payments'),
                                    data: revenueChartData.pending,
                                    backgroundColor: 'rgba(245, 158, 11, 0.8)',
                                }
                            ]"
                            :height="300"
                        />
                        <div v-else class="flex h-[300px] items-center justify-center text-muted-foreground">
                            {{ t('ui.dashboard.no_data_available') }}
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Status Distribution Chart -->
            <div class="grid gap-3 sm:gap-4 grid-cols-1 lg:grid-cols-3">
                <Card class="lg:col-span-1">
                    <CardHeader>
                        <CardTitle class="text-base sm:text-lg">{{ t('ui.dashboard.appointments_distribution') }}</CardTitle>
                        <CardDescription class="text-xs sm:text-sm">{{ t('ui.dashboard.by_status') }}</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <DoughnutChart
                            v-if="statusChartData.labels.length > 0"
                            :labels="statusChartData.labels"
                            :data="statusChartData.data"
                            :height="250"
                        />
                        <div v-else class="flex h-[250px] items-center justify-center text-sm text-muted-foreground">
                            {{ t('ui.dashboard.no_data_available') }}
                        </div>
                    </CardContent>
                </Card>

                <!-- Recent Activity Summary -->
                <Card class="lg:col-span-2">
                    <CardHeader>
                        <CardTitle>{{ t('ui.dashboard.recent_activity') }}</CardTitle>
                        <CardDescription>{{ t('ui.dashboard.latest_actions') }}</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between border-b pb-2">
                                <div class="flex items-center gap-2">
                                    <Calendar class="h-4 w-4 text-blue-500 dark:text-blue-400" />
                                    <span class="text-sm font-medium">{{ t('ui.dashboard.appointments_today') }}</span>
                                </div>
                                <span class="text-sm font-bold">{{ stats.today_appointments }}</span>
                            </div>
                            <div class="flex items-center justify-between border-b pb-2">
                                <div class="flex items-center gap-2">
                                    <FileText class="h-4 w-4 text-green-500 dark:text-green-400" />
                                    <span class="text-sm font-medium">{{ t('ui.dashboard.medical_records') }}</span>
                                </div>
                                <span class="text-sm font-bold">{{ stats.total_medical_records }}</span>
                            </div>
                            <div class="flex items-center justify-between border-b pb-2">
                                <div class="flex items-center gap-2">
                                    <FileText class="h-4 w-4 text-purple-500 dark:text-purple-400" />
                                    <span class="text-sm font-medium">{{ t('ui.dashboard.prescriptions_this_month') }}</span>
                                </div>
                                <span class="text-sm font-bold">{{ stats.prescriptions_this_month }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <DollarSign class="h-4 w-4 text-amber-500 dark:text-amber-400" />
                                    <span class="text-sm font-medium">{{ t('ui.dashboard.pending_payments') }}</span>
                                </div>
                                <span class="text-sm font-bold text-amber-600 dark:text-amber-400">{{ formatCurrency(stats.pending_payments) }}</span>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Main Content Grid -->
            <div class="grid gap-3 sm:gap-4 grid-cols-1 lg:grid-cols-7">
                <!-- Today's Appointments -->
                <Card class="lg:col-span-4">
                    <CardHeader>
                        <CardTitle>{{ t('ui.dashboard.todays_appointments') }}</CardTitle>
                        <CardDescription>
                            {{ todayAppointments.length }} {{ t('ui.dashboard.scheduled_appointments') }}
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-3 sm:space-y-4">
                            <div
                                v-for="appointment in todayAppointments.slice(0, 5)"
                                :key="appointment.id"
                                class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b pb-3 last:border-0"
                            >
                                <div class="space-y-1">
                                    <p class="text-sm font-medium leading-none">
                                        {{ appointment.patient?.user?.name }}
                                    </p>
                                    <p class="text-xs sm:text-sm text-muted-foreground">
                                        {{ appointment.appointmentType?.name }} - {{ formatDate(appointment.appointment_date) }}
                                    </p>
                                </div>
                                <div class="font-medium">
                                    <span
                                        :class="{
                                            'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 text-xs px-2 py-1 rounded': appointment.status === 'bestätigt' || appointment.status === 'confirmed',
                                            'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200 text-xs px-2 py-1 rounded': appointment.status === 'ausstehend' || appointment.status === 'pending',
                                            'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 text-xs px-2 py-1 rounded': appointment.status === 'abgeschlossen' || appointment.status === 'completed',
                                        }"
                                    >
                                        {{ t(`ui.appointment_status.${appointment.status}`) }}
                                    </span>
                                </div>
                            </div>
                            <div v-if="todayAppointments.length === 0" class="text-center text-sm text-muted-foreground py-8">
                                {{ t('ui.dashboard.no_appointments_today') }}
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Waiting Room -->
                <Card class="lg:col-span-3">
                    <CardHeader>
                        <CardTitle>{{ t('ui.dashboard.virtual_waiting_room') }}</CardTitle>
                        <CardDescription>
                            {{ t('ui.dashboard.currently_waiting') }}
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-4">
                            <div
                                v-for="waiting in waitingRoom"
                                :key="waiting.id"
                                class="flex items-center justify-between border-b pb-3 last:border-0"
                            >
                                <div class="space-y-1">
                                    <p class="text-sm font-medium leading-none">
                                        {{ waiting.appointment?.patient?.user?.name }}
                                    </p>
                                    <p class="text-sm text-muted-foreground">
                                        {{ t('ui.dashboard.position') }}: {{ waiting.queue_position }} - {{ waiting.estimated_wait_minutes }}min
                                    </p>
                                </div>
                                <div class="ml-auto">
                                    <span
                                        :class="{
                                            'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 text-xs px-2 py-1 rounded': waiting.status === 'checked_in',
                                            'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200 text-xs px-2 py-1 rounded': waiting.status === 'waiting',
                                        }"
                                    >
                                        {{ t(`ui.waiting_status.${waiting.status}`) }}
                                    </span>
                                </div>
                            </div>
                            <div v-if="waitingRoom.length === 0" class="text-center text-sm text-muted-foreground py-8">
                                {{ t('ui.dashboard.no_waiting_patients') }}
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Recent Activity & Inventory -->
            <div class="grid gap-3 sm:gap-4 grid-cols-1 lg:grid-cols-2">
                <!-- Recent Patients -->
                <Card>
                    <CardHeader>
                        <CardTitle>{{ t('ui.dashboard.new_patients') }}</CardTitle>
                        <CardDescription>
                            {{ t('ui.dashboard.recently_registered') }}
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-4">
                            <div
                                v-for="patient in recentPatients"
                                :key="patient.id"
                                class="flex items-center justify-between border-b pb-3 last:border-0"
                            >
                                <div class="space-y-1">
                                    <p class="text-sm font-medium leading-none">
                                        {{ patient.user?.name }}
                                    </p>
                                    <p class="text-sm text-muted-foreground">
                                        {{ t('ui.dashboard.registered_on') }} {{ formatDate(patient.created_at) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Top Appointment Types -->
                <Card>
                    <CardHeader>
                        <CardTitle>{{ t('ui.dashboard.top_appointment_types') }}</CardTitle>
                        <CardDescription>
                            {{ t('ui.dashboard.most_booked_this_month') }}
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-4">
                            <div
                                v-for="(type, index) in topAppointmentTypes?.slice(0, 5)"
                                :key="type.appointment_type_id"
                                class="flex items-center justify-between border-b pb-3 last:border-0"
                            >
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary/10 text-sm font-bold text-primary">
                                        {{ index + 1 }}
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-sm font-medium leading-none">
                                            {{ type.appointment_type?.name || t('ui.dashboard.unknown_type') }}
                                        </p>
                                        <p class="text-xs text-muted-foreground">
                                            {{ type.appointment_type?.duration }} min
                                        </p>
                                    </div>
                                </div>
                                <div class="ml-auto">
                                    <span class="text-sm font-bold text-primary">
                                        {{ type.count }}
                                    </span>
                                </div>
                            </div>
                            <div v-if="!topAppointmentTypes || topAppointmentTypes.length === 0" class="text-center text-sm text-muted-foreground py-8">
                                {{ t('ui.dashboard.no_data_available') }}
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Low Stock Items (Full Width if items exist) -->
            <Card v-if="lowStockItems.length > 0">
                <CardHeader>
                    <CardTitle>{{ t('ui.dashboard.low_stock_items') }}</CardTitle>
                    <CardDescription>
                        {{ t('ui.dashboard.needs_restock') }}
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="grid gap-3 sm:gap-4 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
                        <div
                            v-for="item in lowStockItems.slice(0, 6)"
                            :key="item.id"
                            class="flex items-center justify-between border rounded-lg p-3"
                        >
                            <div class="space-y-1">
                                <p class="text-sm font-medium leading-none">
                                    {{ item.name }}
                                </p>
                                <p class="text-xs text-muted-foreground">
                                    {{ item.category }}
                                </p>
                            </div>
                            <div class="ml-auto">
                                <span class="text-xs sm:text-sm font-bold" :class="item.quantity === 0 ? 'text-red-600 dark:text-red-400' : 'text-amber-600 dark:text-amber-400'">
                                    {{ item.quantity }} / {{ item.minimum_stock }}
                                </span>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
