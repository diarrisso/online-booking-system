<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { CreditCard, DollarSign, Eye, Filter, Plus, Search, Wallet } from 'lucide-vue-next';
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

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
    router.get(
        '/admin/payments',
        {
            search: searchQuery.value,
            status: selectedStatus.value === 'all' ? '' : selectedStatus.value,
            method: selectedMethod.value === 'all' ? '' : selectedMethod.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const resetFilters = () => {
    searchQuery.value = '';
    selectedStatus.value = 'all';
    selectedMethod.value = 'all';
    applyFilters();
};

const getStatusBadge = (status: string) => {
    const variants: Record<string, { class: string; label: string }> = {
        pending: { class: 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200', label: t('payments.status.pending') },
        completed: { class: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200', label: t('payments.status.completed') },
        failed: { class: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200', label: t('payments.status.failed') },
        refunded: { class: 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200', label: t('payments.status.refunded') },
    };
    return variants[status] || variants.pending;
};

const getMethodLabel = (method: string) => {
    const labels: Record<string, string> = {
        cash: t('payments.methods.cash'),
        credit_card: t('payments.methods.credit_card'),
        debit_card: t('payments.methods.debit_card'),
        bank_transfer: t('payments.methods.bank_transfer'),
        check: t('payments.methods.check'),
        other: t('payments.methods.other'),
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
        month: 'short',
        day: 'numeric',
    });
};
</script>

<template>
    <Head :title="t('payments.title')" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('payments.title') }}</h1>
                    <p class="text-muted-foreground">{{ t('payments.subtitle') }}</p>
                </div>
                <Link href="/admin/payments/create">
                    <Button>
                        <Plus class="mr-2 h-4 w-4" />
                        {{ t('payments.new_payment') }}
                    </Button>
                </Link>
            </div>

            <!-- Statistics -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-6">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('payments.stats.total_payments') }}</CardTitle>
                        <DollarSign class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_payments }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('payments.stats.transactions') }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('payments.stats.total_amount') }}</CardTitle>
                        <DollarSign class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatCurrency(stats.total_amount) }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('payments.stats.total') }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('payments.stats.completed') }}</CardTitle>
                        <DollarSign class="h-4 w-4 text-green-500 dark:text-green-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ stats.completed_count }}</div>
                        <p class="text-xs text-muted-foreground">{{ formatCurrency(stats.completed_amount) }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('payments.stats.pending') }}</CardTitle>
                        <DollarSign class="h-4 w-4 text-amber-500 dark:text-amber-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-amber-600 dark:text-amber-400">{{ stats.pending_count }}</div>
                        <p class="text-xs text-muted-foreground">{{ formatCurrency(stats.pending_amount) }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('payments.stats.success_rate') }}</CardTitle>
                        <CreditCard class="h-4 w-4 text-blue-500 dark:text-blue-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ stats.total_payments > 0 ? Math.round((stats.completed_count / stats.total_payments) * 100) : 0 }}%
                        </div>
                        <p class="text-xs text-muted-foreground">{{ t('payments.stats.completed_label') }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('payments.stats.average_amount') }}</CardTitle>
                        <Wallet class="h-4 w-4 text-purple-500 dark:text-purple-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ formatCurrency(stats.total_payments > 0 ? stats.total_amount / stats.total_payments : 0) }}
                        </div>
                        <p class="text-xs text-muted-foreground">{{ t('payments.stats.per_transaction') }}</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Filters -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('payments.filters.title') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="flex flex-col gap-4 md:flex-row">
                        <div class="flex-1">
                            <div class="relative">
                                <Search class="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
                                <Input
                                    v-model="searchQuery"
                                    :placeholder="t('payments.filters.search_placeholder')"
                                    class="border-gray-300 bg-white pl-8 text-gray-900 placeholder:text-gray-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                                    @keyup.enter="applyFilters"
                                />
                            </div>
                        </div>
                        <Select v-model="selectedStatus">
                            <SelectTrigger class="w-full md:w-[200px]">
                                <SelectValue :placeholder="t('payments.filters.status')" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">{{ t('payments.filters.all') }}</SelectItem>
                                <SelectItem value="pending">{{ t('payments.status.pending') }}</SelectItem>
                                <SelectItem value="completed">{{ t('payments.status.completed') }}</SelectItem>
                                <SelectItem value="failed">{{ t('payments.status.failed') }}</SelectItem>
                                <SelectItem value="refunded">{{ t('payments.status.refunded') }}</SelectItem>
                            </SelectContent>
                        </Select>
                        <Select v-model="selectedMethod">
                            <SelectTrigger class="w-full md:w-[200px]">
                                <SelectValue :placeholder="t('payments.filters.method')" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">{{ t('payments.filters.all_methods') }}</SelectItem>
                                <SelectItem value="cash">{{ t('payments.methods.cash') }}</SelectItem>
                                <SelectItem value="credit_card">{{ t('payments.methods.credit_card') }}</SelectItem>
                                <SelectItem value="debit_card">{{ t('payments.methods.debit_card') }}</SelectItem>
                                <SelectItem value="bank_transfer">{{ t('payments.methods.bank_transfer') }}</SelectItem>
                                <SelectItem value="check">{{ t('payments.methods.check') }}</SelectItem>
                                <SelectItem value="other">{{ t('payments.methods.other') }}</SelectItem>
                            </SelectContent>
                        </Select>
                        <Button @click="applyFilters" variant="default">
                            <Filter class="mr-2 h-4 w-4" />
                            {{ t('payments.filters.filter') }}
                        </Button>
                        <Button @click="resetFilters" variant="outline"> {{ t('payments.filters.reset') }} </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Payments Table -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('payments.table.title', { count: payments.total }) }}</CardTitle>
                    <CardDescription>{{ t('payments.table.description') }}</CardDescription>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>{{ t('payments.table.transaction_id') }}</TableHead>
                                <TableHead>{{ t('payments.table.patient') }}</TableHead>
                                <TableHead>{{ t('payments.table.amount') }}</TableHead>
                                <TableHead>{{ t('payments.table.method') }}</TableHead>
                                <TableHead>{{ t('payments.table.status') }}</TableHead>
                                <TableHead>{{ t('payments.table.payment_date') }}</TableHead>
                                <TableHead class="text-right">{{ t('payments.table.actions') }}</TableHead>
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
                                <TableCell colspan="7" class="py-8 text-center text-muted-foreground">
                                    {{ t('payments.table.no_payments') }}
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>

                    <!-- Pagination -->
                    <div v-if="payments.last_page > 1" class="mt-4 flex items-center justify-center gap-2">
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
