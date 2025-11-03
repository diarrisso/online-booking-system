<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Separator } from '@/components/ui/separator';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { AlertCircle, Database, Download, FileDown, FileUp, PackageOpen, Upload } from 'lucide-vue-next';
import { ref } from 'vue';

const activeTab = ref<'export' | 'import'>('export');

// Export form
const exportModel = ref('patients');
const exportFormat = ref('xlsx');

// Import form
const importModel = ref('patients');
const importFile = ref<File | null>(null);
const importProgress = ref<any>(null);

// Full system import
const fullSystemFile = ref<File | null>(null);
const fullSystemProgress = ref<any>(null);

const models = {
    patients: { label: 'Patients', exportable: true, importable: true, template: true },
    appointments: { label: 'Rendez-vous', exportable: true, importable: true, template: true },
    doctors: { label: 'Médecins', exportable: true, importable: true, template: true },
    consultations: { label: 'Consultations', exportable: true, importable: true, template: true },
    prescriptions: { label: 'Ordonnances', exportable: true, importable: true, template: true },
    invoices: { label: 'Factures', exportable: true, importable: true, template: true },
};

const handleExport = () => {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = route('admin.data-management.export');
    form.target = '_blank';

    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    form.appendChild(csrfInput);

    const modelInput = document.createElement('input');
    modelInput.type = 'hidden';
    modelInput.name = 'model';
    modelInput.value = exportModel.value;
    form.appendChild(modelInput);

    const formatInput = document.createElement('input');
    formatInput.type = 'hidden';
    formatInput.name = 'format';
    formatInput.value = exportFormat.value;
    form.appendChild(formatInput);

    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
};

const handleFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files.length > 0) {
        importFile.value = target.files[0];
    }
};

const handleImport = async () => {
    if (!importFile.value) {
        alert('Veuillez sélectionner un fichier');
        return;
    }

    const formData = new FormData();
    formData.append('model', importModel.value);
    formData.append('file', importFile.value);
    formData.append('_token', document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '');

    try {
        const response = await fetch(route('admin.data-management.import'), {
            method: 'POST',
            body: formData,
        });

        const result = await response.json();

        if (result.success) {
            importProgress.value = result.data;
            alert(`Import réussi! ${result.data.imported} lignes importées, ${result.data.skipped} ignorées`);
            importFile.value = null;
            (document.querySelector('input[type="file"]') as HTMLInputElement).value = '';
        } else {
            alert(`Erreur: ${result.message}`);
        }
    } catch (error) {
        alert('Erreur lors de l\'import');
        console.error(error);
    }
};

const downloadTemplate = () => {
    window.location.href = route('admin.data-management.download-template', { model: importModel.value });
};

// Full System Export (ZIP backup)
const handleExportAll = () => {
    window.location.href = route('admin.data-management.export-all');
};

// Full System Import (ZIP restore)
const handleFullSystemFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files.length > 0) {
        fullSystemFile.value = target.files[0];
    }
};

const handleImportAll = async () => {
    if (!fullSystemFile.value) {
        alert('Veuillez sélectionner un fichier ZIP de backup');
        return;
    }

    if (!confirm('Attention! Cette opération va importer toutes les données du système. Êtes-vous sûr de vouloir continuer?')) {
        return;
    }

    const formData = new FormData();
    formData.append('file', fullSystemFile.value);
    formData.append('_token', document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '');

    try {
        const response = await fetch(route('admin.data-management.import-all'), {
            method: 'POST',
            body: formData,
        });

        const result = await response.json();

        if (result.success) {
            fullSystemProgress.value = result.data;
            alert('Import complet réussi!');
            fullSystemFile.value = null;
            (document.querySelector('#full-system-file') as HTMLInputElement).value = '';
        } else {
            alert(`Erreur: ${result.message}`);
        }
    } catch (error) {
        alert('Erreur lors de l\'import du backup complet');
        console.error(error);
    }
};
</script>

