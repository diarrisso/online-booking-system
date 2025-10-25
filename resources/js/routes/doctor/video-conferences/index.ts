import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::index
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:18
 * @route '/doctor/video-conferences'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/doctor/video-conferences',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::index
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:18
 * @route '/doctor/video-conferences'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::index
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:18
 * @route '/doctor/video-conferences'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::index
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:18
 * @route '/doctor/video-conferences'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::store
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:45
 * @route '/doctor/video-conferences'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/doctor/video-conferences',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::store
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:45
 * @route '/doctor/video-conferences'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::store
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:45
 * @route '/doctor/video-conferences'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::upcoming
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:179
 * @route '/doctor/video-conferences/upcoming'
 */
export const upcoming = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: upcoming.url(options),
    method: 'get',
});

upcoming.definition = {
    methods: ['get', 'head'],
    url: '/doctor/video-conferences/upcoming',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::upcoming
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:179
 * @route '/doctor/video-conferences/upcoming'
 */
upcoming.url = (options?: RouteQueryOptions) => {
    return upcoming.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::upcoming
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:179
 * @route '/doctor/video-conferences/upcoming'
 */
upcoming.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: upcoming.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::upcoming
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:179
 * @route '/doctor/video-conferences/upcoming'
 */
upcoming.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: upcoming.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::show
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:73
 * @route '/doctor/video-conferences/{videoConference}'
 */
export const show = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/doctor/video-conferences/{videoConference}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::show
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:73
 * @route '/doctor/video-conferences/{videoConference}'
 */
show.url = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { videoConference: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { videoConference: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            videoConference: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        videoConference: typeof args.videoConference === 'object' ? args.videoConference.id : args.videoConference,
    };

    return show.definition.url.replace('{videoConference}', parsedArgs.videoConference.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::show
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:73
 * @route '/doctor/video-conferences/{videoConference}'
 */
show.get = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::show
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:73
 * @route '/doctor/video-conferences/{videoConference}'
 */
show.head = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::join
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:94
 * @route '/doctor/video-conferences/{videoConference}/join'
 */
export const join = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: join.url(args, options),
    method: 'get',
});

join.definition = {
    methods: ['get', 'head'],
    url: '/doctor/video-conferences/{videoConference}/join',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::join
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:94
 * @route '/doctor/video-conferences/{videoConference}/join'
 */
join.url = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { videoConference: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { videoConference: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            videoConference: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        videoConference: typeof args.videoConference === 'object' ? args.videoConference.id : args.videoConference,
    };

    return join.definition.url.replace('{videoConference}', parsedArgs.videoConference.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::join
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:94
 * @route '/doctor/video-conferences/{videoConference}/join'
 */
join.get = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: join.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::join
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:94
 * @route '/doctor/video-conferences/{videoConference}/join'
 */
join.head = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: join.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::start
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:122
 * @route '/doctor/video-conferences/{videoConference}/start'
 */
export const start = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: start.url(args, options),
    method: 'post',
});

start.definition = {
    methods: ['post'],
    url: '/doctor/video-conferences/{videoConference}/start',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::start
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:122
 * @route '/doctor/video-conferences/{videoConference}/start'
 */
start.url = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { videoConference: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { videoConference: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            videoConference: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        videoConference: typeof args.videoConference === 'object' ? args.videoConference.id : args.videoConference,
    };

    return start.definition.url.replace('{videoConference}', parsedArgs.videoConference.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::start
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:122
 * @route '/doctor/video-conferences/{videoConference}/start'
 */
start.post = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: start.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::end
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:142
 * @route '/doctor/video-conferences/{videoConference}/end'
 */
export const end = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: end.url(args, options),
    method: 'post',
});

end.definition = {
    methods: ['post'],
    url: '/doctor/video-conferences/{videoConference}/end',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::end
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:142
 * @route '/doctor/video-conferences/{videoConference}/end'
 */
end.url = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { videoConference: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { videoConference: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            videoConference: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        videoConference: typeof args.videoConference === 'object' ? args.videoConference.id : args.videoConference,
    };

    return end.definition.url.replace('{videoConference}', parsedArgs.videoConference.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::end
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:142
 * @route '/doctor/video-conferences/{videoConference}/end'
 */
end.post = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: end.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::cancel
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:162
 * @route '/doctor/video-conferences/{videoConference}/cancel'
 */
export const cancel = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: cancel.url(args, options),
    method: 'post',
});

cancel.definition = {
    methods: ['post'],
    url: '/doctor/video-conferences/{videoConference}/cancel',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::cancel
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:162
 * @route '/doctor/video-conferences/{videoConference}/cancel'
 */
cancel.url = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { videoConference: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { videoConference: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            videoConference: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        videoConference: typeof args.videoConference === 'object' ? args.videoConference.id : args.videoConference,
    };

    return cancel.definition.url.replace('{videoConference}', parsedArgs.videoConference.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::cancel
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:162
 * @route '/doctor/video-conferences/{videoConference}/cancel'
 */
cancel.post = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: cancel.url(args, options),
    method: 'post',
});

const videoConferences = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    upcoming: Object.assign(upcoming, upcoming),
    show: Object.assign(show, show),
    join: Object.assign(join, join),
    start: Object.assign(start, start),
    end: Object.assign(end, end),
    cancel: Object.assign(cancel, cancel),
};

export default videoConferences;
