import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\PaymentController::index
 * @see app/Http/Controllers/Admin/PaymentController.php:15
 * @route '/admin/payments'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/payments',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PaymentController::index
 * @see app/Http/Controllers/Admin/PaymentController.php:15
 * @route '/admin/payments'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PaymentController::index
 * @see app/Http/Controllers/Admin/PaymentController.php:15
 * @route '/admin/payments'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PaymentController::index
 * @see app/Http/Controllers/Admin/PaymentController.php:15
 * @route '/admin/payments'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PaymentController::create
 * @see app/Http/Controllers/Admin/PaymentController.php:64
 * @route '/admin/payments/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/admin/payments/create',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PaymentController::create
 * @see app/Http/Controllers/Admin/PaymentController.php:64
 * @route '/admin/payments/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PaymentController::create
 * @see app/Http/Controllers/Admin/PaymentController.php:64
 * @route '/admin/payments/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PaymentController::create
 * @see app/Http/Controllers/Admin/PaymentController.php:64
 * @route '/admin/payments/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PaymentController::store
 * @see app/Http/Controllers/Admin/PaymentController.php:85
 * @route '/admin/payments'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/payments',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PaymentController::store
 * @see app/Http/Controllers/Admin/PaymentController.php:85
 * @route '/admin/payments'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PaymentController::store
 * @see app/Http/Controllers/Admin/PaymentController.php:85
 * @route '/admin/payments'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PaymentController::show
 * @see app/Http/Controllers/Admin/PaymentController.php:145
 * @route '/admin/payments/{payment}'
 */
export const show = (
    args: { payment: number | { id: number } } | [payment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/admin/payments/{payment}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PaymentController::show
 * @see app/Http/Controllers/Admin/PaymentController.php:145
 * @route '/admin/payments/{payment}'
 */
show.url = (
    args: { payment: number | { id: number } } | [payment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { payment: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { payment: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            payment: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        payment: typeof args.payment === 'object' ? args.payment.id : args.payment,
    };

    return show.definition.url.replace('{payment}', parsedArgs.payment.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PaymentController::show
 * @see app/Http/Controllers/Admin/PaymentController.php:145
 * @route '/admin/payments/{payment}'
 */
show.get = (
    args: { payment: number | { id: number } } | [payment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PaymentController::show
 * @see app/Http/Controllers/Admin/PaymentController.php:145
 * @route '/admin/payments/{payment}'
 */
show.head = (
    args: { payment: number | { id: number } } | [payment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PaymentController::destroy
 * @see app/Http/Controllers/Admin/PaymentController.php:154
 * @route '/admin/payments/{payment}'
 */
export const destroy = (
    args: { payment: number | { id: number } } | [payment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/payments/{payment}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\PaymentController::destroy
 * @see app/Http/Controllers/Admin/PaymentController.php:154
 * @route '/admin/payments/{payment}'
 */
destroy.url = (
    args: { payment: number | { id: number } } | [payment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { payment: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { payment: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            payment: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        payment: typeof args.payment === 'object' ? args.payment.id : args.payment,
    };

    return destroy.definition.url.replace('{payment}', parsedArgs.payment.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PaymentController::destroy
 * @see app/Http/Controllers/Admin/PaymentController.php:154
 * @route '/admin/payments/{payment}'
 */
destroy.delete = (
    args: { payment: number | { id: number } } | [payment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\PaymentController::processOnlinePayment
 * @see app/Http/Controllers/Admin/PaymentController.php:190
 * @route '/admin/payments/process-online'
 */
export const processOnlinePayment = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: processOnlinePayment.url(options),
    method: 'post',
});

processOnlinePayment.definition = {
    methods: ['post'],
    url: '/admin/payments/process-online',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PaymentController::processOnlinePayment
 * @see app/Http/Controllers/Admin/PaymentController.php:190
 * @route '/admin/payments/process-online'
 */
processOnlinePayment.url = (options?: RouteQueryOptions) => {
    return processOnlinePayment.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PaymentController::processOnlinePayment
 * @see app/Http/Controllers/Admin/PaymentController.php:190
 * @route '/admin/payments/process-online'
 */
processOnlinePayment.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: processOnlinePayment.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PaymentController::generateReceipt
 * @see app/Http/Controllers/Admin/PaymentController.php:263
 * @route '/admin/payments/{payment}/generate-receipt'
 */
export const generateReceipt = (
    args: { payment: number | { id: number } } | [payment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: generateReceipt.url(args, options),
    method: 'post',
});

generateReceipt.definition = {
    methods: ['post'],
    url: '/admin/payments/{payment}/generate-receipt',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PaymentController::generateReceipt
 * @see app/Http/Controllers/Admin/PaymentController.php:263
 * @route '/admin/payments/{payment}/generate-receipt'
 */
generateReceipt.url = (
    args: { payment: number | { id: number } } | [payment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { payment: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { payment: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            payment: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        payment: typeof args.payment === 'object' ? args.payment.id : args.payment,
    };

    return generateReceipt.definition.url.replace('{payment}', parsedArgs.payment.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PaymentController::generateReceipt
 * @see app/Http/Controllers/Admin/PaymentController.php:263
 * @route '/admin/payments/{payment}/generate-receipt'
 */
generateReceipt.post = (
    args: { payment: number | { id: number } } | [payment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: generateReceipt.url(args, options),
    method: 'post',
});

const PaymentController = { index, create, store, show, destroy, processOnlinePayment, generateReceipt };

export default PaymentController;
