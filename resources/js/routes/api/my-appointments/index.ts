import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::index
 * @see app/Http/Controllers/Api/UserAppointmentController.php:23
 * @route '/api/my-appointments'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/api/my-appointments',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::index
 * @see app/Http/Controllers/Api/UserAppointmentController.php:23
 * @route '/api/my-appointments'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::index
 * @see app/Http/Controllers/Api/UserAppointmentController.php:23
 * @route '/api/my-appointments'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::index
 * @see app/Http/Controllers/Api/UserAppointmentController.php:23
 * @route '/api/my-appointments'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::statistics
 * @see app/Http/Controllers/Api/UserAppointmentController.php:286
 * @route '/api/my-appointments/statistics'
 */
export const statistics = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
});

statistics.definition = {
    methods: ['get', 'head'],
    url: '/api/my-appointments/statistics',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::statistics
 * @see app/Http/Controllers/Api/UserAppointmentController.php:286
 * @route '/api/my-appointments/statistics'
 */
statistics.url = (options?: RouteQueryOptions) => {
    return statistics.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::statistics
 * @see app/Http/Controllers/Api/UserAppointmentController.php:286
 * @route '/api/my-appointments/statistics'
 */
statistics.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::statistics
 * @see app/Http/Controllers/Api/UserAppointmentController.php:286
 * @route '/api/my-appointments/statistics'
 */
statistics.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: statistics.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::availableSlots
 * @see app/Http/Controllers/Api/UserAppointmentController.php:263
 * @route '/api/my-appointments/available-slots'
 */
export const availableSlots = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: availableSlots.url(options),
    method: 'get',
});

availableSlots.definition = {
    methods: ['get', 'head'],
    url: '/api/my-appointments/available-slots',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::availableSlots
 * @see app/Http/Controllers/Api/UserAppointmentController.php:263
 * @route '/api/my-appointments/available-slots'
 */
availableSlots.url = (options?: RouteQueryOptions) => {
    return availableSlots.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::availableSlots
 * @see app/Http/Controllers/Api/UserAppointmentController.php:263
 * @route '/api/my-appointments/available-slots'
 */
availableSlots.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: availableSlots.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::availableSlots
 * @see app/Http/Controllers/Api/UserAppointmentController.php:263
 * @route '/api/my-appointments/available-slots'
 */
availableSlots.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: availableSlots.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::show
 * @see app/Http/Controllers/Api/UserAppointmentController.php:57
 * @route '/api/my-appointments/{id}'
 */
export const show = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/api/my-appointments/{id}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::show
 * @see app/Http/Controllers/Api/UserAppointmentController.php:57
 * @route '/api/my-appointments/{id}'
 */
show.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args };
    }

    if (Array.isArray(args)) {
        args = {
            id: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        id: args.id,
    };

    return show.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::show
 * @see app/Http/Controllers/Api/UserAppointmentController.php:57
 * @route '/api/my-appointments/{id}'
 */
show.get = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::show
 * @see app/Http/Controllers/Api/UserAppointmentController.php:57
 * @route '/api/my-appointments/{id}'
 */
show.head = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::update
 * @see app/Http/Controllers/Api/UserAppointmentController.php:88
 * @route '/api/my-appointments/{id}'
 */
export const update = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/api/my-appointments/{id}',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::update
 * @see app/Http/Controllers/Api/UserAppointmentController.php:88
 * @route '/api/my-appointments/{id}'
 */
update.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args };
    }

    if (Array.isArray(args)) {
        args = {
            id: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        id: args.id,
    };

    return update.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::update
 * @see app/Http/Controllers/Api/UserAppointmentController.php:88
 * @route '/api/my-appointments/{id}'
 */
update.put = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::cancel
 * @see app/Http/Controllers/Api/UserAppointmentController.php:188
 * @route '/api/my-appointments/{id}/cancel'
 */
export const cancel = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: cancel.url(args, options),
    method: 'post',
});

cancel.definition = {
    methods: ['post'],
    url: '/api/my-appointments/{id}/cancel',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::cancel
 * @see app/Http/Controllers/Api/UserAppointmentController.php:188
 * @route '/api/my-appointments/{id}/cancel'
 */
cancel.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args };
    }

    if (Array.isArray(args)) {
        args = {
            id: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        id: args.id,
    };

    return cancel.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\UserAppointmentController::cancel
 * @see app/Http/Controllers/Api/UserAppointmentController.php:188
 * @route '/api/my-appointments/{id}/cancel'
 */
cancel.post = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancel.url(args, options),
    method: 'post',
});

const myAppointments = {
    index: Object.assign(index, index),
    statistics: Object.assign(statistics, statistics),
    availableSlots: Object.assign(availableSlots, availableSlots),
    show: Object.assign(show, show),
    update: Object.assign(update, update),
    cancel: Object.assign(cancel, cancel),
};

export default myAppointments;
