import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\External\AuthController::showLoginForm
 * @see app/Http/Controllers/External/AuthController.php:19
 * @route '/partner/login'
 */
export const showLoginForm = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showLoginForm.url(options),
    method: 'get',
});

showLoginForm.definition = {
    methods: ['get', 'head'],
    url: '/partner/login',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\External\AuthController::showLoginForm
 * @see app/Http/Controllers/External/AuthController.php:19
 * @route '/partner/login'
 */
showLoginForm.url = (options?: RouteQueryOptions) => {
    return showLoginForm.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\External\AuthController::showLoginForm
 * @see app/Http/Controllers/External/AuthController.php:19
 * @route '/partner/login'
 */
showLoginForm.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showLoginForm.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\External\AuthController::showLoginForm
 * @see app/Http/Controllers/External/AuthController.php:19
 * @route '/partner/login'
 */
showLoginForm.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showLoginForm.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\External\AuthController::login
 * @see app/Http/Controllers/External/AuthController.php:27
 * @route '/partner/login'
 */
export const login = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: login.url(options),
    method: 'post',
});

login.definition = {
    methods: ['post'],
    url: '/partner/login',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\External\AuthController::login
 * @see app/Http/Controllers/External/AuthController.php:27
 * @route '/partner/login'
 */
login.url = (options?: RouteQueryOptions) => {
    return login.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\External\AuthController::login
 * @see app/Http/Controllers/External/AuthController.php:27
 * @route '/partner/login'
 */
login.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: login.url(options),
    method: 'post',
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

const AuthController = { showLoginForm, login, logout };

export default AuthController;
