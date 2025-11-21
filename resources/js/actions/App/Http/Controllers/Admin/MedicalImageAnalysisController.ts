import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::index
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:24
 * @route '/admin/medical-ai/image-analysis'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/medical-ai/image-analysis',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::index
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:24
 * @route '/admin/medical-ai/image-analysis'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::index
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:24
 * @route '/admin/medical-ai/image-analysis'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::index
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:24
 * @route '/admin/medical-ai/image-analysis'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::analyze
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:178
 * @route '/admin/medical-ai/analyze-image'
 */
export const analyze = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: analyze.url(options),
    method: 'post',
});

analyze.definition = {
    methods: ['post'],
    url: '/admin/medical-ai/analyze-image',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::analyze
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:178
 * @route '/admin/medical-ai/analyze-image'
 */
analyze.url = (options?: RouteQueryOptions) => {
    return analyze.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::analyze
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:178
 * @route '/admin/medical-ai/analyze-image'
 */
analyze.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: analyze.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::reanalyze
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:307
 * @route '/admin/medical-ai/reanalyze-image'
 */
export const reanalyze = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reanalyze.url(options),
    method: 'post',
});

reanalyze.definition = {
    methods: ['post'],
    url: '/admin/medical-ai/reanalyze-image',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::reanalyze
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:307
 * @route '/admin/medical-ai/reanalyze-image'
 */
reanalyze.url = (options?: RouteQueryOptions) => {
    return reanalyze.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::reanalyze
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:307
 * @route '/admin/medical-ai/reanalyze-image'
 */
reanalyze.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reanalyze.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::compare
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:363
 * @route '/admin/medical-ai/compare-images'
 */
export const compare = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: compare.url(options),
    method: 'post',
});

compare.definition = {
    methods: ['post'],
    url: '/admin/medical-ai/compare-images',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::compare
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:363
 * @route '/admin/medical-ai/compare-images'
 */
compare.url = (options?: RouteQueryOptions) => {
    return compare.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::compare
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:363
 * @route '/admin/medical-ai/compare-images'
 */
compare.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: compare.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::history
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:281
 * @route '/admin/medical-ai/image-history/{patient}'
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
    url: '/admin/medical-ai/image-history/{patient}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::history
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:281
 * @route '/admin/medical-ai/image-history/{patient}'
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
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::history
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:281
 * @route '/admin/medical-ai/image-history/{patient}'
 */
history.get = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: history.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::history
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:281
 * @route '/admin/medical-ai/image-history/{patient}'
 */
history.head = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: history.url(args, options),
    method: 'head',
});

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

const MedicalImageAnalysisController = { index, analyze, reanalyze, compare, history, list, show, destroy };

export default MedicalImageAnalysisController;
