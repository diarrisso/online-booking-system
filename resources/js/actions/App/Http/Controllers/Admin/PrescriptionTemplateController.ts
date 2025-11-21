import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::index
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:14
 * @route '/admin/prescription-templates'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/prescription-templates',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::index
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:14
 * @route '/admin/prescription-templates'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::index
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:14
 * @route '/admin/prescription-templates'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::index
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:14
 * @route '/admin/prescription-templates'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::create
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:48
 * @route '/admin/prescription-templates/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/admin/prescription-templates/create',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::create
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:48
 * @route '/admin/prescription-templates/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::create
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:48
 * @route '/admin/prescription-templates/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::create
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:48
 * @route '/admin/prescription-templates/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::store
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:55
 * @route '/admin/prescription-templates'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/prescription-templates',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::store
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:55
 * @route '/admin/prescription-templates'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::store
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:55
 * @route '/admin/prescription-templates'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::show
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:93
 * @route '/admin/prescription-templates/{prescription_template}'
 */
export const show = (
    args: { prescription_template: string | number } | [prescription_template: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/admin/prescription-templates/{prescription_template}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::show
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:93
 * @route '/admin/prescription-templates/{prescription_template}'
 */
show.url = (
    args: { prescription_template: string | number } | [prescription_template: string | number] | string | number,
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { prescription_template: args };
    }

    if (Array.isArray(args)) {
        args = {
            prescription_template: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        prescription_template: args.prescription_template,
    };

    return (
        show.definition.url.replace('{prescription_template}', parsedArgs.prescription_template.toString()).replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::show
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:93
 * @route '/admin/prescription-templates/{prescription_template}'
 */
show.get = (
    args: { prescription_template: string | number } | [prescription_template: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::show
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:93
 * @route '/admin/prescription-templates/{prescription_template}'
 */
show.head = (
    args: { prescription_template: string | number } | [prescription_template: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::edit
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:102
 * @route '/admin/prescription-templates/{prescription_template}/edit'
 */
export const edit = (
    args: { prescription_template: string | number } | [prescription_template: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

edit.definition = {
    methods: ['get', 'head'],
    url: '/admin/prescription-templates/{prescription_template}/edit',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::edit
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:102
 * @route '/admin/prescription-templates/{prescription_template}/edit'
 */
edit.url = (
    args: { prescription_template: string | number } | [prescription_template: string | number] | string | number,
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { prescription_template: args };
    }

    if (Array.isArray(args)) {
        args = {
            prescription_template: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        prescription_template: args.prescription_template,
    };

    return (
        edit.definition.url.replace('{prescription_template}', parsedArgs.prescription_template.toString()).replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::edit
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:102
 * @route '/admin/prescription-templates/{prescription_template}/edit'
 */
edit.get = (
    args: { prescription_template: string | number } | [prescription_template: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::edit
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:102
 * @route '/admin/prescription-templates/{prescription_template}/edit'
 */
edit.head = (
    args: { prescription_template: string | number } | [prescription_template: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::update
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:112
 * @route '/admin/prescription-templates/{prescription_template}'
 */
export const update = (
    args: { prescription_template: string | number } | [prescription_template: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put', 'patch'],
    url: '/admin/prescription-templates/{prescription_template}',
} satisfies RouteDefinition<['put', 'patch']>;

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::update
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:112
 * @route '/admin/prescription-templates/{prescription_template}'
 */
update.url = (
    args: { prescription_template: string | number } | [prescription_template: string | number] | string | number,
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { prescription_template: args };
    }

    if (Array.isArray(args)) {
        args = {
            prescription_template: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        prescription_template: args.prescription_template,
    };

    return (
        update.definition.url.replace('{prescription_template}', parsedArgs.prescription_template.toString()).replace(/\/+$/, '') +
        queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::update
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:112
 * @route '/admin/prescription-templates/{prescription_template}'
 */
update.put = (
    args: { prescription_template: string | number } | [prescription_template: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::update
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:112
 * @route '/admin/prescription-templates/{prescription_template}'
 */
update.patch = (
    args: { prescription_template: string | number } | [prescription_template: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::destroy
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:149
 * @route '/admin/prescription-templates/{prescription_template}'
 */
export const destroy = (
    args: { prescription_template: string | number } | [prescription_template: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/prescription-templates/{prescription_template}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::destroy
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:149
 * @route '/admin/prescription-templates/{prescription_template}'
 */
destroy.url = (
    args: { prescription_template: string | number } | [prescription_template: string | number] | string | number,
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { prescription_template: args };
    }

    if (Array.isArray(args)) {
        args = {
            prescription_template: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        prescription_template: args.prescription_template,
    };

    return (
        destroy.definition.url.replace('{prescription_template}', parsedArgs.prescription_template.toString()).replace(/\/+$/, '') +
        queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::destroy
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:149
 * @route '/admin/prescription-templates/{prescription_template}'
 */
destroy.delete = (
    args: { prescription_template: string | number } | [prescription_template: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::getForDoctor
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:163
 * @route '/admin/doctors/{doctor}/templates'
 */
export const getForDoctor = (
    args: { doctor: number | { id: number } } | [doctor: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: getForDoctor.url(args, options),
    method: 'get',
});

getForDoctor.definition = {
    methods: ['get', 'head'],
    url: '/admin/doctors/{doctor}/templates',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::getForDoctor
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:163
 * @route '/admin/doctors/{doctor}/templates'
 */
getForDoctor.url = (
    args: { doctor: number | { id: number } } | [doctor: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { doctor: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { doctor: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            doctor: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        doctor: typeof args.doctor === 'object' ? args.doctor.id : args.doctor,
    };

    return getForDoctor.definition.url.replace('{doctor}', parsedArgs.doctor.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::getForDoctor
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:163
 * @route '/admin/doctors/{doctor}/templates'
 */
getForDoctor.get = (
    args: { doctor: number | { id: number } } | [doctor: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: getForDoctor.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::getForDoctor
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:163
 * @route '/admin/doctors/{doctor}/templates'
 */
getForDoctor.head = (
    args: { doctor: number | { id: number } } | [doctor: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: getForDoctor.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::use
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:175
 * @route '/admin/prescription-templates/{prescriptionTemplate}/use'
 */
export const use = (
    args: { prescriptionTemplate: number | { id: number } } | [prescriptionTemplate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: use.url(args, options),
    method: 'post',
});

use.definition = {
    methods: ['post'],
    url: '/admin/prescription-templates/{prescriptionTemplate}/use',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::use
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:175
 * @route '/admin/prescription-templates/{prescriptionTemplate}/use'
 */
use.url = (
    args: { prescriptionTemplate: number | { id: number } } | [prescriptionTemplate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { prescriptionTemplate: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { prescriptionTemplate: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            prescriptionTemplate: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        prescriptionTemplate: typeof args.prescriptionTemplate === 'object' ? args.prescriptionTemplate.id : args.prescriptionTemplate,
    };

    return (
        use.definition.url.replace('{prescriptionTemplate}', parsedArgs.prescriptionTemplate.toString()).replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\PrescriptionTemplateController::use
 * @see app/Http/Controllers/Admin/PrescriptionTemplateController.php:175
 * @route '/admin/prescription-templates/{prescriptionTemplate}/use'
 */
use.post = (
    args: { prescriptionTemplate: number | { id: number } } | [prescriptionTemplate: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: use.url(args, options),
    method: 'post',
});

const PrescriptionTemplateController = { index, create, store, show, edit, update, destroy, getForDoctor, use };

export default PrescriptionTemplateController;
