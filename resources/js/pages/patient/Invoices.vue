<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { useI18n } from '@/composables/features/useI18n';
import { useDateFormatter } from '@/composables/utils/useDateFormatter';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Download, FileText, Receipt } from 'lucide-vue-next';

const { t } = useI18n();
const { formatDate, formatCurrency } = useDateFormatter();

interface Payment {
    id: number;
    amount: number;
    payment_date: string;
    payment_method: string;
}

interface Invoice {
    id: number;
    invoice_number: string;
    invoice_date: string;
    due_date: string;
    subtotal: number;
    tax: number;
    total: number;
    payment_status: 'draft' | 'pending' | 'paid' | 'overdue' | 'cancelled' | 'partial';
    payments: Payment[];
}

interface Props {
    invoices: Invoice[];
}

defineProps<Props>();

const getStatusColor = (status: string) => {
    const colors: Record<string, string> = {
        draft: 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300',
        pending: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
        paid: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
        overdue: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
        cancelled: 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300',
        partial: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
    };
    return colors[status] || colors.pending;
};

const getStatusLabel = (status: string) => {
    return t(`patient.invoices.status.${status}`) || status;
};

const downloadInvoice = (invoiceId: number) => {
    window.location.href = route('admin.invoices.download', invoiceId);
};
</script>

<template>
    <Head :title="t('patient.invoices.title')" />

    <AppLayout>
        <div class="mx-auto max-w-4xl p-6">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="flex items-center gap-3 text-3xl font-bold">
                    <Receipt class="h-8 w-8 text-primary" />
                    {{ t('patient.invoices.title') }}
                </h1>
                <p class="mt-2 text-muted-foreground">{{ t('patient.invoices.subtitle') }}</p>
            </div>

            <!-- Invoices List -->
            <div class="space-y-4">
                <Card v-for="invoice in invoices" :key="invoice.id">
                    <CardHeader>
                        <div class="flex items-start justify-between">
                            <div>
                                <CardTitle class="flex items-center gap-2">
                                    <FileText class="h-5 w-5 text-blue-500" />
                                    {{ invoice.invoice_number }}
                                </CardTitle>
                                <CardDescription> {{ t('patient.invoices.date') }}: {{ formatDate(invoice.invoice_date) }} </CardDescription>
                            </div>
                            <Badge :class="getStatusColor(invoice.payment_status)">
                                {{ getStatusLabel(invoice.payment_status) }}
                            </Badge>
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="flex items-center justify-between">
                            <div class="space-y-1">
                                <div class="text-sm text-muted-foreground">
                                    <span class="font-medium">{{ t('patient.invoices.due_date') }}:</span> {{ formatDate(invoice.due_date) }}
                                </div>
                                <div class="text-lg font-bold">
                                    {{ formatCurrency(invoice.total) }}
                                </div>
                                <div v-if="invoice.payments.length > 0" class="text-sm text-green-600 dark:text-green-400">
                                    {{ t('patient.invoices.payments_received', { count: invoice.payments.length }) }}
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <Button variant="outline" size="sm" @click="downloadInvoice(invoice.id)">
                                    <Download class="mr-2 h-4 w-4" />
                                    {{ t('ui.common.download') }}
                                </Button>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Empty State -->
                <Card v-if="invoices.length === 0">
                    <CardContent class="py-12 text-center">
                        <Receipt class="mx-auto h-12 w-12 text-muted-foreground" />
                        <h3 class="mt-4 text-lg font-semibold">{{ t('patient.invoices.no_invoices') }}</h3>
                        <p class="mt-2 text-sm text-muted-foreground">{{ t('patient.invoices.no_invoices_description') }}</p>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
