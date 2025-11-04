<script setup lang="ts">
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

interface Partner {
    id: number;
    name: string;
    type: string;
}

interface Patient {
    id: number;
    identifier: string;
    display_name: string;
}

const props = defineProps<{
    partner: Partner;
    patients: Patient[];
}>();

const form = useForm({
    patient_id: null as number | null,
    document_type: 'laboratory_result',
    title: '',
    description: '',
    test_date: '',
    document: null as File | null,
});

const fileInput = ref<HTMLInputElement | null>(null);
const selectedFileName = ref<string>('');

const documentTypes = [
    { value: 'laboratory_result', label: 'Résultat de laboratoire' },
    { value: 'imaging_result', label: "Résultat d'imagerie" },
    { value: 'pathology_report', label: 'Rapport de pathologie' },
    { value: 'other', label: 'Autre' },
];

const filteredPatients = ref(props.patients);
const patientSearch = ref('');

const searchPatients = () => {
    if (!patientSearch.value) {
        filteredPatients.value = props.patients;
        return;
    }

    const search = patientSearch.value.toLowerCase();
    filteredPatients.value = props.patients.filter(
        (p) => p.identifier.toLowerCase().includes(search) || p.display_name.toLowerCase().includes(search),
    );
};

const handleFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        form.document = target.files[0];
        selectedFileName.value = target.files[0].name;
    }
};

const submit = () => {
    form.post('/partners/upload', {
        forceFormData: true,
        onSuccess: () => {
            form.reset();
            selectedFileName.value = '';
            if (fileInput.value) {
                fileInput.value.value = '';
            }
        },
    });
};

const canSubmit = computed(() => {
    return form.patient_id && form.document_type && form.title && form.document && !form.processing;
});
</script>

