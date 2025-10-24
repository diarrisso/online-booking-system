import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::send
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:434
 * @route '/patient/messages/send'
 */
export const send = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: send.url(options),
    method: 'post',
});

send.definition = {
    methods: ['post'],
    url: '/patient/messages/send',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::send
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:434
 * @route '/patient/messages/send'
 */
send.url = (options?: RouteQueryOptions) => {
    return send.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::send
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:434
 * @route '/patient/messages/send'
 */
send.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: send.url(options),
    method: 'post',
});

const messages = {
    send: Object.assign(send, send),
};

export default messages;
