import { useTranslation } from '@/composables/features/useI18n';
import { router } from '@inertiajs/vue3';
import { computed, ref, type Ref } from 'vue';

/**
 * Medical image analysis data structures
 */
export interface MedicalImageFinding {
    description: string;
    location?: string;
    severity?: 'low' | 'moderate' | 'high';
    clinical_significance?: string;
}

export interface DiagnosisSuggestion {
    diagnosis: string;
    probability?: string;
    reasoning?: string;
}

export interface TreatmentRecommendation {
    recommendation: string;
    priority?: 'low' | 'medium' | 'high';
    rationale?: string;
}

export interface MedicalImageAnalysis {
    success: boolean;
    image_quality?: string;
    technique_adequacy?: boolean;
    anatomical_region?: string;
    findings?: MedicalImageFinding[];
    normal_findings?: string[];
    abnormal_findings?: string[];
    diagnosis_suggestions?: DiagnosisSuggestion[];
    treatment_recommendations?: TreatmentRecommendation[];
    follow_up_needed?: boolean;
    follow_up_recommendations?: string;
    urgency_level?: 'routine' | 'urgent' | 'emergent';
    additional_exams?: string[];
    limitations?: string;
    confidence_score?: number;
    raw_analysis?: string;
    error?: string;
}

export interface ImageUploadOptions {
    consultationId?: number;
    patientId?: number;
    imageType: string;
    symptoms?: string;
    clinicalQuestion?: string;
}

/**
 * Composable for medical image analysis functionality
 *
 * Provides helpers for:
 * - Uploading and analyzing medical images
 * - Managing analysis state
 * - Formatting analysis results
 * - Computing urgency/severity levels
 *
 * @example
 * ```typescript
 * const { analyzeImage, isAnalyzing, currentAnalysis, getUrgencyColor } = useImageAnalysis();
 *
 * await analyzeImage(imageFile, {
 *   patientId: 123,
 *   imageType: 'xray',
 *   symptoms: 'Chest pain'
 * });
 *
 * if (currentAnalysis.value?.urgency_level === 'emergent') {
 *   console.log('Emergency case!');
 * }
 * ```
 */
