import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\AccessLogsController::index
 * @see app/Http/Controllers/Admin/AccessLogsController.php:12
 * @route '/admin/access-logs'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/access-logs',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\AccessLogsController::index
 * @see app/Http/Controllers/Admin/AccessLogsController.php:12
 * @route '/admin/access-logs'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AccessLogsController::index
 * @see app/Http/Controllers/Admin/AccessLogsController.php:12
 * @route '/admin/access-logs'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\AccessLogsController::index
 * @see app/Http/Controllers/Admin/AccessLogsController.php:12
 * @route '/admin/access-logs'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\AccessLogsController::exportMethod
 * @see app/Http/Controllers/Admin/AccessLogsController.php:72
 * @route '/admin/access-logs/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
});

exportMethod.definition = {
    methods: ['get', 'head'],
    url: '/admin/access-logs/export',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\AccessLogsController::exportMethod
 * @see app/Http/Controllers/Admin/AccessLogsController.php:72
 * @route '/admin/access-logs/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AccessLogsController::exportMethod
 * @see app/Http/Controllers/Admin/AccessLogsController.php:72
 * @route '/admin/access-logs/export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\AccessLogsController::exportMethod
 * @see app/Http/Controllers/Admin/AccessLogsController.php:72
 * @route '/admin/access-logs/export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\AccessLogsController::bulkDelete
 * @see app/Http/Controllers/Admin/AccessLogsController.php:166
 * @route '/admin/access-logs/bulk-delete'
 */
export const bulkDelete = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bulkDelete.url(options),
    method: 'post',
});

bulkDelete.definition = {
    methods: ['post'],
    url: '/admin/access-logs/bulk-delete',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\AccessLogsController::bulkDelete
 * @see app/Http/Controllers/Admin/AccessLogsController.php:166
 * @route '/admin/access-logs/bulk-delete'
 */
bulkDelete.url = (options?: RouteQueryOptions) => {
    return bulkDelete.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AccessLogsController::bulkDelete
 * @see app/Http/Controllers/Admin/AccessLogsController.php:166
 * @route '/admin/access-logs/bulk-delete'
 */
bulkDelete.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bulkDelete.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\AccessLogsController::show
 * @see app/Http/Controllers/Admin/AccessLogsController.php:63
 * @route '/admin/access-logs/{accessLog}'
 */
export const show = (
    args: { accessLog: number | { id: number } } | [accessLog: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/admin/access-logs/{accessLog}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\AccessLogsController::show
 * @see app/Http/Controllers/Admin/AccessLogsController.php:63
 * @route '/admin/access-logs/{accessLog}'
 */
show.url = (
    args: { accessLog: number | { id: number } } | [accessLog: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { accessLog: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { accessLog: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            accessLog: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        accessLog: typeof args.accessLog === 'object' ? args.accessLog.id : args.accessLog,
    };

    return show.definition.url.replace('{accessLog}', parsedArgs.accessLog.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AccessLogsController::show
 * @see app/Http/Controllers/Admin/AccessLogsController.php:63
 * @route '/admin/access-logs/{accessLog}'
 */
show.get = (
    args: { accessLog: number | { id: number } } | [accessLog: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\AccessLogsController::show
 * @see app/Http/Controllers/Admin/AccessLogsController.php:63
 * @route '/admin/access-logs/{accessLog}'
 */
show.head = (
    args: { accessLog: number | { id: number } } | [accessLog: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\AccessLogsController::destroy
 * @see app/Http/Controllers/Admin/AccessLogsController.php:157
 * @route '/admin/access-logs/{accessLog}'
 */
export const destroy = (
    args: { accessLog: number | { id: number } } | [accessLog: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/access-logs/{accessLog}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\AccessLogsController::destroy
 * @see app/Http/Controllers/Admin/AccessLogsController.php:157
 * @route '/admin/access-logs/{accessLog}'
 */
destroy.url = (
    args: { accessLog: number | { id: number } } | [accessLog: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { accessLog: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { accessLog: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            accessLog: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        accessLog: typeof args.accessLog === 'object' ? args.accessLog.id : args.accessLog,
    };

    return destroy.definition.url.replace('{accessLog}', parsedArgs.accessLog.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AccessLogsController::destroy
 * @see app/Http/Controllers/Admin/AccessLogsController.php:157
 * @route '/admin/access-logs/{accessLog}'
 */
destroy.delete = (
    args: { accessLog: number | { id: number } } | [accessLog: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

const accessLogs = {
    index: Object.assign(index, index),
    export: Object.assign(exportMethod, exportMethod),
    bulkDelete: Object.assign(bulkDelete, bulkDelete),
    show: Object.assign(show, show),
    destroy: Object.assign(destroy, destroy),
};

export default accessLogs;
