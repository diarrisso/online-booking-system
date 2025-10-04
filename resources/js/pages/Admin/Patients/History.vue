<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import {
    User,
    FileText,
    Calendar,
    Download,
    ArrowLeft,
    Activity,
    Pill,
    Receipt,
    ClipboardList
} from 'lucide-vue-next';

interface Patient {
    id: number;
    user: {
        name: string;
        email: string;
        phone?: string;
    };
    date_of_birth?: string;
}

interface TimelineEvent {
    type: string;
    date: string;
    title: string;
    status?: string;
    data: any;
}

interface Props {
    patient: Patient;
    appointments: any[];
    medicalRecords: any[];
    prescriptions: any[];
    certificates: any[];
    invoices: any[];
    documents: any[];
    statistics: {
        total_appointments: number;
        completed_appointments: number;
        total_consultations: number;
        total_prescriptions: number;
        active_prescriptions: number;
        total_certificates: number;
        total_invoices: number;
        total_amount_billed: number;
        total_amount_paid: number;
        balance_due: number;
        total_documents: number;
    };
    timeline: TimelineEvent[];
}

const props = defineProps<Props>();

const downloadHistory = () => {
    window.location.href = route('admin.patients.history.export-pdf', props.patient.id);
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR'
    }).format(amount);
};

const getEventIcon = (type: string) => {
    const icons: Record<string, any> = {
        appointment: Calendar,
        consultation: Activity,
        prescription: Pill,
        certificate: ClipboardList,
        invoice: Receipt
    };
    return icons[type] || FileText;
};

const getEventColor = (type: string) => {
    const colors: Record<string, string> = {
        appointment: 'text-blue-500',
        consultation: 'text-green-500',
        prescription: 'text-purple-500',
        certificate: 'text-indigo-500',
        invoice: 'text-amber-500'
    };
    return colors[type] || 'text-gray-500';
};
</script>

<template>
    <Head :title="`Historique - ${patient.user.name}`" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button
                        variant="outline"
                        size="sm"
                        @click="router.visit(route('admin.patients.index'))"
                    >
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">Historique Patient</h1>
                        <p class="text-muted-foreground">{{ patient.user.name }}</p>
                    </div>
                </div>
                <Button @click="downloadHistory">
                    <Download class="mr-2 h-4 w-4" />
                    Exporter PDF
                </Button>
            </div>

            <!-- Patient Info -->
            <Card>
                <CardHeader>
                    <CardTitle>Informations Patient</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Nom</p>
                            <p class="text-lg">{{ patient.user.name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Email</p>
                            <p class="text-lg">{{ patient.user.email }}</p>
                        </div>
                        <div v-if="patient.user.phone">
                            <p class="text-sm font-medium text-muted-foreground">Téléphone</p>
                            <p class="text-lg">{{ patient.user.phone }}</p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium">Rendez-vous</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ statistics.total_appointments }}</div>
                        <p class="text-xs text-muted-foreground">
                            {{ statistics.completed_appointments }} complétés
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium">Consultations</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ statistics.total_consultations }}</div>
                        <p class="text-xs text-muted-foreground">Dossiers médicaux</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium">Ordonnances</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ statistics.total_prescriptions }}</div>
                        <p class="text-xs text-muted-foreground">
                            {{ statistics.active_prescriptions }} actives
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium">Factures</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatCurrency(statistics.total_amount_billed) }}</div>
                        <p class="text-xs text-muted-foreground">
                            {{ formatCurrency(statistics.balance_due) }} restant
                        </p>
                    </CardContent>
                </Card>
            </div>

            <!-- Timeline -->
            <Card>
                <CardHeader>
                    <CardTitle>Chronologie</CardTitle>
                    <CardDescription>Historique complet des événements</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div
                            v-for="(event, index) in timeline"
                            :key="index"
                            class="flex gap-4 border-l-2 border-gray-200 pl-4 pb-4"
                        >
                            <div class="flex-shrink-0 mt-1">
                                <component
                                    :is="getEventIcon(event.type)"
                                    class="h-5 w-5"
                                    :class="getEventColor(event.type)"
                                />
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium">{{ event.title }}</p>
                                    <p class="text-xs text-muted-foreground">{{ formatDate(event.date) }}</p>
                                </div>
                                <div class="mt-1">
                                    <p v-if="event.type === 'appointment'" class="text-sm text-muted-foreground">
                                        Dr. {{ event.data.doctor?.user?.name }} - {{ event.status }}
                                    </p>
                                    <p v-if="event.type === 'consultation'" class="text-sm text-muted-foreground">
                                        {{ event.data.chief_complaint || 'Consultation médicale' }}
                                    </p>
                                    <p v-if="event.type === 'prescription'" class="text-sm text-muted-foreground">
                                        {{ event.data.prescription_number }}
                                    </p>
                                    <p v-if="event.type === 'certificate'" class="text-sm text-muted-foreground">
                                        {{ event.data.certificate_number }}
                                    </p>
                                    <p v-if="event.type === 'invoice'" class="text-sm text-muted-foreground">
                                        {{ formatCurrency(event.data.total) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div v-if="timeline.length === 0" class="text-center py-12">
                            <FileText class="mx-auto h-12 w-12 text-muted-foreground" />
                            <h3 class="mt-4 text-lg font-semibold">Aucun historique</h3>
                            <p class="mt-2 text-sm text-muted-foreground">
                                Aucun événement enregistré pour ce patient
                            </p>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
