import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::consents
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:15
 * @route '/api/mobile/v1/privacy/consents'
 */
export const consents = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: consents.url(options),
    method: 'get',
});

consents.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/privacy/consents',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::consents
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:15
 * @route '/api/mobile/v1/privacy/consents'
 */
consents.url = (options?: RouteQueryOptions) => {
    return consents.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::consents
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:15
 * @route '/api/mobile/v1/privacy/consents'
 */
consents.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: consents.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::consents
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:15
 * @route '/api/mobile/v1/privacy/consents'
 */
consents.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: consents.url(options),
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
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::policy
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:158
 * @route '/api/mobile/v1/privacy/policy'
 */
export const policy = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: policy.url(options),
    method: 'get',
});

policy.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/privacy/policy',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::policy
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:158
 * @route '/api/mobile/v1/privacy/policy'
 */
policy.url = (options?: RouteQueryOptions) => {
    return policy.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::policy
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:158
 * @route '/api/mobile/v1/privacy/policy'
 */
policy.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: policy.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::policy
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:158
 * @route '/api/mobile/v1/privacy/policy'
 */
policy.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: policy.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::dataRetention
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:174
 * @route '/api/mobile/v1/privacy/data-retention'
 */
export const dataRetention = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dataRetention.url(options),
    method: 'get',
});

dataRetention.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/privacy/data-retention',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::dataRetention
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:174
 * @route '/api/mobile/v1/privacy/data-retention'
 */
dataRetention.url = (options?: RouteQueryOptions) => {
    return dataRetention.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::dataRetention
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:174
 * @route '/api/mobile/v1/privacy/data-retention'
 */
dataRetention.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dataRetention.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\PrivacyController::dataRetention
 * @see app/Http/Controllers/Api/Mobile/PrivacyController.php:174
 * @route '/api/mobile/v1/privacy/data-retention'
 */
dataRetention.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dataRetention.url(options),
    method: 'head',
});

const privacy = {
    consents: Object.assign(consents, consents),
    updateConsent: Object.assign(updateConsent, updateConsent),
    exportData: Object.assign(exportData, exportData),
    deleteAccount: Object.assign(deleteAccount, deleteAccount),
    policy: Object.assign(policy, policy),
    dataRetention: Object.assign(dataRetention, dataRetention),
};

export default privacy;
