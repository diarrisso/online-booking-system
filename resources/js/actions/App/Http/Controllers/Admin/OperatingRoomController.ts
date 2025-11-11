import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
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

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::storeSchedule
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:129
 * @route '/admin/operating-rooms/schedule'
 */
export const storeSchedule = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeSchedule.url(options),
    method: 'post',
});

storeSchedule.definition = {
    methods: ['post'],
    url: '/admin/operating-rooms/schedule',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::storeSchedule
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:129
 * @route '/admin/operating-rooms/schedule'
 */
storeSchedule.url = (options?: RouteQueryOptions) => {
    return storeSchedule.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::storeSchedule
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:129
 * @route '/admin/operating-rooms/schedule'
 */
storeSchedule.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeSchedule.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::updateSchedule
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:167
 * @route '/admin/operating-rooms/schedule/{schedule}'
 */
export const updateSchedule = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: updateSchedule.url(args, options),
    method: 'put',
});

updateSchedule.definition = {
    methods: ['put'],
    url: '/admin/operating-rooms/schedule/{schedule}',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::updateSchedule
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:167
 * @route '/admin/operating-rooms/schedule/{schedule}'
 */
updateSchedule.url = (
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

    return updateSchedule.definition.url.replace('{schedule}', parsedArgs.schedule.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::updateSchedule
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:167
 * @route '/admin/operating-rooms/schedule/{schedule}'
 */
updateSchedule.put = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: updateSchedule.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::startSurgery
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:187
 * @route '/admin/operating-rooms/schedule/{schedule}/start'
 */
export const startSurgery = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: startSurgery.url(args, options),
    method: 'post',
});

startSurgery.definition = {
    methods: ['post'],
    url: '/admin/operating-rooms/schedule/{schedule}/start',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::startSurgery
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:187
 * @route '/admin/operating-rooms/schedule/{schedule}/start'
 */
startSurgery.url = (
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

    return startSurgery.definition.url.replace('{schedule}', parsedArgs.schedule.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::startSurgery
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:187
 * @route '/admin/operating-rooms/schedule/{schedule}/start'
 */
startSurgery.post = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: startSurgery.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::completeSurgery
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:206
 * @route '/admin/operating-rooms/schedule/{schedule}/complete'
 */
export const completeSurgery = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: completeSurgery.url(args, options),
    method: 'post',
});

completeSurgery.definition = {
    methods: ['post'],
    url: '/admin/operating-rooms/schedule/{schedule}/complete',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::completeSurgery
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:206
 * @route '/admin/operating-rooms/schedule/{schedule}/complete'
 */
completeSurgery.url = (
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

    return completeSurgery.definition.url.replace('{schedule}', parsedArgs.schedule.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::completeSurgery
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:206
 * @route '/admin/operating-rooms/schedule/{schedule}/complete'
 */
completeSurgery.post = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: completeSurgery.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::cancelSchedule
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:237
 * @route '/admin/operating-rooms/schedule/{schedule}/cancel'
 */
export const cancelSchedule = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: cancelSchedule.url(args, options),
    method: 'post',
});

cancelSchedule.definition = {
    methods: ['post'],
    url: '/admin/operating-rooms/schedule/{schedule}/cancel',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::cancelSchedule
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:237
 * @route '/admin/operating-rooms/schedule/{schedule}/cancel'
 */
cancelSchedule.url = (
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

    return cancelSchedule.definition.url.replace('{schedule}', parsedArgs.schedule.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\OperatingRoomController::cancelSchedule
 * @see app/Http/Controllers/Admin/OperatingRoomController.php:237
 * @route '/admin/operating-rooms/schedule/{schedule}/cancel'
 */
cancelSchedule.post = (
    args: { schedule: number | { id: number } } | [schedule: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: cancelSchedule.url(args, options),
    method: 'post',
});

const OperatingRoomController = { index, store, update, schedule, storeSchedule, updateSchedule, startSurgery, completeSurgery, cancelSchedule };

export default OperatingRoomController;
