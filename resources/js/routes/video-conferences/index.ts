import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::index
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:19
* @route '/settings/video-conferences'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/settings/video-conferences',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::index
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:19
* @route '/settings/video-conferences'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::index
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:19
* @route '/settings/video-conferences'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::index
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:19
* @route '/settings/video-conferences'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::store
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:46
* @route '/settings/video-conferences'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/settings/video-conferences',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::store
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:46
* @route '/settings/video-conferences'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::store
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:46
* @route '/settings/video-conferences'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::upcoming
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:181
* @route '/settings/video-conferences/upcoming'
*/
export const upcoming = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: upcoming.url(options),
    method: 'get',
})

upcoming.definition = {
    methods: ["get","head"],
    url: '/settings/video-conferences/upcoming',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::upcoming
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:181
* @route '/settings/video-conferences/upcoming'
*/
upcoming.url = (options?: RouteQueryOptions) => {
    return upcoming.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::upcoming
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:181
* @route '/settings/video-conferences/upcoming'
*/
upcoming.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: upcoming.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::upcoming
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:181
* @route '/settings/video-conferences/upcoming'
*/
upcoming.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: upcoming.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::show
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:74
* @route '/settings/video-conferences/{id}'
*/
export const show = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/settings/video-conferences/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::show
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:74
* @route '/settings/video-conferences/{id}'
*/
show.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    if (Array.isArray(args)) {
        args = {
            id: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        id: args.id,
    }

    return show.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::show
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:74
* @route '/settings/video-conferences/{id}'
*/
show.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::show
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:74
* @route '/settings/video-conferences/{id}'
*/
show.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::join
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:96
* @route '/settings/video-conferences/{id}/join'
*/
export const join = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: join.url(args, options),
    method: 'get',
})

join.definition = {
    methods: ["get","head"],
    url: '/settings/video-conferences/{id}/join',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::join
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:96
* @route '/settings/video-conferences/{id}/join'
*/
join.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    if (Array.isArray(args)) {
        args = {
            id: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        id: args.id,
    }

    return join.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::join
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:96
* @route '/settings/video-conferences/{id}/join'
*/
join.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: join.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::join
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:96
* @route '/settings/video-conferences/{id}/join'
*/
join.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: join.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::start
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:124
* @route '/settings/video-conferences/{id}/start'
*/
export const start = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: start.url(args, options),
    method: 'post',
})

start.definition = {
    methods: ["post"],
    url: '/settings/video-conferences/{id}/start',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::start
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:124
* @route '/settings/video-conferences/{id}/start'
*/
start.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    if (Array.isArray(args)) {
        args = {
            id: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        id: args.id,
    }

    return start.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::start
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:124
* @route '/settings/video-conferences/{id}/start'
*/
start.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: start.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::end
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:144
* @route '/settings/video-conferences/{id}/end'
*/
export const end = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: end.url(args, options),
    method: 'post',
})

end.definition = {
    methods: ["post"],
    url: '/settings/video-conferences/{id}/end',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::end
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:144
* @route '/settings/video-conferences/{id}/end'
*/
end.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    if (Array.isArray(args)) {
        args = {
            id: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        id: args.id,
    }

    return end.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::end
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:144
* @route '/settings/video-conferences/{id}/end'
*/
end.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: end.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::cancel
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:164
* @route '/settings/video-conferences/{id}/cancel'
*/
export const cancel = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancel.url(args, options),
    method: 'post',
})

cancel.definition = {
    methods: ["post"],
    url: '/settings/video-conferences/{id}/cancel',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::cancel
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:164
* @route '/settings/video-conferences/{id}/cancel'
*/
cancel.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    if (Array.isArray(args)) {
        args = {
            id: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        id: args.id,
    }

    return cancel.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Api\Settings\VideoConferenceController::cancel
* @see app/Http/Controllers/Api/Settings/VideoConferenceController.php:164
* @route '/settings/video-conferences/{id}/cancel'
*/
cancel.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancel.url(args, options),
    method: 'post',
})

const videoConferences = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    upcoming: Object.assign(upcoming, upcoming),
    show: Object.assign(show, show),
    join: Object.assign(join, join),
    start: Object.assign(start, start),
    end: Object.assign(end, end),
    cancel: Object.assign(cancel, cancel),
}

export default videoConferences