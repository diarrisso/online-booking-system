import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Doctor\ProfileController::show
 * @see app/Http/Controllers/Doctor/ProfileController.php:17
 * @route '/doctor/profile'
 */
export const show = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/doctor/profile',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Doctor\ProfileController::show
 * @see app/Http/Controllers/Doctor/ProfileController.php:17
 * @route '/doctor/profile'
 */
show.url = (options?: RouteQueryOptions) => {
    return show.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\ProfileController::show
 * @see app/Http/Controllers/Doctor/ProfileController.php:17
 * @route '/doctor/profile'
 */
show.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Doctor\ProfileController::show
 * @see app/Http/Controllers/Doctor/ProfileController.php:17
 * @route '/doctor/profile'
 */
show.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Doctor\ProfileController::update
 * @see app/Http/Controllers/Doctor/ProfileController.php:35
 * @route '/doctor/profile'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(options),
    method: 'patch',
});

update.definition = {
    methods: ['patch'],
    url: '/doctor/profile',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Doctor\ProfileController::update
 * @see app/Http/Controllers/Doctor/ProfileController.php:35
 * @route '/doctor/profile'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\ProfileController::update
 * @see app/Http/Controllers/Doctor/ProfileController.php:35
 * @route '/doctor/profile'
 */
update.patch = (options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Doctor\ProfileController::updateUser
 * @see app/Http/Controllers/Doctor/ProfileController.php:60
 * @route '/doctor/profile/user'
 */
export const updateUser = (options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateUser.url(options),
    method: 'patch',
});

updateUser.definition = {
    methods: ['patch'],
    url: '/doctor/profile/user',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Doctor\ProfileController::updateUser
 * @see app/Http/Controllers/Doctor/ProfileController.php:60
 * @route '/doctor/profile/user'
 */
updateUser.url = (options?: RouteQueryOptions) => {
    return updateUser.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\ProfileController::updateUser
 * @see app/Http/Controllers/Doctor/ProfileController.php:60
 * @route '/doctor/profile/user'
 */
updateUser.patch = (options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateUser.url(options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Doctor\ProfileController::uploadPhoto
 * @see app/Http/Controllers/Doctor/ProfileController.php:80
 * @route '/doctor/profile/photo'
 */
export const uploadPhoto = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: uploadPhoto.url(options),
    method: 'post',
});

uploadPhoto.definition = {
    methods: ['post'],
    url: '/doctor/profile/photo',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Doctor\ProfileController::uploadPhoto
 * @see app/Http/Controllers/Doctor/ProfileController.php:80
 * @route '/doctor/profile/photo'
 */
uploadPhoto.url = (options?: RouteQueryOptions) => {
    return uploadPhoto.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\ProfileController::uploadPhoto
 * @see app/Http/Controllers/Doctor/ProfileController.php:80
 * @route '/doctor/profile/photo'
 */
uploadPhoto.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: uploadPhoto.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Doctor\ProfileController::deletePhoto
 * @see app/Http/Controllers/Doctor/ProfileController.php:108
 * @route '/doctor/profile/photo'
 */
export const deletePhoto = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deletePhoto.url(options),
    method: 'delete',
});

deletePhoto.definition = {
    methods: ['delete'],
    url: '/doctor/profile/photo',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Doctor\ProfileController::deletePhoto
 * @see app/Http/Controllers/Doctor/ProfileController.php:108
 * @route '/doctor/profile/photo'
 */
deletePhoto.url = (options?: RouteQueryOptions) => {
    return deletePhoto.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\ProfileController::deletePhoto
 * @see app/Http/Controllers/Doctor/ProfileController.php:108
 * @route '/doctor/profile/photo'
 */
deletePhoto.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deletePhoto.url(options),
    method: 'delete',
});

const ProfileController = { show, update, updateUser, uploadPhoto, deletePhoto };

export default ProfileController;
