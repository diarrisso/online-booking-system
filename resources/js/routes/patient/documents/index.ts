import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::upload
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:304
 * @route '/patient/documents'
 */
export const upload = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: upload.url(options),
    method: 'post',
});

upload.definition = {
    methods: ['post'],
    url: '/patient/documents',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::upload
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:304
 * @route '/patient/documents'
 */
upload.url = (options?: RouteQueryOptions) => {
    return upload.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::upload
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:304
 * @route '/patient/documents'
 */
upload.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: upload.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::download
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:335
 * @route '/patient/documents/{id}/download'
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
    url: '/patient/documents/{id}/download',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::download
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:335
 * @route '/patient/documents/{id}/download'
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
 * @see \App\Http\Controllers\Patient\PatientDashboardController::download
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:335
 * @route '/patient/documents/{id}/download'
 */
download.get = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::download
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:335
 * @route '/patient/documents/{id}/download'
 */
download.head = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: download.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::deleteMethod
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:349
 * @route '/patient/documents/{id}'
 */
export const deleteMethod = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(args, options),
    method: 'delete',
});

deleteMethod.definition = {
    methods: ['delete'],
    url: '/patient/documents/{id}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::deleteMethod
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:349
 * @route '/patient/documents/{id}'
 */
deleteMethod.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return deleteMethod.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::deleteMethod
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:349
 * @route '/patient/documents/{id}'
 */
deleteMethod.delete = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(args, options),
    method: 'delete',
});

const documents = {
    upload: Object.assign(upload, upload),
    download: Object.assign(download, download),
    delete: Object.assign(deleteMethod, deleteMethod),
};

export default documents;
