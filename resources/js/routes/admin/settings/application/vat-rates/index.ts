import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::update
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:110
 * @route '/admin/settings/application/vat-rates'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/admin/settings/application/vat-rates',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::update
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:110
 * @route '/admin/settings/application/vat-rates'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::update
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:110
 * @route '/admin/settings/application/vat-rates'
 */
update.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
});

const vatRates = {
    update: Object.assign(update, update),
};

export default vatRates;
