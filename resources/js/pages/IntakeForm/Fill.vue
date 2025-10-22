<script setup lang="ts">
import { ref, onMounted, watch } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { useIntakeForm } from '@/composables/forms/useIntakeForm';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { RadioGroup, RadioGroupItem } from '@/components/ui/radio-group';
import { Checkbox } from '@/components/ui/checkbox';
import { Progress } from '@/components/ui/progress';
import { Badge } from '@/components/ui/badge';
import { ChevronLeft, ChevronRight, Trash2, Plus, Check } from 'lucide-vue-next';

interface Props {
    form: any;
    insurances: Array<{
        id: number;
        name: string;
        type: string;
    }>;
    token: string;
}

const props = defineProps<Props>();

const {
    form: intakeForm,
    currentStep,
    totalSteps,
    progressPercentage,
    isStep1Valid,
    isStep2Valid,
    isStep3Valid,
    isStep4Valid,
    isStep5Valid,
    canProceed,
    nextStep,
    previousStep,
    addMedicalHistory,
    removeMedicalHistory,
    addSurgicalHistory,
    removeSurgicalHistory,
    addFamilyHistory,
    removeFamilyHistory,
    saveToLocalStorage,
    loadFromLocalStorage,
    clearLocalStorage,
} = useIntakeForm(props.form);

const storageKey = ref(`intake-form-${props.token}`);

// Auto-save on changes
watch(() => intakeForm.data(), () => {
    saveToLocalStorage(storageKey.value);
}, { deep: true });

onMounted(() => {
    loadFromLocalStorage(storageKey.value);
});

const handleSubmit = () => {
    intakeForm.post(`/intake-form/${props.token}`, {
        onSuccess: () => {
            clearLocalStorage(storageKey.value);
        },
        onError: (errors) => {
            console.error('Validation errors:', errors);
        },
    });
};

const stepTitles = {
    1: 'Informations Personnelles',
    2: 'Informations Médicales',
    3: 'Motif de Consultation',
    4: 'Contact d\'Urgence & Assurance',
    5: 'Révision & Consentements',
};
