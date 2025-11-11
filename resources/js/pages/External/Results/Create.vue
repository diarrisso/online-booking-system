<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import PartnerLayout from '@/layouts/PartnerLayout.vue';
import { router, useForm } from '@inertiajs/vue3';
import { AlertCircle, ArrowLeft, FileText, Save, Upload } from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    patients: Array<{
        id: number;
        label: string;
    }>;
    doctors: Array<{
        id: number;
        name: string;
    }>;
}>();

const fileInput = ref<HTMLInputElement | null>(null);
const selectedFileName = ref<string>('');

const form = useForm({
    patient_id: '',
    prescription_id: '',
    test_type: '',
    test_name: '',
    test_date: '',
    result_date: '',
    pdf_file: null as File | null,
    comments: '',
    is_critical: false,
});

const handleFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        const file = target.files[0];

        // Validate PDF
        if (file.type !== 'application/pdf') {
            alert('Seuls les fichiers PDF sont acceptés.');
            return;
        }

        // Validate size (10MB)
        if (file.size > 10 * 1024 * 1024) {
            alert('Le fichier ne doit pas dépasser 10MB.');
            return;
        }

        form.pdf_file = file;
        selectedFileName.value = file.name;
    }
};

const triggerFileInput = () => {
    fileInput.value?.click();
};

const submit = () => {
    form.post(route('partner.results.store'), {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(route('partner.results.index'));
        },
    });
};

const goBack = () => {
    router.visit(route('partner.results.index'));
};
</script>

