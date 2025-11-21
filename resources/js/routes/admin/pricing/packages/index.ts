import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\PricingController::store
 * @see app/Http/Controllers/Admin/PricingController.php:254
 * @route '/admin/pricing/packages'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/pricing/packages',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PricingController::store
 * @see app/Http/Controllers/Admin/PricingController.php:254
 * @route '/admin/pricing/packages'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PricingController::store
 * @see app/Http/Controllers/Admin/PricingController.php:254
 * @route '/admin/pricing/packages'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

const packages = {
    store: Object.assign(store, store),
};

export default packages;
