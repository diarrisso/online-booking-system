<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Head, Link, router } from '@inertiajs/vue3';

interface Partner {
    id: number;
    name: string;
    type: string;
    contact_email: string;
}

interface Document {
    id: number;
    patient_id: number;
    patient_identifier: string;
    document_type: string;
    uploaded_at: string;
    status: string;
}

interface Stats {
    total_submissions: number;
    pending_orders: number;
    today_submissions: number;
}

defineProps<{
    partner: Partner;
    recentDocuments: Document[];
    stats: Stats;
}>();

const logout = () => {
    router.post('/partners/logout');
};

const getDocumentTypeBadge = (type: string) => {
    const badges: Record<string, { label: string; variant: 'default' | 'secondary' | 'destructive' | 'outline' }> = {
        laboratory_result: { label: 'Résultat Labo', variant: 'default' },
        imaging_result: { label: 'Imagerie', variant: 'secondary' },
        pathology_report: { label: 'Pathologie', variant: 'outline' },
        other: { label: 'Autre', variant: 'outline' },
    };
    return badges[type] || { label: type, variant: 'outline' };
};

const getPartnerTypeLabel = (type: string) => {
    const labels: Record<string, string> = {
        laboratory: 'Laboratoire',
        imaging_center: "Centre d'imagerie",
        pharmacy: 'Pharmacie',
        supplier: 'Fournisseur',
        other: 'Autre',
    };
    return labels[type] || type;
};
</script>

<template>
    <div>
        <Head title="Portail Partenaire - Tableau de bord" />

        <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
            <!-- Header -->
            <header class="bg-white shadow dark:bg-gray-800">
                <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                                {{ partner.name }}
                            </h1>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                {{ getPartnerTypeLabel(partner.type) }}
                            </p>
                        </div>
                        <div class="flex items-center gap-4">
                            <Button variant="outline" @click="logout"> Déconnexion </Button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <!-- Stats Cards -->
                <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                    <Card>
                        <CardHeader class="pb-3">
                            <CardDescription>Total des envois</CardDescription>
                            <CardTitle class="text-3xl">{{ stats.total_submissions }}</CardTitle>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader class="pb-3">
                            <CardDescription>Envois aujourd'hui</CardDescription>
                            <CardTitle class="text-3xl text-blue-600">{{ stats.today_submissions }}</CardTitle>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader class="pb-3">
                            <CardDescription>Commandes en attente</CardDescription>
                            <CardTitle class="text-3xl text-orange-600">{{ stats.pending_orders }}</CardTitle>
                        </CardHeader>
                    </Card>
                </div>

                <!-- Quick Actions -->
                <div class="mb-8">
                    <Card>
                        <CardHeader>
                            <CardTitle>Actions rapides</CardTitle>
                            <CardDescription> Téléverser des résultats pour vos patients </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div class="flex gap-4">
                                <Link href="/partners/upload">
                                    <Button size="lg" class="w-full">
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
                                        Téléverser des résultats
                                    </Button>
                                </Link>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <!-- Recent Documents -->
                <Card>
                    <CardHeader>
                        <CardTitle>Envois récents</CardTitle>
                        <CardDescription> Les 10 derniers documents téléversés </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div v-if="recentDocuments.length === 0" class="py-8 text-center text-gray-500">Aucun document téléversé pour le moment</div>

                        <div v-else class="space-y-4">
                            <div
                                v-for="doc in recentDocuments"
                                :key="doc.id"
                                class="flex items-center justify-between rounded-lg bg-gray-50 p-4 transition hover:bg-gray-100 dark:bg-gray-800 dark:hover:bg-gray-700"
                            >
                                <div class="flex-1">
                                    <div class="mb-1 flex items-center gap-2">
                                        <Badge :variant="getDocumentTypeBadge(doc.document_type).variant">
                                            {{ getDocumentTypeBadge(doc.document_type).label }}
                                        </Badge>
                                        <span class="text-sm text-gray-600 dark:text-gray-400"> Patient: {{ doc.patient_identifier }} </span>
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Téléversé le {{ doc.uploaded_at }}</p>
                                </div>

                                <div>
                                    <Badge variant="outline" class="bg-green-50 text-green-700 dark:bg-green-900/20 dark:text-green-300">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="mr-1 h-4 w-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Livré
                                    </Badge>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- RGPD Notice -->
                <div class="mt-6">
                    <Card class="border-blue-200 bg-blue-50 dark:border-blue-800 dark:bg-blue-900/20">
                        <CardContent class="pt-6">
                            <div class="flex items-start gap-3">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="mt-0.5 h-5 w-5 text-blue-600 dark:text-blue-400"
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
                                <div class="text-sm text-blue-800 dark:text-blue-200">
                                    <p class="mb-1 font-semibold">Conformité RGPD</p>
                                    <p>
                                        Toutes les données patients sont chiffrées de bout en bout. Seuls les identifiants patients (numéro
                                        d'assurance ou ID) sont visibles. Les noms, adresses et autres informations personnelles sont protégés.
                                    </p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </main>
        </div>
    </div>
</template>