<template>
    <PartnerLayout title="Uploader un Résultat">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Button variant="ghost" size="icon" @click="goBack">
                    <ArrowLeft class="h-5 w-5" />
                </Button>
                <div>
                    <h2 class="text-3xl font-bold tracking-tight">Uploader un Résultat</h2>
                    <p class="text-muted-foreground">Ajouter un nouveau résultat d'analyse ou d'imagerie</p>
                </div>
            </div>

            <form @submit.prevent="submit">
                <div class="grid gap-6 lg:grid-cols-3">
                    <!-- Main Form Column -->
                    <div class="space-y-6 lg:col-span-2">
                        <!-- Patient & Prescription Card -->
                        <Card>
                            <CardHeader>
                                <CardTitle>Identification</CardTitle>
                                <CardDescription>Patient et prescription associée</CardDescription>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div>
                                    <Label for="patient_id" class="required">Patient</Label>
                                    <select
                                        id="patient_id"
                                        v-model="form.patient_id"
                                        required
                                        class="mt-1.5 w-full rounded-md border px-3 py-2 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                        :class="{ 'border-destructive': form.errors.patient_id }"
                                    >
                                        <option value="">Sélectionner un patient</option>
                                        <option v-for="patient in patients" :key="patient.id" :value="patient.id">
                                            {{ patient.label }}
                                        </option>
                                    </select>
                                    <p v-if="form.errors.patient_id" class="mt-1 text-sm text-destructive">{{ form.errors.patient_id }}</p>
                                    <p class="mt-1 text-xs text-amber-600">⚠️ Conformément au RGPD, seul l'ID du patient est visible</p>
                                </div>

                                <div>
                                    <Label for="prescription_id">Numéro de Prescription (optionnel)</Label>
                                    <Input
                                        id="prescription_id"
                                        v-model="form.prescription_id"
                                        type="number"
                                        placeholder="ID de la prescription si applicable"
                                        class="mt-1.5"
                                        :class="{ 'border-destructive': form.errors.prescription_id }"
                                    />
                                    <p v-if="form.errors.prescription_id" class="mt-1 text-sm text-destructive">{{ form.errors.prescription_id }}</p>
                                </div>
                            </CardContent>
                        </Card>

                        <!-- Test Information Card -->
                        <Card>
                            <CardHeader>
                                <CardTitle>Informations sur l'Analyse</CardTitle>
                                <CardDescription>Type et détails du test effectué</CardDescription>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div>
                                    <Label for="test_type" class="required">Type d'Analyse</Label>
                                    <select
                                        id="test_type"
                                        v-model="form.test_type"
                                        required
                                        class="mt-1.5 w-full rounded-md border px-3 py-2 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                        :class="{ 'border-destructive': form.errors.test_type }"
                                    >
                                        <option value="">Sélectionner un type</option>
                                        <option value="Biologie">Biologie</option>
                                        <option value="Hématologie">Hématologie</option>
                                        <option value="Biochimie">Biochimie</option>
                                        <option value="Microbiologie">Microbiologie</option>
                                        <option value="Immunologie">Immunologie</option>
                                        <option value="Radiologie">Radiologie</option>
                                        <option value="Scanner">Scanner (CT)</option>
                                        <option value="IRM">IRM</option>
                                        <option value="Échographie">Échographie</option>
                                        <option value="Mammographie">Mammographie</option>
                                        <option value="Autre">Autre</option>
                                    </select>
                                    <p v-if="form.errors.test_type" class="mt-1 text-sm text-destructive">{{ form.errors.test_type }}</p>
                                </div>

                                <div>
                                    <Label for="test_name" class="required">Nom de l'Analyse</Label>
                                    <Input
                                        id="test_name"
                                        v-model="form.test_name"
                                        required
                                        placeholder="ex: Hématologie complète, Scanner thoracique..."
                                        class="mt-1.5"
                                        :class="{ 'border-destructive': form.errors.test_name }"
                                    />
                                    <p v-if="form.errors.test_name" class="mt-1 text-sm text-destructive">{{ form.errors.test_name }}</p>
                                </div>

                                <div class="grid gap-4 md:grid-cols-2">
                                    <div>
                                        <Label for="test_date" class="required">Date du Test</Label>
                                        <Input
                                            id="test_date"
                                            v-model="form.test_date"
                                            type="date"
                                            required
                                            :max="new Date().toISOString().split('T')[0]"
                                            class="mt-1.5"
                                            :class="{ 'border-destructive': form.errors.test_date }"
                                        />
                                        <p v-if="form.errors.test_date" class="mt-1 text-sm text-destructive">{{ form.errors.test_date }}</p>
                                    </div>

                                    <div>
                                        <Label for="result_date" class="required">Date du Résultat</Label>
                                        <Input
                                            id="result_date"
                                            v-model="form.result_date"
                                            type="date"
                                            required
                                            :max="new Date().toISOString().split('T')[0]"
                                            class="mt-1.5"
                                            :class="{ 'border-destructive': form.errors.result_date }"
                                        />
                                        <p v-if="form.errors.result_date" class="mt-1 text-sm text-destructive">{{ form.errors.result_date }}</p>
                                    </div>
                                </div>

                                <div>
                                    <Label for="comments">Commentaires (optionnel)</Label>
                                    <Textarea
                                        id="comments"
                                        v-model="form.comments"
                                        placeholder="Remarques particulières..."
                                        rows="3"
                                        class="mt-1.5"
                                        :class="{ 'border-destructive': form.errors.comments }"
                                    />
                                    <p v-if="form.errors.comments" class="mt-1 text-sm text-destructive">{{ form.errors.comments }}</p>
                                </div>

                                <div class="flex items-center gap-2">
                                    <input
                                        id="is_critical"
                                        v-model="form.is_critical"
                                        type="checkbox"
                                        class="h-4 w-4 rounded border-gray-300 text-destructive focus:ring-destructive"
                                    />
                                    <Label for="is_critical" class="cursor-pointer text-sm font-normal">
                                        Marquer comme <strong>URGENT</strong> (résultat critique)
                                    </Label>
                                </div>
                            </CardContent>
                        </Card>
                    </div>

                    <!-- Sidebar Column -->
                    <div class="space-y-6">
                        <!-- PDF Upload Card -->
                        <Card>
                            <CardHeader>
                                <CardTitle>Fichier PDF</CardTitle>
                                <CardDescription>Résultat au format PDF</CardDescription>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <input ref="fileInput" type="file" accept="application/pdf" class="hidden" @change="handleFileChange" />

                                <div
                                    class="flex min-h-[200px] cursor-pointer flex-col items-center justify-center rounded-lg border-2 border-dashed border-muted-foreground/25 bg-muted/20 p-6 transition-colors hover:border-primary hover:bg-muted/30"
                                    :class="{ 'border-destructive': form.errors.pdf_file }"
                                    @click="triggerFileInput"
                                >
                                    <Upload class="mb-3 h-12 w-12 text-muted-foreground" />
                                    <p class="text-center text-sm font-medium">
                                        {{ selectedFileName || 'Cliquez pour uploader' }}
                                    </p>
                                    <p class="mt-1 text-center text-xs text-muted-foreground">PDF uniquement, max 10MB</p>
                                </div>

                                <p v-if="form.errors.pdf_file" class="text-sm text-destructive">{{ form.errors.pdf_file }}</p>

                                <div class="rounded-lg bg-blue-50 p-3 text-xs text-blue-800 dark:bg-blue-900/20 dark:text-blue-400">
                                    <div class="flex items-start gap-2">
                                        <FileText class="mt-0.5 h-4 w-4 flex-shrink-0" />
                                        <div>
                                            <p class="font-medium">Format requis</p>
                                            <ul class="mt-1 space-y-0.5">
                                                <li>• PDF uniquement</li>
                                                <li>• Taille max: 10MB</li>
                                                <li>• Lisible et de bonne qualité</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>

                        <!-- Actions Card -->
                        <Card class="border-primary/20 bg-primary/5">
                            <CardContent class="space-y-3 pt-6">
                                <Button type="submit" class="w-full" size="lg" :disabled="form.processing || !form.pdf_file">
                                    <Save class="mr-2 h-4 w-4" />
                                    {{ form.processing ? 'Upload en cours...' : 'Uploader le Résultat' }}
                                </Button>

                                <Button type="button" variant="outline" class="w-full" @click="goBack" :disabled="form.processing"> Annuler </Button>

                                <div class="rounded-lg bg-amber-50 p-3 text-sm text-amber-800 dark:bg-amber-900/20 dark:text-amber-400">
                                    <div class="flex items-start gap-2">
                                        <AlertCircle class="mt-0.5 h-4 w-4 flex-shrink-0" />
                                        <div>
                                            <p class="font-medium">Important</p>
                                            <p class="mt-1 text-xs">
                                                Une fois uploadé, le résultat sera automatiquement mis à disposition du cabinet médical.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    </div>
                </div>
            </form>
        </div>
    </PartnerLayout>
</template>

<style scoped>
.required::after {
    content: ' *';
    color: hsl(var(--destructive));
}
</style>
