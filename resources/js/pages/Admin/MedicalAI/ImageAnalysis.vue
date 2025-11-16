<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { AlertCircle, CheckCircle, FileImage, Loader2, Upload } from 'lucide-vue-next';
import { ref } from 'vue';

interface ImageType {
    value: string;
    label: string;
}

interface Patient {
    id: number;
    name: string;
    age: number | null;
}

interface Props {
    patients: Patient[];
    imageTypes: ImageType[];
}

const props = defineProps<Props>();

const form = useForm({
    image: null as File | null,
    image_type: 'xray',
    patient_id: null as number | null,
    symptoms: '',
    clinical_question: '',
});

const imagePreview = ref<string | null>(null);
const analysisResult = ref<any>(null);
const isAnalyzing = ref(false);
const errorMessage = ref<string | null>(null);

const handleFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];

    if (file) {
        form.image = file;

        // Create preview
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    }
};

const analyzeImage = () => {
    if (!form.image) {
        errorMessage.value = 'Veuillez sélectionner une image';
        return;
    }

    isAnalyzing.value = true;
    errorMessage.value = null;
    analysisResult.value = null;

    const formData = new FormData();
    formData.append('image', form.image);
    formData.append('image_type', form.image_type);
    if (form.patient_id) formData.append('patient_id', String(form.patient_id));
    if (form.symptoms) formData.append('symptoms', form.symptoms);
    if (form.clinical_question) formData.append('clinical_question', form.clinical_question);

    fetch(route('admin.medical-ai.analyze-image'), {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            Accept: 'application/json',
        },
    })
        .then((response) => {
            if (!response.ok) {
                return response.json().then((err) => Promise.reject(err));
            }
            return response.json();
        })
        .then((data) => {
            // Extract analysis from response (API returns { success, analysis, image_path })
            if (data.analysis) {
                analysisResult.value = data.analysis;
            } else {
                analysisResult.value = data;
            }
            isAnalyzing.value = false;
        })
        .catch((error) => {
            errorMessage.value = error.error || error.message || "Erreur lors de l'analyse";
            isAnalyzing.value = false;
        });
};

const resetForm = () => {
    form.reset();
    imagePreview.value = null;
    analysisResult.value = null;
    errorMessage.value = null;
};
</script>

