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
import { ArrowLeft, Calendar, Database, FileText, Save, Scale, Settings, Shield } from 'lucide-vue-next';
import { computed } from 'vue';

interface Props {
    dataTypes?: Array<{ value: string; label: string }>;
}

const props = defineProps<Props>();

const form = useForm({
    name: '',
    data_type: '',
    custom_data_type: '',
    description: '',
    retention_period_months: 60,
    legal_basis: 'legal_obligation',
    legal_reference: '',
    expiry_action: 'delete',
    auto_delete_enabled: false,
    auto_anonymize_enabled: false,
    warning_days_before_expiry: 30,
    archive_location: '',
    archive_format: '',
    applies_to_minors: true,
    applies_to_deceased: true,
    deceased_retention_extension_months: 120,
    legal_hold_override: false,
    notify_patient: false,
    notify_admin: true,
    gdpr_compliant: true,
    gdpr_notes: '',
    requires_dpo_approval: false,
    is_active: true,
    effective_from: new Date().toISOString().split('T')[0],
    effective_until: '',
});

const dataTypes = [
    { value: 'medical_records', label: 'Dossiers Médicaux' },
    { value: 'prescriptions', label: 'Ordonnances' },
    { value: 'lab_results', label: 'Résultats de Laboratoire' },
    { value: 'invoices', label: 'Factures' },
    { value: 'appointments', label: 'Rendez-vous' },
    { value: 'images', label: 'Images Médicales' },
    { value: 'documents', label: 'Documents' },
    { value: 'consent_forms', label: 'Formulaires de Consentement' },
    { value: 'access_logs', label: "Journaux d'Accès" },
    { value: 'communications', label: 'Communications' },
    { value: 'insurance_data', label: "Données d'Assurance" },
    { value: 'payment_data', label: 'Données de Paiement' },
    { value: 'custom', label: 'Personnalisé' },
];

const legalBases = [
    { value: 'legal_obligation', label: 'Obligation Légale' },
    { value: 'contract', label: 'Exécution de Contrat' },
    { value: 'consent', label: 'Consentement' },
    { value: 'legitimate_interest', label: 'Intérêt Légitime' },
    { value: 'public_interest', label: 'Intérêt Public' },
    { value: 'vital_interest', label: 'Intérêt Vital' },
];

const expiryActions = [
    { value: 'delete', label: 'Supprimer' },
    { value: 'anonymize', label: 'Anonymiser' },
    { value: 'archive', label: 'Archiver' },
    { value: 'review', label: 'Réviser' },
    { value: 'transfer', label: 'Transférer' },
];

const calculatedYears = computed(() => {
    return (form.retention_period_months / 12).toFixed(1);
});

const submit = () => {
    form.post(route('admin.data-retention.store'), {
        onSuccess: () => {
            router.visit(route('admin.data-retention.index'));
        },
    });
};

const cancel = () => {
    router.visit(route('admin.data-retention.index'));
};
</script>

