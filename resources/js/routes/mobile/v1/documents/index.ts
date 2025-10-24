import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::index
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:64
 * @route '/api/mobile/v1/documents'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/documents',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::index
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:64
 * @route '/api/mobile/v1/documents'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::index
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:64
 * @route '/api/mobile/v1/documents'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::index
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:64
 * @route '/api/mobile/v1/documents'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::show
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:88
 * @route '/api/mobile/v1/documents/{id}'
 */
export const show = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/documents/{id}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::show
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:88
 * @route '/api/mobile/v1/documents/{id}'
 */
show.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return show.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::show
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:88
 * @route '/api/mobile/v1/documents/{id}'
 */
show.get = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::show
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:88
 * @route '/api/mobile/v1/documents/{id}'
 */
show.head = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::download
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:130
 * @route '/api/mobile/v1/documents/{id}/download'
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
    url: '/api/mobile/v1/documents/{id}/download',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::download
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:130
 * @route '/api/mobile/v1/documents/{id}/download'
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
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:130
 * @route '/api/mobile/v1/documents/{id}/download'
 */
download.get = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::download
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:130
 * @route '/api/mobile/v1/documents/{id}/download'
 */
download.head = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: download.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::statistics
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:257
 * @route '/api/mobile/v1/documents/statistics'
 */
export const statistics = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
});

statistics.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/documents/statistics',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::statistics
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:257
 * @route '/api/mobile/v1/documents/statistics'
 */
statistics.url = (options?: RouteQueryOptions) => {
    return statistics.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::statistics
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:257
 * @route '/api/mobile/v1/documents/statistics'
 */
statistics.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::statistics
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:257
 * @route '/api/mobile/v1/documents/statistics'
 */
statistics.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: statistics.url(options),
    method: 'head',
});

const documents = {
    index: Object.assign(index, index),
    show: Object.assign(show, show),
    download: Object.assign(download, download),
    statistics: Object.assign(statistics, statistics),
};

export default documents;
