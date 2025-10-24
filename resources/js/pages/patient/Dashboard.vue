<script setup lang="ts">
import ConsultationTimeline from '@/components/patient/ConsultationTimeline.vue';
import HealthChart from '@/components/patient/HealthChart.vue';
import HealthMetricsCard from '@/components/patient/HealthMetricsCard.vue';
import MedicationAlerts from '@/components/patient/MedicationAlerts.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import PatientLayout from '@/layouts/patient/PatientLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { Activity, Calendar, ChevronRight, FileText, Heart, MessageSquare, Pill, User, Weight } from 'lucide-vue-next';
import { computed } from 'vue';

interface HealthMetrics {
    weight: Array<{ date: string; value: number }>;
    bloodPressure: Array<{ date: string; systolic: number; diastolic: number }>;
    medications: Array<{
        id: number;
        name: string;
        dosage: string;
        dueDate: string;
        dueTime?: string;
        taken: boolean;
        type: 'medication' | 'prescription_refill' | 'vaccination' | 'lab_result';
        priority: 'high' | 'medium' | 'low';
        notes?: string;
    }>;
}

interface Consultation {
    id: number;
    date: string;
    doctor: string;
    doctorSpecialization?: string;
    reason: string;
    type: 'routine' | 'emergency' | 'follow-up';
    notes?: string;
    appointmentId?: number;
}

interface Props {
    healthMetrics: HealthMetrics;
    consultations: Consultation[];
    upcomingAppointments: Array<{
        id: number;
        date: string;
        time: string;
        doctor: string;
        type: string;
        status: string;
    }>;
    unreadMessages: number;
    lastCheckup?: string;
    primaryDoctor?: {
        name: string;
        specialization: string;
        phone: string;
    };
}

const props = defineProps<Props>();

// Weight chart data
const weightChartData = computed(() => {
    const labels = props.healthMetrics.weight.map((w) => {
        const date = new Date(w.date);
        return date.toLocaleDateString('fr-FR', { month: 'short', day: 'numeric' });
    });

    return {
        labels,
        datasets: [
            {
                label: 'Poids (kg)',
                data: props.healthMetrics.weight.map((w) => w.value),
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                fill: true,
            },
        ],
    };
});

// Blood pressure chart data
const bloodPressureChartData = computed(() => {
    const labels = props.healthMetrics.bloodPressure.map((bp) => {
        const date = new Date(bp.date);
        return date.toLocaleDateString('fr-FR', { month: 'short', day: 'numeric' });
    });

    return {
        labels,
        datasets: [
            {
                label: 'Systolique (mmHg)',
                data: props.healthMetrics.bloodPressure.map((bp) => bp.systolic),
                borderColor: 'rgb(239, 68, 68)',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                fill: false,
            },
            {
                label: 'Diastolique (mmHg)',
                data: props.healthMetrics.bloodPressure.map((bp) => bp.diastolic),
                borderColor: 'rgb(16, 185, 129)',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                fill: false,
            },
        ],
    };
});

// Latest weight
const latestWeight = computed(() => {
    if (props.healthMetrics.weight.length === 0) return null;
    const latest = props.healthMetrics.weight[props.healthMetrics.weight.length - 1];
    return latest.value;
});

// Weight trend
const weightTrend = computed(() => {
    if (props.healthMetrics.weight.length < 2) return 0;
    const latest = props.healthMetrics.weight[props.healthMetrics.weight.length - 1];
    const previous = props.healthMetrics.weight[props.healthMetrics.weight.length - 2];
    const diff = latest.value - previous.value;
    const percent = (diff / previous.value) * 100;
    return Math.round(percent * 10) / 10;
});

// Latest blood pressure
const latestBloodPressure = computed(() => {
    if (props.healthMetrics.bloodPressure.length === 0) return null;
    return props.healthMetrics.bloodPressure[props.healthMetrics.bloodPressure.length - 1];
});

// Blood pressure status
const bloodPressureStatus = computed(() => {
    if (!latestBloodPressure.value) return 'default';
    const { systolic, diastolic } = latestBloodPressure.value;

    // Normal: < 120/80
    if (systolic < 120 && diastolic < 80) return 'success';
    // Elevated: 120-129/<80
    if (systolic >= 120 && systolic < 130 && diastolic < 80) return 'warning';
    // High: >=130 or >=80
    if (systolic >= 130 || diastolic >= 80) return 'danger';

    return 'default';
});

