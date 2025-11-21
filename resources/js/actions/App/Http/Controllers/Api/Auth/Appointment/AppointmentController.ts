import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::confirmAppointment
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:315
 * @route '/appointments/confirm/{token}'
 */
export const confirmAppointment = (
    args: { token: string | number } | [token: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: confirmAppointment.url(args, options),
    method: 'get',
});

confirmAppointment.definition = {
    methods: ['get', 'head'],
    url: '/appointments/confirm/{token}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::confirmAppointment
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:315
 * @route '/appointments/confirm/{token}'
 */
confirmAppointment.url = (args: { token: string | number } | [token: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return confirmAppointment.definition.url.replace('{token}', parsedArgs.token.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::confirmAppointment
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:315
 * @route '/appointments/confirm/{token}'
 */
confirmAppointment.get = (
    args: { token: string | number } | [token: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: confirmAppointment.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::confirmAppointment
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:315
 * @route '/appointments/confirm/{token}'
 */
confirmAppointment.head = (
    args: { token: string | number } | [token: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: confirmAppointment.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::getDoctorDateSlots
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:204
 * @route '/doctor-date-slots'
 */
export const getDoctorDateSlots = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getDoctorDateSlots.url(options),
    method: 'get',
});

getDoctorDateSlots.definition = {
    methods: ['get', 'head'],
    url: '/doctor-date-slots',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::getDoctorDateSlots
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:204
 * @route '/doctor-date-slots'
 */
getDoctorDateSlots.url = (options?: RouteQueryOptions) => {
    return getDoctorDateSlots.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::getDoctorDateSlots
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:204
 * @route '/doctor-date-slots'
 */
getDoctorDateSlots.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getDoctorDateSlots.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::getDoctorDateSlots
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:204
 * @route '/doctor-date-slots'
 */
getDoctorDateSlots.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getDoctorDateSlots.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::getCurrentUserAppointmentDetail
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:424
 * @route '/getCurrentUserAppointemnt'
 */
export const getCurrentUserAppointmentDetail = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getCurrentUserAppointmentDetail.url(options),
    method: 'get',
});

getCurrentUserAppointmentDetail.definition = {
    methods: ['get', 'head'],
    url: '/getCurrentUserAppointemnt',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::getCurrentUserAppointmentDetail
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:424
 * @route '/getCurrentUserAppointemnt'
 */
getCurrentUserAppointmentDetail.url = (options?: RouteQueryOptions) => {
    return getCurrentUserAppointmentDetail.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::getCurrentUserAppointmentDetail
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:424
 * @route '/getCurrentUserAppointemnt'
 */
getCurrentUserAppointmentDetail.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getCurrentUserAppointmentDetail.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::getCurrentUserAppointmentDetail
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:424
 * @route '/getCurrentUserAppointemnt'
 */
getCurrentUserAppointmentDetail.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getCurrentUserAppointmentDetail.url(options),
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

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::resendConfirmation
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:388
 * @route '/appointments/{reference}/resend-confirmation'
 */
export const resendConfirmation = (
    args: { reference: string | number } | [reference: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: resendConfirmation.url(args, options),
    method: 'post',
});

resendConfirmation.definition = {
    methods: ['post'],
    url: '/appointments/{reference}/resend-confirmation',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::resendConfirmation
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:388
 * @route '/appointments/{reference}/resend-confirmation'
 */
resendConfirmation.url = (args: { reference: string | number } | [reference: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { reference: args };
    }

    if (Array.isArray(args)) {
        args = {
            reference: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        reference: args.reference,
    };

    return resendConfirmation.definition.url.replace('{reference}', parsedArgs.reference.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\AppointmentController::resendConfirmation
 * @see app/Http/Controllers/Api/Auth/Appointment/AppointmentController.php:388
 * @route '/appointments/{reference}/resend-confirmation'
 */
resendConfirmation.post = (
    args: { reference: string | number } | [reference: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: resendConfirmation.url(args, options),
    method: 'post',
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

const AppointmentController = {
    confirmAppointment,
    getDoctorDateSlots,
    getCurrentUserAppointmentDetail,
    index,
    create,
    store,
    resendConfirmation,
    appointmentCancel,
};

export default AppointmentController;
