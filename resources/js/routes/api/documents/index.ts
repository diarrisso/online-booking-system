import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::index
 * @see app/Http/Controllers/Api/PatientDocumentController.php:26
 * @route '/api/documents'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/api/documents',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::index
 * @see app/Http/Controllers/Api/PatientDocumentController.php:26
 * @route '/api/documents'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::index
 * @see app/Http/Controllers/Api/PatientDocumentController.php:26
 * @route '/api/documents'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::index
 * @see app/Http/Controllers/Api/PatientDocumentController.php:26
 * @route '/api/documents'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::store
 * @see app/Http/Controllers/Api/PatientDocumentController.php:75
 * @route '/api/documents'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/api/documents',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::store
 * @see app/Http/Controllers/Api/PatientDocumentController.php:75
 * @route '/api/documents'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::store
 * @see app/Http/Controllers/Api/PatientDocumentController.php:75
 * @route '/api/documents'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::statistics
 * @see app/Http/Controllers/Api/PatientDocumentController.php:265
 * @route '/api/documents/statistics'
 */
export const statistics = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
});

statistics.definition = {
    methods: ['get', 'head'],
    url: '/api/documents/statistics',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::statistics
 * @see app/Http/Controllers/Api/PatientDocumentController.php:265
 * @route '/api/documents/statistics'
 */
statistics.url = (options?: RouteQueryOptions) => {
    return statistics.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::statistics
 * @see app/Http/Controllers/Api/PatientDocumentController.php:265
 * @route '/api/documents/statistics'
 */
statistics.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::statistics
 * @see app/Http/Controllers/Api/PatientDocumentController.php:265
 * @route '/api/documents/statistics'
 */
statistics.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: statistics.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::show
 * @see app/Http/Controllers/Api/PatientDocumentController.php:160
 * @route '/api/documents/{id}'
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
    url: '/api/documents/{id}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::show
 * @see app/Http/Controllers/Api/PatientDocumentController.php:160
 * @route '/api/documents/{id}'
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
 * @see \App\Http\Controllers\Api\PatientDocumentController::show
 * @see app/Http/Controllers/Api/PatientDocumentController.php:160
 * @route '/api/documents/{id}'
 */
show.get = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::show
 * @see app/Http/Controllers/Api/PatientDocumentController.php:160
 * @route '/api/documents/{id}'
 */
show.head = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::download
 * @see app/Http/Controllers/Api/PatientDocumentController.php:184
 * @route '/api/documents/{id}/download'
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
    url: '/api/documents/{id}/download',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::download
 * @see app/Http/Controllers/Api/PatientDocumentController.php:184
 * @route '/api/documents/{id}/download'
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
 * @see \App\Http\Controllers\Api\PatientDocumentController::download
 * @see app/Http/Controllers/Api/PatientDocumentController.php:184
 * @route '/api/documents/{id}/download'
 */
download.get = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::download
 * @see app/Http/Controllers/Api/PatientDocumentController.php:184
 * @route '/api/documents/{id}/download'
 */
download.head = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: download.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::destroy
 * @see app/Http/Controllers/Api/PatientDocumentController.php:221
 * @route '/api/documents/{id}'
 */
export const destroy = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/api/documents/{id}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::destroy
 * @see app/Http/Controllers/Api/PatientDocumentController.php:221
 * @route '/api/documents/{id}'
 */
destroy.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return destroy.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\PatientDocumentController::destroy
 * @see app/Http/Controllers/Api/PatientDocumentController.php:221
 * @route '/api/documents/{id}'
 */
destroy.delete = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

const documents = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    statistics: Object.assign(statistics, statistics),
    show: Object.assign(show, show),
    download: Object.assign(download, download),
    destroy: Object.assign(destroy, destroy),
};

export default documents;
