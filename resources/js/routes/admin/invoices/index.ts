import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\InvoiceController::index
 * @see app/Http/Controllers/Admin/InvoiceController.php:28
 * @route '/admin/invoices'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/invoices',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::index
 * @see app/Http/Controllers/Admin/InvoiceController.php:28
 * @route '/admin/invoices'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::index
 * @see app/Http/Controllers/Admin/InvoiceController.php:28
 * @route '/admin/invoices'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::index
 * @see app/Http/Controllers/Admin/InvoiceController.php:28
 * @route '/admin/invoices'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::create
 * @see app/Http/Controllers/Admin/InvoiceController.php:75
 * @route '/admin/invoices/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/admin/invoices/create',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::create
 * @see app/Http/Controllers/Admin/InvoiceController.php:75
 * @route '/admin/invoices/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::create
 * @see app/Http/Controllers/Admin/InvoiceController.php:75
 * @route '/admin/invoices/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::create
 * @see app/Http/Controllers/Admin/InvoiceController.php:75
 * @route '/admin/invoices/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::store
 * @see app/Http/Controllers/Admin/InvoiceController.php:86
 * @route '/admin/invoices'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/invoices',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::store
 * @see app/Http/Controllers/Admin/InvoiceController.php:86
 * @route '/admin/invoices'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::store
 * @see app/Http/Controllers/Admin/InvoiceController.php:86
 * @route '/admin/invoices'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::show
 * @see app/Http/Controllers/Admin/InvoiceController.php:112
 * @route '/admin/invoices/{invoice}'
 */
export const show = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/admin/invoices/{invoice}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::show
 * @see app/Http/Controllers/Admin/InvoiceController.php:112
 * @route '/admin/invoices/{invoice}'
 */
