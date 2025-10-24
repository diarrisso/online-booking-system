import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::add
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:390
 * @route '/patient/family/add'
 */
export const add = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: add.url(options),
    method: 'post',
});

add.definition = {
    methods: ['post'],
    url: '/patient/family/add',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::add
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:390
 * @route '/patient/family/add'
 */
add.url = (options?: RouteQueryOptions) => {
    return add.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::add
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:390
 * @route '/patient/family/add'
 */
add.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: add.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::remove
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:418
 * @route '/patient/family/{id}'
 */
export const remove = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: remove.url(args, options),
    method: 'delete',
});

remove.definition = {
    methods: ['delete'],
    url: '/patient/family/{id}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::remove
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:418
 * @route '/patient/family/{id}'
 */
remove.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return remove.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::remove
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:418
 * @route '/patient/family/{id}'
 */
remove.delete = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: remove.url(args, options),
    method: 'delete',
});

const family = {
    add: Object.assign(add, add),
    remove: Object.assign(remove, remove),
};

export default family;
