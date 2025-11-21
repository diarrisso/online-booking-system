import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\SearchController::searchPatients
 * @see app/Http/Controllers/Api/SearchController.php:11
 * @route '/api/patients/search'
 */
export const searchPatients = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: searchPatients.url(options),
    method: 'get',
});

searchPatients.definition = {
    methods: ['get', 'head'],
    url: '/api/patients/search',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\SearchController::searchPatients
 * @see app/Http/Controllers/Api/SearchController.php:11
 * @route '/api/patients/search'
 */
searchPatients.url = (options?: RouteQueryOptions) => {
    return searchPatients.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\SearchController::searchPatients
 * @see app/Http/Controllers/Api/SearchController.php:11
 * @route '/api/patients/search'
 */
searchPatients.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: searchPatients.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\SearchController::searchPatients
 * @see app/Http/Controllers/Api/SearchController.php:11
 * @route '/api/patients/search'
 */
searchPatients.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: searchPatients.url(options),
    method: 'head',
});

const SearchController = { searchPatients };

export default SearchController;
