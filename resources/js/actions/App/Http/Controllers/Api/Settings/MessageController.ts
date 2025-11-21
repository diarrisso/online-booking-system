import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::index
 * @see app/Http/Controllers/Api/Settings/MessageController.php:19
 * @route '/settings/messages'
 */
const indexa28d3f43d0767ed2f7b39ade310bbebd = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexa28d3f43d0767ed2f7b39ade310bbebd.url(options),
    method: 'get',
});

indexa28d3f43d0767ed2f7b39ade310bbebd.definition = {
    methods: ['get', 'head'],
    url: '/settings/messages',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::index
 * @see app/Http/Controllers/Api/Settings/MessageController.php:19
 * @route '/settings/messages'
 */
indexa28d3f43d0767ed2f7b39ade310bbebd.url = (options?: RouteQueryOptions) => {
    return indexa28d3f43d0767ed2f7b39ade310bbebd.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::index
 * @see app/Http/Controllers/Api/Settings/MessageController.php:19
 * @route '/settings/messages'
 */
indexa28d3f43d0767ed2f7b39ade310bbebd.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexa28d3f43d0767ed2f7b39ade310bbebd.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::index
 * @see app/Http/Controllers/Api/Settings/MessageController.php:19
 * @route '/settings/messages'
 */
indexa28d3f43d0767ed2f7b39ade310bbebd.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: indexa28d3f43d0767ed2f7b39ade310bbebd.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::index
 * @see app/Http/Controllers/Api/Settings/MessageController.php:19
 * @route '/doctor/messages'
 */
const index1e68b1815f46a7b1c349114f6ff240fe = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index1e68b1815f46a7b1c349114f6ff240fe.url(options),
    method: 'get',
});

index1e68b1815f46a7b1c349114f6ff240fe.definition = {
    methods: ['get', 'head'],
    url: '/doctor/messages',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::index
 * @see app/Http/Controllers/Api/Settings/MessageController.php:19
 * @route '/doctor/messages'
 */
index1e68b1815f46a7b1c349114f6ff240fe.url = (options?: RouteQueryOptions) => {
    return index1e68b1815f46a7b1c349114f6ff240fe.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::index
 * @see app/Http/Controllers/Api/Settings/MessageController.php:19
 * @route '/doctor/messages'
 */
index1e68b1815f46a7b1c349114f6ff240fe.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index1e68b1815f46a7b1c349114f6ff240fe.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::index
 * @see app/Http/Controllers/Api/Settings/MessageController.php:19
 * @route '/doctor/messages'
 */
index1e68b1815f46a7b1c349114f6ff240fe.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index1e68b1815f46a7b1c349114f6ff240fe.url(options),
    method: 'head',
});

export const index = {
    '/settings/messages': indexa28d3f43d0767ed2f7b39ade310bbebd,
    '/doctor/messages': index1e68b1815f46a7b1c349114f6ff240fe,
};

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::conversation
 * @see app/Http/Controllers/Api/Settings/MessageController.php:64
 * @route '/settings/messages/conversation/{userId}'
 */
const conversation9e0fbf7e636f48bc255737fd06a74954 = (
    args: { userId: string | number } | [userId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: conversation9e0fbf7e636f48bc255737fd06a74954.url(args, options),
    method: 'get',
});

