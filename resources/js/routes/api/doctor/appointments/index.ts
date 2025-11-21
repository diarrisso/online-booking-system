import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\DoctorController::show
 * @see app/Http/Controllers/Api/DoctorController.php:120
 * @route '/api/doctor/appointments/{id}'
 */
export const show = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/api/doctor/appointments/{id}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\DoctorController::show
 * @see app/Http/Controllers/Api/DoctorController.php:120
 * @route '/api/doctor/appointments/{id}'
 */
show.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return show.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\DoctorController::show
 * @see app/Http/Controllers/Api/DoctorController.php:120
 * @route '/api/doctor/appointments/{id}'
 */
show.get = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\DoctorController::show
 * @see app/Http/Controllers/Api/DoctorController.php:120
 * @route '/api/doctor/appointments/{id}'
 */
show.head = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\DoctorController::updateStatus
 * @see app/Http/Controllers/Api/DoctorController.php:146
 * @route '/api/doctor/appointments/{id}/status'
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
    url: '/api/doctor/appointments/{id}/status',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Api\DoctorController::updateStatus
 * @see app/Http/Controllers/Api/DoctorController.php:146
 * @route '/api/doctor/appointments/{id}/status'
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
 * @see \App\Http\Controllers\Api\DoctorController::updateStatus
 * @see app/Http/Controllers/Api/DoctorController.php:146
 * @route '/api/doctor/appointments/{id}/status'
 */
updateStatus.patch = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateStatus.url(args, options),
    method: 'patch',
});

const appointments = {
    show: Object.assign(show, show),
    updateStatus: Object.assign(updateStatus, updateStatus),
};

export default appointments;
