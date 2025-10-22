<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import {
    Shield,
    Download,
    Trash2,
    FileText,
    Database,
    Lock,
    Search,
    AlertTriangle,
} from 'lucide-vue-next';

const searchPatientId = ref('');
const selectedPatient = ref<any>(null);

const exportForm = useForm({
    format: 'json',
});

const deleteForm = useForm({
    confirmation: '',
    reason: '',
});

const searchPatient = () => {
    // Implementation would fetch patient data
    console.log('Searching for patient:', searchPatientId.value);
};

const exportData = (patientId: number, format: string) => {
    exportForm.format = format;
    exportForm.post(route('admin.gdpr.export-data', patientId));
};

const deleteAccount = (patientId: number) => {
    if (deleteForm.confirmation !== 'DELETE') {
        alert('Veuillez taper DELETE pour confirmer la suppression');
        return;
    }

    if (confirm('ATTENTION: Cette action est IRRÉVERSIBLE. Voulez-vous vraiment continuer ?')) {
        deleteForm.post(route('admin.gdpr.delete-account', patientId), {
            onSuccess: () => {
                selectedPatient.value = null;
                deleteForm.reset();
            }
        });
    }
};
</script>

<template>
    <Head title="RGPD - Gestion des Données" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Gestion RGPD</h1>
                <p class="text-muted-foreground">
                    Conformité RGPD - Export et suppression des données patients
                </p>
            </div>

            <!-- Quick Access Cards -->
            <div class="grid gap-4 md:grid-cols-3">
                <Card class="cursor-pointer hover:bg-muted/50" @click="router.visit(route('admin.gdpr.processing-registry'))">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Registre des Traitements</CardTitle>
                        <Database class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <p class="text-xs text-muted-foreground">
                            Consulter le registre RGPD des traitements de données
                        </p>
                    </CardContent>
                </Card>

                <Card class="cursor-pointer hover:bg-muted/50" @click="router.visit(route('admin.gdpr.privacy-policy'))">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Politique de Confidentialité</CardTitle>
                        <FileText class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <p class="text-xs text-muted-foreground">
                            Consulter la politique de confidentialité RGPD
                        </p>
                    </CardContent>
                </Card>

                <Card class="cursor-pointer hover:bg-muted/50" @click="router.visit(route('admin.access-logs.index'))">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Logs d'Accès</CardTitle>
                        <Lock class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <p class="text-xs text-muted-foreground">
                            Traçabilité des accès aux données sensibles
                        </p>
                    </CardContent>
                </Card>
            </div>

            <!-- Patient Search Section -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Search class="h-5 w-5" />
                        Rechercher un Patient
                    </CardTitle>
                    <CardDescription>
                        Recherchez un patient pour exporter ou supprimer ses données
                    </CardDescription>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="flex gap-4">
                        <div class="flex-1">
                            <Input
                                v-model="searchPatientId"
                                placeholder="Nom, email ou numéro de patient..."
                                @keyup.enter="searchPatient"
                            />
                        </div>
                        <Button @click="searchPatient">
                            <Search class="mr-2 h-4 w-4" />
                            Rechercher
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Export Data Section -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Download class="h-5 w-5" />
                        Export des Données (Article 20 RGPD)
                    </CardTitle>
                    <CardDescription>
                        Droit à la portabilité des données - Exporter toutes les données d'un patient
                    </CardDescription>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="rounded-lg bg-blue-50 dark:bg-blue-950 p-4 border border-blue-200 dark:border-blue-800">
                        <p class="text-sm text-blue-800 dark:text-blue-200">
                            <Shield class="inline h-4 w-4 mr-1" />
                            L'export inclut : informations personnelles, rendez-vous, dossiers médicaux, ordonnances,
                            certificats, factures, documents, consentements et métadonnées d'export.
                        </p>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <Button variant="outline" class="h-20 flex-col" @click="exportData(1, 'json')">
                            <FileText class="h-6 w-6 mb-2" />
                            <span>Format JSON</span>
                            <span class="text-xs text-muted-foreground">Données structurées</span>
                        </Button>

                        <Button variant="outline" class="h-20 flex-col" @click="exportData(1, 'pdf')">
                            <FileText class="h-6 w-6 mb-2" />
                            <span>Format PDF</span>
                            <span class="text-xs text-muted-foreground">Document lisible</span>
                        </Button>

                        <Button variant="outline" class="h-20 flex-col" @click="exportData(1, 'zip')">
                            <Download class="h-6 w-6 mb-2" />
                            <span>Archive ZIP</span>
                            <span class="text-xs text-muted-foreground">Données + documents</span>
                        </Button>
                    </div>

                    <p class="text-xs text-muted-foreground">
                        L'export sera généré et téléchargé automatiquement. Un log RGPD sera créé.
                    </p>
                </CardContent>
            </Card>

            <!-- Delete Account Section -->
            <Card class="border-red-500 dark:border-red-600">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-red-600 dark:text-red-400">
                        <AlertTriangle class="h-5 w-5" />
                        Droit à l'Oubli (Article 17 RGPD)
                    </CardTitle>
                    <CardDescription>
                        Suppression définitive et irréversible d'un compte patient et de toutes ses données
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div class="rounded-lg bg-red-50 dark:bg-red-950 p-4 border border-red-200 dark:border-red-800">
                            <p class="text-sm text-red-800 dark:text-red-200 font-medium mb-2">
                                ⚠️ ATTENTION: Cette action est IRRÉVERSIBLE
                            </p>
                            <ul class="text-sm text-red-700 dark:text-red-300 space-y-1 list-disc list-inside">
                                <li>Suppression du compte utilisateur</li>
                                <li>Suppression de toutes les données médicales</li>
                                <li>Suppression de tous les documents</li>
                                <li>Anonymisation des factures (pour obligations comptables)</li>
                                <li>Création d'un log RGPD de suppression</li>
                            </ul>
                        </div>

                        <div class="space-y-2">
                            <Label>Raison de la suppression</Label>
                            <Textarea
                                v-model="deleteForm.reason"
                                placeholder="Demande du patient, décès, transfert..."
                                rows="3"
                            />
                        </div>

                        <div class="space-y-2">
                            <Label>Confirmation de suppression *</Label>
                            <Input
                                v-model="deleteForm.confirmation"
                                placeholder="Tapez DELETE pour confirmer"
                                class="font-mono"
                            />
                            <p class="text-xs text-muted-foreground">
                                Tapez exactement "DELETE" en majuscules pour activer le bouton de suppression
                            </p>
                        </div>

                        <Button
                            variant="destructive"
                            class="w-full"
                            :disabled="deleteForm.confirmation !== 'DELETE' || deleteForm.processing"
                            @click="deleteAccount(1)"
                        >
                            <Trash2 class="mr-2 h-4 w-4" />
                            {{ deleteForm.processing ? 'Suppression en cours...' : 'Supprimer Définitivement le Compte Patient' }}
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Legal Notice -->
            <Card>
                <CardContent class="pt-6">
                    <p class="text-xs text-muted-foreground text-center">
                        Conformément au Règlement Général sur la Protection des Données (RGPD) - Règlement (UE) 2016/679.
                        <br />
                        Toutes les actions RGPD sont tracées et horodatées pour audit.
                    </p>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
