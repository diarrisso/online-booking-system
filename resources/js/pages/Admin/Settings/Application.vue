<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Switch } from '@/components/ui/switch';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { AlertCircle, Briefcase, Building, Clock, DollarSign, Globe, Hospital, Save, Shield } from 'lucide-vue-next';
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

interface Props {
    settings: {
        facility_type: 'clinic' | 'private_practice';
        facility_name: string;
        country_code: string;
        currency: string;
        timezone: string;
        language: string;
        enabled_languages: string[];
        default_vat_rate: number;
        vat_rates: Record<string, number> | null;
        enable_hospitalizations: boolean;
        enable_operating_rooms: boolean;
        enable_delivery_rooms: boolean;
        enable_emergency_rooms: boolean;
        enable_german_insurance: boolean;
        enable_inventory: boolean;
        auto_invoice_generation: boolean;
        require_payment_before_consultation: boolean;
        appointment_duration_default: number;
        max_appointments_per_day: number | null;
        business_hours: Record<string, any> | null;
    };
    countries: Array<{ code: string; name: string; currency: string; vat: number }>;
    currencies: Array<{ code: string; name: string; symbol: string }>;
    timezones: Array<{ value: string; label: string }>;
    languages: Array<{ code: string; name: string }>;
}

const props = defineProps<Props>();

const form = useForm({
    facility_type: props.settings.facility_type,
    facility_name: props.settings.facility_name,
    country_code: props.settings.country_code,
    currency: props.settings.currency,
    timezone: props.settings.timezone,
    language: props.settings.language,
    enabled_languages: props.settings.enabled_languages || [],
    default_vat_rate: props.settings.default_vat_rate,
    vat_rates: props.settings.vat_rates || {},
    enable_hospitalizations: props.settings.enable_hospitalizations,
    enable_operating_rooms: props.settings.enable_operating_rooms,
    enable_delivery_rooms: props.settings.enable_delivery_rooms,
    enable_emergency_rooms: props.settings.enable_emergency_rooms,
    enable_german_insurance: props.settings.enable_german_insurance,
    enable_inventory: props.settings.enable_inventory,
    auto_invoice_generation: props.settings.auto_invoice_generation,
    require_payment_before_consultation: props.settings.require_payment_before_consultation,
    appointment_duration_default: props.settings.appointment_duration_default,
    max_appointments_per_day: props.settings.max_appointments_per_day,
});

const showFacilityTypeDialog = ref(false);
const newFacilityType = ref<'clinic' | 'private_practice'>('private_practice');
const confirmChange = ref(false);

const submit = () => {
    form.put(route('admin.settings.application.update'), {
        preserveScroll: true,
    });
};

const openFacilityTypeDialog = () => {
    showFacilityTypeDialog.value = true;
    newFacilityType.value = form.facility_type === 'clinic' ? 'private_practice' : 'clinic';
    confirmChange.value = false;
};

const switchFacilityType = () => {
    if (!confirmChange.value) return;

    router.post(
        route('admin.settings.application.switch-facility-type'),
        {
            facility_type: newFacilityType.value,
            confirmation: true,
        },
        {
            preserveScroll: true,
            onSuccess: () => {
                showFacilityTypeDialog.value = false;
                form.facility_type = newFacilityType.value;

                // Auto-disable clinic features if switching to private practice
                if (newFacilityType.value === 'private_practice') {
                    form.enable_hospitalizations = false;
                    form.enable_operating_rooms = false;
                    form.enable_delivery_rooms = false;
                    form.enable_emergency_rooms = false;
                }
            },
        },
    );
};

const onCountryChange = () => {
    const country = props.countries.find((c) => c.code === form.country_code);
    if (country) {
        form.currency = country.currency;
        form.default_vat_rate = country.vat;
    }
};

