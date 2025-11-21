import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\SearchController::search
 * @see app/Http/Controllers/Api/SearchController.php:11
 * @route '/api/patients/search'
 */
export const search = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: search.url(options),
    method: 'get',
});

search.definition = {
    methods: ['get', 'head'],
    url: '/api/patients/search',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\SearchController::search
 * @see app/Http/Controllers/Api/SearchController.php:11
 * @route '/api/patients/search'
 */
search.url = (options?: RouteQueryOptions) => {
    return search.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\SearchController::search
 * @see app/Http/Controllers/Api/SearchController.php:11
 * @route '/api/patients/search'
 */
search.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: search.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\SearchController::search
 * @see app/Http/Controllers/Api/SearchController.php:11
 * @route '/api/patients/search'
 */
search.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: search.url(options),
    method: 'head',
});

const patients = {
    search: Object.assign(search, search),
};

export default patients;
