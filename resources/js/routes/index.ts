import { applyUrlDefaults, queryParams, validateParameters, type RouteDefinition, type RouteQueryOptions } from './../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Auth\AuthenticatedSessionController::login
 * @see app/Http/Controllers/Api/Auth/AuthenticatedSessionController.php:19
 * @route '/login'
 */
export const login = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: login.url(options),
    method: 'get',
});

login.definition = {
    methods: ['get', 'head'],
    url: '/login',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Auth\AuthenticatedSessionController::login
 * @see app/Http/Controllers/Api/Auth/AuthenticatedSessionController.php:19
 * @route '/login'
 */
login.url = (options?: RouteQueryOptions) => {
    return login.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Auth\AuthenticatedSessionController::login
 * @see app/Http/Controllers/Api/Auth/AuthenticatedSessionController.php:19
 * @route '/login'
 */
login.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: login.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Auth\AuthenticatedSessionController::login
 * @see app/Http/Controllers/Api/Auth/AuthenticatedSessionController.php:19
 * @route '/login'
 */
login.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: login.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Auth\AuthenticatedSessionController::logout
 * @see app/Http/Controllers/Api/Auth/AuthenticatedSessionController.php:42
 * @route '/logout'
 */
export const logout = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
});

logout.definition = {
    methods: ['post'],
    url: '/logout',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Auth\AuthenticatedSessionController::logout
 * @see app/Http/Controllers/Api/Auth/AuthenticatedSessionController.php:42
 * @route '/logout'
 */
logout.url = (options?: RouteQueryOptions) => {
    return logout.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Auth\AuthenticatedSessionController::logout
 * @see app/Http/Controllers/Api/Auth/AuthenticatedSessionController.php:42
 * @route '/logout'
 */
logout.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Auth\RegisteredUserController::register
 * @see app/Http/Controllers/Api/Auth/RegisteredUserController.php:24
 * @route '/register'
 */
export const register = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: register.url(options),
    method: 'get',
});

register.definition = {
    methods: ['get', 'head'],
    url: '/register',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Auth\RegisteredUserController::register
 * @see app/Http/Controllers/Api/Auth/RegisteredUserController.php:24
 * @route '/register'
 */
register.url = (options?: RouteQueryOptions) => {
    return register.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Auth\RegisteredUserController::register
 * @see app/Http/Controllers/Api/Auth/RegisteredUserController.php:24
 * @route '/register'
 */
register.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: register.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Auth\RegisteredUserController::register
 * @see app/Http/Controllers/Api/Auth/RegisteredUserController.php:24
 * @route '/register'
 */
register.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: register.url(options),
    method: 'head',
});

/**
 * @see \Laravel\Telescope\Http\Controllers\HomeController::telescope
 * @see vendor/laravel/telescope/src/Http/Controllers/HomeController.php:15
 * @route '/telescope/{view?}'
 */
export const telescope = (
    args?: { view?: string | number } | [view: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: telescope.url(args, options),
    method: 'get',
});

telescope.definition = {
    methods: ['get', 'head'],
    url: '/telescope/{view?}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \Laravel\Telescope\Http\Controllers\HomeController::telescope
 * @see vendor/laravel/telescope/src/Http/Controllers/HomeController.php:15
 * @route '/telescope/{view?}'
 */
telescope.url = (args?: { view?: string | number } | [view: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { view: args };
    }

    if (Array.isArray(args)) {
        args = {
            view: args[0],
        };
    }

    args = applyUrlDefaults(args);

    validateParameters(args, ['view']);

    const parsedArgs = {
        view: args?.view,
    };

    return telescope.definition.url.replace('{view?}', parsedArgs.view?.toString() ?? '').replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \Laravel\Telescope\Http\Controllers\HomeController::telescope
 * @see vendor/laravel/telescope/src/Http/Controllers/HomeController.php:15
 * @route '/telescope/{view?}'
 */
telescope.get = (
    args?: { view?: string | number } | [view: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: telescope.url(args, options),
    method: 'get',
});

/**
 * @see \Laravel\Telescope\Http\Controllers\HomeController::telescope
 * @see vendor/laravel/telescope/src/Http/Controllers/HomeController.php:15
 * @route '/telescope/{view?}'
 */
telescope.head = (
    args?: { view?: string | number } | [view: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: telescope.url(args, options),
    method: 'head',
});

/**
 * @see routes/web.php:10
 * @route '/'
 */
export const home = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: home.url(options),
    method: 'get',
});

