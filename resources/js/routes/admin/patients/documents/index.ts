import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::index
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:66
 * @route '/admin/patients/{patientId}/documents'
 */
export const index = (
    args: { patientId: string | number } | [patientId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/patients/{patientId}/documents',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::index
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:66
 * @route '/admin/patients/{patientId}/documents'
 */
index.url = (args: { patientId: string | number } | [patientId: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patientId: args };
    }

    if (Array.isArray(args)) {
        args = {
            patientId: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patientId: args.patientId,
    };

    return index.definition.url.replace('{patientId}', parsedArgs.patientId.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::index
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:66
 * @route '/admin/patients/{patientId}/documents'
 */
index.get = (
    args: { patientId: string | number } | [patientId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::index
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:66
 * @route '/admin/patients/{patientId}/documents'
 */
index.head = (
    args: { patientId: string | number } | [patientId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: index.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::store
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:85
 * @route '/admin/patients/{patientId}/documents'
 */
export const store = (
    args: { patientId: string | number } | [patientId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/patients/{patientId}/documents',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::store
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:85
 * @route '/admin/patients/{patientId}/documents'
 */
store.url = (args: { patientId: string | number } | [patientId: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patientId: args };
    }

    if (Array.isArray(args)) {
        args = {
            patientId: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patientId: args.patientId,
    };

    return store.definition.url.replace('{patientId}', parsedArgs.patientId.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::store
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:85
 * @route '/admin/patients/{patientId}/documents'
 */
store.post = (
    args: { patientId: string | number } | [patientId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::bulk
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:345
 * @route '/admin/patients/{patientId}/documents/bulk'
 */
export const bulk = (
    args: { patientId: string | number } | [patientId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: bulk.url(args, options),
    method: 'post',
});

bulk.definition = {
    methods: ['post'],
    url: '/admin/patients/{patientId}/documents/bulk',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::bulk
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:345
 * @route '/admin/patients/{patientId}/documents/bulk'
 */
bulk.url = (args: { patientId: string | number } | [patientId: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patientId: args };
    }

    if (Array.isArray(args)) {
        args = {
            patientId: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patientId: args.patientId,
    };

    return bulk.definition.url.replace('{patientId}', parsedArgs.patientId.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::bulk
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:345
 * @route '/admin/patients/{patientId}/documents/bulk'
 */
bulk.post = (
    args: { patientId: string | number } | [patientId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: bulk.url(args, options),
    method: 'post',
});

const documents = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    bulk: Object.assign(bulk, bulk),
};

export default documents;