<template>
    <Head title="Nouvelle Politique de Conservation" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="outline" size="sm" @click="cancel">
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 class="flex items-center gap-3 text-3xl font-bold">
                            <Database class="h-8 w-8 text-primary" />
                            Nouvelle Politique de Conservation
                        </h1>
                        <p class="mt-1 text-muted-foreground">Créer une nouvelle politique de rétention des données RGPD</p>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="space-y-6">
                <!-- Card 1: Basic Info -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <FileText class="h-5 w-5" />
                            Informations de Base
                        </CardTitle>
                        <CardDescription>Définissez le nom et le type de données concernées</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="name">Nom de la Politique *</Label>
                            <Input id="name" v-model="form.name" placeholder="Ex: Rétention des Dossiers Médicaux" />
                            <p v-if="form.errors.name" class="text-sm text-destructive">{{ form.errors.name }}</p>
                        </div>

                        <div class="space-y-2">
                            <Label for="data_type">Type de Données *</Label>
                            <Select v-model:modelValue="form.data_type">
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

                        <div v-if="form.data_type === 'custom'" class="space-y-2">
                            <Label for="custom_data_type">Type Personnalisé *</Label>
                            <Input id="custom_data_type" v-model="form.custom_data_type" placeholder="Spécifiez le type de données" />
                            <p v-if="form.errors.custom_data_type" class="text-sm text-destructive">{{ form.errors.custom_data_type }}</p>
                        </div>

                        <div class="space-y-2">
                            <Label for="description">Description</Label>
                            <Textarea id="description" v-model="form.description" rows="3" placeholder="Description de la politique..." />
                            <p v-if="form.errors.description" class="text-sm text-destructive">{{ form.errors.description }}</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Card 2: Retention Period -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Calendar class="h-5 w-5" />
                            Période de Conservation
                        </CardTitle>
                        <CardDescription>Définissez la durée de conservation et la base légale</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="retention_period_months">Période de Conservation (mois) *</Label>
                            <Input id="retention_period_months" v-model.number="form.retention_period_months" type="number" min="1" />
                            <p class="text-sm text-muted-foreground">Équivalent à {{ calculatedYears }} années</p>
                            <p v-if="form.errors.retention_period_months" class="text-sm text-destructive">
                                {{ form.errors.retention_period_months }}
                            </p>
                        </div>

                        <div class="space-y-2">
                            <Label for="legal_basis">Base Légale *</Label>
                            <Select v-model:modelValue="form.legal_basis">
                                <SelectTrigger>
                                    <SelectValue placeholder="Sélectionner une base légale" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="basis in legalBases" :key="basis.value" :value="basis.value">
                                        {{ basis.label }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <p v-if="form.errors.legal_basis" class="text-sm text-destructive">{{ form.errors.legal_basis }}</p>
                        </div>

                        <div class="space-y-2">
                            <Label for="legal_reference">Référence Légale</Label>
                            <Textarea
                                id="legal_reference"
                                v-model="form.legal_reference"
                                rows="3"
                                placeholder="Ex: Article 42 du Code de la Santé Publique..."
                            />
                            <p v-if="form.errors.legal_reference" class="text-sm text-destructive">{{ form.errors.legal_reference }}</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Card 3: Expiry Action -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Settings class="h-5 w-5" />
                            Action à l'Expiration
                        </CardTitle>
                        <CardDescription>Configurez ce qui se passe à la fin de la période de conservation</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="expiry_action">Action à l'Expiration *</Label>
                            <Select v-model:modelValue="form.expiry_action">
                                <SelectTrigger>
                                    <SelectValue placeholder="Sélectionner une action" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="action in expiryActions" :key="action.value" :value="action.value">
                                        {{ action.label }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <p v-if="form.errors.expiry_action" class="text-sm text-destructive">{{ form.errors.expiry_action }}</p>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="flex items-center gap-2">
                                <Checkbox
                                    id="auto_delete_enabled"
                                    :checked="form.auto_delete_enabled"
                                    @update:checked="(val) => (form.auto_delete_enabled = val as boolean)"
                                />
                                <Label for="auto_delete_enabled" class="cursor-pointer"> Suppression Automatique </Label>
                            </div>

                            <div class="flex items-center gap-2">
                                <Checkbox
                                    id="auto_anonymize_enabled"
                                    :checked="form.auto_anonymize_enabled"
                                    @update:checked="(val) => (form.auto_anonymize_enabled = val as boolean)"
                                />
                                <Label for="auto_anonymize_enabled" class="cursor-pointer"> Anonymisation Automatique </Label>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label for="warning_days_before_expiry">Jours d'Avertissement Avant Expiration</Label>
                            <Input id="warning_days_before_expiry" v-model.number="form.warning_days_before_expiry" type="number" min="0" />
                            <p v-if="form.errors.warning_days_before_expiry" class="text-sm text-destructive">
                                {{ form.errors.warning_days_before_expiry }}
                            </p>
                        </div>

                        <div v-if="form.expiry_action === 'archive'" class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="archive_location">Emplacement d'Archivage</Label>
                                <Input id="archive_location" v-model="form.archive_location" placeholder="/path/to/archive" />
                                <p v-if="form.errors.archive_location" class="text-sm text-destructive">{{ form.errors.archive_location }}</p>
                            </div>

                            <div class="space-y-2">
                                <Label for="archive_format">Format d'Archivage</Label>
                                <Input id="archive_format" v-model="form.archive_format" placeholder="Ex: PDF, ZIP" />
                                <p v-if="form.errors.archive_format" class="text-sm text-destructive">{{ form.errors.archive_format }}</p>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Card 4: Special Cases -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Scale class="h-5 w-5" />
                            Cas Spéciaux
                        </CardTitle>
                        <CardDescription>Règles spéciales pour certaines catégories de personnes</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="flex items-center gap-2">
                                <Checkbox
                                    id="applies_to_minors"
                                    :checked="form.applies_to_minors"
                                    @update:checked="(val) => (form.applies_to_minors = val as boolean)"
                                />
                                <Label for="applies_to_minors" class="cursor-pointer"> S'applique aux Mineurs </Label>
                            </div>

                            <div class="flex items-center gap-2">
                                <Checkbox
                                    id="applies_to_deceased"
                                    :checked="form.applies_to_deceased"
                                    @update:checked="(val) => (form.applies_to_deceased = val as boolean)"
                                />
                                <Label for="applies_to_deceased" class="cursor-pointer"> S'applique aux Personnes Décédées </Label>
                            </div>
                        </div>

                        <div v-if="form.applies_to_deceased" class="space-y-2">
                            <Label for="deceased_retention_extension_months">Extension de Conservation pour Décès (mois)</Label>
                            <Input
                                id="deceased_retention_extension_months"
                                v-model.number="form.deceased_retention_extension_months"
                                type="number"
                                min="0"
                            />
                            <p v-if="form.errors.deceased_retention_extension_months" class="text-sm text-destructive">
                                {{ form.errors.deceased_retention_extension_months }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="flex items-center gap-2">
                                <Checkbox
                                    id="legal_hold_override"
                                    :checked="form.legal_hold_override"
                                    @update:checked="(val) => (form.legal_hold_override = val as boolean)"
                                />
                                <Label for="legal_hold_override" class="cursor-pointer"> Gel Juridique Prioritaire </Label>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label class="text-muted-foreground">Notifications</Label>
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <div class="flex items-center gap-2">
                                    <Checkbox
                                        id="notify_patient"
                                        :checked="form.notify_patient"
                                        @update:checked="(val) => (form.notify_patient = val as boolean)"
                                    />
                                    <Label for="notify_patient" class="cursor-pointer"> Notifier le Patient </Label>
                                </div>

                                <div class="flex items-center gap-2">
                                    <Checkbox
                                        id="notify_admin"
                                        :checked="form.notify_admin"
                                        @update:checked="(val) => (form.notify_admin = val as boolean)"
                                    />
                                    <Label for="notify_admin" class="cursor-pointer"> Notifier l'Administrateur </Label>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Card 5: GDPR & Approval -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Shield class="h-5 w-5" />
                            RGPD et Approbation
                        </CardTitle>
                        <CardDescription>Conformité RGPD et processus d'approbation</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center gap-2">
                            <Checkbox
                                id="gdpr_compliant"
                                :checked="form.gdpr_compliant"
                                @update:checked="(val) => (form.gdpr_compliant = val as boolean)"
                            />
                            <Label for="gdpr_compliant" class="cursor-pointer"> Conforme RGPD </Label>
                        </div>

                        <div class="space-y-2">
                            <Label for="gdpr_notes">Notes RGPD</Label>
                            <Textarea id="gdpr_notes" v-model="form.gdpr_notes" rows="3" placeholder="Notes de conformité RGPD..." />
                            <p v-if="form.errors.gdpr_notes" class="text-sm text-destructive">{{ form.errors.gdpr_notes }}</p>
                        </div>

                        <div class="flex items-center gap-2">
                            <Checkbox
                                id="requires_dpo_approval"
                                :checked="form.requires_dpo_approval"
                                @update:checked="(val) => (form.requires_dpo_approval = val as boolean)"
                            />
                            <Label for="requires_dpo_approval" class="cursor-pointer"> Nécessite l'Approbation du DPO </Label>
                        </div>

                        <div class="flex items-center gap-2">
                            <Checkbox id="is_active" :checked="form.is_active" @update:checked="(val) => (form.is_active = val as boolean)" />
                            <Label for="is_active" class="cursor-pointer"> Politique Active </Label>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="effective_from">Effective Depuis *</Label>
                                <Input id="effective_from" v-model="form.effective_from" type="date" />
                                <p v-if="form.errors.effective_from" class="text-sm text-destructive">{{ form.errors.effective_from }}</p>
                            </div>

                            <div class="space-y-2">
                                <Label for="effective_until">Effective Jusqu'à (Optionnel)</Label>
                                <Input id="effective_until" v-model="form.effective_until" type="date" />
                                <p v-if="form.errors.effective_until" class="text-sm text-destructive">{{ form.errors.effective_until }}</p>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Actions -->
                <div class="flex justify-end gap-2">
                    <Button @click="cancel" type="button" variant="outline" :disabled="form.processing"> Annuler </Button>
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? 'Enregistrement...' : 'Créer la Politique' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
