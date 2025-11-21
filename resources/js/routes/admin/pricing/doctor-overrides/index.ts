import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\PricingController::store
 * @see app/Http/Controllers/Admin/PricingController.php:184
 * @route '/admin/pricing/doctor-overrides'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/pricing/doctor-overrides',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PricingController::store
 * @see app/Http/Controllers/Admin/PricingController.php:184
 * @route '/admin/pricing/doctor-overrides'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PricingController::store
 * @see app/Http/Controllers/Admin/PricingController.php:184
 * @route '/admin/pricing/doctor-overrides'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

const doctorOverrides = {
    store: Object.assign(store, store),
};

export default doctorOverrides;
