<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Switch } from '@/components/ui/switch';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, DollarSign, Save } from 'lucide-vue-next';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

interface Props {
    settings: {
        currency: string;
        default_vat_rate: number;
        facility_type: 'clinic' | 'private_practice';
    };
    categories: Array<{ value: string; label: string }>;
}

const props = defineProps<Props>();

const form = useForm({
    service_code: '',
    service_name: '',
    description: '',
    service_category: 'consultation',
    base_price: 0,
    vat_rate: props.settings.default_vat_rate,
    currency: props.settings.currency,
    duration_minutes: null,
    requires_room: false,
    requires_anesthesia: false,
    insurance_reimbursement_rate: null,
    goe_code: '',
    ebm_code: '',
    notes: '',
});

const submit = () => {
    form.post(route('admin.pricing.store'), {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(route('admin.pricing.index'));
        },
    });
};

const goBack = () => {
    router.visit(route('admin.pricing.index'));
};
</script>

<template>
    <Head :title="t('pricing.page_title_new')" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <Button @click="goBack" variant="ghost" size="sm">
                            <ArrowLeft class="h-4 w-4" />
                        </Button>
                        <h1 class="text-3xl font-bold tracking-tight">{{ t('pricing.new_service_title') }}</h1>
                    </div>
                    <p class="text-muted-foreground">{{ t('pricing.new_service_subtitle') }}</p>
                </div>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="space-y-6">
                <!-- Informations de Base -->
                <Card>
                    <CardHeader>
                        <CardTitle>{{ t('pricing.basic_info') }}</CardTitle>
                        <CardDescription>{{ t('pricing.basic_info_description') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="service_code"> {{ t('pricing.service_code') }} <span class="text-red-500">*</span> </Label>
                                <Input
                                    id="service_code"
                                    v-model="form.service_code"
                                    :placeholder="t('pricing.placeholder_code')"
                                    :class="{ 'border-red-500': form.errors.service_code }"
                                />
                                <p v-if="form.errors.service_code" class="text-sm text-red-500">
                                    {{ form.errors.service_code }}
                                </p>
                            </div>

                            <div class="space-y-2">
                                <Label for="service_category"> {{ t('pricing.category') }} <span class="text-red-500">*</span> </Label>
                                <Select v-model="form.service_category">
                                    <SelectTrigger>
                                        <SelectValue :placeholder="t('pricing.select_category')" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="category in categories" :key="category.value" :value="category.value">
                                            {{ category.label }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label for="service_name"> {{ t('pricing.service_name') }} <span class="text-red-500">*</span> </Label>
                            <Input
                                id="service_name"
                                v-model="form.service_name"
                                :placeholder="t('pricing.placeholder_name')"
                                :class="{ 'border-red-500': form.errors.service_name }"
                            />
                            <p v-if="form.errors.service_name" class="text-sm text-red-500">
                                {{ form.errors.service_name }}
                            </p>
                        </div>

                        <div class="space-y-2">
                            <Label for="description">{{ t('pricing.description') }}</Label>
                            <Textarea id="description" v-model="form.description" :placeholder="t('pricing.placeholder_description')" rows="3" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Tarification -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <DollarSign class="h-5 w-5 text-green-500" />
                            <CardTitle>{{ t('pricing.pricing') }}</CardTitle>
                        </div>
                        <CardDescription>{{ t('pricing.pricing_description') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div class="space-y-2">
                                <Label for="base_price"> {{ t('pricing.base_price') }} <span class="text-red-500">*</span> </Label>
                                <Input
                                    id="base_price"
                                    v-model.number="form.base_price"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    :class="{ 'border-red-500': form.errors.base_price }"
                                />
                                <p v-if="form.errors.base_price" class="text-sm text-red-500">
                                    {{ form.errors.base_price }}
                                </p>
                            </div>

                            <div class="space-y-2">
                                <Label for="vat_rate"> {{ t('pricing.vat_rate') }} <span class="text-red-500">*</span> </Label>
                                <Input id="vat_rate" v-model.number="form.vat_rate" type="number" step="0.01" min="0" max="100" />
                            </div>

                            <div class="space-y-2">
                                <Label for="currency">{{ t('pricing.currency') }}</Label>
                                <Input id="currency" v-model="form.currency" readonly class="bg-muted" />
                            </div>
                        </div>

                        <div v-if="form.base_price > 0" class="rounded-lg bg-blue-50 p-4 dark:bg-blue-950">
                            <div class="text-sm font-medium text-blue-900 dark:text-blue-100">{{ t('pricing.price_incl_vat_calculated') }}</div>
                            <div class="text-2xl font-bold text-blue-900 dark:text-blue-100">
                                {{ (form.base_price * (1 + form.vat_rate / 100)).toFixed(2) }} {{ form.currency }}
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label for="insurance_reimbursement_rate">{{ t('pricing.insurance_reimbursement_rate') }}</Label>
                            <Input
                                id="insurance_reimbursement_rate"
                                v-model.number="form.insurance_reimbursement_rate"
                                type="number"
                                step="0.01"
                                min="0"
                                max="100"
                                :placeholder="t('pricing.optional')"
                            />
                        </div>
                    </CardContent>
                </Card>

                <!-- Codes Medicaux (pour Allemagne/Europe) -->
                <Card>
                    <CardHeader>
                        <CardTitle>{{ t('pricing.medical_codes') }}</CardTitle>
                        <CardDescription>{{ t('pricing.medical_codes_description') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="goe_code">{{ t('pricing.goe_code') }}</Label>
                                <Input id="goe_code" v-model="form.goe_code" :placeholder="t('pricing.placeholder_goe')" />
                            </div>

                            <div class="space-y-2">
                                <Label for="ebm_code">{{ t('pricing.ebm_code') }}</Label>
                                <Input id="ebm_code" v-model="form.ebm_code" :placeholder="t('pricing.placeholder_ebm')" />
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Parametres Additionnels -->
                <Card>
                    <CardHeader>
                        <CardTitle>{{ t('pricing.additional_settings') }}</CardTitle>
                        <CardDescription>{{ t('pricing.additional_settings_description') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="duration_minutes">{{ t('pricing.duration_minutes') }}</Label>
                            <Input
                                id="duration_minutes"
                                v-model.number="form.duration_minutes"
                                type="number"
                                min="1"
                                :placeholder="t('pricing.placeholder_duration')"
                            />
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label for="requires_room">{{ t('pricing.requires_room') }}</Label>
                                <p class="text-sm text-muted-foreground">{{ t('pricing.requires_room_description') }}</p>
                            </div>
                            <Switch id="requires_room" v-model:checked="form.requires_room" />
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label for="requires_anesthesia">{{ t('pricing.requires_anesthesia') }}</Label>
                                <p class="text-sm text-muted-foreground">{{ t('pricing.requires_anesthesia_description') }}</p>
                            </div>
                            <Switch id="requires_anesthesia" v-model:checked="form.requires_anesthesia" />
                        </div>

                        <div class="space-y-2">
                            <Label for="notes">{{ t('pricing.internal_notes') }}</Label>
                            <Textarea id="notes" v-model="form.notes" :placeholder="t('pricing.placeholder_notes')" rows="3" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Actions -->
                <div class="flex justify-end gap-2">
                    <Button @click="goBack" type="button" variant="outline">{{ t('pricing.cancel') }}</Button>
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? t('pricing.saving') : t('pricing.create_service') }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
