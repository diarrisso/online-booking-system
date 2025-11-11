import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../wayfinder';
import results from './results';
/**
 * @see \App\Http\Controllers\External\AuthController::login
 * @see app/Http/Controllers/External/AuthController.php:19
 * @route '/partner/login'
 */
export const login = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: login.url(options),
    method: 'get',
});

login.definition = {
    methods: ['get', 'head'],
    url: '/partner/login',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\External\AuthController::login
 * @see app/Http/Controllers/External/AuthController.php:19
 * @route '/partner/login'
 */
login.url = (options?: RouteQueryOptions) => {
    return login.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\External\AuthController::login
 * @see app/Http/Controllers/External/AuthController.php:19
 * @route '/partner/login'
 */
login.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: login.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\External\AuthController::login
 * @see app/Http/Controllers/External/AuthController.php:19
 * @route '/partner/login'
 */
login.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: login.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\External\AuthController::logout
 * @see app/Http/Controllers/External/AuthController.php:75
 * @route '/partner/logout'
 */
export const logout = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
});

logout.definition = {
    methods: ['post'],
    url: '/partner/logout',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\External\AuthController::logout
 * @see app/Http/Controllers/External/AuthController.php:75
 * @route '/partner/logout'
 */
logout.url = (options?: RouteQueryOptions) => {
    return logout.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\External\AuthController::logout
 * @see app/Http/Controllers/External/AuthController.php:75
 * @route '/partner/logout'
 */
logout.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\External\DashboardController::dashboard
 * @see app/Http/Controllers/External/DashboardController.php:16
 * @route '/partner/dashboard'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
});

dashboard.definition = {
    methods: ['get', 'head'],
    url: '/partner/dashboard',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\External\DashboardController::dashboard
 * @see app/Http/Controllers/External/DashboardController.php:16
 * @route '/partner/dashboard'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\External\DashboardController::dashboard
 * @see app/Http/Controllers/External/DashboardController.php:16
 * @route '/partner/dashboard'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\External\DashboardController::dashboard
 * @see app/Http/Controllers/External/DashboardController.php:16
 * @route '/partner/dashboard'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
});

const partner = {
    login: Object.assign(login, login),
    logout: Object.assign(logout, logout),
    dashboard: Object.assign(dashboard, dashboard),
    results: Object.assign(results, results),
};

export default partner;
