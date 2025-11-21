import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::index
 * @see app/Http/Controllers/Admin/TimeSlotController.php:25
 * @route '/admin/time-slots'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/time-slots',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::index
 * @see app/Http/Controllers/Admin/TimeSlotController.php:25
 * @route '/admin/time-slots'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::index
 * @see app/Http/Controllers/Admin/TimeSlotController.php:25
 * @route '/admin/time-slots'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::index
 * @see app/Http/Controllers/Admin/TimeSlotController.php:25
 * @route '/admin/time-slots'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::create
 * @see app/Http/Controllers/Admin/TimeSlotController.php:62
 * @route '/admin/time-slots/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/admin/time-slots/create',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::create
 * @see app/Http/Controllers/Admin/TimeSlotController.php:62
 * @route '/admin/time-slots/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::create
 * @see app/Http/Controllers/Admin/TimeSlotController.php:62
 * @route '/admin/time-slots/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::create
 * @see app/Http/Controllers/Admin/TimeSlotController.php:62
 * @route '/admin/time-slots/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::store
 * @see app/Http/Controllers/Admin/TimeSlotController.php:74
 * @route '/admin/time-slots'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/time-slots',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::store
 * @see app/Http/Controllers/Admin/TimeSlotController.php:74
 * @route '/admin/time-slots'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::store
 * @see app/Http/Controllers/Admin/TimeSlotController.php:74
 * @route '/admin/time-slots'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::update
 * @see app/Http/Controllers/Admin/TimeSlotController.php:134
 * @route '/admin/time-slots/{time_slot}'
 */
export const update = (
    args: { time_slot: string | number } | [time_slot: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put', 'patch'],
    url: '/admin/time-slots/{time_slot}',
} satisfies RouteDefinition<['put', 'patch']>;

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::update
 * @see app/Http/Controllers/Admin/TimeSlotController.php:134
 * @route '/admin/time-slots/{time_slot}'
 */
update.url = (args: { time_slot: string | number } | [time_slot: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { time_slot: args };
    }

    if (Array.isArray(args)) {
        args = {
            time_slot: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        time_slot: args.time_slot,
    };

    return update.definition.url.replace('{time_slot}', parsedArgs.time_slot.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::update
 * @see app/Http/Controllers/Admin/TimeSlotController.php:134
 * @route '/admin/time-slots/{time_slot}'
 */
update.put = (
    args: { time_slot: string | number } | [time_slot: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::update
 * @see app/Http/Controllers/Admin/TimeSlotController.php:134
 * @route '/admin/time-slots/{time_slot}'
 */
update.patch = (
    args: { time_slot: string | number } | [time_slot: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::destroy
 * @see app/Http/Controllers/Admin/TimeSlotController.php:188
 * @route '/admin/time-slots/{time_slot}'
 */
export const destroy = (
    args: { time_slot: string | number } | [time_slot: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/time-slots/{time_slot}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::destroy
 * @see app/Http/Controllers/Admin/TimeSlotController.php:188
 * @route '/admin/time-slots/{time_slot}'
 */
destroy.url = (args: { time_slot: string | number } | [time_slot: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { time_slot: args };
    }

    if (Array.isArray(args)) {
        args = {
            time_slot: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        time_slot: args.time_slot,
    };

    return destroy.definition.url.replace('{time_slot}', parsedArgs.time_slot.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::destroy
 * @see app/Http/Controllers/Admin/TimeSlotController.php:188
 * @route '/admin/time-slots/{time_slot}'
 */
destroy.delete = (
    args: { time_slot: string | number } | [time_slot: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::bulkCreate
 * @see app/Http/Controllers/Admin/TimeSlotController.php:229
 * @route '/admin/time-slots/bulk'
 */
export const bulkCreate = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bulkCreate.url(options),
    method: 'post',
});

bulkCreate.definition = {
    methods: ['post'],
    url: '/admin/time-slots/bulk',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::bulkCreate
 * @see app/Http/Controllers/Admin/TimeSlotController.php:229
 * @route '/admin/time-slots/bulk'
 */
bulkCreate.url = (options?: RouteQueryOptions) => {
    return bulkCreate.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\TimeSlotController::bulkCreate
 * @see app/Http/Controllers/Admin/TimeSlotController.php:229
 * @route '/admin/time-slots/bulk'
 */
bulkCreate.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bulkCreate.url(options),
    method: 'post',
});

const TimeSlotController = { index, create, store, update, destroy, bulkCreate };

export default TimeSlotController;
