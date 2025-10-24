<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Database, FileCheck, Lock, Shield } from 'lucide-vue-next';

interface ProcessingActivity {
    id: number;
    processing_name: string;
    purpose: string;
    legal_basis: string;
    data_categories: string[];
    recipients: string[];
    retention_period: string;
    security_measures: string[];
}

interface Props {
    registry: ProcessingActivity[];
}

const props = defineProps<Props>();
</script>

<template>
    <Head title="Registre des Traitements RGPD" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Registre des Traitements</h1>
                <p class="text-muted-foreground">Registre RGPD des activités de traitement de données personnelles (Article 30)</p>
            </div>

            <!-- Legal Info Card -->
            <Card class="border-blue-500 dark:border-blue-600">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-blue-600 dark:text-blue-400">
                        <Shield class="h-5 w-5" />
                        Obligation Légale - Article 30 RGPD
                    </CardTitle>
                    <CardDescription>
                        Le registre des activités de traitement est obligatoire pour toute organisation de plus de 250 employés, ou traitant des
                        données de santé. Il doit être tenu à jour et présenté à la CNIL sur demande.
                    </CardDescription>
                </CardHeader>
            </Card>

            <!-- Processing Activities -->
            <div class="space-y-4">
                <Card v-for="activity in registry" :key="activity.id" class="transition-shadow hover:shadow-lg">
                    <CardHeader>
                        <div class="flex items-start justify-between">
                            <div class="space-y-1">
                                <CardTitle class="flex items-center gap-2">
                                    <Database class="h-5 w-5 text-blue-500 dark:text-blue-400" />
                                    {{ activity.processing_name }}
                                </CardTitle>
                                <CardDescription>
                                    {{ activity.purpose }}
                                </CardDescription>
                            </div>
                            <Badge variant="outline" class="shrink-0"> ID: {{ activity.id }} </Badge>
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <!-- Left Column -->
                            <div class="space-y-4">
                                <div>
                                    <div class="mb-2 flex items-center gap-2">
                                        <FileCheck class="h-4 w-4 text-green-500 dark:text-green-400" />
                                        <h4 class="text-sm font-semibold">Base Légale</h4>
                                    </div>
                                    <p class="pl-6 text-sm text-muted-foreground">
                                        {{ activity.legal_basis }}
                                    </p>
                                </div>

                                <div>
                                    <h4 class="mb-2 text-sm font-semibold">Catégories de Données</h4>
                                    <div class="flex flex-wrap gap-2 pl-6">
                                        <Badge v-for="(category, index) in activity.data_categories" :key="index" variant="secondary">
                                            {{ category }}
                                        </Badge>
                                    </div>
                                </div>

                                <div>
                                    <h4 class="mb-2 text-sm font-semibold">Destinataires</h4>
                                    <ul class="space-y-1 pl-6">
                                        <li v-for="(recipient, index) in activity.recipients" :key="index" class="text-sm text-muted-foreground">
                                            • {{ recipient }}
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="space-y-4">
                                <div>
                                    <h4 class="mb-2 text-sm font-semibold">Durée de Conservation</h4>
                                    <p class="rounded-md bg-amber-50 p-3 text-sm text-amber-800 dark:bg-amber-950 dark:text-amber-200">
                                        ⏱️ {{ activity.retention_period }}
                                    </p>
                                </div>

                                <div>
                                    <div class="mb-2 flex items-center gap-2">
                                        <Lock class="h-4 w-4 text-blue-500 dark:text-blue-400" />
                                        <h4 class="text-sm font-semibold">Mesures de Sécurité</h4>
                                    </div>
                                    <ul class="space-y-1 pl-6">
                                        <li v-for="(measure, index) in activity.security_measures" :key="index" class="text-sm text-muted-foreground">
                                            ✓ {{ measure }}
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Footer Info -->
            <Card>
                <CardContent class="pt-6">
                    <div class="space-y-2">
                        <p class="text-sm font-semibold">Informations Complémentaires</p>
                        <div class="grid grid-cols-1 gap-4 text-xs text-muted-foreground md:grid-cols-3">
                            <div>
                                <p class="font-medium">Responsable du Traitement</p>
                                <p>Cabinet Médical - [Nom du Responsable]</p>
                            </div>
                            <div>
                                <p class="font-medium">Délégué à la Protection des Données (DPO)</p>
                                <p>[Nom DPO] - [Email DPO]</p>
                            </div>
                            <div>
                                <p class="font-medium">Dernière Mise à Jour</p>
                                <p>{{ new Date().toLocaleDateString('fr-FR') }}</p>
                            </div>
                        </div>
                        <p class="border-t pt-4 text-xs text-muted-foreground">
                            Ce registre est conforme à l'article 30 du RGPD (Règlement UE 2016/679). Il doit être mis à jour régulièrement et peut
                            être consulté par la CNIL lors d'un contrôle.
                        </p>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
