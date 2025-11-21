import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\External\PartnerPortalController::form
 * @see app/Http/Controllers/External/PartnerPortalController.php:101
 * @route '/partners/upload'
 */
export const form = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: form.url(options),
    method: 'get',
});

form.definition = {
    methods: ['get', 'head'],
    url: '/partners/upload',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::form
 * @see app/Http/Controllers/External/PartnerPortalController.php:101
 * @route '/partners/upload'
 */
form.url = (options?: RouteQueryOptions) => {
    return form.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::form
 * @see app/Http/Controllers/External/PartnerPortalController.php:101
 * @route '/partners/upload'
 */
form.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: form.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::form
 * @see app/Http/Controllers/External/PartnerPortalController.php:101
 * @route '/partners/upload'
 */
form.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: form.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::submit
 * @see app/Http/Controllers/External/PartnerPortalController.php:129
 * @route '/partners/upload'
 */
export const submit = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit.url(options),
    method: 'post',
});

submit.definition = {
    methods: ['post'],
    url: '/partners/upload',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::submit
 * @see app/Http/Controllers/External/PartnerPortalController.php:129
 * @route '/partners/upload'
 */
submit.url = (options?: RouteQueryOptions) => {
    return submit.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\External\PartnerPortalController::submit
 * @see app/Http/Controllers/External/PartnerPortalController.php:129
 * @route '/partners/upload'
 */
submit.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit.url(options),
    method: 'post',
});

const upload = {
    form: Object.assign(form, form),
    submit: Object.assign(submit, submit),
};

export default upload;
