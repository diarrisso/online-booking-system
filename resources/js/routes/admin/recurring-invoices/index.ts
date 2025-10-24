import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::index
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:15
 * @route '/admin/recurring-invoices'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/recurring-invoices',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::index
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:15
 * @route '/admin/recurring-invoices'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::index
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:15
 * @route '/admin/recurring-invoices'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::index
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:15
 * @route '/admin/recurring-invoices'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::create
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:41
 * @route '/admin/recurring-invoices/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/admin/recurring-invoices/create',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::create
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:41
 * @route '/admin/recurring-invoices/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::create
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:41
 * @route '/admin/recurring-invoices/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::create
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:41
 * @route '/admin/recurring-invoices/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::store
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:63
 * @route '/admin/recurring-invoices'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/recurring-invoices',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::store
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:63
 * @route '/admin/recurring-invoices'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::store
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:63
 * @route '/admin/recurring-invoices'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::show
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:95
 * @route '/admin/recurring-invoices/{recurring_invoice}'
 */
export const show = (
    args: { recurring_invoice: string | number } | [recurring_invoice: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/admin/recurring-invoices/{recurring_invoice}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::show
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:95
 * @route '/admin/recurring-invoices/{recurring_invoice}'
 */
show.url = (args: { recurring_invoice: string | number } | [recurring_invoice: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { recurring_invoice: args };
    }

    if (Array.isArray(args)) {
        args = {
            recurring_invoice: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        recurring_invoice: args.recurring_invoice,
    };

    return show.definition.url.replace('{recurring_invoice}', parsedArgs.recurring_invoice.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::show
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:95
 * @route '/admin/recurring-invoices/{recurring_invoice}'
 */
show.get = (
    args: { recurring_invoice: string | number } | [recurring_invoice: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::show
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:95
 * @route '/admin/recurring-invoices/{recurring_invoice}'
 */
show.head = (
    args: { recurring_invoice: string | number } | [recurring_invoice: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::edit
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:113
 * @route '/admin/recurring-invoices/{recurring_invoice}/edit'
 */
export const edit = (
    args: { recurring_invoice: string | number } | [recurring_invoice: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

edit.definition = {
    methods: ['get', 'head'],
    url: '/admin/recurring-invoices/{recurring_invoice}/edit',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::edit
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:113
 * @route '/admin/recurring-invoices/{recurring_invoice}/edit'
 */
edit.url = (args: { recurring_invoice: string | number } | [recurring_invoice: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { recurring_invoice: args };
    }

    if (Array.isArray(args)) {
        args = {
            recurring_invoice: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        recurring_invoice: args.recurring_invoice,
    };

    return edit.definition.url.replace('{recurring_invoice}', parsedArgs.recurring_invoice.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::edit
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:113
 * @route '/admin/recurring-invoices/{recurring_invoice}/edit'
 */
edit.get = (
    args: { recurring_invoice: string | number } | [recurring_invoice: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::edit
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:113
 * @route '/admin/recurring-invoices/{recurring_invoice}/edit'
 */
edit.head = (
    args: { recurring_invoice: string | number } | [recurring_invoice: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::update
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:138
 * @route '/admin/recurring-invoices/{recurring_invoice}'
 */
export const update = (
    args: { recurring_invoice: string | number } | [recurring_invoice: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put', 'patch'],
    url: '/admin/recurring-invoices/{recurring_invoice}',
} satisfies RouteDefinition<['put', 'patch']>;

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::update
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:138
 * @route '/admin/recurring-invoices/{recurring_invoice}'
 */
update.url = (args: { recurring_invoice: string | number } | [recurring_invoice: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { recurring_invoice: args };
    }

    if (Array.isArray(args)) {
        args = {
            recurring_invoice: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        recurring_invoice: args.recurring_invoice,
    };

    return update.definition.url.replace('{recurring_invoice}', parsedArgs.recurring_invoice.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::update
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:138
 * @route '/admin/recurring-invoices/{recurring_invoice}'
 */
update.put = (
    args: { recurring_invoice: string | number } | [recurring_invoice: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::update
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:138
 * @route '/admin/recurring-invoices/{recurring_invoice}'
 */
update.patch = (
    args: { recurring_invoice: string | number } | [recurring_invoice: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::destroy
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:170
 * @route '/admin/recurring-invoices/{recurring_invoice}'
 */
export const destroy = (
    args: { recurring_invoice: string | number } | [recurring_invoice: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/recurring-invoices/{recurring_invoice}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::destroy
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:170
 * @route '/admin/recurring-invoices/{recurring_invoice}'
 */
destroy.url = (
    args: { recurring_invoice: string | number } | [recurring_invoice: string | number] | string | number,
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { recurring_invoice: args };
    }

    if (Array.isArray(args)) {
        args = {
            recurring_invoice: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        recurring_invoice: args.recurring_invoice,
    };

    return destroy.definition.url.replace('{recurring_invoice}', parsedArgs.recurring_invoice.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::destroy
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:170
 * @route '/admin/recurring-invoices/{recurring_invoice}'
 */
destroy.delete = (
    args: { recurring_invoice: string | number } | [recurring_invoice: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::pause
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:179
 * @route '/admin/recurring-invoices/{recurringInvoice}/pause'
 */
export const pause = (
    args: { recurringInvoice: number | { id: number } } | [recurringInvoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: pause.url(args, options),
    method: 'post',
});

pause.definition = {
    methods: ['post'],
    url: '/admin/recurring-invoices/{recurringInvoice}/pause',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::pause
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:179
 * @route '/admin/recurring-invoices/{recurringInvoice}/pause'
 */
pause.url = (
    args: { recurringInvoice: number | { id: number } } | [recurringInvoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { recurringInvoice: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { recurringInvoice: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            recurringInvoice: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        recurringInvoice: typeof args.recurringInvoice === 'object' ? args.recurringInvoice.id : args.recurringInvoice,
    };

    return pause.definition.url.replace('{recurringInvoice}', parsedArgs.recurringInvoice.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::pause
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:179
 * @route '/admin/recurring-invoices/{recurringInvoice}/pause'
 */
pause.post = (
    args: { recurringInvoice: number | { id: number } } | [recurringInvoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: pause.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::resume
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:188
 * @route '/admin/recurring-invoices/{recurringInvoice}/resume'
 */
export const resume = (
    args: { recurringInvoice: number | { id: number } } | [recurringInvoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: resume.url(args, options),
    method: 'post',
});

resume.definition = {
    methods: ['post'],
    url: '/admin/recurring-invoices/{recurringInvoice}/resume',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::resume
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:188
 * @route '/admin/recurring-invoices/{recurringInvoice}/resume'
 */
resume.url = (
    args: { recurringInvoice: number | { id: number } } | [recurringInvoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { recurringInvoice: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { recurringInvoice: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            recurringInvoice: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        recurringInvoice: typeof args.recurringInvoice === 'object' ? args.recurringInvoice.id : args.recurringInvoice,
    };

    return resume.definition.url.replace('{recurringInvoice}', parsedArgs.recurringInvoice.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::resume
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:188
 * @route '/admin/recurring-invoices/{recurringInvoice}/resume'
 */
resume.post = (
    args: { recurringInvoice: number | { id: number } } | [recurringInvoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: resume.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::cancel
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:197
 * @route '/admin/recurring-invoices/{recurringInvoice}/cancel'
 */
export const cancel = (
    args: { recurringInvoice: number | { id: number } } | [recurringInvoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: cancel.url(args, options),
    method: 'post',
});

cancel.definition = {
    methods: ['post'],
    url: '/admin/recurring-invoices/{recurringInvoice}/cancel',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::cancel
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:197
 * @route '/admin/recurring-invoices/{recurringInvoice}/cancel'
 */
cancel.url = (
    args: { recurringInvoice: number | { id: number } } | [recurringInvoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { recurringInvoice: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { recurringInvoice: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            recurringInvoice: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        recurringInvoice: typeof args.recurringInvoice === 'object' ? args.recurringInvoice.id : args.recurringInvoice,
    };

    return cancel.definition.url.replace('{recurringInvoice}', parsedArgs.recurringInvoice.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::cancel
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:197
 * @route '/admin/recurring-invoices/{recurringInvoice}/cancel'
 */
cancel.post = (
    args: { recurringInvoice: number | { id: number } } | [recurringInvoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: cancel.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::generate
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:206
 * @route '/admin/recurring-invoices/{recurringInvoice}/generate'
 */
export const generate = (
    args: { recurringInvoice: number | { id: number } } | [recurringInvoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: generate.url(args, options),
    method: 'post',
});

generate.definition = {
    methods: ['post'],
    url: '/admin/recurring-invoices/{recurringInvoice}/generate',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::generate
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:206
 * @route '/admin/recurring-invoices/{recurringInvoice}/generate'
 */
generate.url = (
    args: { recurringInvoice: number | { id: number } } | [recurringInvoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { recurringInvoice: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { recurringInvoice: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            recurringInvoice: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        recurringInvoice: typeof args.recurringInvoice === 'object' ? args.recurringInvoice.id : args.recurringInvoice,
    };

    return generate.definition.url.replace('{recurringInvoice}', parsedArgs.recurringInvoice.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\RecurringInvoiceController::generate
 * @see app/Http/Controllers/Admin/RecurringInvoiceController.php:206
 * @route '/admin/recurring-invoices/{recurringInvoice}/generate'
 */
generate.post = (
    args: { recurringInvoice: number | { id: number } } | [recurringInvoice: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: generate.url(args, options),
    method: 'post',
});

const recurringInvoices = {
    index: Object.assign(index, index),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    edit: Object.assign(edit, edit),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
    pause: Object.assign(pause, pause),
    resume: Object.assign(resume, resume),
    cancel: Object.assign(cancel, cancel),
    generate: Object.assign(generate, generate),
};

export default recurringInvoices;
