<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { useI18n } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { AlertCircle, CheckCircle, ChevronLeft, ChevronRight, ClipboardList, Heart, Phone, Shield, User } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const { t } = useI18n();

interface Insurance {
    id: number;
    name: string;
    type: string;
}

interface Props {
    form: {
        id: number;
        first_name: string;
        last_name: string;
        date_of_birth: string;
        gender: string;
        email: string;
        phone: string;
        address: string;
        city: string;
        postal_code: string;
        blood_type: string;
        allergies: string;
        current_medications: string;
        chronic_conditions: string;
        medical_history: string[];
        surgical_history: string[];
        family_history: string[];
        chief_complaint: string;
        symptoms: string;
        symptoms_start_date: string;
        smoking_status: string;
        alcohol_consumption: string;
        occupation: string;
        emergency_contact_name: string;
        emergency_contact_phone: string;
        emergency_contact_relationship: string;
        insurance_id: number;
        insurance_policy_number: string;
    };
    insurances: Insurance[];
    patient: {
        id: number;
        first_name: string;
        last_name: string;
    };
}

const props = defineProps<Props>();

const currentStep = ref(1);
const totalSteps = 5;

const formData = useForm({
    first_name: props.form.first_name || '',
    last_name: props.form.last_name || '',
    date_of_birth: props.form.date_of_birth || '',
    gender: props.form.gender || '',
    email: props.form.email || '',
    phone: props.form.phone || '',
    address: props.form.address || '',
    city: props.form.city || '',
    postal_code: props.form.postal_code || '',
    blood_type: props.form.blood_type || '',
    allergies: props.form.allergies || '',
    current_medications: props.form.current_medications || '',
    chronic_conditions: props.form.chronic_conditions || '',
    chief_complaint: props.form.chief_complaint || '',
    symptoms: props.form.symptoms || '',
    symptoms_start_date: props.form.symptoms_start_date || '',
    smoking_status: props.form.smoking_status || 'never',
    alcohol_consumption: props.form.alcohol_consumption || 'none',
    occupation: props.form.occupation || '',
    emergency_contact_name: props.form.emergency_contact_name || '',
    emergency_contact_phone: props.form.emergency_contact_phone || '',
    emergency_contact_relationship: props.form.emergency_contact_relationship || '',
    insurance_id: props.form.insurance_id?.toString() || '',
    insurance_policy_number: props.form.insurance_policy_number || '',
    gdpr_consent: false,
    data_sharing_consent: false,
});

const steps = computed(() => [
    { number: 1, title: t('ui.intake_form.steps.personal'), icon: User },
    { number: 2, title: t('ui.intake_form.steps.medical'), icon: Heart },
    { number: 3, title: t('ui.intake_form.steps.reason'), icon: ClipboardList },
    { number: 4, title: t('ui.intake_form.steps.emergency'), icon: Phone },
    { number: 5, title: t('ui.intake_form.steps.consent'), icon: Shield },
]);

const canProceed = computed(() => {
    switch (currentStep.value) {
        case 1:
            return formData.first_name && formData.last_name && formData.date_of_birth && formData.gender;
        case 2:
            return true; // Optional fields
        case 3:
            return formData.chief_complaint;
        case 4:
            return formData.emergency_contact_name && formData.emergency_contact_phone;
        case 5:
            return formData.gdpr_consent;
        default:
            return false;
    }
});

const nextStep = () => {
    if (currentStep.value < totalSteps && canProceed.value) {
        currentStep.value++;
    }
};

const prevStep = () => {
    if (currentStep.value > 1) {
        currentStep.value--;
    }
};

const submit = () => {
    formData.post(route('patient.intake-form.store'));
};
</script>

