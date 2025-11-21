import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::index
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:33
 * @route '/admin/documents'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/documents',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::index
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:33
 * @route '/admin/documents'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::index
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:33
 * @route '/admin/documents'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientDocumentController::index
 * @see app/Http/Controllers/Admin/PatientDocumentController.php:33
 * @route '/admin/documents'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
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

const documents = {
    index: Object.assign(index, index),
    download: Object.assign(download, download),
    view: Object.assign(view, view),
    updateVisibility: Object.assign(updateVisibility, updateVisibility),
    destroy: Object.assign(destroy, destroy),
};

export default documents;
