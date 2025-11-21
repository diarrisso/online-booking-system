import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\InsuranceController::getAppointmentTypesByInsurance
 * @see app/Http/Controllers/Api/Auth/Appointment/InsuranceController.php:12
 * @route '/insurances/{insurance}/appointment-types'
 */
export const getAppointmentTypesByInsurance = (
    args: { insurance: number | { id: number } } | [insurance: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: getAppointmentTypesByInsurance.url(args, options),
    method: 'get',
});

getAppointmentTypesByInsurance.definition = {
    methods: ['get', 'head'],
    url: '/insurances/{insurance}/appointment-types',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\InsuranceController::getAppointmentTypesByInsurance
 * @see app/Http/Controllers/Api/Auth/Appointment/InsuranceController.php:12
 * @route '/insurances/{insurance}/appointment-types'
 */
getAppointmentTypesByInsurance.url = (
    args: { insurance: number | { id: number } } | [insurance: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { insurance: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { insurance: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            insurance: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        insurance: typeof args.insurance === 'object' ? args.insurance.id : args.insurance,
    };

    return (
        getAppointmentTypesByInsurance.definition.url.replace('{insurance}', parsedArgs.insurance.toString()).replace(/\/+$/, '') +
        queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\InsuranceController::getAppointmentTypesByInsurance
 * @see app/Http/Controllers/Api/Auth/Appointment/InsuranceController.php:12
 * @route '/insurances/{insurance}/appointment-types'
 */
getAppointmentTypesByInsurance.get = (
    args: { insurance: number | { id: number } } | [insurance: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: getAppointmentTypesByInsurance.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\InsuranceController::getAppointmentTypesByInsurance
 * @see app/Http/Controllers/Api/Auth/Appointment/InsuranceController.php:12
 * @route '/insurances/{insurance}/appointment-types'
 */
getAppointmentTypesByInsurance.head = (
    args: { insurance: number | { id: number } } | [insurance: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: getAppointmentTypesByInsurance.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\InsuranceController::getCoveredAppointmentTypes
 * @see app/Http/Controllers/Api/Auth/Appointment/InsuranceController.php:20
 * @route '/insurances/{insurance}/covered-appointment-types'
 */
export const getCoveredAppointmentTypes = (
    args: { insurance: number | { id: number } } | [insurance: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: getCoveredAppointmentTypes.url(args, options),
    method: 'get',
});

getCoveredAppointmentTypes.definition = {
    methods: ['get', 'head'],
    url: '/insurances/{insurance}/covered-appointment-types',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\InsuranceController::getCoveredAppointmentTypes
 * @see app/Http/Controllers/Api/Auth/Appointment/InsuranceController.php:20
 * @route '/insurances/{insurance}/covered-appointment-types'
 */
getCoveredAppointmentTypes.url = (
    args: { insurance: number | { id: number } } | [insurance: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { insurance: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { insurance: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            insurance: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        insurance: typeof args.insurance === 'object' ? args.insurance.id : args.insurance,
    };

    return (
        getCoveredAppointmentTypes.definition.url.replace('{insurance}', parsedArgs.insurance.toString()).replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\InsuranceController::getCoveredAppointmentTypes
 * @see app/Http/Controllers/Api/Auth/Appointment/InsuranceController.php:20
 * @route '/insurances/{insurance}/covered-appointment-types'
 */
getCoveredAppointmentTypes.get = (
    args: { insurance: number | { id: number } } | [insurance: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: getCoveredAppointmentTypes.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\Auth\Appointment\InsuranceController::getCoveredAppointmentTypes
 * @see app/Http/Controllers/Api/Auth/Appointment/InsuranceController.php:20
 * @route '/insurances/{insurance}/covered-appointment-types'
 */
getCoveredAppointmentTypes.head = (
    args: { insurance: number | { id: number } } | [insurance: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: getCoveredAppointmentTypes.url(args, options),
    method: 'head',
});

const InsuranceController = { getAppointmentTypesByInsurance, getCoveredAppointmentTypes };

export default InsuranceController;
