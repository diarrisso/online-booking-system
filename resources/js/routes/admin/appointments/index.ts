import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\AppointmentController::index
 * @see app/Http/Controllers/Admin/AppointmentController.php:29
 * @route '/admin/appointments'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/appointments',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::index
 * @see app/Http/Controllers/Admin/AppointmentController.php:29
 * @route '/admin/appointments'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::index
 * @see app/Http/Controllers/Admin/AppointmentController.php:29
 * @route '/admin/appointments'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::index
 * @see app/Http/Controllers/Admin/AppointmentController.php:29
 * @route '/admin/appointments'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::create
 * @see app/Http/Controllers/Admin/AppointmentController.php:99
 * @route '/admin/appointments/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/admin/appointments/create',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::create
 * @see app/Http/Controllers/Admin/AppointmentController.php:99
 * @route '/admin/appointments/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::create
 * @see app/Http/Controllers/Admin/AppointmentController.php:99
 * @route '/admin/appointments/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::create
 * @see app/Http/Controllers/Admin/AppointmentController.php:99
 * @route '/admin/appointments/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::store
 * @see app/Http/Controllers/Admin/AppointmentController.php:112
 * @route '/admin/appointments'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/appointments',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::store
 * @see app/Http/Controllers/Admin/AppointmentController.php:112
 * @route '/admin/appointments'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::store
 * @see app/Http/Controllers/Admin/AppointmentController.php:112
 * @route '/admin/appointments'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::show
 * @see app/Http/Controllers/Admin/AppointmentController.php:176
 * @route '/admin/appointments/{appointment}'
 */
export const show = (
    args: { appointment: string | number } | [appointment: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/admin/appointments/{appointment}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::show
 * @see app/Http/Controllers/Admin/AppointmentController.php:176
 * @route '/admin/appointments/{appointment}'
 */
show.url = (args: { appointment: string | number } | [appointment: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { appointment: args };
    }

    if (Array.isArray(args)) {
        args = {
            appointment: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        appointment: args.appointment,
    };

    return show.definition.url.replace('{appointment}', parsedArgs.appointment.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::show
 * @see app/Http/Controllers/Admin/AppointmentController.php:176
 * @route '/admin/appointments/{appointment}'
 */
show.get = (
    args: { appointment: string | number } | [appointment: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::show
 * @see app/Http/Controllers/Admin/AppointmentController.php:176
 * @route '/admin/appointments/{appointment}'
 */
show.head = (
    args: { appointment: string | number } | [appointment: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::edit
 * @see app/Http/Controllers/Admin/AppointmentController.php:194
 * @route '/admin/appointments/{appointment}/edit'
 */
export const edit = (
    args: { appointment: string | number } | [appointment: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

edit.definition = {
    methods: ['get', 'head'],
    url: '/admin/appointments/{appointment}/edit',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::edit
 * @see app/Http/Controllers/Admin/AppointmentController.php:194
 * @route '/admin/appointments/{appointment}/edit'
 */
edit.url = (args: { appointment: string | number } | [appointment: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { appointment: args };
    }

    if (Array.isArray(args)) {
        args = {
            appointment: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        appointment: args.appointment,
    };

    return edit.definition.url.replace('{appointment}', parsedArgs.appointment.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::edit
 * @see app/Http/Controllers/Admin/AppointmentController.php:194
 * @route '/admin/appointments/{appointment}/edit'
 */
edit.get = (
    args: { appointment: string | number } | [appointment: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::edit
 * @see app/Http/Controllers/Admin/AppointmentController.php:194
 * @route '/admin/appointments/{appointment}/edit'
 */
edit.head = (
    args: { appointment: string | number } | [appointment: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::update
 * @see app/Http/Controllers/Admin/AppointmentController.php:218
 * @route '/admin/appointments/{appointment}'
 */
export const update = (
    args: { appointment: string | number } | [appointment: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put', 'patch'],
    url: '/admin/appointments/{appointment}',
} satisfies RouteDefinition<['put', 'patch']>;

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::update
 * @see app/Http/Controllers/Admin/AppointmentController.php:218
 * @route '/admin/appointments/{appointment}'
 */
update.url = (args: { appointment: string | number } | [appointment: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { appointment: args };
    }

    if (Array.isArray(args)) {
        args = {
            appointment: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        appointment: args.appointment,
    };

    return update.definition.url.replace('{appointment}', parsedArgs.appointment.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::update
 * @see app/Http/Controllers/Admin/AppointmentController.php:218
 * @route '/admin/appointments/{appointment}'
 */
update.put = (
    args: { appointment: string | number } | [appointment: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::update
 * @see app/Http/Controllers/Admin/AppointmentController.php:218
 * @route '/admin/appointments/{appointment}'
 */
update.patch = (
    args: { appointment: string | number } | [appointment: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::destroy
 * @see app/Http/Controllers/Admin/AppointmentController.php:279
 * @route '/admin/appointments/{appointment}'
 */
export const destroy = (
    args: { appointment: string | number } | [appointment: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/appointments/{appointment}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::destroy
 * @see app/Http/Controllers/Admin/AppointmentController.php:279
 * @route '/admin/appointments/{appointment}'
 */
destroy.url = (args: { appointment: string | number } | [appointment: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { appointment: args };
    }

    if (Array.isArray(args)) {
        args = {
            appointment: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        appointment: args.appointment,
    };

    return destroy.definition.url.replace('{appointment}', parsedArgs.appointment.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::destroy
 * @see app/Http/Controllers/Admin/AppointmentController.php:279
 * @route '/admin/appointments/{appointment}'
 */
destroy.delete = (
    args: { appointment: string | number } | [appointment: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::updateStatus
 * @see app/Http/Controllers/Admin/AppointmentController.php:324
 * @route '/admin/appointments/{id}/status'
 */
export const updateStatus = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateStatus.url(args, options),
    method: 'patch',
});

updateStatus.definition = {
    methods: ['patch'],
    url: '/admin/appointments/{id}/status',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::updateStatus
 * @see app/Http/Controllers/Admin/AppointmentController.php:324
 * @route '/admin/appointments/{id}/status'
 */
updateStatus.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args };
    }

    if (Array.isArray(args)) {
        args = {
            id: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        id: args.id,
    };

    return updateStatus.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\AppointmentController::updateStatus
 * @see app/Http/Controllers/Admin/AppointmentController.php:324
 * @route '/admin/appointments/{id}/status'
 */
updateStatus.patch = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateStatus.url(args, options),
    method: 'patch',
});

const appointments = {
    index: Object.assign(index, index),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    edit: Object.assign(edit, edit),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
    updateStatus: Object.assign(updateStatus, updateStatus),
};

export default appointments;
