import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::index
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:20
 * @route '/admin/partners'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/partners',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::index
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:20
 * @route '/admin/partners'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::index
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:20
 * @route '/admin/partners'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::index
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:20
 * @route '/admin/partners'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::create
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:54
 * @route '/admin/partners/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/admin/partners/create',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::create
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:54
 * @route '/admin/partners/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::create
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:54
 * @route '/admin/partners/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::create
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:54
 * @route '/admin/partners/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::store
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:62
 * @route '/admin/partners'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/partners',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::store
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:62
 * @route '/admin/partners'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::store
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:62
 * @route '/admin/partners'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::show
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:104
 * @route '/admin/partners/{partner}'
 */
export const show = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/admin/partners/{partner}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::show
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:104
 * @route '/admin/partners/{partner}'
 */
show.url = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { partner: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { partner: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            partner: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        partner: typeof args.partner === 'object' ? args.partner.id : args.partner,
    };

    return show.definition.url.replace('{partner}', parsedArgs.partner.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::show
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:104
 * @route '/admin/partners/{partner}'
 */
show.get = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::show
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:104
 * @route '/admin/partners/{partner}'
 */
show.head = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::edit
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:125
 * @route '/admin/partners/{partner}/edit'
 */
export const edit = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

edit.definition = {
    methods: ['get', 'head'],
    url: '/admin/partners/{partner}/edit',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::edit
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:125
 * @route '/admin/partners/{partner}/edit'
 */
edit.url = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { partner: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { partner: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            partner: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        partner: typeof args.partner === 'object' ? args.partner.id : args.partner,
    };

    return edit.definition.url.replace('{partner}', parsedArgs.partner.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::edit
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:125
 * @route '/admin/partners/{partner}/edit'
 */
edit.get = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::edit
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:125
 * @route '/admin/partners/{partner}/edit'
 */
edit.head = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::update
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:135
 * @route '/admin/partners/{partner}'
 */
export const update = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/admin/partners/{partner}',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::update
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:135
 * @route '/admin/partners/{partner}'
 */
update.url = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { partner: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { partner: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            partner: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        partner: typeof args.partner === 'object' ? args.partner.id : args.partner,
    };

    return update.definition.url.replace('{partner}', parsedArgs.partner.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::update
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:135
 * @route '/admin/partners/{partner}'
 */
update.put = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::destroy
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:195
 * @route '/admin/partners/{partner}'
 */
export const destroy = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/partners/{partner}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::destroy
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:195
 * @route '/admin/partners/{partner}'
 */
destroy.url = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { partner: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { partner: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            partner: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        partner: typeof args.partner === 'object' ? args.partner.id : args.partner,
    };

    return destroy.definition.url.replace('{partner}', parsedArgs.partner.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::destroy
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:195
 * @route '/admin/partners/{partner}'
 */
destroy.delete = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::resetPassword
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:162
 * @route '/admin/partners/{partner}/reset-password'
 */
export const resetPassword = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: resetPassword.url(args, options),
    method: 'post',
});

resetPassword.definition = {
    methods: ['post'],
    url: '/admin/partners/{partner}/reset-password',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::resetPassword
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:162
 * @route '/admin/partners/{partner}/reset-password'
 */
resetPassword.url = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { partner: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { partner: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            partner: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        partner: typeof args.partner === 'object' ? args.partner.id : args.partner,
    };

    return resetPassword.definition.url.replace('{partner}', parsedArgs.partner.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::resetPassword
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:162
 * @route '/admin/partners/{partner}/reset-password'
 */
resetPassword.post = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: resetPassword.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::toggleStatus
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:179
 * @route '/admin/partners/{partner}/toggle-status'
 */
export const toggleStatus = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: toggleStatus.url(args, options),
    method: 'post',
});

toggleStatus.definition = {
    methods: ['post'],
    url: '/admin/partners/{partner}/toggle-status',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::toggleStatus
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:179
 * @route '/admin/partners/{partner}/toggle-status'
 */
toggleStatus.url = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { partner: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { partner: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            partner: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        partner: typeof args.partner === 'object' ? args.partner.id : args.partner,
    };

    return toggleStatus.definition.url.replace('{partner}', parsedArgs.partner.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ExternalPartnerManagementController::toggleStatus
 * @see app/Http/Controllers/Admin/ExternalPartnerManagementController.php:179
 * @route '/admin/partners/{partner}/toggle-status'
 */
toggleStatus.post = (
    args: { partner: number | { id: number } } | [partner: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: toggleStatus.url(args, options),
    method: 'post',
});

const partners = {
    index: Object.assign(index, index),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    edit: Object.assign(edit, edit),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
    resetPassword: Object.assign(resetPassword, resetPassword),
    toggleStatus: Object.assign(toggleStatus, toggleStatus),
};

export default partners;
