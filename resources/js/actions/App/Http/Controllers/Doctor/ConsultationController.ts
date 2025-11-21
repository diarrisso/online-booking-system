import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::start
 * @see app/Http/Controllers/Doctor/ConsultationController.php:20
 * @route '/doctor/consultations/{appointment}/start'
 */
export const start = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: start.url(args, options),
    method: 'get',
});

start.definition = {
    methods: ['get', 'head'],
    url: '/doctor/consultations/{appointment}/start',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::start
 * @see app/Http/Controllers/Doctor/ConsultationController.php:20
 * @route '/doctor/consultations/{appointment}/start'
 */
start.url = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { appointment: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { appointment: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            appointment: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        appointment: typeof args.appointment === 'object' ? args.appointment.id : args.appointment,
    };

    return start.definition.url.replace('{appointment}', parsedArgs.appointment.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::start
 * @see app/Http/Controllers/Doctor/ConsultationController.php:20
 * @route '/doctor/consultations/{appointment}/start'
 */
start.get = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: start.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::start
 * @see app/Http/Controllers/Doctor/ConsultationController.php:20
 * @route '/doctor/consultations/{appointment}/start'
 */
start.head = (
    args: { appointment: number | { id: number } } | [appointment: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: start.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::update
 * @see app/Http/Controllers/Doctor/ConsultationController.php:93
 * @route '/doctor/consultations/{consultation}'
 */
export const update = (
    args: { consultation: number | { id: number } } | [consultation: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

update.definition = {
    methods: ['patch'],
    url: '/doctor/consultations/{consultation}',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::update
 * @see app/Http/Controllers/Doctor/ConsultationController.php:93
 * @route '/doctor/consultations/{consultation}'
 */
update.url = (
    args: { consultation: number | { id: number } } | [consultation: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { consultation: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { consultation: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            consultation: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        consultation: typeof args.consultation === 'object' ? args.consultation.id : args.consultation,
    };

    return update.definition.url.replace('{consultation}', parsedArgs.consultation.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::update
 * @see app/Http/Controllers/Doctor/ConsultationController.php:93
 * @route '/doctor/consultations/{consultation}'
 */
update.patch = (
    args: { consultation: number | { id: number } } | [consultation: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::complete
 * @see app/Http/Controllers/Doctor/ConsultationController.php:126
 * @route '/doctor/consultations/{consultation}/complete'
 */
export const complete = (
    args: { consultation: number | { id: number } } | [consultation: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: complete.url(args, options),
    method: 'post',
});

complete.definition = {
    methods: ['post'],
    url: '/doctor/consultations/{consultation}/complete',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::complete
 * @see app/Http/Controllers/Doctor/ConsultationController.php:126
 * @route '/doctor/consultations/{consultation}/complete'
 */
complete.url = (
    args: { consultation: number | { id: number } } | [consultation: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { consultation: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { consultation: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            consultation: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        consultation: typeof args.consultation === 'object' ? args.consultation.id : args.consultation,
    };

    return complete.definition.url.replace('{consultation}', parsedArgs.consultation.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::complete
 * @see app/Http/Controllers/Doctor/ConsultationController.php:126
 * @route '/doctor/consultations/{consultation}/complete'
 */
complete.post = (
    args: { consultation: number | { id: number } } | [consultation: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: complete.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::sendMessage
 * @see app/Http/Controllers/Doctor/ConsultationController.php:169
 * @route '/doctor/consultations/{consultation}/message'
 */
export const sendMessage = (
    args: { consultation: number | { id: number } } | [consultation: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: sendMessage.url(args, options),
    method: 'post',
});

sendMessage.definition = {
    methods: ['post'],
    url: '/doctor/consultations/{consultation}/message',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::sendMessage
 * @see app/Http/Controllers/Doctor/ConsultationController.php:169
 * @route '/doctor/consultations/{consultation}/message'
 */
sendMessage.url = (
    args: { consultation: number | { id: number } } | [consultation: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { consultation: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { consultation: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            consultation: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        consultation: typeof args.consultation === 'object' ? args.consultation.id : args.consultation,
    };

    return sendMessage.definition.url.replace('{consultation}', parsedArgs.consultation.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::sendMessage
 * @see app/Http/Controllers/Doctor/ConsultationController.php:169
 * @route '/doctor/consultations/{consultation}/message'
 */
sendMessage.post = (
    args: { consultation: number | { id: number } } | [consultation: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: sendMessage.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::history
 * @see app/Http/Controllers/Doctor/ConsultationController.php:210
 * @route '/doctor/patients/{patient}/consultations'
 */
export const history = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: history.url(args, options),
    method: 'get',
});

history.definition = {
    methods: ['get', 'head'],
    url: '/doctor/patients/{patient}/consultations',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::history
 * @see app/Http/Controllers/Doctor/ConsultationController.php:210
 * @route '/doctor/patients/{patient}/consultations'
 */
history.url = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { patient: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { patient: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            patient: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        patient: typeof args.patient === 'object' ? args.patient.id : args.patient,
    };

    return history.definition.url.replace('{patient}', parsedArgs.patient.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::history
 * @see app/Http/Controllers/Doctor/ConsultationController.php:210
 * @route '/doctor/patients/{patient}/consultations'
 */
history.get = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: history.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Doctor\ConsultationController::history
 * @see app/Http/Controllers/Doctor/ConsultationController.php:210
 * @route '/doctor/patients/{patient}/consultations'
 */
history.head = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: history.url(args, options),
    method: 'head',
});

const ConsultationController = { start, update, complete, sendMessage, history };

export default ConsultationController;
