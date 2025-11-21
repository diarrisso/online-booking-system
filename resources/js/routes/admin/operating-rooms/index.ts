import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
import schedule7539d9 from './schedule';
/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::index
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:24
 * @route '/admin/operating-rooms'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/operating-rooms',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::index
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:24
 * @route '/admin/operating-rooms'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::index
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:24
 * @route '/admin/operating-rooms'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::index
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:24
 * @route '/admin/operating-rooms'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::store
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:53
 * @route '/admin/operating-rooms'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/operating-rooms',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::store
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:53
 * @route '/admin/operating-rooms'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::store
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:53
 * @route '/admin/operating-rooms'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::update
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:77
 * @route '/admin/operating-rooms/{operatingRoom}'
 */
export const update = (
    args: { operatingRoom: number | { id: number } } | [operatingRoom: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/admin/operating-rooms/{operatingRoom}',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::update
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:77
 * @route '/admin/operating-rooms/{operatingRoom}'
 */
update.url = (
    args: { operatingRoom: number | { id: number } } | [operatingRoom: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { operatingRoom: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { operatingRoom: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            operatingRoom: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        operatingRoom: typeof args.operatingRoom === 'object' ? args.operatingRoom.id : args.operatingRoom,
    };

    return update.definition.url.replace('{operatingRoom}', parsedArgs.operatingRoom.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::update
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:77
 * @route '/admin/operating-rooms/{operatingRoom}'
 */
update.put = (
    args: { operatingRoom: number | { id: number } } | [operatingRoom: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::schedule
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:98
 * @route '/admin/operating-rooms/schedule'
 */
export const schedule = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: schedule.url(options),
    method: 'get',
});

schedule.definition = {
    methods: ['get', 'head'],
    url: '/admin/operating-rooms/schedule',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::schedule
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:98
 * @route '/admin/operating-rooms/schedule'
 */
schedule.url = (options?: RouteQueryOptions) => {
    return schedule.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::schedule
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:98
 * @route '/admin/operating-rooms/schedule'
 */
schedule.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: schedule.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::schedule
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:98
 * @route '/admin/operating-rooms/schedule'
 */
schedule.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: schedule.url(options),
    method: 'head',
});

const operatingRooms = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    update: Object.assign(update, update),
    schedule: Object.assign(schedule, schedule7539d9),
};

export default operatingRooms;
