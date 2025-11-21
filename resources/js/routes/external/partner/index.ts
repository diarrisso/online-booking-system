import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see routes/external.php:67
 * @route '/api/external/partner/info'
 */
export const info = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: info.url(options),
    method: 'get',
});

info.definition = {
    methods: ['get', 'head'],
    url: '/api/external/partner/info',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see routes/external.php:67
 * @route '/api/external/partner/info'
 */
info.url = (options?: RouteQueryOptions) => {
    return info.definition.url + queryParams(options);
};

/**
 * @see routes/external.php:67
 * @route '/api/external/partner/info'
 */
info.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: info.url(options),
    method: 'get',
});

/**
 * @see routes/external.php:67
 * @route '/api/external/partner/info'
 */
info.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: info.url(options),
    method: 'head',
});

const partner = {
    info: Object.assign(info, info),
};

export default partner;
