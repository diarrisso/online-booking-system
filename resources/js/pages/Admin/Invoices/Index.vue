<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuTrigger } from '@/components/ui/dropdown-menu';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useDataExportImport } from '@/composables/features/useDataExportImport';
import { useI18n } from '@/composables/features/useI18n';
import { useQueryFilters } from '@/composables/features/useQueryFilters';
import { getStatusColor } from '@/composables/ui/useStatusBadge';
import { useDateFormatter } from '@/composables/utils/useDateFormatter';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { AlertCircle, DollarSign, Download, Eye, FileDown, FileUp, Plus, Receipt, Search, TrendingUp, Upload, X } from 'lucide-vue-next';

const { t } = useI18n();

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

const { exportData, handleFileChange, importData, downloadTemplate, importFile, isImporting, showImportDialog } = useDataExportImport('invoices');

// Query filters with Spatie QueryBuilder integration
const { filters, isLoading, activeFiltersCount, hasActiveFilters, applyFilters, resetFilters } = useQueryFilters({
    defaultPerPage: 20,
    defaultSort: '-issue_date',
});

// Use centralized date/currency formatting and status colors
const { formatCurrency, formatDate } = useDateFormatter();
const getInvoiceStatusColor = (status: string) => getStatusColor('invoice', status);

const getStatusLabel = (status: string) => {
    const labels: Record<string, string> = {
        draft: t('ui.admin.invoices.status_draft'),
        pending: t('ui.admin.invoices.status_pending'),
        partial: t('ui.admin.invoices.status_paid'), // Reusing paid key for partial
        paid: t('ui.admin.invoices.status_paid'),
        overdue: t('ui.admin.invoices.status_overdue'),
        cancelled: t('ui.admin.invoices.status_cancelled'),
    };
    return labels[status] || status;
};

const viewInvoice = (invoiceId: number) => {
    router.visit(route('admin.invoices.show', invoiceId));
};

const downloadInvoice = (invoiceId: number) => {
    window.location.href = route('admin.invoices.download', invoiceId);
};
</script>