<template>
    <div>
        <Head title="Téléverser des résultats" />

        <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
            <!-- Header -->
            <header class="bg-white shadow dark:bg-gray-800">
                <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Téléverser des résultats</h1>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                {{ partner.name }}
                            </p>
                        </div>
                        <div>
                            <Link href="/partners/dashboard">
                                <Button variant="outline"> Retour au tableau de bord </Button>
                            </Link>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
                <!-- RGPD Notice -->
                <Alert class="mb-6 border-blue-200 bg-blue-50 dark:border-blue-800 dark:bg-blue-900/20">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5 text-blue-600 dark:text-blue-400"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                        />
                    </svg>
                    <AlertDescription class="text-blue-800 dark:text-blue-200">
                        <strong>Protection RGPD:</strong> Les noms et adresses des patients ne sont pas visibles. Seuls les identifiants patients
                        (numéro d'assurance ou ID) sont affichés. Toutes les données sont chiffrées.
                    </AlertDescription>
                </Alert>

                <Card>
                    <CardHeader>
                        <CardTitle>Formulaire de téléversement</CardTitle>
                        <CardDescription> Remplissez tous les champs pour soumettre les résultats du patient </CardDescription>
                    </CardHeader>

                    <CardContent>
                        <form @submit.prevent="submit" class="space-y-6">
                            <!-- Patient Selection -->
                            <div class="space-y-2">
                                <Label for="patient-search">
                                    Patient
                                    <span class="text-red-500">*</span>
                                </Label>
                                <Input
                                    id="patient-search"
                                    v-model="patientSearch"
                                    type="text"
                                    placeholder="Rechercher par ID ou numéro d'assurance..."
                                    @input="searchPatients"
                                    class="mb-2"
                                />
                                <Select v-model="form.patient_id" required>
                                    <SelectTrigger>
                                        <SelectValue placeholder="Sélectionner un patient" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="patient in filteredPatients" :key="patient.id" :value="patient.id">
                                            {{ patient.display_name }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    Les informations personnelles (nom, adresse) sont masquées pour la protection des données
                                </p>
                                <p v-if="form.errors.patient_id" class="text-sm text-red-600 dark:text-red-400">
                                    {{ form.errors.patient_id }}
                                </p>
                            </div>

                            <!-- Document Type -->
                            <div class="space-y-2">
                                <Label for="document-type">
                                    Type de document
                                    <span class="text-red-500">*</span>
                                </Label>
                                <Select v-model="form.document_type" required>
                                    <SelectTrigger>
                                        <SelectValue placeholder="Sélectionner le type" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="type in documentTypes" :key="type.value" :value="type.value">
                                            {{ type.label }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <p v-if="form.errors.document_type" class="text-sm text-red-600 dark:text-red-400">
                                    {{ form.errors.document_type }}
                                </p>
                            </div>

                            <!-- Title -->
                            <div class="space-y-2">
                                <Label for="title">
                                    Titre du document
                                    <span class="text-red-500">*</span>
                                </Label>
                                <Input
                                    id="title"
                                    v-model="form.title"
                                    type="text"
                                    placeholder="Ex: Analyse sanguine complète"
                                    required
                                    :disabled="form.processing"
                                />
                                <p v-if="form.errors.title" class="text-sm text-red-600 dark:text-red-400">
                                    {{ form.errors.title }}
                                </p>
                            </div>

                            <!-- Test Date -->
                            <div class="space-y-2">
                                <Label for="test-date">Date du test</Label>
                                <Input
                                    id="test-date"
                                    v-model="form.test_date"
                                    type="date"
                                    :max="new Date().toISOString().split('T')[0]"
                                    :disabled="form.processing"
                                />
                                <p v-if="form.errors.test_date" class="text-sm text-red-600 dark:text-red-400">
                                    {{ form.errors.test_date }}
                                </p>
                            </div>

                            <!-- Description -->
                            <div class="space-y-2">
                                <Label for="description">Description (optionnel)</Label>
                                <Textarea
                                    id="description"
                                    v-model="form.description"
                                    placeholder="Notes supplémentaires sur les résultats..."
                                    :disabled="form.processing"
                                    rows="4"
                                />
                                <p v-if="form.errors.description" class="text-sm text-red-600 dark:text-red-400">
                                    {{ form.errors.description }}
                                </p>
                            </div>

                            <!-- File Upload -->
                            <div class="space-y-2">
                                <Label for="document">
                                    Document
                                    <span class="text-red-500">*</span>
                                </Label>
                                <div class="flex items-center gap-4">
                                    <Button type="button" variant="outline" @click="fileInput?.click()" :disabled="form.processing">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="mr-2 h-5 w-5"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"
                                            />
                                        </svg>
                                        Choisir un fichier
                                    </Button>
                                    <span v-if="selectedFileName" class="text-sm text-gray-600 dark:text-gray-400">
                                        {{ selectedFileName }}
                                    </span>
                                    <input ref="fileInput" type="file" accept=".pdf,.jpg,.jpeg,.png" class="hidden" @change="handleFileChange" />
                                </div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Formats acceptés: PDF, JPG, PNG (max 10 MB)</p>
                                <p v-if="form.errors.document" class="text-sm text-red-600 dark:text-red-400">
                                    {{ form.errors.document }}
                                </p>
                            </div>

                            <!-- Submit -->
                            <div class="flex items-center justify-between border-t pt-4">
                                <Link href="/partners/dashboard">
                                    <Button type="button" variant="outline" :disabled="form.processing"> Annuler </Button>
                                </Link>

                                <Button type="submit" :disabled="!canSubmit">
                                    <span v-if="form.processing">Téléversement...</span>
                                    <span v-else>Téléverser les résultats</span>
                                </Button>
                            </div>
                        </form>
                    </CardContent>
                </Card>

                <!-- Info Card -->
                <Card class="mt-6 border-green-200 bg-green-50 dark:border-green-800 dark:bg-green-900/20">
                    <CardContent class="pt-6">
                        <div class="flex items-start gap-3">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="mt-0.5 h-5 w-5 text-green-600 dark:text-green-400"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>
                            <div class="text-sm text-green-800 dark:text-green-200">
                                <p class="mb-1 font-semibold">Après le téléversement</p>
                                <ul class="list-inside list-disc space-y-1">
                                    <li>Le patient recevra une notification par email</li>
                                    <li>Le document sera accessible dans le profil du patient</li>
                                    <li>Le médecin traitant sera automatiquement notifié</li>
                                    <li>L'administrateur aura accès au document</li>
                                </ul>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </main>
        </div>
    </div>
</template>
