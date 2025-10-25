import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../wayfinder';
import appointments from './appointments';
import consultations from './consultations';
import messages from './messages';
import patients from './patients';
import profile from './profile';
import videoConferences from './video-conferences';
/**
 * @see \App\Http\Controllers\Doctor\DashboardController::dashboard
 * @see app/Http/Controllers/Doctor/DashboardController.php:18
 * @route '/doctor/dashboard'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
});

dashboard.definition = {
    methods: ['get', 'head'],
    url: '/doctor/dashboard',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Doctor\DashboardController::dashboard
 * @see app/Http/Controllers/Doctor/DashboardController.php:18
 * @route '/doctor/dashboard'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\DashboardController::dashboard
 * @see app/Http/Controllers/Doctor/DashboardController.php:18
 * @route '/doctor/dashboard'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Doctor\DashboardController::dashboard
 * @see app/Http/Controllers/Doctor/DashboardController.php:18
 * @route '/doctor/dashboard'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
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

const doctor = {
    dashboard: Object.assign(dashboard, dashboard),
    patients: Object.assign(patients, patients),
    appointments: Object.assign(appointments, appointments),
    agenda: Object.assign(agenda, agenda),
    waitingRoom: Object.assign(waitingRoom, waitingRoom),
    consultations: Object.assign(consultations, consultations),
    profile: Object.assign(profile, profile),
    messages: Object.assign(messages, messages),
    videoConferences: Object.assign(videoConferences, videoConferences),
};

export default doctor;