home.definition = {
    methods: ['get', 'head'],
    url: '/',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see routes/web.php:10
 * @route '/'
 */
home.url = (options?: RouteQueryOptions) => {
    return home.definition.url + queryParams(options);
};

/**
 * @see routes/web.php:10
 * @route '/'
 */
home.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: home.url(options),
    method: 'get',
});

/**
 * @see routes/web.php:10
 * @route '/'
 */
home.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: home.url(options),
    method: 'head',
});

/**
 * @see routes/web.php:15
 * @route '/offline'
 */
export const offline = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: offline.url(options),
    method: 'get',
});

offline.definition = {
    methods: ['get', 'head'],
    url: '/offline',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see routes/web.php:15
 * @route '/offline'
 */
offline.url = (options?: RouteQueryOptions) => {
    return offline.definition.url + queryParams(options);
};

/**
 * @see routes/web.php:15
 * @route '/offline'
 */
offline.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: offline.url(options),
    method: 'get',
});

/**
 * @see routes/web.php:15
 * @route '/offline'
 */
offline.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: offline.url(options),
    method: 'head',
});

/**
 * @see routes/web.php:20
 * @route '/features'
 */
export const features = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: features.url(options),
    method: 'get',
});

features.definition = {
    methods: ['get', 'head'],
    url: '/features',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see routes/web.php:20
 * @route '/features'
 */
features.url = (options?: RouteQueryOptions) => {
    return features.definition.url + queryParams(options);
};

/**
 * @see routes/web.php:20
 * @route '/features'
 */
features.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: features.url(options),
    method: 'get',
});

/**
 * @see routes/web.php:20
 * @route '/features'
 */
features.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: features.url(options),
    method: 'head',
});

/**
 * @see routes/web.php:24
 * @route '/about'
 */
export const about = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: about.url(options),
    method: 'get',
});

about.definition = {
    methods: ['get', 'head'],
    url: '/about',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see routes/web.php:24
 * @route '/about'
 */
about.url = (options?: RouteQueryOptions) => {
    return about.definition.url + queryParams(options);
};

/**
 * @see routes/web.php:24
 * @route '/about'
 */
about.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: about.url(options),
    method: 'get',
});

/**
 * @see routes/web.php:24
 * @route '/about'
 */
about.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: about.url(options),
    method: 'head',
});

/**
 * @see routes/web.php:28
 * @route '/pricing'
 */
export const pricing = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pricing.url(options),
    method: 'get',
});

pricing.definition = {
    methods: ['get', 'head'],
    url: '/pricing',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see routes/web.php:28
 * @route '/pricing'
 */
pricing.url = (options?: RouteQueryOptions) => {
    return pricing.definition.url + queryParams(options);
};

/**
 * @see routes/web.php:28
 * @route '/pricing'
 */
pricing.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pricing.url(options),
    method: 'get',
});

/**
 * @see routes/web.php:28
 * @route '/pricing'
 */
pricing.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pricing.url(options),
    method: 'head',
});

/**
 * @see routes/web.php:32
 * @route '/contact'
 */
export const contact = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: contact.url(options),
    method: 'get',
});

contact.definition = {
    methods: ['get', 'head'],
    url: '/contact',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see routes/web.php:32
 * @route '/contact'
 */
contact.url = (options?: RouteQueryOptions) => {
    return contact.definition.url + queryParams(options);
};

/**
 * @see routes/web.php:32
 * @route '/contact'
 */
contact.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: contact.url(options),
    method: 'get',
});

/**
 * @see routes/web.php:32
 * @route '/contact'
 */
