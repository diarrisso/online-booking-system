import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::index
 * @see app/Http/Controllers/Admin/DataRetentionController.php:12
 * @route '/admin/data-retention'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/data-retention',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::index
 * @see app/Http/Controllers/Admin/DataRetentionController.php:12
 * @route '/admin/data-retention'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::index
 * @see app/Http/Controllers/Admin/DataRetentionController.php:12
 * @route '/admin/data-retention'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::index
 * @see app/Http/Controllers/Admin/DataRetentionController.php:12
 * @route '/admin/data-retention'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::create
 * @see app/Http/Controllers/Admin/DataRetentionController.php:43
 * @route '/admin/data-retention/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/admin/data-retention/create',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::create
 * @see app/Http/Controllers/Admin/DataRetentionController.php:43
 * @route '/admin/data-retention/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::create
 * @see app/Http/Controllers/Admin/DataRetentionController.php:43
 * @route '/admin/data-retention/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::create
 * @see app/Http/Controllers/Admin/DataRetentionController.php:43
 * @route '/admin/data-retention/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::store
 * @see app/Http/Controllers/Admin/DataRetentionController.php:48
 * @route '/admin/data-retention'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/data-retention',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::store
 * @see app/Http/Controllers/Admin/DataRetentionController.php:48
 * @route '/admin/data-retention'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::store
 * @see app/Http/Controllers/Admin/DataRetentionController.php:48
 * @route '/admin/data-retention'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::show
 * @see app/Http/Controllers/Admin/DataRetentionController.php:69
 * @route '/admin/data-retention/{data_retention}'
 */
