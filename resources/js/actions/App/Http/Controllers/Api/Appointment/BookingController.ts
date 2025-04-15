import { queryParams, type QueryParams } from './../../../../../../wayfinder'

/**
 * @see \App\Http\Controllers\Api\Appointment\BookingController::bonkingOptions
 * @see app/Http/Controllers/Api/Appointment/BookingController.php:20
 * @route /booking/options
 */
export const bonkingOptions = (options?: { query?: QueryParams, mergeQuery?: QueryParams }): {
    url: string,
    method: 'get',
} => ({
    url: bonkingOptions.url(options),
    method: 'get',
})

bonkingOptions.definition = {
    methods: ['get','head'],
    url: '\/booking\/options',
}

/**
 * @see \App\Http\Controllers\Api\Appointment\BookingController::bonkingOptions
 * @see app/Http/Controllers/Api/Appointment/BookingController.php:20
 * @route /booking/options
 */
bonkingOptions.url = (options?: { query?: QueryParams, mergeQuery?: QueryParams }) => {
    return bonkingOptions.definition.url + queryParams(options)
}

/**
 * @see \App\Http\Controllers\Api\Appointment\BookingController::bonkingOptions
 * @see app/Http/Controllers/Api/Appointment/BookingController.php:20
 * @route /booking/options
 */
bonkingOptions.get = (options?: { query?: QueryParams, mergeQuery?: QueryParams }): {
    url: string,
    method: 'get',
} => ({
    url: bonkingOptions.url(options),
    method: 'get',
})

/**
 * @see \App\Http\Controllers\Api\Appointment\BookingController::bonkingOptions
 * @see app/Http/Controllers/Api/Appointment/BookingController.php:20
 * @route /booking/options
 */
bonkingOptions.head = (options?: { query?: QueryParams, mergeQuery?: QueryParams }): {
    url: string,
    method: 'head',
} => ({
    url: bonkingOptions.url(options),
    method: 'head',
})

const BookingController = { bonkingOptions }

export default BookingController