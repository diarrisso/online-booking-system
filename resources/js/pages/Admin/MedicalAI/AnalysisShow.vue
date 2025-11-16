<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowLeft, Calendar, CheckCircle, FileImage, Trash2, User, XCircle } from 'lucide-vue-next';

interface Patient {
    id: number;
    name: string;
    age: number | null;
}

interface UserData {
    id: number;
    name: string;
}

interface Consultation {
    id: number;
    date: string;
}

interface AnalysisResult {
    success?: boolean;
    urgency_level?: string;
    confidence_score?: number;
    findings?: Array<{ description?: string } | string>;
    diagnosis_suggestions?: Array<{ diagnosis?: string; probability?: number } | string>;
    treatment_recommendations?: Array<{ recommendation?: string } | string>;
    raw_analysis?: string;
    limitations?: string;
}

interface Analysis {
    id: number;
    patient: Patient | null;
    user: UserData;
    consultation: Consultation | null;
    image_path: string;
    image_type: string;
    image_type_label: string;
    symptoms: string | null;
    clinical_question: string | null;
    analysis_result: AnalysisResult;
    urgency_level: string | null;
    urgency_level_label: string;
    urgency_level_color: string;
    confidence_score: number | null;
    success: boolean;
    error_message: string | null;
    created_at: string;
}

interface Props {
    analysis: Analysis;
}

const props = defineProps<Props>();

const deleteAnalysis = () => {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette analyse ?')) {
        router.delete(route('admin.medical-ai.analyses.destroy', props.analysis.id));
    }
};

const getUrgencyBadgeClass = (color: string) => {
    const colorMap: Record<string, string> = {
        green: 'bg-green-600',
        yellow: 'bg-yellow-600',
        red: 'bg-red-600',
    };
    return colorMap[color] || 'bg-gray-600';
};
</script>

