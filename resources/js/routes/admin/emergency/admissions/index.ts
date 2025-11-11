import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\EmergencyController::store
 * @see app/Http/Controllers/Admin/EmergencyController.php:155
 * @route '/admin/emergency/admissions'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/emergency/admissions',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::store
 * @see app/Http/Controllers/Admin/EmergencyController.php:155
 * @route '/admin/emergency/admissions'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::store
 * @see app/Http/Controllers/Admin/EmergencyController.php:155
 * @route '/admin/emergency/admissions'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::show
 * @see app/Http/Controllers/Admin/EmergencyController.php:266
 * @route '/admin/emergency/admissions/{admission}'
 */
export const show = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/admin/emergency/admissions/{admission}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::show
 * @see app/Http/Controllers/Admin/EmergencyController.php:266
 * @route '/admin/emergency/admissions/{admission}'
 */
show.url = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { admission: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { admission: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            admission: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        admission: typeof args.admission === 'object' ? args.admission.id : args.admission,
    };

    return show.definition.url.replace('{admission}', parsedArgs.admission.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::show
 * @see app/Http/Controllers/Admin/EmergencyController.php:266
 * @route '/admin/emergency/admissions/{admission}'
 */
show.get = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::show
 * @see app/Http/Controllers/Admin/EmergencyController.php:266
 * @route '/admin/emergency/admissions/{admission}'
 */
show.head = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::updateTriage
 * @see app/Http/Controllers/Admin/EmergencyController.php:191
 * @route '/admin/emergency/admissions/{admission}/triage'
 */
export const updateTriage = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateTriage.url(args, options),
    method: 'patch',
});

updateTriage.definition = {
    methods: ['patch'],
    url: '/admin/emergency/admissions/{admission}/triage',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::updateTriage
 * @see app/Http/Controllers/Admin/EmergencyController.php:191
 * @route '/admin/emergency/admissions/{admission}/triage'
 */
updateTriage.url = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { admission: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { admission: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            admission: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        admission: typeof args.admission === 'object' ? args.admission.id : args.admission,
    };

    return updateTriage.definition.url.replace('{admission}', parsedArgs.admission.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::updateTriage
 * @see app/Http/Controllers/Admin/EmergencyController.php:191
 * @route '/admin/emergency/admissions/{admission}/triage'
 */
updateTriage.patch = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateTriage.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::assign
 * @see app/Http/Controllers/Admin/EmergencyController.php:206
 * @route '/admin/emergency/admissions/{admission}/assign'
 */
export const assign = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: assign.url(args, options),
    method: 'post',
});

assign.definition = {
    methods: ['post'],
    url: '/admin/emergency/admissions/{admission}/assign',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::assign
 * @see app/Http/Controllers/Admin/EmergencyController.php:206
 * @route '/admin/emergency/admissions/{admission}/assign'
 */
assign.url = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { admission: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { admission: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            admission: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        admission: typeof args.admission === 'object' ? args.admission.id : args.admission,
    };

    return assign.definition.url.replace('{admission}', parsedArgs.admission.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::assign
 * @see app/Http/Controllers/Admin/EmergencyController.php:206
 * @route '/admin/emergency/admissions/{admission}/assign'
 */
assign.post = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: assign.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::complete
 * @see app/Http/Controllers/Admin/EmergencyController.php:232
 * @route '/admin/emergency/admissions/{admission}/complete'
 */
export const complete = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: complete.url(args, options),
    method: 'post',
});

complete.definition = {
    methods: ['post'],
    url: '/admin/emergency/admissions/{admission}/complete',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::complete
 * @see app/Http/Controllers/Admin/EmergencyController.php:232
 * @route '/admin/emergency/admissions/{admission}/complete'
 */
complete.url = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { admission: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { admission: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            admission: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        admission: typeof args.admission === 'object' ? args.admission.id : args.admission,
    };

    return complete.definition.url.replace('{admission}', parsedArgs.admission.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::complete
 * @see app/Http/Controllers/Admin/EmergencyController.php:232
 * @route '/admin/emergency/admissions/{admission}/complete'
 */
complete.post = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: complete.url(args, options),
    method: 'post',
});

const admissions = {
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    updateTriage: Object.assign(updateTriage, updateTriage),
    assign: Object.assign(assign, assign),
    complete: Object.assign(complete, complete),
};

export default admissions;