<template>
    <Head title="Analyse d'Images Médicales" />

    <AppLayout>
        <div class="container mx-auto max-w-7xl space-y-6 p-4 md:p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Analyse d'Images Médicales</h1>
                    <p class="text-muted-foreground">Upload et analyse d'images médicales par IA (100% local RGPD)</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Upload Form -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Upload class="h-5 w-5" />
                            Upload d'Image
                        </CardTitle>
                        <CardDescription>Sélectionnez une image médicale à analyser</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <!-- Image Type -->
                        <div class="space-y-2">
                            <Label>Type d'image</Label>
                            <Select v-model="form.image_type">
                                <SelectTrigger>
                                    <SelectValue placeholder="Sélectionner le type" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="type in imageTypes" :key="type.value" :value="type.value">
                                        {{ type.label }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <!-- Patient -->
                        <div class="space-y-2">
                            <Label>Patient (optionnel)</Label>
                            <Select v-model="form.patient_id">
                                <SelectTrigger>
                                    <SelectValue placeholder="Sélectionner un patient" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="patient in patients" :key="patient.id" :value="patient.id">
                                        {{ patient.name }} <span v-if="patient.age">({{ patient.age }} ans)</span>
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <!-- Image Upload -->
                        <div class="space-y-2">
                            <Label>Image médicale</Label>
                            <div
                                class="rounded-lg border-2 border-dashed border-muted-foreground/25 p-6 text-center transition-colors hover:border-muted-foreground/50"
                            >
                                <Input id="image" type="file" accept=".jpg,.jpeg,.png,.dcm" class="hidden" @change="handleFileChange" />
                                <label for="image" class="cursor-pointer">
                                    <FileImage class="mx-auto h-12 w-12 text-muted-foreground" />
                                    <p class="mt-2 text-sm text-muted-foreground">Cliquez pour sélectionner une image</p>
                                    <p class="text-xs text-muted-foreground">JPG, PNG, DICOM (max 10MB)</p>
                                </label>
                            </div>

                            <!-- Preview -->
                            <div v-if="imagePreview" class="mt-4">
                                <img :src="imagePreview" alt="Preview" class="max-h-64 w-full rounded-lg object-contain" />
                            </div>
                        </div>

                        <!-- Symptoms -->
                        <div class="space-y-2">
                            <Label>Symptômes (optionnel)</Label>
                            <Textarea v-model="form.symptoms" placeholder="Décrivez les symptômes du patient..." rows="3" />
                        </div>

                        <!-- Clinical Question -->
                        <div class="space-y-2">
                            <Label>Question clinique (optionnel)</Label>
                            <Input v-model="form.clinical_question" placeholder="Ex: Recherche de fracture, pneumonie..." />
                        </div>

                        <!-- Error Message -->
                        <div v-if="errorMessage" class="flex items-center gap-2 rounded-lg bg-destructive/10 p-3 text-destructive">
                            <AlertCircle class="h-5 w-5" />
                            <span>{{ errorMessage }}</span>
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-3">
                            <Button @click="analyzeImage" :disabled="!form.image || isAnalyzing" class="flex-1">
                                <Loader2 v-if="isAnalyzing" class="mr-2 h-4 w-4 animate-spin" />
                                {{ isAnalyzing ? 'Analyse en cours...' : 'Analyser' }}
                            </Button>
                            <Button variant="outline" @click="resetForm">Réinitialiser</Button>
                        </div>
                    </CardContent>
                </Card>

                <!-- Results -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <CheckCircle class="h-5 w-5" />
                            Résultats de l'Analyse
                        </CardTitle>
                        <CardDescription>Résultats générés par l'IA médicale</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div v-if="!analysisResult" class="py-12 text-center text-muted-foreground">
                            <FileImage class="mx-auto h-12 w-12 opacity-50" />
                            <p class="mt-2">Aucune analyse disponible</p>
                            <p class="text-sm">Uploadez une image pour commencer</p>
                        </div>

                        <div v-else class="space-y-4">
                            <!-- Success Badge -->
                            <Badge v-if="analysisResult.success" variant="default" class="bg-green-600"> Analyse réussie </Badge>
                            <Badge v-else variant="destructive"> Erreur d'analyse </Badge>

                            <!-- Urgency Level -->
                            <div v-if="analysisResult.urgency_level" class="flex items-center gap-2">
                                <span class="font-medium">Urgence:</span>
                                <Badge
                                    :class="{
                                        'bg-green-600': analysisResult.urgency_level === 'routine',
                                        'bg-yellow-600': analysisResult.urgency_level === 'urgent',
                                        'bg-red-600': analysisResult.urgency_level === 'emergent',
                                    }"
                                >
                                    {{ analysisResult.urgency_level }}
                                </Badge>
                            </div>

                            <!-- Confidence Score -->
                            <div v-if="analysisResult.confidence_score" class="flex items-center gap-2">
                                <span class="font-medium">Confiance:</span>
                                <span>{{ analysisResult.confidence_score }}%</span>
                            </div>

                            <!-- Findings -->
                            <div v-if="analysisResult.findings?.length" class="space-y-2">
                                <h4 class="font-semibold">Observations:</h4>
                                <ul class="list-inside list-disc space-y-1 text-sm">
                                    <li v-for="(finding, index) in analysisResult.findings" :key="index">
                                        {{ finding.description || finding }}
                                    </li>
                                </ul>
                            </div>

                            <!-- Diagnosis Suggestions -->
                            <div v-if="analysisResult.diagnosis_suggestions?.length" class="space-y-2">
                                <h4 class="font-semibold">Diagnostics suggérés:</h4>
                                <ul class="list-inside list-disc space-y-1 text-sm">
                                    <li v-for="(diag, index) in analysisResult.diagnosis_suggestions" :key="index">
                                        {{ diag.diagnosis || diag }}
                                        <span v-if="diag.probability" class="text-muted-foreground">({{ diag.probability }}%)</span>
                                    </li>
                                </ul>
                            </div>

                            <!-- Treatment Recommendations -->
                            <div v-if="analysisResult.treatment_recommendations?.length" class="space-y-2">
                                <h4 class="font-semibold">Recommandations:</h4>
                                <ul class="list-inside list-disc space-y-1 text-sm">
                                    <li v-for="(rec, index) in analysisResult.treatment_recommendations" :key="index">
                                        {{ rec.recommendation || rec }}
                                    </li>
                                </ul>
                            </div>

                            <!-- Raw Analysis (if no structured data) -->
                            <div v-if="analysisResult.raw_analysis" class="space-y-2">
                                <h4 class="font-semibold">Analyse brute:</h4>
                                <div class="rounded-lg bg-muted p-3 text-sm whitespace-pre-wrap">
                                    {{ analysisResult.raw_analysis }}
                                </div>
                            </div>

                            <!-- Limitations -->
                            <div v-if="analysisResult.limitations" class="rounded-lg bg-yellow-50 p-3 text-sm dark:bg-yellow-900/20">
                                <strong>Limitations:</strong> {{ analysisResult.limitations }}
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
