<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Calendar, Database, Save, Scale, Settings } from 'lucide-vue-next';
import { computed } from 'vue';

interface Policy {
    id: number;
    name: string;
    data_type: string;
    custom_data_type?: string;
    description?: string;
    retention_period_months: number;
    legal_basis: string;
    legal_reference?: string;
    expiry_action: string;
    auto_delete_enabled: boolean;
    auto_anonymize_enabled: boolean;
    warning_days_before_expiry: number;
    archive_location?: string;
    archive_format?: string;
    applies_to_minors: boolean;
    applies_to_deceased: boolean;
    deceased_retention_extension_months?: number;
    legal_hold_override: boolean;
    notify_patient: boolean;
    notify_admin: boolean;
    gdpr_compliant: boolean;
    gdpr_notes?: string;
    requires_dpo_approval: boolean;
    is_active: boolean;
    effective_from?: string;
    effective_until?: string;
}

interface Props {
    policy: Policy;
}

const props = defineProps<Props>();

const form = useForm({
    name: props.policy.name,
    data_type: props.policy.data_type,
    custom_data_type: props.policy.custom_data_type || '',
    description: props.policy.description || '',
    retention_period_months: props.policy.retention_period_months,
    legal_basis: props.policy.legal_basis,
    legal_reference: props.policy.legal_reference || '',
    expiry_action: props.policy.expiry_action,
    auto_delete_enabled: props.policy.auto_delete_enabled,
    auto_anonymize_enabled: props.policy.auto_anonymize_enabled,
    warning_days_before_expiry: props.policy.warning_days_before_expiry,
    archive_location: props.policy.archive_location || '',
    archive_format: props.policy.archive_format || '',
    applies_to_minors: props.policy.applies_to_minors,
    applies_to_deceased: props.policy.applies_to_deceased,
    deceased_retention_extension_months: props.policy.deceased_retention_extension_months || 0,
    legal_hold_override: props.policy.legal_hold_override,
    notify_patient: props.policy.notify_patient,
    notify_admin: props.policy.notify_admin,
    gdpr_compliant: props.policy.gdpr_compliant,
    gdpr_notes: props.policy.gdpr_notes || '',
    requires_dpo_approval: props.policy.requires_dpo_approval,
    is_active: props.policy.is_active,
    effective_from: props.policy.effective_from || '',
    effective_until: props.policy.effective_until || '',
});

const dataTypes = [
    { value: 'medical_records', label: 'Dossiers Médicaux' },
    { value: 'prescriptions', label: 'Ordonnances' },
    { value: 'lab_results', label: "Résultats d'Analyses" },
    { value: 'invoices', label: 'Factures' },
    { value: 'appointments', label: 'Rendez-vous' },
    { value: 'images', label: 'Images Médicales' },
    { value: 'documents', label: 'Documents' },
    { value: 'consent_forms', label: 'Formulaires de Consentement' },
    { value: 'access_logs', label: "Logs d'Accès" },
    { value: 'communications', label: 'Communications' },
    { value: 'insurance_data', label: "Données d'Assurance" },
    { value: 'payment_data', label: 'Données de Paiement' },
    { value: 'custom', label: 'Personnalisé' },
];

const legalBases = [
    { value: 'legal_obligation', label: 'Obligation Légale' },
    { value: 'contract', label: "Exécution d'un Contrat" },
    { value: 'consent', label: 'Consentement' },
    { value: 'legitimate_interest', label: 'Intérêt Légitime' },
    { value: 'public_interest', label: 'Intérêt Public' },
    { value: 'vital_interest', label: 'Intérêt Vital' },
];

const expiryActions = [
    { value: 'delete', label: 'Suppression Définitive' },
    { value: 'anonymize', label: 'Anonymisation' },
    { value: 'archive', label: 'Archivage' },
    { value: 'review', label: 'Révision Manuelle' },
    { value: 'transfer', label: 'Transfert' },
];

const archiveFormats = [
    { value: 'encrypted_database', label: 'Base de Données Cryptée' },
    { value: 'encrypted_files', label: 'Fichiers Cryptés' },
    { value: 'physical_archive', label: 'Archive Physique' },
    { value: 'external_service', label: 'Service Externe' },
];

const showCustomDataType = computed(() => form.data_type === 'custom');