<template>
    <Head title="Détail de l'Analyse" />

    <AppLayout>
        <div class="container mx-auto max-w-7xl space-y-6 p-4 md:p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Link :href="route('admin.medical-ai.analyses.list')">
                        <Button variant="ghost" size="sm">
                            <ArrowLeft class="mr-2 h-4 w-4" />
                            Retour
                        </Button>
                    </Link>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">Analyse #{{ analysis.id }}</h1>
                        <p class="text-muted-foreground">{{ analysis.created_at }}</p>
                    </div>
                </div>
                <Button variant="destructive" @click="deleteAnalysis">
                    <Trash2 class="mr-2 h-4 w-4" />
                    Supprimer
                </Button>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Metadata -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <FileImage class="h-5 w-5" />
                            Informations
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <!-- Status -->
                        <div>
                            <span class="text-sm font-medium">Statut:</span>
                            <div class="mt-1">
                                <Badge v-if="analysis.success" class="bg-green-600">
                                    <CheckCircle class="mr-1 h-3 w-3" />
                                    Succès
                                </Badge>
                                <Badge v-else variant="destructive">
                                    <XCircle class="mr-1 h-3 w-3" />
                                    Échec
                                </Badge>
                            </div>
                        </div>

                        <!-- Patient -->
                        <div v-if="analysis.patient">
                            <span class="text-sm font-medium">Patient:</span>
                            <div class="mt-1 flex items-center gap-2">
                                <User class="h-4 w-4 text-muted-foreground" />
                                <span>{{ analysis.patient.name }}</span>
                                <span v-if="analysis.patient.age" class="text-muted-foreground">({{ analysis.patient.age }} ans)</span>
                            </div>
                        </div>

                        <!-- Image Type -->
                        <div>
                            <span class="text-sm font-medium">Type d'image:</span>
                            <p class="mt-1">{{ analysis.image_type_label }}</p>
                        </div>

                        <!-- Urgency -->
                        <div v-if="analysis.urgency_level">
                            <span class="text-sm font-medium">Niveau d'urgence:</span>
                            <div class="mt-1">
                                <Badge :class="getUrgencyBadgeClass(analysis.urgency_level_color)">
                                    {{ analysis.urgency_level_label }}
                                </Badge>
                            </div>
                        </div>

                        <!-- Confidence -->
                        <div v-if="analysis.confidence_score">
                            <span class="text-sm font-medium">Score de confiance:</span>
                            <p class="mt-1">{{ analysis.confidence_score }}%</p>
                        </div>

                        <!-- Analyzed By -->
                        <div>
                            <span class="text-sm font-medium">Analysé par:</span>
                            <p class="mt-1">{{ analysis.user.name }}</p>
                        </div>

                        <!-- Date -->
                        <div>
                            <span class="text-sm font-medium">Date:</span>
                            <div class="mt-1 flex items-center gap-2">
                                <Calendar class="h-4 w-4 text-muted-foreground" />
                                <span>{{ analysis.created_at }}</span>
                            </div>
                        </div>

                        <!-- Symptoms -->
                        <div v-if="analysis.symptoms">
                            <span class="text-sm font-medium">Symptômes:</span>
                            <p class="mt-1 text-sm">{{ analysis.symptoms }}</p>
                        </div>

                        <!-- Clinical Question -->
                        <div v-if="analysis.clinical_question">
                            <span class="text-sm font-medium">Question clinique:</span>
                            <p class="mt-1 text-sm">{{ analysis.clinical_question }}</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Analysis Results -->
                <Card class="lg:col-span-2">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <CheckCircle class="h-5 w-5" />
                            Résultats de l'Analyse
                        </CardTitle>
                        <CardDescription>Résultats détaillés générés par l'IA médicale</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <!-- Error Message -->
                        <div v-if="analysis.error_message" class="rounded-lg bg-destructive/10 p-3 text-destructive">
                            <strong>Erreur:</strong> {{ analysis.error_message }}
                        </div>

                        <!-- Findings -->
                        <div v-if="analysis.analysis_result.findings?.length" class="space-y-2">
                            <h4 class="font-semibold">Observations:</h4>
                            <ul class="list-inside list-disc space-y-1 text-sm">
                                <li v-for="(finding, index) in analysis.analysis_result.findings" :key="index">
                                    {{ typeof finding === 'string' ? finding : finding.description || finding }}
                                </li>
                            </ul>
                        </div>

                        <!-- Diagnosis Suggestions -->
                        <div v-if="analysis.analysis_result.diagnosis_suggestions?.length" class="space-y-2">
                            <h4 class="font-semibold">Diagnostics suggérés:</h4>
                            <ul class="list-inside list-disc space-y-1 text-sm">
                                <li v-for="(diag, index) in analysis.analysis_result.diagnosis_suggestions" :key="index">
                                    {{ typeof diag === 'string' ? diag : diag.diagnosis || diag }}
                                    <span v-if="typeof diag === 'object' && diag.probability" class="text-muted-foreground">
                                        ({{ diag.probability }}%)
                                    </span>
                                </li>
                            </ul>
                        </div>

                        <!-- Treatment Recommendations -->
                        <div v-if="analysis.analysis_result.treatment_recommendations?.length" class="space-y-2">
                            <h4 class="font-semibold">Recommandations:</h4>
                            <ul class="list-inside list-disc space-y-1 text-sm">
                                <li v-for="(rec, index) in analysis.analysis_result.treatment_recommendations" :key="index">
                                    {{ typeof rec === 'string' ? rec : rec.recommendation || rec }}
                                </li>
                            </ul>
                        </div>

                        <!-- Raw Analysis -->
                        <div v-if="analysis.analysis_result.raw_analysis" class="space-y-2">
                            <h4 class="font-semibold">Analyse brute:</h4>
                            <div class="rounded-lg bg-muted p-3 text-sm whitespace-pre-wrap">
                                {{ analysis.analysis_result.raw_analysis }}
                            </div>
                        </div>

                        <!-- Limitations -->
                        <div v-if="analysis.analysis_result.limitations" class="rounded-lg bg-yellow-50 p-3 text-sm dark:bg-yellow-900/20">
                            <strong>Limitations:</strong> {{ analysis.analysis_result.limitations }}
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