export const show = (
    args: { data_retention: string | number } | [data_retention: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/admin/data-retention/{data_retention}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::show
 * @see app/Http/Controllers/Admin/DataRetentionController.php:69
 * @route '/admin/data-retention/{data_retention}'
 */
show.url = (args: { data_retention: string | number } | [data_retention: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { data_retention: args };
    }

    if (Array.isArray(args)) {
        args = {
            data_retention: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        data_retention: args.data_retention,
    };

    return show.definition.url.replace('{data_retention}', parsedArgs.data_retention.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::show
 * @see app/Http/Controllers/Admin/DataRetentionController.php:69
 * @route '/admin/data-retention/{data_retention}'
 */
show.get = (
    args: { data_retention: string | number } | [data_retention: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::show
 * @see app/Http/Controllers/Admin/DataRetentionController.php:69
 * @route '/admin/data-retention/{data_retention}'
 */
show.head = (
    args: { data_retention: string | number } | [data_retention: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::edit
 * @see app/Http/Controllers/Admin/DataRetentionController.php:76
 * @route '/admin/data-retention/{data_retention}/edit'
 */
export const edit = (
    args: { data_retention: string | number } | [data_retention: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

edit.definition = {
    methods: ['get', 'head'],
    url: '/admin/data-retention/{data_retention}/edit',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::edit
 * @see app/Http/Controllers/Admin/DataRetentionController.php:76
 * @route '/admin/data-retention/{data_retention}/edit'
 */
edit.url = (args: { data_retention: string | number } | [data_retention: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { data_retention: args };
    }

    if (Array.isArray(args)) {
        args = {
            data_retention: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        data_retention: args.data_retention,
    };

    return edit.definition.url.replace('{data_retention}', parsedArgs.data_retention.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::edit
 * @see app/Http/Controllers/Admin/DataRetentionController.php:76
 * @route '/admin/data-retention/{data_retention}/edit'
 */
edit.get = (
    args: { data_retention: string | number } | [data_retention: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::edit
 * @see app/Http/Controllers/Admin/DataRetentionController.php:76
 * @route '/admin/data-retention/{data_retention}/edit'
 */
edit.head = (
    args: { data_retention: string | number } | [data_retention: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::update
 * @see app/Http/Controllers/Admin/DataRetentionController.php:83
 * @route '/admin/data-retention/{data_retention}'
 */
export const update = (
    args: { data_retention: string | number } | [data_retention: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put', 'patch'],
    url: '/admin/data-retention/{data_retention}',
} satisfies RouteDefinition<['put', 'patch']>;

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::update
 * @see app/Http/Controllers/Admin/DataRetentionController.php:83
 * @route '/admin/data-retention/{data_retention}'
 */
update.url = (args: { data_retention: string | number } | [data_retention: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { data_retention: args };
    }

    if (Array.isArray(args)) {
        args = {
            data_retention: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        data_retention: args.data_retention,
    };

    return update.definition.url.replace('{data_retention}', parsedArgs.data_retention.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::update
 * @see app/Http/Controllers/Admin/DataRetentionController.php:83
 * @route '/admin/data-retention/{data_retention}'
 */
update.put = (
    args: { data_retention: string | number } | [data_retention: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::update
 * @see app/Http/Controllers/Admin/DataRetentionController.php:83
 * @route '/admin/data-retention/{data_retention}'
 */
update.patch = (
    args: { data_retention: string | number } | [data_retention: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::destroy
 * @see app/Http/Controllers/Admin/DataRetentionController.php:102
 * @route '/admin/data-retention/{data_retention}'
 */
export const destroy = (
    args: { data_retention: string | number } | [data_retention: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/data-retention/{data_retention}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::destroy
 * @see app/Http/Controllers/Admin/DataRetentionController.php:102
 * @route '/admin/data-retention/{data_retention}'
 */
destroy.url = (args: { data_retention: string | number } | [data_retention: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { data_retention: args };
    }

    if (Array.isArray(args)) {
        args = {
            data_retention: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        data_retention: args.data_retention,
    };

    return destroy.definition.url.replace('{data_retention}', parsedArgs.data_retention.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::destroy
 * @see app/Http/Controllers/Admin/DataRetentionController.php:102
 * @route '/admin/data-retention/{data_retention}'
 */
destroy.delete = (
    args: { data_retention: string | number } | [data_retention: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::toggle
 * @see app/Http/Controllers/Admin/DataRetentionController.php:111
 * @route '/admin/data-retention/{dataRetention}/toggle'
 */
export const toggle = (
    args: { dataRetention: number | { id: number } } | [dataRetention: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: toggle.url(args, options),
    method: 'post',
});

toggle.definition = {
    methods: ['post'],
    url: '/admin/data-retention/{dataRetention}/toggle',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::toggle
 * @see app/Http/Controllers/Admin/DataRetentionController.php:111
 * @route '/admin/data-retention/{dataRetention}/toggle'
 */
toggle.url = (
    args: { dataRetention: number | { id: number } } | [dataRetention: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { dataRetention: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { dataRetention: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            dataRetention: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        dataRetention: typeof args.dataRetention === 'object' ? args.dataRetention.id : args.dataRetention,
    };

    return toggle.definition.url.replace('{dataRetention}', parsedArgs.dataRetention.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::toggle
 * @see app/Http/Controllers/Admin/DataRetentionController.php:111
 * @route '/admin/data-retention/{dataRetention}/toggle'
 */
toggle.post = (
    args: { dataRetention: number | { id: number } } | [dataRetention: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: toggle.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::execute
 * @see app/Http/Controllers/Admin/DataRetentionController.php:124
 * @route '/admin/data-retention/{dataRetention}/execute'
 */
export const execute = (
    args: { dataRetention: number | { id: number } } | [dataRetention: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: execute.url(args, options),
    method: 'post',
});

execute.definition = {
    methods: ['post'],
    url: '/admin/data-retention/{dataRetention}/execute',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::execute
 * @see app/Http/Controllers/Admin/DataRetentionController.php:124
 * @route '/admin/data-retention/{dataRetention}/execute'
 */
execute.url = (
    args: { dataRetention: number | { id: number } } | [dataRetention: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { dataRetention: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { dataRetention: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            dataRetention: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        dataRetention: typeof args.dataRetention === 'object' ? args.dataRetention.id : args.dataRetention,
    };

    return execute.definition.url.replace('{dataRetention}', parsedArgs.dataRetention.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DataRetentionController::execute
 * @see app/Http/Controllers/Admin/DataRetentionController.php:124
 * @route '/admin/data-retention/{dataRetention}/execute'
 */
execute.post = (
    args: { dataRetention: number | { id: number } } | [dataRetention: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: execute.url(args, options),
    method: 'post',
});

const dataRetention = {
    index: Object.assign(index, index),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    edit: Object.assign(edit, edit),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
    toggle: Object.assign(toggle, toggle),
    execute: Object.assign(execute, execute),
};

export default dataRetention;
