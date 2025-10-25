<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ArrowLeft, Calendar, Check, CheckCircle, Edit, FileCheck, Shield, User, UserCheck, Users, X, XCircle } from 'lucide-vue-next';

interface Consent {
    id: number;
    patient_id: number;
    consent_type: string;
    title: string;
    description?: string;
    consent_text: string;
    status: 'granted' | 'denied' | 'revoked' | 'pending';
    signature_method: string;
    is_permanent: boolean;
    expires_at?: string;
    granted_at?: string;
    denied_at?: string;
    revoked_at?: string;
    requires_renewal: boolean;
    renewal_months?: number;
    gdpr_compliant: boolean;
    authorized_user_ids?: number[];
    authorized_role_ids?: number[];
    excluded_data_types?: string[];
    witness_id?: number;
    ip_address?: string;
    user_agent?: string;
    created_at: string;
    patient: {
        id: number;
        first_name: string;
        last_name: string;
        user: {
            name: string;
            email: string;
        };
    };
    witness?: {
        id: number;
        name: string;
        email: string;
    };
    createdBy?: {
        id: number;
        name: string;
        email: string;
    };
    authorizedUsers?: Array<{
        id: number;
        name: string;
        email: string;
    }>;
    authorizedRoles?: Array<{
        id: number;
        name: string;
        display_name: string;
    }>;
}

interface Props {
    consent: Consent;
}

const props = defineProps<Props>();

