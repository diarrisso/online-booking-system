import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::verify
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:256
 * @route '/api/certificates/verify'
 */
export const verify = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: verify.url(options),
    method: 'get',
});

verify.definition = {
    methods: ['get', 'post', 'head'],
    url: '/api/certificates/verify',
} satisfies RouteDefinition<['get', 'post', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::verify
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:256
 * @route '/api/certificates/verify'
 */
verify.url = (options?: RouteQueryOptions) => {
    return verify.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::verify
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:256
 * @route '/api/certificates/verify'
 */
verify.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: verify.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::verify
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:256
 * @route '/api/certificates/verify'
 */
verify.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verify.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::verify
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:256
 * @route '/api/certificates/verify'
 */
verify.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: verify.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::index
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:29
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
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:29
 * @route '/admin/medical-certificates'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::index
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:29
 * @route '/admin/medical-certificates'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::index
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:29
 * @route '/admin/medical-certificates'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::create
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:59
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
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:59
 * @route '/admin/medical-certificates/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::create
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:59
 * @route '/admin/medical-certificates/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::create
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:59
 * @route '/admin/medical-certificates/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::store
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:70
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
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:70
 * @route '/admin/medical-certificates'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::store
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:70
 * @route '/admin/medical-certificates'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::show
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:122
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
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:122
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
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:122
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
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:122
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
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:138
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
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:138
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
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:138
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
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:138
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
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:150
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
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:150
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
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:150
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
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:150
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
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:195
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
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:195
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
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:195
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
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::downloadPdf
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:207
 * @route '/admin/medical-certificates/{medicalCertificate}/download'
 */
export const downloadPdf = (
    args: { medicalCertificate: number | { id: number } } | [medicalCertificate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: downloadPdf.url(args, options),
    method: 'get',
});

downloadPdf.definition = {
    methods: ['get', 'head'],
    url: '/admin/medical-certificates/{medicalCertificate}/download',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::downloadPdf
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:207
 * @route '/admin/medical-certificates/{medicalCertificate}/download'
 */
downloadPdf.url = (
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
        downloadPdf.definition.url.replace('{medicalCertificate}', parsedArgs.medicalCertificate.toString()).replace(/\/+$/, '') +
        queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::downloadPdf
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:207
 * @route '/admin/medical-certificates/{medicalCertificate}/download'
 */
downloadPdf.get = (
    args: { medicalCertificate: number | { id: number } } | [medicalCertificate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: downloadPdf.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::downloadPdf
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:207
 * @route '/admin/medical-certificates/{medicalCertificate}/download'
 */
downloadPdf.head = (
    args: { medicalCertificate: number | { id: number } } | [medicalCertificate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: downloadPdf.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::sendToEmployer
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:216
 * @route '/admin/medical-certificates/{medicalCertificate}/send-employer'
 */
export const sendToEmployer = (
    args: { medicalCertificate: number | { id: number } } | [medicalCertificate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: sendToEmployer.url(args, options),
    method: 'post',
});

sendToEmployer.definition = {
    methods: ['post'],
    url: '/admin/medical-certificates/{medicalCertificate}/send-employer',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::sendToEmployer
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:216
 * @route '/admin/medical-certificates/{medicalCertificate}/send-employer'
 */
sendToEmployer.url = (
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
        sendToEmployer.definition.url.replace('{medicalCertificate}', parsedArgs.medicalCertificate.toString()).replace(/\/+$/, '') +
        queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::sendToEmployer
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:216
 * @route '/admin/medical-certificates/{medicalCertificate}/send-employer'
 */
sendToEmployer.post = (
    args: { medicalCertificate: number | { id: number } } | [medicalCertificate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: sendToEmployer.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::sendToInsurance
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:236
 * @route '/admin/medical-certificates/{medicalCertificate}/send-insurance'
 */
export const sendToInsurance = (
    args: { medicalCertificate: number | { id: number } } | [medicalCertificate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: sendToInsurance.url(args, options),
    method: 'post',
});

sendToInsurance.definition = {
    methods: ['post'],
    url: '/admin/medical-certificates/{medicalCertificate}/send-insurance',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::sendToInsurance
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:236
 * @route '/admin/medical-certificates/{medicalCertificate}/send-insurance'
 */
sendToInsurance.url = (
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
        sendToInsurance.definition.url.replace('{medicalCertificate}', parsedArgs.medicalCertificate.toString()).replace(/\/+$/, '') +
        queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::sendToInsurance
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:236
 * @route '/admin/medical-certificates/{medicalCertificate}/send-insurance'
 */
sendToInsurance.post = (
    args: { medicalCertificate: number | { id: number } } | [medicalCertificate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: sendToInsurance.url(args, options),
    method: 'post',
});

const MedicalCertificateController = { verify, index, create, store, show, edit, update, destroy, downloadPdf, sendToEmployer, sendToInsurance };

export default MedicalCertificateController;
