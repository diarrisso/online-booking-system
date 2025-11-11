import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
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
 * @see \App\Http\Controllers\Auth\PhoneAuthController::checkPhone
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:282
 * @route '/phone/check'
 */
export const checkPhone = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: checkPhone.url(options),
    method: 'post',
});

checkPhone.definition = {
    methods: ['post'],
    url: '/phone/check',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::checkPhone
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:282
 * @route '/phone/check'
 */
checkPhone.url = (options?: RouteQueryOptions) => {
    return checkPhone.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::checkPhone
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:282
 * @route '/phone/check'
 */
checkPhone.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: checkPhone.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::getCountries
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:272
 * @route '/phone/countries'
 */
export const getCountries = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getCountries.url(options),
    method: 'get',
});

getCountries.definition = {
    methods: ['get', 'head'],
    url: '/phone/countries',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::getCountries
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:272
 * @route '/phone/countries'
 */
getCountries.url = (options?: RouteQueryOptions) => {
    return getCountries.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::getCountries
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:272
 * @route '/phone/countries'
 */
getCountries.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getCountries.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Auth\PhoneAuthController::getCountries
 * @see app/Http/Controllers/Auth/PhoneAuthController.php:272
 * @route '/phone/countries'
 */
getCountries.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getCountries.url(options),
    method: 'head',
});

const PhoneAuthController = { sendCode, verifyCode, completeRegistration, checkPhone, getCountries };

export default PhoneAuthController;
