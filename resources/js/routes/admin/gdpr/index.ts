import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\GdprController::index
 * @see app/Http/Controllers/Admin/GdprController.php:24
 * @route '/admin/gdpr'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/gdpr',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\GdprController::index
 * @see app/Http/Controllers/Admin/GdprController.php:24
 * @route '/admin/gdpr'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\GdprController::index
 * @see app/Http/Controllers/Admin/GdprController.php:24
 * @route '/admin/gdpr'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\GdprController::index
 * @see app/Http/Controllers/Admin/GdprController.php:24
 * @route '/admin/gdpr'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\GdprController::exportData
 * @see app/Http/Controllers/Admin/GdprController.php:32
 * @route '/admin/gdpr/patients/{patient}/export'
 */
export const exportData = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: exportData.url(args, options),
    method: 'post',
});

exportData.definition = {
    methods: ['post'],
    url: '/admin/gdpr/patients/{patient}/export',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\GdprController::exportData
 * @see app/Http/Controllers/Admin/GdprController.php:32
 * @route '/admin/gdpr/patients/{patient}/export'
 */
exportData.url = (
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

    return exportData.definition.url.replace('{patient}', parsedArgs.patient.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\GdprController::exportData
 * @see app/Http/Controllers/Admin/GdprController.php:32
 * @route '/admin/gdpr/patients/{patient}/export'
 */
exportData.post = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: exportData.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\GdprController::deleteAccount
 * @see app/Http/Controllers/Admin/GdprController.php:229
 * @route '/admin/gdpr/patients/{patient}/delete-account'
 */
export const deleteAccount = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: deleteAccount.url(args, options),
    method: 'delete',
});

deleteAccount.definition = {
    methods: ['delete'],
    url: '/admin/gdpr/patients/{patient}/delete-account',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\GdprController::deleteAccount
 * @see app/Http/Controllers/Admin/GdprController.php:229
 * @route '/admin/gdpr/patients/{patient}/delete-account'
 */
deleteAccount.url = (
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

    return deleteAccount.definition.url.replace('{patient}', parsedArgs.patient.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\GdprController::deleteAccount
 * @see app/Http/Controllers/Admin/GdprController.php:229
 * @route '/admin/gdpr/patients/{patient}/delete-account'
 */
deleteAccount.delete = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: deleteAccount.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\GdprController::processingRegistry
 * @see app/Http/Controllers/Admin/GdprController.php:285
 * @route '/admin/gdpr/processing-registry'
 */
export const processingRegistry = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: processingRegistry.url(options),
    method: 'get',
});

processingRegistry.definition = {
    methods: ['get', 'head'],
    url: '/admin/gdpr/processing-registry',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\GdprController::processingRegistry
 * @see app/Http/Controllers/Admin/GdprController.php:285
 * @route '/admin/gdpr/processing-registry'
 */
processingRegistry.url = (options?: RouteQueryOptions) => {
    return processingRegistry.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\GdprController::processingRegistry
 * @see app/Http/Controllers/Admin/GdprController.php:285
 * @route '/admin/gdpr/processing-registry'
 */
processingRegistry.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: processingRegistry.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\GdprController::processingRegistry
 * @see app/Http/Controllers/Admin/GdprController.php:285
 * @route '/admin/gdpr/processing-registry'
 */
processingRegistry.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: processingRegistry.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\GdprController::privacyPolicy
 * @see app/Http/Controllers/Admin/GdprController.php:348
 * @route '/admin/gdpr/privacy-policy'
 */
export const privacyPolicy = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: privacyPolicy.url(options),
    method: 'get',
});

privacyPolicy.definition = {
    methods: ['get', 'head'],
    url: '/admin/gdpr/privacy-policy',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\GdprController::privacyPolicy
 * @see app/Http/Controllers/Admin/GdprController.php:348
 * @route '/admin/gdpr/privacy-policy'
 */
privacyPolicy.url = (options?: RouteQueryOptions) => {
    return privacyPolicy.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\GdprController::privacyPolicy
 * @see app/Http/Controllers/Admin/GdprController.php:348
 * @route '/admin/gdpr/privacy-policy'
 */
privacyPolicy.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: privacyPolicy.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\GdprController::privacyPolicy
 * @see app/Http/Controllers/Admin/GdprController.php:348
 * @route '/admin/gdpr/privacy-policy'
 */
privacyPolicy.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: privacyPolicy.url(options),
    method: 'head',
});

const gdpr = {
    index: Object.assign(index, index),
    exportData: Object.assign(exportData, exportData),
    deleteAccount: Object.assign(deleteAccount, deleteAccount),
    processingRegistry: Object.assign(processingRegistry, processingRegistry),
    privacyPolicy: Object.assign(privacyPolicy, privacyPolicy),
};

export default gdpr;
