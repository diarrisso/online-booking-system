<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import {
    ArrowLeft,
    Shield,
    User,
    Clock,
    Monitor,
    MapPin,
    AlertTriangle,
    CheckCircle,
    XCircle,
    FileText,
} from 'lucide-vue-next';

interface Props {
    log: any;
}

const props = defineProps<Props>();

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
    });
};

const getActionBadge = (action: string) => {
    const badges: Record<string, { color: string; icon: any }> = {
        'view': { color: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200', icon: 'eye' },
        'create': { color: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200', icon: 'plus' },
        'update': { color: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200', icon: 'edit' },
        'delete': { color: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200', icon: 'trash' },
        'export': { color: 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200', icon: 'download' },
    };
    return badges[action.toLowerCase()] || { color: 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200', icon: 'info' };
};

const flagLog = () => {
    if (confirm('Voulez-vous signaler cet accès comme suspicieux ?')) {
        const reason = prompt('Raison du signalement :');
        if (reason) {
            router.post(route('admin.access-logs.flag', props.log.id), { reason });
        }
    }
};

const unflagLog = () => {
    if (confirm('Voulez-vous retirer le signalement de cet accès ?')) {
        router.post(route('admin.access-logs.unflag', props.log.id));
    }
};

const markLegitimate = () => {
    const justification = prompt('Justification de l\'accès :');
    if (justification) {
        router.post(route('admin.access-logs.mark-legitimate', props.log.id), { justification });
    }
};
</script>

<template>
    <Head title="Détails du Log d'Accès" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="outline" size="sm" @click="router.visit(route('admin.access-logs.index'))">
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">Détails du Log d'Accès</h1>
                        <p class="text-muted-foreground">ID: {{ log.id }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Button
                        v-if="!log.is_flagged"
                        variant="outline"
                        @click="flagLog"
                    >
                        <AlertTriangle class="mr-2 h-4 w-4" />
                        Signaler
                    </Button>
                    <Button
                        v-if="log.is_flagged"
                        variant="outline"
                        @click="unflagLog"
                    >
                        <XCircle class="mr-2 h-4 w-4" />
                        Retirer le Signalement
                    </Button>
                    <Button
                        v-if="!log.is_legitimate_access"
                        variant="outline"
                        @click="markLegitimate"
                    >
                        <CheckCircle class="mr-2 h-4 w-4" />
                        Marquer Légitime
                    </Button>
                </div>
            </div>

            <!-- Status Alert -->
            <Card v-if="log.is_flagged" class="border-red-500 dark:border-red-600">
                <CardContent class="pt-6">
                    <div class="flex items-center gap-3">
                        <AlertTriangle class="h-5 w-5 text-red-600 dark:text-red-400" />
                        <div>
                            <p class="font-semibold text-red-600 dark:text-red-400">Accès Signalé comme Suspicieux</p>
                            <p class="text-sm text-red-700 dark:text-red-300">{{ log.flag_reason }}</p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <Card v-if="log.is_legitimate_access" class="border-green-500 dark:border-green-600">
                <CardContent class="pt-6">
                    <div class="flex items-center gap-3">
                        <CheckCircle class="h-5 w-5 text-green-600 dark:text-green-400" />
                        <div>
                            <p class="font-semibold text-green-600 dark:text-green-400">Accès Vérifié et Légitime</p>
                            <p class="text-sm text-green-700 dark:text-green-300">{{ log.justification }}</p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- User Information -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <User class="h-5 w-5" />
                        Informations Utilisateur
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Utilisateur</p>
                            <p class="text-lg font-semibold">{{ log.user?.name }}</p>
                            <p class="text-sm text-muted-foreground">{{ log.user?.email }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Rôle</p>
                            <Badge variant="outline" class="mt-1">{{ log.user_role || 'N/A' }}</Badge>
                        </div>
                    </div>

                    <div v-if="log.patient">
                        <p class="text-sm font-medium text-muted-foreground">Patient Concerné</p>
                        <p class="text-lg">{{ log.patient?.user?.name }}</p>
                    </div>
                </CardContent>
            </Card>

            <!-- Access Details -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <FileText class="h-5 w-5" />
                        Détails de l'Accès
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Action</p>
                            <Badge :class="getActionBadge(log.action).color" class="mt-1">
                                {{ log.action }}
                            </Badge>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Type de Ressource</p>
                            <p class="text-sm">{{ log.resource_type || 'N/A' }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-muted-foreground">ID de Ressource</p>
                            <p class="text-sm">{{ log.resource_id || 'N/A' }}</p>
                        </div>
                    </div>

                    <div v-if="log.resource_title">
                        <p class="text-sm font-medium text-muted-foreground">Ressource Accédée</p>
                        <p class="text-sm font-mono bg-muted p-2 rounded">{{ log.resource_title }}</p>
                    </div>

                    <div v-if="log.description">
                        <p class="text-sm font-medium text-muted-foreground">Description</p>
                        <p class="text-sm">{{ log.description }}</p>
                    </div>
                </CardContent>
            </Card>

            <!-- Technical Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Session Info -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Monitor class="h-5 w-5" />
                            Informations Techniques
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Adresse IP</p>
                            <p class="text-sm font-mono">{{ log.ip_address }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-muted-foreground">User Agent</p>
                            <p class="text-xs font-mono bg-muted p-2 rounded break-all">{{ log.user_agent }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Type d'Appareil</p>
                                <p class="text-sm">{{ log.device_type || 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Navigateur</p>
                                <p class="text-sm">{{ log.browser || 'N/A' }}</p>
                            </div>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Plateforme</p>
                            <p class="text-sm">{{ log.platform || 'N/A' }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Session ID</p>
                            <p class="text-xs font-mono bg-muted p-2 rounded break-all">{{ log.session_id }}</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Time & Location -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Clock class="h-5 w-5" />
                            Horodatage
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Date et Heure d'Accès</p>
                            <p class="text-lg font-semibold">{{ formatDate(log.accessed_at || log.created_at) }}</p>
                        </div>

                        <div v-if="log.duration_seconds">
                            <p class="text-sm font-medium text-muted-foreground">Durée</p>
                            <p class="text-sm">{{ log.duration_seconds }} secondes</p>
                        </div>

                        <div v-if="log.location">
                            <p class="text-sm font-medium text-muted-foreground flex items-center gap-1">
                                <MapPin class="h-4 w-4" />
                                Localisation
                            </p>
                            <p class="text-sm">{{ log.location }}</p>
                        </div>

                        <div class="pt-3 border-t">
                            <p class="text-sm font-medium text-muted-foreground">Log Créé Le</p>
                            <p class="text-sm">{{ formatDate(log.created_at) }}</p>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Changes Details -->
            <Card v-if="log.changes && Object.keys(log.changes).length > 0">
                <CardHeader>
                    <CardTitle>Modifications Effectuées</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="rounded-lg bg-muted p-4">
                        <pre class="text-xs font-mono overflow-auto">{{ JSON.stringify(log.changes, null, 2) }}</pre>
                    </div>
                </CardContent>
            </Card>

            <!-- Metadata -->
            <Card v-if="log.metadata && Object.keys(log.metadata).length > 0">
                <CardHeader>
                    <CardTitle>Métadonnées Supplémentaires</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="rounded-lg bg-muted p-4">
                        <pre class="text-xs font-mono overflow-auto">{{ JSON.stringify(log.metadata, null, 2) }}</pre>
                    </div>
                </CardContent>
            </Card>

            <!-- GDPR Notice -->
            <Card class="border-blue-500 dark:border-blue-600">
                <CardContent class="pt-6">
                    <div class="flex items-start gap-3">
                        <Shield class="h-5 w-5 text-blue-600 dark:text-blue-400 shrink-0 mt-0.5" />
                        <div class="space-y-2 text-sm">
                            <p class="font-semibold text-blue-600 dark:text-blue-400">
                                Conformité RGPD - Traçabilité des Accès aux Données de Santé
                            </p>
                            <p class="text-blue-700 dark:text-blue-300">
                                Conformément à l'article 5 du RGPD et aux recommandations de la CNIL,
                                tous les accès aux données de santé sont tracés et conservés pour une durée de 3 ans.
                                Ces logs permettent de garantir la sécurité et la confidentialité des données personnelles
                                et peuvent être consultés par les autorités de contrôle (CNIL, ARS).
                            </p>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
