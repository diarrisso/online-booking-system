import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::list
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:51
 * @route '/admin/medical-ai/analyses'
 */
export const list = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: list.url(options),
    method: 'get',
});

list.definition = {
    methods: ['get', 'head'],
    url: '/admin/medical-ai/analyses',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::list
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:51
 * @route '/admin/medical-ai/analyses'
 */
list.url = (options?: RouteQueryOptions) => {
    return list.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::list
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:51
 * @route '/admin/medical-ai/analyses'
 */
list.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: list.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::list
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:51
 * @route '/admin/medical-ai/analyses'
 */
list.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: list.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::show
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:122
 * @route '/admin/medical-ai/analyses/{analysis}'
 */
export const show = (
    args: { analysis: number | { id: number } } | [analysis: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/admin/medical-ai/analyses/{analysis}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::show
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:122
 * @route '/admin/medical-ai/analyses/{analysis}'
 */
show.url = (
    args: { analysis: number | { id: number } } | [analysis: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { analysis: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { analysis: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            analysis: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        analysis: typeof args.analysis === 'object' ? args.analysis.id : args.analysis,
    };

    return show.definition.url.replace('{analysis}', parsedArgs.analysis.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::show
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:122
 * @route '/admin/medical-ai/analyses/{analysis}'
 */
show.get = (
    args: { analysis: number | { id: number } } | [analysis: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::show
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:122
 * @route '/admin/medical-ai/analyses/{analysis}'
 */
show.head = (
    args: { analysis: number | { id: number } } | [analysis: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::destroy
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:162
 * @route '/admin/medical-ai/analyses/{analysis}'
 */
export const destroy = (
    args: { analysis: number | { id: number } } | [analysis: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/medical-ai/analyses/{analysis}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::destroy
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:162
 * @route '/admin/medical-ai/analyses/{analysis}'
 */
destroy.url = (
    args: { analysis: number | { id: number } } | [analysis: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { analysis: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { analysis: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            analysis: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        analysis: typeof args.analysis === 'object' ? args.analysis.id : args.analysis,
    };

    return destroy.definition.url.replace('{analysis}', parsedArgs.analysis.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::destroy
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:162
 * @route '/admin/medical-ai/analyses/{analysis}'
 */
destroy.delete = (
    args: { analysis: number | { id: number } } | [analysis: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

const analyses = {
    list: Object.assign(list, list),
    show: Object.assign(show, show),
    destroy: Object.assign(destroy, destroy),
};

export default analyses;
