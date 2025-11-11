import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::doctors
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:387
 * @route '/api/mobile/v1/appointments/doctors'
 */
export const doctors = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: doctors.url(options),
    method: 'get',
});

doctors.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/appointments/doctors',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::doctors
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:387
 * @route '/api/mobile/v1/appointments/doctors'
 */
doctors.url = (options?: RouteQueryOptions) => {
    return doctors.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::doctors
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:387
 * @route '/api/mobile/v1/appointments/doctors'
 */
doctors.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: doctors.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::doctors
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:387
 * @route '/api/mobile/v1/appointments/doctors'
 */
doctors.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: doctors.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::availableSlots
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:336
 * @route '/api/mobile/v1/appointments/available-slots'
 */
export const availableSlots = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: availableSlots.url(options),
    method: 'get',
});

availableSlots.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/appointments/available-slots',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::availableSlots
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:336
 * @route '/api/mobile/v1/appointments/available-slots'
 */
availableSlots.url = (options?: RouteQueryOptions) => {
    return availableSlots.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::availableSlots
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:336
 * @route '/api/mobile/v1/appointments/available-slots'
 */
availableSlots.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: availableSlots.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::availableSlots
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:336
 * @route '/api/mobile/v1/appointments/available-slots'
 */
availableSlots.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: availableSlots.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::index
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:63
 * @route '/api/mobile/v1/appointments'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/appointments',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::index
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:63
 * @route '/api/mobile/v1/appointments'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::index
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:63
 * @route '/api/mobile/v1/appointments'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::index
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:63
 * @route '/api/mobile/v1/appointments'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::store
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:132
 * @route '/api/mobile/v1/appointments'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/api/mobile/v1/appointments',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::store
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:132
 * @route '/api/mobile/v1/appointments'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::store
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:132
 * @route '/api/mobile/v1/appointments'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::show
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:186
 * @route '/api/mobile/v1/appointments/{id}'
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
    url: '/api/mobile/v1/appointments/{id}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::show
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:186
 * @route '/api/mobile/v1/appointments/{id}'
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
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::show
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:186
 * @route '/api/mobile/v1/appointments/{id}'
 */
show.get = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::show
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:186
 * @route '/api/mobile/v1/appointments/{id}'
 */
show.head = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::cancel
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:253
 * @route '/api/mobile/v1/appointments/{id}/cancel'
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
    url: '/api/mobile/v1/appointments/{id}/cancel',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::cancel
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:253
 * @route '/api/mobile/v1/appointments/{id}/cancel'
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
 * @see \App\Http\Controllers\Api\Mobile\AppointmentController::cancel
 * @see app/Http/Controllers/Api/Mobile/AppointmentController.php:253
 * @route '/api/mobile/v1/appointments/{id}/cancel'
 */
cancel.post = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancel.url(args, options),
    method: 'post',
});

const appointments = {
    doctors: Object.assign(doctors, doctors),
    availableSlots: Object.assign(availableSlots, availableSlots),
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    cancel: Object.assign(cancel, cancel),
};

export default appointments;
