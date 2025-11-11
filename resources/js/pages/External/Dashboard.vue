<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import PartnerLayout from '@/layouts/PartnerLayout.vue';
import { router } from '@inertiajs/vue3';
import { Calendar, FileText, Plus, TrendingUp } from 'lucide-vue-next';

const props = defineProps<{
    stats: {
        total_results: number;
        pending_results: number;
        this_month: number;
        this_week: number;
    };
    recentResults: Array<{
        id: number;
        patient_id: number;
        reference_number: string;
        test_type: string;
        test_name: string;
        result_date: string;
        status: string;
        is_critical: boolean;
        created_at: string;
    }>;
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

const viewResult = (id: number) => {
    router.visit(route('partner.results.show', id));
};

const goToResults = () => {
    router.visit(route('partner.results.index'));
};

const createNewResult = () => {
    router.visit(route('partner.results.create'));
};
</script>

<template>
    <PartnerLayout title="Dashboard Partenaire">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold tracking-tight">Dashboard</h2>
                    <p class="text-muted-foreground">Vue d'ensemble de votre activité</p>
                </div>
                <Button @click="createNewResult" size="lg">
                    <Plus class="mr-2 h-4 w-4" />
                    Nouveau Résultat
                </Button>
            </div>

            <!-- Stats Cards -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Résultats</CardTitle>
                        <FileText class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_results }}</div>
                        <p class="text-xs text-muted-foreground">Tous les résultats envoyés</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">En Attente</CardTitle>
                        <TrendingUp class="h-4 w-4 text-amber-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.pending_results }}</div>
                        <p class="text-xs text-muted-foreground">Non lus par le médecin</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Ce Mois</CardTitle>
                        <Calendar class="h-4 w-4 text-blue-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.this_month }}</div>
                        <p class="text-xs text-muted-foreground">Résultats ce mois-ci</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Cette Semaine</CardTitle>
                        <TrendingUp class="h-4 w-4 text-green-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.this_week }}</div>
                        <p class="text-xs text-muted-foreground">Résultats cette semaine</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Recent Results -->
            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <div>
                            <CardTitle>Résultats Récents</CardTitle>
                            <CardDescription>Les 10 derniers résultats uploadés</CardDescription>
                        </div>
                        <Button variant="outline" size="sm" @click="goToResults">Voir tout</Button>
                    </div>
                </CardHeader>
                <CardContent>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="border-b">
                                <tr class="text-left">
                                    <th class="pb-3 text-sm font-medium">Référence</th>
                                    <th class="pb-3 text-sm font-medium">Patient ID</th>
                                    <th class="pb-3 text-sm font-medium">Type d'Analyse</th>
                                    <th class="pb-3 text-sm font-medium">Nom de l'Analyse</th>
                                    <th class="pb-3 text-sm font-medium">Date Résultat</th>
                                    <th class="pb-3 text-sm font-medium">Statut</th>
                                    <th class="pb-3 text-sm font-medium">Date Envoi</th>
                                    <th class="pb-3 text-right text-sm font-medium">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                <tr v-for="result in recentResults" :key="result.id" class="group hover:bg-muted/50">
                                    <td class="py-3">
                                        <div class="flex items-center gap-2">
                                            <code class="rounded bg-muted px-2 py-1 font-mono text-xs">{{ result.reference_number }}</code>
                                            <Badge v-if="result.is_critical" variant="destructive" class="text-xs">Urgent</Badge>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <Badge variant="outline" class="font-mono">Patient #{{ result.patient_id }}</Badge>
                                    </td>
                                    <td class="py-3 text-sm">{{ result.test_type }}</td>
                                    <td class="py-3">
                                        <div class="max-w-xs truncate text-sm">{{ result.test_name }}</div>
                                    </td>
                                    <td class="py-3 text-sm text-muted-foreground">{{ result.result_date }}</td>
                                    <td class="py-3">
                                        <Badge :variant="getStatusVariant(result.status)">{{ getStatusLabel(result.status) }}</Badge>
                                    </td>
                                    <td class="py-3 text-sm text-muted-foreground">{{ result.created_at }}</td>
                                    <td class="py-3 text-right">
                                        <Button variant="ghost" size="sm" @click="viewResult(result.id)">Voir</Button>
                                    </td>
                                </tr>

                                <tr v-if="recentResults.length === 0">
                                    <td colspan="8" class="py-12 text-center text-muted-foreground">
                                        Aucun résultat récent. Uploadez votre premier résultat pour commencer.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </CardContent>
            </Card>

            <!-- Quick Actions -->
            <div class="grid gap-4 md:grid-cols-2">
                <Card class="cursor-pointer transition-colors hover:bg-muted/50" @click="createNewResult">
                    <CardHeader>
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary/10">
                                <Plus class="h-5 w-5 text-primary" />
                            </div>
                            <div>
                                <CardTitle class="text-lg">Uploader un Résultat</CardTitle>
                                <CardDescription>Nouveau résultat d'analyse ou d'imagerie</CardDescription>
                            </div>
                        </div>
                    </CardHeader>
                </Card>

                <Card class="cursor-pointer transition-colors hover:bg-muted/50" @click="goToResults">
                    <CardHeader>
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary/10">
                                <FileText class="h-5 w-5 text-primary" />
                            </div>
                            <div>
                                <CardTitle class="text-lg">Consulter les Résultats</CardTitle>
                                <CardDescription>Voir tous les résultats uploadés</CardDescription>
                            </div>
                        </div>
                    </CardHeader>
                </Card>
            </div>
        </div>
    </PartnerLayout>
</template>
