import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::index
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:13
 * @route '/admin/patient-consents'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/patient-consents',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::index
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:13
 * @route '/admin/patient-consents'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::index
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:13
 * @route '/admin/patient-consents'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::index
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:13
 * @route '/admin/patient-consents'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::create
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:58
 * @route '/admin/patient-consents/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/admin/patient-consents/create',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::create
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:58
 * @route '/admin/patient-consents/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::create
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:58
 * @route '/admin/patient-consents/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::create
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:58
 * @route '/admin/patient-consents/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::store
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:67
 * @route '/admin/patient-consents'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/patient-consents',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::store
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:67
 * @route '/admin/patient-consents'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::store
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:67
 * @route '/admin/patient-consents'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::show
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:90
 * @route '/admin/patient-consents/{patient_consent}'
 */
export const show = (
    args: { patient_consent: string | number } | [patient_consent: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/admin/patient-consents/{patient_consent}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::show
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:90
 * @route '/admin/patient-consents/{patient_consent}'
 */
show.url = (args: { patient_consent: string | number } | [patient_consent: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patient_consent: args };
    }

    if (Array.isArray(args)) {
        args = {
            patient_consent: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patient_consent: args.patient_consent,
    };

    return show.definition.url.replace('{patient_consent}', parsedArgs.patient_consent.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::show
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:90
 * @route '/admin/patient-consents/{patient_consent}'
 */
show.get = (
    args: { patient_consent: string | number } | [patient_consent: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::show
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:90
 * @route '/admin/patient-consents/{patient_consent}'
 */
show.head = (
    args: { patient_consent: string | number } | [patient_consent: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::edit
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:99
 * @route '/admin/patient-consents/{patient_consent}/edit'
 */
export const edit = (
    args: { patient_consent: string | number } | [patient_consent: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

edit.definition = {
    methods: ['get', 'head'],
    url: '/admin/patient-consents/{patient_consent}/edit',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::edit
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:99
 * @route '/admin/patient-consents/{patient_consent}/edit'
 */
edit.url = (args: { patient_consent: string | number } | [patient_consent: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patient_consent: args };
    }

    if (Array.isArray(args)) {
        args = {
            patient_consent: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patient_consent: args.patient_consent,
    };

    return edit.definition.url.replace('{patient_consent}', parsedArgs.patient_consent.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::edit
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:99
 * @route '/admin/patient-consents/{patient_consent}/edit'
 */
edit.get = (
    args: { patient_consent: string | number } | [patient_consent: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::edit
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:99
 * @route '/admin/patient-consents/{patient_consent}/edit'
 */
edit.head = (
    args: { patient_consent: string | number } | [patient_consent: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::update
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:110
 * @route '/admin/patient-consents/{patient_consent}'
 */
export const update = (
    args: { patient_consent: string | number } | [patient_consent: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put', 'patch'],
    url: '/admin/patient-consents/{patient_consent}',
} satisfies RouteDefinition<['put', 'patch']>;

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::update
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:110
 * @route '/admin/patient-consents/{patient_consent}'
 */
update.url = (args: { patient_consent: string | number } | [patient_consent: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patient_consent: args };
    }

    if (Array.isArray(args)) {
        args = {
            patient_consent: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patient_consent: args.patient_consent,
    };

    return update.definition.url.replace('{patient_consent}', parsedArgs.patient_consent.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::update
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:110
 * @route '/admin/patient-consents/{patient_consent}'
 */
update.put = (
    args: { patient_consent: string | number } | [patient_consent: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::update
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:110
 * @route '/admin/patient-consents/{patient_consent}'
 */
update.patch = (
    args: { patient_consent: string | number } | [patient_consent: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::destroy
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:131
 * @route '/admin/patient-consents/{patient_consent}'
 */
export const destroy = (
    args: { patient_consent: string | number } | [patient_consent: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/patient-consents/{patient_consent}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::destroy
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:131
 * @route '/admin/patient-consents/{patient_consent}'
 */
destroy.url = (args: { patient_consent: string | number } | [patient_consent: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patient_consent: args };
    }

    if (Array.isArray(args)) {
        args = {
            patient_consent: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patient_consent: args.patient_consent,
    };

    return destroy.definition.url.replace('{patient_consent}', parsedArgs.patient_consent.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::destroy
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:131
 * @route '/admin/patient-consents/{patient_consent}'
 */
destroy.delete = (
    args: { patient_consent: string | number } | [patient_consent: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::grant
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:140
 * @route '/admin/patient-consents/{patientConsent}/grant'
 */
export const grant = (
    args: { patientConsent: number | { id: number } } | [patientConsent: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: grant.url(args, options),
    method: 'post',
});

grant.definition = {
    methods: ['post'],
    url: '/admin/patient-consents/{patientConsent}/grant',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::grant
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:140
 * @route '/admin/patient-consents/{patientConsent}/grant'
 */
grant.url = (
    args: { patientConsent: number | { id: number } } | [patientConsent: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patientConsent: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { patientConsent: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            patientConsent: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patientConsent: typeof args.patientConsent === 'object' ? args.patientConsent.id : args.patientConsent,
    };

    return grant.definition.url.replace('{patientConsent}', parsedArgs.patientConsent.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::grant
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:140
 * @route '/admin/patient-consents/{patientConsent}/grant'
 */
grant.post = (
    args: { patientConsent: number | { id: number } } | [patientConsent: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: grant.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::deny
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:153
 * @route '/admin/patient-consents/{patientConsent}/deny'
 */
export const deny = (
    args: { patientConsent: number | { id: number } } | [patientConsent: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: deny.url(args, options),
    method: 'post',
});

deny.definition = {
    methods: ['post'],
    url: '/admin/patient-consents/{patientConsent}/deny',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::deny
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:153
 * @route '/admin/patient-consents/{patientConsent}/deny'
 */
deny.url = (
    args: { patientConsent: number | { id: number } } | [patientConsent: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patientConsent: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { patientConsent: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            patientConsent: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patientConsent: typeof args.patientConsent === 'object' ? args.patientConsent.id : args.patientConsent,
    };

    return deny.definition.url.replace('{patientConsent}', parsedArgs.patientConsent.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::deny
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:153
 * @route '/admin/patient-consents/{patientConsent}/deny'
 */
deny.post = (
    args: { patientConsent: number | { id: number } } | [patientConsent: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: deny.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::withdraw
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:164
 * @route '/admin/patient-consents/{patientConsent}/withdraw'
 */
export const withdraw = (
    args: { patientConsent: number | { id: number } } | [patientConsent: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: withdraw.url(args, options),
    method: 'post',
});

withdraw.definition = {
    methods: ['post'],
    url: '/admin/patient-consents/{patientConsent}/withdraw',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::withdraw
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:164
 * @route '/admin/patient-consents/{patientConsent}/withdraw'
 */
withdraw.url = (
    args: { patientConsent: number | { id: number } } | [patientConsent: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patientConsent: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { patientConsent: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            patientConsent: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patientConsent: typeof args.patientConsent === 'object' ? args.patientConsent.id : args.patientConsent,
    };

    return withdraw.definition.url.replace('{patientConsent}', parsedArgs.patientConsent.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::withdraw
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:164
 * @route '/admin/patient-consents/{patientConsent}/withdraw'
 */
withdraw.post = (
    args: { patientConsent: number | { id: number } } | [patientConsent: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: withdraw.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::exportMethod
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:181
 * @route '/admin/patient-consents-export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
});

exportMethod.definition = {
    methods: ['get', 'head'],
    url: '/admin/patient-consents-export',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::exportMethod
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:181
 * @route '/admin/patient-consents-export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::exportMethod
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:181
 * @route '/admin/patient-consents-export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientConsentsController::exportMethod
 * @see app/Http/Controllers/Admin/PatientConsentsController.php:181
 * @route '/admin/patient-consents-export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
});

const patientConsents = {
    index: Object.assign(index, index),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    edit: Object.assign(edit, edit),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
    grant: Object.assign(grant, grant),
    deny: Object.assign(deny, deny),
    withdraw: Object.assign(withdraw, withdraw),
    export: Object.assign(exportMethod, exportMethod),
};

export default patientConsents;
