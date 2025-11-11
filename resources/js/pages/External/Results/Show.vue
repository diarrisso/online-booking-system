<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Separator } from '@/components/ui/separator';
import PartnerLayout from '@/layouts/PartnerLayout.vue';
import { router } from '@inertiajs/vue3';
import { ArrowLeft, Calendar, Download, FileText } from 'lucide-vue-next';

const props = defineProps<{
    result: {
        id: number;
        patient_id: number;
        reference_number: string;
        test_type: string;
        test_name: string;
        test_date: string;
        result_date: string;
        status: string;
        comments?: string;
        is_critical: boolean;
        is_read: boolean;
        read_at?: string;
        created_at: string;
    };
}>();

const getStatusVariant = (status: string) => {
    switch (status) {
        case 'pending':
            return 'secondary';
        case 'read':
            return 'outline';
        case 'validated':
            return 'success';
        default:
            return 'secondary';
    }
};

const getStatusLabel = (status: string) => {
    switch (status) {
        case 'pending':
            return 'En attente';
        case 'read':
            return 'Lu';
        case 'validated':
            return 'Validé';
        case 'rejected':
            return 'Rejeté';
        default:
            return status;
    }
};

const goBack = () => {
    router.visit(route('partner.results.index'));
};

const downloadPDF = () => {
    window.open(route('partner.results.download', props.result.id), '_blank');
};
</script>

<template>
    <PartnerLayout :title="`Résultat ${result.reference_number}`">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="ghost" size="icon" @click="goBack">
                        <ArrowLeft class="h-5 w-5" />
                    </Button>
                    <div>
                        <div class="flex items-center gap-3">
                            <h2 class="text-3xl font-bold tracking-tight">{{ result.reference_number }}</h2>
                            <Badge :variant="getStatusVariant(result.status)">{{ getStatusLabel(result.status) }}</Badge>
                            <Badge v-if="result.is_critical" variant="destructive">URGENT</Badge>
                        </div>
                        <p class="text-muted-foreground">{{ result.test_name }}</p>
                    </div>
                </div>
                <Button @click="downloadPDF" size="lg">
                    <Download class="mr-2 h-4 w-4" />
                    Télécharger PDF
                </Button>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <!-- Main Content -->
                <div class="space-y-6 lg:col-span-2">
                    <!-- Test Information Card -->
                    <Card>
                        <CardHeader>
                            <div class="flex items-center gap-2">
                                <FileText class="h-5 w-5 text-primary" />
                                <CardTitle>Informations sur l'Analyse</CardTitle>
                            </div>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="grid gap-4 md:grid-cols-2">
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Type d'Analyse</p>
                                    <p class="mt-1">{{ result.test_type }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Nom de l'Analyse</p>
                                    <p class="mt-1">{{ result.test_name }}</p>
                                </div>
                            </div>

                            <Separator />

                            <div class="grid gap-4 md:grid-cols-2">
                                <div class="flex items-center gap-3">
                                    <Calendar class="h-4 w-4 text-muted-foreground" />
                                    <div>
                                        <p class="text-sm font-medium text-muted-foreground">Date du Test</p>
                                        <p class="mt-0.5">{{ result.test_date }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <Calendar class="h-4 w-4 text-muted-foreground" />
                                    <div>
                                        <p class="text-sm font-medium text-muted-foreground">Date du Résultat</p>
                                        <p class="mt-0.5">{{ result.result_date }}</p>
                                    </div>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Patient Information Card -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Identification Patient</CardTitle>
                            <CardDescription>Données anonymisées conformément au RGPD</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div class="flex items-center gap-3">
                                <Badge variant="outline" class="font-mono text-base">Patient #{{ result.patient_id }}</Badge>
                            </div>
                            <p class="mt-3 text-xs text-muted-foreground">
                                🔒 Seul l'ID du patient est visible. Les noms et informations personnelles sont protégés.
                            </p>
                        </CardContent>
                    </Card>

                    <!-- Comments Card -->
                    <Card v-if="result.comments">
                        <CardHeader>
                            <CardTitle>Commentaires</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <p class="whitespace-pre-wrap text-sm">{{ result.comments }}</p>
                        </CardContent>
                    </Card>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Status Card -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Statut du Résultat</CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-3">
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Statut Actuel</p>
                                <Badge :variant="getStatusVariant(result.status)" class="mt-1">
                                    {{ getStatusLabel(result.status) }}
                                </Badge>
                            </div>

                            <Separator />

                            <div v-if="result.is_read && result.read_at">
                                <p class="text-sm font-medium text-muted-foreground">Lu par le Médecin</p>
                                <p class="mt-1 text-sm">{{ result.read_at }}</p>
                            </div>
                            <div v-else>
                                <p class="text-sm text-muted-foreground">En attente de lecture par le médecin</p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Critical Status -->
                    <Card v-if="result.is_critical" class="border-destructive">
                        <CardHeader>
                            <CardTitle class="text-destructive">Résultat Critique</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <p class="text-sm text-muted-foreground">
                                Ce résultat a été marqué comme <strong>URGENT</strong> et nécessite une attention prioritaire.
                            </p>
                        </CardContent>
                    </Card>

                    <!-- Reference Card -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Référence</CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-3">
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Numéro de Référence</p>
                                <code class="mt-1 block rounded bg-muted px-3 py-2 font-mono text-sm">{{ result.reference_number }}</code>
                            </div>

                            <Separator />

                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Date d'Upload</p>
                                <p class="mt-1 text-sm">{{ result.created_at }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Download Card -->
                    <Card class="border-primary/20 bg-primary/5">
                        <CardContent class="pt-6">
                            <Button @click="downloadPDF" class="w-full" size="lg">
                                <Download class="mr-2 h-4 w-4" />
                                Télécharger PDF
                            </Button>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>
    </PartnerLayout>
</template>
