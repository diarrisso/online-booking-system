import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::pending
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/orders/pending'
 */
export const pending = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pending.url(options),
    method: 'get',
});

pending.definition = {
    methods: ['get', 'head'],
    url: '/api/external/laboratory/orders/pending',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::pending
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/orders/pending'
 */
pending.url = (options?: RouteQueryOptions) => {
    return pending.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::pending
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/orders/pending'
 */
pending.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pending.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::pending
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/orders/pending'
 */
pending.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pending.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::updateStatus
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/orders/{orderId}/status'
 */
export const updateStatus = (
    args: { orderId: string | number } | [orderId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateStatus.url(args, options),
    method: 'patch',
});

updateStatus.definition = {
    methods: ['patch'],
    url: '/api/external/laboratory/orders/{orderId}/status',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::updateStatus
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/orders/{orderId}/status'
 */
updateStatus.url = (args: { orderId: string | number } | [orderId: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { orderId: args };
    }

    if (Array.isArray(args)) {
        args = {
            orderId: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        orderId: args.orderId,
    };

    return updateStatus.definition.url.replace('{orderId}', parsedArgs.orderId.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::updateStatus
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/orders/{orderId}/status'
 */
updateStatus.patch = (
    args: { orderId: string | number } | [orderId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateStatus.url(args, options),
    method: 'patch',
});

const orders = {
    pending: Object.assign(pending, pending),
    updateStatus: Object.assign(updateStatus, updateStatus),
};

export default orders;
