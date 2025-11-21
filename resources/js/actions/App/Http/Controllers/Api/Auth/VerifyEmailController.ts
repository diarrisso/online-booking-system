import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Auth\VerifyEmailController::__invoke
 * @see app/Http/Controllers/Api/Auth/VerifyEmailController.php:16
 * @route '/api/verify-email/{id}/{hash}'
 */
const VerifyEmailController46fb3012a44993f638c07c3db0d6646e = (
    args: { id: string | number; hash: string | number } | [id: string | number, hash: string | number],
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: VerifyEmailController46fb3012a44993f638c07c3db0d6646e.url(args, options),
    method: 'get',
});

VerifyEmailController46fb3012a44993f638c07c3db0d6646e.definition = {
    methods: ['get', 'head'],
    url: '/api/verify-email/{id}/{hash}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Auth\VerifyEmailController::__invoke
 * @see app/Http/Controllers/Api/Auth/VerifyEmailController.php:16
 * @route '/api/verify-email/{id}/{hash}'
 */
VerifyEmailController46fb3012a44993f638c07c3db0d6646e.url = (
    args: { id: string | number; hash: string | number } | [id: string | number, hash: string | number],
    options?: RouteQueryOptions,
) => {
    if (Array.isArray(args)) {
        args = {
            id: args[0],
            hash: args[1],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        id: args.id,
        hash: args.hash,
    };

    return (
        VerifyEmailController46fb3012a44993f638c07c3db0d6646e.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{hash}', parsedArgs.hash.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Api\Auth\VerifyEmailController::__invoke
 * @see app/Http/Controllers/Api/Auth/VerifyEmailController.php:16
 * @route '/api/verify-email/{id}/{hash}'
 */
VerifyEmailController46fb3012a44993f638c07c3db0d6646e.get = (
    args: { id: string | number; hash: string | number } | [id: string | number, hash: string | number],
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: VerifyEmailController46fb3012a44993f638c07c3db0d6646e.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Auth\VerifyEmailController::__invoke
 * @see app/Http/Controllers/Api/Auth/VerifyEmailController.php:16
 * @route '/api/verify-email/{id}/{hash}'
 */
VerifyEmailController46fb3012a44993f638c07c3db0d6646e.head = (
    args: { id: string | number; hash: string | number } | [id: string | number, hash: string | number],
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: VerifyEmailController46fb3012a44993f638c07c3db0d6646e.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Auth\VerifyEmailController::__invoke
 * @see app/Http/Controllers/Api/Auth/VerifyEmailController.php:16
 * @route '/verify-email/{id}/{hash}'
 */
const VerifyEmailController0737cec4d01bad06db09a8f347b80636 = (
    args: { id: string | number; hash: string | number } | [id: string | number, hash: string | number],
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: VerifyEmailController0737cec4d01bad06db09a8f347b80636.url(args, options),
    method: 'get',
});

VerifyEmailController0737cec4d01bad06db09a8f347b80636.definition = {
    methods: ['get', 'head'],
    url: '/verify-email/{id}/{hash}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Auth\VerifyEmailController::__invoke
 * @see app/Http/Controllers/Api/Auth/VerifyEmailController.php:16
 * @route '/verify-email/{id}/{hash}'
 */
VerifyEmailController0737cec4d01bad06db09a8f347b80636.url = (
    args: { id: string | number; hash: string | number } | [id: string | number, hash: string | number],
    options?: RouteQueryOptions,
) => {
    if (Array.isArray(args)) {
        args = {
            id: args[0],
            hash: args[1],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        id: args.id,
        hash: args.hash,
    };

    return (
        VerifyEmailController0737cec4d01bad06db09a8f347b80636.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{hash}', parsedArgs.hash.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Api\Auth\VerifyEmailController::__invoke
 * @see app/Http/Controllers/Api/Auth/VerifyEmailController.php:16
 * @route '/verify-email/{id}/{hash}'
 */
VerifyEmailController0737cec4d01bad06db09a8f347b80636.get = (
    args: { id: string | number; hash: string | number } | [id: string | number, hash: string | number],
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: VerifyEmailController0737cec4d01bad06db09a8f347b80636.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Auth\VerifyEmailController::__invoke
 * @see app/Http/Controllers/Api/Auth/VerifyEmailController.php:16
 * @route '/verify-email/{id}/{hash}'
 */
VerifyEmailController0737cec4d01bad06db09a8f347b80636.head = (
    args: { id: string | number; hash: string | number } | [id: string | number, hash: string | number],
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: VerifyEmailController0737cec4d01bad06db09a8f347b80636.url(args, options),
    method: 'head',
});

const VerifyEmailController = {
    '/api/verify-email/{id}/{hash}': VerifyEmailController46fb3012a44993f638c07c3db0d6646e,
    '/verify-email/{id}/{hash}': VerifyEmailController0737cec4d01bad06db09a8f347b80636,
};

export default VerifyEmailController;
