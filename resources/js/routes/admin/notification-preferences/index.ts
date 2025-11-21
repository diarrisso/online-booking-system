import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\NotificationPreferenceController::index
 * @see app/Http/Controllers/Admin/NotificationPreferenceController.php:12
 * @route '/admin/notification-preferences'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/notification-preferences',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\NotificationPreferenceController::index
 * @see app/Http/Controllers/Admin/NotificationPreferenceController.php:12
 * @route '/admin/notification-preferences'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\NotificationPreferenceController::index
 * @see app/Http/Controllers/Admin/NotificationPreferenceController.php:12
 * @route '/admin/notification-preferences'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\NotificationPreferenceController::index
 * @see app/Http/Controllers/Admin/NotificationPreferenceController.php:12
 * @route '/admin/notification-preferences'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\NotificationPreferenceController::update
 * @see app/Http/Controllers/Admin/NotificationPreferenceController.php:40
 * @route '/admin/notification-preferences'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/admin/notification-preferences',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\NotificationPreferenceController::update
 * @see app/Http/Controllers/Admin/NotificationPreferenceController.php:40
 * @route '/admin/notification-preferences'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\NotificationPreferenceController::update
 * @see app/Http/Controllers/Admin/NotificationPreferenceController.php:40
 * @route '/admin/notification-preferences'
 */
update.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
});

const notificationPreferences = {
    index: Object.assign(index, index),
    update: Object.assign(update, update),
};

export default notificationPreferences;
