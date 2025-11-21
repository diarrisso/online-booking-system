import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Mobile\VideoConferenceController::index
 * @see app/Http/Controllers/Api/Mobile/VideoConferenceController.php:16
 * @route '/api/mobile/v1/video-conferences'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/video-conferences',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\VideoConferenceController::index
 * @see app/Http/Controllers/Api/Mobile/VideoConferenceController.php:16
 * @route '/api/mobile/v1/video-conferences'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\VideoConferenceController::index
 * @see app/Http/Controllers/Api/Mobile/VideoConferenceController.php:16
 * @route '/api/mobile/v1/video-conferences'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\VideoConferenceController::index
 * @see app/Http/Controllers/Api/Mobile/VideoConferenceController.php:16
 * @route '/api/mobile/v1/video-conferences'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\VideoConferenceController::upcoming
 * @see app/Http/Controllers/Api/Mobile/VideoConferenceController.php:63
 * @route '/api/mobile/v1/video-conferences/upcoming'
 */
export const upcoming = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: upcoming.url(options),
    method: 'get',
});

upcoming.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/video-conferences/upcoming',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\VideoConferenceController::upcoming
 * @see app/Http/Controllers/Api/Mobile/VideoConferenceController.php:63
 * @route '/api/mobile/v1/video-conferences/upcoming'
 */
upcoming.url = (options?: RouteQueryOptions) => {
    return upcoming.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\VideoConferenceController::upcoming
 * @see app/Http/Controllers/Api/Mobile/VideoConferenceController.php:63
 * @route '/api/mobile/v1/video-conferences/upcoming'
 */
upcoming.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: upcoming.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\VideoConferenceController::upcoming
 * @see app/Http/Controllers/Api/Mobile/VideoConferenceController.php:63
 * @route '/api/mobile/v1/video-conferences/upcoming'
 */
upcoming.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: upcoming.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\VideoConferenceController::show
 * @see app/Http/Controllers/Api/Mobile/VideoConferenceController.php:105
 * @route '/api/mobile/v1/video-conferences/{id}'
 */
export const show = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/video-conferences/{id}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\VideoConferenceController::show
 * @see app/Http/Controllers/Api/Mobile/VideoConferenceController.php:105
 * @route '/api/mobile/v1/video-conferences/{id}'
 */
show.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args };
    }

    if (Array.isArray(args)) {
        args = {
            id: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        id: args.id,
    };

    return show.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\VideoConferenceController::show
 * @see app/Http/Controllers/Api/Mobile/VideoConferenceController.php:105
 * @route '/api/mobile/v1/video-conferences/{id}'
 */
show.get = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\VideoConferenceController::show
 * @see app/Http/Controllers/Api/Mobile/VideoConferenceController.php:105
 * @route '/api/mobile/v1/video-conferences/{id}'
 */
show.head = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\VideoConferenceController::join
 * @see app/Http/Controllers/Api/Mobile/VideoConferenceController.php:158
 * @route '/api/mobile/v1/video-conferences/{id}/join'
 */
export const join = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: join.url(args, options),
    method: 'post',
});

join.definition = {
    methods: ['post'],
    url: '/api/mobile/v1/video-conferences/{id}/join',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\VideoConferenceController::join
 * @see app/Http/Controllers/Api/Mobile/VideoConferenceController.php:158
 * @route '/api/mobile/v1/video-conferences/{id}/join'
 */
join.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args };
    }

    if (Array.isArray(args)) {
        args = {
            id: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        id: args.id,
    };

    return join.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\VideoConferenceController::join
 * @see app/Http/Controllers/Api/Mobile/VideoConferenceController.php:158
 * @route '/api/mobile/v1/video-conferences/{id}/join'
 */
join.post = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: join.url(args, options),
    method: 'post',
});

const videoConferences = {
    index: Object.assign(index, index),
    upcoming: Object.assign(upcoming, upcoming),
    show: Object.assign(show, show),
    join: Object.assign(join, join),
};

export default videoConferences;
