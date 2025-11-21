import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::index
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:59
 * @route '/admin/patients/{patientId}/documents'
 */
export const index = (
    args: { patientId: string | number } | [patientId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/patients/{patientId}/documents',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::index
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:59
 * @route '/admin/patients/{patientId}/documents'
 */
index.url = (args: { patientId: string | number } | [patientId: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patientId: args };
    }

    if (Array.isArray(args)) {
        args = {
            patientId: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patientId: args.patientId,
    };

    return index.definition.url.replace('{patientId}', parsedArgs.patientId.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::index
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:59
 * @route '/admin/patients/{patientId}/documents'
 */
index.get = (
    args: { patientId: string | number } | [patientId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::index
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:59
 * @route '/admin/patients/{patientId}/documents'
 */
index.head = (
    args: { patientId: string | number } | [patientId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: index.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::store
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:78
 * @route '/admin/patients/{patientId}/documents'
 */
export const store = (
    args: { patientId: string | number } | [patientId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/patients/{patientId}/documents',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::store
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:78
 * @route '/admin/patients/{patientId}/documents'
 */
store.url = (args: { patientId: string | number } | [patientId: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patientId: args };
    }

    if (Array.isArray(args)) {
        args = {
            patientId: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patientId: args.patientId,
    };

    return store.definition.url.replace('{patientId}', parsedArgs.patientId.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::store
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:78
 * @route '/admin/patients/{patientId}/documents'
 */
store.post = (
    args: { patientId: string | number } | [patientId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::bulkUpload
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:338
 * @route '/admin/patients/{patientId}/documents/bulk'
 */
export const bulkUpload = (
    args: { patientId: string | number } | [patientId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: bulkUpload.url(args, options),
    method: 'post',
});

bulkUpload.definition = {
    methods: ['post'],
    url: '/admin/patients/{patientId}/documents/bulk',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::bulkUpload
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:338
 * @route '/admin/patients/{patientId}/documents/bulk'
 */
bulkUpload.url = (args: { patientId: string | number } | [patientId: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patientId: args };
    }

    if (Array.isArray(args)) {
        args = {
            patientId: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patientId: args.patientId,
    };

    return bulkUpload.definition.url.replace('{patientId}', parsedArgs.patientId.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::bulkUpload
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:338
 * @route '/admin/patients/{patientId}/documents/bulk'
 */
bulkUpload.post = (
    args: { patientId: string | number } | [patientId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: bulkUpload.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::indexAll
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:33
 * @route '/admin/documents'
 */
export const indexAll = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexAll.url(options),
    method: 'get',
});

indexAll.definition = {
    methods: ['get', 'head'],
    url: '/admin/documents',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::indexAll
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:33
 * @route '/admin/documents'
 */
indexAll.url = (options?: RouteQueryOptions) => {
    return indexAll.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::indexAll
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:33
 * @route '/admin/documents'
 */
indexAll.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexAll.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::indexAll
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:33
 * @route '/admin/documents'
 */
indexAll.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: indexAll.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::download
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:216
 * @route '/admin/documents/{id}/download'
 */
export const download = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});

download.definition = {
    methods: ['get', 'head'],
    url: '/admin/documents/{id}/download',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::download
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:216
 * @route '/admin/documents/{id}/download'
 */
download.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return download.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::download
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:216
 * @route '/admin/documents/{id}/download'
 */
download.get = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::download
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:216
 * @route '/admin/documents/{id}/download'
 */
download.head = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: download.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::view
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:259
 * @route '/admin/documents/{id}/view'
 */
export const view = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: view.url(args, options),
    method: 'get',
});

view.definition = {
    methods: ['get', 'head'],
    url: '/admin/documents/{id}/view',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::view
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:259
 * @route '/admin/documents/{id}/view'
 */
view.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return view.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::view
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:259
 * @route '/admin/documents/{id}/view'
 */
view.get = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: view.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::view
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:259
 * @route '/admin/documents/{id}/view'
 */
view.head = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: view.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::updateVisibility
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:174
 * @route '/admin/documents/{id}/visibility'
 */
export const updateVisibility = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateVisibility.url(args, options),
    method: 'patch',
});

updateVisibility.definition = {
    methods: ['patch'],
    url: '/admin/documents/{id}/visibility',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::updateVisibility
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:174
 * @route '/admin/documents/{id}/visibility'
 */
updateVisibility.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return updateVisibility.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::updateVisibility
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:174
 * @route '/admin/documents/{id}/visibility'
 */
updateVisibility.patch = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateVisibility.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::destroy
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:299
 * @route '/admin/documents/{id}'
 */
export const destroy = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/documents/{id}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::destroy
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:299
 * @route '/admin/documents/{id}'
 */
destroy.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return destroy.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::destroy
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:299
 * @route '/admin/documents/{id}'
 */
destroy.delete = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

const PatientDocumentController = { index, store, bulkUpload, indexAll, download, view, updateVisibility, destroy };

export default PatientDocumentController;
