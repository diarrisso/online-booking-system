import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::index
 * @see app/Http/Controllers/Admin/PrescriptionController.php:25
 * @route '/admin/prescriptions'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/prescriptions',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::index
 * @see app/Http/Controllers/Admin/PrescriptionController.php:25
 * @route '/admin/prescriptions'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::index
 * @see app/Http/Controllers/Admin/PrescriptionController.php:25
 * @route '/admin/prescriptions'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::index
 * @see app/Http/Controllers/Admin/PrescriptionController.php:25
 * @route '/admin/prescriptions'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::create
 * @see app/Http/Controllers/Admin/PrescriptionController.php:60
 * @route '/admin/prescriptions/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/admin/prescriptions/create',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::create
 * @see app/Http/Controllers/Admin/PrescriptionController.php:60
 * @route '/admin/prescriptions/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::create
 * @see app/Http/Controllers/Admin/PrescriptionController.php:60
 * @route '/admin/prescriptions/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::create
 * @see app/Http/Controllers/Admin/PrescriptionController.php:60
 * @route '/admin/prescriptions/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::store
 * @see app/Http/Controllers/Admin/PrescriptionController.php:71
 * @route '/admin/prescriptions'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/prescriptions',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::store
 * @see app/Http/Controllers/Admin/PrescriptionController.php:71
 * @route '/admin/prescriptions'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::store
 * @see app/Http/Controllers/Admin/PrescriptionController.php:71
 * @route '/admin/prescriptions'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::show
 * @see app/Http/Controllers/Admin/PrescriptionController.php:115
 * @route '/admin/prescriptions/{prescription}'
 */
export const show = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/admin/prescriptions/{prescription}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::show
 * @see app/Http/Controllers/Admin/PrescriptionController.php:115
 * @route '/admin/prescriptions/{prescription}'
 */
