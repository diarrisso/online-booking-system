import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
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
 * @see \App\Http\Controllers\External\PartnerPortalController::uploadForm
 * @see app/Http/Controllers/External/PartnerPortalController.php:101
 * @route '/partners/upload'
 */
export const uploadForm = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: uploadForm.url(options),
    method: 'get',
});

uploadForm.definition = {
    methods: ['get', 'head'],
    url: '/partners/upload',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::uploadForm
 * @see app/Http/Controllers/External/PartnerPortalController.php:101
 * @route '/partners/upload'
 */
uploadForm.url = (options?: RouteQueryOptions) => {
    return uploadForm.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::uploadForm
 * @see app/Http/Controllers/External/PartnerPortalController.php:101
 * @route '/partners/upload'
 */
uploadForm.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: uploadForm.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::uploadForm
 * @see app/Http/Controllers/External/PartnerPortalController.php:101
 * @route '/partners/upload'
 */
uploadForm.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: uploadForm.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::uploadResults
 * @see app/Http/Controllers/External/PartnerPortalController.php:129
 * @route '/partners/upload'
 */
export const uploadResults = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: uploadResults.url(options),
    method: 'post',
});

uploadResults.definition = {
    methods: ['post'],
    url: '/partners/upload',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::uploadResults
 * @see app/Http/Controllers/External/PartnerPortalController.php:129
 * @route '/partners/upload'
 */
uploadResults.url = (options?: RouteQueryOptions) => {
    return uploadResults.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::uploadResults
 * @see app/Http/Controllers/External/PartnerPortalController.php:129
 * @route '/partners/upload'
 */
uploadResults.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: uploadResults.url(options),
    method: 'post',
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

const PartnerPortalController = { login, authenticate, dashboard, uploadForm, uploadResults, logout };

export default PartnerPortalController;
