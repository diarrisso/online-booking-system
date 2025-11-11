import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::analyze
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:23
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
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:23
 * @route '/admin/medical-ai/analyze-image'
 */
analyze.url = (options?: RouteQueryOptions) => {
    return analyze.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::analyze
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:23
 * @route '/admin/medical-ai/analyze-image'
 */
analyze.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: analyze.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::reanalyze
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:135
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
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:135
 * @route '/admin/medical-ai/reanalyze-image'
 */
reanalyze.url = (options?: RouteQueryOptions) => {
    return reanalyze.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::reanalyze
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:135
 * @route '/admin/medical-ai/reanalyze-image'
 */
reanalyze.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reanalyze.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::compare
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:191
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
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:191
 * @route '/admin/medical-ai/compare-images'
 */
compare.url = (options?: RouteQueryOptions) => {
    return compare.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::compare
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:191
 * @route '/admin/medical-ai/compare-images'
 */
compare.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: compare.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::history
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:109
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
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:109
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
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:109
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
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:109
 * @route '/admin/medical-ai/image-history/{patient}'
 */
history.head = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: history.url(args, options),
    method: 'head',
});

const MedicalImageAnalysisController = { analyze, reanalyze, compare, history };

export default MedicalImageAnalysisController;
