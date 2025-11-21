import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\External\DashboardController::index
 * @see app/Http/Controllers/External/DashboardController.php:16
 * @route '/partner/dashboard'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/partner/dashboard',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\External\DashboardController::index
 * @see app/Http/Controllers/External/DashboardController.php:16
 * @route '/partner/dashboard'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\External\DashboardController::index
 * @see app/Http/Controllers/External/DashboardController.php:16
 * @route '/partner/dashboard'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\External\DashboardController::index
 * @see app/Http/Controllers/External/DashboardController.php:16
 * @route '/partner/dashboard'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

const DashboardController = { index };

export default DashboardController;
