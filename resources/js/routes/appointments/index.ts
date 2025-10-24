import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::confirm
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:315
 * @route '/appointments/confirm/{token}'
 */
export const confirm = (
    args: { token: string | number } | [token: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: confirm.url(args, options),
    method: 'get',
});

confirm.definition = {
    methods: ['get', 'head'],
    url: '/appointments/confirm/{token}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::confirm
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:315
 * @route '/appointments/confirm/{token}'
 */
confirm.url = (args: { token: string | number } | [token: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { token: args };
    }

    if (Array.isArray(args)) {
        args = {
            token: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        token: args.token,
    };

    return confirm.definition.url.replace('{token}', parsedArgs.token.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::confirm
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:315
 * @route '/appointments/confirm/{token}'
 */
confirm.get = (
    args: { token: string | number } | [token: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: confirm.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::confirm
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:315
 * @route '/appointments/confirm/{token}'
 */
confirm.head = (
    args: { token: string | number } | [token: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: confirm.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::index
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:42
 * @route '/appointments/booking'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/appointments/booking',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::index
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:42
 * @route '/appointments/booking'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::index
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:42
 * @route '/appointments/booking'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::index
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:42
 * @route '/appointments/booking'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::create
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:50
 * @route '/appointments'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/appointments',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::create
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:50
 * @route '/appointments'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::create
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:50
 * @route '/appointments'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::create
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:50
 * @route '/appointments'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::store
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:71
 * @route '/appointments/appointment'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/appointments/appointment',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::store
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:71
 * @route '/appointments/appointment'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::store
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:71
 * @route '/appointments/appointment'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

const appointments = {
    confirm: Object.assign(confirm, confirm),
    index: Object.assign(index, index),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
};

export default appointments;
