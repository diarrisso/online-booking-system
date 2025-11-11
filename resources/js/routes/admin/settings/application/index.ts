import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
import businessHours from './business-hours';
import vatRates from './vat-rates';
/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::index
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:16
 * @route '/admin/settings/application'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/settings/application',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::index
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:16
 * @route '/admin/settings/application'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::index
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:16
 * @route '/admin/settings/application'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::index
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:16
 * @route '/admin/settings/application'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::update
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:32
 * @route '/admin/settings/application'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/admin/settings/application',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::update
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:32
 * @route '/admin/settings/application'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::update
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:32
 * @route '/admin/settings/application'
 */
update.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::switchFacilityType
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:76
 * @route '/admin/settings/application/switch-facility-type'
 */
export const switchFacilityType = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: switchFacilityType.url(options),
    method: 'post',
});

switchFacilityType.definition = {
    methods: ['post'],
    url: '/admin/settings/application/switch-facility-type',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::switchFacilityType
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:76
 * @route '/admin/settings/application/switch-facility-type'
 */
switchFacilityType.url = (options?: RouteQueryOptions) => {
    return switchFacilityType.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::switchFacilityType
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:76
 * @route '/admin/settings/application/switch-facility-type'
 */
switchFacilityType.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: switchFacilityType.url(options),
    method: 'post',
});

const application = {
    index: Object.assign(index, index),
    update: Object.assign(update, update),
    switchFacilityType: Object.assign(switchFacilityType, switchFacilityType),
    vatRates: Object.assign(vatRates, vatRates),
    businessHours: Object.assign(businessHours, businessHours),
};

export default application;
