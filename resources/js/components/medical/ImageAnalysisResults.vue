<script setup lang="ts">
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Separator } from '@/components/ui/separator';
import { useTranslation } from '@/composables/features/useI18n';
import { Activity, AlertCircle, AlertTriangle, Calendar, CheckCircle2, FileText, Info, Pill, TrendingUp } from 'lucide-vue-next';
import { computed } from 'vue';

interface Analysis {
    success: boolean;
    image_quality?: string;
    technique_adequacy?: boolean;
    anatomical_region?: string;
    findings?: Array<{
        description: string;
        location?: string;
        severity?: string;
        clinical_significance?: string;
    }>;
    normal_findings?: string[];
    abnormal_findings?: string[];
    diagnosis_suggestions?: Array<{
        diagnosis: string;
        probability?: string;
        reasoning?: string;
    }>;
    treatment_recommendations?: Array<{
        recommendation: string;
        priority?: string;
        rationale?: string;
    }>;
    follow_up_needed?: boolean;
    follow_up_recommendations?: string;
    urgency_level?: string;
    additional_exams?: string[];
    limitations?: string;
    confidence_score?: number;
    raw_analysis?: string;
}

interface Props {
    analysis: Analysis;
}

const props = defineProps<Props>();
const { t } = useTranslation();

