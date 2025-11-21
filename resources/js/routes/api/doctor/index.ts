import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
import appointments40eafc from './appointments';
import patients09c21e from './patients';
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

const doctor = {
    profile: Object.assign(profile, profile),
    agenda: Object.assign(agenda, agenda),
    appointments: Object.assign(appointments, appointments40eafc),
    waitingRoom: Object.assign(waitingRoom, waitingRoom),
    patients: Object.assign(patients, patients09c21e),
    statistics: Object.assign(statistics, statistics),
};

export default doctor;
