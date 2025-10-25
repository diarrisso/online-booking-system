import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Doctor\AppointmentController::index
 * @see app/Http/Controllers/Doctor/AppointmentController.php:17
 * @route '/doctor/appointments'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/doctor/appointments',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Doctor\AppointmentController::index
 * @see app/Http/Controllers/Doctor/AppointmentController.php:17
 * @route '/doctor/appointments'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\AppointmentController::index
 * @see app/Http/Controllers/Doctor/AppointmentController.php:17
 * @route '/doctor/appointments'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Doctor\AppointmentController::index
 * @see app/Http/Controllers/Doctor/AppointmentController.php:17
 * @route '/doctor/appointments'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Doctor\AppointmentController::show
 * @see app/Http/Controllers/Doctor/AppointmentController.php:80
 * @route '/doctor/appointments/{appointment}'
 */
export const show = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/doctor/appointments/{appointment}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Doctor\AppointmentController::show
 * @see app/Http/Controllers/Doctor/AppointmentController.php:80
 * @route '/doctor/appointments/{appointment}'
 */
show.url = (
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

    return show.definition.url.replace('{appointment}', parsedArgs.appointment.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\AppointmentController::show
 * @see app/Http/Controllers/Doctor/AppointmentController.php:80
 * @route '/doctor/appointments/{appointment}'
 */
show.get = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Doctor\AppointmentController::show
 * @see app/Http/Controllers/Doctor/AppointmentController.php:80
 * @route '/doctor/appointments/{appointment}'
 */
show.head = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Doctor\AppointmentController::updateStatus
 * @see app/Http/Controllers/Doctor/AppointmentController.php:113
 * @route '/doctor/appointments/{appointment}/status'
 */
export const updateStatus = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateStatus.url(args, options),
    method: 'patch',
});

updateStatus.definition = {
    methods: ['patch'],
    url: '/doctor/appointments/{appointment}/status',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Doctor\AppointmentController::updateStatus
 * @see app/Http/Controllers/Doctor/AppointmentController.php:113
 * @route '/doctor/appointments/{appointment}/status'
 */
updateStatus.url = (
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

    return updateStatus.definition.url.replace('{appointment}', parsedArgs.appointment.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\AppointmentController::updateStatus
 * @see app/Http/Controllers/Doctor/AppointmentController.php:113
 * @route '/doctor/appointments/{appointment}/status'
 */
updateStatus.patch = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateStatus.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Doctor\AppointmentController::agenda
 * @see app/Http/Controllers/Doctor/AppointmentController.php:142
 * @route '/doctor/agenda'
 */
export const agenda = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: agenda.url(options),
    method: 'get',
});

agenda.definition = {
    methods: ['get', 'head'],
    url: '/doctor/agenda',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Doctor\AppointmentController::agenda
 * @see app/Http/Controllers/Doctor/AppointmentController.php:142
 * @route '/doctor/agenda'
 */
agenda.url = (options?: RouteQueryOptions) => {
    return agenda.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\AppointmentController::agenda
 * @see app/Http/Controllers/Doctor/AppointmentController.php:142
 * @route '/doctor/agenda'
 */
agenda.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: agenda.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Doctor\AppointmentController::agenda
 * @see app/Http/Controllers/Doctor/AppointmentController.php:142
 * @route '/doctor/agenda'
 */
agenda.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: agenda.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Doctor\AppointmentController::waitingRoom
 * @see app/Http/Controllers/Doctor/AppointmentController.php:186
 * @route '/doctor/waiting-room'
 */
export const waitingRoom = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: waitingRoom.url(options),
    method: 'get',
});

waitingRoom.definition = {
    methods: ['get', 'head'],
    url: '/doctor/waiting-room',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Doctor\AppointmentController::waitingRoom
 * @see app/Http/Controllers/Doctor/AppointmentController.php:186
 * @route '/doctor/waiting-room'
 */
waitingRoom.url = (options?: RouteQueryOptions) => {
    return waitingRoom.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\AppointmentController::waitingRoom
 * @see app/Http/Controllers/Doctor/AppointmentController.php:186
 * @route '/doctor/waiting-room'
 */
waitingRoom.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: waitingRoom.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Doctor\AppointmentController::waitingRoom
 * @see app/Http/Controllers/Doctor/AppointmentController.php:186
 * @route '/doctor/waiting-room'
 */
waitingRoom.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: waitingRoom.url(options),
    method: 'head',
});

const AppointmentController = { index, show, updateStatus, agenda, waitingRoom };

export default AppointmentController;