// Urgency level styling
const urgencyConfig = computed(() => {
    const level = props.analysis.urgency_level?.toLowerCase();
    return (
        {
            routine: { variant: 'default', icon: CheckCircle2, class: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' },
            urgent: { variant: 'warning', icon: AlertTriangle, class: 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200' },
            emergent: { variant: 'destructive', icon: AlertCircle, class: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' },
        }[level || 'routine'] || { variant: 'default', icon: Info, class: 'bg-gray-100 text-gray-800' }
    );
});

// Confidence level color
const confidenceColor = computed(() => {
    const score = props.analysis.confidence_score || 0;
    if (score >= 80) return 'text-green-600 dark:text-green-400';
    if (score >= 60) return 'text-orange-600 dark:text-orange-400';
    return 'text-red-600 dark:text-red-400';
});

// Priority badge styling
const priorityConfig = (priority?: string) => {
    const p = priority?.toLowerCase();
    return (
        {
            high: { variant: 'destructive', class: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' },
            medium: { variant: 'warning', class: 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200' },
            low: { variant: 'default', class: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' },
        }[p || 'low'] || { variant: 'default', class: '' }
    );
};
</script>

<template>
    <div v-if="analysis && analysis.success" class="space-y-6">
        <!-- Header with Image Quality & Confidence -->
        <Card>
            <CardHeader>
                <div class="flex items-start justify-between">
                    <div>
                        <CardTitle class="flex items-center gap-2">
                            <Activity class="h-5 w-5" />
                            {{ t('ui.medical_images.analysis_results') }}
                        </CardTitle>
                        <CardDescription v-if="analysis.anatomical_region">
                            {{ t('ui.medical_images.anatomical_region') }}: {{ analysis.anatomical_region }}
                        </CardDescription>
                    </div>

                    <!-- Urgency Badge -->
                    <Badge v-if="analysis.urgency_level" :class="urgencyConfig.class">
                        <component :is="urgencyConfig.icon" class="mr-1 h-3 w-3" />
                        {{ t(`ui.medical_images.urgency.${analysis.urgency_level}`) }}
                    </Badge>
                </div>
            </CardHeader>

            <CardContent class="space-y-4">
                <!-- Quality & Confidence -->
                <div class="grid grid-cols-2 gap-4 md:grid-cols-3">
                    <div v-if="analysis.image_quality">
                        <p class="text-sm text-muted-foreground">{{ t('ui.medical_images.image_quality') }}</p>
                        <p class="text-lg font-semibold capitalize">{{ analysis.image_quality }}</p>
                    </div>

                    <div v-if="analysis.technique_adequacy !== undefined">
                        <p class="text-sm text-muted-foreground">{{ t('ui.medical_images.technique') }}</p>
                        <p class="text-lg font-semibold">
                            {{ analysis.technique_adequacy ? '✅ ' + t('ui.common.adequate') : '❌ ' + t('ui.common.inadequate') }}
                        </p>
                    </div>

                    <div v-if="analysis.confidence_score">
                        <p class="text-sm text-muted-foreground">{{ t('ui.medical_images.confidence') }}</p>
                        <p class="text-lg font-semibold" :class="confidenceColor">{{ analysis.confidence_score }}%</p>
                    </div>
                </div>
            </CardContent>
        </Card>

        <!-- Findings -->
        <Card v-if="analysis.findings && analysis.findings.length > 0">
            <CardHeader>
                <CardTitle class="flex items-center gap-2">
                    <FileText class="h-5 w-5" />
                    {{ t('ui.medical_images.findings') }}
                </CardTitle>
            </CardHeader>
            <CardContent class="space-y-4">
                <div v-for="(finding, index) in analysis.findings" :key="index" class="space-y-2">
                    <div class="flex items-start gap-2">
                        <Badge variant="outline" class="mt-0.5">{{ index + 1 }}</Badge>
                        <div class="flex-1">
                            <p class="font-medium">{{ finding.description }}</p>
                            <div v-if="finding.location" class="mt-1 text-sm text-muted-foreground">📍 {{ finding.location }}</div>
                            <div v-if="finding.clinical_significance" class="mt-1 text-sm">💡 {{ finding.clinical_significance }}</div>
                        </div>
                        <Badge
                            v-if="finding.severity"
                            :class="
                                finding.severity === 'high'
                                    ? 'bg-red-100 text-red-800'
                                    : finding.severity === 'moderate'
                                      ? 'bg-orange-100 text-orange-800'
                                      : 'bg-green-100 text-green-800'
                            "
                        >
                            {{ finding.severity }}
                        </Badge>
                    </div>
                    <Separator v-if="index < analysis.findings.length - 1" />
                </div>
            </CardContent>
        </Card>

        <!-- Normal & Abnormal Findings -->
        <div class="grid gap-6 md:grid-cols-2">
            <!-- Normal Findings -->
            <Card v-if="analysis.normal_findings && analysis.normal_findings.length > 0">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-green-600 dark:text-green-400">
                        <CheckCircle2 class="h-5 w-5" />
                        {{ t('ui.medical_images.normal_findings') }}
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <ul class="space-y-2">
                        <li v-for="(finding, index) in analysis.normal_findings" :key="index" class="flex items-start gap-2">
                            <CheckCircle2 class="mt-0.5 h-4 w-4 text-green-600 dark:text-green-400" />
                            <span class="text-sm">{{ finding }}</span>
                        </li>
                    </ul>
                </CardContent>
            </Card>

            <!-- Abnormal Findings -->
            <Card v-if="analysis.abnormal_findings && analysis.abnormal_findings.length > 0">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-orange-600 dark:text-orange-400">
                        <AlertTriangle class="h-5 w-5" />
                        {{ t('ui.medical_images.abnormal_findings') }}
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <ul class="space-y-2">
                        <li v-for="(finding, index) in analysis.abnormal_findings" :key="index" class="flex items-start gap-2">
                            <AlertTriangle class="mt-0.5 h-4 w-4 text-orange-600 dark:text-orange-400" />
                            <span class="text-sm">{{ finding }}</span>
                        </li>
                    </ul>
                </CardContent>
            </Card>
        </div>

        <!-- Diagnosis Suggestions -->
        <Card v-if="analysis.diagnosis_suggestions && analysis.diagnosis_suggestions.length > 0">
            <CardHeader>
                <CardTitle class="flex items-center gap-2">
                    <TrendingUp class="h-5 w-5" />
                    {{ t('ui.medical_images.diagnosis_suggestions') }}
                </CardTitle>
            </CardHeader>
            <CardContent class="space-y-4">
                <div v-for="(diagnosis, index) in analysis.diagnosis_suggestions" :key="index" class="space-y-2">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <p class="font-semibold">{{ diagnosis.diagnosis }}</p>
                            <p v-if="diagnosis.reasoning" class="mt-1 text-sm text-muted-foreground">
                                {{ diagnosis.reasoning }}
                            </p>
                        </div>
                        <Badge v-if="diagnosis.probability" variant="secondary">
                            {{ diagnosis.probability }}
                        </Badge>
                    </div>
                    <Separator v-if="index < analysis.diagnosis_suggestions.length - 1" />
                </div>
            </CardContent>
        </Card>

        <!-- Treatment Recommendations -->
        <Card v-if="analysis.treatment_recommendations && analysis.treatment_recommendations.length > 0">
            <CardHeader>
                <CardTitle class="flex items-center gap-2">
                    <Pill class="h-5 w-5" />
                    {{ t('ui.medical_images.treatment_recommendations') }}
                </CardTitle>
            </CardHeader>
            <CardContent class="space-y-4">
                <div v-for="(treatment, index) in analysis.treatment_recommendations" :key="index" class="space-y-2">
                    <div class="flex items-start gap-3">
                        <Badge :class="priorityConfig(treatment.priority).class">
                            {{ t(`ui.medical_images.priority.${treatment.priority || 'low'}`) }}
                        </Badge>
                        <div class="flex-1">
                            <p class="font-medium">{{ treatment.recommendation }}</p>
                            <p v-if="treatment.rationale" class="mt-1 text-sm text-muted-foreground">
                                {{ treatment.rationale }}
                            </p>
                        </div>
                    </div>
                    <Separator v-if="index < analysis.treatment_recommendations.length - 1" />
                </div>
            </CardContent>
        </Card>

        <!-- Follow-up & Additional Exams -->
        <div class="grid gap-6 md:grid-cols-2">
            <!-- Follow-up -->
            <Card v-if="analysis.follow_up_needed">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Calendar class="h-5 w-5" />
                        {{ t('ui.medical_images.follow_up') }}
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <Alert>
                        <Info class="h-4 w-4" />
                        <AlertTitle>{{ t('ui.medical_images.follow_up_needed') }}</AlertTitle>
                        <AlertDescription v-if="analysis.follow_up_recommendations">
                            {{ analysis.follow_up_recommendations }}
                        </AlertDescription>
                    </Alert>
                </CardContent>
            </Card>

            <!-- Additional Exams -->
            <Card v-if="analysis.additional_exams && analysis.additional_exams.length > 0">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Activity class="h-5 w-5" />
                        {{ t('ui.medical_images.additional_exams') }}
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <ul class="space-y-2">
                        <li v-for="(exam, index) in analysis.additional_exams" :key="index" class="flex items-start gap-2">
                            <Badge variant="outline" class="mt-0.5">{{ index + 1 }}</Badge>
                            <span class="text-sm">{{ exam }}</span>
                        </li>
                    </ul>
                </CardContent>
            </Card>
        </div>

        <!-- Limitations Disclaimer -->
        <Alert variant="default" class="border-amber-200 bg-amber-50 dark:border-amber-800 dark:bg-amber-950/20">
            <AlertCircle class="h-4 w-4 text-amber-600 dark:text-amber-400" />
            <AlertTitle class="text-amber-900 dark:text-amber-200">
                {{ t('ui.medical_images.disclaimer_title') }}
            </AlertTitle>
            <AlertDescription class="text-amber-800 dark:text-amber-300">
                {{ analysis.limitations || t('ui.medical_images.disclaimer_text') }}
            </AlertDescription>
        </Alert>

        <!-- Raw Analysis (if structured parsing failed) -->
        <Card v-if="analysis.raw_analysis">
            <CardHeader>
                <CardTitle>{{ t('ui.medical_images.raw_analysis') }}</CardTitle>
            </CardHeader>
            <CardContent>
                <div class="prose dark:prose-invert max-w-none">
                    <pre class="whitespace-pre-wrap text-sm">{{ analysis.raw_analysis }}</pre>
                </div>
            </CardContent>
        </Card>
    </div>

    <!-- Error State -->
    <Alert v-else-if="!analysis.success" variant="destructive">
        <AlertCircle class="h-4 w-4" />
        <AlertTitle>{{ t('ui.medical_images.analysis_failed') }}</AlertTitle>
        <AlertDescription>
            {{ analysis.error || t('ui.medical_images.analysis_error_default') }}
        </AlertDescription>
    </Alert>
</template>
