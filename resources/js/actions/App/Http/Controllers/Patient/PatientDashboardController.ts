import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::dashboard
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:22
 * @route '/patient/dashboard'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
});

dashboard.definition = {
    methods: ['get', 'head'],
    url: '/patient/dashboard',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::dashboard
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:22
 * @route '/patient/dashboard'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::dashboard
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:22
 * @route '/patient/dashboard'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::dashboard
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:22
 * @route '/patient/dashboard'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::index
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:144
 * @route '/patient/profile'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/patient/profile',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::index
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:144
 * @route '/patient/profile'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::index
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:144
 * @route '/patient/profile'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::index
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:144
 * @route '/patient/profile'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::updateProfile
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:266
 * @route '/patient/profile'
 */
export const updateProfile = (options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateProfile.url(options),
    method: 'patch',
});

updateProfile.definition = {
    methods: ['patch'],
    url: '/patient/profile',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::updateProfile
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:266
 * @route '/patient/profile'
 */
updateProfile.url = (options?: RouteQueryOptions) => {
    return updateProfile.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::updateProfile
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:266
 * @route '/patient/profile'
 */
updateProfile.patch = (options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateProfile.url(options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::updatePassword
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:304
 * @route '/patient/password'
 */
export const updatePassword = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updatePassword.url(options),
    method: 'put',
});

updatePassword.definition = {
    methods: ['put'],
    url: '/patient/password',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::updatePassword
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:304
 * @route '/patient/password'
 */
updatePassword.url = (options?: RouteQueryOptions) => {
    return updatePassword.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::updatePassword
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:304
 * @route '/patient/password'
 */
updatePassword.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updatePassword.url(options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::uploadDocument
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:321
 * @route '/patient/documents'
 */
export const uploadDocument = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: uploadDocument.url(options),
    method: 'post',
});

uploadDocument.definition = {
    methods: ['post'],
    url: '/patient/documents',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::uploadDocument
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:321
 * @route '/patient/documents'
 */
uploadDocument.url = (options?: RouteQueryOptions) => {
    return uploadDocument.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::uploadDocument
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:321
 * @route '/patient/documents'
 */
uploadDocument.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: uploadDocument.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::downloadDocument
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:352
 * @route '/patient/documents/{id}/download'
 */
export const downloadDocument = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: downloadDocument.url(args, options),
    method: 'get',
});

downloadDocument.definition = {
    methods: ['get', 'head'],
    url: '/patient/documents/{id}/download',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::downloadDocument
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:352
 * @route '/patient/documents/{id}/download'
 */
downloadDocument.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return downloadDocument.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::downloadDocument
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:352
 * @route '/patient/documents/{id}/download'
 */
downloadDocument.get = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: downloadDocument.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::downloadDocument
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:352
 * @route '/patient/documents/{id}/download'
 */
downloadDocument.head = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: downloadDocument.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::deleteDocument
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:366
 * @route '/patient/documents/{id}'
 */
export const deleteDocument = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: deleteDocument.url(args, options),
    method: 'delete',
});

deleteDocument.definition = {
    methods: ['delete'],
    url: '/patient/documents/{id}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::deleteDocument
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:366
 * @route '/patient/documents/{id}'
 */
deleteDocument.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return deleteDocument.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::deleteDocument
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:366
 * @route '/patient/documents/{id}'
 */
deleteDocument.delete = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: deleteDocument.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::cancelAppointment
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:386
 * @route '/patient/appointments/{id}/cancel'
 */
export const cancelAppointment = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: cancelAppointment.url(args, options),
    method: 'post',
});

cancelAppointment.definition = {
    methods: ['post'],
    url: '/patient/appointments/{id}/cancel',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::cancelAppointment
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:386
 * @route '/patient/appointments/{id}/cancel'
 */
cancelAppointment.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return cancelAppointment.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::cancelAppointment
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:386
 * @route '/patient/appointments/{id}/cancel'
 */
cancelAppointment.post = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: cancelAppointment.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::addFamilyMember
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:407
 * @route '/patient/family/add'
 */
export const addFamilyMember = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: addFamilyMember.url(options),
    method: 'post',
});

addFamilyMember.definition = {
    methods: ['post'],
    url: '/patient/family/add',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::addFamilyMember
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:407
 * @route '/patient/family/add'
 */
addFamilyMember.url = (options?: RouteQueryOptions) => {
    return addFamilyMember.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::addFamilyMember
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:407
 * @route '/patient/family/add'
 */
addFamilyMember.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: addFamilyMember.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::removeFamilyMember
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:435
 * @route '/patient/family/{id}'
 */
export const removeFamilyMember = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: removeFamilyMember.url(args, options),
    method: 'delete',
});

removeFamilyMember.definition = {
    methods: ['delete'],
    url: '/patient/family/{id}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::removeFamilyMember
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:435
 * @route '/patient/family/{id}'
 */
removeFamilyMember.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return removeFamilyMember.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::removeFamilyMember
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:435
 * @route '/patient/family/{id}'
 */
removeFamilyMember.delete = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: removeFamilyMember.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::sendMessage
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:451
 * @route '/patient/messages/send'
 */
export const sendMessage = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendMessage.url(options),
    method: 'post',
});

sendMessage.definition = {
    methods: ['post'],
    url: '/patient/messages/send',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::sendMessage
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:451
 * @route '/patient/messages/send'
 */
sendMessage.url = (options?: RouteQueryOptions) => {
    return sendMessage.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::sendMessage
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:451
 * @route '/patient/messages/send'
 */
sendMessage.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendMessage.url(options),
    method: 'post',
});

const PatientDashboardController = {
    dashboard,
    index,
    updateProfile,
    updatePassword,
    uploadDocument,
    downloadDocument,
    deleteDocument,
    cancelAppointment,
    addFamilyMember,
    removeFamilyMember,
    sendMessage,
};

export default PatientDashboardController;
