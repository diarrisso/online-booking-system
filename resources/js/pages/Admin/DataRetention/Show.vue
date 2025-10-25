<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ArrowLeft, Calendar, Database, Edit, Scale, Trash2 } from 'lucide-vue-next';

interface Policy {
    id: number;
    data_type: string;
    custom_data_type?: string;
    name: string;
    description?: string;
    retention_period_months: number;
    legal_basis: string;
    legal_reference?: string;
    expiry_action: string;
    is_active: boolean;
    gdpr_compliant: boolean;
    created_at: string;
    updated_at: string;
}

interface Props {
    policy: Policy;
}

const props = defineProps<Props>();

const formatDate = (date?: string) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const getStatusBadge = (isActive: boolean) => {
    return isActive ? 'default' : 'secondary';
};

const handleEdit = () => {
    router.visit(`/admin/data-retention/${props.policy.id}/edit`);
};

const handleDelete = () => {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette politique de rétention ?')) {
        router.delete(`/admin/data-retention/${props.policy.id}`);
    }
};
</script>

<template>
    <Head title="Détails de la Politique de Rétention" />
    <AppLayout>
        <div class="container mx-auto max-w-4xl p-6">
            <!-- Header -->
            <div class="mb-6 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="ghost" size="icon" @click="router.visit('/admin/data-retention')">
                        <ArrowLeft class="h-5 w-5" />
                    </Button>
                    <div>
                        <h1 class="text-3xl font-bold">{{ policy.name }}</h1>
                        <p class="mt-1 text-muted-foreground">Détails de la politique de rétention</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Button variant="outline" @click="handleEdit">
                        <Edit class="mr-2 h-4 w-4" />
                        Modifier
                    </Button>
                    <Button variant="destructive" @click="handleDelete">
                        <Trash2 class="mr-2 h-4 w-4" />
                        Supprimer
                    </Button>
                </div>
            </div>

            <!-- Main Info -->
            <div class="grid gap-6">
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Database class="h-5 w-5" />
                            Informations Générales
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="grid gap-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label class="text-muted-foreground">Type de Données</Label>
                                <p class="font-medium">{{ policy.data_type }}</p>
                                <p v-if="policy.custom_data_type" class="text-sm text-muted-foreground">{{ policy.custom_data_type }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">Statut</Label>
                                <div class="mt-1">
                                    <Badge :variant="getStatusBadge(policy.is_active)">
                                        {{ policy.is_active ? 'Active' : 'Inactive' }}
                                    </Badge>
                                </div>
                            </div>
                        </div>
                        <div v-if="policy.description">
                            <Label class="text-muted-foreground">Description</Label>
                            <p class="mt-1">{{ policy.description }}</p>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label class="text-muted-foreground">Période de Rétention</Label>
                                <p class="font-medium">
                                    {{ policy.retention_period_months }} mois ({{ Math.round(policy.retention_period_months / 12) }} ans)
                                </p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">Action à l'Expiration</Label>
                                <p class="font-medium capitalize">{{ policy.expiry_action }}</p>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Scale class="h-5 w-5" />
                            Base Légale
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="grid gap-4">
                        <div>
                            <Label class="text-muted-foreground">Base Légale</Label>
                            <p class="font-medium capitalize">{{ policy.legal_basis }}</p>
                        </div>
                        <div v-if="policy.legal_reference">
                            <Label class="text-muted-foreground">Référence Légale</Label>
                            <p>{{ policy.legal_reference }}</p>
                        </div>
                        <div>
                            <Label class="text-muted-foreground">Conformité RGPD</Label>
                            <div class="mt-1">
                                <Badge :variant="policy.gdpr_compliant ? 'default' : 'destructive'">
                                    {{ policy.gdpr_compliant ? 'Conforme' : 'Non Conforme' }}
                                </Badge>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Calendar class="h-5 w-5" />
                            Dates
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="grid gap-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label class="text-muted-foreground">Date de Création</Label>
                                <p>{{ formatDate(policy.created_at) }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">Dernière Modification</Label>
                                <p>{{ formatDate(policy.updated_at) }}</p>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
