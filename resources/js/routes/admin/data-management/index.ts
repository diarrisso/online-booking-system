import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::index
 * @see app/Http/Controllers/Admin/DataExportImportController.php:22
 * @route '/admin/data-management'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/data-management',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::index
 * @see app/Http/Controllers/Admin/DataExportImportController.php:22
 * @route '/admin/data-management'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::index
 * @see app/Http/Controllers/Admin/DataExportImportController.php:22
 * @route '/admin/data-management'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::index
 * @see app/Http/Controllers/Admin/DataExportImportController.php:22
 * @route '/admin/data-management'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::exportMethod
 * @see app/Http/Controllers/Admin/DataExportImportController.php:77
 * @route '/admin/data-management/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: exportMethod.url(options),
    method: 'post',
});

exportMethod.definition = {
    methods: ['post'],
    url: '/admin/data-management/export',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::exportMethod
 * @see app/Http/Controllers/Admin/DataExportImportController.php:77
 * @route '/admin/data-management/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::exportMethod
 * @see app/Http/Controllers/Admin/DataExportImportController.php:77
 * @route '/admin/data-management/export'
 */
exportMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: exportMethod.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::importMethod
 * @see app/Http/Controllers/Admin/DataExportImportController.php:124
 * @route '/admin/data-management/import'
 */
export const importMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
});

importMethod.definition = {
    methods: ['post'],
    url: '/admin/data-management/import',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::importMethod
 * @see app/Http/Controllers/Admin/DataExportImportController.php:124
 * @route '/admin/data-management/import'
 */
importMethod.url = (options?: RouteQueryOptions) => {
    return importMethod.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::importMethod
 * @see app/Http/Controllers/Admin/DataExportImportController.php:124
 * @route '/admin/data-management/import'
 */
importMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::availableModels
 * @see app/Http/Controllers/Admin/DataExportImportController.php:228
 * @route '/admin/data-management/available-models'
 */
export const availableModels = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: availableModels.url(options),
    method: 'get',
});

availableModels.definition = {
    methods: ['get', 'head'],
    url: '/admin/data-management/available-models',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::availableModels
 * @see app/Http/Controllers/Admin/DataExportImportController.php:228
 * @route '/admin/data-management/available-models'
 */
availableModels.url = (options?: RouteQueryOptions) => {
    return availableModels.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::availableModels
 * @see app/Http/Controllers/Admin/DataExportImportController.php:228
 * @route '/admin/data-management/available-models'
 */
availableModels.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: availableModels.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::availableModels
 * @see app/Http/Controllers/Admin/DataExportImportController.php:228
 * @route '/admin/data-management/available-models'
 */
availableModels.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: availableModels.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::downloadTemplate
 * @see app/Http/Controllers/Admin/DataExportImportController.php:196
 * @route '/admin/data-management/download-template'
 */
export const downloadTemplate = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: downloadTemplate.url(options),
    method: 'get',
});

downloadTemplate.definition = {
    methods: ['get', 'head'],
    url: '/admin/data-management/download-template',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::downloadTemplate
 * @see app/Http/Controllers/Admin/DataExportImportController.php:196
 * @route '/admin/data-management/download-template'
 */
downloadTemplate.url = (options?: RouteQueryOptions) => {
    return downloadTemplate.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::downloadTemplate
 * @see app/Http/Controllers/Admin/DataExportImportController.php:196
 * @route '/admin/data-management/download-template'
 */
downloadTemplate.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: downloadTemplate.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::downloadTemplate
 * @see app/Http/Controllers/Admin/DataExportImportController.php:196
 * @route '/admin/data-management/download-template'
 */
downloadTemplate.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: downloadTemplate.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::exportAll
 * @see app/Http/Controllers/Admin/DataExportImportController.php:30
 * @route '/admin/data-management/export-all'
 */
export const exportAll = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportAll.url(options),
    method: 'get',
});

exportAll.definition = {
    methods: ['get', 'head'],
    url: '/admin/data-management/export-all',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::exportAll
 * @see app/Http/Controllers/Admin/DataExportImportController.php:30
 * @route '/admin/data-management/export-all'
 */
exportAll.url = (options?: RouteQueryOptions) => {
    return exportAll.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::exportAll
 * @see app/Http/Controllers/Admin/DataExportImportController.php:30
 * @route '/admin/data-management/export-all'
 */
exportAll.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportAll.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::exportAll
 * @see app/Http/Controllers/Admin/DataExportImportController.php:30
 * @route '/admin/data-management/export-all'
 */
exportAll.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportAll.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::importAll
 * @see app/Http/Controllers/Admin/DataExportImportController.php:43
 * @route '/admin/data-management/import-all'
 */
export const importAll = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importAll.url(options),
    method: 'post',
});

importAll.definition = {
    methods: ['post'],
    url: '/admin/data-management/import-all',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::importAll
 * @see app/Http/Controllers/Admin/DataExportImportController.php:43
 * @route '/admin/data-management/import-all'
 */
importAll.url = (options?: RouteQueryOptions) => {
    return importAll.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DataExportImportController::importAll
 * @see app/Http/Controllers/Admin/DataExportImportController.php:43
 * @route '/admin/data-management/import-all'
 */
importAll.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importAll.url(options),
    method: 'post',
});

const dataManagement = {
    index: Object.assign(index, index),
    export: Object.assign(exportMethod, exportMethod),
    import: Object.assign(importMethod, importMethod),
    availableModels: Object.assign(availableModels, availableModels),
    downloadTemplate: Object.assign(downloadTemplate, downloadTemplate),
    exportAll: Object.assign(exportAll, exportAll),
    importAll: Object.assign(importAll, importAll),
};

export default dataManagement;
