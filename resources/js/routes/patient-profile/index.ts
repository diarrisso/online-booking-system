import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\PatientProfileController::index
 * @see app/Http/Controllers/Api/PatientProfileController.php:15
 * @route '/patient-profile'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/patient-profile',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\PatientProfileController::index
 * @see app/Http/Controllers/Api/PatientProfileController.php:15
 * @route '/patient-profile'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\PatientProfileController::index
 * @see app/Http/Controllers/Api/PatientProfileController.php:15
 * @route '/patient-profile'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\PatientProfileController::index
 * @see app/Http/Controllers/Api/PatientProfileController.php:15
 * @route '/patient-profile'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\PatientProfileController::store
 * @see app/Http/Controllers/Api/PatientProfileController.php:45
 * @route '/patient-profile/create'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/patient-profile/create',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\PatientProfileController::store
 * @see app/Http/Controllers/Api/PatientProfileController.php:45
 * @route '/patient-profile/create'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\PatientProfileController::store
 * @see app/Http/Controllers/Api/PatientProfileController.php:45
 * @route '/patient-profile/create'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\PatientProfileController::update
 * @see app/Http/Controllers/Api/PatientProfileController.php:73
 * @route '/patients/{id}'
 */
export const update = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/patients/{id}',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Api\PatientProfileController::update
 * @see app/Http/Controllers/Api/PatientProfileController.php:73
 * @route '/patients/{id}'
 */
update.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return update.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\PatientProfileController::update
 * @see app/Http/Controllers/Api/PatientProfileController.php:73
 * @route '/patients/{id}'
 */
update.put = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Api\PatientProfileController::edit
 * @see app/Http/Controllers/Api/PatientProfileController.php:35
 * @route '/patients/patient/{id}'
 */
export const edit = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

edit.definition = {
    methods: ['get', 'head'],
    url: '/patients/patient/{id}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\PatientProfileController::edit
 * @see app/Http/Controllers/Api/PatientProfileController.php:35
 * @route '/patients/patient/{id}'
 */
edit.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return edit.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\PatientProfileController::edit
 * @see app/Http/Controllers/Api/PatientProfileController.php:35
 * @route '/patients/patient/{id}'
 */
edit.get = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\PatientProfileController::edit
 * @see app/Http/Controllers/Api/PatientProfileController.php:35
 * @route '/patients/patient/{id}'
 */
edit.head = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
});

const patientProfile = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    update: Object.assign(update, update),
    edit: Object.assign(edit, edit),
};

export default patientProfile;
