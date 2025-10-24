<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ArrowLeft, DollarSign, Download, Edit, Send, Trash2 } from 'lucide-vue-next';

interface Props {
    invoice: any;
}

const props = defineProps<Props>();

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR',
    }).format(amount || 0);
};

const getStatusBadge = (status: string) => {
    const badges: Record<string, string> = {
        draft: 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
        sent: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        paid: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        partial: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
        overdue: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
        cancelled: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
    };
    return badges[status] || 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200';
};

const deleteInvoice = () => {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette facture ?')) {
        router.delete(route('admin.invoices.destroy', props.invoice.id));
    }
};

const downloadPdf = () => {
    window.location.href = route('admin.invoices.download', props.invoice.id);
};

const sendToInsurance = () => {
    router.post(route('admin.invoices.send-insurance', props.invoice.id));
};
</script>

<template>
    <Head :title="`Facture ${invoice.invoice_number}`" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="outline" size="sm" @click="router.visit(route('admin.invoices.index'))">
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">Facture</h1>
                        <p class="text-muted-foreground">{{ invoice.invoice_number }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Button variant="outline" @click="downloadPdf">
                        <Download class="mr-2 h-4 w-4" />
                        Télécharger PDF
                    </Button>
                    <Button variant="outline" @click="router.visit(route('admin.invoices.edit', invoice.id))">
                        <Edit class="mr-2 h-4 w-4" />
                        Modifier
                    </Button>
                    <Button variant="destructive" @click="deleteInvoice">
                        <Trash2 class="mr-2 h-4 w-4" />
                        Supprimer
                    </Button>
                </div>
            </div>

            <!-- Invoice Info -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>Informations Client</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-2">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Patient</p>
                            <p class="text-lg">{{ invoice.patient?.user?.name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Médecin</p>
                            <p class="text-lg">Dr. {{ invoice.doctor?.user?.name }}</p>
                        </div>
                        <div v-if="invoice.insurance">
                            <p class="text-sm font-medium text-muted-foreground">Assurance</p>
                            <p class="text-lg">{{ invoice.insurance?.name }}</p>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Détails Facture</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-2">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Date d'émission</p>
                            <p class="text-lg">{{ formatDate(invoice.issue_date) }}</p>
                        </div>
                        <div v-if="invoice.due_date">
                            <p class="text-sm font-medium text-muted-foreground">Date d'échéance</p>
                            <p class="text-lg">{{ formatDate(invoice.due_date) }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Statut</p>
                            <span class="mt-1 inline-block rounded-full px-3 py-1 text-sm" :class="getStatusBadge(invoice.status)">
                                {{ invoice.status }}
                            </span>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Invoice Items -->
            <Card>
                <CardHeader>
                    <CardTitle>Détails de la Facturation</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="space-y-2">
                        <div
                            v-for="(item, index) in invoice.items"
                            :key="index"
                            class="flex items-center justify-between border-b pb-2 last:border-0"
                        >
                            <div class="flex-1">
                                <p class="font-medium">{{ item.description }}</p>
                                <p class="text-sm text-muted-foreground">Quantité: {{ item.quantity }} × {{ formatCurrency(item.unit_price) }}</p>
                            </div>
                            <p class="font-semibold">{{ formatCurrency(item.amount) }}</p>
                        </div>
                    </div>

                    <div class="mt-6 space-y-2 border-t pt-4">
                        <div class="flex justify-between">
                            <span class="text-muted-foreground">Sous-total</span>
                            <span class="font-medium">{{ formatCurrency(invoice.subtotal) }}</span>
                        </div>
                        <div v-if="invoice.tax_amount > 0" class="flex justify-between">
                            <span class="text-muted-foreground">TVA ({{ invoice.tax_rate }}%)</span>
                            <span class="font-medium">{{ formatCurrency(invoice.tax_amount) }}</span>
                        </div>
                        <div class="flex justify-between border-t pt-2 text-lg font-bold">
                            <span>Total</span>
                            <span>{{ formatCurrency(invoice.total) }}</span>
                        </div>
                        <div class="flex justify-between text-green-600 dark:text-green-400">
                            <span>Montant payé</span>
                            <span class="font-semibold">{{ formatCurrency(invoice.paid_amount) }}</span>
                        </div>
                        <div class="flex justify-between font-semibold text-red-600 dark:text-red-400">
                            <span>Solde restant</span>
                            <span>{{ formatCurrency(invoice.balance) }}</span>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Payments -->
            <Card v-if="invoice.payments && invoice.payments.length > 0">
                <CardHeader>
                    <CardTitle>Historique des Paiements</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="space-y-2">
                        <div
                            v-for="payment in invoice.payments"
                            :key="payment.id"
                            class="flex items-center justify-between border-b pb-2 last:border-0"
                        >
                            <div>
                                <p class="font-medium">{{ formatDate(payment.payment_date) }}</p>
                                <p class="text-sm text-muted-foreground">Méthode: {{ payment.payment_method }}</p>
                            </div>
                            <p class="font-semibold text-green-600 dark:text-green-400">{{ formatCurrency(payment.amount) }}</p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Notes -->
            <Card v-if="invoice.notes">
                <CardHeader>
                    <CardTitle>Notes</CardTitle>
                </CardHeader>
                <CardContent>
                    <p class="whitespace-pre-line">{{ invoice.notes }}</p>
                </CardContent>
            </Card>

            <!-- Actions -->
            <Card v-if="invoice.balance > 0">
                <CardHeader>
                    <CardTitle>Actions</CardTitle>
                </CardHeader>
                <CardContent class="flex gap-4">
                    <Button variant="outline">
                        <DollarSign class="mr-2 h-4 w-4" />
                        Enregistrer un paiement
                    </Button>
                    <Button variant="outline" @click="sendToInsurance" :disabled="invoice.sent_to_insurance">
                        <Send class="mr-2 h-4 w-4" />
                        {{ invoice.sent_to_insurance ? "Envoyé à l'assurance" : "Envoyer à l'assurance" }}
                    </Button>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
