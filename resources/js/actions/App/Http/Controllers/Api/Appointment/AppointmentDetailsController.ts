import { queryParams, type QueryParams } from './../../../../../../wayfinder'

/**
 * @see \App\Http\Controllers\Api\Appointment\AppointmentDetailsController::store
 * @see app/Http/Controllers/Api/Appointment/AppointmentDetailsController.php:34
 * @route /appointments/create
 */
export const store = (options?: { query?: QueryParams, mergeQuery?: QueryParams }): {
    url: string,
    method: 'post',
} => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ['post'],
    url: '\/appointments\/create',
}

/**
 * @see \App\Http\Controllers\Api\Appointment\AppointmentDetailsController::store
 * @see app/Http/Controllers/Api/Appointment/AppointmentDetailsController.php:34
 * @route /appointments/create
 */
store.url = (options?: { query?: QueryParams, mergeQuery?: QueryParams }) => {
    return store.definition.url + queryParams(options)
}

/**
 * @see \App\Http\Controllers\Api\Appointment\AppointmentDetailsController::store
 * @see app/Http/Controllers/Api/Appointment/AppointmentDetailsController.php:34
 * @route /appointments/create
 */
store.post = (options?: { query?: QueryParams, mergeQuery?: QueryParams }): {
    url: string,
    method: 'post',
} => ({
    url: store.url(options),
    method: 'post',
})

const AppointmentDetailsController = { store }

export default AppointmentDetailsController