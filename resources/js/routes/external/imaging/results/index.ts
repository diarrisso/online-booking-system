import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::submit
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:27
 * @route '/api/external/imaging/results'
 */
export const submit = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit.url(options),
    method: 'post',
});

submit.definition = {
    methods: ['post'],
    url: '/api/external/imaging/results',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::submit
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:27
 * @route '/api/external/imaging/results'
 */
submit.url = (options?: RouteQueryOptions) => {
    return submit.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::submit
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:27
 * @route '/api/external/imaging/results'
 */
submit.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit.url(options),
    method: 'post',
});

const results = {
    submit: Object.assign(submit, submit),
};

export default results;
