import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::index
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:27
 * @route '/admin/intake-forms'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/intake-forms',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::index
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:27
 * @route '/admin/intake-forms'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::index
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:27
 * @route '/admin/intake-forms'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::index
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:27
 * @route '/admin/intake-forms'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::create
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:78
 * @route '/admin/intake-forms/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/admin/intake-forms/create',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::create
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:78
 * @route '/admin/intake-forms/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::create
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:78
 * @route '/admin/intake-forms/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::create
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:78
 * @route '/admin/intake-forms/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::store
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:86
 * @route '/admin/intake-forms'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/intake-forms',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::store
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:86
 * @route '/admin/intake-forms'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::store
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:86
 * @route '/admin/intake-forms'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::show
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:66
 * @route '/admin/intake-forms/{form}'
 */
export const show = (
    args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/admin/intake-forms/{form}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::show
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:66
 * @route '/admin/intake-forms/{form}'
 */
show.url = (args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { form: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { form: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            form: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        form: typeof args.form === 'object' ? args.form.id : args.form,
    };

    return show.definition.url.replace('{form}', parsedArgs.form.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::show
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:66
 * @route '/admin/intake-forms/{form}'
 */
show.get = (
    args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::show
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:66
 * @route '/admin/intake-forms/{form}'
 */
show.head = (
    args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::qrCode
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:104
 * @route '/admin/intake-forms/{form}/qr-code'
 */
export const qrCode = (
    args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: qrCode.url(args, options),
    method: 'get',
});

qrCode.definition = {
    methods: ['get', 'head'],
    url: '/admin/intake-forms/{form}/qr-code',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::qrCode
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:104
 * @route '/admin/intake-forms/{form}/qr-code'
 */
qrCode.url = (args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { form: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { form: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            form: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        form: typeof args.form === 'object' ? args.form.id : args.form,
    };

    return qrCode.definition.url.replace('{form}', parsedArgs.form.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::qrCode
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:104
 * @route '/admin/intake-forms/{form}/qr-code'
 */
qrCode.get = (
    args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: qrCode.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::qrCode
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:104
 * @route '/admin/intake-forms/{form}/qr-code'
 */
qrCode.head = (
    args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: qrCode.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::approve
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:115
 * @route '/admin/intake-forms/{form}/approve'
 */
export const approve = (
    args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: approve.url(args, options),
    method: 'post',
});

approve.definition = {
    methods: ['post'],
    url: '/admin/intake-forms/{form}/approve',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::approve
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:115
 * @route '/admin/intake-forms/{form}/approve'
 */
approve.url = (args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { form: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { form: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            form: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        form: typeof args.form === 'object' ? args.form.id : args.form,
    };

    return approve.definition.url.replace('{form}', parsedArgs.form.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::approve
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:115
 * @route '/admin/intake-forms/{form}/approve'
 */
approve.post = (
    args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: approve.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::reject
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:140
 * @route '/admin/intake-forms/{form}/reject'
 */
export const reject = (
    args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: reject.url(args, options),
    method: 'post',
});

reject.definition = {
    methods: ['post'],
    url: '/admin/intake-forms/{form}/reject',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::reject
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:140
 * @route '/admin/intake-forms/{form}/reject'
 */
reject.url = (args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { form: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { form: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            form: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        form: typeof args.form === 'object' ? args.form.id : args.form,
    };

    return reject.definition.url.replace('{form}', parsedArgs.form.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::reject
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:140
 * @route '/admin/intake-forms/{form}/reject'
 */
reject.post = (
    args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: reject.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::reviewed
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:155
 * @route '/admin/intake-forms/{form}/reviewed'
 */
export const reviewed = (
    args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: reviewed.url(args, options),
    method: 'post',
});

reviewed.definition = {
    methods: ['post'],
    url: '/admin/intake-forms/{form}/reviewed',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::reviewed
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:155
 * @route '/admin/intake-forms/{form}/reviewed'
 */
reviewed.url = (args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { form: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { form: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            form: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        form: typeof args.form === 'object' ? args.form.id : args.form,
    };

    return reviewed.definition.url.replace('{form}', parsedArgs.form.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::reviewed
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:155
 * @route '/admin/intake-forms/{form}/reviewed'
 */
reviewed.post = (
    args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: reviewed.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::destroy
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:170
 * @route '/admin/intake-forms/{form}'
 */
export const destroy = (
    args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/intake-forms/{form}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::destroy
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:170
 * @route '/admin/intake-forms/{form}'
 */
destroy.url = (args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { form: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { form: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            form: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        form: typeof args.form === 'object' ? args.form.id : args.form,
    };

    return destroy.definition.url.replace('{form}', parsedArgs.form.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\IntakeFormManagementController::destroy
 * @see app/Http/Controllers/Admin/IntakeFormManagementController.php:170
 * @route '/admin/intake-forms/{form}'
 */
destroy.delete = (
    args: { form: number | { id: number } } | [form: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

const intakeForms = {
    index: Object.assign(index, index),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    qrCode: Object.assign(qrCode, qrCode),
    approve: Object.assign(approve, approve),
    reject: Object.assign(reject, reject),
    reviewed: Object.assign(reviewed, reviewed),
    destroy: Object.assign(destroy, destroy),
};

export default intakeForms;
