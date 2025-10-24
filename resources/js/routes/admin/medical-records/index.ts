import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::index
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:24
 * @route '/admin/medical-records'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/medical-records',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::index
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:24
 * @route '/admin/medical-records'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::index
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:24
 * @route '/admin/medical-records'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::index
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:24
 * @route '/admin/medical-records'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::create
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:59
 * @route '/admin/medical-records/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/admin/medical-records/create',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::create
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:59
 * @route '/admin/medical-records/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::create
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:59
 * @route '/admin/medical-records/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::create
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:59
 * @route '/admin/medical-records/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::store
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:69
 * @route '/admin/medical-records'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/medical-records',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::store
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:69
 * @route '/admin/medical-records'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::store
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:69
 * @route '/admin/medical-records'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::show
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:117
 * @route '/admin/medical-records/{medical_record}'
 */
export const show = (
    args: { medical_record: string | number } | [medical_record: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/admin/medical-records/{medical_record}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::show
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:117
 * @route '/admin/medical-records/{medical_record}'
 */
show.url = (args: { medical_record: string | number } | [medical_record: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { medical_record: args };
    }

    if (Array.isArray(args)) {
        args = {
            medical_record: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        medical_record: args.medical_record,
    };

    return show.definition.url.replace('{medical_record}', parsedArgs.medical_record.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::show
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:117
 * @route '/admin/medical-records/{medical_record}'
 */
show.get = (
    args: { medical_record: string | number } | [medical_record: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::show
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:117
 * @route '/admin/medical-records/{medical_record}'
 */
show.head = (
    args: { medical_record: string | number } | [medical_record: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::edit
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:138
 * @route '/admin/medical-records/{medical_record}/edit'
 */
export const edit = (
    args: { medical_record: string | number } | [medical_record: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

edit.definition = {
    methods: ['get', 'head'],
    url: '/admin/medical-records/{medical_record}/edit',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::edit
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:138
 * @route '/admin/medical-records/{medical_record}/edit'
 */
edit.url = (args: { medical_record: string | number } | [medical_record: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { medical_record: args };
    }

    if (Array.isArray(args)) {
        args = {
            medical_record: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        medical_record: args.medical_record,
    };

    return edit.definition.url.replace('{medical_record}', parsedArgs.medical_record.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::edit
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:138
 * @route '/admin/medical-records/{medical_record}/edit'
 */
edit.get = (
    args: { medical_record: string | number } | [medical_record: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::edit
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:138
 * @route '/admin/medical-records/{medical_record}/edit'
 */
edit.head = (
    args: { medical_record: string | number } | [medical_record: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::update
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:149
 * @route '/admin/medical-records/{medical_record}'
 */
export const update = (
    args: { medical_record: string | number } | [medical_record: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put', 'patch'],
    url: '/admin/medical-records/{medical_record}',
} satisfies RouteDefinition<['put', 'patch']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::update
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:149
 * @route '/admin/medical-records/{medical_record}'
 */
update.url = (args: { medical_record: string | number } | [medical_record: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { medical_record: args };
    }

    if (Array.isArray(args)) {
        args = {
            medical_record: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        medical_record: args.medical_record,
    };

    return update.definition.url.replace('{medical_record}', parsedArgs.medical_record.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::update
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:149
 * @route '/admin/medical-records/{medical_record}'
 */
update.put = (
    args: { medical_record: string | number } | [medical_record: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::update
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:149
 * @route '/admin/medical-records/{medical_record}'
 */
update.patch = (
    args: { medical_record: string | number } | [medical_record: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::destroy
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:196
 * @route '/admin/medical-records/{medical_record}'
 */
export const destroy = (
    args: { medical_record: string | number } | [medical_record: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/medical-records/{medical_record}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::destroy
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:196
 * @route '/admin/medical-records/{medical_record}'
 */
destroy.url = (args: { medical_record: string | number } | [medical_record: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { medical_record: args };
    }

    if (Array.isArray(args)) {
        args = {
            medical_record: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        medical_record: args.medical_record,
    };

    return destroy.definition.url.replace('{medical_record}', parsedArgs.medical_record.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::destroy
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:196
 * @route '/admin/medical-records/{medical_record}'
 */
destroy.delete = (
    args: { medical_record: string | number } | [medical_record: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::download
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:208
 * @route '/admin/medical-records/{medicalRecord}/download'
 */
export const download = (
    args: { medicalRecord: number | { id: number } } | [medicalRecord: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});

download.definition = {
    methods: ['get', 'head'],
    url: '/admin/medical-records/{medicalRecord}/download',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::download
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:208
 * @route '/admin/medical-records/{medicalRecord}/download'
 */
download.url = (
    args: { medicalRecord: number | { id: number } } | [medicalRecord: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { medicalRecord: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { medicalRecord: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            medicalRecord: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        medicalRecord: typeof args.medicalRecord === 'object' ? args.medicalRecord.id : args.medicalRecord,
    };

    return download.definition.url.replace('{medicalRecord}', parsedArgs.medicalRecord.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::download
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:208
 * @route '/admin/medical-records/{medicalRecord}/download'
 */
download.get = (
    args: { medicalRecord: number | { id: number } } | [medicalRecord: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalRecordController::download
 * @see app/Http/Controllers/Admin/MedicalRecordController.php:208
 * @route '/admin/medical-records/{medicalRecord}/download'
 */
download.head = (
    args: { medicalRecord: number | { id: number } } | [medicalRecord: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: download.url(args, options),
    method: 'head',
});

const medicalRecords = {
    index: Object.assign(index, index),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    edit: Object.assign(edit, edit),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
    download: Object.assign(download, download),
};

export default medicalRecords;
