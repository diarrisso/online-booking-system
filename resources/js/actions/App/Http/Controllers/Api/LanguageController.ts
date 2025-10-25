import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\LanguageController::switchMethod
 * @see app/Http/Controllers/Api/LanguageController.php:21
 * @route '/api/language/switch'
 */
const switchMethod1781a78ece27da01636c892bd7b7bbd5 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: switchMethod1781a78ece27da01636c892bd7b7bbd5.url(options),
    method: 'post',
});

switchMethod1781a78ece27da01636c892bd7b7bbd5.definition = {
    methods: ['post'],
    url: '/api/language/switch',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\LanguageController::switchMethod
 * @see app/Http/Controllers/Api/LanguageController.php:21
 * @route '/api/language/switch'
 */
switchMethod1781a78ece27da01636c892bd7b7bbd5.url = (options?: RouteQueryOptions) => {
    return switchMethod1781a78ece27da01636c892bd7b7bbd5.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\LanguageController::switchMethod
 * @see app/Http/Controllers/Api/LanguageController.php:21
 * @route '/api/language/switch'
 */
switchMethod1781a78ece27da01636c892bd7b7bbd5.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: switchMethod1781a78ece27da01636c892bd7b7bbd5.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\LanguageController::switchMethod
 * @see app/Http/Controllers/Api/LanguageController.php:21
 * @route '/language/switch'
 */
const switchMethod448d6f8d754b1003b2ca891422ab7eec = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: switchMethod448d6f8d754b1003b2ca891422ab7eec.url(options),
    method: 'post',
});

switchMethod448d6f8d754b1003b2ca891422ab7eec.definition = {
    methods: ['post'],
    url: '/language/switch',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\LanguageController::switchMethod
 * @see app/Http/Controllers/Api/LanguageController.php:21
 * @route '/language/switch'
 */
switchMethod448d6f8d754b1003b2ca891422ab7eec.url = (options?: RouteQueryOptions) => {
    return switchMethod448d6f8d754b1003b2ca891422ab7eec.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\LanguageController::switchMethod
 * @see app/Http/Controllers/Api/LanguageController.php:21
 * @route '/language/switch'
 */
switchMethod448d6f8d754b1003b2ca891422ab7eec.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: switchMethod448d6f8d754b1003b2ca891422ab7eec.url(options),
    method: 'post',
});

export const switchMethod = {
    '/api/language/switch': switchMethod1781a78ece27da01636c892bd7b7bbd5,
    '/language/switch': switchMethod448d6f8d754b1003b2ca891422ab7eec,
};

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

const LanguageController = { switchMethod, current, available, switch: switchMethod };

export default LanguageController;
