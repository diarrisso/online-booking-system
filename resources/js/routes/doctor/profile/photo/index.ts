import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Doctor\ProfileController::deleteMethod
 * @see app/Http/Controllers/Doctor/ProfileController.php:108
 * @route '/doctor/profile/photo'
 */
export const deleteMethod = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(options),
    method: 'delete',
});

deleteMethod.definition = {
    methods: ['delete'],
    url: '/doctor/profile/photo',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Doctor\ProfileController::deleteMethod
 * @see app/Http/Controllers/Doctor/ProfileController.php:108
 * @route '/doctor/profile/photo'
 */
deleteMethod.url = (options?: RouteQueryOptions) => {
    return deleteMethod.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\ProfileController::deleteMethod
 * @see app/Http/Controllers/Doctor/ProfileController.php:108
 * @route '/doctor/profile/photo'
 */
deleteMethod.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(options),
    method: 'delete',
});

const photo = {
    delete: Object.assign(deleteMethod, deleteMethod),
};

export default photo;
