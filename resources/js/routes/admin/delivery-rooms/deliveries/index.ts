import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::store
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:131
 * @route '/admin/delivery-rooms/deliveries'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/delivery-rooms/deliveries',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::store
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:131
 * @route '/admin/delivery-rooms/deliveries'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::store
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:131
 * @route '/admin/delivery-rooms/deliveries'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::show
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:229
 * @route '/admin/delivery-rooms/deliveries/{delivery}'
 */
export const show = (
    args: { delivery: number | { id: number } } | [delivery: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/admin/delivery-rooms/deliveries/{delivery}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::show
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:229
 * @route '/admin/delivery-rooms/deliveries/{delivery}'
 */
show.url = (
    args: { delivery: number | { id: number } } | [delivery: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { delivery: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { delivery: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            delivery: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        delivery: typeof args.delivery === 'object' ? args.delivery.id : args.delivery,
    };

    return show.definition.url.replace('{delivery}', parsedArgs.delivery.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::show
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:229
 * @route '/admin/delivery-rooms/deliveries/{delivery}'
 */
show.get = (
    args: { delivery: number | { id: number } } | [delivery: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::show
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:229
 * @route '/admin/delivery-rooms/deliveries/{delivery}'
 */
show.head = (
    args: { delivery: number | { id: number } } | [delivery: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::update
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:161
 * @route '/admin/delivery-rooms/deliveries/{delivery}'
 */
export const update = (
    args: { delivery: number | { id: number } } | [delivery: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/admin/delivery-rooms/deliveries/{delivery}',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::update
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:161
 * @route '/admin/delivery-rooms/deliveries/{delivery}'
 */
update.url = (
    args: { delivery: number | { id: number } } | [delivery: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { delivery: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { delivery: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            delivery: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        delivery: typeof args.delivery === 'object' ? args.delivery.id : args.delivery,
    };

    return update.definition.url.replace('{delivery}', parsedArgs.delivery.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::update
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:161
 * @route '/admin/delivery-rooms/deliveries/{delivery}'
 */
update.put = (
    args: { delivery: number | { id: number } } | [delivery: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::complete
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:190
 * @route '/admin/delivery-rooms/deliveries/{delivery}/complete'
 */
export const complete = (
    args: { delivery: number | { id: number } } | [delivery: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: complete.url(args, options),
    method: 'post',
});

complete.definition = {
    methods: ['post'],
    url: '/admin/delivery-rooms/deliveries/{delivery}/complete',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::complete
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:190
 * @route '/admin/delivery-rooms/deliveries/{delivery}/complete'
 */
complete.url = (
    args: { delivery: number | { id: number } } | [delivery: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { delivery: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { delivery: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            delivery: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        delivery: typeof args.delivery === 'object' ? args.delivery.id : args.delivery,
    };

    return complete.definition.url.replace('{delivery}', parsedArgs.delivery.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::complete
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:190
 * @route '/admin/delivery-rooms/deliveries/{delivery}/complete'
 */
complete.post = (
    args: { delivery: number | { id: number } } | [delivery: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: complete.url(args, options),
    method: 'post',
});

const deliveries = {
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    update: Object.assign(update, update),
    complete: Object.assign(complete, complete),
};

export default deliveries;
