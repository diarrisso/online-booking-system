import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::cancel
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:386
 * @route '/patient/appointments/{id}/cancel'
 */
export const cancel = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: cancel.url(args, options),
    method: 'post',
});

cancel.definition = {
    methods: ['post'],
    url: '/patient/appointments/{id}/cancel',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::cancel
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:386
 * @route '/patient/appointments/{id}/cancel'
 */
cancel.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return cancel.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::cancel
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:386
 * @route '/patient/appointments/{id}/cancel'
 */
cancel.post = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancel.url(args, options),
    method: 'post',
});

const appointments = {
    cancel: Object.assign(cancel, cancel),
};

export default appointments;
