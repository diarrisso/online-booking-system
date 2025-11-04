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
import { Head, router } from '@inertiajs/vue3';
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
            throw new Error(data.error || 'Erreur lors de l\'analyse');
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
