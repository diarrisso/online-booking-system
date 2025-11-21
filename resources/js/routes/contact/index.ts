import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../wayfinder';
/**
 * @see \App\Http\Controllers\ContactController::send
 * @see app/Http/Controllers/ContactController.php:12
 * @route '/contact'
 */
export const send = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: send.url(options),
    method: 'post',
});

send.definition = {
    methods: ['post'],
    url: '/contact',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\ContactController::send
 * @see app/Http/Controllers/ContactController.php:12
 * @route '/contact'
 */
send.url = (options?: RouteQueryOptions) => {
    return send.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\ContactController::send
 * @see app/Http/Controllers/ContactController.php:12
 * @route '/contact'
 */
send.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: send.url(options),
    method: 'post',
});

const contact = {
    send: Object.assign(send, send),
};

export default contact;
