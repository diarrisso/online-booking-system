import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Settings\ProfileController::deleteMethod
 * @see app/Http/Controllers/Api/Settings/ProfileController.php:62
 * @route '/settings/profile/avatar'
 */
export const deleteMethod = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(options),
    method: 'delete',
});

deleteMethod.definition = {
    methods: ['delete'],
    url: '/settings/profile/avatar',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Api\Settings\ProfileController::deleteMethod
 * @see app/Http/Controllers/Api/Settings/ProfileController.php:62
 * @route '/settings/profile/avatar'
 */
deleteMethod.url = (options?: RouteQueryOptions) => {
    return deleteMethod.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\ProfileController::deleteMethod
 * @see app/Http/Controllers/Api/Settings/ProfileController.php:62
 * @route '/settings/profile/avatar'
 */
deleteMethod.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(options),
    method: 'delete',
});

const avatar = {
    delete: Object.assign(deleteMethod, deleteMethod),
};

export default avatar;
