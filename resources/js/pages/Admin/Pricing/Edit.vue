<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Switch } from '@/components/ui/switch';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, DollarSign, History, Save, Trash2, Users } from 'lucide-vue-next';
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

interface DoctorOverride {
    id: number;
    doctor: {
        id: number;
        user: {
            name: string;
        };
    };
    custom_price: number;
    custom_vat_rate: number | null;
    is_active: boolean;
}

interface PricingHistory {
    id: number;
    old_price: number;
    new_price: number;
    changed_by: {
        name: string;
    };
    changed_at: string;
    change_reason: string;
}

interface Props {
    service: {
        id: number;
        service_code: string;
        service_name: string;
        description: string;
        service_category: string;
        base_price: number;
        vat_rate: number;
        price_with_vat: number;
        currency: string;
        duration_minutes: number | null;
        requires_room: boolean;
        requires_anesthesia: boolean;
        insurance_reimbursement_rate: number | null;
        goe_code: string | null;
        ebm_code: string | null;
        is_active: boolean;
        notes: string | null;
        doctor_overrides: DoctorOverride[];
        pricing_history: PricingHistory[];
    };
    categories: Array<{ value: string; label: string }>;
    settings: {
        currency: string;
        default_vat_rate: number;
    };
}

const props = defineProps<Props>();

const form = useForm({
    service_name: props.service.service_name,
    description: props.service.description || '',
    service_category: props.service.service_category,
    base_price: props.service.base_price,
    vat_rate: props.service.vat_rate,
    duration_minutes: props.service.duration_minutes,
    requires_room: props.service.requires_room,
    requires_anesthesia: props.service.requires_anesthesia,
    insurance_reimbursement_rate: props.service.insurance_reimbursement_rate,
    goe_code: props.service.goe_code || '',
    ebm_code: props.service.ebm_code || '',
    is_active: props.service.is_active,
    notes: props.service.notes || '',
    change_reason: '',
});

const showChangeReason = ref(false);

const submit = () => {
    // Show change reason field if price changed
    if (form.base_price !== props.service.base_price && !showChangeReason.value) {
        showChangeReason.value = true;
        return;
    }

    form.put(route('admin.pricing.update', props.service.id), {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(route('admin.pricing.index'));
        },
    });
};

const deleteService = () => {
    if (confirm(t('pricing.confirm_delete'))) {
        router.delete(route('admin.pricing.destroy', props.service.id));
    }
};

