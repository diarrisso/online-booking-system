import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\PatientRegistrationQRController::show
 * @see app/Http/Controllers/Admin/PatientRegistrationQRController.php:14
 * @route '/admin/patient-registration-qr'
 */
export const show = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/admin/patient-registration-qr',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientRegistrationQRController::show
 * @see app/Http/Controllers/Admin/PatientRegistrationQRController.php:14
 * @route '/admin/patient-registration-qr'
 */
show.url = (options?: RouteQueryOptions) => {
    return show.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientRegistrationQRController::show
 * @see app/Http/Controllers/Admin/PatientRegistrationQRController.php:14
 * @route '/admin/patient-registration-qr'
 */
show.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientRegistrationQRController::show
 * @see app/Http/Controllers/Admin/PatientRegistrationQRController.php:14
 * @route '/admin/patient-registration-qr'
 */
show.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(options),
    method: 'head',
});

const PatientRegistrationQRController = { show };

export default PatientRegistrationQRController;
