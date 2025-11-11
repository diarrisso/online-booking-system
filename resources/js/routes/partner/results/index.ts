import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\External\LabResultController::index
 * @see app/Http/Controllers/External/LabResultController.php:22
 * @route '/partner/results'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/partner/results',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\External\LabResultController::index
 * @see app/Http/Controllers/External/LabResultController.php:22
 * @route '/partner/results'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\External\LabResultController::index
 * @see app/Http/Controllers/External/LabResultController.php:22
 * @route '/partner/results'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\External\LabResultController::index
 * @see app/Http/Controllers/External/LabResultController.php:22
 * @route '/partner/results'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\External\LabResultController::create
 * @see app/Http/Controllers/External/LabResultController.php:68
 * @route '/partner/results/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/partner/results/create',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\External\LabResultController::create
 * @see app/Http/Controllers/External/LabResultController.php:68
 * @route '/partner/results/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\External\LabResultController::create
 * @see app/Http/Controllers/External/LabResultController.php:68
 * @route '/partner/results/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\External\LabResultController::create
 * @see app/Http/Controllers/External/LabResultController.php:68
 * @route '/partner/results/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\External\LabResultController::store
 * @see app/Http/Controllers/External/LabResultController.php:95
 * @route '/partner/results'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/partner/results',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\External\LabResultController::store
 * @see app/Http/Controllers/External/LabResultController.php:95
 * @route '/partner/results'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\External\LabResultController::store
 * @see app/Http/Controllers/External/LabResultController.php:95
 * @route '/partner/results'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\External\LabResultController::show
 * @see app/Http/Controllers/External/LabResultController.php:143
 * @route '/partner/results/{result}'
 */
export const show = (
    args: { result: number | { id: number } } | [result: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/partner/results/{result}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\External\LabResultController::show
 * @see app/Http/Controllers/External/LabResultController.php:143
 * @route '/partner/results/{result}'
 */
show.url = (args: { result: number | { id: number } } | [result: number | { id: number }] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { result: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { result: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            result: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        result: typeof args.result === 'object' ? args.result.id : args.result,
    };

    return show.definition.url.replace('{result}', parsedArgs.result.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\External\LabResultController::show
 * @see app/Http/Controllers/External/LabResultController.php:143
 * @route '/partner/results/{result}'
 */
show.get = (
    args: { result: number | { id: number } } | [result: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\External\LabResultController::show
 * @see app/Http/Controllers/External/LabResultController.php:143
 * @route '/partner/results/{result}'
 */
show.head = (
    args: { result: number | { id: number } } | [result: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\External\LabResultController::download
 * @see app/Http/Controllers/External/LabResultController.php:177
 * @route '/partner/results/{result}/download'
 */
export const download = (
    args: { result: number | { id: number } } | [result: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});

download.definition = {
    methods: ['get', 'head'],
    url: '/partner/results/{result}/download',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\External\LabResultController::download
 * @see app/Http/Controllers/External/LabResultController.php:177
 * @route '/partner/results/{result}/download'
 */
download.url = (
    args: { result: number | { id: number } } | [result: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { result: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { result: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            result: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        result: typeof args.result === 'object' ? args.result.id : args.result,
    };

    return download.definition.url.replace('{result}', parsedArgs.result.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\External\LabResultController::download
 * @see app/Http/Controllers/External/LabResultController.php:177
 * @route '/partner/results/{result}/download'
 */
download.get = (
    args: { result: number | { id: number } } | [result: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\External\LabResultController::download
 * @see app/Http/Controllers/External/LabResultController.php:177
 * @route '/partner/results/{result}/download'
 */
download.head = (
    args: { result: number | { id: number } } | [result: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: download.url(args, options),
    method: 'head',
});

const results = {
    index: Object.assign(index, index),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    download: Object.assign(download, download),
};

export default results;
