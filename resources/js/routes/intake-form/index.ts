import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../wayfinder';
/**
 * @see \App\Http\Controllers\IntakeFormController::show
 * @see app/Http/Controllers/IntakeFormController.php:21
 * @route '/intake-form/{token}'
 */
export const show = (
    args: { token: string | number } | [token: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/intake-form/{token}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\IntakeFormController::show
 * @see app/Http/Controllers/IntakeFormController.php:21
 * @route '/intake-form/{token}'
 */
show.url = (args: { token: string | number } | [token: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { token: args };
    }

    if (Array.isArray(args)) {
        args = {
            token: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        token: args.token,
    };

    return show.definition.url.replace('{token}', parsedArgs.token.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\IntakeFormController::show
 * @see app/Http/Controllers/IntakeFormController.php:21
 * @route '/intake-form/{token}'
 */
show.get = (args: { token: string | number } | [token: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\IntakeFormController::show
 * @see app/Http/Controllers/IntakeFormController.php:21
 * @route '/intake-form/{token}'
 */
show.head = (
    args: { token: string | number } | [token: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\IntakeFormController::store
 * @see app/Http/Controllers/IntakeFormController.php:53
 * @route '/intake-form/{token}'
 */
export const store = (
    args: { token: string | number } | [token: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/intake-form/{token}',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\IntakeFormController::store
 * @see app/Http/Controllers/IntakeFormController.php:53
 * @route '/intake-form/{token}'
 */
store.url = (args: { token: string | number } | [token: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { token: args };
    }

    if (Array.isArray(args)) {
        args = {
            token: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        token: args.token,
    };

    return store.definition.url.replace('{token}', parsedArgs.token.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\IntakeFormController::store
 * @see app/Http/Controllers/IntakeFormController.php:53
 * @route '/intake-form/{token}'
 */
store.post = (
    args: { token: string | number } | [token: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\IntakeFormController::completed
 * @see app/Http/Controllers/IntakeFormController.php:85
 * @route '/intake-form/{token}/completed'
 */
export const completed = (
    args: { token: string | number } | [token: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: completed.url(args, options),
    method: 'get',
});

completed.definition = {
    methods: ['get', 'head'],
    url: '/intake-form/{token}/completed',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\IntakeFormController::completed
 * @see app/Http/Controllers/IntakeFormController.php:85
 * @route '/intake-form/{token}/completed'
 */
completed.url = (args: { token: string | number } | [token: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { token: args };
    }

    if (Array.isArray(args)) {
        args = {
            token: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        token: args.token,
    };

    return completed.definition.url.replace('{token}', parsedArgs.token.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\IntakeFormController::completed
 * @see app/Http/Controllers/IntakeFormController.php:85
 * @route '/intake-form/{token}/completed'
 */
completed.get = (
    args: { token: string | number } | [token: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: completed.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\IntakeFormController::completed
 * @see app/Http/Controllers/IntakeFormController.php:85
 * @route '/intake-form/{token}/completed'
 */
completed.head = (
    args: { token: string | number } | [token: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: completed.url(args, options),
    method: 'head',
});

const intakeForm = {
    show: Object.assign(show, show),
    store: Object.assign(store, store),
    completed: Object.assign(completed, completed),
};

export default intakeForm;
