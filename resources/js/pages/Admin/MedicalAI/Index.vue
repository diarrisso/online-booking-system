<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Activity, AlertCircle, Brain, ClipboardList, FileText, Loader2, PillBottle, TrendingUp, Users } from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface Patient {
    id: number;
    first_name: string;
    last_name: string;
    email: string;
    date_of_birth: string;
    age: number;
}

interface Props {
    patients: Patient[];
    ai_enabled: boolean;
    ai_provider: string;
    ai_model: string;
}

const props = defineProps<Props>();

const activeTab = ref('patient-analysis');
const loading = ref(false);
const result = ref<any>(null);
const error = ref<string | null>(null);

// Patient Analysis
const selectedPatientId = ref<number | null>(null);

// Report Generation
const reportPatientId = ref<number | null>(null);
const reportType = ref<string>('comprehensive');
const reportStartDate = ref<string>('');
const reportEndDate = ref<string>('');

// Drug Interactions
const medications = ref<{ name: string }[]>([{ name: '' }, { name: '' }]);

// Diagnostic Suggestion
const symptoms = ref<string>('');
const patientHistory = ref<string>('');

// Handover Summary
const handoverPatientId = ref<number | null>(null);
const handoverPurpose = ref<string>('referral');

// Trend Analysis
const trendsPatientId = ref<number | null>(null);
const trendsParameter = ref<string>('');

const aiStatusBadge = computed(() => {
    return props.ai_enabled
        ? { variant: 'success', label: 'Activé', color: 'text-green-600' }
        : { variant: 'destructive', label: 'Désactivé', color: 'text-red-600' };
});

const analyzePatient = async () => {
    if (!selectedPatientId.value) {
        error.value = 'Veuillez sélectionner un patient';
        return;
    }

    loading.value = true;
    error.value = null;
    result.value = null;

    try {
        const response = await fetch(route('admin.medical-ai.analyze-patient'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            body: JSON.stringify({
                patient_id: selectedPatientId.value,
            }),
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || "Erreur lors de l'analyse");
        }

        result.value = data;
    } catch (err: any) {
        error.value = err.message;
    } finally {
        loading.value = false;
    }
};

const generateReport = async () => {
    if (!reportPatientId.value) {
        error.value = 'Veuillez sélectionner un patient';
        return;
    }

    loading.value = true;
    error.value = null;
    result.value = null;

    try {
        const response = await fetch(route('admin.medical-ai.generate-report'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            body: JSON.stringify({
                patient_id: reportPatientId.value,
                type: reportType.value,
                start_date: reportStartDate.value || undefined,
                end_date: reportEndDate.value || undefined,
            }),
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || 'Erreur lors de la génération du rapport');
        }

        result.value = data;
    } catch (err: any) {
        error.value = err.message;
    } finally {
        loading.value = false;
    }
};

const detectInteractions = async () => {
    const validMeds = medications.value.filter((m) => m.name.trim() !== '');

    if (validMeds.length < 2) {
        error.value = 'Veuillez saisir au moins 2 médicaments';
        return;
    }

    loading.value = true;
    error.value = null;
    result.value = null;

    try {
        const response = await fetch(route('admin.medical-ai.detect-interactions'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            body: JSON.stringify({
                medications: validMeds,
            }),
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || 'Erreur lors de la détection des interactions');
        }

        result.value = data;
    } catch (err: any) {
        error.value = err.message;
    } finally {
        loading.value = false;
    }
};

const suggestDiagnostic = async () => {
    if (!symptoms.value.trim()) {
        error.value = 'Veuillez saisir des symptômes';
        return;
    }

    loading.value = true;
    error.value = null;
    result.value = null;

    try {
        const response = await fetch(route('admin.medical-ai.suggest-diagnostic'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            body: JSON.stringify({
                symptoms: symptoms.value,
                patient_history: patientHistory.value ? JSON.parse(patientHistory.value) : undefined,
            }),
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || 'Erreur lors de la suggestion diagnostique');
        }

        result.value = data;
    } catch (err: any) {
        error.value = err.message;
    } finally {
        loading.value = false;
    }
};

const generateHandover = async () => {
    if (!handoverPatientId.value) {
        error.value = 'Veuillez sélectionner un patient';
        return;
    }

    loading.value = true;
    error.value = null;
    result.value = null;

    try {
        const response = await fetch(route('admin.medical-ai.generate-handover'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            body: JSON.stringify({
                patient_id: handoverPatientId.value,
                purpose: handoverPurpose.value,
            }),
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || 'Erreur lors de la génération du résumé');
        }

        result.value = data;
    } catch (err: any) {
        error.value = err.message;
    } finally {
        loading.value = false;
    }
};

