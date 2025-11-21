import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::pending
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/imaging/orders/pending'
 */
export const pending = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pending.url(options),
    method: 'get',
});

pending.definition = {
    methods: ['get', 'head'],
    url: '/api/external/imaging/orders/pending',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::pending
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/imaging/orders/pending'
 */
pending.url = (options?: RouteQueryOptions) => {
    return pending.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::pending
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/imaging/orders/pending'
 */
pending.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pending.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::pending
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/imaging/orders/pending'
 */
pending.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pending.url(options),
    method: 'head',
});

const orders = {
    pending: Object.assign(pending, pending),
};

export default orders;
