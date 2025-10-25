import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::index
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:17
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
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:17
 * @route '/admin/waiting-room'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::index
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:17
 * @route '/admin/waiting-room'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::index
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:17
 * @route '/admin/waiting-room'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::checkIn
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:112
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
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:112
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
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:112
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
 * @see \App\Http\Controllers\Admin\WaitingRoomController::callPatient
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:177
 * @route '/admin/waiting-room/appointments/{appointment}/call'
 */
export const callPatient = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: callPatient.url(args, options),
    method: 'post',
});

callPatient.definition = {
    methods: ['post'],
    url: '/admin/waiting-room/appointments/{appointment}/call',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::callPatient
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:177
 * @route '/admin/waiting-room/appointments/{appointment}/call'
 */
callPatient.url = (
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

    return callPatient.definition.url.replace('{appointment}', parsedArgs.appointment.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::callPatient
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:177
 * @route '/admin/waiting-room/appointments/{appointment}/call'
 */
callPatient.post = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: callPatient.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::completeConsultation
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:223
 * @route '/admin/waiting-room/appointments/{appointment}/complete'
 */
export const completeConsultation = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: completeConsultation.url(args, options),
    method: 'post',
});

completeConsultation.definition = {
    methods: ['post'],
    url: '/admin/waiting-room/appointments/{appointment}/complete',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::completeConsultation
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:223
 * @route '/admin/waiting-room/appointments/{appointment}/complete'
 */
completeConsultation.url = (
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

    return completeConsultation.definition.url.replace('{appointment}', parsedArgs.appointment.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::completeConsultation
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:223
 * @route '/admin/waiting-room/appointments/{appointment}/complete'
 */
completeConsultation.post = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: completeConsultation.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::noShow
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:263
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
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:263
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
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:263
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
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:292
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
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:292
 * @route '/admin/waiting-room/update-queue'
 */
updateQueue.url = (options?: RouteQueryOptions) => {
    return updateQueue.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::updateQueue
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:292
 * @route '/admin/waiting-room/update-queue'
 */
updateQueue.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateQueue.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::updatePriority
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:311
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
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:311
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
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:311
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
 * @see \App\Http\Controllers\Admin\WaitingRoomController::callNextPatient
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:335
 * @route '/admin/waiting-room/call-next'
 */
export const callNextPatient = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: callNextPatient.url(options),
    method: 'post',
});

callNextPatient.definition = {
    methods: ['post'],
    url: '/admin/waiting-room/call-next',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::callNextPatient
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:335
 * @route '/admin/waiting-room/call-next'
 */
callNextPatient.url = (options?: RouteQueryOptions) => {
    return callNextPatient.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::callNextPatient
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:335
 * @route '/admin/waiting-room/call-next'
 */
callNextPatient.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: callNextPatient.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::stats
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:520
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
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:520
 * @route '/admin/waiting-room/stats'
 */
stats.url = (options?: RouteQueryOptions) => {
    return stats.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::stats
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:520
 * @route '/admin/waiting-room/stats'
 */
stats.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: stats.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::stats
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:520
 * @route '/admin/waiting-room/stats'
 */
stats.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: stats.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::display
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:403
 * @route '/waiting-room/display'
 */
export const display = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: display.url(options),
    method: 'get',
});

display.definition = {
    methods: ['get', 'head'],
    url: '/waiting-room/display',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::display
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:403
 * @route '/waiting-room/display'
 */
display.url = (options?: RouteQueryOptions) => {
    return display.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::display
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:403
 * @route '/waiting-room/display'
 */
display.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: display.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::display
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:403
 * @route '/waiting-room/display'
 */
display.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: display.url(options),
    method: 'head',
});

const WaitingRoomController = {
    index,
    checkIn,
    callPatient,
    completeConsultation,
    noShow,
    updateQueue,
    updatePriority,
    callNextPatient,
    stats,
    display,
};

export default WaitingRoomController;