export function useImageAnalysis() {
    const { t } = useTranslation();

    // State
    const isAnalyzing = ref(false);
    const currentAnalysis: Ref<MedicalImageAnalysis | null> = ref(null);
    const analysisHistory: Ref<MedicalImageAnalysis[]> = ref([]);
    const error: Ref<string | null> = ref(null);

    /**
     * Analyze a medical image
     */
    const analyzeImage = async (image: File, options: ImageUploadOptions): Promise<MedicalImageAnalysis | null> => {
        isAnalyzing.value = true;
        error.value = null;

        try {
            const formData = new FormData();
            formData.append('image', image);
            formData.append('image_type', options.imageType);

            if (options.consultationId) {
                formData.append('consultation_id', options.consultationId.toString());
            }
            if (options.patientId) {
                formData.append('patient_id', options.patientId.toString());
            }
            if (options.symptoms) {
                formData.append('symptoms', options.symptoms);
            }
            if (options.clinicalQuestion) {
                formData.append('clinical_question', options.clinicalQuestion);
            }

            return new Promise((resolve, reject) => {
                router.post(route('admin.medical-ai.analyze-image'), formData, {
                    preserveScroll: true,
                    forceFormData: true,
                    onSuccess: (page) => {
                        const analysis = page.props?.flash?.analysis || page.props?.analysis;

                        if (analysis) {
                            currentAnalysis.value = analysis;
                            analysisHistory.value.unshift(analysis);
                            resolve(analysis);
                        } else {
                            error.value = t('ui.medical_images.analysis_error_default');
                            reject(new Error('No analysis result'));
                        }
                        isAnalyzing.value = false;
                    },
                    onError: (errors) => {
                        error.value = errors?.message || t('ui.medical_images.analysis_error_default');
                        isAnalyzing.value = false;
                        reject(new Error(error.value));
                    },
                });
            });
        } catch (err) {
            error.value = err instanceof Error ? err.message : t('ui.medical_images.analysis_error_default');
            isAnalyzing.value = false;
            return null;
        }
    };

    /**
     * Re-analyze an existing image with different context
     */
    const reanalyzeImage = async (imageId: number, options: Partial<ImageUploadOptions>): Promise<MedicalImageAnalysis | null> => {
        isAnalyzing.value = true;
        error.value = null;

        try {
            return new Promise((resolve, reject) => {
                router.post(
                    route('admin.medical-ai.reanalyze-image'),
                    {
                        image_id: imageId,
                        ...options,
                    },
                    {
                        preserveScroll: true,
                        onSuccess: (page) => {
                            const analysis = page.props?.flash?.analysis || page.props?.analysis;

                            if (analysis) {
                                currentAnalysis.value = analysis;
                                analysisHistory.value.unshift(analysis);
                                resolve(analysis);
                            } else {
                                error.value = t('ui.medical_images.analysis_error_default');
                                reject(new Error('No analysis result'));
                            }
                            isAnalyzing.value = false;
                        },
                        onError: (errors) => {
                            error.value = errors?.message || t('ui.medical_images.analysis_error_default');
                            isAnalyzing.value = false;
                            reject(new Error(error.value));
                        },
                    },
                );
            });
        } catch (err) {
            error.value = err instanceof Error ? err.message : t('ui.medical_images.analysis_error_default');
            isAnalyzing.value = false;
            return null;
        }
    };

    /**
     * Compare two images for evolution tracking
     */
    const compareImages = async (imageId1: number, imageId2: number): Promise<any> => {
        isAnalyzing.value = true;
        error.value = null;

        try {
            return new Promise((resolve, reject) => {
                router.post(
                    route('admin.medical-ai.compare-images'),
                    {
                        image_id_1: imageId1,
                        image_id_2: imageId2,
                    },
                    {
                        preserveScroll: true,
                        onSuccess: (page) => {
                            const comparison = page.props?.flash?.comparison || page.props?.comparison;

                            if (comparison) {
                                resolve(comparison);
                            } else {
                                error.value = t('ui.medical_images.analysis_error_default');
                                reject(new Error('No comparison result'));
                            }
                            isAnalyzing.value = false;
                        },
                        onError: (errors) => {
                            error.value = errors?.message || t('ui.medical_images.analysis_error_default');
                            isAnalyzing.value = false;
                            reject(new Error(error.value));
                        },
                    },
                );
            });
        } catch (err) {
            error.value = err instanceof Error ? err.message : t('ui.medical_images.analysis_error_default');
            isAnalyzing.value = false;
            return null;
        }
    };

    /**
     * Get patient's image history
     */
    const loadImageHistory = async (patientId: number): Promise<void> => {
        try {
            router.get(
                route('admin.medical-ai.image-history', { patient: patientId }),
                {},
                {
                    preserveScroll: true,
                    onSuccess: (page) => {
                        const history = page.props?.history || [];
                        analysisHistory.value = history;
                    },
                    onError: () => {
                        error.value = t('ui.medical_images.analysis_error_default');
                    },
                },
            );
        } catch (err) {
            error.value = err instanceof Error ? err.message : t('ui.medical_images.analysis_error_default');
        }
    };

    /**
     * Reset current analysis
     */
    const resetAnalysis = () => {
        currentAnalysis.value = null;
        error.value = null;
    };

    /**
     * Get urgency level color class
     */
    const getUrgencyColor = (level?: string): string => {
        const urgencyLevel = level?.toLowerCase();

        switch (urgencyLevel) {
            case 'emergent':
                return 'text-red-600 dark:text-red-400';
            case 'urgent':
                return 'text-orange-600 dark:text-orange-400';
            case 'routine':
            default:
                return 'text-green-600 dark:text-green-400';
        }
    };

    /**
     * Get priority level color class
     */
    const getPriorityColor = (priority?: string): string => {
        const priorityLevel = priority?.toLowerCase();

        switch (priorityLevel) {
            case 'high':
                return 'text-red-600 dark:text-red-400';
            case 'medium':
                return 'text-orange-600 dark:text-orange-400';
            case 'low':
            default:
                return 'text-blue-600 dark:text-blue-400';
        }
    };

    /**
     * Get confidence level color class
     */
    const getConfidenceColor = (score?: number): string => {
        if (!score) return 'text-gray-600 dark:text-gray-400';

        if (score >= 80) return 'text-green-600 dark:text-green-400';
        if (score >= 60) return 'text-orange-600 dark:text-orange-400';
        return 'text-red-600 dark:text-red-400';
    };

    /**
     * Check if analysis requires immediate attention
     */
    const requiresImmediateAttention = computed(() => {
        if (!currentAnalysis.value) return false;

        return (
            currentAnalysis.value.urgency_level === 'emergent' ||
            currentAnalysis.value.treatment_recommendations?.some((rec) => rec.priority === 'high')
        );
    });

    /**
     * Check if analysis has abnormal findings
     */
    const hasAbnormalFindings = computed(() => {
        if (!currentAnalysis.value) return false;

        return (
            (currentAnalysis.value.abnormal_findings?.length ?? 0) > 0 ||
            (currentAnalysis.value.findings?.some((f) => f.severity === 'high') ?? false)
        );
    });

    /**
     * Get summary statistics
     */
    const analysisSummary = computed(() => {
        if (!currentAnalysis.value) return null;

        return {
            totalFindings:
                (currentAnalysis.value.findings?.length ?? 0) +
                (currentAnalysis.value.normal_findings?.length ?? 0) +
                (currentAnalysis.value.abnormal_findings?.length ?? 0),
            abnormalCount: currentAnalysis.value.abnormal_findings?.length ?? 0,
            diagnosisCount: currentAnalysis.value.diagnosis_suggestions?.length ?? 0,
            treatmentCount: currentAnalysis.value.treatment_recommendations?.length ?? 0,
            confidenceScore: currentAnalysis.value.confidence_score,
            urgencyLevel: currentAnalysis.value.urgency_level,
            requiresFollowUp: currentAnalysis.value.follow_up_needed,
        };
    });

    return {
        // State
        isAnalyzing,
        currentAnalysis,
        analysisHistory,
        error,

        // Actions
        analyzeImage,
        reanalyzeImage,
        compareImages,
        loadImageHistory,
        resetAnalysis,

        // Helpers
        getUrgencyColor,
        getPriorityColor,
        getConfidenceColor,

        // Computed
        requiresImmediateAttention,
        hasAbnormalFindings,
        analysisSummary,
    };
}
