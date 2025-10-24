import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::index
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:25
 * @route '/admin/medical-certificates'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/medical-certificates',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::index
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:25
 * @route '/admin/medical-certificates'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::index
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:25
 * @route '/admin/medical-certificates'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::index
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:25
 * @route '/admin/medical-certificates'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::create
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:65
 * @route '/admin/medical-certificates/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/admin/medical-certificates/create',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::create
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:65
 * @route '/admin/medical-certificates/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::create
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:65
 * @route '/admin/medical-certificates/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::create
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:65
 * @route '/admin/medical-certificates/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::store
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:76
 * @route '/admin/medical-certificates'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/medical-certificates',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::store
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:76
 * @route '/admin/medical-certificates'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::store
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:76
 * @route '/admin/medical-certificates'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::show
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:127
 * @route '/admin/medical-certificates/{medical_certificate}'
 */
export const show = (
    args: { medical_certificate: string | number } | [medical_certificate: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/admin/medical-certificates/{medical_certificate}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::show
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:127
 * @route '/admin/medical-certificates/{medical_certificate}'
 */
show.url = (
    args: { medical_certificate: string | number } | [medical_certificate: string | number] | string | number,
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { medical_certificate: args };
    }

    if (Array.isArray(args)) {
        args = {
            medical_certificate: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        medical_certificate: args.medical_certificate,
    };

    return show.definition.url.replace('{medical_certificate}', parsedArgs.medical_certificate.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::show
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:127
 * @route '/admin/medical-certificates/{medical_certificate}'
 */
show.get = (
    args: { medical_certificate: string | number } | [medical_certificate: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::show
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:127
 * @route '/admin/medical-certificates/{medical_certificate}'
 */
show.head = (
    args: { medical_certificate: string | number } | [medical_certificate: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::edit
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:143
 * @route '/admin/medical-certificates/{medical_certificate}/edit'
 */
export const edit = (
    args: { medical_certificate: string | number } | [medical_certificate: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

edit.definition = {
    methods: ['get', 'head'],
    url: '/admin/medical-certificates/{medical_certificate}/edit',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::edit
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:143
 * @route '/admin/medical-certificates/{medical_certificate}/edit'
 */
edit.url = (
    args: { medical_certificate: string | number } | [medical_certificate: string | number] | string | number,
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { medical_certificate: args };
    }

    if (Array.isArray(args)) {
        args = {
            medical_certificate: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        medical_certificate: args.medical_certificate,
    };

    return edit.definition.url.replace('{medical_certificate}', parsedArgs.medical_certificate.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::edit
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:143
 * @route '/admin/medical-certificates/{medical_certificate}/edit'
 */
edit.get = (
    args: { medical_certificate: string | number } | [medical_certificate: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::edit
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:143
 * @route '/admin/medical-certificates/{medical_certificate}/edit'
 */
edit.head = (
    args: { medical_certificate: string | number } | [medical_certificate: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::update
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:155
 * @route '/admin/medical-certificates/{medical_certificate}'
 */
export const update = (
    args: { medical_certificate: string | number } | [medical_certificate: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put', 'patch'],
    url: '/admin/medical-certificates/{medical_certificate}',
} satisfies RouteDefinition<['put', 'patch']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::update
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:155
 * @route '/admin/medical-certificates/{medical_certificate}'
 */
update.url = (
    args: { medical_certificate: string | number } | [medical_certificate: string | number] | string | number,
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { medical_certificate: args };
    }

    if (Array.isArray(args)) {
        args = {
            medical_certificate: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        medical_certificate: args.medical_certificate,
    };

    return (
        update.definition.url.replace('{medical_certificate}', parsedArgs.medical_certificate.toString()).replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::update
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:155
 * @route '/admin/medical-certificates/{medical_certificate}'
 */
update.put = (
    args: { medical_certificate: string | number } | [medical_certificate: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::update
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:155
 * @route '/admin/medical-certificates/{medical_certificate}'
 */
update.patch = (
    args: { medical_certificate: string | number } | [medical_certificate: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::destroy
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:199
 * @route '/admin/medical-certificates/{medical_certificate}'
 */
export const destroy = (
    args: { medical_certificate: string | number } | [medical_certificate: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/medical-certificates/{medical_certificate}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::destroy
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:199
 * @route '/admin/medical-certificates/{medical_certificate}'
 */
destroy.url = (
    args: { medical_certificate: string | number } | [medical_certificate: string | number] | string | number,
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { medical_certificate: args };
    }

    if (Array.isArray(args)) {
        args = {
            medical_certificate: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        medical_certificate: args.medical_certificate,
    };

    return (
        destroy.definition.url.replace('{medical_certificate}', parsedArgs.medical_certificate.toString()).replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::destroy
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:199
 * @route '/admin/medical-certificates/{medical_certificate}'
 */
destroy.delete = (
    args: { medical_certificate: string | number } | [medical_certificate: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::download
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:210
 * @route '/admin/medical-certificates/{medicalCertificate}/download'
 */
export const download = (
    args: { medicalCertificate: number | { id: number } } | [medicalCertificate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});

download.definition = {
    methods: ['get', 'head'],
    url: '/admin/medical-certificates/{medicalCertificate}/download',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::download
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:210
 * @route '/admin/medical-certificates/{medicalCertificate}/download'
 */
download.url = (
    args: { medicalCertificate: number | { id: number } } | [medicalCertificate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { medicalCertificate: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { medicalCertificate: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            medicalCertificate: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        medicalCertificate: typeof args.medicalCertificate === 'object' ? args.medicalCertificate.id : args.medicalCertificate,
    };

    return (
        download.definition.url.replace('{medicalCertificate}', parsedArgs.medicalCertificate.toString()).replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::download
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:210
 * @route '/admin/medical-certificates/{medicalCertificate}/download'
 */
download.get = (
    args: { medicalCertificate: number | { id: number } } | [medicalCertificate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::download
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:210
 * @route '/admin/medical-certificates/{medicalCertificate}/download'
 */
download.head = (
    args: { medicalCertificate: number | { id: number } } | [medicalCertificate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: download.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::sendEmployer
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:219
 * @route '/admin/medical-certificates/{medicalCertificate}/send-employer'
 */
export const sendEmployer = (
    args: { medicalCertificate: number | { id: number } } | [medicalCertificate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: sendEmployer.url(args, options),
    method: 'post',
});

sendEmployer.definition = {
    methods: ['post'],
    url: '/admin/medical-certificates/{medicalCertificate}/send-employer',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::sendEmployer
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:219
 * @route '/admin/medical-certificates/{medicalCertificate}/send-employer'
 */
sendEmployer.url = (
    args: { medicalCertificate: number | { id: number } } | [medicalCertificate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { medicalCertificate: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { medicalCertificate: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            medicalCertificate: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        medicalCertificate: typeof args.medicalCertificate === 'object' ? args.medicalCertificate.id : args.medicalCertificate,
    };

    return (
        sendEmployer.definition.url.replace('{medicalCertificate}', parsedArgs.medicalCertificate.toString()).replace(/\/+$/, '') +
        queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::sendEmployer
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:219
 * @route '/admin/medical-certificates/{medicalCertificate}/send-employer'
 */
sendEmployer.post = (
    args: { medicalCertificate: number | { id: number } } | [medicalCertificate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: sendEmployer.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::sendInsurance
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:238
 * @route '/admin/medical-certificates/{medicalCertificate}/send-insurance'
 */
export const sendInsurance = (
    args: { medicalCertificate: number | { id: number } } | [medicalCertificate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: sendInsurance.url(args, options),
    method: 'post',
});

sendInsurance.definition = {
    methods: ['post'],
    url: '/admin/medical-certificates/{medicalCertificate}/send-insurance',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::sendInsurance
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:238
 * @route '/admin/medical-certificates/{medicalCertificate}/send-insurance'
 */
sendInsurance.url = (
    args: { medicalCertificate: number | { id: number } } | [medicalCertificate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { medicalCertificate: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { medicalCertificate: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            medicalCertificate: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        medicalCertificate: typeof args.medicalCertificate === 'object' ? args.medicalCertificate.id : args.medicalCertificate,
    };

    return (
        sendInsurance.definition.url.replace('{medicalCertificate}', parsedArgs.medicalCertificate.toString()).replace(/\/+$/, '') +
        queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::sendInsurance
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:238
 * @route '/admin/medical-certificates/{medicalCertificate}/send-insurance'
 */
sendInsurance.post = (
    args: { medicalCertificate: number | { id: number } } | [medicalCertificate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: sendInsurance.url(args, options),
    method: 'post',
});

const medicalCertificates = {
    index: Object.assign(index, index),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    edit: Object.assign(edit, edit),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
    download: Object.assign(download, download),
    sendEmployer: Object.assign(sendEmployer, sendEmployer),
    sendInsurance: Object.assign(sendInsurance, sendInsurance),
};

export default medicalCertificates;
