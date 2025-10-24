import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::index
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:152
 * @route '/api/mobile/v1/prescriptions'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/prescriptions',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::index
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:152
 * @route '/api/mobile/v1/prescriptions'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::index
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:152
 * @route '/api/mobile/v1/prescriptions'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::index
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:152
 * @route '/api/mobile/v1/prescriptions'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::download
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:167
 * @route '/api/mobile/v1/prescriptions/{id}/download'
 */
export const download = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});

download.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/prescriptions/{id}/download',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::download
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:167
 * @route '/api/mobile/v1/prescriptions/{id}/download'
 */
download.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args };
    }

    if (Array.isArray(args)) {
        args = {
            id: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        id: args.id,
    };

    return download.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::download
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:167
 * @route '/api/mobile/v1/prescriptions/{id}/download'
 */
download.get = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::download
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:167
 * @route '/api/mobile/v1/prescriptions/{id}/download'
 */
download.head = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: download.url(args, options),
    method: 'head',
});

const prescriptions = {
    index: Object.assign(index, index),
    download: Object.assign(download, download),
};

export default prescriptions;
