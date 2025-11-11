import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::search
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:21
 * @route '/api/mobile/v1/doctor/patients/search'
 */
export const search = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: search.url(options),
    method: 'get',
});

search.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/doctor/patients/search',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::search
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:21
 * @route '/api/mobile/v1/doctor/patients/search'
 */
search.url = (options?: RouteQueryOptions) => {
    return search.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::search
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:21
 * @route '/api/mobile/v1/doctor/patients/search'
 */
search.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: search.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::search
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:21
 * @route '/api/mobile/v1/doctor/patients/search'
 */
search.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: search.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::medicalRecord
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:108
 * @route '/api/mobile/v1/doctor/patients/{patient}/medical-record'
 */
export const medicalRecord = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: medicalRecord.url(args, options),
    method: 'get',
});

medicalRecord.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/doctor/patients/{patient}/medical-record',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::medicalRecord
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:108
 * @route '/api/mobile/v1/doctor/patients/{patient}/medical-record'
 */
medicalRecord.url = (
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

    return medicalRecord.definition.url.replace('{patient}', parsedArgs.patient.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::medicalRecord
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:108
 * @route '/api/mobile/v1/doctor/patients/{patient}/medical-record'
 */
medicalRecord.get = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: medicalRecord.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::medicalRecord
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:108
 * @route '/api/mobile/v1/doctor/patients/{patient}/medical-record'
 */
medicalRecord.head = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: medicalRecord.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::quickPreview
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:250
 * @route '/api/mobile/v1/doctor/patients/{patient}/quick-preview'
 */
export const quickPreview = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: quickPreview.url(args, options),
    method: 'get',
});

quickPreview.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/doctor/patients/{patient}/quick-preview',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::quickPreview
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:250
 * @route '/api/mobile/v1/doctor/patients/{patient}/quick-preview'
 */
quickPreview.url = (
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

    return quickPreview.definition.url.replace('{patient}', parsedArgs.patient.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::quickPreview
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:250
 * @route '/api/mobile/v1/doctor/patients/{patient}/quick-preview'
 */
quickPreview.get = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: quickPreview.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::quickPreview
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:250
 * @route '/api/mobile/v1/doctor/patients/{patient}/quick-preview'
 */
quickPreview.head = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: quickPreview.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::clearCache
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:308
 * @route '/api/mobile/v1/doctor/patients/{patient}/cache'
 */
export const clearCache = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: clearCache.url(args, options),
    method: 'delete',
});

clearCache.definition = {
    methods: ['delete'],
    url: '/api/mobile/v1/doctor/patients/{patient}/cache',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::clearCache
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:308
 * @route '/api/mobile/v1/doctor/patients/{patient}/cache'
 */
clearCache.url = (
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

    return clearCache.definition.url.replace('{patient}', parsedArgs.patient.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::clearCache
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:308
 * @route '/api/mobile/v1/doctor/patients/{patient}/cache'
 */
clearCache.delete = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: clearCache.url(args, options),
    method: 'delete',
});

const patients = {
    search: Object.assign(search, search),
    medicalRecord: Object.assign(medicalRecord, medicalRecord),
    quickPreview: Object.assign(quickPreview, quickPreview),
    clearCache: Object.assign(clearCache, clearCache),
};

export default patients;
