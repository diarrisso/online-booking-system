import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::update
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:266
 * @route '/patient/profile'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(options),
    method: 'patch',
});

update.definition = {
    methods: ['patch'],
    url: '/patient/profile',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::update
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:266
 * @route '/patient/profile'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::update
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:266
 * @route '/patient/profile'
 */
update.patch = (options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(options),
    method: 'patch',
});

const profile = {
    update: Object.assign(update, update),
};

export default profile;
