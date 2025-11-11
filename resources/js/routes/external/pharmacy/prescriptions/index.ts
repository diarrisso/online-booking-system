import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::dispense
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/pharmacy/prescriptions/{prescriptionId}/dispense'
 */
export const dispense = (
    args: { prescriptionId: string | number } | [prescriptionId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: dispense.url(args, options),
    method: 'post',
});

dispense.definition = {
    methods: ['post'],
    url: '/api/external/pharmacy/prescriptions/{prescriptionId}/dispense',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::dispense
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/pharmacy/prescriptions/{prescriptionId}/dispense'
 */
dispense.url = (args: { prescriptionId: string | number } | [prescriptionId: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { prescriptionId: args };
    }

    if (Array.isArray(args)) {
        args = {
            prescriptionId: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        prescriptionId: args.prescriptionId,
    };

    return dispense.definition.url.replace('{prescriptionId}', parsedArgs.prescriptionId.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::dispense
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/pharmacy/prescriptions/{prescriptionId}/dispense'
 */
dispense.post = (
    args: { prescriptionId: string | number } | [prescriptionId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: dispense.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::pending
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/pharmacy/prescriptions/pending'
 */
export const pending = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pending.url(options),
    method: 'get',
});

pending.definition = {
    methods: ['get', 'head'],
    url: '/api/external/pharmacy/prescriptions/pending',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::pending
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/pharmacy/prescriptions/pending'
 */
pending.url = (options?: RouteQueryOptions) => {
    return pending.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::pending
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/pharmacy/prescriptions/pending'
 */
pending.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pending.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::pending
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/pharmacy/prescriptions/pending'
 */
pending.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pending.url(options),
    method: 'head',
});

const prescriptions = {
    dispense: Object.assign(dispense, dispense),
    pending: Object.assign(pending, pending),
};

export default prescriptions;
