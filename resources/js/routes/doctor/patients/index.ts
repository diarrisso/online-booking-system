import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Doctor\PatientController::index
 * @see app/Http/Controllers/Doctor/PatientController.php:16
 * @route '/doctor/patients'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/doctor/patients',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Doctor\PatientController::index
 * @see app/Http/Controllers/Doctor/PatientController.php:16
 * @route '/doctor/patients'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\PatientController::index
 * @see app/Http/Controllers/Doctor/PatientController.php:16
 * @route '/doctor/patients'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Doctor\PatientController::index
 * @see app/Http/Controllers/Doctor/PatientController.php:16
 * @route '/doctor/patients'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Doctor\PatientController::show
 * @see app/Http/Controllers/Doctor/PatientController.php:92
 * @route '/doctor/patients/{patient}'
 */
export const show = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/doctor/patients/{patient}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Doctor\PatientController::show
 * @see app/Http/Controllers/Doctor/PatientController.php:92
 * @route '/doctor/patients/{patient}'
 */
show.url = (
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

    return show.definition.url.replace('{patient}', parsedArgs.patient.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\PatientController::show
 * @see app/Http/Controllers/Doctor/PatientController.php:92
 * @route '/doctor/patients/{patient}'
 */
show.get = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Doctor\PatientController::show
 * @see app/Http/Controllers/Doctor/PatientController.php:92
 * @route '/doctor/patients/{patient}'
 */
show.head = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::consultations
 * @see app/Http/Controllers/Doctor/ConsultationController.php:210
 * @route '/doctor/patients/{patient}/consultations'
 */
export const consultations = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: consultations.url(args, options),
    method: 'get',
});

consultations.definition = {
    methods: ['get', 'head'],
    url: '/doctor/patients/{patient}/consultations',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::consultations
 * @see app/Http/Controllers/Doctor/ConsultationController.php:210
 * @route '/doctor/patients/{patient}/consultations'
 */
consultations.url = (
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

    return consultations.definition.url.replace('{patient}', parsedArgs.patient.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::consultations
 * @see app/Http/Controllers/Doctor/ConsultationController.php:210
 * @route '/doctor/patients/{patient}/consultations'
 */
consultations.get = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: consultations.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::consultations
 * @see app/Http/Controllers/Doctor/ConsultationController.php:210
 * @route '/doctor/patients/{patient}/consultations'
 */
consultations.head = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: consultations.url(args, options),
    method: 'head',
});

const patients = {
    index: Object.assign(index, index),
    show: Object.assign(show, show),
    consultations: Object.assign(consultations, consultations),
};

export default patients;
