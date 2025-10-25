import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::index
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:18
 * @route '/patient/video-conferences'
 */
const index21a5f9b63861b95c559873ef8d615ab7 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index21a5f9b63861b95c559873ef8d615ab7.url(options),
    method: 'get',
});

index21a5f9b63861b95c559873ef8d615ab7.definition = {
    methods: ['get', 'head'],
    url: '/patient/video-conferences',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::index
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:18
 * @route '/patient/video-conferences'
 */
index21a5f9b63861b95c559873ef8d615ab7.url = (options?: RouteQueryOptions) => {
    return index21a5f9b63861b95c559873ef8d615ab7.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::index
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:18
 * @route '/patient/video-conferences'
 */
index21a5f9b63861b95c559873ef8d615ab7.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index21a5f9b63861b95c559873ef8d615ab7.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::index
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:18
 * @route '/patient/video-conferences'
 */
index21a5f9b63861b95c559873ef8d615ab7.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index21a5f9b63861b95c559873ef8d615ab7.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::index
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:18
 * @route '/doctor/video-conferences'
 */
const index7f7d8df00d10e9993908aebf1efb3c9f = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index7f7d8df00d10e9993908aebf1efb3c9f.url(options),
    method: 'get',
});

index7f7d8df00d10e9993908aebf1efb3c9f.definition = {
    methods: ['get', 'head'],
    url: '/doctor/video-conferences',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::index
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:18
 * @route '/doctor/video-conferences'
 */
index7f7d8df00d10e9993908aebf1efb3c9f.url = (options?: RouteQueryOptions) => {
    return index7f7d8df00d10e9993908aebf1efb3c9f.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::index
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:18
 * @route '/doctor/video-conferences'
 */
index7f7d8df00d10e9993908aebf1efb3c9f.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index7f7d8df00d10e9993908aebf1efb3c9f.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::index
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:18
 * @route '/doctor/video-conferences'
 */
index7f7d8df00d10e9993908aebf1efb3c9f.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index7f7d8df00d10e9993908aebf1efb3c9f.url(options),
    method: 'head',
});

export const index = {
    '/patient/video-conferences': index21a5f9b63861b95c559873ef8d615ab7,
    '/doctor/video-conferences': index7f7d8df00d10e9993908aebf1efb3c9f,
};

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::upcoming
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:179
 * @route '/patient/video-conferences/upcoming'
 */
const upcoming0471246e9e6134a96307c27f24d728dd = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: upcoming0471246e9e6134a96307c27f24d728dd.url(options),
    method: 'get',
});

upcoming0471246e9e6134a96307c27f24d728dd.definition = {
    methods: ['get', 'head'],
    url: '/patient/video-conferences/upcoming',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::upcoming
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:179
 * @route '/patient/video-conferences/upcoming'
 */
upcoming0471246e9e6134a96307c27f24d728dd.url = (options?: RouteQueryOptions) => {
    return upcoming0471246e9e6134a96307c27f24d728dd.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::upcoming
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:179
 * @route '/patient/video-conferences/upcoming'
 */
upcoming0471246e9e6134a96307c27f24d728dd.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: upcoming0471246e9e6134a96307c27f24d728dd.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::upcoming
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:179
 * @route '/patient/video-conferences/upcoming'
 */
upcoming0471246e9e6134a96307c27f24d728dd.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: upcoming0471246e9e6134a96307c27f24d728dd.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::upcoming
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:179
 * @route '/doctor/video-conferences/upcoming'
 */
const upcoming3b7004dcc12aa6dfd0841f5563c63107 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: upcoming3b7004dcc12aa6dfd0841f5563c63107.url(options),
    method: 'get',
});

upcoming3b7004dcc12aa6dfd0841f5563c63107.definition = {
    methods: ['get', 'head'],
    url: '/doctor/video-conferences/upcoming',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::upcoming
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:179
 * @route '/doctor/video-conferences/upcoming'
 */
upcoming3b7004dcc12aa6dfd0841f5563c63107.url = (options?: RouteQueryOptions) => {
    return upcoming3b7004dcc12aa6dfd0841f5563c63107.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::upcoming
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:179
 * @route '/doctor/video-conferences/upcoming'
 */
upcoming3b7004dcc12aa6dfd0841f5563c63107.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: upcoming3b7004dcc12aa6dfd0841f5563c63107.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::upcoming
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:179
 * @route '/doctor/video-conferences/upcoming'
 */
upcoming3b7004dcc12aa6dfd0841f5563c63107.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: upcoming3b7004dcc12aa6dfd0841f5563c63107.url(options),
    method: 'head',
});

export const upcoming = {
    '/patient/video-conferences/upcoming': upcoming0471246e9e6134a96307c27f24d728dd,
    '/doctor/video-conferences/upcoming': upcoming3b7004dcc12aa6dfd0841f5563c63107,
};

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::show
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:73
 * @route '/patient/video-conferences/{videoConference}'
 */
const show3b7596eee94373cc897c16898e739579 = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show3b7596eee94373cc897c16898e739579.url(args, options),
    method: 'get',
});

