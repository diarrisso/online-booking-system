import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
import appointments from './appointments';
import certificates from './certificates';
import doctor from './doctor';
import documents from './documents';
import family from './family';
import invoices from './invoices';
import messages from './messages';
import prescriptions from './prescriptions';
import privacy from './privacy';
import profile from './profile';
import videoConferences from './video-conferences';
/**
 * @see \App\Http\Controllers\Api\Mobile\AuthController::register
 * @see app/Http/Controllers/Api/Mobile/AuthController.php:66
 * @route '/api/mobile/v1/register'
 */
export const register = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: register.url(options),
    method: 'post',
});

register.definition = {
    methods: ['post'],
    url: '/api/mobile/v1/register',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\AuthController::register
 * @see app/Http/Controllers/Api/Mobile/AuthController.php:66
 * @route '/api/mobile/v1/register'
 */
register.url = (options?: RouteQueryOptions) => {
    return register.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\AuthController::register
 * @see app/Http/Controllers/Api/Mobile/AuthController.php:66
 * @route '/api/mobile/v1/register'
 */
register.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: register.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\AuthController::login
 * @see app/Http/Controllers/Api/Mobile/AuthController.php:137
 * @route '/api/mobile/v1/login'
 */
export const login = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: login.url(options),
    method: 'post',
});

login.definition = {
    methods: ['post'],
    url: '/api/mobile/v1/login',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\AuthController::login
 * @see app/Http/Controllers/Api/Mobile/AuthController.php:137
 * @route '/api/mobile/v1/login'
 */
login.url = (options?: RouteQueryOptions) => {
    return login.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\AuthController::login
 * @see app/Http/Controllers/Api/Mobile/AuthController.php:137
 * @route '/api/mobile/v1/login'
 */
login.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: login.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\AuthController::logout
 * @see app/Http/Controllers/Api/Mobile/AuthController.php:176
 * @route '/api/mobile/v1/logout'
 */
export const logout = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
});

logout.definition = {
    methods: ['post'],
    url: '/api/mobile/v1/logout',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\AuthController::logout
 * @see app/Http/Controllers/Api/Mobile/AuthController.php:176
 * @route '/api/mobile/v1/logout'
 */
logout.url = (options?: RouteQueryOptions) => {
    return logout.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\AuthController::logout
 * @see app/Http/Controllers/Api/Mobile/AuthController.php:176
 * @route '/api/mobile/v1/logout'
 */
logout.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\AuthController::me
 * @see app/Http/Controllers/Api/Mobile/AuthController.php:186
 * @route '/api/mobile/v1/me'
 */
export const me = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: me.url(options),
    method: 'get',
});

me.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/me',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\AuthController::me
 * @see app/Http/Controllers/Api/Mobile/AuthController.php:186
 * @route '/api/mobile/v1/me'
 */
me.url = (options?: RouteQueryOptions) => {
    return me.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\AuthController::me
 * @see app/Http/Controllers/Api/Mobile/AuthController.php:186
 * @route '/api/mobile/v1/me'
 */
me.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: me.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\AuthController::me
 * @see app/Http/Controllers/Api/Mobile/AuthController.php:186
 * @route '/api/mobile/v1/me'
 */
me.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: me.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\AuthController::refreshToken
 * @see app/Http/Controllers/Api/Mobile/AuthController.php:200
 * @route '/api/mobile/v1/refresh-token'
 */
export const refreshToken = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: refreshToken.url(options),
    method: 'post',
});

refreshToken.definition = {
    methods: ['post'],
    url: '/api/mobile/v1/refresh-token',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\AuthController::refreshToken
 * @see app/Http/Controllers/Api/Mobile/AuthController.php:200
 * @route '/api/mobile/v1/refresh-token'
 */
refreshToken.url = (options?: RouteQueryOptions) => {
    return refreshToken.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\AuthController::refreshToken
 * @see app/Http/Controllers/Api/Mobile/AuthController.php:200
 * @route '/api/mobile/v1/refresh-token'
 */
refreshToken.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: refreshToken.url(options),
    method: 'post',
});

const v1 = {
    register: Object.assign(register, register),
    login: Object.assign(login, login),
    appointments: Object.assign(appointments, appointments),
    logout: Object.assign(logout, logout),
    me: Object.assign(me, me),
    refreshToken: Object.assign(refreshToken, refreshToken),
    documents: Object.assign(documents, documents),
    prescriptions: Object.assign(prescriptions, prescriptions),
    certificates: Object.assign(certificates, certificates),
    invoices: Object.assign(invoices, invoices),
    profile: Object.assign(profile, profile),
    messages: Object.assign(messages, messages),
    family: Object.assign(family, family),
    videoConferences: Object.assign(videoConferences, videoConferences),
    privacy: Object.assign(privacy, privacy),
    doctor: Object.assign(doctor, doctor),
};

export default v1;
