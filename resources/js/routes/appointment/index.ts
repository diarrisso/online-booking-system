import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../wayfinder';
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

const appointment = {
    resendConfirmation: Object.assign(resendConfirmation, resendConfirmation),
};

export default appointment;
