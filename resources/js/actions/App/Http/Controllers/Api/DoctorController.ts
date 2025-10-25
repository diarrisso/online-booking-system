import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\DoctorController::profile
 * @see app/Http/Controllers/Api/DoctorController.php:18
 * @route '/api/doctor/profile'
 */
export const profile = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: profile.url(options),
    method: 'get',
});

profile.definition = {
    methods: ['get', 'head'],
    url: '/api/doctor/profile',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\DoctorController::profile
 * @see app/Http/Controllers/Api/DoctorController.php:18
 * @route '/api/doctor/profile'
 */
profile.url = (options?: RouteQueryOptions) => {
    return profile.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\DoctorController::profile
 * @see app/Http/Controllers/Api/DoctorController.php:18
 * @route '/api/doctor/profile'
 */
profile.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: profile.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\DoctorController::profile
 * @see app/Http/Controllers/Api/DoctorController.php:18
 * @route '/api/doctor/profile'
 */
profile.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: profile.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\DoctorController::agenda
 * @see app/Http/Controllers/Api/DoctorController.php:43
 * @route '/api/doctor/agenda'
 */
export const agenda = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: agenda.url(options),
    method: 'get',
});

agenda.definition = {
    methods: ['get', 'head'],
    url: '/api/doctor/agenda',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\DoctorController::agenda
 * @see app/Http/Controllers/Api/DoctorController.php:43
 * @route '/api/doctor/agenda'
 */
agenda.url = (options?: RouteQueryOptions) => {
    return agenda.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\DoctorController::agenda
 * @see app/Http/Controllers/Api/DoctorController.php:43
 * @route '/api/doctor/agenda'
 */
agenda.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: agenda.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\DoctorController::agenda
 * @see app/Http/Controllers/Api/DoctorController.php:43
 * @route '/api/doctor/agenda'
 */
agenda.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: agenda.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\DoctorController::appointments
 * @see app/Http/Controllers/Api/DoctorController.php:80
 * @route '/api/doctor/appointments'
 */
export const appointments = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: appointments.url(options),
    method: 'get',
});

appointments.definition = {
    methods: ['get', 'head'],
    url: '/api/doctor/appointments',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\DoctorController::appointments
 * @see app/Http/Controllers/Api/DoctorController.php:80
 * @route '/api/doctor/appointments'
 */
appointments.url = (options?: RouteQueryOptions) => {
    return appointments.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\DoctorController::appointments
 * @see app/Http/Controllers/Api/DoctorController.php:80
 * @route '/api/doctor/appointments'
 */
appointments.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: appointments.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\DoctorController::appointments
 * @see app/Http/Controllers/Api/DoctorController.php:80
 * @route '/api/doctor/appointments'
 */
appointments.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: appointments.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\DoctorController::showAppointment
 * @see app/Http/Controllers/Api/DoctorController.php:120
 * @route '/api/doctor/appointments/{id}'
 */
export const showAppointment = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: showAppointment.url(args, options),
    method: 'get',
});

showAppointment.definition = {
    methods: ['get', 'head'],
    url: '/api/doctor/appointments/{id}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\DoctorController::showAppointment
 * @see app/Http/Controllers/Api/DoctorController.php:120
 * @route '/api/doctor/appointments/{id}'
 */
showAppointment.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return showAppointment.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\DoctorController::showAppointment
 * @see app/Http/Controllers/Api/DoctorController.php:120
 * @route '/api/doctor/appointments/{id}'
 */
showAppointment.get = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: showAppointment.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\DoctorController::showAppointment
 * @see app/Http/Controllers/Api/DoctorController.php:120
 * @route '/api/doctor/appointments/{id}'
 */
showAppointment.head = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: showAppointment.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\DoctorController::updateAppointmentStatus
 * @see app/Http/Controllers/Api/DoctorController.php:146
 * @route '/api/doctor/appointments/{id}/status'
 */
export const updateAppointmentStatus = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateAppointmentStatus.url(args, options),
    method: 'patch',
});

