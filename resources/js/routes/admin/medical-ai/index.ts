import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../wayfinder';
import analyses from './analyses';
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

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::imageAnalysis
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:24
 * @route '/admin/medical-ai/image-analysis'
 */
export const imageAnalysis = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: imageAnalysis.url(options),
    method: 'get',
});

imageAnalysis.definition = {
    methods: ['get', 'head'],
    url: '/admin/medical-ai/image-analysis',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::imageAnalysis
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:24
 * @route '/admin/medical-ai/image-analysis'
 */
imageAnalysis.url = (options?: RouteQueryOptions) => {
    return imageAnalysis.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::imageAnalysis
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:24
 * @route '/admin/medical-ai/image-analysis'
 */
imageAnalysis.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: imageAnalysis.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::imageAnalysis
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:24
 * @route '/admin/medical-ai/image-analysis'
 */
imageAnalysis.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: imageAnalysis.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::analyzeImage
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:178
 * @route '/admin/medical-ai/analyze-image'
 */
export const analyzeImage = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: analyzeImage.url(options),
    method: 'post',
});

analyzeImage.definition = {
    methods: ['post'],
    url: '/admin/medical-ai/analyze-image',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::analyzeImage
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:178
 * @route '/admin/medical-ai/analyze-image'
 */
analyzeImage.url = (options?: RouteQueryOptions) => {
    return analyzeImage.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::analyzeImage
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:178
 * @route '/admin/medical-ai/analyze-image'
 */
analyzeImage.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: analyzeImage.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::reanalyzeImage
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:307
 * @route '/admin/medical-ai/reanalyze-image'
 */
export const reanalyzeImage = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reanalyzeImage.url(options),
    method: 'post',
});

reanalyzeImage.definition = {
    methods: ['post'],
    url: '/admin/medical-ai/reanalyze-image',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::reanalyzeImage
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:307
 * @route '/admin/medical-ai/reanalyze-image'
 */
reanalyzeImage.url = (options?: RouteQueryOptions) => {
    return reanalyzeImage.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::reanalyzeImage
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:307
 * @route '/admin/medical-ai/reanalyze-image'
 */
reanalyzeImage.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reanalyzeImage.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::compareImages
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:363
 * @route '/admin/medical-ai/compare-images'
 */
export const compareImages = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: compareImages.url(options),
    method: 'post',
});

compareImages.definition = {
    methods: ['post'],
    url: '/admin/medical-ai/compare-images',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::compareImages
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:363
 * @route '/admin/medical-ai/compare-images'
 */
compareImages.url = (options?: RouteQueryOptions) => {
    return compareImages.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::compareImages
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:363
 * @route '/admin/medical-ai/compare-images'
 */
compareImages.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: compareImages.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::imageHistory
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:281
 * @route '/admin/medical-ai/image-history/{patient}'
 */
export const imageHistory = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: imageHistory.url(args, options),
    method: 'get',
});

imageHistory.definition = {
    methods: ['get', 'head'],
    url: '/admin/medical-ai/image-history/{patient}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::imageHistory
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:281
 * @route '/admin/medical-ai/image-history/{patient}'
 */
imageHistory.url = (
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

    return imageHistory.definition.url.replace('{patient}', parsedArgs.patient.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::imageHistory
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:281
 * @route '/admin/medical-ai/image-history/{patient}'
 */
imageHistory.get = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: imageHistory.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalImageAnalysisController::imageHistory
 * @see app/Http/Controllers/Admin/MedicalImageAnalysisController.php:281
 * @route '/admin/medical-ai/image-history/{patient}'
 */
imageHistory.head = (
    args: { patient: number | { id: number } } | [patient: number | { id: number }] | number | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: imageHistory.url(args, options),
    method: 'head',
});

const medicalAi = {
    index: Object.assign(index, index),
    analyzePatient: Object.assign(analyzePatient, analyzePatient),
    generateReport: Object.assign(generateReport, generateReport),
    detectInteractions: Object.assign(detectInteractions, detectInteractions),
    suggestDiagnostic: Object.assign(suggestDiagnostic, suggestDiagnostic),
    generateHandover: Object.assign(generateHandover, generateHandover),
    analyzeTrends: Object.assign(analyzeTrends, analyzeTrends),
    statistics: Object.assign(statistics, statistics),
    imageAnalysis: Object.assign(imageAnalysis, imageAnalysis),
    analyzeImage: Object.assign(analyzeImage, analyzeImage),
    reanalyzeImage: Object.assign(reanalyzeImage, reanalyzeImage),
    compareImages: Object.assign(compareImages, compareImages),
    imageHistory: Object.assign(imageHistory, imageHistory),
    analyses: Object.assign(analyses, analyses),
};

export default medicalAi;
