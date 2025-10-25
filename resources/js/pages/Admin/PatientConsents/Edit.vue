<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import FormSteps from '@/components/ui/FormSteps.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { useFormSteps } from '@/composables/utils/useFormSteps';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, ChevronLeft, ChevronRight, Edit as EditIcon, Save } from 'lucide-vue-next';

interface Patient {
    id: number;
    first_name: string;
    last_name: string;
    user: { name: string };
}

interface User {
    id: number;
    name: string;
    email: string;
}

interface Role {
    id: number;
    name: string;
    display_name: string;
}

interface Consent {
    id: number;
    patient_id: number;
    consent_type: string;
    title: string;
    description?: string;
    consent_text: string;
    signature_method: string;
    is_permanent: boolean;
    expires_at?: string;
    requires_renewal: boolean;
    renewal_months?: number;
    gdpr_compliant: boolean;
    authorized_user_ids?: number[];
    authorized_role_ids?: number[];
    excluded_data_types?: string[];
    witness_id?: number;
    patient_informed: boolean;
}

interface Props {
    consent: Consent;
    patients: Patient[];
    users: User[];
    roles: Role[];
}

const props = defineProps<Props>();

const steps = useFormSteps(3);

const formSteps = [
    { label: 'Informations', description: 'Informations de base' },
    { label: 'Détails', description: 'Détails du consentement' },
    { label: 'Autorisation', description: 'Autorisations et témoins' },
];

const form = useForm({
    patient_id: props.consent.patient_id.toString(),
    consent_type: props.consent.consent_type,
    title: props.consent.title,
    description: props.consent.description || '',
    consent_text: props.consent.consent_text,
    signature_method: props.consent.signature_method,
    is_permanent: props.consent.is_permanent,
    expires_at: props.consent.expires_at || '',
    requires_renewal: props.consent.requires_renewal,
    renewal_months: props.consent.renewal_months || 12,
    gdpr_compliant: props.consent.gdpr_compliant,
    authorized_user_ids: props.consent.authorized_user_ids || [],
    authorized_role_ids: props.consent.authorized_role_ids || [],
    excluded_data_types: props.consent.excluded_data_types || [],
    witness_id: props.consent.witness_id?.toString() || '',
    patient_informed: props.consent.patient_informed,
});

const consentTypes = [
    { value: 'medical_treatment', label: 'Traitement Médical' },
    { value: 'data_sharing', label: 'Partage de Données' },
    { value: 'research', label: 'Recherche Médicale' },
    { value: 'marketing', label: 'Marketing' },
    { value: 'photography', label: 'Photographie/Vidéo' },
    { value: 'telehealth', label: 'Télésanté' },
    { value: 'emergency_contact', label: "Contact d'Urgence" },
];

const signatureMethods = [
    { value: 'electronic', label: 'Signature Électronique' },
    { value: 'written', label: 'Signature Manuscrite' },
    { value: 'verbal', label: 'Accord Verbal' },
    { value: 'implied', label: 'Consentement Implicite' },
];

const dataTypes = [
    { value: 'medical_records', label: 'Dossiers Médicaux' },
    { value: 'prescriptions', label: 'Ordonnances' },
    { value: 'lab_results', label: 'Résultats de Laboratoire' },
    { value: 'imaging', label: 'Imagerie Médicale' },
    { value: 'invoices', label: 'Factures' },
];

const toggleUser = (userId: number) => {
    const index = form.authorized_user_ids.indexOf(userId);
    if (index > -1) {
        form.authorized_user_ids.splice(index, 1);
    } else {
        form.authorized_user_ids.push(userId);
    }
};

const toggleRole = (roleId: number) => {
    const index = form.authorized_role_ids.indexOf(roleId);
    if (index > -1) {
        form.authorized_role_ids.splice(index, 1);
    } else {
        form.authorized_role_ids.push(roleId);
    }
};

const toggleDataType = (dataType: string) => {
    const index = form.excluded_data_types.indexOf(dataType);
    if (index > -1) {
        form.excluded_data_types.splice(index, 1);
    } else {
        form.excluded_data_types.push(dataType);
    }
};

const submit = () => {
    form.put(route('admin.patient-consents.update', props.consent.id), {
        onSuccess: () => {
            router.visit(route('admin.patient-consents.show', props.consent.id));
        },
    });
};

