import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\StaffAttendanceController::index
 * @see app/Http/Controllers/Admin/StaffAttendanceController.php:17
 * @route '/admin/staff-attendance'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/staff-attendance',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\StaffAttendanceController::index
 * @see app/Http/Controllers/Admin/StaffAttendanceController.php:17
 * @route '/admin/staff-attendance'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\StaffAttendanceController::index
 * @see app/Http/Controllers/Admin/StaffAttendanceController.php:17
 * @route '/admin/staff-attendance'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\StaffAttendanceController::index
 * @see app/Http/Controllers/Admin/StaffAttendanceController.php:17
 * @route '/admin/staff-attendance'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\StaffAttendanceController::clockIn
 * @see app/Http/Controllers/Admin/StaffAttendanceController.php:56
 * @route '/admin/staff-attendance/clock-in'
 */
export const clockIn = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: clockIn.url(options),
    method: 'post',
});

clockIn.definition = {
    methods: ['post'],
    url: '/admin/staff-attendance/clock-in',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\StaffAttendanceController::clockIn
 * @see app/Http/Controllers/Admin/StaffAttendanceController.php:56
 * @route '/admin/staff-attendance/clock-in'
 */
clockIn.url = (options?: RouteQueryOptions) => {
    return clockIn.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\StaffAttendanceController::clockIn
 * @see app/Http/Controllers/Admin/StaffAttendanceController.php:56
 * @route '/admin/staff-attendance/clock-in'
 */
clockIn.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: clockIn.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\StaffAttendanceController::clockOut
 * @see app/Http/Controllers/Admin/StaffAttendanceController.php:92
 * @route '/admin/staff-attendance/clock-out'
 */
export const clockOut = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: clockOut.url(options),
    method: 'post',
});

clockOut.definition = {
    methods: ['post'],
    url: '/admin/staff-attendance/clock-out',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\StaffAttendanceController::clockOut
 * @see app/Http/Controllers/Admin/StaffAttendanceController.php:92
 * @route '/admin/staff-attendance/clock-out'
 */
clockOut.url = (options?: RouteQueryOptions) => {
    return clockOut.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\StaffAttendanceController::clockOut
 * @see app/Http/Controllers/Admin/StaffAttendanceController.php:92
 * @route '/admin/staff-attendance/clock-out'
 */
clockOut.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: clockOut.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\StaffAttendanceController::markAbsence
 * @see app/Http/Controllers/Admin/StaffAttendanceController.php:138
 * @route '/admin/staff-attendance/mark-absence'
 */
export const markAbsence = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: markAbsence.url(options),
    method: 'post',
});

markAbsence.definition = {
    methods: ['post'],
    url: '/admin/staff-attendance/mark-absence',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\StaffAttendanceController::markAbsence
 * @see app/Http/Controllers/Admin/StaffAttendanceController.php:138
 * @route '/admin/staff-attendance/mark-absence'
 */
markAbsence.url = (options?: RouteQueryOptions) => {
    return markAbsence.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\StaffAttendanceController::markAbsence
 * @see app/Http/Controllers/Admin/StaffAttendanceController.php:138
 * @route '/admin/staff-attendance/mark-absence'
 */
markAbsence.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: markAbsence.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\StaffAttendanceController::update
 * @see app/Http/Controllers/Admin/StaffAttendanceController.php:159
 * @route '/admin/staff-attendance/{attendance}'
 */
export const update = (
    args:
        | { attendance: string | number | { id: string | number } }
        | [attendance: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/admin/staff-attendance/{attendance}',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\StaffAttendanceController::update
 * @see app/Http/Controllers/Admin/StaffAttendanceController.php:159
 * @route '/admin/staff-attendance/{attendance}'
 */
update.url = (
    args:
        | { attendance: string | number | { id: string | number } }
        | [attendance: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { attendance: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { attendance: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            attendance: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        attendance: typeof args.attendance === 'object' ? args.attendance.id : args.attendance,
    };

    return update.definition.url.replace('{attendance}', parsedArgs.attendance.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\StaffAttendanceController::update
 * @see app/Http/Controllers/Admin/StaffAttendanceController.php:159
 * @route '/admin/staff-attendance/{attendance}'
 */
update.put = (
    args:
        | { attendance: string | number | { id: string | number } }
        | [attendance: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\StaffAttendanceController::destroy
 * @see app/Http/Controllers/Admin/StaffAttendanceController.php:178
 * @route '/admin/staff-attendance/{attendance}'
 */
export const destroy = (
    args:
        | { attendance: string | number | { id: string | number } }
        | [attendance: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/staff-attendance/{attendance}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\StaffAttendanceController::destroy
 * @see app/Http/Controllers/Admin/StaffAttendanceController.php:178
 * @route '/admin/staff-attendance/{attendance}'
 */
destroy.url = (
    args:
        | { attendance: string | number | { id: string | number } }
        | [attendance: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { attendance: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { attendance: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            attendance: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        attendance: typeof args.attendance === 'object' ? args.attendance.id : args.attendance,
    };

    return destroy.definition.url.replace('{attendance}', parsedArgs.attendance.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\StaffAttendanceController::destroy
 * @see app/Http/Controllers/Admin/StaffAttendanceController.php:178
 * @route '/admin/staff-attendance/{attendance}'
 */
destroy.delete = (
    args:
        | { attendance: string | number | { id: string | number } }
        | [attendance: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

const staffAttendance = {
    index: Object.assign(index, index),
    clockIn: Object.assign(clockIn, clockIn),
    clockOut: Object.assign(clockOut, clockOut),
    markAbsence: Object.assign(markAbsence, markAbsence),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
};

export default staffAttendance;
