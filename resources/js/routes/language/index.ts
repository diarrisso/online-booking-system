import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\LanguageController::switchMethod
 * @see app/Http/Controllers/Api/LanguageController.php:21
 * @route '/language/switch'
 */
export const switchMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: switchMethod.url(options),
    method: 'post',
});

switchMethod.definition = {
    methods: ['post'],
    url: '/language/switch',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\LanguageController::switchMethod
 * @see app/Http/Controllers/Api/LanguageController.php:21
 * @route '/language/switch'
 */
switchMethod.url = (options?: RouteQueryOptions) => {
    return switchMethod.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\LanguageController::switchMethod
 * @see app/Http/Controllers/Api/LanguageController.php:21
 * @route '/language/switch'
 */
switchMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: switchMethod.url(options),
    method: 'post',
});

const language = {
    switch: Object.assign(switchMethod, switchMethod),
};

export default language;
