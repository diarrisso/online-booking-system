import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::getConsents
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:15
 * @route '/api/mobile/v1/privacy/consents'
 */
export const getConsents = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getConsents.url(options),
    method: 'get',
});

getConsents.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/privacy/consents',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::getConsents
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:15
 * @route '/api/mobile/v1/privacy/consents'
 */
getConsents.url = (options?: RouteQueryOptions) => {
    return getConsents.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::getConsents
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:15
 * @route '/api/mobile/v1/privacy/consents'
 */
getConsents.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getConsents.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::getConsents
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:15
 * @route '/api/mobile/v1/privacy/consents'
 */
getConsents.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getConsents.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::updateConsent
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:46
 * @route '/api/mobile/v1/privacy/consents/{id}'
 */
export const updateConsent = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: updateConsent.url(args, options),
    method: 'post',
});

updateConsent.definition = {
    methods: ['post'],
    url: '/api/mobile/v1/privacy/consents/{id}',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::updateConsent
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:46
 * @route '/api/mobile/v1/privacy/consents/{id}'
 */
updateConsent.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return updateConsent.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::updateConsent
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:46
 * @route '/api/mobile/v1/privacy/consents/{id}'
 */
updateConsent.post = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: updateConsent.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::exportData
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:82
 * @route '/api/mobile/v1/privacy/export-data'
 */
export const exportData = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: exportData.url(options),
    method: 'post',
});

exportData.definition = {
    methods: ['post'],
    url: '/api/mobile/v1/privacy/export-data',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::exportData
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:82
 * @route '/api/mobile/v1/privacy/export-data'
 */
exportData.url = (options?: RouteQueryOptions) => {
    return exportData.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::exportData
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:82
 * @route '/api/mobile/v1/privacy/export-data'
 */
exportData.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: exportData.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::deleteAccount
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:114
 * @route '/api/mobile/v1/privacy/delete-account'
 */
export const deleteAccount = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: deleteAccount.url(options),
    method: 'post',
});

deleteAccount.definition = {
    methods: ['post'],
    url: '/api/mobile/v1/privacy/delete-account',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::deleteAccount
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:114
 * @route '/api/mobile/v1/privacy/delete-account'
 */
deleteAccount.url = (options?: RouteQueryOptions) => {
    return deleteAccount.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::deleteAccount
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:114
 * @route '/api/mobile/v1/privacy/delete-account'
 */
deleteAccount.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: deleteAccount.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::getPrivacyPolicy
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:158
 * @route '/api/mobile/v1/privacy/policy'
 */
export const getPrivacyPolicy = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getPrivacyPolicy.url(options),
    method: 'get',
});

getPrivacyPolicy.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/privacy/policy',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::getPrivacyPolicy
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:158
 * @route '/api/mobile/v1/privacy/policy'
 */
getPrivacyPolicy.url = (options?: RouteQueryOptions) => {
    return getPrivacyPolicy.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::getPrivacyPolicy
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:158
 * @route '/api/mobile/v1/privacy/policy'
 */
getPrivacyPolicy.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getPrivacyPolicy.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::getPrivacyPolicy
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:158
 * @route '/api/mobile/v1/privacy/policy'
 */
getPrivacyPolicy.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getPrivacyPolicy.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::getDataRetentionPolicy
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:174
 * @route '/api/mobile/v1/privacy/data-retention'
 */
export const getDataRetentionPolicy = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getDataRetentionPolicy.url(options),
    method: 'get',
});

getDataRetentionPolicy.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/privacy/data-retention',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::getDataRetentionPolicy
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:174
 * @route '/api/mobile/v1/privacy/data-retention'
 */
getDataRetentionPolicy.url = (options?: RouteQueryOptions) => {
    return getDataRetentionPolicy.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::getDataRetentionPolicy
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:174
 * @route '/api/mobile/v1/privacy/data-retention'
 */
getDataRetentionPolicy.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getDataRetentionPolicy.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::getDataRetentionPolicy
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:174
 * @route '/api/mobile/v1/privacy/data-retention'
 */
getDataRetentionPolicy.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getDataRetentionPolicy.url(options),
    method: 'head',
});

const PrivacyController = { getConsents, updateConsent, exportData, deleteAccount, getPrivacyPolicy, getDataRetentionPolicy };

export default PrivacyController;