// Medication adherence (percent of medications taken)
const medicationAdherence = computed(() => {
    const total = props.healthMetrics.medications.length;
    if (total === 0) return 100;
    const taken = props.healthMetrics.medications.filter((m) => m.taken).length;
    return Math.round((taken / total) * 100);
});

const formatDate = (dateString?: string): string => {
    if (!dateString) return 'Jamais';
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const handleMarkAsTaken = (id: number) => {
    // TODO: Implement API call to mark medication as taken
    console.log('Mark as taken:', id);
};

const handleDismissReminder = (id: number) => {
    // TODO: Implement API call to dismiss reminder
    console.log('Dismiss reminder:', id);
};
</script>

<template>
    <Head title="Mon Tableau de Bord Santé" />

    <PatientLayout>
        <div class="mx-auto max-w-7xl p-4 sm:p-6">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white sm:text-3xl">Tableau de Bord Santé</h1>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400 sm:text-base">Vue d'ensemble de votre santé et de vos rendez-vous</p>
            </div>

            <!-- Key Health Metrics -->
            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <HealthMetricsCard
                    title="Dernier contrôle"
                    :value="formatDate(lastCheckup)"
                    description="Dernière consultation"
                    :icon="Calendar"
                    icon-color="text-blue-600 dark:text-blue-400"
                />

                <HealthMetricsCard
                    title="Rendez-vous à venir"
                    :value="upcomingAppointments.length"
                    description="Prochaines consultations"
                    :icon="Calendar"
                    icon-color="text-green-600 dark:text-green-400"
                />

                <HealthMetricsCard
                    v-if="primaryDoctor"
                    title="Médecin référent"
                    :value="primaryDoctor.name"
                    :description="primaryDoctor.specialization"
                    :icon="User"
                    icon-color="text-purple-600 dark:text-purple-400"
                />

                <HealthMetricsCard
                    title="Messages non lus"
                    :value="unreadMessages"
                    description="De votre médecin"
                    :icon="MessageSquare"
                    icon-color="text-orange-600 dark:text-orange-400"
                    :variant="unreadMessages > 0 ? 'warning' : 'default'"
                />
            </div>

            <!-- Medication Alerts -->
            <div class="mb-6">
                <MedicationAlerts
                    :reminders="healthMetrics.medications"
                    :show-all="false"
                    @mark-as-taken="handleMarkAsTaken"
                    @dismiss="handleDismissReminder"
                />
            </div>

            <!-- Health Evolution Charts -->
            <div class="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Weight Chart -->
                <HealthChart
                    title="Évolution du poids"
                    description="Suivi de votre poids sur les 6 derniers mois"
                    chart-type="line"
                    :icon="Weight"
                    :labels="weightChartData.labels"
                    :datasets="weightChartData.datasets"
                    unit="kg"
                    :height="300"
                />

                <!-- Blood Pressure Chart -->
                <HealthChart
                    title="Tension artérielle"
                    description="Suivi de votre tension sur les 6 derniers mois"
                    chart-type="line"
                    :icon="Heart"
                    :labels="bloodPressureChartData.labels"
                    :datasets="bloodPressureChartData.datasets"
                    unit="mmHg"
                    :height="300"
                />
            </div>

            <!-- Current Health Stats Cards -->
            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <HealthMetricsCard
                    v-if="latestWeight"
                    title="Poids actuel"
                    :value="`${latestWeight} kg`"
                    description="Dernière mesure"
                    :icon="Weight"
                    icon-color="text-blue-600 dark:text-blue-400"
                    :trend="weightTrend"
                    trend-label="vs précédent"
                />

                <HealthMetricsCard
                    v-if="latestBloodPressure"
                    title="Tension artérielle"
                    :value="`${latestBloodPressure.systolic}/${latestBloodPressure.diastolic}`"
                    description="mmHg - Dernière mesure"
                    :icon="Heart"
                    icon-color="text-red-600 dark:text-red-400"
                    :variant="bloodPressureStatus"
                />

                <HealthMetricsCard
                    title="Observance médicamenteuse"
                    :value="`${medicationAdherence}%`"
                    description="Médicaments pris à temps"
                    :icon="Pill"
                    icon-color="text-green-600 dark:text-green-400"
                    :variant="medicationAdherence >= 80 ? 'success' : medicationAdherence >= 60 ? 'warning' : 'danger'"
                />
            </div>

            <!-- Two Column Layout -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Left Column (2/3) - Consultation Timeline -->
                <div class="lg:col-span-2">
                    <ConsultationTimeline :consultations="consultations" :max-items="5" :show-view-all="true" />
                </div>

                <!-- Right Column (1/3) - Upcoming Appointments & Quick Actions -->
                <div class="space-y-6">
                    <!-- Upcoming Appointments -->
                    <Card>
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <Calendar class="h-5 w-5" />
                                Rendez-vous à venir
                            </CardTitle>
                            <CardDescription> Vos {{ upcomingAppointments.length }} prochains rendez-vous </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div v-if="upcomingAppointments.length === 0" class="py-8 text-center">
                                <Calendar class="mx-auto mb-4 h-12 w-12 text-muted-foreground" />
                                <p class="text-muted-foreground">Aucun rendez-vous prévu</p>
                                <Link href="/appointments">
                                    <Button class="mt-4" size="sm"> Prendre rendez-vous </Button>
                                </Link>
                            </div>

                            <div v-else class="space-y-3">
                                <div
                                    v-for="appointment in upcomingAppointments.slice(0, 3)"
                                    :key="appointment.id"
                                    class="rounded-lg border p-3 transition-colors hover:bg-accent/50"
                                >
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-medium">{{ appointment.type }}</p>
                                            <p class="mt-0.5 text-xs text-muted-foreground">Dr. {{ appointment.doctor }}</p>
                                            <div class="mt-2 flex items-center gap-2">
                                                <Badge variant="outline" class="text-xs">
                                                    {{ new Date(appointment.date).toLocaleDateString('fr-FR', { day: 'numeric', month: 'short' }) }}
                                                </Badge>
                                                <Badge variant="outline" class="text-xs">
                                                    {{ appointment.time }}
                                                </Badge>
                                            </div>
                                        </div>
                                        <Calendar class="h-4 w-4 flex-shrink-0 text-muted-foreground" />
                                    </div>
                                </div>

                                <Link href="/patient/profile#appointments">
                                    <Button variant="ghost" size="sm" class="mt-2 w-full">
                                        Voir tous les rendez-vous
                                        <ChevronRight class="ml-1 h-4 w-4" />
                                    </Button>
                                </Link>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Quick Actions -->
                    <Card>
                        <CardHeader>
                            <CardTitle class="text-base">Actions rapides</CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-2">
                            <Link href="/appointments">
                                <Button variant="outline" class="w-full justify-start" size="sm">
                                    <Calendar class="mr-2 h-4 w-4" />
                                    Prendre un rendez-vous
                                </Button>
                            </Link>

                            <Link href="/patient/profile#messages">
                                <Button variant="outline" class="w-full justify-start" size="sm">
                                    <MessageSquare class="mr-2 h-4 w-4" />
                                    Contacter mon médecin
                                </Button>
                            </Link>

                            <Link href="/patient/profile#documents">
                                <Button variant="outline" class="w-full justify-start" size="sm">
                                    <FileText class="mr-2 h-4 w-4" />
                                    Mes documents
                                </Button>
                            </Link>

                            <Link href="/patient/profile">
                                <Button variant="outline" class="w-full justify-start" size="sm">
                                    <User class="mr-2 h-4 w-4" />
                                    Mon profil complet
                                </Button>
                            </Link>
                        </CardContent>
                    </Card>

                    <!-- Health Tips -->
                    <Card class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-950/20 dark:to-indigo-950/20">
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2 text-base">
                                <Activity class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                                Conseil santé du jour
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            <p class="text-sm text-gray-700 dark:text-gray-300">
                                N'oubliez pas de boire au moins 1.5L d'eau par jour et de pratiquer 30 minutes d'activité physique.
                            </p>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>
    </PatientLayout>
</template>
