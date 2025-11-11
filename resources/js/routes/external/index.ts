import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../wayfinder';
import imaging from './imaging';
import laboratory from './laboratory';
import partner from './partner';
import pharmacy from './pharmacy';
import upload from './upload';
/**
 * @see routes/external.php:59
 * @route '/api/external/health'
 */
export const health = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: health.url(options),
    method: 'get',
});

health.definition = {
    methods: ['get', 'head'],
    url: '/api/external/health',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see routes/external.php:59
 * @route '/api/external/health'
 */
health.url = (options?: RouteQueryOptions) => {
    return health.definition.url + queryParams(options);
};

/**
 * @see routes/external.php:59
 * @route '/api/external/health'
 */
health.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: health.url(options),
    method: 'get',
});

/**
 * @see routes/external.php:59
 * @route '/api/external/health'
 */
health.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: health.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::login
 * @see app/Http/Controllers/External/PartnerPortalController.php:22
 * @route '/partners/login'
 */
export const login = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: login.url(options),
    method: 'get',
});

login.definition = {
    methods: ['get', 'head'],
    url: '/partners/login',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::login
 * @see app/Http/Controllers/External/PartnerPortalController.php:22
 * @route '/partners/login'
 */
login.url = (options?: RouteQueryOptions) => {
    return login.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::login
 * @see app/Http/Controllers/External/PartnerPortalController.php:22
 * @route '/partners/login'
 */
login.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: login.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::login
 * @see app/Http/Controllers/External/PartnerPortalController.php:22
 * @route '/partners/login'
 */
login.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: login.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::authenticate
 * @see app/Http/Controllers/External/PartnerPortalController.php:30
 * @route '/partners/login'
 */
export const authenticate = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: authenticate.url(options),
    method: 'post',
});

authenticate.definition = {
    methods: ['post'],
    url: '/partners/login',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::authenticate
 * @see app/Http/Controllers/External/PartnerPortalController.php:30
 * @route '/partners/login'
 */
authenticate.url = (options?: RouteQueryOptions) => {
    return authenticate.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::authenticate
 * @see app/Http/Controllers/External/PartnerPortalController.php:30
 * @route '/partners/login'
 */
authenticate.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: authenticate.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::dashboard
 * @see app/Http/Controllers/External/PartnerPortalController.php:56
 * @route '/partners/dashboard'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
});

dashboard.definition = {
    methods: ['get', 'head'],
    url: '/partners/dashboard',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::dashboard
 * @see app/Http/Controllers/External/PartnerPortalController.php:56
 * @route '/partners/dashboard'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::dashboard
 * @see app/Http/Controllers/External/PartnerPortalController.php:56
 * @route '/partners/dashboard'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::dashboard
 * @see app/Http/Controllers/External/PartnerPortalController.php:56
 * @route '/partners/dashboard'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::logout
 * @see app/Http/Controllers/External/PartnerPortalController.php:198
 * @route '/partners/logout'
 */
export const logout = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
});

logout.definition = {
    methods: ['post'],
    url: '/partners/logout',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::logout
 * @see app/Http/Controllers/External/PartnerPortalController.php:198
 * @route '/partners/logout'
 */
logout.url = (options?: RouteQueryOptions) => {
    return logout.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::logout
 * @see app/Http/Controllers/External/PartnerPortalController.php:198
 * @route '/partners/logout'
 */
logout.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
});

const external = {
    laboratory: Object.assign(laboratory, laboratory),
    imaging: Object.assign(imaging, imaging),
    pharmacy: Object.assign(pharmacy, pharmacy),
    health: Object.assign(health, health),
    partner: Object.assign(partner, partner),
    login: Object.assign(login, login),
    authenticate: Object.assign(authenticate, authenticate),
    dashboard: Object.assign(dashboard, dashboard),
    upload: Object.assign(upload, upload),
    logout: Object.assign(logout, logout),
};

export default external;