const toggleLanguage = (langCode: string) => {
    const index = form.enabled_languages.indexOf(langCode);
    if (index > -1) {
        // Remove if already enabled (but keep at least one)
        if (form.enabled_languages.length > 1) {
            form.enabled_languages.splice(index, 1);
        }
    } else {
        // Add if not enabled
        form.enabled_languages.push(langCode);
    }
};

const getFacilityTypeLabel = (type: string) => {
    return type === 'clinic' ? t('admin_settings.facility.clinic') : t('admin_settings.facility.private_practice');
};
</script>

<template>
    <Head :title="t('admin_settings.application_title')" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('admin_settings.application_title') }}</h1>
                    <p class="text-muted-foreground">{{ t('admin_settings.application_subtitle') }}</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Type d'Etablissement -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="flex items-center gap-2">
                                    <Building class="h-5 w-5 text-blue-500" />
                                    <CardTitle>{{ t('admin_settings.facility.title') }}</CardTitle>
                                </div>
                                <CardDescription>{{ t('admin_settings.facility.description') }}</CardDescription>
                            </div>
                            <Badge v-if="settings.facility_type === 'clinic'" class="bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                <Hospital class="mr-1 h-3 w-3" />
                                {{ t('admin_settings.facility.clinic') }}
                            </Badge>
                            <Badge v-else class="bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                <Briefcase class="mr-1 h-3 w-3" />
                                {{ t('admin_settings.facility.private_practice') }}
                            </Badge>
                        </div>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="rounded-lg border-2 border-dashed p-4">
                            <div class="flex items-start gap-4">
                                <AlertCircle class="h-5 w-5 text-orange-500" />
                                <div class="flex-1">
                                    <p class="font-medium">{{ t('admin_settings.facility.current_type') }} {{ getFacilityTypeLabel(settings.facility_type) }}</p>
                                    <p class="text-sm text-muted-foreground">
                                        {{
                                            settings.facility_type === 'clinic'
                                                ? t('admin_settings.facility.clinic_features')
                                                : t('admin_settings.facility.private_features')
                                        }}
                                    </p>
                                </div>
                                <Button @click="openFacilityTypeDialog" type="button" variant="outline">{{ t('admin_settings.facility.change_type') }}</Button>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label for="facility_name">{{ t('admin_settings.facility.name') }}</Label>
                            <Input id="facility_name" v-model="form.facility_name" :placeholder="t('admin_settings.facility.name_placeholder')" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Localisation & Devise -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Globe class="h-5 w-5 text-purple-500" />
                            <CardTitle>{{ t('admin_settings.localization.title') }}</CardTitle>
                        </div>
                        <CardDescription>{{ t('admin_settings.localization.description') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="country_code">{{ t('admin_settings.localization.country') }}</Label>
                                <Select v-model="form.country_code" @update:model-value="onCountryChange">
                                    <SelectTrigger>
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="country in countries" :key="country.code" :value="country.code">
                                            {{ country.name }} ({{ country.code }})
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>

                            <div class="space-y-2">
                                <Label for="currency">{{ t('admin_settings.localization.currency') }}</Label>
                                <Select v-model="form.currency">
                                    <SelectTrigger>
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="currency in currencies" :key="currency.code" :value="currency.code">
                                            {{ currency.name }} ({{ currency.symbol }})
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="timezone">{{ t('admin_settings.localization.timezone') }}</Label>
                                <Select v-model="form.timezone">
                                    <SelectTrigger>
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="tz in timezones" :key="tz.value" :value="tz.value">
                                            {{ tz.label }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>

                            <div class="space-y-2">
                                <Label for="language">{{ t('admin_settings.localization.default_language') }}</Label>
                                <Select v-model="form.language">
                                    <SelectTrigger>
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="lang in languages" :key="lang.code" :value="lang.code">
                                            {{ lang.name }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label>{{ t('admin_settings.localization.enabled_languages') }}</Label>
                            <div class="flex gap-4">
                                <div v-for="lang in languages" :key="lang.code" class="flex items-center space-x-2">
                                    <Checkbox
                                        :id="`lang-${lang.code}`"
                                        :checked="form.enabled_languages.includes(lang.code)"
                                        @update:checked="toggleLanguage(lang.code)"
                                    />
                                    <Label :for="`lang-${lang.code}`" class="cursor-pointer">{{ lang.name }}</Label>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Taxation (TVA) -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <DollarSign class="h-5 w-5 text-green-500" />
                            <CardTitle>{{ t('admin_settings.vat.title') }}</CardTitle>
                        </div>
                        <CardDescription>{{ t('admin_settings.vat.description') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="default_vat_rate">{{ t('admin_settings.vat.default_rate') }}</Label>
                            <Input id="default_vat_rate" v-model.number="form.default_vat_rate" type="number" step="0.01" min="0" max="100" />
                        </div>

                        <div class="rounded-lg bg-blue-50 p-4 dark:bg-blue-950">
                            <p class="text-sm text-blue-900 dark:text-blue-100">
                                <strong>Note:</strong> {{ t('admin_settings.vat.note') }}
                            </p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Fonctionnalites Clinique -->
                <Card v-if="form.facility_type === 'clinic'">
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Hospital class="h-5 w-5 text-red-500" />
                            <CardTitle>{{ t('admin_settings.clinic_features.title') }}</CardTitle>
                        </div>
                        <CardDescription>{{ t('admin_settings.clinic_features.description') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label for="enable_hospitalizations">{{ t('admin_settings.clinic_features.hospitalizations') }}</Label>
                                <p class="text-sm text-muted-foreground">{{ t('admin_settings.clinic_features.hospitalizations_description') }}</p>
                            </div>
                            <Switch id="enable_hospitalizations" v-model:checked="form.enable_hospitalizations" />
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label for="enable_operating_rooms">{{ t('admin_settings.clinic_features.operating_rooms') }}</Label>
                                <p class="text-sm text-muted-foreground">{{ t('admin_settings.clinic_features.operating_rooms_description') }}</p>
                            </div>
                            <Switch id="enable_operating_rooms" v-model:checked="form.enable_operating_rooms" />
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label for="enable_delivery_rooms">{{ t('admin_settings.clinic_features.delivery_rooms') }}</Label>
                                <p class="text-sm text-muted-foreground">{{ t('admin_settings.clinic_features.delivery_rooms_description') }}</p>
                            </div>
                            <Switch id="enable_delivery_rooms" v-model:checked="form.enable_delivery_rooms" />
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label for="enable_emergency_rooms">{{ t('admin_settings.clinic_features.emergency_rooms') }}</Label>
                                <p class="text-sm text-muted-foreground">{{ t('admin_settings.clinic_features.emergency_rooms_description') }}</p>
                            </div>
                            <Switch id="enable_emergency_rooms" v-model:checked="form.enable_emergency_rooms" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Options Generales -->
                <Card>
                    <CardHeader>
                        <CardTitle>{{ t('admin_settings.options.title') }}</CardTitle>
                        <CardDescription>{{ t('admin_settings.options.description') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label for="enable_german_insurance">{{ t('admin_settings.options.german_insurance') }}</Label>
                                <p class="text-sm text-muted-foreground">{{ t('admin_settings.options.german_insurance_description') }}</p>
                            </div>
                            <Switch id="enable_german_insurance" v-model:checked="form.enable_german_insurance" />
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label for="enable_inventory">{{ t('admin_settings.options.inventory') }}</Label>
                                <p class="text-sm text-muted-foreground">{{ t('admin_settings.options.inventory_description') }}</p>
                            </div>
                            <Switch id="enable_inventory" v-model:checked="form.enable_inventory" />
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label for="auto_invoice_generation">{{ t('admin_settings.options.auto_invoice') }}</Label>
                                <p class="text-sm text-muted-foreground">{{ t('admin_settings.options.auto_invoice_description') }}</p>
                            </div>
                            <Switch id="auto_invoice_generation" v-model:checked="form.auto_invoice_generation" />
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label for="require_payment_before_consultation">{{ t('admin_settings.options.payment_before') }}</Label>
                                <p class="text-sm text-muted-foreground">{{ t('admin_settings.options.payment_before_description') }}</p>
                            </div>
                            <Switch id="require_payment_before_consultation" v-model:checked="form.require_payment_before_consultation" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Rendez-vous -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Clock class="h-5 w-5 text-orange-500" />
                            <CardTitle>{{ t('admin_settings.appointments.config_title') }}</CardTitle>
                        </div>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="appointment_duration_default">{{ t('admin_settings.appointments.duration') }}</Label>
                                <Input
                                    id="appointment_duration_default"
                                    v-model.number="form.appointment_duration_default"
                                    type="number"
                                    min="5"
                                    step="5"
                                />
                            </div>

                            <div class="space-y-2">
                                <Label for="max_appointments_per_day">{{ t('admin_settings.appointments.max_per_day') }}</Label>
                                <Input
                                    id="max_appointments_per_day"
                                    v-model.number="form.max_appointments_per_day"
                                    type="number"
                                    min="1"
                                    :placeholder="t('admin_settings.appointments.unlimited')"
                                />
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Actions -->
                <div class="flex justify-end gap-2">
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? t('admin_settings.actions.saving') : t('admin_settings.actions.save_settings') }}
                    </Button>
                </div>
            </form>
        </div>

        <!-- Facility Type Change Dialog -->
        <Dialog v-model:open="showFacilityTypeDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle class="flex items-center gap-2">
                        <Shield class="h-5 w-5 text-orange-500" />
                        {{ t('admin_settings.dialog.change_type_title') }}
                    </DialogTitle>
                    <DialogDescription>{{ t('admin_settings.dialog.change_type_description') }}</DialogDescription>
                </DialogHeader>

                <div class="space-y-4 py-4">
                    <div class="rounded-lg border-2 border-orange-200 bg-orange-50 p-4 dark:border-orange-800 dark:bg-orange-950">
                        <div class="flex items-start gap-3">
                            <AlertCircle class="h-5 w-5 text-orange-600" />
                            <div class="space-y-1">
                                <p class="font-medium text-orange-900 dark:text-orange-100">{{ t('admin_settings.dialog.attention') }}</p>
                                <p class="text-sm text-orange-800 dark:text-orange-200">
                                    {{ t('admin_settings.dialog.switch_from_to', { from: getFacilityTypeLabel(settings.facility_type), to: getFacilityTypeLabel(newFacilityType) }) }}
                                </p>
                                <ul class="ml-4 list-disc space-y-1 text-sm text-orange-800 dark:text-orange-200">
                                    <li v-if="newFacilityType === 'private_practice'">
                                        {{ t('admin_settings.dialog.disable_clinic_features') }}
                                    </li>
                                    <li v-if="newFacilityType === 'clinic'">
                                        {{ t('admin_settings.dialog.enable_clinic_modules') }}
                                    </li>
                                    <li>{{ t('admin_settings.dialog.modify_ui') }}</li>
                                    <li>{{ t('admin_settings.dialog.adjust_pricing') }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-start space-x-2">
                        <Checkbox id="confirm-change" v-model:checked="confirmChange" />
                        <Label for="confirm-change" class="cursor-pointer text-sm">
                            {{ t('admin_settings.dialog.confirm_understanding') }}
                        </Label>
                    </div>
                </div>

                <DialogFooter>
                    <Button @click="showFacilityTypeDialog = false" type="button" variant="outline">{{ t('admin_settings.actions.cancel') }}</Button>
                    <Button @click="switchFacilityType" type="button" :disabled="!confirmChange" variant="default">{{ t('admin_settings.dialog.confirm_change') }}</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
