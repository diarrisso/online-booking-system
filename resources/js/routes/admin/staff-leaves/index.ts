import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\StaffLeaveController::index
 * @see app/Http/Controllers/Admin/StaffLeaveController.php:19
 * @route '/admin/staff-leaves'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/staff-leaves',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\StaffLeaveController::index
 * @see app/Http/Controllers/Admin/StaffLeaveController.php:19
 * @route '/admin/staff-leaves'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\StaffLeaveController::index
 * @see app/Http/Controllers/Admin/StaffLeaveController.php:19
 * @route '/admin/staff-leaves'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\StaffLeaveController::index
 * @see app/Http/Controllers/Admin/StaffLeaveController.php:19
 * @route '/admin/staff-leaves'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\StaffLeaveController::store
 * @see app/Http/Controllers/Admin/StaffLeaveController.php:47
 * @route '/admin/staff-leaves'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/staff-leaves',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\StaffLeaveController::store
 * @see app/Http/Controllers/Admin/StaffLeaveController.php:47
 * @route '/admin/staff-leaves'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\StaffLeaveController::store
 * @see app/Http/Controllers/Admin/StaffLeaveController.php:47
 * @route '/admin/staff-leaves'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\StaffLeaveController::approve
 * @see app/Http/Controllers/Admin/StaffLeaveController.php:79
 * @route '/admin/staff-leaves/{leave}/approve'
 */
export const approve = (
    args: { leave: number | { id: number } } | [leave: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: approve.url(args, options),
    method: 'post',
});

approve.definition = {
    methods: ['post'],
    url: '/admin/staff-leaves/{leave}/approve',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\StaffLeaveController::approve
 * @see app/Http/Controllers/Admin/StaffLeaveController.php:79
 * @route '/admin/staff-leaves/{leave}/approve'
 */
approve.url = (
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

    return approve.definition.url.replace('{leave}', parsedArgs.leave.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\StaffLeaveController::approve
 * @see app/Http/Controllers/Admin/StaffLeaveController.php:79
 * @route '/admin/staff-leaves/{leave}/approve'
 */
approve.post = (
    args: { leave: number | { id: number } } | [leave: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: approve.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\StaffLeaveController::reject
 * @see app/Http/Controllers/Admin/StaffLeaveController.php:96
 * @route '/admin/staff-leaves/{leave}/reject'
 */
export const reject = (
    args: { leave: number | { id: number } } | [leave: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: reject.url(args, options),
    method: 'post',
});

reject.definition = {
    methods: ['post'],
    url: '/admin/staff-leaves/{leave}/reject',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\StaffLeaveController::reject
 * @see app/Http/Controllers/Admin/StaffLeaveController.php:96
 * @route '/admin/staff-leaves/{leave}/reject'
 */
reject.url = (args: { leave: number | { id: number } } | [leave: number | { id: number }] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return reject.definition.url.replace('{leave}', parsedArgs.leave.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\StaffLeaveController::reject
 * @see app/Http/Controllers/Admin/StaffLeaveController.php:96
 * @route '/admin/staff-leaves/{leave}/reject'
 */
reject.post = (
    args: { leave: number | { id: number } } | [leave: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: reject.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\StaffLeaveController::destroy
 * @see app/Http/Controllers/Admin/StaffLeaveController.php:115
 * @route '/admin/staff-leaves/{leave}'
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
    url: '/admin/staff-leaves/{leave}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\StaffLeaveController::destroy
 * @see app/Http/Controllers/Admin/StaffLeaveController.php:115
 * @route '/admin/staff-leaves/{leave}'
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
 * @see \App\Http\Controllers\Admin\StaffLeaveController::destroy
 * @see app/Http/Controllers/Admin/StaffLeaveController.php:115
 * @route '/admin/staff-leaves/{leave}'
 */
destroy.delete = (
    args: { leave: number | { id: number } } | [leave: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

const staffLeaves = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    approve: Object.assign(approve, approve),
    reject: Object.assign(reject, reject),
    destroy: Object.assign(destroy, destroy),
};

export default staffLeaves;
