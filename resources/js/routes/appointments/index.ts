
import { queryParams, type QueryParams } from './../../wayfinder'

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

const appointments = {
    index,
}

export default appointments