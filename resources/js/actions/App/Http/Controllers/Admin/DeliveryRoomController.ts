import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::index
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:24
 * @route '/admin/delivery-rooms'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/delivery-rooms',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::index
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:24
 * @route '/admin/delivery-rooms'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::index
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:24
 * @route '/admin/delivery-rooms'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::index
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:24
 * @route '/admin/delivery-rooms'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::store
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:50
 * @route '/admin/delivery-rooms'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/delivery-rooms',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::store
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:50
 * @route '/admin/delivery-rooms'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::store
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:50
 * @route '/admin/delivery-rooms'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::update
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:74
 * @route '/admin/delivery-rooms/{deliveryRoom}'
 */
export const update = (
    args: { deliveryRoom: number | { id: number } } | [deliveryRoom: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/admin/delivery-rooms/{deliveryRoom}',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::update
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:74
 * @route '/admin/delivery-rooms/{deliveryRoom}'
 */
update.url = (
    args: { deliveryRoom: number | { id: number } } | [deliveryRoom: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { deliveryRoom: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { deliveryRoom: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            deliveryRoom: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        deliveryRoom: typeof args.deliveryRoom === 'object' ? args.deliveryRoom.id : args.deliveryRoom,
    };

    return update.definition.url.replace('{deliveryRoom}', parsedArgs.deliveryRoom.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::update
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:74
 * @route '/admin/delivery-rooms/{deliveryRoom}'
 */
update.put = (
    args: { deliveryRoom: number | { id: number } } | [deliveryRoom: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::deliveries
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:95
 * @route '/admin/delivery-rooms/deliveries'
 */
export const deliveries = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: deliveries.url(options),
    method: 'get',
});

deliveries.definition = {
    methods: ['get', 'head'],
    url: '/admin/delivery-rooms/deliveries',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::deliveries
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:95
 * @route '/admin/delivery-rooms/deliveries'
 */
deliveries.url = (options?: RouteQueryOptions) => {
    return deliveries.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::deliveries
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:95
 * @route '/admin/delivery-rooms/deliveries'
 */
deliveries.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: deliveries.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::deliveries
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:95
 * @route '/admin/delivery-rooms/deliveries'
 */
deliveries.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: deliveries.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::storeDelivery
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:131
 * @route '/admin/delivery-rooms/deliveries'
 */
export const storeDelivery = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeDelivery.url(options),
    method: 'post',
});

storeDelivery.definition = {
    methods: ['post'],
    url: '/admin/delivery-rooms/deliveries',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::storeDelivery
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:131
 * @route '/admin/delivery-rooms/deliveries'
 */
storeDelivery.url = (options?: RouteQueryOptions) => {
    return storeDelivery.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::storeDelivery
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:131
 * @route '/admin/delivery-rooms/deliveries'
 */
storeDelivery.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeDelivery.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::showDelivery
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:229
 * @route '/admin/delivery-rooms/deliveries/{delivery}'
 */
export const showDelivery = (
    args: { delivery: number | { id: number } } | [delivery: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: showDelivery.url(args, options),
    method: 'get',
});

showDelivery.definition = {
    methods: ['get', 'head'],
    url: '/admin/delivery-rooms/deliveries/{delivery}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::showDelivery
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:229
 * @route '/admin/delivery-rooms/deliveries/{delivery}'
 */
showDelivery.url = (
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

    return showDelivery.definition.url.replace('{delivery}', parsedArgs.delivery.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::showDelivery
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:229
 * @route '/admin/delivery-rooms/deliveries/{delivery}'
 */
showDelivery.get = (
    args: { delivery: number | { id: number } } | [delivery: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: showDelivery.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::showDelivery
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:229
 * @route '/admin/delivery-rooms/deliveries/{delivery}'
 */
showDelivery.head = (
    args: { delivery: number | { id: number } } | [delivery: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: showDelivery.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::updateDelivery
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:161
 * @route '/admin/delivery-rooms/deliveries/{delivery}'
 */
export const updateDelivery = (
    args: { delivery: number | { id: number } } | [delivery: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: updateDelivery.url(args, options),
    method: 'put',
});

updateDelivery.definition = {
    methods: ['put'],
    url: '/admin/delivery-rooms/deliveries/{delivery}',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::updateDelivery
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:161
 * @route '/admin/delivery-rooms/deliveries/{delivery}'
 */
updateDelivery.url = (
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

    return updateDelivery.definition.url.replace('{delivery}', parsedArgs.delivery.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::updateDelivery
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:161
 * @route '/admin/delivery-rooms/deliveries/{delivery}'
 */
updateDelivery.put = (
    args: { delivery: number | { id: number } } | [delivery: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: updateDelivery.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::completeDelivery
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:190
 * @route '/admin/delivery-rooms/deliveries/{delivery}/complete'
 */
export const completeDelivery = (
    args: { delivery: number | { id: number } } | [delivery: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: completeDelivery.url(args, options),
    method: 'post',
});

completeDelivery.definition = {
    methods: ['post'],
    url: '/admin/delivery-rooms/deliveries/{delivery}/complete',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::completeDelivery
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:190
 * @route '/admin/delivery-rooms/deliveries/{delivery}/complete'
 */
completeDelivery.url = (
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

    return completeDelivery.definition.url.replace('{delivery}', parsedArgs.delivery.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DeliveryRoomController::completeDelivery
 * @see app/Http/Controllers/Admin/DeliveryRoomController.php:190
 * @route '/admin/delivery-rooms/deliveries/{delivery}/complete'
 */
completeDelivery.post = (
    args: { delivery: number | { id: number } } | [delivery: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: completeDelivery.url(args, options),
    method: 'post',
});

const DeliveryRoomController = { index, store, update, deliveries, storeDelivery, showDelivery, updateDelivery, completeDelivery };

export default DeliveryRoomController;
