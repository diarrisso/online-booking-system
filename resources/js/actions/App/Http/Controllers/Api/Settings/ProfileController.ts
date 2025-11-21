import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Settings\ProfileController::edit
 * @see app/Http/Controllers/Api/Settings/ProfileController.php:24
 * @route '/settings/profile'
 */
export const edit = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(options),
    method: 'get',
});

edit.definition = {
    methods: ['get', 'head'],
    url: '/settings/profile',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\ProfileController::edit
 * @see app/Http/Controllers/Api/Settings/ProfileController.php:24
 * @route '/settings/profile'
 */
edit.url = (options?: RouteQueryOptions) => {
    return edit.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\ProfileController::edit
 * @see app/Http/Controllers/Api/Settings/ProfileController.php:24
 * @route '/settings/profile'
 */
edit.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\ProfileController::edit
 * @see app/Http/Controllers/Api/Settings/ProfileController.php:24
 * @route '/settings/profile'
 */
edit.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Settings\ProfileController::update
 * @see app/Http/Controllers/Api/Settings/ProfileController.php:35
 * @route '/settings/profile'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(options),
    method: 'patch',
});

update.definition = {
    methods: ['patch'],
    url: '/settings/profile',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Api\Settings\ProfileController::update
 * @see app/Http/Controllers/Api/Settings/ProfileController.php:35
 * @route '/settings/profile'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\ProfileController::update
 * @see app/Http/Controllers/Api/Settings/ProfileController.php:35
 * @route '/settings/profile'
 */
update.patch = (options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Api\Settings\ProfileController::deleteAvatar
 * @see app/Http/Controllers/Api/Settings/ProfileController.php:62
 * @route '/settings/profile/avatar'
 */
export const deleteAvatar = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteAvatar.url(options),
    method: 'delete',
});

deleteAvatar.definition = {
    methods: ['delete'],
    url: '/settings/profile/avatar',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Api\Settings\ProfileController::deleteAvatar
 * @see app/Http/Controllers/Api/Settings/ProfileController.php:62
 * @route '/settings/profile/avatar'
 */
deleteAvatar.url = (options?: RouteQueryOptions) => {
    return deleteAvatar.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\ProfileController::deleteAvatar
 * @see app/Http/Controllers/Api/Settings/ProfileController.php:62
 * @route '/settings/profile/avatar'
 */
deleteAvatar.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteAvatar.url(options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Api\Settings\ProfileController::destroy
 * @see app/Http/Controllers/Api/Settings/ProfileController.php:77
 * @route '/settings/profile'
 */
export const destroy = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/settings/profile',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Api\Settings\ProfileController::destroy
 * @see app/Http/Controllers/Api/Settings/ProfileController.php:77
 * @route '/settings/profile'
 */
destroy.url = (options?: RouteQueryOptions) => {
    return destroy.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\ProfileController::destroy
 * @see app/Http/Controllers/Api/Settings/ProfileController.php:77
 * @route '/settings/profile'
 */
destroy.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(options),
    method: 'delete',
});

const ProfileController = { edit, update, deleteAvatar, destroy };

export default ProfileController;
