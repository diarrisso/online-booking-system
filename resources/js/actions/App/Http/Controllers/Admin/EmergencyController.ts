import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\EmergencyController::index
 * @see app/Http/Controllers/Admin/EmergencyController.php:24
 * @route '/admin/emergency'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/emergency',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::index
 * @see app/Http/Controllers/Admin/EmergencyController.php:24
 * @route '/admin/emergency'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::index
 * @see app/Http/Controllers/Admin/EmergencyController.php:24
 * @route '/admin/emergency'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::index
 * @see app/Http/Controllers/Admin/EmergencyController.php:24
 * @route '/admin/emergency'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::store
 * @see app/Http/Controllers/Admin/EmergencyController.php:52
 * @route '/admin/emergency'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/emergency',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::store
 * @see app/Http/Controllers/Admin/EmergencyController.php:52
 * @route '/admin/emergency'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::store
 * @see app/Http/Controllers/Admin/EmergencyController.php:52
 * @route '/admin/emergency'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::update
 * @see app/Http/Controllers/Admin/EmergencyController.php:75
 * @route '/admin/emergency/{emergencyRoom}'
 */
export const update = (
    args: { emergencyRoom: number | { id: number } } | [emergencyRoom: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/admin/emergency/{emergencyRoom}',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::update
 * @see app/Http/Controllers/Admin/EmergencyController.php:75
 * @route '/admin/emergency/{emergencyRoom}'
 */
update.url = (
    args: { emergencyRoom: number | { id: number } } | [emergencyRoom: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { emergencyRoom: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { emergencyRoom: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            emergencyRoom: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        emergencyRoom: typeof args.emergencyRoom === 'object' ? args.emergencyRoom.id : args.emergencyRoom,
    };

    return update.definition.url.replace('{emergencyRoom}', parsedArgs.emergencyRoom.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::update
 * @see app/Http/Controllers/Admin/EmergencyController.php:75
 * @route '/admin/emergency/{emergencyRoom}'
 */
update.put = (
    args: { emergencyRoom: number | { id: number } } | [emergencyRoom: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::triageBoard
 * @see app/Http/Controllers/Admin/EmergencyController.php:95
 * @route '/admin/emergency/triage'
 */
export const triageBoard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: triageBoard.url(options),
    method: 'get',
});

triageBoard.definition = {
    methods: ['get', 'head'],
    url: '/admin/emergency/triage',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::triageBoard
 * @see app/Http/Controllers/Admin/EmergencyController.php:95
 * @route '/admin/emergency/triage'
 */
triageBoard.url = (options?: RouteQueryOptions) => {
    return triageBoard.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::triageBoard
 * @see app/Http/Controllers/Admin/EmergencyController.php:95
 * @route '/admin/emergency/triage'
 */
triageBoard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: triageBoard.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::triageBoard
 * @see app/Http/Controllers/Admin/EmergencyController.php:95
 * @route '/admin/emergency/triage'
 */
triageBoard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: triageBoard.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::storeAdmission
 * @see app/Http/Controllers/Admin/EmergencyController.php:155
 * @route '/admin/emergency/admissions'
 */
export const storeAdmission = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeAdmission.url(options),
    method: 'post',
});

storeAdmission.definition = {
    methods: ['post'],
    url: '/admin/emergency/admissions',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::storeAdmission
 * @see app/Http/Controllers/Admin/EmergencyController.php:155
 * @route '/admin/emergency/admissions'
 */
storeAdmission.url = (options?: RouteQueryOptions) => {
    return storeAdmission.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::storeAdmission
 * @see app/Http/Controllers/Admin/EmergencyController.php:155
 * @route '/admin/emergency/admissions'
 */
storeAdmission.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeAdmission.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::showAdmission
 * @see app/Http/Controllers/Admin/EmergencyController.php:266
 * @route '/admin/emergency/admissions/{admission}'
 */
export const showAdmission = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: showAdmission.url(args, options),
    method: 'get',
});

showAdmission.definition = {
    methods: ['get', 'head'],
    url: '/admin/emergency/admissions/{admission}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::showAdmission
 * @see app/Http/Controllers/Admin/EmergencyController.php:266
 * @route '/admin/emergency/admissions/{admission}'
 */
showAdmission.url = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { admission: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { admission: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            admission: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        admission: typeof args.admission === 'object' ? args.admission.id : args.admission,
    };

    return showAdmission.definition.url.replace('{admission}', parsedArgs.admission.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::showAdmission
 * @see app/Http/Controllers/Admin/EmergencyController.php:266
 * @route '/admin/emergency/admissions/{admission}'
 */
showAdmission.get = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: showAdmission.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::showAdmission
 * @see app/Http/Controllers/Admin/EmergencyController.php:266
 * @route '/admin/emergency/admissions/{admission}'
 */
showAdmission.head = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: showAdmission.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::updateTriage
 * @see app/Http/Controllers/Admin/EmergencyController.php:191
 * @route '/admin/emergency/admissions/{admission}/triage'
 */
export const updateTriage = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateTriage.url(args, options),
    method: 'patch',
});

updateTriage.definition = {
    methods: ['patch'],
    url: '/admin/emergency/admissions/{admission}/triage',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::updateTriage
 * @see app/Http/Controllers/Admin/EmergencyController.php:191
 * @route '/admin/emergency/admissions/{admission}/triage'
 */
updateTriage.url = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { admission: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { admission: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            admission: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        admission: typeof args.admission === 'object' ? args.admission.id : args.admission,
    };

    return updateTriage.definition.url.replace('{admission}', parsedArgs.admission.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::updateTriage
 * @see app/Http/Controllers/Admin/EmergencyController.php:191
 * @route '/admin/emergency/admissions/{admission}/triage'
 */
updateTriage.patch = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateTriage.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::assignTreatment
 * @see app/Http/Controllers/Admin/EmergencyController.php:206
 * @route '/admin/emergency/admissions/{admission}/assign'
 */
export const assignTreatment = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: assignTreatment.url(args, options),
    method: 'post',
});

assignTreatment.definition = {
    methods: ['post'],
    url: '/admin/emergency/admissions/{admission}/assign',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::assignTreatment
 * @see app/Http/Controllers/Admin/EmergencyController.php:206
 * @route '/admin/emergency/admissions/{admission}/assign'
 */
assignTreatment.url = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { admission: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { admission: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            admission: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        admission: typeof args.admission === 'object' ? args.admission.id : args.admission,
    };

    return assignTreatment.definition.url.replace('{admission}', parsedArgs.admission.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::assignTreatment
 * @see app/Http/Controllers/Admin/EmergencyController.php:206
 * @route '/admin/emergency/admissions/{admission}/assign'
 */
assignTreatment.post = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: assignTreatment.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::completeAdmission
 * @see app/Http/Controllers/Admin/EmergencyController.php:232
 * @route '/admin/emergency/admissions/{admission}/complete'
 */
export const completeAdmission = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: completeAdmission.url(args, options),
    method: 'post',
});

completeAdmission.definition = {
    methods: ['post'],
    url: '/admin/emergency/admissions/{admission}/complete',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::completeAdmission
 * @see app/Http/Controllers/Admin/EmergencyController.php:232
 * @route '/admin/emergency/admissions/{admission}/complete'
 */
completeAdmission.url = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { admission: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { admission: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            admission: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        admission: typeof args.admission === 'object' ? args.admission.id : args.admission,
    };

    return completeAdmission.definition.url.replace('{admission}', parsedArgs.admission.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\EmergencyController::completeAdmission
 * @see app/Http/Controllers/Admin/EmergencyController.php:232
 * @route '/admin/emergency/admissions/{admission}/complete'
 */
completeAdmission.post = (
    args: { admission: number | { id: number } } | [admission: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: completeAdmission.url(args, options),
    method: 'post',
});

const EmergencyController = { index, store, update, triageBoard, storeAdmission, showAdmission, updateTriage, assignTreatment, completeAdmission };

export default EmergencyController;