<template>
    <Head :title="t('ui.admin.invoices.title')" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.admin.invoices.title') }}</h1>
                    <p class="text-muted-foreground">{{ t('ui.admin.invoices.subtitle') }}</p>
                </div>
                <div class="flex gap-2">
                    <!-- Export Dropdown -->
                    <DropdownMenu>
                        <DropdownMenuTrigger as-child>
                            <Button variant="outline" size="lg">
                                <Download class="mr-2 h-5 w-5" />
                                {{ t('ui.admin.common.import_export.export_button') }}
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end">
                            <DropdownMenuItem @click="exportData('xlsx')">
                                <FileDown class="mr-2 h-4 w-4" />
                                {{ t('ui.admin.common.import_export.export_excel') }}
                            </DropdownMenuItem>
                            <DropdownMenuItem @click="exportData('csv')">
                                <FileDown class="mr-2 h-4 w-4" />
                                {{ t('ui.admin.common.import_export.export_csv') }}
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>

                    <!-- Import Button -->
                    <Button @click="showImportDialog = true" variant="outline" size="lg">
                        <Upload class="mr-2 h-5 w-5" />
                        {{ t('ui.admin.common.import_export.import_button') }}
                    </Button>

                    <!-- Create Button -->
                    <Button @click="router.visit(route('admin.invoices.create'))" size="lg">
                        <Plus class="mr-2 h-5 w-5" />
                        {{ t('ui.admin.invoices.create') }}
                    </Button>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.admin.invoices.total_revenue') }}</CardTitle>
                        <DollarSign class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatCurrency(stats.total_revenue) }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('ui.admin.invoices.total_revenue') }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.admin.invoices.paid_this_month') }}</CardTitle>
                        <TrendingUp class="h-4 w-4 text-green-500 dark:text-green-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatCurrency(stats.paid_this_month) }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('ui.admin.invoices.paid_this_month') }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.admin.invoices.pending_amount') }}</CardTitle>
                        <AlertCircle class="h-4 w-4 text-yellow-500 dark:text-yellow-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatCurrency(stats.pending_amount) }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('ui.admin.invoices.pending_amount') }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.admin.invoices.overdue_amount') }}</CardTitle>
                        <AlertCircle class="h-4 w-4 text-red-500 dark:text-red-400" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatCurrency(stats.overdue_amount) }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('ui.admin.invoices.overdue_amount') }}</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Search -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.actions.search') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="flex gap-4">
                        <div class="flex-1">
                            <div class="relative">
                                <Search class="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
                                <Input
                                    v-model="filters.search"
                                    :placeholder="t('ui.admin.invoices.search_placeholder')"
                                    class="border-gray-300 bg-white pl-8 text-gray-900 placeholder:text-gray-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                                />
                            </div>
                        </div>
                        <Button v-if="hasActiveFilters" @click="resetFilters" variant="outline" class="text-red-600 hover:text-red-700">
                            <X class="mr-2 h-4 w-4" />
                            Reset ({{ activeFiltersCount }})
                        </Button>
                        <!-- Loading indicator -->
                        <div v-if="isLoading" class="flex items-center">
                            <div class="h-4 w-4 animate-spin rounded-full border-2 border-primary border-t-transparent"></div>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Invoices List -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.admin.invoices.invoice_list') }}</CardTitle>
                    <CardDescription> {{ invoices.total }} {{ t('ui.admin.invoices.invoice_count') }} </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div
                            v-for="invoice in invoices.data"
                            :key="invoice.id"
                            class="flex items-center justify-between rounded-lg border p-4 transition-colors hover:bg-accent"
                        >
                            <div class="flex-1 space-y-1">
                                <div class="flex items-center gap-2">
                                    <Receipt class="h-5 w-5 text-blue-500 dark:text-blue-400" />
                                    <p class="text-sm font-medium leading-none">
                                        {{ invoice.invoice_number }}
                                    </p>
                                    <span :class="['rounded px-2 py-1 text-xs', getInvoiceStatusColor(invoice.payment_status)]">
                                        {{ getStatusLabel(invoice.payment_status) }}
                                    </span>
                                </div>
                                <p class="text-sm text-muted-foreground">
                                    <span class="font-medium">{{ t('ui.admin.invoices.patient') }}:</span> {{ invoice.patient.user.name }}
                                </p>
                                <div class="flex gap-4 text-sm text-muted-foreground">
                                    <span
                                        ><span class="font-medium">{{ t('ui.labels.date') }}:</span> {{ formatDate(invoice.issue_date) }}</span
                                    >
                                    <span
                                        ><span class="font-medium">{{ t('ui.admin.invoices.due_date') }}:</span>
                                        {{ formatDate(invoice.due_date) }}</span
                                    >
                                    <span
                                        ><span class="font-medium">{{ t('ui.labels.total') }}:</span> {{ formatCurrency(invoice.total) }}</span
                                    >
                                    <span v-if="invoice.balance > 0" class="text-red-600 dark:text-red-400">
                                        <span class="font-medium">{{ t('ui.admin.invoices.balance') }}:</span> {{ formatCurrency(invoice.balance) }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <Button variant="outline" size="sm" @click="viewInvoice(invoice.id)">
                                    <Eye class="h-4 w-4" />
                                </Button>
                                <Button variant="outline" size="sm" @click="downloadInvoice(invoice.id)">
                                    <Download class="h-4 w-4" />
                                </Button>
                            </div>
                        </div>

                        <div v-if="invoices.data.length === 0" class="py-12 text-center">
                            <Receipt class="mx-auto h-12 w-12 text-muted-foreground" />
                            <h3 class="mt-4 text-lg font-semibold">{{ t('ui.admin.invoices.no_invoices_found') }}</h3>
                            <p class="mt-2 text-sm text-muted-foreground">{{ t('ui.admin.invoices.no_invoices_message') }}</p>
                            <Button class="mt-4" @click="router.visit(route('admin.invoices.create'))">
                                <Plus class="mr-2 h-4 w-4" />
                                {{ t('ui.admin.invoices.create_invoice') }}
                            </Button>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="invoices.last_page > 1" class="mt-6 flex items-center justify-between">
                        <div class="text-sm text-muted-foreground">
                            {{ t('ui.admin.common.page') }} {{ invoices.current_page }} {{ t('ui.admin.common.of') }} {{ invoices.last_page }}
                        </div>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="invoices.current_page === 1"
                                @click="router.visit(route('admin.invoices.index', { page: invoices.current_page - 1 }))"
                            >
                                {{ t('ui.admin.common.previous') }}
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="invoices.current_page === invoices.last_page"
                                @click="router.visit(route('admin.invoices.index', { page: invoices.current_page + 1 }))"
                            >
                                {{ t('ui.admin.common.next') }}
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Import Dialog -->
            <Dialog v-model:open="showImportDialog">
                <DialogContent class="sm:max-w-[500px]">
                    <DialogHeader>
                        <DialogTitle>{{ t('ui.admin.common.import_export.import_invoices_title') }}</DialogTitle>
                        <DialogDescription> {{ t('ui.admin.common.import_export.import_description_invoices') }} </DialogDescription>
                    </DialogHeader>

                    <div class="space-y-4 py-4">
                        <div class="space-y-2">
                            <Label for="import-file">{{ t('ui.admin.common.import_export.file_label') }}</Label>
                            <Input id="import-file" type="file" accept=".xlsx,.csv,.xls" @change="handleFileChange" class="cursor-pointer" />
                            <p class="text-sm text-muted-foreground">{{ t('ui.admin.common.import_export.file_formats') }}</p>
                        </div>

                        <div class="rounded-lg bg-blue-50 p-3 dark:bg-blue-950">
                            <p class="text-sm text-blue-900 dark:text-blue-100">
                                <strong>{{ t('ui.admin.common.import_export.template_section_title') }}</strong>
                                {{ t('ui.admin.common.import_export.template_section_description') }}
                            </p>
                            <Button @click="downloadTemplate" variant="outline" size="sm" class="mt-2">
                                <Download class="mr-2 h-3 w-3" />
                                {{ t('ui.admin.common.import_export.download_template') }}
                            </Button>
                        </div>

                        <div class="rounded-lg bg-orange-50 p-3 dark:bg-orange-950">
                            <div class="flex gap-2">
                                <AlertCircle class="h-5 w-5 text-orange-600" />
                                <div class="text-sm text-orange-900 dark:text-orange-100">
                                    <p class="font-medium">{{ t('ui.admin.common.import_export.warning_title') }}</p>
                                    <ul class="ml-4 mt-1 list-disc space-y-1">
                                        <li>{{ t('ui.admin.common.import_export.warning_duplicates') }}</li>
                                        <li>{{ t('ui.admin.common.import_export.warning_errors') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <DialogFooter>
                        <Button variant="outline" @click="showImportDialog = false"> {{ t('ui.actions.cancel') }} </Button>
                        <Button @click="importData" :disabled="!importFile || isImporting">
                            <FileUp class="mr-2 h-4 w-4" />
                            {{
                                isImporting ? t('ui.admin.common.import_export.import_in_progress') : t('ui.admin.common.import_export.import_button')
                            }}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>
