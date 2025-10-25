import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
import photo474614 from './photo';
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
 * @see \App\Http\Controllers\Doctor\ProfileController::photo
 * @see app/Http/Controllers/Doctor/ProfileController.php:80
 * @route '/doctor/profile/photo'
 */
export const photo = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: photo.url(options),
    method: 'post',
});

photo.definition = {
    methods: ['post'],
    url: '/doctor/profile/photo',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Doctor\ProfileController::photo
 * @see app/Http/Controllers/Doctor/ProfileController.php:80
 * @route '/doctor/profile/photo'
 */
photo.url = (options?: RouteQueryOptions) => {
    return photo.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\ProfileController::photo
 * @see app/Http/Controllers/Doctor/ProfileController.php:80
 * @route '/doctor/profile/photo'
 */
photo.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: photo.url(options),
    method: 'post',
});

const profile = {
    show: Object.assign(show, show),
    update: Object.assign(update, update),
    updateUser: Object.assign(updateUser, updateUser),
    photo: Object.assign(photo, photo474614),
};

export default profile;
