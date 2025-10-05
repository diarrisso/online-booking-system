<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { onMounted, computed } from 'vue';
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

interface Stats {
    total_patients: number;
    new_patients_this_month: number;
    total_appointments: number;
    total_doctors: number;
    total_medical_records: number;
    total_prescriptions: number;
    prescriptions_this_month: number;
    total_revenue: number;
    revenue_this_month: number;
    pending_payments: number;
    today_appointments: number;
    today_consultations: number;
    waiting_patients: number;
    low_stock_items: number;
    expired_items: number;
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
}

const props = defineProps<Props>();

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
        const [year, month] = item.month.split('-');
        return new Date(parseInt(year), parseInt(month) - 1).toLocaleDateString('fr-FR', { month: 'short', year: 'numeric' });
    }) || [];

    const revenue = props.revenueByMonth?.map((item: any) => parseFloat(item.revenue) || 0) || [];
    const pending = props.revenueByMonth?.map((item: any) => parseFloat(item.pending) || 0) || [];

    return { labels, revenue, pending };
});

const statusChartData = computed(() => {
    if (!props.appointmentsByStatus) {
        return { labels: [], data: [] };
    }

    const statusLabels: Record<string, string> = {
        'pending': 'En attente',
        'confirmed': 'Confirmés',
        'completed': 'Terminés',
        'cancelled': 'Annulés',
        'no_show': 'Absents',
    };

    const labels = Object.keys(props.appointmentsByStatus).map(key => statusLabels[key] || key);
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
    <Head title="Dashboard Médical" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Dashboard Médical</h1>
                <p class="text-muted-foreground">Vue d'ensemble de votre cabinet médical</p>
            </div>

            <!-- Key Statistics -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <!-- Patients -->
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Patients</CardTitle>
                        <Users class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_patients }}</div>
                        <p class="text-xs text-muted-foreground">
                            +{{ stats.new_patients_this_month }} ce mois
                        </p>
                    </CardContent>
                </Card>

                <!-- Appointments Today -->
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Rendez-vous Aujourd'hui</CardTitle>
                        <Calendar class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.today_appointments }}</div>
                        <p class="text-xs text-muted-foreground">
                            {{ stats.today_consultations }} consultations effectuées
                        </p>
                    </CardContent>
                </Card>

                <!-- Revenue This Month -->
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Chiffre d'Affaires (Mois)</CardTitle>
                        <DollarSign class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatCurrency(stats.revenue_this_month) }}</div>
                        <p class="text-xs text-muted-foreground">
                            {{ formatCurrency(stats.pending_payments) }} en attente
                        </p>
                    </CardContent>
                </Card>

                <!-- Waiting Room -->
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Salle d'Attente</CardTitle>
                        <Clock class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.waiting_patients }}</div>
                        <p class="text-xs text-muted-foreground">
                            Patients en attente
                        </p>
                    </CardContent>
                </Card>
            </div>

            <!-- Alerts -->
            <div v-if="stats.low_stock_items > 0 || stats.expired_items > 0 || flaggedAccess.length > 0" class="grid gap-4 md:grid-cols-3">
                <!-- Low Stock Alert -->
                <Card v-if="stats.low_stock_items > 0" class="border-amber-500">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Stock Faible</CardTitle>
                        <Package class="h-4 w-4 text-amber-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-amber-600">{{ stats.low_stock_items }}</div>
                        <p class="text-xs text-muted-foreground">Articles à réapprovisionner</p>
                    </CardContent>
                </Card>

                <!-- Expired Items Alert -->
                <Card v-if="stats.expired_items > 0" class="border-red-500">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Articles Expirés</CardTitle>
                        <AlertTriangle class="h-4 w-4 text-red-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-red-600">{{ stats.expired_items }}</div>
                        <p class="text-xs text-muted-foreground">Articles à retirer</p>
                    </CardContent>
                </Card>

                <!-- Security Alert -->
                <Card v-if="flaggedAccess.length > 0" class="border-red-500">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Accès Suspects</CardTitle>
                        <AlertTriangle class="h-4 w-4 text-red-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-red-600">{{ flaggedAccess.length }}</div>
                        <p class="text-xs text-muted-foreground">Accès signalés</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Charts Section -->
            <div class="grid gap-4 md:grid-cols-2">
                <!-- Appointments by Day Chart -->
                <Card>
                    <CardHeader>
                        <CardTitle>Rendez-vous (30 derniers jours)</CardTitle>
                        <CardDescription>Évolution des rendez-vous par jour</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <LineChart
                            v-if="appointmentChartData.labels.length > 0"
                            :labels="appointmentChartData.labels"
                            :datasets="[
                                {
                                    label: 'Rendez-vous',
                                    data: appointmentChartData.data,
                                    borderColor: 'rgb(59, 130, 246)',
                                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                }
                            ]"
                            :height="300"
                        />
                        <div v-else class="flex h-[300px] items-center justify-center text-muted-foreground">
                            Aucune donnée disponible
                        </div>
                    </CardContent>
                </Card>

                <!-- Revenue by Month Chart -->
                <Card>
                    <CardHeader>
                        <CardTitle>Chiffre d'affaires (12 derniers mois)</CardTitle>
                        <CardDescription>Revenus et paiements en attente</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <BarChart
                            v-if="revenueChartData.labels.length > 0"
                            :labels="revenueChartData.labels"
                            :datasets="[
                                {
                                    label: 'Revenus',
                                    data: revenueChartData.revenue,
                                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                                },
                                {
                                    label: 'En attente',
                                    data: revenueChartData.pending,
                                    backgroundColor: 'rgba(245, 158, 11, 0.8)',
                                }
                            ]"
                            :height="300"
                        />
                        <div v-else class="flex h-[300px] items-center justify-center text-muted-foreground">
                            Aucune donnée disponible
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Status Distribution Chart -->
            <div class="grid gap-4 md:grid-cols-3">
                <Card class="md:col-span-1">
                    <CardHeader>
                        <CardTitle>Répartition des RDV</CardTitle>
                        <CardDescription>Par statut</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <DoughnutChart
                            v-if="statusChartData.labels.length > 0"
                            :labels="statusChartData.labels"
                            :data="statusChartData.data"
                            :height="250"
                        />
                        <div v-else class="flex h-[250px] items-center justify-center text-muted-foreground">
                            Aucune donnée disponible
                        </div>
                    </CardContent>
                </Card>

                <!-- Recent Activity Summary -->
                <Card class="md:col-span-2">
                    <CardHeader>
                        <CardTitle>Activité récente</CardTitle>
                        <CardDescription>Dernières actions dans le système</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between border-b pb-2">
                                <div class="flex items-center gap-2">
                                    <Calendar class="h-4 w-4 text-blue-500" />
                                    <span class="text-sm font-medium">RDV aujourd'hui</span>
                                </div>
                                <span class="text-sm font-bold">{{ stats.today_appointments }}</span>
                            </div>
                            <div class="flex items-center justify-between border-b pb-2">
                                <div class="flex items-center gap-2">
                                    <FileText class="h-4 w-4 text-green-500" />
                                    <span class="text-sm font-medium">Dossiers médicaux</span>
                                </div>
                                <span class="text-sm font-bold">{{ stats.total_medical_records }}</span>
                            </div>
                            <div class="flex items-center justify-between border-b pb-2">
                                <div class="flex items-center gap-2">
                                    <FileText class="h-4 w-4 text-purple-500" />
                                    <span class="text-sm font-medium">Ordonnances ce mois</span>
                                </div>
                                <span class="text-sm font-bold">{{ stats.prescriptions_this_month }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <DollarSign class="h-4 w-4 text-amber-500" />
                                    <span class="text-sm font-medium">Paiements en attente</span>
                                </div>
                                <span class="text-sm font-bold text-amber-600">{{ formatCurrency(stats.pending_payments) }}</span>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Main Content Grid -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-7">
                <!-- Today's Appointments -->
                <Card class="col-span-4">
                    <CardHeader>
                        <CardTitle>Rendez-vous d'Aujourd'hui</CardTitle>
                        <CardDescription>
                            {{ todayAppointments.length }} rendez-vous programmés
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-4">
                            <div
                                v-for="appointment in todayAppointments.slice(0, 5)"
                                :key="appointment.id"
                                class="flex items-center justify-between border-b pb-3 last:border-0"
                            >
                                <div class="space-y-1">
                                    <p class="text-sm font-medium leading-none">
                                        {{ appointment.patient?.user?.name }}
                                    </p>
                                    <p class="text-sm text-muted-foreground">
                                        {{ appointment.appointmentType?.name }} - {{ formatDate(appointment.appointment_date) }}
                                    </p>
                                </div>
                                <div class="ml-auto font-medium">
                                    <span
                                        :class="{
                                            'bg-green-100 text-green-800 text-xs px-2 py-1 rounded': appointment.status === 'bestätigt',
                                            'bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded': appointment.status === 'ausstehend',
                                            'bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded': appointment.status === 'abgeschlossen',
                                        }"
                                    >
                                        {{ appointment.status }}
                                    </span>
                                </div>
                            </div>
                            <div v-if="todayAppointments.length === 0" class="text-center text-sm text-muted-foreground py-8">
                                Aucun rendez-vous aujourd'hui
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Waiting Room -->
                <Card class="col-span-3">
                    <CardHeader>
                        <CardTitle>Salle d'Attente Virtuelle</CardTitle>
                        <CardDescription>
                            Patients actuellement en attente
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
                                        Position: {{ waiting.queue_position }} - {{ waiting.estimated_wait_minutes }}min
                                    </p>
                                </div>
                                <div class="ml-auto">
                                    <span
                                        :class="{
                                            'bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded': waiting.status === 'checked_in',
                                            'bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded': waiting.status === 'waiting',
                                        }"
                                    >
                                        {{ waiting.status }}
                                    </span>
                                </div>
                            </div>
                            <div v-if="waitingRoom.length === 0" class="text-center text-sm text-muted-foreground py-8">
                                Aucun patient en attente
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Recent Activity & Inventory -->
            <div class="grid gap-4 md:grid-cols-2">
                <!-- Recent Patients -->
                <Card>
                    <CardHeader>
                        <CardTitle>Nouveaux Patients</CardTitle>
                        <CardDescription>
                            Derniers patients enregistrés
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
                                        Inscrit le {{ formatDate(patient.created_at) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Low Stock Items -->
                <Card v-if="lowStockItems.length > 0">
                    <CardHeader>
                        <CardTitle>Stock Faible</CardTitle>
                        <CardDescription>
                            Articles nécessitant un réapprovisionnement
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-4">
                            <div
                                v-for="item in lowStockItems.slice(0, 5)"
                                :key="item.id"
                                class="flex items-center justify-between border-b pb-3 last:border-0"
                            >
                                <div class="space-y-1">
                                    <p class="text-sm font-medium leading-none">
                                        {{ item.name }}
                                    </p>
                                    <p class="text-sm text-muted-foreground">
                                        {{ item.category }}
                                    </p>
                                </div>
                                <div class="ml-auto">
                                    <span class="text-sm font-medium text-amber-600">
                                        {{ item.quantity }} / {{ item.min_quantity }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
