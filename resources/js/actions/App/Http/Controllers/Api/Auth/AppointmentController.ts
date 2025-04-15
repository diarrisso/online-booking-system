import { queryParams, type QueryParams } from './../../../../../../wayfinder'

/**
 * @see \App\Http\Controllers\Api\Auth\AppointmentController::index
 * @see app/Http/Controllers/Api/Auth/AppointmentController.php:15
 * @route /appointments
 */
export const index = (options?: { query?: QueryParams, mergeQuery?: QueryParams }): {
    url: string,
    method: 'get',
} => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ['get','head'],
    url: '\/appointments',
}

/**
 * @see \App\Http\Controllers\Api\Auth\AppointmentController::index
 * @see app/Http/Controllers/Api/Auth/AppointmentController.php:15
 * @route /appointments
 */
index.url = (options?: { query?: QueryParams, mergeQuery?: QueryParams }) => {
    return index.definition.url + queryParams(options)
}

/**
 * @see \App\Http\Controllers\Api\Auth\AppointmentController::index
 * @see app/Http/Controllers/Api/Auth/AppointmentController.php:15
 * @route /appointments
 */
index.get = (options?: { query?: QueryParams, mergeQuery?: QueryParams }): {
    url: string,
    method: 'get',
} => ({
    url: index.url(options),
    method: 'get',
})

/**
 * @see \App\Http\Controllers\Api\Auth\AppointmentController::index
 * @see app/Http/Controllers/Api/Auth/AppointmentController.php:15
 * @route /appointments
 */
index.head = (options?: { query?: QueryParams, mergeQuery?: QueryParams }): {
    url: string,
    method: 'head',
} => ({
    url: index.url(options),
    method: 'head',
})

/**
 * @see \App\Http\Controllers\Api\Auth\AppointmentController::confirmation
 * @see app/Http/Controllers/Api/Auth/AppointmentController.php:0
 * @route /appointments/confirmation/{reference}
 */
export const confirmation = (args: { reference: string | number } | [reference: string | number] | string | number, options?: { query?: QueryParams, mergeQuery?: QueryParams }): {
    url: string,
    method: 'get',
} => ({
    url: confirmation.url(args, options),
    method: 'get',
})

confirmation.definition = {
    methods: ['get','head'],
    url: '\/appointments\/confirmation\/{reference}',
}

/**
 * @see \App\Http\Controllers\Api\Auth\AppointmentController::confirmation
 * @see app/Http/Controllers/Api/Auth/AppointmentController.php:0
 * @route /appointments/confirmation/{reference}
 */
confirmation.url = (args: { reference: string | number } | [reference: string | number] | string | number, options?: { query?: QueryParams, mergeQuery?: QueryParams }) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { reference: args }
    }

    if (Array.isArray(args)) {
        args = {
            reference: args[0],
        }
    }

    const parsedArgs = {
        reference: args.reference,
    }

    return confirmation.definition.url
            .replace('{reference}', parsedArgs.reference.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
 * @see \App\Http\Controllers\Api\Auth\AppointmentController::confirmation
 * @see app/Http/Controllers/Api/Auth/AppointmentController.php:0
 * @route /appointments/confirmation/{reference}
 */
confirmation.get = (args: { reference: string | number } | [reference: string | number] | string | number, options?: { query?: QueryParams, mergeQuery?: QueryParams }): {
    url: string,
    method: 'get',
} => ({
    url: confirmation.url(args, options),
    method: 'get',
})

/**
 * @see \App\Http\Controllers\Api\Auth\AppointmentController::confirmation
 * @see app/Http/Controllers/Api/Auth/AppointmentController.php:0
 * @route /appointments/confirmation/{reference}
 */
confirmation.head = (args: { reference: string | number } | [reference: string | number] | string | number, options?: { query?: QueryParams, mergeQuery?: QueryParams }): {
    url: string,
    method: 'head',
} => ({
    url: confirmation.url(args, options),
    method: 'head',
})

const AppointmentController = { index, confirmation }

export default AppointmentController