show.url = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { invoice: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { invoice: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            invoice: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        invoice: typeof args.invoice === 'object' ? args.invoice.id : args.invoice,
    };

    return show.definition.url.replace('{invoice}', parsedArgs.invoice.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::show
 * @see app/Http/Controllers/Admin/InvoiceController.php:112
 * @route '/admin/invoices/{invoice}'
 */
show.get = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::show
 * @see app/Http/Controllers/Admin/InvoiceController.php:112
 * @route '/admin/invoices/{invoice}'
 */
show.head = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::edit
 * @see app/Http/Controllers/Admin/InvoiceController.php:129
 * @route '/admin/invoices/{invoice}/edit'
 */
export const edit = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

edit.definition = {
    methods: ['get', 'head'],
    url: '/admin/invoices/{invoice}/edit',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::edit
 * @see app/Http/Controllers/Admin/InvoiceController.php:129
 * @route '/admin/invoices/{invoice}/edit'
 */
edit.url = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { invoice: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { invoice: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            invoice: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        invoice: typeof args.invoice === 'object' ? args.invoice.id : args.invoice,
    };

    return edit.definition.url.replace('{invoice}', parsedArgs.invoice.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::edit
 * @see app/Http/Controllers/Admin/InvoiceController.php:129
 * @route '/admin/invoices/{invoice}/edit'
 */
edit.get = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::edit
 * @see app/Http/Controllers/Admin/InvoiceController.php:129
 * @route '/admin/invoices/{invoice}/edit'
 */
edit.head = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::update
 * @see app/Http/Controllers/Admin/InvoiceController.php:142
 * @route '/admin/invoices/{invoice}'
 */
export const update = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put', 'patch'],
    url: '/admin/invoices/{invoice}',
} satisfies RouteDefinition<['put', 'patch']>;

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::update
 * @see app/Http/Controllers/Admin/InvoiceController.php:142
 * @route '/admin/invoices/{invoice}'
 */
update.url = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { invoice: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { invoice: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            invoice: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        invoice: typeof args.invoice === 'object' ? args.invoice.id : args.invoice,
    };

    return update.definition.url.replace('{invoice}', parsedArgs.invoice.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::update
 * @see app/Http/Controllers/Admin/InvoiceController.php:142
 * @route '/admin/invoices/{invoice}'
 */
update.put = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::update
 * @see app/Http/Controllers/Admin/InvoiceController.php:142
 * @route '/admin/invoices/{invoice}'
 */
update.patch = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::destroy
 * @see app/Http/Controllers/Admin/InvoiceController.php:167
 * @route '/admin/invoices/{invoice}'
 */
export const destroy = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/invoices/{invoice}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::destroy
 * @see app/Http/Controllers/Admin/InvoiceController.php:167
 * @route '/admin/invoices/{invoice}'
 */
destroy.url = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { invoice: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { invoice: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            invoice: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        invoice: typeof args.invoice === 'object' ? args.invoice.id : args.invoice,
    };

    return destroy.definition.url.replace('{invoice}', parsedArgs.invoice.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::destroy
 * @see app/Http/Controllers/Admin/InvoiceController.php:167
 * @route '/admin/invoices/{invoice}'
 */
destroy.delete = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::recordPayment
 * @see app/Http/Controllers/Admin/InvoiceController.php:179
 * @route '/admin/invoices/{invoice}/payments'
 */
export const recordPayment = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: recordPayment.url(args, options),
    method: 'post',
});

recordPayment.definition = {
    methods: ['post'],
    url: '/admin/invoices/{invoice}/payments',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::recordPayment
 * @see app/Http/Controllers/Admin/InvoiceController.php:179
 * @route '/admin/invoices/{invoice}/payments'
 */
recordPayment.url = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { invoice: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { invoice: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            invoice: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        invoice: typeof args.invoice === 'object' ? args.invoice.id : args.invoice,
    };

    return recordPayment.definition.url.replace('{invoice}', parsedArgs.invoice.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::recordPayment
 * @see app/Http/Controllers/Admin/InvoiceController.php:179
 * @route '/admin/invoices/{invoice}/payments'
 */
recordPayment.post = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: recordPayment.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::download
 * @see app/Http/Controllers/Admin/InvoiceController.php:209
 * @route '/admin/invoices/{invoice}/download'
 */
export const download = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});

download.definition = {
    methods: ['get', 'head'],
    url: '/admin/invoices/{invoice}/download',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::download
 * @see app/Http/Controllers/Admin/InvoiceController.php:209
 * @route '/admin/invoices/{invoice}/download'
 */
download.url = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { invoice: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { invoice: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            invoice: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        invoice: typeof args.invoice === 'object' ? args.invoice.id : args.invoice,
    };

    return download.definition.url.replace('{invoice}', parsedArgs.invoice.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::download
 * @see app/Http/Controllers/Admin/InvoiceController.php:209
 * @route '/admin/invoices/{invoice}/download'
 */
download.get = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::download
 * @see app/Http/Controllers/Admin/InvoiceController.php:209
 * @route '/admin/invoices/{invoice}/download'
 */
download.head = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: download.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::sendInsurance
 * @see app/Http/Controllers/Admin/InvoiceController.php:218
 * @route '/admin/invoices/{invoice}/send-insurance'
 */
export const sendInsurance = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: sendInsurance.url(args, options),
    method: 'post',
});

sendInsurance.definition = {
    methods: ['post'],
    url: '/admin/invoices/{invoice}/send-insurance',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::sendInsurance
 * @see app/Http/Controllers/Admin/InvoiceController.php:218
 * @route '/admin/invoices/{invoice}/send-insurance'
 */
sendInsurance.url = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { invoice: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { invoice: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            invoice: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        invoice: typeof args.invoice === 'object' ? args.invoice.id : args.invoice,
    };

    return sendInsurance.definition.url.replace('{invoice}', parsedArgs.invoice.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\InvoiceController::sendInsurance
 * @see app/Http/Controllers/Admin/InvoiceController.php:218
 * @route '/admin/invoices/{invoice}/send-insurance'
 */
sendInsurance.post = (
    args: { invoice: number | { id: number } } | [invoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: sendInsurance.url(args, options),
    method: 'post',
});

const invoices = {
    index: Object.assign(index, index),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    edit: Object.assign(edit, edit),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
    recordPayment: Object.assign(recordPayment, recordPayment),
    download: Object.assign(download, download),
    sendInsurance: Object.assign(sendInsurance, sendInsurance),
};

export default invoices;
