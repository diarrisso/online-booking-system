import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
import appointments from './appointments';
import patients from './patients';
import waitingRoom from './waiting-room';
/**
 * @see \App\Http\Controllers\Api\Mobile\Doctor\AgendaController::agenda
 * @see app/Http/Controllers/Api/Mobile/Doctor/AgendaController.php:69
 * @route '/api/mobile/v1/doctor/agenda'
 */
export const agenda = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: agenda.url(options),
    method: 'get',
});

agenda.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/doctor/agenda',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\Doctor\AgendaController::agenda
 * @see app/Http/Controllers/Api/Mobile/Doctor/AgendaController.php:69
 * @route '/api/mobile/v1/doctor/agenda'
 */
agenda.url = (options?: RouteQueryOptions) => {
    return agenda.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\Doctor\AgendaController::agenda
 * @see app/Http/Controllers/Api/Mobile/Doctor/AgendaController.php:69
 * @route '/api/mobile/v1/doctor/agenda'
 */
agenda.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: agenda.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\Doctor\AgendaController::agenda
 * @see app/Http/Controllers/Api/Mobile/Doctor/AgendaController.php:69
 * @route '/api/mobile/v1/doctor/agenda'
 */
agenda.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: agenda.url(options),
    method: 'head',
});

const doctor = {
    patients: Object.assign(patients, patients),
    agenda: Object.assign(agenda, agenda),
    waitingRoom: Object.assign(waitingRoom, waitingRoom),
    appointments: Object.assign(appointments, appointments),
};

export default doctor;
