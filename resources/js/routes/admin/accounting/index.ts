import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\AccountingExportController::exportInvoices
 * @see app/Http/Controllers/Admin/AccountingExportController.php:12
 * @route '/admin/accounting/export-invoices'
 */
export const exportInvoices = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: exportInvoices.url(options),
    method: 'post',
});

exportInvoices.definition = {
    methods: ['post'],
    url: '/admin/accounting/export-invoices',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\AccountingExportController::exportInvoices
 * @see app/Http/Controllers/Admin/AccountingExportController.php:12
 * @route '/admin/accounting/export-invoices'
 */
exportInvoices.url = (options?: RouteQueryOptions) => {
    return exportInvoices.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AccountingExportController::exportInvoices
 * @see app/Http/Controllers/Admin/AccountingExportController.php:12
 * @route '/admin/accounting/export-invoices'
 */
exportInvoices.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: exportInvoices.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\AccountingExportController::exportPayments
 * @see app/Http/Controllers/Admin/AccountingExportController.php:74
 * @route '/admin/accounting/export-payments'
 */
export const exportPayments = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: exportPayments.url(options),
    method: 'post',
});

exportPayments.definition = {
    methods: ['post'],
    url: '/admin/accounting/export-payments',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\AccountingExportController::exportPayments
 * @see app/Http/Controllers/Admin/AccountingExportController.php:74
 * @route '/admin/accounting/export-payments'
 */
exportPayments.url = (options?: RouteQueryOptions) => {
    return exportPayments.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AccountingExportController::exportPayments
 * @see app/Http/Controllers/Admin/AccountingExportController.php:74
 * @route '/admin/accounting/export-payments'
 */
exportPayments.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: exportPayments.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\AccountingExportController::journalEntries
 * @see app/Http/Controllers/Admin/AccountingExportController.php:143
 * @route '/admin/accounting/journal-entries'
 */
export const journalEntries = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: journalEntries.url(options),
    method: 'post',
});

journalEntries.definition = {
    methods: ['post'],
    url: '/admin/accounting/journal-entries',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\AccountingExportController::journalEntries
 * @see app/Http/Controllers/Admin/AccountingExportController.php:143
 * @route '/admin/accounting/journal-entries'
 */
journalEntries.url = (options?: RouteQueryOptions) => {
    return journalEntries.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AccountingExportController::journalEntries
 * @see app/Http/Controllers/Admin/AccountingExportController.php:143
 * @route '/admin/accounting/journal-entries'
 */
journalEntries.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: journalEntries.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\AccountingExportController::reconciliation
 * @see app/Http/Controllers/Admin/AccountingExportController.php:224
 * @route '/admin/accounting/reconciliation'
 */
export const reconciliation = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: reconciliation.url(options),
    method: 'get',
});

reconciliation.definition = {
    methods: ['get', 'head'],
    url: '/admin/accounting/reconciliation',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\AccountingExportController::reconciliation
 * @see app/Http/Controllers/Admin/AccountingExportController.php:224
 * @route '/admin/accounting/reconciliation'
 */
reconciliation.url = (options?: RouteQueryOptions) => {
    return reconciliation.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AccountingExportController::reconciliation
 * @see app/Http/Controllers/Admin/AccountingExportController.php:224
 * @route '/admin/accounting/reconciliation'
 */
reconciliation.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: reconciliation.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\AccountingExportController::reconciliation
 * @see app/Http/Controllers/Admin/AccountingExportController.php:224
 * @route '/admin/accounting/reconciliation'
 */
reconciliation.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: reconciliation.url(options),
    method: 'head',
});

const accounting = {
    exportInvoices: Object.assign(exportInvoices, exportInvoices),
    exportPayments: Object.assign(exportPayments, exportPayments),
    journalEntries: Object.assign(journalEntries, journalEntries),
    reconciliation: Object.assign(reconciliation, reconciliation),
};

export default accounting;