show3b7596eee94373cc897c16898e739579.definition = {
    methods: ['get', 'head'],
    url: '/patient/video-conferences/{videoConference}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::show
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:73
 * @route '/patient/video-conferences/{videoConference}'
 */
show3b7596eee94373cc897c16898e739579.url = (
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

    return (
        show3b7596eee94373cc897c16898e739579.definition.url.replace('{videoConference}', parsedArgs.videoConference.toString()).replace(/\/+$/, '') +
        queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::show
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:73
 * @route '/patient/video-conferences/{videoConference}'
 */
show3b7596eee94373cc897c16898e739579.get = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show3b7596eee94373cc897c16898e739579.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::show
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:73
 * @route '/patient/video-conferences/{videoConference}'
 */
show3b7596eee94373cc897c16898e739579.head = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show3b7596eee94373cc897c16898e739579.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::show
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:73
 * @route '/doctor/video-conferences/{videoConference}'
 */
const showed2519c764866f615e6c54e932cbce4a = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: showed2519c764866f615e6c54e932cbce4a.url(args, options),
    method: 'get',
});

showed2519c764866f615e6c54e932cbce4a.definition = {
    methods: ['get', 'head'],
    url: '/doctor/video-conferences/{videoConference}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::show
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:73
 * @route '/doctor/video-conferences/{videoConference}'
 */
showed2519c764866f615e6c54e932cbce4a.url = (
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

    return (
        showed2519c764866f615e6c54e932cbce4a.definition.url.replace('{videoConference}', parsedArgs.videoConference.toString()).replace(/\/+$/, '') +
        queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::show
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:73
 * @route '/doctor/video-conferences/{videoConference}'
 */
showed2519c764866f615e6c54e932cbce4a.get = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: showed2519c764866f615e6c54e932cbce4a.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::show
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:73
 * @route '/doctor/video-conferences/{videoConference}'
 */
showed2519c764866f615e6c54e932cbce4a.head = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: showed2519c764866f615e6c54e932cbce4a.url(args, options),
    method: 'head',
});

export const show = {
    '/patient/video-conferences/{videoConference}': show3b7596eee94373cc897c16898e739579,
    '/doctor/video-conferences/{videoConference}': showed2519c764866f615e6c54e932cbce4a,
};

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::join
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:94
 * @route '/patient/video-conferences/{videoConference}/join'
 */
const join3824d71e033ca38e6466789fe2041962 = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: join3824d71e033ca38e6466789fe2041962.url(args, options),
    method: 'get',
});

join3824d71e033ca38e6466789fe2041962.definition = {
    methods: ['get', 'head'],
    url: '/patient/video-conferences/{videoConference}/join',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::join
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:94
 * @route '/patient/video-conferences/{videoConference}/join'
 */
join3824d71e033ca38e6466789fe2041962.url = (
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

    return (
        join3824d71e033ca38e6466789fe2041962.definition.url.replace('{videoConference}', parsedArgs.videoConference.toString()).replace(/\/+$/, '') +
        queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::join
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:94
 * @route '/patient/video-conferences/{videoConference}/join'
 */
join3824d71e033ca38e6466789fe2041962.get = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: join3824d71e033ca38e6466789fe2041962.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::join
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:94
 * @route '/patient/video-conferences/{videoConference}/join'
 */
join3824d71e033ca38e6466789fe2041962.head = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: join3824d71e033ca38e6466789fe2041962.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::join
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:94
 * @route '/doctor/video-conferences/{videoConference}/join'
 */
const joinbc955696dd29c8a225d7b44b5b4a9bce = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: joinbc955696dd29c8a225d7b44b5b4a9bce.url(args, options),
    method: 'get',
});

joinbc955696dd29c8a225d7b44b5b4a9bce.definition = {
    methods: ['get', 'head'],
    url: '/doctor/video-conferences/{videoConference}/join',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::join
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:94
 * @route '/doctor/video-conferences/{videoConference}/join'
 */
joinbc955696dd29c8a225d7b44b5b4a9bce.url = (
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

    return (
        joinbc955696dd29c8a225d7b44b5b4a9bce.definition.url.replace('{videoConference}', parsedArgs.videoConference.toString()).replace(/\/+$/, '') +
        queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::join
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:94
 * @route '/doctor/video-conferences/{videoConference}/join'
 */
joinbc955696dd29c8a225d7b44b5b4a9bce.get = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: joinbc955696dd29c8a225d7b44b5b4a9bce.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\VideoConferenceController::join
 * @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:94
 * @route '/doctor/video-conferences/{videoConference}/join'
 */
joinbc955696dd29c8a225d7b44b5b4a9bce.head = (
    args: { videoConference: number | { id: number } } | [videoConference: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: joinbc955696dd29c8a225d7b44b5b4a9bce.url(args, options),
    method: 'head',
});

export const join = {
    '/patient/video-conferences/{videoConference}/join': join3824d71e033ca38e6466789fe2041962,
    '/doctor/video-conferences/{videoConference}/join': joinbc955696dd29c8a225d7b44b5b4a9bce,
};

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

const VideoConferenceController = { index, upcoming, show, join, store, start, end, cancel };

export default VideoConferenceController;
