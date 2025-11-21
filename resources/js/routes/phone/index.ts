import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../wayfinder';
/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::sendCode
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:25
 * @route '/phone/send-code'
 */
export const sendCode = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendCode.url(options),
    method: 'post',
});

sendCode.definition = {
    methods: ['post'],
    url: '/phone/send-code',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::sendCode
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:25
 * @route '/phone/send-code'
 */
sendCode.url = (options?: RouteQueryOptions) => {
    return sendCode.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::sendCode
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:25
 * @route '/phone/send-code'
 */
sendCode.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendCode.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::verifyCode
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:109
 * @route '/phone/verify-code'
 */
export const verifyCode = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verifyCode.url(options),
    method: 'post',
});

verifyCode.definition = {
    methods: ['post'],
    url: '/phone/verify-code',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::verifyCode
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:109
 * @route '/phone/verify-code'
 */
verifyCode.url = (options?: RouteQueryOptions) => {
    return verifyCode.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::verifyCode
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:109
 * @route '/phone/verify-code'
 */
verifyCode.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verifyCode.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::completeRegistration
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:178
 * @route '/phone/complete-registration'
 */
export const completeRegistration = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: completeRegistration.url(options),
    method: 'post',
});

completeRegistration.definition = {
    methods: ['post'],
    url: '/phone/complete-registration',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::completeRegistration
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:178
 * @route '/phone/complete-registration'
 */
completeRegistration.url = (options?: RouteQueryOptions) => {
    return completeRegistration.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::completeRegistration
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:178
 * @route '/phone/complete-registration'
 */
completeRegistration.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: completeRegistration.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::check
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:282
 * @route '/phone/check'
 */
export const check = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: check.url(options),
    method: 'post',
});

check.definition = {
    methods: ['post'],
    url: '/phone/check',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::check
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:282
 * @route '/phone/check'
 */
check.url = (options?: RouteQueryOptions) => {
    return check.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::check
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:282
 * @route '/phone/check'
 */
check.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: check.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::countries
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:272
 * @route '/phone/countries'
 */
export const countries = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: countries.url(options),
    method: 'get',
});

countries.definition = {
    methods: ['get', 'head'],
    url: '/phone/countries',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::countries
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:272
 * @route '/phone/countries'
 */
countries.url = (options?: RouteQueryOptions) => {
    return countries.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::countries
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:272
 * @route '/phone/countries'
 */
countries.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: countries.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::countries
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:272
 * @route '/phone/countries'
 */
countries.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: countries.url(options),
    method: 'head',
});

/**
 * @see routes/auth.php:50
 * @route '/phone/verify'
 */
export const verify = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: verify.url(options),
    method: 'get',
});

verify.definition = {
    methods: ['get', 'head'],
    url: '/phone/verify',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see routes/auth.php:50
 * @route '/phone/verify'
 */
verify.url = (options?: RouteQueryOptions) => {
    return verify.definition.url + queryParams(options);
};

/**
 * @see routes/auth.php:50
 * @route '/phone/verify'
 */
verify.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: verify.url(options),
    method: 'get',
});

/**
 * @see routes/auth.php:50
 * @route '/phone/verify'
 */
verify.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: verify.url(options),
    method: 'head',
});

/**
 * @see routes/auth.php:61
 * @route '/phone/complete'
 */
export const complete = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: complete.url(options),
    method: 'get',
});

complete.definition = {
    methods: ['get', 'head'],
    url: '/phone/complete',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see routes/auth.php:61
 * @route '/phone/complete'
 */
complete.url = (options?: RouteQueryOptions) => {
    return complete.definition.url + queryParams(options);
};

/**
 * @see routes/auth.php:61
 * @route '/phone/complete'
 */
complete.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: complete.url(options),
    method: 'get',
});

/**
 * @see routes/auth.php:61
 * @route '/phone/complete'
 */
complete.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: complete.url(options),
    method: 'head',
});

const phone = {
    sendCode: Object.assign(sendCode, sendCode),
    verifyCode: Object.assign(verifyCode, verifyCode),
    completeRegistration: Object.assign(completeRegistration, completeRegistration),
    check: Object.assign(check, check),
    countries: Object.assign(countries, countries),
    verify: Object.assign(verify, verify),
    complete: Object.assign(complete, complete),
};

export default phone;