const cancel = () => {
    router.visit(route('admin.patient-consents.show', props.consent.id));
};
</script>

<template>
    <Head title="Modifier le Consentement" />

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
                            <EditIcon class="h-8 w-8 text-primary" />
                            Modifier le Consentement
                        </h1>
                        <p class="mt-1 text-muted-foreground">{{ consent.title }}</p>
                    </div>
                </div>
            </div>

            <!-- Form Steps Indicator -->
            <FormSteps :steps="formSteps" :current-step="steps.currentStep.value" />

            <!-- Form -->
            <form @submit.prevent="submit" class="space-y-6">
                <!-- Step 1: Basic Info -->
                <Card v-if="steps.currentStep.value === 1">
                    <CardHeader>
                        <CardTitle>Informations de Base</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="patient_id">Patient *</Label>
                            <Select v-model:modelValue="form.patient_id" disabled>
                                <SelectTrigger>
                                    <SelectValue placeholder="Sélectionner un patient" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="patient in patients" :key="patient.id" :value="patient.id.toString()">
                                        {{ patient.first_name }} {{ patient.last_name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <p class="text-sm text-muted-foreground">Le patient ne peut pas être modifié</p>
                        </div>

                        <div class="space-y-2">
                            <Label for="consent_type">Type de Consentement *</Label>
                            <Select v-model:modelValue="form.consent_type">
                                <SelectTrigger>
                                    <SelectValue placeholder="Sélectionner un type" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="type in consentTypes" :key="type.value" :value="type.value">
                                        {{ type.label }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <p v-if="form.errors.consent_type" class="text-sm text-destructive">{{ form.errors.consent_type }}</p>
                        </div>

                        <div class="space-y-2">
                            <Label for="title">Titre *</Label>
                            <Input id="title" v-model="form.title" placeholder="Ex: Consentement - Traitement Médical" />
                            <p v-if="form.errors.title" class="text-sm text-destructive">{{ form.errors.title }}</p>
                        </div>

                        <div class="space-y-2">
                            <Label for="description">Description</Label>
                            <Textarea id="description" v-model="form.description" rows="3" placeholder="Description courte du consentement..." />
                            <p v-if="form.errors.description" class="text-sm text-destructive">{{ form.errors.description }}</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Step 2: Consent Details -->
                <Card v-if="steps.currentStep.value === 2">
                    <CardHeader>
                        <CardTitle>Détails du Consentement</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="consent_text">Texte Complet du Consentement *</Label>
                            <Textarea id="consent_text" v-model="form.consent_text" rows="6" placeholder="Texte intégral du consentement..." />
                            <p v-if="form.errors.consent_text" class="text-sm text-destructive">{{ form.errors.consent_text }}</p>
                        </div>

                        <div class="space-y-2">
                            <Label for="signature_method">Méthode de Signature *</Label>
                            <Select v-model:modelValue="form.signature_method">
                                <SelectTrigger>
                                    <SelectValue placeholder="Sélectionner une méthode" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="method in signatureMethods" :key="method.value" :value="method.value">
                                        {{ method.label }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <p v-if="form.errors.signature_method" class="text-sm text-destructive">{{ form.errors.signature_method }}</p>
                        </div>

                        <div class="flex items-center gap-2">
                            <Checkbox
                                id="is_permanent"
                                :checked="form.is_permanent"
                                @update:checked="(val) => (form.is_permanent = val as boolean)"
                            />
                            <Label for="is_permanent" class="cursor-pointer"> Consentement Permanent </Label>
                        </div>

                        <div v-if="!form.is_permanent" class="space-y-2">
                            <Label for="expires_at">Date d'Expiration</Label>
                            <Input id="expires_at" v-model="form.expires_at" type="date" />
                            <p v-if="form.errors.expires_at" class="text-sm text-destructive">{{ form.errors.expires_at }}</p>
                        </div>

                        <div class="flex items-center gap-2">
                            <Checkbox
                                id="requires_renewal"
                                :checked="form.requires_renewal"
                                @update:checked="(val) => (form.requires_renewal = val as boolean)"
                            />
                            <Label for="requires_renewal" class="cursor-pointer"> Nécessite un Renouvellement </Label>
                        </div>

                        <div v-if="form.requires_renewal" class="space-y-2">
                            <Label for="renewal_months">Mois avant Renouvellement</Label>
                            <Input id="renewal_months" v-model.number="form.renewal_months" type="number" min="1" />
                            <p v-if="form.errors.renewal_months" class="text-sm text-destructive">{{ form.errors.renewal_months }}</p>
                        </div>

                        <div class="flex items-center gap-2">
                            <Checkbox
                                id="gdpr_compliant"
                                :checked="form.gdpr_compliant"
                                @update:checked="(val) => (form.gdpr_compliant = val as boolean)"
                            />
                            <Label for="gdpr_compliant" class="cursor-pointer"> Conforme RGPD </Label>
                        </div>
                    </CardContent>
                </Card>

                <!-- Step 3: Authorization -->
                <Card v-if="steps.currentStep.value === 3">
                    <CardHeader>
                        <CardTitle>Autorisations et Témoins</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label>Utilisateurs Autorisés</Label>
                            <div class="max-h-48 space-y-2 overflow-y-auto rounded-md border p-4">
                                <div v-for="user in users" :key="user.id" class="flex items-center gap-2">
                                    <Checkbox
                                        :id="`user-${user.id}`"
                                        :checked="form.authorized_user_ids.includes(user.id)"
                                        @update:checked="() => toggleUser(user.id)"
                                    />
                                    <Label :for="`user-${user.id}`" class="cursor-pointer font-normal"> {{ user.name }} ({{ user.email }}) </Label>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label>Rôles Autorisés</Label>
                            <div class="space-y-2 rounded-md border p-4">
                                <div v-for="role in roles" :key="role.id" class="flex items-center gap-2">
                                    <Checkbox
                                        :id="`role-${role.id}`"
                                        :checked="form.authorized_role_ids.includes(role.id)"
                                        @update:checked="() => toggleRole(role.id)"
                                    />
                                    <Label :for="`role-${role.id}`" class="cursor-pointer font-normal">
                                        {{ role.display_name || role.name }}
                                    </Label>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label>Types de Données Exclus</Label>
                            <div class="space-y-2 rounded-md border p-4">
                                <div v-for="dataType in dataTypes" :key="dataType.value" class="flex items-center gap-2">
                                    <Checkbox
                                        :id="`data-${dataType.value}`"
                                        :checked="form.excluded_data_types.includes(dataType.value)"
                                        @update:checked="() => toggleDataType(dataType.value)"
                                    />
                                    <Label :for="`data-${dataType.value}`" class="cursor-pointer font-normal">
                                        {{ dataType.label }}
                                    </Label>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label for="witness_id">Témoin (Optionnel)</Label>
                            <Select v-model:modelValue="form.witness_id">
                                <SelectTrigger>
                                    <SelectValue placeholder="Sélectionner un témoin" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="">Aucun témoin</SelectItem>
                                    <SelectItem v-for="user in users" :key="user.id" :value="user.id.toString()">
                                        {{ user.name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <p v-if="form.errors.witness_id" class="text-sm text-destructive">{{ form.errors.witness_id }}</p>
                        </div>

                        <div class="flex items-center gap-2">
                            <Checkbox
                                id="patient_informed"
                                :checked="form.patient_informed"
                                @update:checked="(val) => (form.patient_informed = val as boolean)"
                            />
                            <Label for="patient_informed" class="cursor-pointer"> Patient Informé </Label>
                        </div>
                    </CardContent>
                </Card>

                <!-- Navigation Buttons -->
                <div class="flex justify-between">
                    <Button v-if="!steps.isFirstStep.value" @click="steps.previousStep" type="button" variant="outline" :disabled="form.processing">
                        <ChevronLeft class="mr-2 h-4 w-4" />
                        Précédent
                    </Button>
                    <Button v-else @click="cancel" type="button" variant="outline" :disabled="form.processing"> Annuler </Button>

                    <Button v-if="!steps.isLastStep.value" @click="steps.nextStep" type="button" :disabled="form.processing">
                        Suivant
                        <ChevronRight class="ml-2 h-4 w-4" />
                    </Button>
                    <Button v-else type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? 'Enregistrement...' : 'Enregistrer les Modifications' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