const analyzeTrends = async () => {
    if (!trendsPatientId.value || !trendsParameter.value) {
        error.value = 'Veuillez remplir tous les champs';
        return;
    }

    loading.value = true;
    error.value = null;
    result.value = null;

    try {
        const response = await fetch(route('admin.medical-ai.analyze-trends'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            body: JSON.stringify({
                patient_id: trendsPatientId.value,
                parameter: trendsParameter.value,
            }),
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || "Erreur lors de l'analyse des tendances");
        }

        result.value = data;
    } catch (err: any) {
        error.value = err.message;
    } finally {
        loading.value = false;
    }
};

const addMedication = () => {
    medications.value.push({ name: '' });
};

const removeMedication = (index: number) => {
    medications.value.splice(index, 1);
};
</script>

<template>
    <AppLayout>
        <Head title="Assistant Médical IA" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Assistant Médical IA</h1>
                    <p class="mt-2 text-muted-foreground">Analyses et insights médicaux alimentés par l'intelligence artificielle</p>
                </div>

                <div class="flex items-center gap-4">
                    <Badge :variant="aiStatusBadge.variant as any" class="px-3 py-1">
                        <Brain class="mr-2 h-4 w-4" />
                        {{ aiStatusBadge.label }}
                    </Badge>
                    <div class="text-right text-sm">
                        <div class="font-medium">{{ ai_provider }}</div>
                        <div class="text-muted-foreground">{{ ai_model }}</div>
                    </div>
                </div>
            </div>

            <!-- AI Disabled Warning -->
            <Card v-if="!ai_enabled" class="border-orange-200 bg-orange-50 dark:border-orange-900 dark:bg-orange-950/30">
                <CardContent class="pt-6">
                    <div class="flex items-center gap-3">
                        <AlertCircle class="h-5 w-5 text-orange-600" />
                        <div>
                            <p class="font-medium text-orange-900 dark:text-orange-100">Fonctionnalités IA désactivées</p>
                            <p class="mt-1 text-sm text-orange-700 dark:text-orange-300">
                                Configurez votre clé API dans le fichier <code class="rounded bg-orange-100 px-1 dark:bg-orange-900">.env</code> et
                                définissez
                                <code class="rounded bg-orange-100 px-1 dark:bg-orange-900">AI_ENABLED=true</code>
                            </p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Main Content -->
            <Tabs v-model="activeTab" class="space-y-6">
                <TabsList class="grid w-full grid-cols-6">
                    <TabsTrigger value="patient-analysis">
                        <Users class="mr-2 h-4 w-4" />
                        Analyse Patient
                    </TabsTrigger>
                    <TabsTrigger value="reports">
                        <FileText class="mr-2 h-4 w-4" />
                        Rapports
                    </TabsTrigger>
                    <TabsTrigger value="interactions">
                        <PillBottle class="mr-2 h-4 w-4" />
                        Interactions
                    </TabsTrigger>
                    <TabsTrigger value="diagnostic">
                        <ClipboardList class="mr-2 h-4 w-4" />
                        Diagnostic
                    </TabsTrigger>
                    <TabsTrigger value="handover">
                        <Activity class="mr-2 h-4 w-4" />
                        Transmission
                    </TabsTrigger>
                    <TabsTrigger value="trends">
                        <TrendingUp class="mr-2 h-4 w-4" />
                        Tendances
                    </TabsTrigger>
                </TabsList>

                <!-- Patient Analysis Tab -->
                <TabsContent value="patient-analysis" class="space-y-4">
                    <Card>
                        <CardHeader>
                            <CardTitle>Analyse Complète du Dossier Patient</CardTitle>
                            <CardDescription>Analyse IA des antécédents, traitements et facteurs de risque</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="space-y-2">
                                <Label for="patient-select">Sélectionner un Patient</Label>
                                <Select v-model="selectedPatientId">
                                    <SelectTrigger id="patient-select">
                                        <SelectValue placeholder="Choisir un patient..." />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="patient in patients" :key="patient.id" :value="patient.id">
                                            {{ patient.first_name }} {{ patient.last_name }} ({{ patient.age }} ans)
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>

                            <Button @click="analyzePatient" :disabled="loading || !ai_enabled" class="w-full">
                                <Loader2 v-if="loading" class="mr-2 h-4 w-4 animate-spin" />
                                <Brain v-else class="mr-2 h-4 w-4" />
                                Analyser le Dossier
                            </Button>
                        </CardContent>
                    </Card>

                    <!-- Results -->
                    <Card v-if="error" class="border-red-200 bg-red-50 dark:border-red-900 dark:bg-red-950/30">
                        <CardContent class="pt-6">
                            <div class="flex items-center gap-3">
                                <AlertCircle class="h-5 w-5 text-red-600" />
                                <p class="text-red-900 dark:text-red-100">{{ error }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <Card v-if="result && result.analysis">
                        <CardHeader>
                            <CardTitle>Résultats de l'Analyse</CardTitle>
                            <CardDescription>Patient: {{ result.patient?.name }}</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div v-if="result.analysis.summary">
                                <h3 class="mb-2 font-semibold">Résumé</h3>
                                <p class="text-sm text-muted-foreground">{{ result.analysis.summary }}</p>
                            </div>

                            <div v-if="result.analysis.chronic_conditions?.length">
                                <h3 class="mb-2 font-semibold">Conditions Chroniques</h3>
                                <ul class="list-inside list-disc text-sm text-muted-foreground">
                                    <li v-for="(condition, idx) in result.analysis.chronic_conditions" :key="idx">{{ condition }}</li>
                                </ul>
                            </div>

                            <div v-if="result.analysis.risk_factors?.length">
                                <h3 class="mb-2 font-semibold">Facteurs de Risque</h3>
                                <ul class="list-inside list-disc text-sm text-muted-foreground">
                                    <li v-for="(factor, idx) in result.analysis.risk_factors" :key="idx">{{ factor }}</li>
                                </ul>
                            </div>

                            <div v-if="result.analysis.medication_review">
                                <h3 class="mb-2 font-semibold">Revue Médicamenteuse</h3>
                                <p class="text-sm text-muted-foreground">{{ result.analysis.medication_review }}</p>
                            </div>

                            <div v-if="result.analysis.recommendations?.length">
                                <h3 class="mb-2 font-semibold">Recommandations</h3>
                                <ul class="list-inside list-disc text-sm text-muted-foreground">
                                    <li v-for="(rec, idx) in result.analysis.recommendations" :key="idx">{{ rec }}</li>
                                </ul>
                            </div>

                            <div v-if="result.analysis.alerts?.length">
                                <h3 class="mb-2 font-semibold text-red-600">Alertes Importantes</h3>
                                <ul class="list-inside list-disc text-sm text-red-600">
                                    <li v-for="(alert, idx) in result.analysis.alerts" :key="idx">{{ alert }}</li>
                                </ul>
                            </div>
                        </CardContent>
                    </Card>
                </TabsContent>

                <!-- Reports Tab -->
                <TabsContent value="reports" class="space-y-4">
                    <Card>
                        <CardHeader>
                            <CardTitle>Génération de Rapport Médical</CardTitle>
                            <CardDescription>Rapport automatique basé sur le dossier patient</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="grid gap-4 md:grid-cols-2">
                                <div class="space-y-2">
                                    <Label>Patient</Label>
                                    <Select v-model="reportPatientId">
                                        <SelectTrigger>
                                            <SelectValue placeholder="Choisir un patient..." />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem v-for="patient in patients" :key="patient.id" :value="patient.id">
                                                {{ patient.first_name }} {{ patient.last_name }}
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                </div>

                                <div class="space-y-2">
                                    <Label>Type de Rapport</Label>
                                    <Select v-model="reportType">
                                        <SelectTrigger>
                                            <SelectValue />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="comprehensive">Complet</SelectItem>
                                            <SelectItem value="summary">Résumé</SelectItem>
                                            <SelectItem value="evolution">Évolution</SelectItem>
                                        </SelectContent>
                                    </Select>
                                </div>

                                <div class="space-y-2">
                                    <Label>Date Début (optionnel)</Label>
                                    <Input v-model="reportStartDate" type="date" />
                                </div>

                                <div class="space-y-2">
                                    <Label>Date Fin (optionnel)</Label>
                                    <Input v-model="reportEndDate" type="date" />
                                </div>
                            </div>

                            <Button @click="generateReport" :disabled="loading || !ai_enabled" class="w-full">
                                <Loader2 v-if="loading" class="mr-2 h-4 w-4 animate-spin" />
                                <FileText v-else class="mr-2 h-4 w-4" />
                                Générer le Rapport
                            </Button>
                        </CardContent>
                    </Card>

                    <Card v-if="error" class="border-red-200 bg-red-50 dark:border-red-900 dark:bg-red-950/30">
                        <CardContent class="pt-6">
                            <div class="flex items-center gap-3">
                                <AlertCircle class="h-5 w-5 text-red-600" />
                                <p class="text-red-900 dark:text-red-100">{{ error }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <Card v-if="result && result.report">
                        <CardHeader>
                            <CardTitle>Rapport Généré</CardTitle>
                            <CardDescription>Patient: {{ result.patient?.name }}</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div class="prose max-w-none whitespace-pre-wrap rounded bg-muted p-4 text-sm">{{ result.report }}</div>
                        </CardContent>
                    </Card>
                </TabsContent>

                <!-- Drug Interactions Tab -->
                <TabsContent value="interactions" class="space-y-4">
                    <Card>
                        <CardHeader>
                            <CardTitle>Détection d'Interactions Médicamenteuses</CardTitle>
                            <CardDescription>Analyse IA des interactions potentielles entre médicaments</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div v-for="(med, index) in medications" :key="index" class="flex gap-2">
                                <div class="flex-1 space-y-2">
                                    <Label>Médicament {{ index + 1 }}</Label>
                                    <Input v-model="med.name" placeholder="Nom du médicament..." />
                                </div>
                                <Button v-if="medications.length > 2" variant="outline" size="icon" @click="removeMedication(index)" class="mt-8">
                                    <AlertCircle class="h-4 w-4" />
                                </Button>
                            </div>

                            <div class="flex gap-2">
                                <Button variant="outline" @click="addMedication" class="flex-1"> Ajouter un médicament </Button>
                                <Button @click="detectInteractions" :disabled="loading || !ai_enabled" class="flex-1">
                                    <Loader2 v-if="loading" class="mr-2 h-4 w-4 animate-spin" />
                                    <PillBottle v-else class="mr-2 h-4 w-4" />
                                    Détecter les Interactions
                                </Button>
                            </div>
                        </CardContent>
                    </Card>

                    <Card v-if="error" class="border-red-200 bg-red-50 dark:border-red-900 dark:bg-red-950/30">
                        <CardContent class="pt-6">
                            <div class="flex items-center gap-3">
                                <AlertCircle class="h-5 w-5 text-red-600" />
                                <p class="text-red-900 dark:text-red-100">{{ error }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <Card v-if="result && result.interactions">
                        <CardHeader>
                            <CardTitle>Résultats de l'Analyse</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div class="prose max-w-none whitespace-pre-wrap text-sm">{{ JSON.stringify(result.interactions, null, 2) }}</div>
                        </CardContent>
                    </Card>
                </TabsContent>

                <!-- Diagnostic Suggestion Tab -->
                <TabsContent value="diagnostic" class="space-y-4">
                    <Card>
                        <CardHeader>
                            <CardTitle>Suggestion Diagnostique IA</CardTitle>
                            <CardDescription>Aide à la décision clinique basée sur les symptômes</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="space-y-2">
                                <Label>Symptômes</Label>
                                <Textarea v-model="symptoms" placeholder="Décrivez les symptômes du patient..." rows="5" class="resize-none" />
                            </div>

                            <div class="space-y-2">
                                <Label>Antécédents Médicaux (JSON, optionnel)</Label>
                                <Textarea
                                    v-model="patientHistory"
                                    placeholder='{"allergies": [], "medications": []}'
                                    rows="3"
                                    class="resize-none font-mono text-xs"
                                />
                            </div>

                            <Button @click="suggestDiagnostic" :disabled="loading || !ai_enabled" class="w-full">
                                <Loader2 v-if="loading" class="mr-2 h-4 w-4 animate-spin" />
                                <ClipboardList v-else class="mr-2 h-4 w-4" />
                                Suggérer un Diagnostic
                            </Button>
                        </CardContent>
                    </Card>

                    <Card v-if="error" class="border-red-200 bg-red-50 dark:border-red-900 dark:bg-red-950/30">
                        <CardContent class="pt-6">
                            <div class="flex items-center gap-3">
                                <AlertCircle class="h-5 w-5 text-red-600" />
                                <p class="text-red-900 dark:text-red-100">{{ error }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <Card v-if="result && result.suggestions">
                        <CardHeader>
                            <CardTitle>Suggestions Diagnostiques</CardTitle>
                            <CardDescription class="text-orange-600">⚠️ Ceci est une aide à la décision, pas un diagnostic médical</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div class="prose max-w-none whitespace-pre-wrap text-sm">{{ JSON.stringify(result.suggestions, null, 2) }}</div>
                        </CardContent>
                    </Card>
                </TabsContent>

                <!-- Handover Summary Tab -->
                <TabsContent value="handover" class="space-y-4">
                    <Card>
                        <CardHeader>
                            <CardTitle>Résumé de Transmission</CardTitle>
                            <CardDescription>Génération automatique de résumé pour référence ou transfert</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="grid gap-4 md:grid-cols-2">
                                <div class="space-y-2">
                                    <Label>Patient</Label>
                                    <Select v-model="handoverPatientId">
                                        <SelectTrigger>
                                            <SelectValue placeholder="Choisir un patient..." />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem v-for="patient in patients" :key="patient.id" :value="patient.id">
                                                {{ patient.first_name }} {{ patient.last_name }}
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                </div>

                                <div class="space-y-2">
                                    <Label>Type</Label>
                                    <Select v-model="handoverPurpose">
                                        <SelectTrigger>
                                            <SelectValue />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="referral">Référence à un spécialiste</SelectItem>
                                            <SelectItem value="transfer">Transfert de soin</SelectItem>
                                        </SelectContent>
                                    </Select>
                                </div>
                            </div>

                            <Button @click="generateHandover" :disabled="loading || !ai_enabled" class="w-full">
                                <Loader2 v-if="loading" class="mr-2 h-4 w-4 animate-spin" />
                                <Activity v-else class="mr-2 h-4 w-4" />
                                Générer le Résumé
                            </Button>
                        </CardContent>
                    </Card>

                    <Card v-if="error" class="border-red-200 bg-red-50 dark:border-red-900 dark:bg-red-950/30">
                        <CardContent class="pt-6">
                            <div class="flex items-center gap-3">
                                <AlertCircle class="h-5 w-5 text-red-600" />
                                <p class="text-red-900 dark:text-red-100">{{ error }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <Card v-if="result && result.summary">
                        <CardHeader>
                            <CardTitle>Résumé Généré</CardTitle>
                            <CardDescription
                                >Patient: {{ result.patient?.name }} • Type:
                                {{ result.purpose === 'referral' ? 'Référence' : 'Transfert' }}</CardDescription
                            >
                        </CardHeader>
                        <CardContent>
                            <div class="prose max-w-none whitespace-pre-wrap rounded bg-muted p-4 text-sm">{{ result.summary }}</div>
                        </CardContent>
                    </Card>
                </TabsContent>

                <!-- Trends Analysis Tab -->
                <TabsContent value="trends" class="space-y-4">
                    <Card>
                        <CardHeader>
                            <CardTitle>Analyse de Tendances</CardTitle>
                            <CardDescription>Évolution des paramètres vitaux et résultats de laboratoire</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="grid gap-4 md:grid-cols-2">
                                <div class="space-y-2">
                                    <Label>Patient</Label>
                                    <Select v-model="trendsPatientId">
                                        <SelectTrigger>
                                            <SelectValue placeholder="Choisir un patient..." />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem v-for="patient in patients" :key="patient.id" :value="patient.id">
                                                {{ patient.first_name }} {{ patient.last_name }}
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                </div>

                                <div class="space-y-2">
                                    <Label>Paramètre</Label>
                                    <Input v-model="trendsParameter" placeholder="Ex: Tension artérielle, Glycémie..." />
                                </div>
                            </div>

                            <Button @click="analyzeTrends" :disabled="loading || !ai_enabled" class="w-full">
                                <Loader2 v-if="loading" class="mr-2 h-4 w-4 animate-spin" />
                                <TrendingUp v-else class="mr-2 h-4 w-4" />
                                Analyser les Tendances
                            </Button>
                        </CardContent>
                    </Card>

                    <Card v-if="error" class="border-red-200 bg-red-50 dark:border-red-900 dark:bg-red-950/30">
                        <CardContent class="pt-6">
                            <div class="flex items-center gap-3">
                                <AlertCircle class="h-5 w-5 text-red-600" />
                                <p class="text-red-900 dark:text-red-100">{{ error }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <Card v-if="result && result.trends">
                        <CardHeader>
                            <CardTitle>Analyse des Tendances</CardTitle>
                            <CardDescription>Patient: {{ result.patient?.name }} • Paramètre: {{ result.parameter }}</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div class="prose max-w-none whitespace-pre-wrap text-sm">{{ JSON.stringify(result.trends, null, 2) }}</div>
                        </CardContent>
                    </Card>
                </TabsContent>
            </Tabs>
        </div>
    </AppLayout>
</template>
