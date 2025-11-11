import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::index
 * @see app/Http/Controllers/Admin/HospitalizationController.php:24
 * @route '/admin/hospitalizations'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/hospitalizations',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::index
 * @see app/Http/Controllers/Admin/HospitalizationController.php:24
 * @route '/admin/hospitalizations'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::index
 * @see app/Http/Controllers/Admin/HospitalizationController.php:24
 * @route '/admin/hospitalizations'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::index
 * @see app/Http/Controllers/Admin/HospitalizationController.php:24
 * @route '/admin/hospitalizations'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::create
 * @see app/Http/Controllers/Admin/HospitalizationController.php:72
 * @route '/admin/hospitalizations/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/admin/hospitalizations/create',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::create
 * @see app/Http/Controllers/Admin/HospitalizationController.php:72
 * @route '/admin/hospitalizations/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::create
 * @see app/Http/Controllers/Admin/HospitalizationController.php:72
 * @route '/admin/hospitalizations/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::create
 * @see app/Http/Controllers/Admin/HospitalizationController.php:72
 * @route '/admin/hospitalizations/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::store
 * @see app/Http/Controllers/Admin/HospitalizationController.php:88
 * @route '/admin/hospitalizations'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/hospitalizations',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::store
 * @see app/Http/Controllers/Admin/HospitalizationController.php:88
 * @route '/admin/hospitalizations'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::store
 * @see app/Http/Controllers/Admin/HospitalizationController.php:88
 * @route '/admin/hospitalizations'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::show
 * @see app/Http/Controllers/Admin/HospitalizationController.php:121
 * @route '/admin/hospitalizations/{hospitalization}'
 */
