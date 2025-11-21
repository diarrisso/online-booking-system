import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\StaffScheduleController::index
 * @see app/Http/Controllers/Admin/StaffScheduleController.php:17
 * @route '/admin/staff-schedules'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/staff-schedules',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\StaffScheduleController::index
 * @see app/Http/Controllers/Admin/StaffScheduleController.php:17
 * @route '/admin/staff-schedules'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\StaffScheduleController::index
 * @see app/Http/Controllers/Admin/StaffScheduleController.php:17
 * @route '/admin/staff-schedules'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\StaffScheduleController::index
 * @see app/Http/Controllers/Admin/StaffScheduleController.php:17
 * @route '/admin/staff-schedules'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\StaffScheduleController::store
 * @see app/Http/Controllers/Admin/StaffScheduleController.php:43
 * @route '/admin/staff-schedules'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/staff-schedules',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\StaffScheduleController::store
 * @see app/Http/Controllers/Admin/StaffScheduleController.php:43
 * @route '/admin/staff-schedules'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\StaffScheduleController::store
 * @see app/Http/Controllers/Admin/StaffScheduleController.php:43
 * @route '/admin/staff-schedules'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\StaffScheduleController::update
 * @see app/Http/Controllers/Admin/StaffScheduleController.php:67
 * @route '/admin/staff-schedules/{schedule}'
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
    url: '/admin/staff-schedules/{schedule}',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\StaffScheduleController::update
 * @see app/Http/Controllers/Admin/StaffScheduleController.php:67
 * @route '/admin/staff-schedules/{schedule}'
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
 * @see \App\Http\Controllers\Admin\StaffScheduleController::update
 * @see app/Http/Controllers/Admin/StaffScheduleController.php:67
 * @route '/admin/staff-schedules/{schedule}'
 */
update.put = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\StaffScheduleController::destroy
 * @see app/Http/Controllers/Admin/StaffScheduleController.php:89
 * @route '/admin/staff-schedules/{schedule}'
 */
export const destroy = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/staff-schedules/{schedule}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\StaffScheduleController::destroy
 * @see app/Http/Controllers/Admin/StaffScheduleController.php:89
 * @route '/admin/staff-schedules/{schedule}'
 */
destroy.url = (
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

    return destroy.definition.url.replace('{schedule}', parsedArgs.schedule.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\StaffScheduleController::destroy
 * @see app/Http/Controllers/Admin/StaffScheduleController.php:89
 * @route '/admin/staff-schedules/{schedule}'
 */
destroy.delete = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

const staffSchedules = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
};

export default staffSchedules;
