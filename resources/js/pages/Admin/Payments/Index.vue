<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Badge } from '@/components/ui/badge';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { DollarSign, Plus, Search, Filter, Eye, CreditCard, Wallet } from 'lucide-vue-next';

interface Payment {
    id: number;
    appointment_id: number;
    patient: {
        id: number;
        user: {
            name: string;
        };
    };
    amount: number;
    payment_method: 'cash' | 'credit_card' | 'debit_card' | 'bank_transfer' | 'check' | 'other';
    payment_status: 'pending' | 'completed' | 'failed' | 'refunded';
    payment_date: string;
    transaction_id: string | null;
    notes: string | null;
    created_at: string;
}

interface Stats {
    total_payments: number;
    total_amount: number;
    pending_amount: number;
    completed_amount: number;
    pending_count: number;
    completed_count: number;
}

interface Props {
    payments: {
        data: Payment[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    stats: Stats;
    filters: {
        search: string;
        status: string;
        method: string;
    };
}

const props = defineProps<Props>();

const searchQuery = ref(props.filters.search || '');
const selectedStatus = ref(props.filters.status || 'all');
const selectedMethod = ref(props.filters.method || 'all');

const applyFilters = () => {
    router.get('/admin/payments', {
        search: searchQuery.value,
        status: selectedStatus.value === 'all' ? '' : selectedStatus.value,
        method: selectedMethod.value === 'all' ? '' : selectedMethod.value,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const resetFilters = () => {
    searchQuery.value = '';
    selectedStatus.value = 'all';
    selectedMethod.value = 'all';
    applyFilters();
};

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
        currency: 'EUR'
    }).format(amount);
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
};
</script>

<template>
    <Head title="Gestion Paiements" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Gestion Paiements</h1>
                    <p class="text-muted-foreground">Gérez les paiements et transactions</p>
                </div>
                <Link href="/admin/payments/create">
                    <Button>
                        <Plus class="mr-2 h-4 w-4" />
                        Nouveau Paiement
                    </Button>
                </Link>
            </div>

            <!-- Statistics -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-6">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Paiements</CardTitle>
                        <DollarSign class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_payments }}</div>
                        <p class="text-xs text-muted-foreground">transactions</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Montant Total</CardTitle>
                        <DollarSign class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatCurrency(stats.total_amount) }}</div>
                        <p class="text-xs text-muted-foreground">total</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Complétés</CardTitle>
                        <DollarSign class="h-4 w-4 text-green-500 dark:text-green-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ stats.completed_count }}</div>
                        <p class="text-xs text-muted-foreground">{{ formatCurrency(stats.completed_amount) }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">En Attente</CardTitle>
                        <DollarSign class="h-4 w-4 text-amber-500 dark:text-amber-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-amber-600 dark:text-amber-400">{{ stats.pending_count }}</div>
                        <p class="text-xs text-muted-foreground">{{ formatCurrency(stats.pending_amount) }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Taux Réussite</CardTitle>
                        <CreditCard class="h-4 w-4 text-blue-500 dark:text-blue-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ stats.total_payments > 0 ? Math.round((stats.completed_count / stats.total_payments) * 100) : 0 }}%
                        </div>
                        <p class="text-xs text-muted-foreground">complétés</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Montant Moyen</CardTitle>
                        <Wallet class="h-4 w-4 text-purple-500 dark:text-purple-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ formatCurrency(stats.total_payments > 0 ? stats.total_amount / stats.total_payments : 0) }}
                        </div>
                        <p class="text-xs text-muted-foreground">par transaction</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Filters -->
            <Card>
                <CardHeader>
                    <CardTitle>Filtres</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="flex flex-col gap-4 md:flex-row">
                        <div class="flex-1">
                            <div class="relative">
                                <Search class="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
                                <Input
                                    v-model="searchQuery"
                                    placeholder="Rechercher un paiement..."
                                    class="pl-8 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder:text-gray-500 dark:placeholder:text-gray-400"
                                    @keyup.enter="applyFilters"
                                />
                            </div>
                        </div>
                        <Select v-model="selectedStatus">
                            <SelectTrigger class="w-full md:w-[200px]">
                                <SelectValue placeholder="Statut" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">Tous</SelectItem>
                                <SelectItem value="pending">En attente</SelectItem>
                                <SelectItem value="completed">Complété</SelectItem>
                                <SelectItem value="failed">Échoué</SelectItem>
                                <SelectItem value="refunded">Remboursé</SelectItem>
                            </SelectContent>
                        </Select>
                        <Select v-model="selectedMethod">
                            <SelectTrigger class="w-full md:w-[200px]">
                                <SelectValue placeholder="Méthode" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">Toutes</SelectItem>
                                <SelectItem value="cash">Espèces</SelectItem>
                                <SelectItem value="credit_card">Carte de crédit</SelectItem>
                                <SelectItem value="debit_card">Carte de débit</SelectItem>
                                <SelectItem value="bank_transfer">Virement</SelectItem>
                                <SelectItem value="check">Chèque</SelectItem>
                                <SelectItem value="other">Autre</SelectItem>
                            </SelectContent>
                        </Select>
                        <Button @click="applyFilters" variant="default">
                            <Filter class="mr-2 h-4 w-4" />
                            Filtrer
                        </Button>
                        <Button @click="resetFilters" variant="outline">
                            Réinitialiser
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Payments Table -->
            <Card>
                <CardHeader>
                    <CardTitle>Paiements ({{ payments.total }})</CardTitle>
                    <CardDescription>Liste de tous les paiements</CardDescription>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>ID Transaction</TableHead>
                                <TableHead>Patient</TableHead>
                                <TableHead>Montant</TableHead>
                                <TableHead>Méthode</TableHead>
                                <TableHead>Statut</TableHead>
                                <TableHead>Date Paiement</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="payment in payments.data" :key="payment.id">
                                <TableCell class="font-medium">
                                    {{ payment.transaction_id || `PAY-${payment.id}` }}
                                </TableCell>
                                <TableCell>{{ payment.patient.user.name }}</TableCell>
                                <TableCell class="font-semibold">{{ formatCurrency(payment.amount) }}</TableCell>
                                <TableCell>
                                    <Badge variant="outline">{{ getMethodLabel(payment.payment_method) }}</Badge>
                                </TableCell>
                                <TableCell>
                                    <Badge :class="getStatusBadge(payment.payment_status).class">
                                        {{ getStatusBadge(payment.payment_status).label }}
                                    </Badge>
                                </TableCell>
                                <TableCell>{{ formatDate(payment.payment_date) }}</TableCell>
                                <TableCell class="text-right">
                                    <Link :href="`/admin/payments/${payment.id}`">
                                        <Button variant="ghost" size="sm">
                                            <Eye class="h-4 w-4" />
                                        </Button>
                                    </Link>
                                </TableCell>
                            </TableRow>
                            <TableRow v-if="payments.data.length === 0">
                                <TableCell colspan="7" class="text-center text-muted-foreground py-8">
                                    Aucun paiement trouvé
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>

                    <!-- Pagination -->
                    <div v-if="payments.last_page > 1" class="flex items-center justify-center gap-2 mt-4">
                        <Button
                            v-for="page in payments.last_page"
                            :key="page"
                            :variant="page === payments.current_page ? 'default' : 'outline'"
                            size="sm"
                            @click="router.get(`/admin/payments?page=${page}`)"
                        >
                            {{ page }}
                        </Button>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
