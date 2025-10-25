import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::statistics
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:257
 * @route '/api/mobile/v1/documents/statistics'
 */
export const statistics = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
});

statistics.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/documents/statistics',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::statistics
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:257
 * @route '/api/mobile/v1/documents/statistics'
 */
statistics.url = (options?: RouteQueryOptions) => {
    return statistics.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::statistics
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:257
 * @route '/api/mobile/v1/documents/statistics'
 */
statistics.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::statistics
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:257
 * @route '/api/mobile/v1/documents/statistics'
 */
statistics.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: statistics.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::index
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:64
 * @route '/api/mobile/v1/documents'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/documents',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::index
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:64
 * @route '/api/mobile/v1/documents'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::index
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:64
 * @route '/api/mobile/v1/documents'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::index
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:64
 * @route '/api/mobile/v1/documents'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::show
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:88
 * @route '/api/mobile/v1/documents/{id}'
 */
export const show = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/documents/{id}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::show
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:88
 * @route '/api/mobile/v1/documents/{id}'
 */
show.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return show.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::show
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:88
 * @route '/api/mobile/v1/documents/{id}'
 */
show.get = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::show
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:88
 * @route '/api/mobile/v1/documents/{id}'
 */
show.head = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::download
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:130
 * @route '/api/mobile/v1/documents/{id}/download'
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
    url: '/api/mobile/v1/documents/{id}/download',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::download
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:130
 * @route '/api/mobile/v1/documents/{id}/download'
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
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::download
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:130
 * @route '/api/mobile/v1/documents/{id}/download'
 */
download.get = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::download
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:130
 * @route '/api/mobile/v1/documents/{id}/download'
 */
download.head = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: download.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::prescriptions
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:152
 * @route '/api/mobile/v1/prescriptions'
 */
export const prescriptions = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: prescriptions.url(options),
    method: 'get',
});

prescriptions.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/prescriptions',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::prescriptions
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:152
 * @route '/api/mobile/v1/prescriptions'
 */
prescriptions.url = (options?: RouteQueryOptions) => {
    return prescriptions.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::prescriptions
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:152
 * @route '/api/mobile/v1/prescriptions'
 */
prescriptions.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: prescriptions.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::prescriptions
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:152
 * @route '/api/mobile/v1/prescriptions'
 */
prescriptions.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: prescriptions.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::prescriptionDownload
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:167
 * @route '/api/mobile/v1/prescriptions/{id}/download'
 */
export const prescriptionDownload = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: prescriptionDownload.url(args, options),
    method: 'get',
});

prescriptionDownload.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/prescriptions/{id}/download',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::prescriptionDownload
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:167
 * @route '/api/mobile/v1/prescriptions/{id}/download'
 */
prescriptionDownload.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return prescriptionDownload.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::prescriptionDownload
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:167
 * @route '/api/mobile/v1/prescriptions/{id}/download'
 */
prescriptionDownload.get = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: prescriptionDownload.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::prescriptionDownload
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:167
 * @route '/api/mobile/v1/prescriptions/{id}/download'
 */
prescriptionDownload.head = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: prescriptionDownload.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::certificates
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:187
 * @route '/api/mobile/v1/certificates'
 */
export const certificates = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: certificates.url(options),
    method: 'get',
});

certificates.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/certificates',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::certificates
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:187
 * @route '/api/mobile/v1/certificates'
 */
certificates.url = (options?: RouteQueryOptions) => {
    return certificates.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::certificates
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:187
 * @route '/api/mobile/v1/certificates'
 */
certificates.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: certificates.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::certificates
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:187
 * @route '/api/mobile/v1/certificates'
 */
certificates.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: certificates.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::certificateDownload
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:202
 * @route '/api/mobile/v1/certificates/{id}/download'
 */
export const certificateDownload = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: certificateDownload.url(args, options),
    method: 'get',
});

certificateDownload.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/certificates/{id}/download',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::certificateDownload
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:202
 * @route '/api/mobile/v1/certificates/{id}/download'
 */
certificateDownload.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return certificateDownload.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::certificateDownload
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:202
 * @route '/api/mobile/v1/certificates/{id}/download'
 */
certificateDownload.get = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: certificateDownload.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::certificateDownload
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:202
 * @route '/api/mobile/v1/certificates/{id}/download'
 */
certificateDownload.head = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: certificateDownload.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::invoices
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:222
 * @route '/api/mobile/v1/invoices'
 */
export const invoices = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: invoices.url(options),
    method: 'get',
});

invoices.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/invoices',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::invoices
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:222
 * @route '/api/mobile/v1/invoices'
 */
invoices.url = (options?: RouteQueryOptions) => {
    return invoices.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::invoices
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:222
 * @route '/api/mobile/v1/invoices'
 */
invoices.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: invoices.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::invoices
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:222
 * @route '/api/mobile/v1/invoices'
 */
invoices.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: invoices.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::invoiceDownload
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:237
 * @route '/api/mobile/v1/invoices/{id}/download'
 */
export const invoiceDownload = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: invoiceDownload.url(args, options),
    method: 'get',
});

invoiceDownload.definition = {
    methods: ['get', 'head'],
    url: '/api/mobile/v1/invoices/{id}/download',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::invoiceDownload
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:237
 * @route '/api/mobile/v1/invoices/{id}/download'
 */
invoiceDownload.url = (args: { id: string | number } | [id: string | number] | string | number, options?: RouteQueryOptions) => {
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

    return invoiceDownload.definition.url.replace('{id}', parsedArgs.id.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::invoiceDownload
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:237
 * @route '/api/mobile/v1/invoices/{id}/download'
 */
invoiceDownload.get = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: invoiceDownload.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Mobile\DocumentController::invoiceDownload
 * @see app/Http/Controllers/Api/Mobile/DocumentController.php:237
 * @route '/api/mobile/v1/invoices/{id}/download'
 */
invoiceDownload.head = (
    args: { id: string | number } | [id: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: invoiceDownload.url(args, options),
    method: 'head',
});

const DocumentController = {
    statistics,
    index,
    show,
    download,
    prescriptions,
    prescriptionDownload,
    certificates,
    certificateDownload,
    invoices,
    invoiceDownload,
};

export default DocumentController;
