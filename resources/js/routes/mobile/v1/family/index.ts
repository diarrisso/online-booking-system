import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Mobile\FamilyMemberController::index
 * @see app/Http/Controllers/Api/Mobile/FamilyMemberController.php:14
 * @route '/api/mobile/v1/family-members'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/family-members',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\FamilyMemberController::index
 * @see app/Http/Controllers/Api/Mobile/FamilyMemberController.php:14
 * @route '/api/mobile/v1/family-members'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\FamilyMemberController::index
 * @see app/Http/Controllers/Api/Mobile/FamilyMemberController.php:14
 * @route '/api/mobile/v1/family-members'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\FamilyMemberController::index
 * @see app/Http/Controllers/Api/Mobile/FamilyMemberController.php:14
 * @route '/api/mobile/v1/family-members'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\FamilyMemberController::store
 * @see app/Http/Controllers/Api/Mobile/FamilyMemberController.php:65
 * @route '/api/mobile/v1/family-members'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/api/mobile/v1/family-members',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\FamilyMemberController::store
 * @see app/Http/Controllers/Api/Mobile/FamilyMemberController.php:65
 * @route '/api/mobile/v1/family-members'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\FamilyMemberController::store
 * @see app/Http/Controllers/Api/Mobile/FamilyMemberController.php:65
 * @route '/api/mobile/v1/family-members'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\FamilyMemberController::show
 * @see app/Http/Controllers/Api/Mobile/FamilyMemberController.php:49
 * @route '/api/mobile/v1/family-members/{id}'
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
    url: '/api/mobile/v1/family-members/{id}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\FamilyMemberController::show
 * @see app/Http/Controllers/Api/Mobile/FamilyMemberController.php:49
 * @route '/api/mobile/v1/family-members/{id}'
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
 * @see \App\Http\Controllers\Api\Mobile\FamilyMemberController::show
 * @see app/Http/Controllers/Api/Mobile/FamilyMemberController.php:49
 * @route '/api/mobile/v1/family-members/{id}'
 */
show.get = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\FamilyMemberController::show
 * @see app/Http/Controllers/Api/Mobile/FamilyMemberController.php:49
 * @route '/api/mobile/v1/family-members/{id}'
 */
show.head = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\FamilyMemberController::update
 * @see app/Http/Controllers/Api/Mobile/FamilyMemberController.php:97
 * @route '/api/mobile/v1/family-members/{id}'
 */
export const update = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/api/mobile/v1/family-members/{id}',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\FamilyMemberController::update
 * @see app/Http/Controllers/Api/Mobile/FamilyMemberController.php:97
 * @route '/api/mobile/v1/family-members/{id}'
 */
update.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return update.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\FamilyMemberController::update
 * @see app/Http/Controllers/Api/Mobile/FamilyMemberController.php:97
 * @route '/api/mobile/v1/family-members/{id}'
 */
update.put = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\FamilyMemberController::destroy
 * @see app/Http/Controllers/Api/Mobile/FamilyMemberController.php:129
 * @route '/api/mobile/v1/family-members/{id}'
 */
export const destroy = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/api/mobile/v1/family-members/{id}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\FamilyMemberController::destroy
 * @see app/Http/Controllers/Api/Mobile/FamilyMemberController.php:129
 * @route '/api/mobile/v1/family-members/{id}'
 */
destroy.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return destroy.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\FamilyMemberController::destroy
 * @see app/Http/Controllers/Api/Mobile/FamilyMemberController.php:129
 * @route '/api/mobile/v1/family-members/{id}'
 */
destroy.delete = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

const family = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
};

export default family;
