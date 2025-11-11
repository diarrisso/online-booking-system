import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::update
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:137
 * @route '/admin/settings/application/business-hours'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/admin/settings/application/business-hours',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::update
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:137
 * @route '/admin/settings/application/business-hours'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::update
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:137
 * @route '/admin/settings/application/business-hours'
 */
update.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
});

const businessHours = {
    update: Object.assign(update, update),
};

export default businessHours;
