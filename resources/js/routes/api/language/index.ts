import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\LanguageController::switchMethod
 * @see app/Http/Controllers/Api/LanguageController.php:21
 * @route '/api/language/switch'
 */
export const switchMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: switchMethod.url(options),
    method: 'post',
});

switchMethod.definition = {
    methods: ['post'],
    url: '/api/language/switch',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\LanguageController::switchMethod
 * @see app/Http/Controllers/Api/LanguageController.php:21
 * @route '/api/language/switch'
 */
switchMethod.url = (options?: RouteQueryOptions) => {
    return switchMethod.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\LanguageController::switchMethod
 * @see app/Http/Controllers/Api/LanguageController.php:21
 * @route '/api/language/switch'
 */
switchMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: switchMethod.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\LanguageController::current
 * @see app/Http/Controllers/Api/LanguageController.php:49
 * @route '/api/language/current'
 */
export const current = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: current.url(options),
    method: 'get',
});

current.definition = {
    methods: ['get', 'head'],
    url: '/api/language/current',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\LanguageController::current
 * @see app/Http/Controllers/Api/LanguageController.php:49
 * @route '/api/language/current'
 */
current.url = (options?: RouteQueryOptions) => {
    return current.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\LanguageController::current
 * @see app/Http/Controllers/Api/LanguageController.php:49
 * @route '/api/language/current'
 */
current.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: current.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\LanguageController::current
 * @see app/Http/Controllers/Api/LanguageController.php:49
 * @route '/api/language/current'
 */
current.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: current.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\LanguageController::available
 * @see app/Http/Controllers/Api/LanguageController.php:60
 * @route '/api/language/available'
 */
export const available = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: available.url(options),
    method: 'get',
});

available.definition = {
    methods: ['get', 'head'],
    url: '/api/language/available',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\LanguageController::available
 * @see app/Http/Controllers/Api/LanguageController.php:60
 * @route '/api/language/available'
 */
available.url = (options?: RouteQueryOptions) => {
    return available.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\LanguageController::available
 * @see app/Http/Controllers/Api/LanguageController.php:60
 * @route '/api/language/available'
 */
available.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: available.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\LanguageController::available
 * @see app/Http/Controllers/Api/LanguageController.php:60
 * @route '/api/language/available'
 */
available.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: available.url(options),
    method: 'head',
});

const language = {
    switch: Object.assign(switchMethod, switchMethod),
    current: Object.assign(current, current),
    available: Object.assign(available, available),
};

export default language;
