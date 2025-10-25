import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::show
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:21
 * @route '/settings/two-factor'
 */
export const show = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/settings/two-factor',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::show
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:21
 * @route '/settings/two-factor'
 */
show.url = (options?: RouteQueryOptions) => {
    return show.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::show
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:21
 * @route '/settings/two-factor'
 */
show.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::show
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:21
 * @route '/settings/two-factor'
 */
show.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::enable
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:34
 * @route '/settings/two-factor'
 */
export const enable = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: enable.url(options),
    method: 'post',
});

enable.definition = {
    methods: ['post'],
    url: '/settings/two-factor',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::enable
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:34
 * @route '/settings/two-factor'
 */
enable.url = (options?: RouteQueryOptions) => {
    return enable.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::enable
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:34
 * @route '/settings/two-factor'
 */
enable.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: enable.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::qrCode
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:44
 * @route '/settings/two-factor/qr-code'
 */
export const qrCode = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: qrCode.url(options),
    method: 'get',
});

qrCode.definition = {
    methods: ['get', 'head'],
    url: '/settings/two-factor/qr-code',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::qrCode
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:44
 * @route '/settings/two-factor/qr-code'
 */
qrCode.url = (options?: RouteQueryOptions) => {
    return qrCode.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::qrCode
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:44
 * @route '/settings/two-factor/qr-code'
 */
qrCode.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: qrCode.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::qrCode
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:44
 * @route '/settings/two-factor/qr-code'
 */
qrCode.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: qrCode.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::recoveryCodes
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:60
 * @route '/settings/two-factor/recovery-codes'
 */
export const recoveryCodes = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: recoveryCodes.url(options),
    method: 'get',
});

recoveryCodes.definition = {
    methods: ['get', 'head'],
    url: '/settings/two-factor/recovery-codes',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::recoveryCodes
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:60
 * @route '/settings/two-factor/recovery-codes'
 */
recoveryCodes.url = (options?: RouteQueryOptions) => {
    return recoveryCodes.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::recoveryCodes
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:60
 * @route '/settings/two-factor/recovery-codes'
 */
recoveryCodes.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: recoveryCodes.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::recoveryCodes
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:60
 * @route '/settings/two-factor/recovery-codes'
 */
recoveryCodes.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: recoveryCodes.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::confirm
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:76
 * @route '/settings/two-factor/confirm'
 */
export const confirm = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: confirm.url(options),
    method: 'post',
});

confirm.definition = {
    methods: ['post'],
    url: '/settings/two-factor/confirm',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::confirm
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:76
 * @route '/settings/two-factor/confirm'
 */
confirm.url = (options?: RouteQueryOptions) => {
    return confirm.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::confirm
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:76
 * @route '/settings/two-factor/confirm'
 */
confirm.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: confirm.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::regenerate
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:90
 * @route '/settings/two-factor/regenerate'
 */
export const regenerate = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: regenerate.url(options),
    method: 'post',
});

regenerate.definition = {
    methods: ['post'],
    url: '/settings/two-factor/regenerate',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::regenerate
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:90
 * @route '/settings/two-factor/regenerate'
 */
regenerate.url = (options?: RouteQueryOptions) => {
    return regenerate.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::regenerate
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:90
 * @route '/settings/two-factor/regenerate'
 */
regenerate.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: regenerate.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::disable
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:100
 * @route '/settings/two-factor'
 */
export const disable = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: disable.url(options),
    method: 'delete',
});

disable.definition = {
    methods: ['delete'],
    url: '/settings/two-factor',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::disable
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:100
 * @route '/settings/two-factor'
 */
disable.url = (options?: RouteQueryOptions) => {
    return disable.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Settings\TwoFactorController::disable
 * @see app/Http/Controllers/Api/Settings/TwoFactorController.php:100
 * @route '/settings/two-factor'
 */
disable.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: disable.url(options),
    method: 'delete',
});

const TwoFactorController = { show, enable, qrCode, recoveryCodes, confirm, regenerate, disable };

export default TwoFactorController;
