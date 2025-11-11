<script setup lang="ts">
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { useTranslation } from '@/composables/features/useI18n';
import { useForm } from '@inertiajs/vue3';
import { AlertCircle, Image as ImageIcon, Loader2, Upload, X } from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface Props {
    consultationId?: number;
    patientId?: number;
    onAnalysisComplete?: (analysis: any) => void;
}

const props = defineProps<Props>();
const { t } = useTranslation();

// Image types
const imageTypes = [
    { value: 'xray', label: t('ui.medical_images.types.xray'), icon: '🦴' },
    { value: 'ultrasound', label: t('ui.medical_images.types.ultrasound'), icon: '🔊' },
    { value: 'ct', label: t('ui.medical_images.types.ct'), icon: '🔍' },
    { value: 'mri', label: t('ui.medical_images.types.mri'), icon: '🧲' },
    { value: 'ecg', label: t('ui.medical_images.types.ecg'), icon: '💓' },
    { value: 'other', label: t('ui.medical_images.types.other'), icon: '📋' },
];

// Form state
const form = useForm({
    image: null as File | null,
    image_type: 'xray',
    consultation_id: props.consultationId,
    patient_id: props.patientId,
    symptoms: '',
    clinical_question: '',
});

const imagePreview = ref<string | null>(null);
const isDragging = ref(false);
const isAnalyzing = ref(false);
const analysisResult = ref<any>(null);
const fileInputRef = ref<HTMLInputElement | null>(null);

// Handle file selection
const handleFileSelect = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        handleFile(target.files[0]);
    }
};

// Handle file drop
const handleDrop = (event: DragEvent) => {
    isDragging.value = false;
    event.preventDefault();

    if (event.dataTransfer?.files && event.dataTransfer.files[0]) {
        handleFile(event.dataTransfer.files[0]);
    }
};

// Handle file
const handleFile = (file: File) => {
    // Validate file type
    const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
    if (!validTypes.includes(file.type)) {
        alert(t('ui.medical_images.errors.invalid_format'));
        return;
    }

    // Validate file size (max 10MB)
    if (file.size > 10 * 1024 * 1024) {
        alert(t('ui.medical_images.errors.file_too_large'));
        return;
    }

    form.image = file;

    // Create preview
    const reader = new FileReader();
    reader.onload = (e) => {
        imagePreview.value = e.target?.result as string;
    };
    reader.readAsDataURL(file);
};

// Remove image
const removeImage = () => {
    form.image = null;
    imagePreview.value = null;
    if (fileInputRef.value) {
        fileInputRef.value.value = '';
    }
};

// Drag events
const handleDragOver = (event: DragEvent) => {
    event.preventDefault();
    isDragging.value = true;
};

const handleDragLeave = () => {
    isDragging.value = false;
};

// Analyze image
const analyzeImage = () => {
    if (!form.image) return;

    isAnalyzing.value = true;
    analysisResult.value = null;

    form.post(route('admin.medical-ai.analyze-image'), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: (response: any) => {
            isAnalyzing.value = false;
            analysisResult.value = response.props?.flash?.analysis || response.props?.analysis;

            if (props.onAnalysisComplete && analysisResult.value) {
                props.onAnalysisComplete(analysisResult.value);
            }
        },
        onError: (errors) => {
            isAnalyzing.value = false;
            console.error('Analysis failed:', errors);
        },
    });
};

const canAnalyze = computed(() => {
    return form.image && form.image_type && !isAnalyzing.value;
});
</script>

<template>
    <Card class="w-full">
        <CardHeader>
            <CardTitle class="flex items-center gap-2">
                <ImageIcon class="h-5 w-5" />
                {{ t('ui.medical_images.upload_title') }}
            </CardTitle>
            <CardDescription>
                {{ t('ui.medical_images.upload_description') }}
            </CardDescription>
        </CardHeader>

        <CardContent class="space-y-6">
            <!-- Upload Area -->
            <div v-if="!imagePreview" class="space-y-4">
                <div
                    class="rounded-lg border-2 border-dashed p-8 text-center transition-colors"
                    :class="isDragging ? 'border-primary bg-primary/5' : 'border-muted-foreground/25'"
                    @dragover="handleDragOver"
                    @dragleave="handleDragLeave"
                    @drop="handleDrop"
                >
                    <Upload class="mx-auto mb-4 h-12 w-12 text-muted-foreground" />
                    <p class="mb-2 text-sm text-muted-foreground">
                        {{ t('ui.medical_images.drag_drop') }}
                    </p>
                    <p class="mb-4 text-xs text-muted-foreground">
                        {{ t('ui.medical_images.supported_formats') }}
                    </p>
                    <Button type="button" variant="outline" @click="() => fileInputRef?.click()">
                        {{ t('ui.medical_images.browse_files') }}
                    </Button>
                    <input ref="fileInputRef" type="file" accept="image/jpeg,image/jpg,image/png" class="hidden" @change="handleFileSelect" />
                </div>
            </div>

            <!-- Image Preview -->
            <div v-else class="space-y-4">
                <div class="relative overflow-hidden rounded-lg border">
                    <img :src="imagePreview" alt="Preview" class="h-auto max-h-96 w-full bg-muted object-contain" />
                    <Button type="button" variant="destructive" size="icon" class="absolute right-2 top-2" @click="removeImage">
                        <X class="h-4 w-4" />
                    </Button>
                </div>

                <!-- Image Type Selection -->
                <div class="grid gap-2">
                    <Label for="image_type">{{ t('ui.medical_images.image_type') }}</Label>
                    <Select v-model="form.image_type">
                        <SelectTrigger id="image_type">
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem v-for="type in imageTypes" :key="type.value" :value="type.value">
                                <span class="flex items-center gap-2">
                                    <span>{{ type.icon }}</span>
                                    <span>{{ type.label }}</span>
                                </span>
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>

                <!-- Clinical Context -->
                <div class="grid gap-4 md:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="symptoms">{{ t('ui.medical_images.symptoms') }}</Label>
                        <Textarea id="symptoms" v-model="form.symptoms" :placeholder="t('ui.medical_images.symptoms_placeholder')" rows="3" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="clinical_question">{{ t('ui.medical_images.clinical_question') }}</Label>
                        <Textarea
                            id="clinical_question"
                            v-model="form.clinical_question"
                            :placeholder="t('ui.medical_images.clinical_question_placeholder')"
                            rows="3"
                        />
                    </div>
                </div>

                <!-- AI Analysis Button -->
                <Alert v-if="!isAnalyzing && !analysisResult" variant="default" class="bg-blue-50 dark:bg-blue-950/20">
                    <AlertCircle class="h-4 w-4" />
                    <AlertDescription>
                        {{ t('ui.medical_images.ai_disclaimer') }}
                    </AlertDescription>
                </Alert>

                <Button type="button" class="w-full" size="lg" :disabled="!canAnalyze" @click="analyzeImage">
                    <Loader2 v-if="isAnalyzing" class="mr-2 h-4 w-4 animate-spin" />
                    {{ isAnalyzing ? t('ui.medical_images.analyzing') : t('ui.medical_images.analyze_button') }}
                </Button>
            </div>

            <!-- Analysis Result (emitted to parent) -->
            <slot name="result" :analysis="analysisResult" />
        </CardContent>
    </Card>
</template>
