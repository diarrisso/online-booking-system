import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::index
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:22
 * @route '/admin/waiting-room'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/waiting-room',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::index
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:22
 * @route '/admin/waiting-room'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::index
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:22
 * @route '/admin/waiting-room'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::index
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:22
 * @route '/admin/waiting-room'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::checkIn
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:100
 * @route '/admin/waiting-room/appointments/{appointment}/check-in'
 */
export const checkIn = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: checkIn.url(args, options),
    method: 'post',
});

checkIn.definition = {
    methods: ['post'],
    url: '/admin/waiting-room/appointments/{appointment}/check-in',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::checkIn
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:100
 * @route '/admin/waiting-room/appointments/{appointment}/check-in'
 */
checkIn.url = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { appointment: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { appointment: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            appointment: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        appointment: typeof args.appointment === 'object' ? args.appointment.id : args.appointment,
    };

    return checkIn.definition.url.replace('{appointment}', parsedArgs.appointment.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::checkIn
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:100
 * @route '/admin/waiting-room/appointments/{appointment}/check-in'
 */
checkIn.post = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: checkIn.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::call
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:165
 * @route '/admin/waiting-room/appointments/{appointment}/call'
 */
export const call = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: call.url(args, options),
    method: 'post',
});

call.definition = {
    methods: ['post'],
    url: '/admin/waiting-room/appointments/{appointment}/call',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::call
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:165
 * @route '/admin/waiting-room/appointments/{appointment}/call'
 */
call.url = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { appointment: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { appointment: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            appointment: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        appointment: typeof args.appointment === 'object' ? args.appointment.id : args.appointment,
    };

    return call.definition.url.replace('{appointment}', parsedArgs.appointment.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::call
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:165
 * @route '/admin/waiting-room/appointments/{appointment}/call'
 */
call.post = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: call.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::complete
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:211
 * @route '/admin/waiting-room/appointments/{appointment}/complete'
 */
export const complete = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: complete.url(args, options),
    method: 'post',
});

complete.definition = {
    methods: ['post'],
    url: '/admin/waiting-room/appointments/{appointment}/complete',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::complete
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:211
 * @route '/admin/waiting-room/appointments/{appointment}/complete'
 */
complete.url = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { appointment: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { appointment: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            appointment: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        appointment: typeof args.appointment === 'object' ? args.appointment.id : args.appointment,
    };

    return complete.definition.url.replace('{appointment}', parsedArgs.appointment.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::complete
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:211
 * @route '/admin/waiting-room/appointments/{appointment}/complete'
 */
complete.post = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: complete.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::noShow
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:251
 * @route '/admin/waiting-room/appointments/{appointment}/no-show'
 */
export const noShow = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: noShow.url(args, options),
    method: 'post',
});

noShow.definition = {
    methods: ['post'],
    url: '/admin/waiting-room/appointments/{appointment}/no-show',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::noShow
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:251
 * @route '/admin/waiting-room/appointments/{appointment}/no-show'
 */
noShow.url = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { appointment: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { appointment: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            appointment: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        appointment: typeof args.appointment === 'object' ? args.appointment.id : args.appointment,
    };

    return noShow.definition.url.replace('{appointment}', parsedArgs.appointment.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::noShow
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:251
 * @route '/admin/waiting-room/appointments/{appointment}/no-show'
 */
noShow.post = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: noShow.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::updateQueue
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:280
 * @route '/admin/waiting-room/update-queue'
 */
export const updateQueue = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateQueue.url(options),
    method: 'post',
});

updateQueue.definition = {
    methods: ['post'],
    url: '/admin/waiting-room/update-queue',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::updateQueue
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:280
 * @route '/admin/waiting-room/update-queue'
 */
updateQueue.url = (options?: RouteQueryOptions) => {
    return updateQueue.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::updateQueue
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:280
 * @route '/admin/waiting-room/update-queue'
 */
updateQueue.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateQueue.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::updatePriority
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:299
 * @route '/admin/waiting-room/{waitingRoom}/priority'
 */
export const updatePriority = (
    args: { waitingRoom: number | { id: number } } | [waitingRoom: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updatePriority.url(args, options),
    method: 'patch',
});

updatePriority.definition = {
    methods: ['patch'],
    url: '/admin/waiting-room/{waitingRoom}/priority',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::updatePriority
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:299
 * @route '/admin/waiting-room/{waitingRoom}/priority'
 */
updatePriority.url = (
    args: { waitingRoom: number | { id: number } } | [waitingRoom: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { waitingRoom: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { waitingRoom: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            waitingRoom: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        waitingRoom: typeof args.waitingRoom === 'object' ? args.waitingRoom.id : args.waitingRoom,
    };

    return updatePriority.definition.url.replace('{waitingRoom}', parsedArgs.waitingRoom.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::updatePriority
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:299
 * @route '/admin/waiting-room/{waitingRoom}/priority'
 */
updatePriority.patch = (
    args: { waitingRoom: number | { id: number } } | [waitingRoom: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updatePriority.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::callNext
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:323
 * @route '/admin/waiting-room/call-next'
 */
export const callNext = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: callNext.url(options),
    method: 'post',
});

callNext.definition = {
    methods: ['post'],
    url: '/admin/waiting-room/call-next',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::callNext
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:323
 * @route '/admin/waiting-room/call-next'
 */
callNext.url = (options?: RouteQueryOptions) => {
    return callNext.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::callNext
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:323
 * @route '/admin/waiting-room/call-next'
 */
callNext.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: callNext.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::stats
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:508
 * @route '/admin/waiting-room/stats'
 */
export const stats = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: stats.url(options),
    method: 'get',
});

stats.definition = {
    methods: ['get', 'head'],
    url: '/admin/waiting-room/stats',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::stats
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:508
 * @route '/admin/waiting-room/stats'
 */
stats.url = (options?: RouteQueryOptions) => {
    return stats.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::stats
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:508
 * @route '/admin/waiting-room/stats'
 */
stats.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: stats.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::stats
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:508
 * @route '/admin/waiting-room/stats'
 */
stats.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: stats.url(options),
    method: 'head',
});

const waitingRoom = {
    index: Object.assign(index, index),
    checkIn: Object.assign(checkIn, checkIn),
    call: Object.assign(call, call),
    complete: Object.assign(complete, complete),
    noShow: Object.assign(noShow, noShow),
    updateQueue: Object.assign(updateQueue, updateQueue),
    updatePriority: Object.assign(updatePriority, updatePriority),
    callNext: Object.assign(callNext, callNext),
    stats: Object.assign(stats, stats),
};

export default waitingRoom;
