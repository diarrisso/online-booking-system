<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Receipt,
    Search,
    Plus,
    Eye,
    Download,
    DollarSign,
    TrendingUp,
    AlertCircle,
    CheckCircle
} from 'lucide-vue-next';

interface Invoice {
    id: number;
    invoice_number: string;
    patient: {
        id: number;
        user: {
            name: string;
        };
    };
    issue_date: string;
    due_date: string;
    payment_status: 'draft' | 'pending' | 'paid' | 'overdue' | 'cancelled' | 'partial';
    subtotal: number;
    tax: number;
    total: number;
    balance: number;
    created_at: string;
}

interface Props {
    invoices: {
        data: Invoice[];
        current_page: number;
        last_page: number;
        total: number;
    };
    stats: {
        total_revenue: number;
        pending_amount: number;
        overdue_amount: number;
        paid_this_month: number;
    };
}

const props = defineProps<Props>();

const searchQuery = ref('');

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR'
    }).format(amount);
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

const getStatusColor = (status: string) => {
    const colors: Record<string, string> = {
        'draft': 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
        'pending': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
        'partial': 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        'paid': 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        'overdue': 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
        'cancelled': 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200'
    };
    return colors[status] || '';
};

const getStatusLabel = (status: string) => {
    const labels: Record<string, string> = {
        'draft': 'Brouillon',
        'pending': 'En Attente',
        'partial': 'Partiellement Payée',
        'paid': 'Payée',
        'overdue': 'En Retard',
        'cancelled': 'Annulée'
    };
    return labels[status] || status;
};

const search = () => {
    router.get(route('admin.invoices.index'), {
        search: searchQuery.value
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const viewInvoice = (invoiceId: number) => {
    router.visit(route('admin.invoices.show', invoiceId));
};

const downloadInvoice = (invoiceId: number) => {
    window.location.href = route('admin.invoices.download', invoiceId);
};
</script>

<template>
    <Head title="Facturation" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Facturation</h1>
                    <p class="text-muted-foreground">Gestion des factures et paiements</p>
                </div>
                <Button @click="router.visit(route('admin.invoices.create'))">
                    <Plus class="mr-2 h-4 w-4" />
                    Nouvelle Facture
                </Button>
            </div>

            <!-- Statistics Cards -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Chiffre d'Affaires Total</CardTitle>
                        <DollarSign class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatCurrency(stats.total_revenue) }}</div>
                        <p class="text-xs text-muted-foreground">
                            Revenus totaux
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Payé ce Mois</CardTitle>
                        <TrendingUp class="h-4 w-4 text-green-500 dark:text-green-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatCurrency(stats.paid_this_month) }}</div>
                        <p class="text-xs text-muted-foreground">
                            Paiements reçus
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">En Attente</CardTitle>
                        <AlertCircle class="h-4 w-4 text-yellow-500 dark:text-yellow-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatCurrency(stats.pending_amount) }}</div>
                        <p class="text-xs text-muted-foreground">
                            Montants en attente
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">En Retard</CardTitle>
                        <AlertCircle class="h-4 w-4 text-red-500 dark:text-red-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatCurrency(stats.overdue_amount) }}</div>
                        <p class="text-xs text-muted-foreground">
                            Impayés en retard
                        </p>
                    </CardContent>
                </Card>
            </div>

            <!-- Search -->
            <Card>
                <CardHeader>
                    <CardTitle>Recherche</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="flex gap-4">
                        <div class="flex-1">
                            <div class="relative">
                                <Search class="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
                                <Input
                                    v-model="searchQuery"
                                    placeholder="Rechercher par patient, numéro de facture..."
                                    class="pl-8 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder:text-gray-500 dark:placeholder:text-gray-400"
                                    @keyup.enter="search"
                                />
                            </div>
                        </div>
                        <Button @click="search">
                            <Search class="mr-2 h-4 w-4" />
                            Rechercher
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Invoices List -->
            <Card>
                <CardHeader>
                    <CardTitle>Liste des Factures</CardTitle>
                    <CardDescription>
                        {{ invoices.total }} facture(s)
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div
                            v-for="invoice in invoices.data"
                            :key="invoice.id"
                            class="flex items-center justify-between border rounded-lg p-4 hover:bg-accent transition-colors"
                        >
                            <div class="space-y-1 flex-1">
                                <div class="flex items-center gap-2">
                                    <Receipt class="h-5 w-5 text-blue-500 dark:text-blue-400" />
                                    <p class="text-sm font-medium leading-none">
                                        {{ invoice.invoice_number }}
                                    </p>
                                    <span :class="['text-xs px-2 py-1 rounded', getStatusColor(invoice.payment_status)]">
                                        {{ getStatusLabel(invoice.payment_status) }}
                                    </span>
                                </div>
                                <p class="text-sm text-muted-foreground">
                                    <span class="font-medium">Patient:</span> {{ invoice.patient.user.name }}
                                </p>
                                <div class="flex gap-4 text-sm text-muted-foreground">
                                    <span><span class="font-medium">Date:</span> {{ formatDate(invoice.issue_date) }}</span>
                                    <span><span class="font-medium">Échéance:</span> {{ formatDate(invoice.due_date) }}</span>
                                    <span><span class="font-medium">Montant:</span> {{ formatCurrency(invoice.total) }}</span>
                                    <span v-if="invoice.balance > 0" class="text-red-600 dark:text-red-400">
                                        <span class="font-medium">Reste:</span> {{ formatCurrency(invoice.balance) }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <Button
                                    variant="outline"
                                    size="sm"
                                    @click="viewInvoice(invoice.id)"
                                >
                                    <Eye class="h-4 w-4" />
                                </Button>
                                <Button
                                    variant="outline"
                                    size="sm"
                                    @click="downloadInvoice(invoice.id)"
                                >
                                    <Download class="h-4 w-4" />
                                </Button>
                            </div>
                        </div>

                        <div v-if="invoices.data.length === 0" class="text-center py-12">
                            <Receipt class="mx-auto h-12 w-12 text-muted-foreground" />
                            <h3 class="mt-4 text-lg font-semibold">Aucune facture trouvée</h3>
                            <p class="mt-2 text-sm text-muted-foreground">
                                Créez votre première facture pour commencer
                            </p>
                            <Button class="mt-4" @click="router.visit(route('admin.invoices.create'))">
                                <Plus class="mr-2 h-4 w-4" />
                                Créer une Facture
                            </Button>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="invoices.last_page > 1" class="flex items-center justify-between mt-6">
                        <div class="text-sm text-muted-foreground">
                            Page {{ invoices.current_page }} sur {{ invoices.last_page }}
                        </div>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="invoices.current_page === 1"
                                @click="router.visit(route('admin.invoices.index', { page: invoices.current_page - 1 }))"
                            >
                                Précédent
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="invoices.current_page === invoices.last_page"
                                @click="router.visit(route('admin.invoices.index', { page: invoices.current_page + 1 }))"
                            >
                                Suivant
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