conversation9e0fbf7e636f48bc255737fd06a74954.definition = {
    methods: ['get', 'head'],
    url: '/settings/messages/conversation/{userId}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::conversation
 * @see app/Http/Controllers/Api/Settings/MessageController.php:64
 * @route '/settings/messages/conversation/{userId}'
 */
conversation9e0fbf7e636f48bc255737fd06a74954.url = (
    args: { userId: string | number } | [userId: string | number] | string | number,
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { userId: args };
    }

    if (Array.isArray(args)) {
        args = {
            userId: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        userId: args.userId,
    };

    return (
        conversation9e0fbf7e636f48bc255737fd06a74954.definition.url.replace('{userId}', parsedArgs.userId.toString()).replace(/\/+$/, '') +
        queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::conversation
 * @see app/Http/Controllers/Api/Settings/MessageController.php:64
 * @route '/settings/messages/conversation/{userId}'
 */
conversation9e0fbf7e636f48bc255737fd06a74954.get = (
    args: { userId: string | number } | [userId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: conversation9e0fbf7e636f48bc255737fd06a74954.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::conversation
 * @see app/Http/Controllers/Api/Settings/MessageController.php:64
 * @route '/settings/messages/conversation/{userId}'
 */
conversation9e0fbf7e636f48bc255737fd06a74954.head = (
    args: { userId: string | number } | [userId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: conversation9e0fbf7e636f48bc255737fd06a74954.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::conversation
 * @see app/Http/Controllers/Api/Settings/MessageController.php:64
 * @route '/doctor/messages/conversation/{userId}'
 */
const conversation88fe09930e2b1d5df74e607e16ba58ee = (
    args: { userId: string | number } | [userId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: conversation88fe09930e2b1d5df74e607e16ba58ee.url(args, options),
    method: 'get',
});

conversation88fe09930e2b1d5df74e607e16ba58ee.definition = {
    methods: ['get', 'head'],
    url: '/doctor/messages/conversation/{userId}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::conversation
 * @see app/Http/Controllers/Api/Settings/MessageController.php:64
 * @route '/doctor/messages/conversation/{userId}'
 */
conversation88fe09930e2b1d5df74e607e16ba58ee.url = (
    args: { userId: string | number } | [userId: string | number] | string | number,
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { userId: args };
    }

    if (Array.isArray(args)) {
        args = {
            userId: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        userId: args.userId,
    };

    return (
        conversation88fe09930e2b1d5df74e607e16ba58ee.definition.url.replace('{userId}', parsedArgs.userId.toString()).replace(/\/+$/, '') +
        queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::conversation
 * @see app/Http/Controllers/Api/Settings/MessageController.php:64
 * @route '/doctor/messages/conversation/{userId}'
 */
conversation88fe09930e2b1d5df74e607e16ba58ee.get = (
    args: { userId: string | number } | [userId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: conversation88fe09930e2b1d5df74e607e16ba58ee.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::conversation
 * @see app/Http/Controllers/Api/Settings/MessageController.php:64
 * @route '/doctor/messages/conversation/{userId}'
 */
conversation88fe09930e2b1d5df74e607e16ba58ee.head = (
    args: { userId: string | number } | [userId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: conversation88fe09930e2b1d5df74e607e16ba58ee.url(args, options),
    method: 'head',
});

export const conversation = {
    '/settings/messages/conversation/{userId}': conversation9e0fbf7e636f48bc255737fd06a74954,
    '/doctor/messages/conversation/{userId}': conversation88fe09930e2b1d5df74e607e16ba58ee,
};

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::store
 * @see app/Http/Controllers/Api/Settings/MessageController.php:91
 * @route '/settings/messages'
 */
const storea28d3f43d0767ed2f7b39ade310bbebd = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storea28d3f43d0767ed2f7b39ade310bbebd.url(options),
    method: 'post',
});

storea28d3f43d0767ed2f7b39ade310bbebd.definition = {
    methods: ['post'],
    url: '/settings/messages',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::store
 * @see app/Http/Controllers/Api/Settings/MessageController.php:91
 * @route '/settings/messages'
 */
storea28d3f43d0767ed2f7b39ade310bbebd.url = (options?: RouteQueryOptions) => {
    return storea28d3f43d0767ed2f7b39ade310bbebd.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::store
 * @see app/Http/Controllers/Api/Settings/MessageController.php:91
 * @route '/settings/messages'
 */
storea28d3f43d0767ed2f7b39ade310bbebd.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storea28d3f43d0767ed2f7b39ade310bbebd.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::store
 * @see app/Http/Controllers/Api/Settings/MessageController.php:91
 * @route '/doctor/messages'
 */
const store1e68b1815f46a7b1c349114f6ff240fe = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store1e68b1815f46a7b1c349114f6ff240fe.url(options),
    method: 'post',
});

store1e68b1815f46a7b1c349114f6ff240fe.definition = {
    methods: ['post'],
    url: '/doctor/messages',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::store
 * @see app/Http/Controllers/Api/Settings/MessageController.php:91
 * @route '/doctor/messages'
 */
store1e68b1815f46a7b1c349114f6ff240fe.url = (options?: RouteQueryOptions) => {
    return store1e68b1815f46a7b1c349114f6ff240fe.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::store
 * @see app/Http/Controllers/Api/Settings/MessageController.php:91
 * @route '/doctor/messages'
 */
store1e68b1815f46a7b1c349114f6ff240fe.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store1e68b1815f46a7b1c349114f6ff240fe.url(options),
    method: 'post',
});

export const store = {
    '/settings/messages': storea28d3f43d0767ed2f7b39ade310bbebd,
    '/doctor/messages': store1e68b1815f46a7b1c349114f6ff240fe,
};

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::getDoctors
 * @see app/Http/Controllers/Api/Settings/MessageController.php:116
 * @route '/settings/messages/doctors'
 */
const getDoctorsecf6bff1df50c1a7094b3343f0bc2a8d = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getDoctorsecf6bff1df50c1a7094b3343f0bc2a8d.url(options),
    method: 'get',
});

getDoctorsecf6bff1df50c1a7094b3343f0bc2a8d.definition = {
    methods: ['get', 'head'],
    url: '/settings/messages/doctors',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::getDoctors
 * @see app/Http/Controllers/Api/Settings/MessageController.php:116
 * @route '/settings/messages/doctors'
 */
getDoctorsecf6bff1df50c1a7094b3343f0bc2a8d.url = (options?: RouteQueryOptions) => {
    return getDoctorsecf6bff1df50c1a7094b3343f0bc2a8d.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::getDoctors
 * @see app/Http/Controllers/Api/Settings/MessageController.php:116
 * @route '/settings/messages/doctors'
 */
getDoctorsecf6bff1df50c1a7094b3343f0bc2a8d.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getDoctorsecf6bff1df50c1a7094b3343f0bc2a8d.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::getDoctors
 * @see app/Http/Controllers/Api/Settings/MessageController.php:116
 * @route '/settings/messages/doctors'
 */
getDoctorsecf6bff1df50c1a7094b3343f0bc2a8d.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getDoctorsecf6bff1df50c1a7094b3343f0bc2a8d.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::getDoctors
 * @see app/Http/Controllers/Api/Settings/MessageController.php:116
 * @route '/doctor/messages/doctors'
 */
const getDoctors183ad67ad2eb30f15c617e1f26302b2d = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getDoctors183ad67ad2eb30f15c617e1f26302b2d.url(options),
    method: 'get',
});

getDoctors183ad67ad2eb30f15c617e1f26302b2d.definition = {
    methods: ['get', 'head'],
    url: '/doctor/messages/doctors',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::getDoctors
 * @see app/Http/Controllers/Api/Settings/MessageController.php:116
 * @route '/doctor/messages/doctors'
 */
getDoctors183ad67ad2eb30f15c617e1f26302b2d.url = (options?: RouteQueryOptions) => {
    return getDoctors183ad67ad2eb30f15c617e1f26302b2d.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::getDoctors
 * @see app/Http/Controllers/Api/Settings/MessageController.php:116
 * @route '/doctor/messages/doctors'
 */
getDoctors183ad67ad2eb30f15c617e1f26302b2d.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getDoctors183ad67ad2eb30f15c617e1f26302b2d.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::getDoctors
 * @see app/Http/Controllers/Api/Settings/MessageController.php:116
 * @route '/doctor/messages/doctors'
 */
getDoctors183ad67ad2eb30f15c617e1f26302b2d.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getDoctors183ad67ad2eb30f15c617e1f26302b2d.url(options),
    method: 'head',
});

export const getDoctors = {
    '/settings/messages/doctors': getDoctorsecf6bff1df50c1a7094b3343f0bc2a8d,
    '/doctor/messages/doctors': getDoctors183ad67ad2eb30f15c617e1f26302b2d,
};

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::markAsRead
 * @see app/Http/Controllers/Api/Settings/MessageController.php:133
 * @route '/settings/messages/{id}/read'
 */
const markAsRead2c9c3476f7a00cd63155f1bacf1d7c99 = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: markAsRead2c9c3476f7a00cd63155f1bacf1d7c99.url(args, options),
    method: 'post',
});

markAsRead2c9c3476f7a00cd63155f1bacf1d7c99.definition = {
    methods: ['post'],
    url: '/settings/messages/{id}/read',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::markAsRead
 * @see app/Http/Controllers/Api/Settings/MessageController.php:133
 * @route '/settings/messages/{id}/read'
 */
markAsRead2c9c3476f7a00cd63155f1bacf1d7c99.url = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
) => {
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

    return (
        markAsRead2c9c3476f7a00cd63155f1bacf1d7c99.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::markAsRead
 * @see app/Http/Controllers/Api/Settings/MessageController.php:133
 * @route '/settings/messages/{id}/read'
 */
markAsRead2c9c3476f7a00cd63155f1bacf1d7c99.post = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: markAsRead2c9c3476f7a00cd63155f1bacf1d7c99.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::markAsRead
 * @see app/Http/Controllers/Api/Settings/MessageController.php:133
 * @route '/doctor/messages/{id}/read'
 */
const markAsReade247639c5c6d57d61dff357c42ece39d = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: markAsReade247639c5c6d57d61dff357c42ece39d.url(args, options),
    method: 'post',
});

markAsReade247639c5c6d57d61dff357c42ece39d.definition = {
    methods: ['post'],
    url: '/doctor/messages/{id}/read',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::markAsRead
 * @see app/Http/Controllers/Api/Settings/MessageController.php:133
 * @route '/doctor/messages/{id}/read'
 */
markAsReade247639c5c6d57d61dff357c42ece39d.url = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
) => {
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

    return (
        markAsReade247639c5c6d57d61dff357c42ece39d.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::markAsRead
 * @see app/Http/Controllers/Api/Settings/MessageController.php:133
 * @route '/doctor/messages/{id}/read'
 */
markAsReade247639c5c6d57d61dff357c42ece39d.post = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: markAsReade247639c5c6d57d61dff357c42ece39d.url(args, options),
    method: 'post',
});

export const markAsRead = {
    '/settings/messages/{id}/read': markAsRead2c9c3476f7a00cd63155f1bacf1d7c99,
    '/doctor/messages/{id}/read': markAsReade247639c5c6d57d61dff357c42ece39d,
};

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::unreadCount
 * @see app/Http/Controllers/Api/Settings/MessageController.php:150
 * @route '/settings/messages/unread-count'
 */
const unreadCount6a3cb7196454ee26eaeacf33ca80be06 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: unreadCount6a3cb7196454ee26eaeacf33ca80be06.url(options),
    method: 'get',
});

unreadCount6a3cb7196454ee26eaeacf33ca80be06.definition = {
    methods: ['get', 'head'],
    url: '/settings/messages/unread-count',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::unreadCount
 * @see app/Http/Controllers/Api/Settings/MessageController.php:150
 * @route '/settings/messages/unread-count'
 */
unreadCount6a3cb7196454ee26eaeacf33ca80be06.url = (options?: RouteQueryOptions) => {
    return unreadCount6a3cb7196454ee26eaeacf33ca80be06.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::unreadCount
 * @see app/Http/Controllers/Api/Settings/MessageController.php:150
 * @route '/settings/messages/unread-count'
 */
unreadCount6a3cb7196454ee26eaeacf33ca80be06.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: unreadCount6a3cb7196454ee26eaeacf33ca80be06.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::unreadCount
 * @see app/Http/Controllers/Api/Settings/MessageController.php:150
 * @route '/settings/messages/unread-count'
 */
unreadCount6a3cb7196454ee26eaeacf33ca80be06.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: unreadCount6a3cb7196454ee26eaeacf33ca80be06.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::unreadCount
 * @see app/Http/Controllers/Api/Settings/MessageController.php:150
 * @route '/doctor/messages/unread-count'
 */
const unreadCountffe3bb8575b41065f20597d60c36df70 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: unreadCountffe3bb8575b41065f20597d60c36df70.url(options),
    method: 'get',
});

unreadCountffe3bb8575b41065f20597d60c36df70.definition = {
    methods: ['get', 'head'],
    url: '/doctor/messages/unread-count',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::unreadCount
 * @see app/Http/Controllers/Api/Settings/MessageController.php:150
 * @route '/doctor/messages/unread-count'
 */
unreadCountffe3bb8575b41065f20597d60c36df70.url = (options?: RouteQueryOptions) => {
    return unreadCountffe3bb8575b41065f20597d60c36df70.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::unreadCount
 * @see app/Http/Controllers/Api/Settings/MessageController.php:150
 * @route '/doctor/messages/unread-count'
 */
unreadCountffe3bb8575b41065f20597d60c36df70.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: unreadCountffe3bb8575b41065f20597d60c36df70.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\MessageController::unreadCount
 * @see app/Http/Controllers/Api/Settings/MessageController.php:150
 * @route '/doctor/messages/unread-count'
 */
unreadCountffe3bb8575b41065f20597d60c36df70.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: unreadCountffe3bb8575b41065f20597d60c36df70.url(options),
    method: 'head',
});

export const unreadCount = {
    '/settings/messages/unread-count': unreadCount6a3cb7196454ee26eaeacf33ca80be06,
    '/doctor/messages/unread-count': unreadCountffe3bb8575b41065f20597d60c36df70,
};

const MessageController = { index, conversation, store, getDoctors, markAsRead, unreadCount };

export default MessageController;
