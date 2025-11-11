import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Staff\LeaveRequestController::index
 * @see app/Http/Controllers/Staff/LeaveRequestController.php:18
 * @route '/staff/leaves'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/staff/leaves',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Staff\LeaveRequestController::index
 * @see app/Http/Controllers/Staff/LeaveRequestController.php:18
 * @route '/staff/leaves'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Staff\LeaveRequestController::index
 * @see app/Http/Controllers/Staff/LeaveRequestController.php:18
 * @route '/staff/leaves'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Staff\LeaveRequestController::index
 * @see app/Http/Controllers/Staff/LeaveRequestController.php:18
 * @route '/staff/leaves'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Staff\LeaveRequestController::store
 * @see app/Http/Controllers/Staff/LeaveRequestController.php:42
 * @route '/staff/leaves'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/staff/leaves',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Staff\LeaveRequestController::store
 * @see app/Http/Controllers/Staff/LeaveRequestController.php:42
 * @route '/staff/leaves'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Staff\LeaveRequestController::store
 * @see app/Http/Controllers/Staff/LeaveRequestController.php:42
 * @route '/staff/leaves'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Staff\LeaveRequestController::destroy
 * @see app/Http/Controllers/Staff/LeaveRequestController.php:106
 * @route '/staff/leaves/{leave}'
 */
export const destroy = (
    args: { leave: number | { id: number } } | [leave: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/staff/leaves/{leave}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Staff\LeaveRequestController::destroy
 * @see app/Http/Controllers/Staff/LeaveRequestController.php:106
 * @route '/staff/leaves/{leave}'
 */
destroy.url = (
    args: { leave: number | { id: number } } | [leave: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { leave: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { leave: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            leave: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        leave: typeof args.leave === 'object' ? args.leave.id : args.leave,
    };

    return destroy.definition.url.replace('{leave}', parsedArgs.leave.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Staff\LeaveRequestController::destroy
 * @see app/Http/Controllers/Staff/LeaveRequestController.php:106
 * @route '/staff/leaves/{leave}'
 */
destroy.delete = (
    args: { leave: number | { id: number } } | [leave: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

const leaves = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    destroy: Object.assign(destroy, destroy),
};

export default leaves;
