import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
import deliveries5c6093 from './deliveries';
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

const deliveryRooms = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    update: Object.assign(update, update),
    deliveries: Object.assign(deliveries, deliveries5c6093),
};

export default deliveryRooms;
