import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::display
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:403
 * @route '/waiting-room/display'
 */
export const display = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: display.url(options),
    method: 'get',
});

display.definition = {
    methods: ['get', 'head'],
    url: '/waiting-room/display',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::display
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:403
 * @route '/waiting-room/display'
 */
display.url = (options?: RouteQueryOptions) => {
    return display.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::display
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:403
 * @route '/waiting-room/display'
 */
display.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: display.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\WaitingRoomController::display
 * @see app/Http/Controllers/Admin/WaitingRoomController.php:403
 * @route '/waiting-room/display'
 */
display.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: display.url(options),
    method: 'head',
});

const waitingRoom = {
    display: Object.assign(display, display),
};

export default waitingRoom;
