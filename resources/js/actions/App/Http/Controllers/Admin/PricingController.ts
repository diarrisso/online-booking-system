import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\PricingController::index
 * @see app/Http/Controllers/Admin/PricingController.php:22
 * @route '/admin/pricing'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/pricing',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PricingController::index
 * @see app/Http/Controllers/Admin/PricingController.php:22
 * @route '/admin/pricing'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PricingController::index
 * @see app/Http/Controllers/Admin/PricingController.php:22
 * @route '/admin/pricing'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PricingController::index
 * @see app/Http/Controllers/Admin/PricingController.php:22
 * @route '/admin/pricing'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PricingController::create
 * @see app/Http/Controllers/Admin/PricingController.php:54
 * @route '/admin/pricing/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/admin/pricing/create',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PricingController::create
 * @see app/Http/Controllers/Admin/PricingController.php:54
 * @route '/admin/pricing/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PricingController::create
 * @see app/Http/Controllers/Admin/PricingController.php:54
 * @route '/admin/pricing/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PricingController::create
 * @see app/Http/Controllers/Admin/PricingController.php:54
 * @route '/admin/pricing/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PricingController::store
 * @see app/Http/Controllers/Admin/PricingController.php:67
 * @route '/admin/pricing'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/pricing',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PricingController::store
 * @see app/Http/Controllers/Admin/PricingController.php:67
 * @route '/admin/pricing'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PricingController::store
 * @see app/Http/Controllers/Admin/PricingController.php:67
 * @route '/admin/pricing'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PricingController::edit
 * @see app/Http/Controllers/Admin/PricingController.php:100
 * @route '/admin/pricing/{pricing}/edit'
 */
