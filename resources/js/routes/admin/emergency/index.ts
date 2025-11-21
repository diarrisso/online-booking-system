import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
import admissions from './admissions';
/**
 * @see \App\Http\Controllers\Admin\EmergencyController::index
 * @see app/Http/Controllers/Admin/EmergencyController.php:24
 * @route '/admin/emergency'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/emergency',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::index
 * @see app/Http/Controllers/Admin/EmergencyController.php:24
 * @route '/admin/emergency'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::index
 * @see app/Http/Controllers/Admin/EmergencyController.php:24
 * @route '/admin/emergency'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::index
 * @see app/Http/Controllers/Admin/EmergencyController.php:24
 * @route '/admin/emergency'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::store
 * @see app/Http/Controllers/Admin/EmergencyController.php:52
 * @route '/admin/emergency'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/emergency',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::store
 * @see app/Http/Controllers/Admin/EmergencyController.php:52
 * @route '/admin/emergency'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::store
 * @see app/Http/Controllers/Admin/EmergencyController.php:52
 * @route '/admin/emergency'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::update
 * @see app/Http/Controllers/Admin/EmergencyController.php:75
 * @route '/admin/emergency/{emergencyRoom}'
 */
export const update = (
    args: { emergencyRoom: number | { id: number } } | [emergencyRoom: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/admin/emergency/{emergencyRoom}',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::update
 * @see app/Http/Controllers/Admin/EmergencyController.php:75
 * @route '/admin/emergency/{emergencyRoom}'
 */
update.url = (
    args: { emergencyRoom: number | { id: number } } | [emergencyRoom: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { emergencyRoom: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { emergencyRoom: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            emergencyRoom: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        emergencyRoom: typeof args.emergencyRoom === 'object' ? args.emergencyRoom.id : args.emergencyRoom,
    };

    return update.definition.url.replace('{emergencyRoom}', parsedArgs.emergencyRoom.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::update
 * @see app/Http/Controllers/Admin/EmergencyController.php:75
 * @route '/admin/emergency/{emergencyRoom}'
 */
update.put = (
    args: { emergencyRoom: number | { id: number } } | [emergencyRoom: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::triage
 * @see app/Http/Controllers/Admin/EmergencyController.php:95
 * @route '/admin/emergency/triage'
 */
export const triage = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: triage.url(options),
    method: 'get',
});

triage.definition = {
    methods: ['get', 'head'],
    url: '/admin/emergency/triage',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::triage
 * @see app/Http/Controllers/Admin/EmergencyController.php:95
 * @route '/admin/emergency/triage'
 */
triage.url = (options?: RouteQueryOptions) => {
    return triage.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::triage
 * @see app/Http/Controllers/Admin/EmergencyController.php:95
 * @route '/admin/emergency/triage'
 */
triage.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: triage.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::triage
 * @see app/Http/Controllers/Admin/EmergencyController.php:95
 * @route '/admin/emergency/triage'
 */
triage.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: triage.url(options),
    method: 'head',
});

const emergency = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    update: Object.assign(update, update),
    triage: Object.assign(triage, triage),
    admissions: Object.assign(admissions, admissions),
};

export default emergency;
