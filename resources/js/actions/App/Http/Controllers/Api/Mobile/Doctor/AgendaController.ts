import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Mobile\Doctor\AgendaController::index
 * @see app/Http/Controllers/Api/Mobile/Doctor/AgendaController.php:69
 * @route '/api/mobile/v1/doctor/agenda'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/doctor/agenda',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\Doctor\AgendaController::index
 * @see app/Http/Controllers/Api/Mobile/Doctor/AgendaController.php:69
 * @route '/api/mobile/v1/doctor/agenda'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\Doctor\AgendaController::index
 * @see app/Http/Controllers/Api/Mobile/Doctor/AgendaController.php:69
 * @route '/api/mobile/v1/doctor/agenda'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\Doctor\AgendaController::index
 * @see app/Http/Controllers/Api/Mobile/Doctor/AgendaController.php:69
 * @route '/api/mobile/v1/doctor/agenda'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

const AgendaController = { index };

export default AgendaController;
