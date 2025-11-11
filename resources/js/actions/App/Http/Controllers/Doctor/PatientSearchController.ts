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
 * @see \App\Http\Controllers\Doctor\PatientSearchController::getMedicalRecord
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:108
 * @route '/api/mobile/v1/doctor/patients/{patient}/medical-record'
 */
export const getMedicalRecord = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: getMedicalRecord.url(args, options),
    method: 'get',
});

getMedicalRecord.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/doctor/patients/{patient}/medical-record',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::getMedicalRecord
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:108
 * @route '/api/mobile/v1/doctor/patients/{patient}/medical-record'
 */
getMedicalRecord.url = (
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

    return getMedicalRecord.definition.url.replace('{patient}', parsedArgs.patient.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::getMedicalRecord
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:108
 * @route '/api/mobile/v1/doctor/patients/{patient}/medical-record'
 */
getMedicalRecord.get = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: getMedicalRecord.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::getMedicalRecord
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:108
 * @route '/api/mobile/v1/doctor/patients/{patient}/medical-record'
 */
getMedicalRecord.head = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: getMedicalRecord.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::getQuickPreview
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:250
 * @route '/api/mobile/v1/doctor/patients/{patient}/quick-preview'
 */
export const getQuickPreview = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: getQuickPreview.url(args, options),
    method: 'get',
});

getQuickPreview.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/doctor/patients/{patient}/quick-preview',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::getQuickPreview
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:250
 * @route '/api/mobile/v1/doctor/patients/{patient}/quick-preview'
 */
getQuickPreview.url = (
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

    return getQuickPreview.definition.url.replace('{patient}', parsedArgs.patient.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::getQuickPreview
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:250
 * @route '/api/mobile/v1/doctor/patients/{patient}/quick-preview'
 */
getQuickPreview.get = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: getQuickPreview.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Doctor\PatientSearchController::getQuickPreview
 * @see app/Http/Controllers/Doctor/PatientSearchController.php:250
 * @route '/api/mobile/v1/doctor/patients/{patient}/quick-preview'
 */
getQuickPreview.head = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: getQuickPreview.url(args, options),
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

const PatientSearchController = { search, getMedicalRecord, getQuickPreview, clearCache };

export default PatientSearchController;
