import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::update
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:304
 * @route '/patient/password'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/patient/password',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::update
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:304
 * @route '/patient/password'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::update
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:304
 * @route '/patient/password'
 */
update.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
});

const password = {
    update: Object.assign(update, update),
};

export default password;