const formatDate = (date?: string) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const getStatusBadge = (status: string) => {
    const badges: Record<string, { label: string; class: string }> = {
        granted: { label: 'Accordé', class: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' },
        denied: { label: 'Refusé', class: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' },
        revoked: { label: 'Révoqué', class: 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200' },
        pending: { label: 'En Attente', class: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' },
    };
    return badges[status] || badges.pending;
};

const getConsentTypeLabel = (type: string) => {
    const types: Record<string, string> = {
        medical_treatment: 'Traitement Médical',
        data_sharing: 'Partage de Données',
        research: 'Recherche Médicale',
        marketing: 'Marketing',
        photography: 'Photographie/Vidéo',
        telehealth: 'Télésanté',
        emergency_contact: "Contact d'Urgence",
    };
    return types[type] || type;
};

const getSignatureMethodLabel = (method: string) => {
    const methods: Record<string, string> = {
        electronic: 'Signature Électronique',
        written: 'Signature Manuscrite',
        verbal: 'Accord Verbal',
        implied: 'Consentement Implicite',
    };
    return methods[method] || method;
};

const getDataTypeLabel = (type: string) => {
    const types: Record<string, string> = {
        medical_records: 'Dossiers Médicaux',
        prescriptions: 'Ordonnances',
        lab_results: 'Résultats de Laboratoire',
        imaging: 'Imagerie Médicale',
        invoices: 'Factures',
    };
    return types[type] || type;
};

const editConsent = () => {
    router.visit(route('admin.patient-consents.edit', props.consent.id));
};

const revokeConsent = () => {
    if (confirm('Êtes-vous sûr de vouloir révoquer ce consentement ?')) {
        router.post(route('admin.patient-consents.revoke', props.consent.id));
    }
};

const goBack = () => {
    router.visit(route('admin.patient-consents.index'));
};
</script>

<template>
    <Head :title="`Consentement - ${consent.title}`" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="outline" size="sm" @click="goBack">
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 class="flex items-center gap-3 text-3xl font-bold">
                            <FileCheck class="h-8 w-8 text-primary" />
                            Détails du Consentement
                        </h1>
                        <p class="mt-1 text-muted-foreground">{{ consent.title }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Button @click="editConsent" variant="outline">
                        <Edit class="mr-2 h-4 w-4" />
                        Modifier
                    </Button>
                    <Button v-if="consent.status === 'granted'" @click="revokeConsent" variant="destructive">
                        <XCircle class="mr-2 h-4 w-4" />
                        Révoquer
                    </Button>
                </div>
            </div>

            <!-- Card 1: Overview -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <User class="h-5 w-5" />
                        Aperçu
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <Label class="text-muted-foreground">Patient</Label>
                            <p class="text-lg font-semibold">{{ consent.patient.first_name }} {{ consent.patient.last_name }}</p>
                            <p class="text-sm text-muted-foreground">{{ consent.patient.user.email }}</p>
                        </div>
                        <div>
                            <Label class="text-muted-foreground">Type de Consentement</Label>
                            <p class="text-lg font-semibold">{{ getConsentTypeLabel(consent.consent_type) }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <Label class="text-muted-foreground">Statut</Label>
                            <div class="mt-1">
                                <Badge :class="getStatusBadge(consent.status).class" class="text-sm">
                                    <CheckCircle v-if="consent.status === 'granted'" class="mr-1 h-4 w-4" />
                                    <XCircle v-else-if="consent.status === 'denied' || consent.status === 'revoked'" class="mr-1 h-4 w-4" />
                                    {{ getStatusBadge(consent.status).label }}
                                </Badge>
                            </div>
                        </div>
                        <div>
                            <Label class="text-muted-foreground">Date d'Action</Label>
                            <p class="mt-1 font-medium">{{ formatDate(consent.granted_at || consent.denied_at || consent.revoked_at) }}</p>
                        </div>
                    </div>

                    <div v-if="consent.description">
                        <Label class="text-muted-foreground">Description</Label>
                        <p class="mt-1">{{ consent.description }}</p>
                    </div>
                </CardContent>
            </Card>

            <!-- Card 2: Consent Text -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <FileCheck class="h-5 w-5" />
                        Texte du Consentement
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="rounded-md border bg-muted/30 p-4">
                        <p class="whitespace-pre-wrap text-sm">{{ consent.consent_text }}</p>
                    </div>
                </CardContent>
            </Card>

            <!-- Card 3: Details -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Calendar class="h-5 w-5" />
                        Détails
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <Label class="text-muted-foreground">Méthode de Signature</Label>
                            <p class="mt-1 font-medium">{{ getSignatureMethodLabel(consent.signature_method) }}</p>
                        </div>
                        <div>
                            <Label class="text-muted-foreground">Permanent</Label>
                            <div class="mt-1 flex items-center gap-2">
                                <Check v-if="consent.is_permanent" class="h-5 w-5 text-green-600" />
                                <X v-else class="h-5 w-5 text-red-600" />
                                <span class="font-medium">{{ consent.is_permanent ? 'Oui' : 'Non' }}</span>
                            </div>
                        </div>
                    </div>

                    <div v-if="!consent.is_permanent" class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <Label class="text-muted-foreground">Date d'Expiration</Label>
                            <p class="mt-1 font-medium">{{ formatDate(consent.expires_at) }}</p>
                        </div>
                        <div>
                            <Label class="text-muted-foreground">Nécessite un Renouvellement</Label>
                            <div class="mt-1 flex items-center gap-2">
                                <Check v-if="consent.requires_renewal" class="h-5 w-5 text-green-600" />
                                <X v-else class="h-5 w-5 text-red-600" />
                                <span class="font-medium">
                                    {{ consent.requires_renewal ? `Oui (tous les ${consent.renewal_months} mois)` : 'Non' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <Label class="text-muted-foreground">Conformité RGPD</Label>
                        <div class="mt-1 flex items-center gap-2">
                            <Badge
                                v-if="consent.gdpr_compliant"
                                variant="outline"
                                class="border-green-300 text-green-700 dark:border-green-700 dark:text-green-300"
                            >
                                <Shield class="mr-1 h-3 w-3" />
                                Conforme RGPD
                            </Badge>
                            <Badge v-else variant="outline" class="border-red-300 text-red-700 dark:border-red-700 dark:text-red-300">
                                <Shield class="mr-1 h-3 w-3" />
                                Non Conforme
                            </Badge>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Card 4: Authorization -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <UserCheck class="h-5 w-5" />
                        Autorisations
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div v-if="consent.authorizedUsers && consent.authorizedUsers.length > 0">
                        <Label class="text-muted-foreground">Utilisateurs Autorisés</Label>
                        <div class="mt-2 flex flex-wrap gap-2">
                            <Badge v-for="user in consent.authorizedUsers" :key="user.id" variant="secondary">
                                <Users class="mr-1 h-3 w-3" />
                                {{ user.name }}
                            </Badge>
                        </div>
                    </div>

                    <div v-if="consent.authorizedRoles && consent.authorizedRoles.length > 0">
                        <Label class="text-muted-foreground">Rôles Autorisés</Label>
                        <div class="mt-2 flex flex-wrap gap-2">
                            <Badge v-for="role in consent.authorizedRoles" :key="role.id" variant="secondary">
                                <Shield class="mr-1 h-3 w-3" />
                                {{ role.display_name || role.name }}
                            </Badge>
                        </div>
                    </div>

                    <div v-if="consent.excluded_data_types && consent.excluded_data_types.length > 0">
                        <Label class="text-muted-foreground">Types de Données Exclus</Label>
                        <div class="mt-2 flex flex-wrap gap-2">
                            <Badge
                                v-for="dataType in consent.excluded_data_types"
                                :key="dataType"
                                variant="outline"
                                class="border-orange-300 text-orange-700 dark:border-orange-700 dark:text-orange-300"
                            >
                                {{ getDataTypeLabel(dataType) }}
                            </Badge>
                        </div>
                    </div>

                    <div v-if="consent.witness">
                        <Label class="text-muted-foreground">Témoin</Label>
                        <div class="mt-2">
                            <p class="font-medium">{{ consent.witness.name }}</p>
                            <p class="text-sm text-muted-foreground">{{ consent.witness.email }}</p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Card 5: Tracking -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Calendar class="h-5 w-5" />
                        Suivi et Métadonnées
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <Label class="text-muted-foreground">Créé le</Label>
                            <p class="mt-1 font-medium">{{ formatDate(consent.created_at) }}</p>
                        </div>
                        <div v-if="consent.createdBy">
                            <Label class="text-muted-foreground">Créé par</Label>
                            <div class="mt-1">
                                <p class="font-medium">{{ consent.createdBy.name }}</p>
                                <p class="text-sm text-muted-foreground">{{ consent.createdBy.email }}</p>
                            </div>
                        </div>
                    </div>

                    <div v-if="consent.ip_address || consent.user_agent" class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div v-if="consent.ip_address">
                            <Label class="text-muted-foreground">Adresse IP</Label>
                            <p class="mt-1 font-mono text-sm">{{ consent.ip_address }}</p>
                        </div>
                        <div v-if="consent.user_agent">
                            <Label class="text-muted-foreground">User Agent</Label>
                            <p class="mt-1 truncate font-mono text-sm" :title="consent.user_agent">{{ consent.user_agent }}</p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Actions -->
            <div class="flex justify-end gap-2">
                <Button @click="goBack" variant="outline">
                    <ArrowLeft class="mr-2 h-4 w-4" />
                    Retour à la Liste
                </Button>
            </div>
        </div>
    </AppLayout>
</template>
