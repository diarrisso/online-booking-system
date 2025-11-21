import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::index
 * @see app/Http/Controllers/Admin/MedicalAIController.php:24
 * @route '/admin/medical-ai'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/medical-ai',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::index
 * @see app/Http/Controllers/Admin/MedicalAIController.php:24
 * @route '/admin/medical-ai'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::index
 * @see app/Http/Controllers/Admin/MedicalAIController.php:24
 * @route '/admin/medical-ai'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::index
 * @see app/Http/Controllers/Admin/MedicalAIController.php:24
 * @route '/admin/medical-ai'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::analyzePatient
 * @see app/Http/Controllers/Admin/MedicalAIController.php:50
 * @route '/admin/medical-ai/analyze-patient'
 */
export const analyzePatient = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: analyzePatient.url(options),
    method: 'post',
});

analyzePatient.definition = {
    methods: ['post'],
    url: '/admin/medical-ai/analyze-patient',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::analyzePatient
 * @see app/Http/Controllers/Admin/MedicalAIController.php:50
 * @route '/admin/medical-ai/analyze-patient'
 */
analyzePatient.url = (options?: RouteQueryOptions) => {
    return analyzePatient.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::analyzePatient
 * @see app/Http/Controllers/Admin/MedicalAIController.php:50
 * @route '/admin/medical-ai/analyze-patient'
 */
analyzePatient.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: analyzePatient.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::generateReport
 * @see app/Http/Controllers/Admin/MedicalAIController.php:97
 * @route '/admin/medical-ai/generate-report'
 */
export const generateReport = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: generateReport.url(options),
    method: 'post',
});

generateReport.definition = {
    methods: ['post'],
    url: '/admin/medical-ai/generate-report',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::generateReport
 * @see app/Http/Controllers/Admin/MedicalAIController.php:97
 * @route '/admin/medical-ai/generate-report'
 */
generateReport.url = (options?: RouteQueryOptions) => {
    return generateReport.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::generateReport
 * @see app/Http/Controllers/Admin/MedicalAIController.php:97
 * @route '/admin/medical-ai/generate-report'
 */
generateReport.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: generateReport.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::detectInteractions
 * @see app/Http/Controllers/Admin/MedicalAIController.php:150
 * @route '/admin/medical-ai/detect-interactions'
 */
export const detectInteractions = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: detectInteractions.url(options),
    method: 'post',
});

detectInteractions.definition = {
    methods: ['post'],
    url: '/admin/medical-ai/detect-interactions',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::detectInteractions
 * @see app/Http/Controllers/Admin/MedicalAIController.php:150
 * @route '/admin/medical-ai/detect-interactions'
 */
detectInteractions.url = (options?: RouteQueryOptions) => {
    return detectInteractions.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::detectInteractions
 * @see app/Http/Controllers/Admin/MedicalAIController.php:150
 * @route '/admin/medical-ai/detect-interactions'
 */
detectInteractions.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: detectInteractions.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::suggestDiagnostic
 * @see app/Http/Controllers/Admin/MedicalAIController.php:189
 * @route '/admin/medical-ai/suggest-diagnostic'
 */
export const suggestDiagnostic = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suggestDiagnostic.url(options),
    method: 'post',
});

suggestDiagnostic.definition = {
    methods: ['post'],
    url: '/admin/medical-ai/suggest-diagnostic',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::suggestDiagnostic
 * @see app/Http/Controllers/Admin/MedicalAIController.php:189
 * @route '/admin/medical-ai/suggest-diagnostic'
 */
suggestDiagnostic.url = (options?: RouteQueryOptions) => {
    return suggestDiagnostic.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::suggestDiagnostic
 * @see app/Http/Controllers/Admin/MedicalAIController.php:189
 * @route '/admin/medical-ai/suggest-diagnostic'
 */
suggestDiagnostic.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suggestDiagnostic.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::generateHandover
 * @see app/Http/Controllers/Admin/MedicalAIController.php:231
 * @route '/admin/medical-ai/generate-handover'
 */
export const generateHandover = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: generateHandover.url(options),
    method: 'post',
});

generateHandover.definition = {
    methods: ['post'],
    url: '/admin/medical-ai/generate-handover',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::generateHandover
 * @see app/Http/Controllers/Admin/MedicalAIController.php:231
 * @route '/admin/medical-ai/generate-handover'
 */
generateHandover.url = (options?: RouteQueryOptions) => {
    return generateHandover.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::generateHandover
 * @see app/Http/Controllers/Admin/MedicalAIController.php:231
 * @route '/admin/medical-ai/generate-handover'
 */
generateHandover.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: generateHandover.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::analyzeTrends
 * @see app/Http/Controllers/Admin/MedicalAIController.php:278
 * @route '/admin/medical-ai/analyze-trends'
 */
export const analyzeTrends = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: analyzeTrends.url(options),
    method: 'post',
});

analyzeTrends.definition = {
    methods: ['post'],
    url: '/admin/medical-ai/analyze-trends',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::analyzeTrends
 * @see app/Http/Controllers/Admin/MedicalAIController.php:278
 * @route '/admin/medical-ai/analyze-trends'
 */
analyzeTrends.url = (options?: RouteQueryOptions) => {
    return analyzeTrends.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::analyzeTrends
 * @see app/Http/Controllers/Admin/MedicalAIController.php:278
 * @route '/admin/medical-ai/analyze-trends'
 */
analyzeTrends.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: analyzeTrends.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::statistics
 * @see app/Http/Controllers/Admin/MedicalAIController.php:325
 * @route '/admin/medical-ai/statistics'
 */
export const statistics = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
});

statistics.definition = {
    methods: ['get', 'head'],
    url: '/admin/medical-ai/statistics',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::statistics
 * @see app/Http/Controllers/Admin/MedicalAIController.php:325
 * @route '/admin/medical-ai/statistics'
 */
statistics.url = (options?: RouteQueryOptions) => {
    return statistics.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::statistics
 * @see app/Http/Controllers/Admin/MedicalAIController.php:325
 * @route '/admin/medical-ai/statistics'
 */
statistics.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalAIController::statistics
 * @see app/Http/Controllers/Admin/MedicalAIController.php:325
 * @route '/admin/medical-ai/statistics'
 */
statistics.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: statistics.url(options),
    method: 'head',
});

const MedicalAIController = {
    index,
    analyzePatient,
    generateReport,
    detectInteractions,
    suggestDiagnostic,
    generateHandover,
    analyzeTrends,
    statistics,
};

export default MedicalAIController;
