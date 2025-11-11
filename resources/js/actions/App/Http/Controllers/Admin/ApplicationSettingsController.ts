import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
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

/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::updateVatRates
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:110
 * @route '/admin/settings/application/vat-rates'
 */
export const updateVatRates = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateVatRates.url(options),
    method: 'put',
});

updateVatRates.definition = {
    methods: ['put'],
    url: '/admin/settings/application/vat-rates',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::updateVatRates
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:110
 * @route '/admin/settings/application/vat-rates'
 */
updateVatRates.url = (options?: RouteQueryOptions) => {
    return updateVatRates.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::updateVatRates
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:110
 * @route '/admin/settings/application/vat-rates'
 */
updateVatRates.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateVatRates.url(options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::updateBusinessHours
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:137
 * @route '/admin/settings/application/business-hours'
 */
export const updateBusinessHours = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateBusinessHours.url(options),
    method: 'put',
});

updateBusinessHours.definition = {
    methods: ['put'],
    url: '/admin/settings/application/business-hours',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::updateBusinessHours
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:137
 * @route '/admin/settings/application/business-hours'
 */
updateBusinessHours.url = (options?: RouteQueryOptions) => {
    return updateBusinessHours.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ApplicationSettingsController::updateBusinessHours
 * @see app/Http/Controllers/Admin/ApplicationSettingsController.php:137
 * @route '/admin/settings/application/business-hours'
 */
updateBusinessHours.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateBusinessHours.url(options),
    method: 'put',
});

const ApplicationSettingsController = { index, update, switchFacilityType, updateVatRates, updateBusinessHours };

export default ApplicationSettingsController;
