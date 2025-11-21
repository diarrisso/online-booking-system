import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Doctor\DashboardController::index
 * @see app/Http/Controllers/Doctor/DashboardController.php:18
 * @route '/doctor/dashboard'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/doctor/dashboard',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Doctor\DashboardController::index
 * @see app/Http/Controllers/Doctor/DashboardController.php:18
 * @route '/doctor/dashboard'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\DashboardController::index
 * @see app/Http/Controllers/Doctor/DashboardController.php:18
 * @route '/doctor/dashboard'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Doctor\DashboardController::index
 * @see app/Http/Controllers/Doctor/DashboardController.php:18
 * @route '/doctor/dashboard'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

const DashboardController = { index };

export default DashboardController;
