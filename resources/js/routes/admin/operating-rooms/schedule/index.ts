import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::store
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:129
 * @route '/admin/operating-rooms/schedule'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/operating-rooms/schedule',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::store
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:129
 * @route '/admin/operating-rooms/schedule'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::store
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:129
 * @route '/admin/operating-rooms/schedule'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::update
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:167
 * @route '/admin/operating-rooms/schedule/{schedule}'
 */
export const update = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/admin/operating-rooms/schedule/{schedule}',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::update
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:167
 * @route '/admin/operating-rooms/schedule/{schedule}'
 */
update.url = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { schedule: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { schedule: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            schedule: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        schedule: typeof args.schedule === 'object' ? args.schedule.id : args.schedule,
    };

    return update.definition.url.replace('{schedule}', parsedArgs.schedule.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::update
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:167
 * @route '/admin/operating-rooms/schedule/{schedule}'
 */
update.put = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::start
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:187
 * @route '/admin/operating-rooms/schedule/{schedule}/start'
 */
export const start = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: start.url(args, options),
    method: 'post',
});

start.definition = {
    methods: ['post'],
    url: '/admin/operating-rooms/schedule/{schedule}/start',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::start
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:187
 * @route '/admin/operating-rooms/schedule/{schedule}/start'
 */
start.url = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { schedule: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { schedule: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            schedule: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        schedule: typeof args.schedule === 'object' ? args.schedule.id : args.schedule,
    };

    return start.definition.url.replace('{schedule}', parsedArgs.schedule.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::start
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:187
 * @route '/admin/operating-rooms/schedule/{schedule}/start'
 */
start.post = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: start.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::complete
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:206
 * @route '/admin/operating-rooms/schedule/{schedule}/complete'
 */
export const complete = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: complete.url(args, options),
    method: 'post',
});

complete.definition = {
    methods: ['post'],
    url: '/admin/operating-rooms/schedule/{schedule}/complete',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::complete
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:206
 * @route '/admin/operating-rooms/schedule/{schedule}/complete'
 */
complete.url = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { schedule: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { schedule: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            schedule: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        schedule: typeof args.schedule === 'object' ? args.schedule.id : args.schedule,
    };

    return complete.definition.url.replace('{schedule}', parsedArgs.schedule.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::complete
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:206
 * @route '/admin/operating-rooms/schedule/{schedule}/complete'
 */
complete.post = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: complete.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::cancel
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:237
 * @route '/admin/operating-rooms/schedule/{schedule}/cancel'
 */
export const cancel = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: cancel.url(args, options),
    method: 'post',
});

cancel.definition = {
    methods: ['post'],
    url: '/admin/operating-rooms/schedule/{schedule}/cancel',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::cancel
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:237
 * @route '/admin/operating-rooms/schedule/{schedule}/cancel'
 */
cancel.url = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { schedule: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { schedule: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            schedule: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        schedule: typeof args.schedule === 'object' ? args.schedule.id : args.schedule,
    };

    return cancel.definition.url.replace('{schedule}', parsedArgs.schedule.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::cancel
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:237
 * @route '/admin/operating-rooms/schedule/{schedule}/cancel'
 */
cancel.post = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: cancel.url(args, options),
    method: 'post',
});

const schedule = {
    store: Object.assign(store, store),
    update: Object.assign(update, update),
    start: Object.assign(start, start),
    complete: Object.assign(complete, complete),
    cancel: Object.assign(cancel, cancel),
};

export default schedule;
