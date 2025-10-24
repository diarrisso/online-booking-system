<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Separator } from '@/components/ui/separator';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Calendar, CreditCard, DollarSign, Download, FileText, User } from 'lucide-vue-next';

interface Payment {
    id: number;
    appointment: {
        id: number;
        patient: {
            id: number;
            user: {
                name: string;
                email: string;
            };
        };
        appointment_date: string;
        appointmentType: {
            name: string;
            price: number;
        };
        doctor: {
            user: {
                name: string;
            };
        };
    };
    amount: number;
    payment_method: 'cash' | 'credit_card' | 'debit_card' | 'bank_transfer' | 'check' | 'other';
    payment_status: 'pending' | 'completed' | 'failed' | 'refunded';
    payment_date: string;
    transaction_id: string | null;
    notes: string | null;
    created_at: string;
    updated_at: string;
}

interface Props {
    payment: Payment;
}

const props = defineProps<Props>();

const getStatusBadge = (status: string) => {
    const variants: Record<string, { class: string; label: string }> = {
        pending: { class: 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200', label: 'En attente' },
        completed: { class: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200', label: 'Complété' },
        failed: { class: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200', label: 'Échoué' },
        refunded: { class: 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200', label: 'Remboursé' },
    };
    return variants[status] || variants.pending;
};

const getMethodLabel = (method: string) => {
    const labels: Record<string, string> = {
        cash: 'Espèces',
        credit_card: 'Carte de crédit',
        debit_card: 'Carte de débit',
        bank_transfer: 'Virement bancaire',
        check: 'Chèque',
        other: 'Autre',
    };
    return labels[method] || method;
};

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR',
    }).format(amount);
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const formatDateShort = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const printInvoice = () => {
    window.print();
};

const downloadInvoice = () => {
    window.location.href = `/admin/payments/${props.payment.id}/invoice`;
};
</script>

<template>
    <Head :title="`Paiement #${payment.id}`" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-3xl font-bold tracking-tight">Paiement #{{ payment.id }}</h1>
                        <Badge :class="getStatusBadge(payment.payment_status).class">
                            {{ getStatusBadge(payment.payment_status).label }}
                        </Badge>
                    </div>
                    <p class="text-muted-foreground">{{ payment.transaction_id || `PAY-${payment.id}` }}</p>
                </div>
                <div class="flex gap-2">
                    <Link href="/admin/payments">
                        <Button variant="outline">
                            <ArrowLeft class="mr-2 h-4 w-4" />
                            Retour
                        </Button>
                    </Link>
                    <Button variant="outline" @click="printInvoice">
                        <FileText class="mr-2 h-4 w-4" />
                        Imprimer
                    </Button>
                    <Button variant="default" @click="downloadInvoice">
                        <Download class="mr-2 h-4 w-4" />
                        Télécharger Facture
                    </Button>
                </div>
            </div>

            <!-- Payment Summary -->
            <div class="grid gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Montant</CardTitle>
                        <DollarSign class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatCurrency(payment.amount) }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Méthode</CardTitle>
                        <CreditCard class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <Badge variant="outline">{{ getMethodLabel(payment.payment_method) }}</Badge>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Date Paiement</CardTitle>
                        <Calendar class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-sm font-medium">{{ formatDateShort(payment.payment_date) }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Statut</CardTitle>
                        <FileText class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <Badge :class="getStatusBadge(payment.payment_status).class">
                            {{ getStatusBadge(payment.payment_status).label }}
                        </Badge>
                    </CardContent>
                </Card>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <!-- Payment Details -->
                <Card>
                    <CardHeader>
                        <CardTitle>Détails du paiement</CardTitle>
                        <CardDescription>Informations de transaction</CardDescription>
                    </CardHeader>
                    <CardContent class="grid gap-4">
                        <div class="grid gap-3">
                            <div class="flex items-center gap-3">
                                <DollarSign class="h-5 w-5 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Montant</p>
                                    <p class="text-lg font-bold">{{ formatCurrency(payment.amount) }}</p>
                                </div>
                            </div>

                            <Separator />

                            <div class="flex items-center gap-3">
                                <CreditCard class="h-5 w-5 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Méthode de paiement</p>
                                    <p class="text-sm font-semibold">{{ getMethodLabel(payment.payment_method) }}</p>
                                </div>
                            </div>

                            <Separator />

                            <div class="flex items-center gap-3">
                                <Calendar class="h-5 w-5 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Date de paiement</p>
                                    <p class="text-sm font-semibold">{{ formatDateShort(payment.payment_date) }}</p>
                                </div>
                            </div>

                            <Separator />

                            <div class="flex items-center gap-3">
                                <FileText class="h-5 w-5 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">ID de transaction</p>
                                    <p class="text-sm font-semibold">{{ payment.transaction_id || `PAY-${payment.id}` }}</p>
                                </div>
                            </div>

                            <Separator />

                            <div>
                                <p class="mb-1 text-sm font-medium text-muted-foreground">Statut</p>
                                <Badge :class="getStatusBadge(payment.payment_status).class">
                                    {{ getStatusBadge(payment.payment_status).label }}
                                </Badge>
                            </div>

                            <div v-if="payment.notes">
                                <Separator class="my-2" />
                                <p class="mb-1 text-sm font-medium text-muted-foreground">Notes</p>
                                <p class="text-sm">{{ payment.notes }}</p>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Appointment Details -->
                <Card>
                    <CardHeader>
                        <CardTitle>Détails du rendez-vous</CardTitle>
                        <CardDescription>Informations associées</CardDescription>
                    </CardHeader>
                    <CardContent class="grid gap-4">
                        <div class="grid gap-3">
                            <div class="flex items-center gap-3">
                                <User class="h-5 w-5 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Patient</p>
                                    <Link
                                        :href="`/admin/patients/${payment.appointment.patient.id}`"
                                        class="text-sm font-semibold text-blue-600 hover:underline dark:text-blue-400"
                                    >
                                        {{ payment.appointment.patient.user.name }}
                                    </Link>
                                    <p class="text-xs text-muted-foreground">{{ payment.appointment.patient.user.email }}</p>
                                </div>
                            </div>

                            <Separator />

                            <div class="flex items-center gap-3">
                                <User class="h-5 w-5 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Médecin</p>
                                    <p class="text-sm font-semibold">{{ payment.appointment.doctor.user.name }}</p>
                                </div>
                            </div>

                            <Separator />

                            <div class="flex items-center gap-3">
                                <FileText class="h-5 w-5 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Type de rendez-vous</p>
                                    <p class="text-sm font-semibold">{{ payment.appointment.appointmentType.name }}</p>
                                    <p class="text-xs text-muted-foreground">Prix: {{ formatCurrency(payment.appointment.appointmentType.price) }}</p>
                                </div>
                            </div>

                            <Separator />

                            <div class="flex items-center gap-3">
                                <Calendar class="h-5 w-5 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Date du rendez-vous</p>
                                    <p class="text-sm font-semibold">{{ formatDate(payment.appointment.appointment_date) }}</p>
                                </div>
                            </div>

                            <Separator />

                            <div>
                                <Link :href="`/admin/appointments/${payment.appointment.id}`">
                                    <Button variant="outline" class="w-full"> Voir le rendez-vous </Button>
                                </Link>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Timeline -->
            <Card>
                <CardHeader>
                    <CardTitle>Historique</CardTitle>
                    <CardDescription>Chronologie du paiement</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="mt-2 h-2 w-2 rounded-full bg-green-500 dark:bg-green-600"></div>
                            <div>
                                <p class="text-sm font-medium">Paiement créé</p>
                                <p class="text-xs text-muted-foreground">{{ formatDate(payment.created_at) }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="mt-2 h-2 w-2 rounded-full bg-blue-500 dark:bg-blue-600"></div>
                            <div>
                                <p class="text-sm font-medium">Dernière mise à jour</p>
                                <p class="text-xs text-muted-foreground">{{ formatDate(payment.updated_at) }}</p>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
