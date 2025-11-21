import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::show
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:35
 * @route '/api/mobile/v1/profile'
 */
export const show = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/profile',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::show
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:35
 * @route '/api/mobile/v1/profile'
 */
show.url = (options?: RouteQueryOptions) => {
    return show.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::show
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:35
 * @route '/api/mobile/v1/profile'
 */
show.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::show
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:35
 * @route '/api/mobile/v1/profile'
 */
show.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::update
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:89
 * @route '/api/mobile/v1/profile'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/api/mobile/v1/profile',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::update
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:89
 * @route '/api/mobile/v1/profile'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::update
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:89
 * @route '/api/mobile/v1/profile'
 */
update.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::updatePassword
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:152
 * @route '/api/mobile/v1/profile/password'
 */
export const updatePassword = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePassword.url(options),
    method: 'post',
});

updatePassword.definition = {
    methods: ['post'],
    url: '/api/mobile/v1/profile/password',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::updatePassword
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:152
 * @route '/api/mobile/v1/profile/password'
 */
updatePassword.url = (options?: RouteQueryOptions) => {
    return updatePassword.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::updatePassword
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:152
 * @route '/api/mobile/v1/profile/password'
 */
updatePassword.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePassword.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::uploadPhoto
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:274
 * @route '/api/mobile/v1/profile/photo'
 */
export const uploadPhoto = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: uploadPhoto.url(options),
    method: 'post',
});

uploadPhoto.definition = {
    methods: ['post'],
    url: '/api/mobile/v1/profile/photo',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::uploadPhoto
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:274
 * @route '/api/mobile/v1/profile/photo'
 */
uploadPhoto.url = (options?: RouteQueryOptions) => {
    return uploadPhoto.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::uploadPhoto
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:274
 * @route '/api/mobile/v1/profile/photo'
 */
uploadPhoto.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: uploadPhoto.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::deletePhoto
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:306
 * @route '/api/mobile/v1/profile/photo'
 */
export const deletePhoto = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deletePhoto.url(options),
    method: 'delete',
});

deletePhoto.definition = {
    methods: ['delete'],
    url: '/api/mobile/v1/profile/photo',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::deletePhoto
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:306
 * @route '/api/mobile/v1/profile/photo'
 */
deletePhoto.url = (options?: RouteQueryOptions) => {
    return deletePhoto.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::deletePhoto
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:306
 * @route '/api/mobile/v1/profile/photo'
 */
deletePhoto.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deletePhoto.url(options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::medicalHistory
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:182
 * @route '/api/mobile/v1/profile/medical-history'
 */
export const medicalHistory = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: medicalHistory.url(options),
    method: 'get',
});

medicalHistory.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/profile/medical-history',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::medicalHistory
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:182
 * @route '/api/mobile/v1/profile/medical-history'
 */
medicalHistory.url = (options?: RouteQueryOptions) => {
    return medicalHistory.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::medicalHistory
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:182
 * @route '/api/mobile/v1/profile/medical-history'
 */
medicalHistory.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: medicalHistory.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::medicalHistory
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:182
 * @route '/api/mobile/v1/profile/medical-history'
 */
medicalHistory.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: medicalHistory.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::notificationPreferences
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:205
 * @route '/api/mobile/v1/profile/notification-preferences'
 */
export const notificationPreferences = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: notificationPreferences.url(options),
    method: 'get',
});

notificationPreferences.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/profile/notification-preferences',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::notificationPreferences
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:205
 * @route '/api/mobile/v1/profile/notification-preferences'
 */
notificationPreferences.url = (options?: RouteQueryOptions) => {
    return notificationPreferences.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::notificationPreferences
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:205
 * @route '/api/mobile/v1/profile/notification-preferences'
 */
notificationPreferences.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: notificationPreferences.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::notificationPreferences
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:205
 * @route '/api/mobile/v1/profile/notification-preferences'
 */
notificationPreferences.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: notificationPreferences.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::updateNotificationPreferences
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:222
 * @route '/api/mobile/v1/profile/notification-preferences'
 */
export const updateNotificationPreferences = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateNotificationPreferences.url(options),
    method: 'put',
});

updateNotificationPreferences.definition = {
    methods: ['put'],
    url: '/api/mobile/v1/profile/notification-preferences',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::updateNotificationPreferences
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:222
 * @route '/api/mobile/v1/profile/notification-preferences'
 */
updateNotificationPreferences.url = (options?: RouteQueryOptions) => {
    return updateNotificationPreferences.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::updateNotificationPreferences
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:222
 * @route '/api/mobile/v1/profile/notification-preferences'
 */
updateNotificationPreferences.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateNotificationPreferences.url(options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::deleteAccount
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:245
 * @route '/api/mobile/v1/profile/delete-account'
 */
export const deleteAccount = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteAccount.url(options),
    method: 'delete',
});

deleteAccount.definition = {
    methods: ['delete'],
    url: '/api/mobile/v1/profile/delete-account',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::deleteAccount
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:245
 * @route '/api/mobile/v1/profile/delete-account'
 */
deleteAccount.url = (options?: RouteQueryOptions) => {
    return deleteAccount.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\ProfileController::deleteAccount
 * @see app/Http/Controllers/Api/Mobile/ProfileController.php:245
 * @route '/api/mobile/v1/profile/delete-account'
 */
deleteAccount.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteAccount.url(options),
    method: 'delete',
});

const profile = {
    show: Object.assign(show, show),
    update: Object.assign(update, update),
    updatePassword: Object.assign(updatePassword, updatePassword),
    uploadPhoto: Object.assign(uploadPhoto, uploadPhoto),
    deletePhoto: Object.assign(deletePhoto, deletePhoto),
    medicalHistory: Object.assign(medicalHistory, medicalHistory),
    notificationPreferences: Object.assign(notificationPreferences, notificationPreferences),
    updateNotificationPreferences: Object.assign(updateNotificationPreferences, updateNotificationPreferences),
    deleteAccount: Object.assign(deleteAccount, deleteAccount),
};

export default profile;
