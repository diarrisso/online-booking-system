import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
import documents from './documents';
import history3c919d from './history';
/**
 * @see \App\Http\Controllers\Admin\PatientController::index
 * @see app/Http/Controllers/Admin/PatientController.php:24
 * @route '/admin/patients'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/patients',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientController::index
 * @see app/Http/Controllers/Admin/PatientController.php:24
 * @route '/admin/patients'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientController::index
 * @see app/Http/Controllers/Admin/PatientController.php:24
 * @route '/admin/patients'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientController::index
 * @see app/Http/Controllers/Admin/PatientController.php:24
 * @route '/admin/patients'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PatientController::create
 * @see app/Http/Controllers/Admin/PatientController.php:0
 * @route '/admin/patients/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/admin/patients/create',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientController::create
 * @see app/Http/Controllers/Admin/PatientController.php:0
 * @route '/admin/patients/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientController::create
 * @see app/Http/Controllers/Admin/PatientController.php:0
 * @route '/admin/patients/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientController::create
 * @see app/Http/Controllers/Admin/PatientController.php:0
 * @route '/admin/patients/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PatientController::store
 * @see app/Http/Controllers/Admin/PatientController.php:75
 * @route '/admin/patients'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/patients',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PatientController::store
 * @see app/Http/Controllers/Admin/PatientController.php:75
 * @route '/admin/patients'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientController::store
 * @see app/Http/Controllers/Admin/PatientController.php:75
 * @route '/admin/patients'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PatientController::show
 * @see app/Http/Controllers/Admin/PatientController.php:146
 * @route '/admin/patients/{patient}'
 */
export const show = (
    args: { patient: string | number } | [patient: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/admin/patients/{patient}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientController::show
 * @see app/Http/Controllers/Admin/PatientController.php:146
 * @route '/admin/patients/{patient}'
 */
show.url = (args: { patient: string | number } | [patient: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patient: args };
    }

    if (Array.isArray(args)) {
        args = {
            patient: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patient: args.patient,
    };

    return show.definition.url.replace('{patient}', parsedArgs.patient.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientController::show
 * @see app/Http/Controllers/Admin/PatientController.php:146
 * @route '/admin/patients/{patient}'
 */
show.get = (
    args: { patient: string | number } | [patient: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientController::show
 * @see app/Http/Controllers/Admin/PatientController.php:146
 * @route '/admin/patients/{patient}'
 */
show.head = (
    args: { patient: string | number } | [patient: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PatientController::edit
 * @see app/Http/Controllers/Admin/PatientController.php:0
 * @route '/admin/patients/{patient}/edit'
 */
export const edit = (
    args: { patient: string | number } | [patient: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

edit.definition = {
    methods: ['get', 'head'],
    url: '/admin/patients/{patient}/edit',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientController::edit
 * @see app/Http/Controllers/Admin/PatientController.php:0
 * @route '/admin/patients/{patient}/edit'
 */
edit.url = (args: { patient: string | number } | [patient: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patient: args };
    }

    if (Array.isArray(args)) {
        args = {
            patient: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patient: args.patient,
    };

    return edit.definition.url.replace('{patient}', parsedArgs.patient.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientController::edit
 * @see app/Http/Controllers/Admin/PatientController.php:0
 * @route '/admin/patients/{patient}/edit'
 */
edit.get = (
    args: { patient: string | number } | [patient: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientController::edit
 * @see app/Http/Controllers/Admin/PatientController.php:0
 * @route '/admin/patients/{patient}/edit'
 */
edit.head = (
    args: { patient: string | number } | [patient: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PatientController::update
 * @see app/Http/Controllers/Admin/PatientController.php:159
 * @route '/admin/patients/{patient}'
 */
export const update = (
    args: { patient: string | number } | [patient: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put', 'patch'],
    url: '/admin/patients/{patient}',
} satisfies RouteDefinition<['put', 'patch']>;

/**
 * @see \App\Http\Controllers\Admin\PatientController::update
 * @see app/Http/Controllers/Admin/PatientController.php:159
 * @route '/admin/patients/{patient}'
 */
update.url = (args: { patient: string | number } | [patient: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patient: args };
    }

    if (Array.isArray(args)) {
        args = {
            patient: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patient: args.patient,
    };

    return update.definition.url.replace('{patient}', parsedArgs.patient.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientController::update
 * @see app/Http/Controllers/Admin/PatientController.php:159
 * @route '/admin/patients/{patient}'
 */
update.put = (
    args: { patient: string | number } | [patient: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\PatientController::update
 * @see app/Http/Controllers/Admin/PatientController.php:159
 * @route '/admin/patients/{patient}'
 */
update.patch = (
    args: { patient: string | number } | [patient: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\PatientController::destroy
 * @see app/Http/Controllers/Admin/PatientController.php:224
 * @route '/admin/patients/{patient}'
 */
export const destroy = (
    args: { patient: string | number } | [patient: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/patients/{patient}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\PatientController::destroy
 * @see app/Http/Controllers/Admin/PatientController.php:224
 * @route '/admin/patients/{patient}'
 */
destroy.url = (args: { patient: string | number } | [patient: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patient: args };
    }

    if (Array.isArray(args)) {
        args = {
            patient: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patient: args.patient,
    };

    return destroy.definition.url.replace('{patient}', parsedArgs.patient.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientController::destroy
 * @see app/Http/Controllers/Admin/PatientController.php:224
 * @route '/admin/patients/{patient}'
 */
destroy.delete = (
    args: { patient: string | number } | [patient: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\PatientHistoryController::history
 * @see app/Http/Controllers/Admin/PatientHistoryController.php:15
 * @route '/admin/patients/{patient}/history'
 */
export const history = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: history.url(args, options),
    method: 'get',
});

history.definition = {
    methods: ['get', 'head'],
    url: '/admin/patients/{patient}/history',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientHistoryController::history
 * @see app/Http/Controllers/Admin/PatientHistoryController.php:15
 * @route '/admin/patients/{patient}/history'
 */
history.url = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patient: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { patient: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            patient: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patient: typeof args.patient === 'object' ? args.patient.id : args.patient,
    };

    return history.definition.url.replace('{patient}', parsedArgs.patient.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientHistoryController::history
 * @see app/Http/Controllers/Admin/PatientHistoryController.php:15
 * @route '/admin/patients/{patient}/history'
 */
history.get = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: history.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientHistoryController::history
 * @see app/Http/Controllers/Admin/PatientHistoryController.php:15
 * @route '/admin/patients/{patient}/history'
 */
history.head = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: history.url(args, options),
    method: 'head',
});

const patients = {
    index: Object.assign(index, index),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    edit: Object.assign(edit, edit),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
    documents: Object.assign(documents, documents),
    history: Object.assign(history, history3c919d),
};

export default patients;
