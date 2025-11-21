import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Mobile\Doctor\WaitingRoomController::index
 * @see app/Http/Controllers/Api/Mobile/Doctor/WaitingRoomController.php:64
 * @route '/api/mobile/v1/doctor/waiting-room'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/doctor/waiting-room',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\Doctor\WaitingRoomController::index
 * @see app/Http/Controllers/Api/Mobile/Doctor/WaitingRoomController.php:64
 * @route '/api/mobile/v1/doctor/waiting-room'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\Doctor\WaitingRoomController::index
 * @see app/Http/Controllers/Api/Mobile/Doctor/WaitingRoomController.php:64
 * @route '/api/mobile/v1/doctor/waiting-room'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\Doctor\WaitingRoomController::index
 * @see app/Http/Controllers/Api/Mobile/Doctor/WaitingRoomController.php:64
 * @route '/api/mobile/v1/doctor/waiting-room'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\Doctor\WaitingRoomController::call
 * @see app/Http/Controllers/Api/Mobile/Doctor/WaitingRoomController.php:180
 * @route '/api/mobile/v1/doctor/waiting-room/{appointment}/call'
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
    url: '/api/mobile/v1/doctor/waiting-room/{appointment}/call',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\Doctor\WaitingRoomController::call
 * @see app/Http/Controllers/Api/Mobile/Doctor/WaitingRoomController.php:180
 * @route '/api/mobile/v1/doctor/waiting-room/{appointment}/call'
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
 * @see \App\Http\Controllers\Api\Mobile\Doctor\WaitingRoomController::call
 * @see app/Http/Controllers/Api/Mobile/Doctor/WaitingRoomController.php:180
 * @route '/api/mobile/v1/doctor/waiting-room/{appointment}/call'
 */
call.post = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: call.url(args, options),
    method: 'post',
});

const waitingRoom = {
    index: Object.assign(index, index),
    call: Object.assign(call, call),
};

export default waitingRoom;
