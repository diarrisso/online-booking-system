import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Patient\PatientIntakeFormController::index
 * @see app/Http/Controllers/Patient/PatientIntakeFormController.php:24
 * @route '/patient/intake-form'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/patient/intake-form',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Patient\PatientIntakeFormController::index
 * @see app/Http/Controllers/Patient/PatientIntakeFormController.php:24
 * @route '/patient/intake-form'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientIntakeFormController::index
 * @see app/Http/Controllers/Patient/PatientIntakeFormController.php:24
 * @route '/patient/intake-form'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Patient\PatientIntakeFormController::index
 * @see app/Http/Controllers/Patient/PatientIntakeFormController.php:24
 * @route '/patient/intake-form'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Patient\PatientIntakeFormController::store
 * @see app/Http/Controllers/Patient/PatientIntakeFormController.php:68
 * @route '/patient/intake-form'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/patient/intake-form',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Patient\PatientIntakeFormController::store
 * @see app/Http/Controllers/Patient/PatientIntakeFormController.php:68
 * @route '/patient/intake-form'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientIntakeFormController::store
 * @see app/Http/Controllers/Patient/PatientIntakeFormController.php:68
 * @route '/patient/intake-form'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Patient\PatientIntakeFormController::checkStatus
 * @see app/Http/Controllers/Patient/PatientIntakeFormController.php:97
 * @route '/patient/intake-form/status'
 */
export const checkStatus = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: checkStatus.url(options),
    method: 'get',
});

checkStatus.definition = {
    methods: ['get', 'head'],
    url: '/patient/intake-form/status',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Patient\PatientIntakeFormController::checkStatus
 * @see app/Http/Controllers/Patient/PatientIntakeFormController.php:97
 * @route '/patient/intake-form/status'
 */
checkStatus.url = (options?: RouteQueryOptions) => {
    return checkStatus.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientIntakeFormController::checkStatus
 * @see app/Http/Controllers/Patient/PatientIntakeFormController.php:97
 * @route '/patient/intake-form/status'
 */
checkStatus.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: checkStatus.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Patient\PatientIntakeFormController::checkStatus
 * @see app/Http/Controllers/Patient/PatientIntakeFormController.php:97
 * @route '/patient/intake-form/status'
 */
checkStatus.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: checkStatus.url(options),
    method: 'head',
});

const PatientIntakeFormController = { index, store, checkStatus };

export default PatientIntakeFormController;