const submit = () => {
    form.put(`/admin/data-retention/${props.policy.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(`/admin/data-retention/${props.policy.id}`);
        },
    });
};
</script>

<template>
    <Head title="Modifier la Politique de Rétention" />
    <AppLayout>
        <div class="container mx-auto max-w-4xl p-6">
            <div class="mb-6 flex items-center gap-4">
                <Button variant="ghost" size="icon" @click="router.visit(`/admin/data-retention/${policy.id}`)">
                    <ArrowLeft class="h-5 w-5" />
                </Button>
                <div>
                    <h1 class="text-3xl font-bold">Modifier la Politique de Rétention</h1>
                    <p class="mt-1 text-muted-foreground">{{ policy.name }}</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- General Information -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Database class="h-5 w-5" />
                            Informations Générales
                        </CardTitle>
                        <CardDescription>Définissez les paramètres de base de la politique</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="name">Nom de la Politique *</Label>
                            <Input id="name" v-model="form.name" type="text" required placeholder="Ex: Dossiers Médicaux - Conservation Standard" />
                            <p v-if="form.errors.name" class="text-sm text-destructive">{{ form.errors.name }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="data_type">Type de Données *</Label>
                                <Select v-model="form.data_type" required>
                                    <SelectTrigger>
                                        <SelectValue placeholder="Sélectionner un type" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="type in dataTypes" :key="type.value" :value="type.value">
                                            {{ type.label }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <p v-if="form.errors.data_type" class="text-sm text-destructive">{{ form.errors.data_type }}</p>
                            </div>

                            <div v-if="showCustomDataType" class="space-y-2">
                                <Label for="custom_data_type">Type Personnalisé</Label>
                                <Input id="custom_data_type" v-model="form.custom_data_type" type="text" />
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label for="description">Description</Label>
                            <Textarea id="description" v-model="form.description" rows="3" placeholder="Description de la politique de rétention" />
                            <p v-if="form.errors.description" class="text-sm text-destructive">{{ form.errors.description }}</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Retention Period -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Calendar class="h-5 w-5" />
                            Période de Rétention
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="retention_period_months">Période de Rétention (en mois) *</Label>
                            <Input id="retention_period_months" v-model.number="form.retention_period_months" type="number" min="1" required />
                            <p class="text-sm text-muted-foreground">Équivaut à {{ Math.round(form.retention_period_months / 12) }} année(s)</p>
                            <p v-if="form.errors.retention_period_months" class="text-sm text-destructive">
                                {{ form.errors.retention_period_months }}
                            </p>
                        </div>

                        <div class="space-y-2">
                            <Label for="expiry_action">Action à l'Expiration *</Label>
                            <Select v-model="form.expiry_action" required>
                                <SelectTrigger>
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="action in expiryActions" :key="action.value" :value="action.value">
                                        {{ action.label }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                    </CardContent>
                </Card>

                <!-- Legal Basis -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Scale class="h-5 w-5" />
                            Base Légale
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="legal_basis">Base Légale *</Label>
                            <Select v-model="form.legal_basis" required>
                                <SelectTrigger>
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="basis in legalBases" :key="basis.value" :value="basis.value">
                                        {{ basis.label }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <div class="space-y-2">
                            <Label for="legal_reference">Référence Légale</Label>
                            <Input id="legal_reference" v-model="form.legal_reference" type="text" />
                        </div>

                        <div class="flex items-center space-x-2">
                            <Checkbox id="gdpr_compliant" v-model:checked="form.gdpr_compliant" />
                            <Label for="gdpr_compliant">Conforme RGPD</Label>
                        </div>

                        <div class="space-y-2">
                            <Label for="gdpr_notes">Notes RGPD</Label>
                            <Textarea id="gdpr_notes" v-model="form.gdpr_notes" rows="2" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Settings -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Settings class="h-5 w-5" />
                            Paramètres
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex items-center space-x-2">
                                <Checkbox id="is_active" v-model:checked="form.is_active" />
                                <Label for="is_active">Politique Active</Label>
                            </div>
                            <div class="flex items-center space-x-2">
                                <Checkbox id="requires_dpo_approval" v-model:checked="form.requires_dpo_approval" />
                                <Label for="requires_dpo_approval">Nécessite Approbation DPO</Label>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex items-center space-x-2">
                                <Checkbox id="notify_patient" v-model:checked="form.notify_patient" />
                                <Label for="notify_patient">Notifier le Patient</Label>
                            </div>
                            <div class="flex items-center space-x-2">
                                <Checkbox id="notify_admin" v-model:checked="form.notify_admin" />
                                <Label for="notify_admin">Notifier l'Admin</Label>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <div class="flex justify-end gap-4">
                    <Button type="button" variant="outline" @click="router.visit(`/admin/data-retention/${policy.id}`)"> Annuler </Button>
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? 'Enregistrement...' : 'Enregistrer' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
