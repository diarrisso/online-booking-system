import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
import appearance331540 from './appearance';
import application from './application';
/**
 * @see \App\Http\Controllers\Admin\SettingsController::index
 * @see app/Http/Controllers/Admin/SettingsController.php:14
 * @route '/admin/settings'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/settings',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\SettingsController::index
 * @see app/Http/Controllers/Admin/SettingsController.php:14
 * @route '/admin/settings'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\SettingsController::index
 * @see app/Http/Controllers/Admin/SettingsController.php:14
 * @route '/admin/settings'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\SettingsController::index
 * @see app/Http/Controllers/Admin/SettingsController.php:14
 * @route '/admin/settings'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\SettingsController::update
 * @see app/Http/Controllers/Admin/SettingsController.php:94
 * @route '/admin/settings'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/admin/settings',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\SettingsController::update
 * @see app/Http/Controllers/Admin/SettingsController.php:94
 * @route '/admin/settings'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\SettingsController::update
 * @see app/Http/Controllers/Admin/SettingsController.php:94
 * @route '/admin/settings'
 */
update.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\AppearanceSettingsController::appearance
 * @see app/Http/Controllers/Admin/AppearanceSettingsController.php:21
 * @route '/admin/settings/appearance'
 */
export const appearance = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: appearance.url(options),
    method: 'get',
});

appearance.definition = {
    methods: ['get', 'head'],
    url: '/admin/settings/appearance',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\AppearanceSettingsController::appearance
 * @see app/Http/Controllers/Admin/AppearanceSettingsController.php:21
 * @route '/admin/settings/appearance'
 */
appearance.url = (options?: RouteQueryOptions) => {
    return appearance.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AppearanceSettingsController::appearance
 * @see app/Http/Controllers/Admin/AppearanceSettingsController.php:21
 * @route '/admin/settings/appearance'
 */
appearance.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: appearance.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\AppearanceSettingsController::appearance
 * @see app/Http/Controllers/Admin/AppearanceSettingsController.php:21
 * @route '/admin/settings/appearance'
 */
appearance.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: appearance.url(options),
    method: 'head',
});

const settings = {
    index: Object.assign(index, index),
    update: Object.assign(update, update),
    appearance: Object.assign(appearance, appearance331540),
    application: Object.assign(application, application),
};

export default settings;