export const edit = (
    args: { pricing: number | { id: number } } | [pricing: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

edit.definition = {
    methods: ['get', 'head'],
    url: '/admin/pricing/{pricing}/edit',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PricingController::edit
 * @see app/Http/Controllers/Admin/PricingController.php:100
 * @route '/admin/pricing/{pricing}/edit'
 */
edit.url = (
    args: { pricing: number | { id: number } } | [pricing: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { pricing: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { pricing: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            pricing: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        pricing: typeof args.pricing === 'object' ? args.pricing.id : args.pricing,
    };

    return edit.definition.url.replace('{pricing}', parsedArgs.pricing.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PricingController::edit
 * @see app/Http/Controllers/Admin/PricingController.php:100
 * @route '/admin/pricing/{pricing}/edit'
 */
edit.get = (
    args: { pricing: number | { id: number } } | [pricing: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PricingController::edit
 * @see app/Http/Controllers/Admin/PricingController.php:100
 * @route '/admin/pricing/{pricing}/edit'
 */
edit.head = (
    args: { pricing: number | { id: number } } | [pricing: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PricingController::update
 * @see app/Http/Controllers/Admin/PricingController.php:114
 * @route '/admin/pricing/{pricing}'
 */
export const update = (
    args: { pricing: number | { id: number } } | [pricing: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/admin/pricing/{pricing}',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\PricingController::update
 * @see app/Http/Controllers/Admin/PricingController.php:114
 * @route '/admin/pricing/{pricing}'
 */
update.url = (
    args: { pricing: number | { id: number } } | [pricing: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { pricing: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { pricing: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            pricing: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        pricing: typeof args.pricing === 'object' ? args.pricing.id : args.pricing,
    };

    return update.definition.url.replace('{pricing}', parsedArgs.pricing.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PricingController::update
 * @see app/Http/Controllers/Admin/PricingController.php:114
 * @route '/admin/pricing/{pricing}'
 */
update.put = (
    args: { pricing: number | { id: number } } | [pricing: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\PricingController::destroy
 * @see app/Http/Controllers/Admin/PricingController.php:154
 * @route '/admin/pricing/{pricing}'
 */
export const destroy = (
    args: { pricing: number | { id: number } } | [pricing: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/pricing/{pricing}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\PricingController::destroy
 * @see app/Http/Controllers/Admin/PricingController.php:154
 * @route '/admin/pricing/{pricing}'
 */
destroy.url = (
    args: { pricing: number | { id: number } } | [pricing: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { pricing: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { pricing: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            pricing: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        pricing: typeof args.pricing === 'object' ? args.pricing.id : args.pricing,
    };

    return destroy.definition.url.replace('{pricing}', parsedArgs.pricing.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PricingController::destroy
 * @see app/Http/Controllers/Admin/PricingController.php:154
 * @route '/admin/pricing/{pricing}'
 */
destroy.delete = (
    args: { pricing: number | { id: number } } | [pricing: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\PricingController::doctorOverrides
 * @see app/Http/Controllers/Admin/PricingController.php:165
 * @route '/admin/pricing/doctor-overrides'
 */
export const doctorOverrides = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: doctorOverrides.url(options),
    method: 'get',
});

doctorOverrides.definition = {
    methods: ['get', 'head'],
    url: '/admin/pricing/doctor-overrides',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PricingController::doctorOverrides
 * @see app/Http/Controllers/Admin/PricingController.php:165
 * @route '/admin/pricing/doctor-overrides'
 */
doctorOverrides.url = (options?: RouteQueryOptions) => {
    return doctorOverrides.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PricingController::doctorOverrides
 * @see app/Http/Controllers/Admin/PricingController.php:165
 * @route '/admin/pricing/doctor-overrides'
 */
doctorOverrides.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: doctorOverrides.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PricingController::doctorOverrides
 * @see app/Http/Controllers/Admin/PricingController.php:165
 * @route '/admin/pricing/doctor-overrides'
 */
doctorOverrides.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: doctorOverrides.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PricingController::storeDoctorOverride
 * @see app/Http/Controllers/Admin/PricingController.php:184
 * @route '/admin/pricing/doctor-overrides'
 */
export const storeDoctorOverride = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeDoctorOverride.url(options),
    method: 'post',
});

storeDoctorOverride.definition = {
    methods: ['post'],
    url: '/admin/pricing/doctor-overrides',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PricingController::storeDoctorOverride
 * @see app/Http/Controllers/Admin/PricingController.php:184
 * @route '/admin/pricing/doctor-overrides'
 */
storeDoctorOverride.url = (options?: RouteQueryOptions) => {
    return storeDoctorOverride.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PricingController::storeDoctorOverride
 * @see app/Http/Controllers/Admin/PricingController.php:184
 * @route '/admin/pricing/doctor-overrides'
 */
storeDoctorOverride.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeDoctorOverride.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PricingController::discounts
 * @see app/Http/Controllers/Admin/PricingController.php:204
 * @route '/admin/pricing/discounts'
 */
export const discounts = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: discounts.url(options),
    method: 'get',
});

discounts.definition = {
    methods: ['get', 'head'],
    url: '/admin/pricing/discounts',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PricingController::discounts
 * @see app/Http/Controllers/Admin/PricingController.php:204
 * @route '/admin/pricing/discounts'
 */
discounts.url = (options?: RouteQueryOptions) => {
    return discounts.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PricingController::discounts
 * @see app/Http/Controllers/Admin/PricingController.php:204
 * @route '/admin/pricing/discounts'
 */
discounts.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: discounts.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PricingController::discounts
 * @see app/Http/Controllers/Admin/PricingController.php:204
 * @route '/admin/pricing/discounts'
 */
discounts.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: discounts.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PricingController::storeDiscount
 * @see app/Http/Controllers/Admin/PricingController.php:216
 * @route '/admin/pricing/discounts'
 */
export const storeDiscount = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeDiscount.url(options),
    method: 'post',
});

storeDiscount.definition = {
    methods: ['post'],
    url: '/admin/pricing/discounts',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PricingController::storeDiscount
 * @see app/Http/Controllers/Admin/PricingController.php:216
 * @route '/admin/pricing/discounts'
 */
storeDiscount.url = (options?: RouteQueryOptions) => {
    return storeDiscount.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PricingController::storeDiscount
 * @see app/Http/Controllers/Admin/PricingController.php:216
 * @route '/admin/pricing/discounts'
 */
storeDiscount.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeDiscount.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PricingController::packages
 * @see app/Http/Controllers/Admin/PricingController.php:240
 * @route '/admin/pricing/packages'
 */
export const packages = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: packages.url(options),
    method: 'get',
});

packages.definition = {
    methods: ['get', 'head'],
    url: '/admin/pricing/packages',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PricingController::packages
 * @see app/Http/Controllers/Admin/PricingController.php:240
 * @route '/admin/pricing/packages'
 */
packages.url = (options?: RouteQueryOptions) => {
    return packages.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PricingController::packages
 * @see app/Http/Controllers/Admin/PricingController.php:240
 * @route '/admin/pricing/packages'
 */
packages.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: packages.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PricingController::packages
 * @see app/Http/Controllers/Admin/PricingController.php:240
 * @route '/admin/pricing/packages'
 */
packages.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: packages.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PricingController::storePackage
 * @see app/Http/Controllers/Admin/PricingController.php:254
 * @route '/admin/pricing/packages'
 */
export const storePackage = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storePackage.url(options),
    method: 'post',
});

storePackage.definition = {
    methods: ['post'],
    url: '/admin/pricing/packages',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PricingController::storePackage
 * @see app/Http/Controllers/Admin/PricingController.php:254
 * @route '/admin/pricing/packages'
 */
storePackage.url = (options?: RouteQueryOptions) => {
    return storePackage.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PricingController::storePackage
 * @see app/Http/Controllers/Admin/PricingController.php:254
 * @route '/admin/pricing/packages'
 */
storePackage.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storePackage.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PricingController::history
 * @see app/Http/Controllers/Admin/PricingController.php:276
 * @route '/admin/pricing/history'
 */
export const history = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: history.url(options),
    method: 'get',
});

history.definition = {
    methods: ['get', 'head'],
    url: '/admin/pricing/history',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PricingController::history
 * @see app/Http/Controllers/Admin/PricingController.php:276
 * @route '/admin/pricing/history'
 */
history.url = (options?: RouteQueryOptions) => {
    return history.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PricingController::history
 * @see app/Http/Controllers/Admin/PricingController.php:276
 * @route '/admin/pricing/history'
 */
history.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: history.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PricingController::history
 * @see app/Http/Controllers/Admin/PricingController.php:276
 * @route '/admin/pricing/history'
 */
history.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: history.url(options),
    method: 'head',
});

const PricingController = {
    index,
    create,
    store,
    edit,
    update,
    destroy,
    doctorOverrides,
    storeDoctorOverride,
    discounts,
    storeDiscount,
    packages,
    storePackage,
    history,
};

export default PricingController;
