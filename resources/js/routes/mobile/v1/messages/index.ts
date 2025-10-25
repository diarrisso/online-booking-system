import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::index
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:32
 * @route '/api/mobile/v1/messages'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/messages',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::index
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:32
 * @route '/api/mobile/v1/messages'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::index
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:32
 * @route '/api/mobile/v1/messages'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::index
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:32
 * @route '/api/mobile/v1/messages'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::conversation
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:112
 * @route '/api/mobile/v1/messages/conversation/{userId}'
 */
export const conversation = (
    args: { userId: string | number } | [userId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: conversation.url(args, options),
    method: 'get',
});

conversation.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/messages/conversation/{userId}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::conversation
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:112
 * @route '/api/mobile/v1/messages/conversation/{userId}'
 */
conversation.url = (args: { userId: string | number } | [userId: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return conversation.definition.url.replace('{userId}', parsedArgs.userId.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::conversation
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:112
 * @route '/api/mobile/v1/messages/conversation/{userId}'
 */
conversation.get = (
    args: { userId: string | number } | [userId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: conversation.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::conversation
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:112
 * @route '/api/mobile/v1/messages/conversation/{userId}'
 */
conversation.head = (
    args: { userId: string | number } | [userId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: conversation.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::store
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:177
 * @route '/api/mobile/v1/messages'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/api/mobile/v1/messages',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::store
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:177
 * @route '/api/mobile/v1/messages'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::store
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:177
 * @route '/api/mobile/v1/messages'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::doctors
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:224
 * @route '/api/mobile/v1/messages/doctors'
 */
export const doctors = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: doctors.url(options),
    method: 'get',
});

doctors.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/messages/doctors',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::doctors
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:224
 * @route '/api/mobile/v1/messages/doctors'
 */
doctors.url = (options?: RouteQueryOptions) => {
    return doctors.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::doctors
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:224
 * @route '/api/mobile/v1/messages/doctors'
 */
doctors.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: doctors.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::doctors
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:224
 * @route '/api/mobile/v1/messages/doctors'
 */
doctors.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: doctors.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::read
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:270
 * @route '/api/mobile/v1/messages/{id}/read'
 */
export const read = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: read.url(args, options),
    method: 'post',
});

read.definition = {
    methods: ['post'],
    url: '/api/mobile/v1/messages/{id}/read',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::read
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:270
 * @route '/api/mobile/v1/messages/{id}/read'
 */
read.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return read.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::read
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:270
 * @route '/api/mobile/v1/messages/{id}/read'
 */
read.post = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: read.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::unreadCount
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:311
 * @route '/api/mobile/v1/messages/unread-count'
 */
export const unreadCount = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: unreadCount.url(options),
    method: 'get',
});

unreadCount.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/messages/unread-count',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::unreadCount
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:311
 * @route '/api/mobile/v1/messages/unread-count'
 */
unreadCount.url = (options?: RouteQueryOptions) => {
    return unreadCount.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::unreadCount
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:311
 * @route '/api/mobile/v1/messages/unread-count'
 */
unreadCount.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: unreadCount.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\MessageController::unreadCount
 * @see app/Http/Controllers/Api/Mobile/MessageController.php:311
 * @route '/api/mobile/v1/messages/unread-count'
 */
unreadCount.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: unreadCount.url(options),
    method: 'head',
});

const messages = {
    index: Object.assign(index, index),
    conversation: Object.assign(conversation, conversation),
    store: Object.assign(store, store),
    doctors: Object.assign(doctors, doctors),
    read: Object.assign(read, read),
    unreadCount: Object.assign(unreadCount, unreadCount),
};

export default messages;
