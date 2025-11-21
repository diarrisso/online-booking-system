import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\PricingController::store
 * @see app/Http/Controllers/Admin/PricingController.php:216
 * @route '/admin/pricing/discounts'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/pricing/discounts',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PricingController::store
 * @see app/Http/Controllers/Admin/PricingController.php:216
 * @route '/admin/pricing/discounts'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PricingController::store
 * @see app/Http/Controllers/Admin/PricingController.php:216
 * @route '/admin/pricing/discounts'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

const discounts = {
    store: Object.assign(store, store),
};

export default discounts;