show.url = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { prescription: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { prescription: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            prescription: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        prescription: typeof args.prescription === 'object' ? args.prescription.id : args.prescription,
    };

    return show.definition.url.replace('{prescription}', parsedArgs.prescription.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::show
 * @see app/Http/Controllers/Admin/PrescriptionController.php:115
 * @route '/admin/prescriptions/{prescription}'
 */
show.get = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::show
 * @see app/Http/Controllers/Admin/PrescriptionController.php:115
 * @route '/admin/prescriptions/{prescription}'
 */
show.head = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::edit
 * @see app/Http/Controllers/Admin/PrescriptionController.php:130
 * @route '/admin/prescriptions/{prescription}/edit'
 */
export const edit = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

edit.definition = {
    methods: ['get', 'head'],
    url: '/admin/prescriptions/{prescription}/edit',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::edit
 * @see app/Http/Controllers/Admin/PrescriptionController.php:130
 * @route '/admin/prescriptions/{prescription}/edit'
 */
edit.url = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { prescription: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { prescription: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            prescription: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        prescription: typeof args.prescription === 'object' ? args.prescription.id : args.prescription,
    };

    return edit.definition.url.replace('{prescription}', parsedArgs.prescription.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::edit
 * @see app/Http/Controllers/Admin/PrescriptionController.php:130
 * @route '/admin/prescriptions/{prescription}/edit'
 */
edit.get = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::edit
 * @see app/Http/Controllers/Admin/PrescriptionController.php:130
 * @route '/admin/prescriptions/{prescription}/edit'
 */
edit.head = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::update
 * @see app/Http/Controllers/Admin/PrescriptionController.php:142
 * @route '/admin/prescriptions/{prescription}'
 */
export const update = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put', 'patch'],
    url: '/admin/prescriptions/{prescription}',
} satisfies RouteDefinition<['put', 'patch']>;

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::update
 * @see app/Http/Controllers/Admin/PrescriptionController.php:142
 * @route '/admin/prescriptions/{prescription}'
 */
update.url = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { prescription: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { prescription: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            prescription: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        prescription: typeof args.prescription === 'object' ? args.prescription.id : args.prescription,
    };

    return update.definition.url.replace('{prescription}', parsedArgs.prescription.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::update
 * @see app/Http/Controllers/Admin/PrescriptionController.php:142
 * @route '/admin/prescriptions/{prescription}'
 */
update.put = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::update
 * @see app/Http/Controllers/Admin/PrescriptionController.php:142
 * @route '/admin/prescriptions/{prescription}'
 */
update.patch = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::destroy
 * @see app/Http/Controllers/Admin/PrescriptionController.php:183
 * @route '/admin/prescriptions/{prescription}'
 */
export const destroy = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/prescriptions/{prescription}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::destroy
 * @see app/Http/Controllers/Admin/PrescriptionController.php:183
 * @route '/admin/prescriptions/{prescription}'
 */
destroy.url = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { prescription: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { prescription: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            prescription: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        prescription: typeof args.prescription === 'object' ? args.prescription.id : args.prescription,
    };

    return destroy.definition.url.replace('{prescription}', parsedArgs.prescription.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::destroy
 * @see app/Http/Controllers/Admin/PrescriptionController.php:183
 * @route '/admin/prescriptions/{prescription}'
 */
destroy.delete = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::download
 * @see app/Http/Controllers/Admin/PrescriptionController.php:194
 * @route '/admin/prescriptions/{prescription}/download'
 */
export const download = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});

download.definition = {
    methods: ['get', 'head'],
    url: '/admin/prescriptions/{prescription}/download',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::download
 * @see app/Http/Controllers/Admin/PrescriptionController.php:194
 * @route '/admin/prescriptions/{prescription}/download'
 */
download.url = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { prescription: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { prescription: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            prescription: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        prescription: typeof args.prescription === 'object' ? args.prescription.id : args.prescription,
    };

    return download.definition.url.replace('{prescription}', parsedArgs.prescription.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::download
 * @see app/Http/Controllers/Admin/PrescriptionController.php:194
 * @route '/admin/prescriptions/{prescription}/download'
 */
download.get = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::download
 * @see app/Http/Controllers/Admin/PrescriptionController.php:194
 * @route '/admin/prescriptions/{prescription}/download'
 */
download.head = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: download.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::dispensed
 * @see app/Http/Controllers/Admin/PrescriptionController.php:203
 * @route '/admin/prescriptions/{prescription}/dispensed'
 */
export const dispensed = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: dispensed.url(args, options),
    method: 'post',
});

dispensed.definition = {
    methods: ['post'],
    url: '/admin/prescriptions/{prescription}/dispensed',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::dispensed
 * @see app/Http/Controllers/Admin/PrescriptionController.php:203
 * @route '/admin/prescriptions/{prescription}/dispensed'
 */
dispensed.url = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { prescription: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { prescription: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            prescription: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        prescription: typeof args.prescription === 'object' ? args.prescription.id : args.prescription,
    };

    return dispensed.definition.url.replace('{prescription}', parsedArgs.prescription.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::dispensed
 * @see app/Http/Controllers/Admin/PrescriptionController.php:203
 * @route '/admin/prescriptions/{prescription}/dispensed'
 */
dispensed.post = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: dispensed.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::renew
 * @see app/Http/Controllers/Admin/PrescriptionController.php:222
 * @route '/admin/prescriptions/{prescription}/renew'
 */
export const renew = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: renew.url(args, options),
    method: 'post',
});

renew.definition = {
    methods: ['post'],
    url: '/admin/prescriptions/{prescription}/renew',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::renew
 * @see app/Http/Controllers/Admin/PrescriptionController.php:222
 * @route '/admin/prescriptions/{prescription}/renew'
 */
renew.url = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { prescription: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { prescription: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            prescription: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        prescription: typeof args.prescription === 'object' ? args.prescription.id : args.prescription,
    };

    return renew.definition.url.replace('{prescription}', parsedArgs.prescription.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PrescriptionController::renew
 * @see app/Http/Controllers/Admin/PrescriptionController.php:222
 * @route '/admin/prescriptions/{prescription}/renew'
 */
renew.post = (
    args: { prescription: number | { id: number } } | [prescription: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: renew.url(args, options),
    method: 'post',
});

const prescriptions = {
    index: Object.assign(index, index),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    edit: Object.assign(edit, edit),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
    download: Object.assign(download, download),
    dispensed: Object.assign(dispensed, dispensed),
    renew: Object.assign(renew, renew),
};

export default prescriptions;
