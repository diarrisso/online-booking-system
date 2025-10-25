import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\AppearanceSettingsController::index
 * @see app/Http/Controllers/Admin/AppearanceSettingsController.php:21
 * @route '/admin/settings/appearance'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/settings/appearance',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\AppearanceSettingsController::index
 * @see app/Http/Controllers/Admin/AppearanceSettingsController.php:21
 * @route '/admin/settings/appearance'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AppearanceSettingsController::index
 * @see app/Http/Controllers/Admin/AppearanceSettingsController.php:21
 * @route '/admin/settings/appearance'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\AppearanceSettingsController::index
 * @see app/Http/Controllers/Admin/AppearanceSettingsController.php:21
 * @route '/admin/settings/appearance'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\AppearanceSettingsController::update
 * @see app/Http/Controllers/Admin/AppearanceSettingsController.php:61
 * @route '/admin/settings/appearance'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/admin/settings/appearance',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\AppearanceSettingsController::update
 * @see app/Http/Controllers/Admin/AppearanceSettingsController.php:61
 * @route '/admin/settings/appearance'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AppearanceSettingsController::update
 * @see app/Http/Controllers/Admin/AppearanceSettingsController.php:61
 * @route '/admin/settings/appearance'
 */
update.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\AppearanceSettingsController::reset
 * @see app/Http/Controllers/Admin/AppearanceSettingsController.php:74
 * @route '/admin/settings/appearance/reset'
 */
export const reset = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reset.url(options),
    method: 'post',
});

reset.definition = {
    methods: ['post'],
    url: '/admin/settings/appearance/reset',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\AppearanceSettingsController::reset
 * @see app/Http/Controllers/Admin/AppearanceSettingsController.php:74
 * @route '/admin/settings/appearance/reset'
 */
reset.url = (options?: RouteQueryOptions) => {
    return reset.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AppearanceSettingsController::reset
 * @see app/Http/Controllers/Admin/AppearanceSettingsController.php:74
 * @route '/admin/settings/appearance/reset'
 */
reset.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reset.url(options),
    method: 'post',
});

const AppearanceSettingsController = { index, update, reset };

export default AppearanceSettingsController;