<template>
    <Head title="Import & Export" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Gestion des Données</h1>
                <p class="text-muted-foreground">Import et export des données en masse</p>
            </div>

            <!-- Full System Backup/Restore Section -->
            <Card class="border-2 border-primary/20 bg-primary/5">
                <CardHeader>
                    <div class="flex items-center gap-3">
                        <Database class="h-8 w-8 text-primary" />
                        <div>
                            <CardTitle class="text-xl">Backup Complet du Système</CardTitle>
                            <CardDescription>Exportez ou importez toutes les données en une seule opération</CardDescription>
                        </div>
                    </div>
                </CardHeader>
                <CardContent>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <!-- Export All -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-2">
                                <PackageOpen class="h-5 w-5" />
                                <h3 class="font-semibold">Exporter Tout</h3>
                            </div>
                            <p class="text-sm text-muted-foreground">
                                Téléchargez un fichier ZIP contenant tous les modèles (patients, rendez-vous, médecins, consultations, prescriptions, factures)
                            </p>
                            <Button @click="handleExportAll" class="w-full" variant="default">
                                <Download class="mr-2 h-4 w-4" />
                                Télécharger Backup Complet (.zip)
                            </Button>
                        </div>

                        <!-- Import All -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-2">
                                <Upload class="h-5 w-5" />
                                <h3 class="font-semibold">Importer Tout</h3>
                            </div>
                            <p class="text-sm text-muted-foreground">
                                Restaurez toutes les données depuis un fichier ZIP de backup complet
                            </p>
                            <Input id="full-system-file" type="file" accept=".zip" @change="handleFullSystemFileChange" class="cursor-pointer" />
                            <Button @click="handleImportAll" :disabled="!fullSystemFile" class="w-full" variant="destructive">
                                <Upload class="mr-2 h-4 w-4" />
                                Restaurer depuis Backup
                            </Button>

                            <div v-if="fullSystemProgress" class="rounded-lg border p-3 text-xs">
                                <h4 class="font-medium text-sm mb-2">Résultats de la Restauration</h4>
                                <div class="space-y-1">
                                    <div v-for="(stats, model) in fullSystemProgress" :key="model" class="flex justify-between">
                                        <span class="capitalize">{{ model }}:</span>
                                        <span v-if="stats.error" class="text-red-600">❌ {{ stats.error }}</span>
                                        <span v-else class="text-green-600">✅ {{ stats.imported }} importés, {{ stats.skipped }} ignorés</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <Separator />

            <!-- Tabs -->
            <div class="flex gap-2 border-b">
                <button
                    @click="activeTab = 'export'"
                    :class="[
                        'px-4 py-2 font-medium transition-colors',
                        activeTab === 'export'
                            ? 'border-b-2 border-primary text-primary'
                            : 'text-muted-foreground hover:text-foreground',
                    ]"
                >
                    <Download class="mr-2 inline h-4 w-4" />
                    Exporter
                </button>
                <button
                    @click="activeTab = 'import'"
                    :class="[
                        'px-4 py-2 font-medium transition-colors',
                        activeTab === 'import'
                            ? 'border-b-2 border-primary text-primary'
                            : 'text-muted-foreground hover:text-foreground',
                    ]"
                >
                    <Upload class="mr-2 inline h-4 w-4" />
                    Importer
                </button>
            </div>

            <!-- Export Tab -->
            <div v-if="activeTab === 'export'" class="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle>Exporter des Données</CardTitle>
                        <CardDescription>Téléchargez vos données au format Excel ou CSV</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="export-model">Type de Données</Label>
                                <Select v-model="exportModel">
                                    <SelectTrigger>
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="(info, key) in models" :key="key" :value="key" :disabled="!info.exportable">
                                            {{ info.label }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>

                            <div class="space-y-2">
                                <Label for="export-format">Format</Label>
                                <Select v-model="exportFormat">
                                    <SelectTrigger>
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="xlsx">Excel (.xlsx)</SelectItem>
                                        <SelectItem value="csv">CSV (.csv)</SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                        </div>

                        <div class="rounded-lg bg-blue-50 p-4 dark:bg-blue-950">
                            <div class="flex gap-2">
                                <AlertCircle class="h-5 w-5 text-blue-600" />
                                <div class="text-sm text-blue-900 dark:text-blue-100">
                                    <p class="font-medium">Note de sécurité</p>
                                    <p class="mt-1">L'export des données est audité et enregistré dans les logs système.</p>
                                </div>
                            </div>
                        </div>

                        <Button @click="handleExport" class="w-full">
                            <FileDown class="mr-2 h-4 w-4" />
                            Télécharger l'Export
                        </Button>
                    </CardContent>
                </Card>
            </div>

            <!-- Import Tab -->
            <div v-if="activeTab === 'import'" class="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle>Importer des Données</CardTitle>
                        <CardDescription>Importez des données depuis un fichier Excel ou CSV</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="import-model">Type de Données</Label>
                            <Select v-model="importModel">
                                <SelectTrigger>
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="(info, key) in models" :key="key" :value="key" :disabled="!info.importable">
                                        {{ info.label }}
                                        <span v-if="!info.importable" class="ml-2 text-xs text-muted-foreground">(non disponible)</span>
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <Separator />

                        <div class="space-y-2">
                            <Label for="import-file">Fichier à Importer</Label>
                            <Input id="import-file" type="file" accept=".xlsx,.csv,.xls" @change="handleFileChange" />
                            <p class="text-sm text-muted-foreground">Formats acceptés: .xlsx, .csv, .xls (max 10MB)</p>
                        </div>

                        <div v-if="models[importModel as keyof typeof models]?.template" class="rounded-lg bg-green-50 p-4 dark:bg-green-950">
                            <p class="text-sm text-green-900 dark:text-green-100">
                                <strong>Nouveau?</strong> Téléchargez le modèle Excel pour voir le format requis.
                            </p>
                            <Button @click="downloadTemplate" variant="outline" size="sm" class="mt-2">
                                <Download class="mr-2 h-3 w-3" />
                                Télécharger le Modèle
                            </Button>
                        </div>

                        <div class="rounded-lg bg-orange-50 p-4 dark:bg-orange-950">
                            <div class="flex gap-2">
                                <AlertCircle class="h-5 w-5 text-orange-600" />
                                <div class="text-sm text-orange-900 dark:text-orange-100">
                                    <p class="font-medium">Attention</p>
                                    <ul class="ml-4 mt-1 list-disc space-y-1">
                                        <li>L'import peut prendre du temps pour de gros fichiers</li>
                                        <li>Les données existantes ne seront pas écrasées</li>
                                        <li>Les doublons seront ignorés</li>
                                        <li>Toutes les erreurs seront rapportées</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <Button @click="handleImport" :disabled="!importFile" class="w-full">
                            <FileUp class="mr-2 h-4 w-4" />
                            Lancer l'Import
                        </Button>

                        <div v-if="importProgress" class="rounded-lg border p-4">
                            <h3 class="font-medium">Résultats de l'Import</h3>
                            <div class="mt-2 space-y-1 text-sm">
                                <p>✅ Lignes importées: <strong>{{ importProgress.imported }}</strong></p>
                                <p>⏭️ Lignes ignorées: <strong>{{ importProgress.skipped }}</strong></p>
                                <p v-if="importProgress.failures.length > 0" class="text-red-600">
                                    ❌ Erreurs: <strong>{{ importProgress.failures.length }}</strong>
                                </p>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
