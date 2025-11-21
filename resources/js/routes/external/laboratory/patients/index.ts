import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::show
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/patients/{identifier}'
 */
export const show = (
    args: { identifier: string | number } | [identifier: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/api/external/laboratory/patients/{identifier}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::show
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/patients/{identifier}'
 */
show.url = (args: { identifier: string | number } | [identifier: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { identifier: args };
    }

    if (Array.isArray(args)) {
        args = {
            identifier: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        identifier: args.identifier,
    };

    return show.definition.url.replace('{identifier}', parsedArgs.identifier.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::show
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/patients/{identifier}'
 */
show.get = (
    args: { identifier: string | number } | [identifier: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::show
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/patients/{identifier}'
 */
show.head = (
    args: { identifier: string | number } | [identifier: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

const patients = {
    show: Object.assign(show, show),
};

export default patients;
