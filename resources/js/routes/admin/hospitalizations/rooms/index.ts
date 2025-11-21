import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::dashboard
 * @see app/Http/Controllers/Admin/HospitalizationController.php:245
 * @route '/admin/hospitalizations/rooms/dashboard'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
});

dashboard.definition = {
    methods: ['get', 'head'],
    url: '/admin/hospitalizations/rooms/dashboard',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::dashboard
 * @see app/Http/Controllers/Admin/HospitalizationController.php:245
 * @route '/admin/hospitalizations/rooms/dashboard'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::dashboard
 * @see app/Http/Controllers/Admin/HospitalizationController.php:245
 * @route '/admin/hospitalizations/rooms/dashboard'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::dashboard
 * @see app/Http/Controllers/Admin/HospitalizationController.php:245
 * @route '/admin/hospitalizations/rooms/dashboard'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::updateStatus
 * @see app/Http/Controllers/Admin/HospitalizationController.php:271
 * @route '/admin/hospitalizations/rooms/{room}/status'
 */
export const updateStatus = (
    args: { room: number | { id: number } } | [room: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateStatus.url(args, options),
    method: 'patch',
});

updateStatus.definition = {
    methods: ['patch'],
    url: '/admin/hospitalizations/rooms/{room}/status',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::updateStatus
 * @see app/Http/Controllers/Admin/HospitalizationController.php:271
 * @route '/admin/hospitalizations/rooms/{room}/status'
 */
updateStatus.url = (
    args: { room: number | { id: number } } | [room: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { room: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { room: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            room: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        room: typeof args.room === 'object' ? args.room.id : args.room,
    };

    return updateStatus.definition.url.replace('{room}', parsedArgs.room.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::updateStatus
 * @see app/Http/Controllers/Admin/HospitalizationController.php:271
 * @route '/admin/hospitalizations/rooms/{room}/status'
 */
updateStatus.patch = (
    args: { room: number | { id: number } } | [room: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateStatus.url(args, options),
    method: 'patch',
});

const rooms = {
    dashboard: Object.assign(dashboard, dashboard),
    updateStatus: Object.assign(updateStatus, updateStatus),
};

export default rooms;