updateAppointmentStatus.definition = {
    methods: ['patch'],
    url: '/api/doctor/appointments/{id}/status',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Api\DoctorController::updateAppointmentStatus
 * @see app/Http/Controllers/Api/DoctorController.php:146
 * @route '/api/doctor/appointments/{id}/status'
 */
updateAppointmentStatus.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return updateAppointmentStatus.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\DoctorController::updateAppointmentStatus
 * @see app/Http/Controllers/Api/DoctorController.php:146
 * @route '/api/doctor/appointments/{id}/status'
 */
updateAppointmentStatus.patch = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateAppointmentStatus.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Api\DoctorController::waitingRoom
 * @see app/Http/Controllers/Api/DoctorController.php:179
 * @route '/api/doctor/waiting-room'
 */
export const waitingRoom = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: waitingRoom.url(options),
    method: 'get',
});

waitingRoom.definition = {
    methods: ['get', 'head'],
    url: '/api/doctor/waiting-room',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\DoctorController::waitingRoom
 * @see app/Http/Controllers/Api/DoctorController.php:179
 * @route '/api/doctor/waiting-room'
 */
waitingRoom.url = (options?: RouteQueryOptions) => {
    return waitingRoom.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\DoctorController::waitingRoom
 * @see app/Http/Controllers/Api/DoctorController.php:179
 * @route '/api/doctor/waiting-room'
 */
waitingRoom.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: waitingRoom.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\DoctorController::waitingRoom
 * @see app/Http/Controllers/Api/DoctorController.php:179
 * @route '/api/doctor/waiting-room'
 */
waitingRoom.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: waitingRoom.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\DoctorController::patients
 * @see app/Http/Controllers/Api/DoctorController.php:235
 * @route '/api/doctor/patients'
 */
export const patients = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: patients.url(options),
    method: 'get',
});

patients.definition = {
    methods: ['get', 'head'],
    url: '/api/doctor/patients',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\DoctorController::patients
 * @see app/Http/Controllers/Api/DoctorController.php:235
 * @route '/api/doctor/patients'
 */
patients.url = (options?: RouteQueryOptions) => {
    return patients.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\DoctorController::patients
 * @see app/Http/Controllers/Api/DoctorController.php:235
 * @route '/api/doctor/patients'
 */
patients.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: patients.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\DoctorController::patients
 * @see app/Http/Controllers/Api/DoctorController.php:235
 * @route '/api/doctor/patients'
 */
patients.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: patients.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\DoctorController::showPatient
 * @see app/Http/Controllers/Api/DoctorController.php:275
 * @route '/api/doctor/patients/{id}'
 */
export const showPatient = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: showPatient.url(args, options),
    method: 'get',
});

showPatient.definition = {
    methods: ['get', 'head'],
    url: '/api/doctor/patients/{id}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\DoctorController::showPatient
 * @see app/Http/Controllers/Api/DoctorController.php:275
 * @route '/api/doctor/patients/{id}'
 */
showPatient.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return showPatient.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\DoctorController::showPatient
 * @see app/Http/Controllers/Api/DoctorController.php:275
 * @route '/api/doctor/patients/{id}'
 */
showPatient.get = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showPatient.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\DoctorController::showPatient
 * @see app/Http/Controllers/Api/DoctorController.php:275
 * @route '/api/doctor/patients/{id}'
 */
showPatient.head = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: showPatient.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\DoctorController::statistics
 * @see app/Http/Controllers/Api/DoctorController.php:322
 * @route '/api/doctor/statistics'
 */
export const statistics = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
});

statistics.definition = {
    methods: ['get', 'head'],
    url: '/api/doctor/statistics',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\DoctorController::statistics
 * @see app/Http/Controllers/Api/DoctorController.php:322
 * @route '/api/doctor/statistics'
 */
statistics.url = (options?: RouteQueryOptions) => {
    return statistics.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\DoctorController::statistics
 * @see app/Http/Controllers/Api/DoctorController.php:322
 * @route '/api/doctor/statistics'
 */
statistics.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\DoctorController::statistics
 * @see app/Http/Controllers/Api/DoctorController.php:322
 * @route '/api/doctor/statistics'
 */
statistics.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: statistics.url(options),
    method: 'head',
});

const DoctorController = { profile, agenda, appointments, showAppointment, updateAppointmentStatus, waitingRoom, patients, showPatient, statistics };

export default DoctorController;
