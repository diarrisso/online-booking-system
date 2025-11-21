import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\PatientHistoryController::exportPdf
 * @see app/Http/Controllers/Admin/PatientHistoryController.php:147
 * @route '/admin/patients/{patient}/history/export-pdf'
 */
export const exportPdf = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: exportPdf.url(args, options),
    method: 'get',
});

exportPdf.definition = {
    methods: ['get', 'head'],
    url: '/admin/patients/{patient}/history/export-pdf',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientHistoryController::exportPdf
 * @see app/Http/Controllers/Admin/PatientHistoryController.php:147
 * @route '/admin/patients/{patient}/history/export-pdf'
 */
exportPdf.url = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patient: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { patient: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            patient: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patient: typeof args.patient === 'object' ? args.patient.id : args.patient,
    };

    return exportPdf.definition.url.replace('{patient}', parsedArgs.patient.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientHistoryController::exportPdf
 * @see app/Http/Controllers/Admin/PatientHistoryController.php:147
 * @route '/admin/patients/{patient}/history/export-pdf'
 */
exportPdf.get = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: exportPdf.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientHistoryController::exportPdf
 * @see app/Http/Controllers/Admin/PatientHistoryController.php:147
 * @route '/admin/patients/{patient}/history/export-pdf'
 */
exportPdf.head = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: exportPdf.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PatientHistoryController::exportExcel
 * @see app/Http/Controllers/Admin/PatientHistoryController.php:168
 * @route '/admin/patients/{patient}/history/export-excel'
 */
export const exportExcel = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: exportExcel.url(args, options),
    method: 'get',
});

exportExcel.definition = {
    methods: ['get', 'head'],
    url: '/admin/patients/{patient}/history/export-excel',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientHistoryController::exportExcel
 * @see app/Http/Controllers/Admin/PatientHistoryController.php:168
 * @route '/admin/patients/{patient}/history/export-excel'
 */
exportExcel.url = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patient: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { patient: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            patient: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patient: typeof args.patient === 'object' ? args.patient.id : args.patient,
    };

    return exportExcel.definition.url.replace('{patient}', parsedArgs.patient.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientHistoryController::exportExcel
 * @see app/Http/Controllers/Admin/PatientHistoryController.php:168
 * @route '/admin/patients/{patient}/history/export-excel'
 */
exportExcel.get = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: exportExcel.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientHistoryController::exportExcel
 * @see app/Http/Controllers/Admin/PatientHistoryController.php:168
 * @route '/admin/patients/{patient}/history/export-excel'
 */
exportExcel.head = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: exportExcel.url(args, options),
    method: 'head',
});

const history = {
    exportPdf: Object.assign(exportPdf, exportPdf),
    exportExcel: Object.assign(exportExcel, exportExcel),
};

export default history;