export const show = (
    args: { hospitalization: number | { id: number } } | [hospitalization: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/admin/hospitalizations/{hospitalization}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::show
 * @see app/Http/Controllers/Admin/HospitalizationController.php:121
 * @route '/admin/hospitalizations/{hospitalization}'
 */
show.url = (
    args: { hospitalization: number | { id: number } } | [hospitalization: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { hospitalization: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { hospitalization: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            hospitalization: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        hospitalization: typeof args.hospitalization === 'object' ? args.hospitalization.id : args.hospitalization,
    };

    return show.definition.url.replace('{hospitalization}', parsedArgs.hospitalization.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::show
 * @see app/Http/Controllers/Admin/HospitalizationController.php:121
 * @route '/admin/hospitalizations/{hospitalization}'
 */
show.get = (
    args: { hospitalization: number | { id: number } } | [hospitalization: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::show
 * @see app/Http/Controllers/Admin/HospitalizationController.php:121
 * @route '/admin/hospitalizations/{hospitalization}'
 */
show.head = (
    args: { hospitalization: number | { id: number } } | [hospitalization: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::edit
 * @see app/Http/Controllers/Admin/HospitalizationController.php:140
 * @route '/admin/hospitalizations/{hospitalization}/edit'
 */
export const edit = (
    args: { hospitalization: number | { id: number } } | [hospitalization: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

edit.definition = {
    methods: ['get', 'head'],
    url: '/admin/hospitalizations/{hospitalization}/edit',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::edit
 * @see app/Http/Controllers/Admin/HospitalizationController.php:140
 * @route '/admin/hospitalizations/{hospitalization}/edit'
 */
edit.url = (
    args: { hospitalization: number | { id: number } } | [hospitalization: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { hospitalization: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { hospitalization: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            hospitalization: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        hospitalization: typeof args.hospitalization === 'object' ? args.hospitalization.id : args.hospitalization,
    };

    return edit.definition.url.replace('{hospitalization}', parsedArgs.hospitalization.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::edit
 * @see app/Http/Controllers/Admin/HospitalizationController.php:140
 * @route '/admin/hospitalizations/{hospitalization}/edit'
 */
edit.get = (
    args: { hospitalization: number | { id: number } } | [hospitalization: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::edit
 * @see app/Http/Controllers/Admin/HospitalizationController.php:140
 * @route '/admin/hospitalizations/{hospitalization}/edit'
 */
edit.head = (
    args: { hospitalization: number | { id: number } } | [hospitalization: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::update
 * @see app/Http/Controllers/Admin/HospitalizationController.php:164
 * @route '/admin/hospitalizations/{hospitalization}'
 */
export const update = (
    args: { hospitalization: number | { id: number } } | [hospitalization: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/admin/hospitalizations/{hospitalization}',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::update
 * @see app/Http/Controllers/Admin/HospitalizationController.php:164
 * @route '/admin/hospitalizations/{hospitalization}'
 */
update.url = (
    args: { hospitalization: number | { id: number } } | [hospitalization: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { hospitalization: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { hospitalization: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            hospitalization: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        hospitalization: typeof args.hospitalization === 'object' ? args.hospitalization.id : args.hospitalization,
    };

    return update.definition.url.replace('{hospitalization}', parsedArgs.hospitalization.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::update
 * @see app/Http/Controllers/Admin/HospitalizationController.php:164
 * @route '/admin/hospitalizations/{hospitalization}'
 */
update.put = (
    args: { hospitalization: number | { id: number } } | [hospitalization: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::destroy
 * @see app/Http/Controllers/Admin/HospitalizationController.php:226
 * @route '/admin/hospitalizations/{hospitalization}'
 */
export const destroy = (
    args: { hospitalization: number | { id: number } } | [hospitalization: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/hospitalizations/{hospitalization}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::destroy
 * @see app/Http/Controllers/Admin/HospitalizationController.php:226
 * @route '/admin/hospitalizations/{hospitalization}'
 */
destroy.url = (
    args: { hospitalization: number | { id: number } } | [hospitalization: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { hospitalization: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { hospitalization: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            hospitalization: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        hospitalization: typeof args.hospitalization === 'object' ? args.hospitalization.id : args.hospitalization,
    };

    return destroy.definition.url.replace('{hospitalization}', parsedArgs.hospitalization.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::destroy
 * @see app/Http/Controllers/Admin/HospitalizationController.php:226
 * @route '/admin/hospitalizations/{hospitalization}'
 */
destroy.delete = (
    args: { hospitalization: number | { id: number } } | [hospitalization: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::discharge
 * @see app/Http/Controllers/Admin/HospitalizationController.php:195
 * @route '/admin/hospitalizations/{hospitalization}/discharge'
 */
export const discharge = (
    args: { hospitalization: number | { id: number } } | [hospitalization: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: discharge.url(args, options),
    method: 'post',
});

discharge.definition = {
    methods: ['post'],
    url: '/admin/hospitalizations/{hospitalization}/discharge',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::discharge
 * @see app/Http/Controllers/Admin/HospitalizationController.php:195
 * @route '/admin/hospitalizations/{hospitalization}/discharge'
 */
discharge.url = (
    args: { hospitalization: number | { id: number } } | [hospitalization: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { hospitalization: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { hospitalization: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            hospitalization: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        hospitalization: typeof args.hospitalization === 'object' ? args.hospitalization.id : args.hospitalization,
    };

    return discharge.definition.url.replace('{hospitalization}', parsedArgs.hospitalization.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::discharge
 * @see app/Http/Controllers/Admin/HospitalizationController.php:195
 * @route '/admin/hospitalizations/{hospitalization}/discharge'
 */
discharge.post = (
    args: { hospitalization: number | { id: number } } | [hospitalization: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: discharge.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::roomsDashboard
 * @see app/Http/Controllers/Admin/HospitalizationController.php:245
 * @route '/admin/hospitalizations/rooms/dashboard'
 */
export const roomsDashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: roomsDashboard.url(options),
    method: 'get',
});

roomsDashboard.definition = {
    methods: ['get', 'head'],
    url: '/admin/hospitalizations/rooms/dashboard',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::roomsDashboard
 * @see app/Http/Controllers/Admin/HospitalizationController.php:245
 * @route '/admin/hospitalizations/rooms/dashboard'
 */
roomsDashboard.url = (options?: RouteQueryOptions) => {
    return roomsDashboard.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::roomsDashboard
 * @see app/Http/Controllers/Admin/HospitalizationController.php:245
 * @route '/admin/hospitalizations/rooms/dashboard'
 */
roomsDashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: roomsDashboard.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::roomsDashboard
 * @see app/Http/Controllers/Admin/HospitalizationController.php:245
 * @route '/admin/hospitalizations/rooms/dashboard'
 */
roomsDashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: roomsDashboard.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::updateRoomStatus
 * @see app/Http/Controllers/Admin/HospitalizationController.php:271
 * @route '/admin/hospitalizations/rooms/{room}/status'
 */
export const updateRoomStatus = (
    args: { room: number | { id: number } } | [room: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateRoomStatus.url(args, options),
    method: 'patch',
});

updateRoomStatus.definition = {
    methods: ['patch'],
    url: '/admin/hospitalizations/rooms/{room}/status',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::updateRoomStatus
 * @see app/Http/Controllers/Admin/HospitalizationController.php:271
 * @route '/admin/hospitalizations/rooms/{room}/status'
 */
updateRoomStatus.url = (
    args: { room: number | { id: number } } | [room: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { room: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { room: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            room: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        room: typeof args.room === 'object' ? args.room.id : args.room,
    };

    return updateRoomStatus.definition.url.replace('{room}', parsedArgs.room.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\HospitalizationController::updateRoomStatus
 * @see app/Http/Controllers/Admin/HospitalizationController.php:271
 * @route '/admin/hospitalizations/rooms/{room}/status'
 */
updateRoomStatus.patch = (
    args: { room: number | { id: number } } | [room: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateRoomStatus.url(args, options),
    method: 'patch',
});

const HospitalizationController = { index, create, store, show, edit, update, destroy, discharge, roomsDashboard, updateRoomStatus };

export default HospitalizationController;