const goBack = () => {
    router.visit(route('admin.pricing.index'));
};

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: props.service.currency,
    }).format(amount);
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <Head :title="`${t('pricing.edit_service_title')} - ${service.service_name}`" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <Button @click="goBack" variant="ghost" size="sm">
                            <ArrowLeft class="h-4 w-4" />
                        </Button>
                        <h1 class="text-3xl font-bold tracking-tight">{{ t('pricing.edit_service_title') }}</h1>
                    </div>
                    <p class="text-muted-foreground">{{ service.service_code }} - {{ service.service_name }}</p>
                </div>
                <Button @click="deleteService" variant="destructive" size="sm">
                    <Trash2 class="mr-2 h-4 w-4" />
                    {{ t('pricing.delete') }}
                </Button>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Form -->
                <div class="lg:col-span-2">
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Informations de Base -->
                        <Card>
                            <CardHeader>
                                <CardTitle>{{ t('pricing.basic_info') }}</CardTitle>
                                <CardDescription>{{ t('pricing.service_details') }}</CardDescription>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                    <div class="space-y-2">
                                        <Label>{{ t('pricing.service_code') }}</Label>
                                        <Input :value="service.service_code" readonly class="bg-muted" />
                                    </div>

                                    <div class="space-y-2">
                                        <Label for="service_category">{{ t('pricing.category') }}</Label>
                                        <Select v-model="form.service_category">
                                            <SelectTrigger>
                                                <SelectValue />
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
                                    <Label for="service_name">{{ t('pricing.service_name') }}</Label>
                                    <Input id="service_name" v-model="form.service_name" />
                                </div>

                                <div class="space-y-2">
                                    <Label for="description">{{ t('pricing.description') }}</Label>
                                    <Textarea id="description" v-model="form.description" rows="3" />
                                </div>

                                <div class="flex items-center justify-between">
                                    <div class="space-y-0.5">
                                        <Label for="is_active">{{ t('pricing.service_active') }}</Label>
                                        <p class="text-sm text-muted-foreground">{{ t('pricing.service_active_description') }}</p>
                                    </div>
                                    <Switch id="is_active" v-model:checked="form.is_active" />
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
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                    <div class="space-y-2">
                                        <Label for="base_price">{{ t('pricing.base_price') }}</Label>
                                        <Input id="base_price" v-model.number="form.base_price" type="number" step="0.01" min="0" />
                                    </div>

                                    <div class="space-y-2">
                                        <Label for="vat_rate">{{ t('pricing.vat_rate') }}</Label>
                                        <Input id="vat_rate" v-model.number="form.vat_rate" type="number" step="0.01" min="0" max="100" />
                                    </div>
                                </div>

                                <div v-if="form.base_price > 0" class="rounded-lg bg-blue-50 p-4 dark:bg-blue-950">
                                    <div class="text-sm font-medium text-blue-900 dark:text-blue-100">
                                        {{ t('pricing.price_incl_vat_calculated') }}
                                    </div>
                                    <div class="text-2xl font-bold text-blue-900 dark:text-blue-100">
                                        {{ (form.base_price * (1 + form.vat_rate / 100)).toFixed(2) }} {{ service.currency }}
                                    </div>
                                </div>

                                <div v-if="showChangeReason" class="space-y-2">
                                    <Label for="change_reason">{{ t('pricing.change_reason') }}</Label>
                                    <Textarea
                                        id="change_reason"
                                        v-model="form.change_reason"
                                        :placeholder="t('pricing.change_reason_placeholder')"
                                        rows="2"
                                    />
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
                                    />
                                </div>
                            </CardContent>
                        </Card>

                        <!-- Codes Medicaux -->
                        <Card>
                            <CardHeader>
                                <CardTitle>{{ t('pricing.medical_codes') }}</CardTitle>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                    <div class="space-y-2">
                                        <Label for="goe_code">{{ t('pricing.goe_code') }}</Label>
                                        <Input id="goe_code" v-model="form.goe_code" />
                                    </div>

                                    <div class="space-y-2">
                                        <Label for="ebm_code">{{ t('pricing.ebm_code') }}</Label>
                                        <Input id="ebm_code" v-model="form.ebm_code" />
                                    </div>
                                </div>
                            </CardContent>
                        </Card>

                        <!-- Parametres Additionnels -->
                        <Card>
                            <CardHeader>
                                <CardTitle>{{ t('pricing.parameters') }}</CardTitle>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div class="space-y-2">
                                    <Label for="duration_minutes">{{ t('pricing.duration') }}</Label>
                                    <Input id="duration_minutes" v-model.number="form.duration_minutes" type="number" min="1" />
                                </div>

                                <div class="flex items-center justify-between">
                                    <Label for="requires_room">{{ t('pricing.requires_room') }}</Label>
                                    <Switch id="requires_room" v-model:checked="form.requires_room" />
                                </div>

                                <div class="flex items-center justify-between">
                                    <Label for="requires_anesthesia">{{ t('pricing.requires_anesthesia') }}</Label>
                                    <Switch id="requires_anesthesia" v-model:checked="form.requires_anesthesia" />
                                </div>

                                <div class="space-y-2">
                                    <Label for="notes">{{ t('pricing.internal_notes') }}</Label>
                                    <Textarea id="notes" v-model="form.notes" rows="3" />
                                </div>
                            </CardContent>
                        </Card>

                        <!-- Actions -->
                        <div class="flex justify-end gap-2">
                            <Button @click="goBack" type="button" variant="outline">{{ t('pricing.cancel') }}</Button>
                            <Button type="submit" :disabled="form.processing">
                                <Save class="mr-2 h-4 w-4" />
                                {{ form.processing ? t('pricing.saving') : t('pricing.save') }}
                            </Button>
                        </div>
                    </form>
                </div>

                <!-- Sidebar: Doctor Overrides & History -->
                <div class="space-y-6">
                    <!-- Doctor Overrides -->
                    <Card v-if="service.doctor_overrides.length > 0">
                        <CardHeader>
                            <div class="flex items-center gap-2">
                                <Users class="h-5 w-5 text-purple-500" />
                                <CardTitle class="text-lg">{{ t('pricing.custom_rates') }}</CardTitle>
                            </div>
                        </CardHeader>
                        <CardContent class="space-y-2">
                            <div v-for="override in service.doctor_overrides" :key="override.id" class="rounded-lg border p-3 hover:bg-muted/50">
                                <div class="font-medium">{{ override.doctor.user.name }}</div>
                                <div class="text-sm text-muted-foreground">{{ formatCurrency(override.custom_price) }}</div>
                                <Badge v-if="override.is_active" class="mt-1 text-xs" variant="outline">
                                    {{ t('pricing.active_status') }}
                                </Badge>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Pricing History -->
                    <Card v-if="service.pricing_history.length > 0">
                        <CardHeader>
                            <div class="flex items-center gap-2">
                                <History class="h-5 w-5 text-orange-500" />
                                <CardTitle class="text-lg">{{ t('pricing.pricing_history') }}</CardTitle>
                            </div>
                        </CardHeader>
                        <CardContent class="space-y-3">
                            <div v-for="history in service.pricing_history.slice(0, 5)" :key="history.id" class="rounded-lg border p-3 text-sm">
                                <div class="flex items-center justify-between">
                                    <span class="font-medium">{{ formatCurrency(history.old_price) }}</span>
                                    <span class="text-muted-foreground">-></span>
                                    <span class="font-medium text-green-600">{{ formatCurrency(history.new_price) }}</span>
                                </div>
                                <div class="mt-1 text-xs text-muted-foreground">{{ formatDate(history.changed_at) }}</div>
                                <div class="text-xs text-muted-foreground">{{ t('pricing.by') }} {{ history.changed_by.name }}</div>
                                <div v-if="history.change_reason" class="mt-1 text-xs italic">{{ history.change_reason }}</div>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
