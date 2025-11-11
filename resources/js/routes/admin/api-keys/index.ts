import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::index
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:17
 * @route '/admin/api-keys'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/api-keys',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::index
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:17
 * @route '/admin/api-keys'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::index
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:17
 * @route '/admin/api-keys'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::index
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:17
 * @route '/admin/api-keys'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::store
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:48
 * @route '/admin/api-keys'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/api-keys',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::store
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:48
 * @route '/admin/api-keys'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::store
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:48
 * @route '/admin/api-keys'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::destroy
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:76
 * @route '/admin/api-keys/{id}'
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
    url: '/admin/api-keys/{id}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::destroy
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:76
 * @route '/admin/api-keys/{id}'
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
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::destroy
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:76
 * @route '/admin/api-keys/{id}'
 */
destroy.delete = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::revokeAll
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:91
 * @route '/admin/api-keys/revoke-all'
 */
export const revokeAll = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: revokeAll.url(options),
    method: 'post',
});

revokeAll.definition = {
    methods: ['post'],
    url: '/admin/api-keys/revoke-all',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::revokeAll
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:91
 * @route '/admin/api-keys/revoke-all'
 */
revokeAll.url = (options?: RouteQueryOptions) => {
    return revokeAll.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::revokeAll
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:91
 * @route '/admin/api-keys/revoke-all'
 */
revokeAll.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: revokeAll.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::statistics
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:109
 * @route '/admin/api-keys/statistics'
 */
export const statistics = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
});

statistics.definition = {
    methods: ['get', 'head'],
    url: '/admin/api-keys/statistics',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::statistics
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:109
 * @route '/admin/api-keys/statistics'
 */
statistics.url = (options?: RouteQueryOptions) => {
    return statistics.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::statistics
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:109
 * @route '/admin/api-keys/statistics'
 */
statistics.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::statistics
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:109
 * @route '/admin/api-keys/statistics'
 */
statistics.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: statistics.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::cleanupExpired
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:131
 * @route '/admin/api-keys/cleanup-expired'
 */
export const cleanupExpired = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cleanupExpired.url(options),
    method: 'post',
});

cleanupExpired.definition = {
    methods: ['post'],
    url: '/admin/api-keys/cleanup-expired',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::cleanupExpired
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:131
 * @route '/admin/api-keys/cleanup-expired'
 */
cleanupExpired.url = (options?: RouteQueryOptions) => {
    return cleanupExpired.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ApiKeyManagementController::cleanupExpired
 * @see app/Http/Controllers/Admin/ApiKeyManagementController.php:131
 * @route '/admin/api-keys/cleanup-expired'
 */
cleanupExpired.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cleanupExpired.url(options),
    method: 'post',
});

const apiKeys = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    destroy: Object.assign(destroy, destroy),
    revokeAll: Object.assign(revokeAll, revokeAll),
    statistics: Object.assign(statistics, statistics),
    cleanupExpired: Object.assign(cleanupExpired, cleanupExpired),
};

export default apiKeys;