<template>
    <Head :title="$t('ui.intake_form.title')" />

    <AppLayout>
        <div class="mx-auto max-w-4xl p-6">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold">{{ $t('ui.intake_form.title') }}</h1>
                <p class="mt-2 text-muted-foreground">
                    {{ $t('ui.intake_form.subtitle') }}
                </p>
            </div>

            <!-- Progress Steps -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <template v-for="step in steps" :key="step.number">
                        <div class="flex flex-col items-center">
                            <div
                                :class="[
                                    'flex h-10 w-10 items-center justify-center rounded-full border-2 transition-colors',
                                    currentStep >= step.number
                                        ? 'border-primary bg-primary text-primary-foreground'
                                        : 'border-muted-foreground/30 text-muted-foreground',
                                ]"
                            >
                                <CheckCircle v-if="currentStep > step.number" class="h-5 w-5" />
                                <component :is="step.icon" v-else class="h-5 w-5" />
                            </div>
                            <span class="mt-2 text-xs" :class="currentStep >= step.number ? 'font-medium text-primary' : 'text-muted-foreground'">
                                {{ step.title }}
                            </span>
                        </div>
                        <div
                            v-if="step.number < totalSteps"
                            class="mx-2 flex-1 border-t-2"
                            :class="currentStep > step.number ? 'border-primary' : 'border-muted-foreground/30'"
                        ></div>
                    </template>
                </div>
            </div>

            <!-- Form Card -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ steps[currentStep - 1].title }}</CardTitle>
                    <CardDescription>{{ $t('ui.intake_form.step', { current: currentStep, total: totalSteps }) }}</CardDescription>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit">
                        <!-- Step 1: Personal Information -->
                        <div v-show="currentStep === 1" class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <Label for="first_name">{{ $t('patient.intake_form.personal_info.first_name') }} *</Label>
                                    <Input id="first_name" v-model="formData.first_name" required />
                                </div>
                                <div>
                                    <Label for="last_name">{{ $t('patient.intake_form.personal_info.last_name') }} *</Label>
                                    <Input id="last_name" v-model="formData.last_name" required />
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <Label for="date_of_birth">{{ $t('patient.intake_form.personal_info.date_of_birth') }} *</Label>
                                    <Input id="date_of_birth" v-model="formData.date_of_birth" type="date" required />
                                </div>
                                <div>
                                    <Label for="gender">{{ $t('patient.intake_form.personal_info.gender') }} *</Label>
                                    <Select v-model="formData.gender">
                                        <SelectTrigger>
                                            <SelectValue :placeholder="$t('patient.intake_form.personal_info.select_gender')" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="male">{{ $t('patient.intake_form.personal_info.male') }}</SelectItem>
                                            <SelectItem value="female">{{ $t('patient.intake_form.personal_info.female') }}</SelectItem>
                                            <SelectItem value="other">{{ $t('patient.intake_form.personal_info.other') }}</SelectItem>
                                        </SelectContent>
                                    </Select>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <Label for="email">{{ $t('patient.intake_form.personal_info.email') }}</Label>
                                    <Input id="email" v-model="formData.email" type="email" />
                                </div>
                                <div>
                                    <Label for="phone">{{ $t('patient.intake_form.personal_info.phone') }}</Label>
                                    <Input id="phone" v-model="formData.phone" type="tel" />
                                </div>
                            </div>
                            <div>
                                <Label for="address">{{ $t('patient.intake_form.personal_info.address') }}</Label>
                                <Input id="address" v-model="formData.address" />
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <Label for="city">{{ $t('patient.intake_form.personal_info.city') }}</Label>
                                    <Input id="city" v-model="formData.city" />
                                </div>
                                <div>
                                    <Label for="postal_code">{{ $t('patient.intake_form.personal_info.postal_code') }}</Label>
                                    <Input id="postal_code" v-model="formData.postal_code" />
                                </div>
                            </div>
                        </div>

                        <!-- Step 2: Medical History -->
                        <div v-show="currentStep === 2" class="space-y-4">
                            <div>
                                <Label for="blood_type">{{ $t('patient.intake_form.medical_history.blood_type') }}</Label>
                                <Select v-model="formData.blood_type">
                                    <SelectTrigger>
                                        <SelectValue :placeholder="$t('patient.intake_form.medical_history.select_blood_type')" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="A+">A+</SelectItem>
                                        <SelectItem value="A-">A-</SelectItem>
                                        <SelectItem value="B+">B+</SelectItem>
                                        <SelectItem value="B-">B-</SelectItem>
                                        <SelectItem value="AB+">AB+</SelectItem>
                                        <SelectItem value="AB-">AB-</SelectItem>
                                        <SelectItem value="O+">O+</SelectItem>
                                        <SelectItem value="O-">O-</SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                            <div>
                                <Label for="allergies">{{ $t('patient.intake_form.medical_history.allergies') }}</Label>
                                <Textarea
                                    id="allergies"
                                    v-model="formData.allergies"
                                    :placeholder="$t('patient.intake_form.medical_history.allergies_placeholder')"
                                    rows="3"
                                />
                            </div>
                            <div>
                                <Label for="current_medications">{{ $t('patient.intake_form.medical_history.current_medications') }}</Label>
                                <Textarea
                                    id="current_medications"
                                    v-model="formData.current_medications"
                                    :placeholder="$t('patient.intake_form.medical_history.current_medications_placeholder')"
                                    rows="3"
                                />
                            </div>
                            <div>
                                <Label for="chronic_conditions">{{ $t('patient.intake_form.medical_history.chronic_conditions') }}</Label>
                                <Textarea
                                    id="chronic_conditions"
                                    v-model="formData.chronic_conditions"
                                    :placeholder="$t('patient.intake_form.medical_history.chronic_conditions_placeholder')"
                                    rows="3"
                                />
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <Label for="smoking_status">{{ $t('ui.intake_form.smoking_status') }}</Label>
                                    <Select v-model="formData.smoking_status">
                                        <SelectTrigger>
                                            <SelectValue :placeholder="$t('ui.common.select')" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="never">{{ $t('ui.intake_form.smoking.never') }}</SelectItem>
                                            <SelectItem value="former">{{ $t('ui.intake_form.smoking.former') }}</SelectItem>
                                            <SelectItem value="occasional">{{ $t('ui.intake_form.smoking.occasional') }}</SelectItem>
                                            <SelectItem value="regular">{{ $t('ui.intake_form.smoking.regular') }}</SelectItem>
                                        </SelectContent>
                                    </Select>
                                </div>
                                <div>
                                    <Label for="alcohol_consumption">{{ $t('ui.intake_form.alcohol_consumption') }}</Label>
                                    <Select v-model="formData.alcohol_consumption">
                                        <SelectTrigger>
                                            <SelectValue :placeholder="$t('ui.common.select')" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="none">{{ $t('ui.intake_form.alcohol.none') }}</SelectItem>
                                            <SelectItem value="occasional">{{ $t('ui.intake_form.alcohol.occasional') }}</SelectItem>
                                            <SelectItem value="moderate">{{ $t('ui.intake_form.alcohol.moderate') }}</SelectItem>
                                            <SelectItem value="heavy">{{ $t('ui.intake_form.alcohol.heavy') }}</SelectItem>
                                        </SelectContent>
                                    </Select>
                                </div>
                            </div>
                            <div>
                                <Label for="occupation">{{ $t('ui.intake_form.occupation') }}</Label>
                                <Input id="occupation" v-model="formData.occupation" />
                            </div>
                        </div>

                        <!-- Step 3: Reason for Visit -->
                        <div v-show="currentStep === 3" class="space-y-4">
                            <div>
                                <Label for="chief_complaint">Motif principal de consultation *</Label>
                                <Textarea
                                    id="chief_complaint"
                                    v-model="formData.chief_complaint"
                                    placeholder="Décrivez la raison principale de votre visite"
                                    rows="4"
                                    required
                                />
                            </div>
                            <div>
                                <Label for="symptoms">Symptômes</Label>
                                <Textarea id="symptoms" v-model="formData.symptoms" placeholder="Décrivez vos symptômes en détail" rows="4" />
                            </div>
                            <div>
                                <Label for="symptoms_start_date">Date de début des symptômes</Label>
                                <Input id="symptoms_start_date" v-model="formData.symptoms_start_date" type="date" />
                            </div>
                        </div>

                        <!-- Step 4: Emergency Contact -->
                        <div v-show="currentStep === 4" class="space-y-4">
                            <div class="rounded-lg bg-blue-50 p-4 dark:bg-blue-950">
                                <div class="flex gap-2">
                                    <AlertCircle class="h-5 w-5 text-blue-600" />
                                    <p class="text-sm text-blue-900 dark:text-blue-100">
                                        Ces informations seront utilisées uniquement en cas d'urgence médicale.
                                    </p>
                                </div>
                            </div>
                            <div>
                                <Label for="emergency_contact_name">Nom du contact d'urgence *</Label>
                                <Input id="emergency_contact_name" v-model="formData.emergency_contact_name" required />
                            </div>
                            <div>
                                <Label for="emergency_contact_phone">Téléphone du contact *</Label>
                                <Input id="emergency_contact_phone" v-model="formData.emergency_contact_phone" type="tel" required />
                            </div>
                            <div>
                                <Label for="emergency_contact_relationship">Relation</Label>
                                <Select v-model="formData.emergency_contact_relationship">
                                    <SelectTrigger>
                                        <SelectValue placeholder="Sélectionner" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="spouse">Conjoint(e)</SelectItem>
                                        <SelectItem value="parent">Parent</SelectItem>
                                        <SelectItem value="child">Enfant</SelectItem>
                                        <SelectItem value="sibling">Frère/Sœur</SelectItem>
                                        <SelectItem value="friend">Ami(e)</SelectItem>
                                        <SelectItem value="other">Autre</SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                        </div>

                        <!-- Step 5: Insurance & Consent -->
                        <div v-show="currentStep === 5" class="space-y-6">
                            <div class="space-y-4">
                                <h3 class="text-lg font-medium">Assurance maladie</h3>
                                <div>
                                    <Label for="insurance_id">Assurance</Label>
                                    <Select v-model="formData.insurance_id">
                                        <SelectTrigger>
                                            <SelectValue placeholder="Sélectionner votre assurance" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem v-for="insurance in insurances" :key="insurance.id" :value="insurance.id.toString()">
                                                {{ insurance.name }}
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                </div>
                                <div>
                                    <Label for="insurance_policy_number">Numéro de police</Label>
                                    <Input id="insurance_policy_number" v-model="formData.insurance_policy_number" />
                                </div>
                            </div>

                            <div class="space-y-4 border-t pt-6">
                                <h3 class="text-lg font-medium">Consentements</h3>
                                <div class="flex items-start space-x-3">
                                    <Checkbox id="gdpr_consent" v-model:checked="formData.gdpr_consent" />
                                    <div class="space-y-1">
                                        <Label for="gdpr_consent" class="font-medium"> Consentement RGPD * </Label>
                                        <p class="text-sm text-muted-foreground">
                                            J'accepte que mes données personnelles soient traitées conformément à la politique de confidentialité du
                                            cabinet médical.
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-start space-x-3">
                                    <Checkbox id="data_sharing_consent" v-model:checked="formData.data_sharing_consent" />
                                    <div class="space-y-1">
                                        <Label for="data_sharing_consent" class="font-medium"> Partage de données (optionnel) </Label>
                                        <p class="text-sm text-muted-foreground">
                                            J'accepte que mes données médicales puissent être partagées avec d'autres professionnels de santé si
                                            nécessaire.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Navigation Buttons -->
                        <div class="mt-8 flex justify-between">
                            <Button v-if="currentStep > 1" type="button" variant="outline" @click="prevStep">
                                <ChevronLeft class="mr-2 h-4 w-4" />
                                {{ $t('ui.common.previous') }}
                            </Button>
                            <div v-else></div>

                            <Button v-if="currentStep < totalSteps" type="button" :disabled="!canProceed" @click="nextStep">
                                {{ $t('ui.common.next') }}
                                <ChevronRight class="ml-2 h-4 w-4" />
                            </Button>
                            <Button v-else type="submit" :disabled="!canProceed || formData.processing">
                                {{ formData.processing ? $t('ui.common.submitting') : $t('ui.intake_form.submit') }}
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