contact.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: contact.url(options),
    method: 'head',
});

/**
 * @see routes/web.php:38
 * @route '/dashboard'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
});

dashboard.definition = {
    methods: ['get', 'head'],
    url: '/dashboard',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see routes/web.php:38
 * @route '/dashboard'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options);
};

/**
 * @see routes/web.php:38
 * @route '/dashboard'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
});

/**
 * @see routes/web.php:38
 * @route '/dashboard'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::doctorDateSlots
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:204
 * @route '/doctor-date-slots'
 */
export const doctorDateSlots = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: doctorDateSlots.url(options),
    method: 'get',
});

doctorDateSlots.definition = {
    methods: ['get', 'head'],
    url: '/doctor-date-slots',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::doctorDateSlots
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:204
 * @route '/doctor-date-slots'
 */
doctorDateSlots.url = (options?: RouteQueryOptions) => {
    return doctorDateSlots.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::doctorDateSlots
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:204
 * @route '/doctor-date-slots'
 */
doctorDateSlots.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: doctorDateSlots.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::doctorDateSlots
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:204
 * @route '/doctor-date-slots'
 */
doctorDateSlots.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: doctorDateSlots.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::detailAppointmentUserCurrent
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:424
 * @route '/getCurrentUserAppointemnt'
 */
export const detailAppointmentUserCurrent = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: detailAppointmentUserCurrent.url(options),
    method: 'get',
});

detailAppointmentUserCurrent.definition = {
    methods: ['get', 'head'],
    url: '/getCurrentUserAppointemnt',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::detailAppointmentUserCurrent
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:424
 * @route '/getCurrentUserAppointemnt'
 */
detailAppointmentUserCurrent.url = (options?: RouteQueryOptions) => {
    return detailAppointmentUserCurrent.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::detailAppointmentUserCurrent
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:424
 * @route '/getCurrentUserAppointemnt'
 */
detailAppointmentUserCurrent.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: detailAppointmentUserCurrent.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::detailAppointmentUserCurrent
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:424
 * @route '/getCurrentUserAppointemnt'
 */
detailAppointmentUserCurrent.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: detailAppointmentUserCurrent.url(options),
    method: 'head',
});

/**
 * @see routes/settings.php:30
 * @route '/settings/appearance'
 */
export const appearance = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: appearance.url(options),
    method: 'get',
});

appearance.definition = {
    methods: ['get', 'head'],
    url: '/settings/appearance',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see routes/settings.php:30
 * @route '/settings/appearance'
 */
appearance.url = (options?: RouteQueryOptions) => {
    return appearance.definition.url + queryParams(options);
};

/**
 * @see routes/settings.php:30
 * @route '/settings/appearance'
 */
appearance.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: appearance.url(options),
    method: 'get',
});

/**
 * @see routes/settings.php:30
 * @route '/settings/appearance'
 */
appearance.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: appearance.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::appointmentCancel
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:264
 * @route '/appointments/cancel/{appointment}'
 */
export const appointmentCancel = (
    args: { appointment: string | number } | [appointment: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: appointmentCancel.url(args, options),
    method: 'get',
});

appointmentCancel.definition = {
    methods: ['get', 'head'],
    url: '/appointments/cancel/{appointment}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::appointmentCancel
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:264
 * @route '/appointments/cancel/{appointment}'
 */
appointmentCancel.url = (args: { appointment: string | number } | [appointment: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { appointment: args };
    }

    if (Array.isArray(args)) {
        args = {
            appointment: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        appointment: args.appointment,
    };

    return appointmentCancel.definition.url.replace('{appointment}', parsedArgs.appointment.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::appointmentCancel
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:264
 * @route '/appointments/cancel/{appointment}'
 */
appointmentCancel.get = (
    args: { appointment: string | number } | [appointment: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: appointmentCancel.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::appointmentCancel
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:264
 * @route '/appointments/cancel/{appointment}'
 */
appointmentCancel.head = (
    args: { appointment: string | number } | [appointment: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: appointmentCancel.url(args, options),
    method: 'head',
});
