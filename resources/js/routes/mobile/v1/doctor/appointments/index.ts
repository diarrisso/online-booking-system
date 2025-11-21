import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Mobile\Doctor\AppointmentController::startConsultation
 * @see app/Http/Controllers/Api/Mobile/Doctor/AppointmentController.php:50
 * @route '/api/mobile/v1/doctor/appointments/{appointment}/start-consultation'
 */
export const startConsultation = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: startConsultation.url(args, options),
    method: 'post',
});

startConsultation.definition = {
    methods: ['post'],
    url: '/api/mobile/v1/doctor/appointments/{appointment}/start-consultation',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\Doctor\AppointmentController::startConsultation
 * @see app/Http/Controllers/Api/Mobile/Doctor/AppointmentController.php:50
 * @route '/api/mobile/v1/doctor/appointments/{appointment}/start-consultation'
 */
startConsultation.url = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { appointment: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { appointment: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            appointment: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        appointment: typeof args.appointment === 'object' ? args.appointment.id : args.appointment,
    };

    return startConsultation.definition.url.replace('{appointment}', parsedArgs.appointment.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\Doctor\AppointmentController::startConsultation
 * @see app/Http/Controllers/Api/Mobile/Doctor/AppointmentController.php:50
 * @route '/api/mobile/v1/doctor/appointments/{appointment}/start-consultation'
 */
startConsultation.post = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: startConsultation.url(args, options),
    method: 'post',
});

const appointments = {
    startConsultation: Object.assign(startConsultation, startConsultation),
};

export default appointments;
