<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { useI18n } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save } from 'lucide-vue-next';

const { t } = useI18n();

interface Props {
    invoice: any;
    patients?: any[];
    doctors?: any[];
    appointments?: any[];
    insurances?: any[];
}

const props = defineProps<Props>();

const form = useForm({
    patient_id: props.invoice.patient_id,
    doctor_id: props.invoice.doctor_id,
    appointment_id: props.invoice.appointment_id,
    issue_date: props.invoice.issue_date,
    due_date: props.invoice.due_date || '',
    subtotal: props.invoice.subtotal || 0,
    tax_rate: props.invoice.tax_rate || 0,
    discount: props.invoice.discount || 0,
    insurance_id: props.invoice.insurance_id,
    insurance_coverage: props.invoice.insurance_coverage || 0,
    notes: props.invoice.notes || '',
});

const submit = () => {
    form.put(route('admin.invoices.update', props.invoice.id), {
        onSuccess: () => {
            router.visit(route('admin.invoices.show', props.invoice.id));
        },
    });
};
</script>

<template>
    <Head :title="t('ui.admin.invoices.edit')" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="sm" @click="router.visit(route('admin.invoices.show', invoice.id))">
                    <ArrowLeft class="h-4 w-4" />
                </Button>
                <div>
                    <h1 class="text-3xl font-bold">{{ t('ui.admin.invoices.edit') }}</h1>
                    <p class="text-muted-foreground">{{ invoice.invoice_number }}</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <Card>
                    <CardHeader
                        ><CardTitle>{{ t('ui.admin.invoices.information') }}</CardTitle></CardHeader
                    >
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label>{{ t('ui.admin.invoices.patient') }} *</Label>
                                <select v-model="form.patient_id" class="w-full rounded-md border px-3 py-2" required>
                                    <option v-for="p in patients" :key="p.id" :value="p.id">{{ p.user.name }}</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <Label>{{ t('ui.admin.invoices.doctor') }} *</Label>
                                <select v-model="form.doctor_id" class="w-full rounded-md border px-3 py-2" required>
                                    <option v-for="d in doctors" :key="d.id" :value="d.id">Dr. {{ d.user.name }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label>{{ t('ui.admin.invoices.issue_date') }} *</Label>
                                <Input v-model="form.issue_date" type="date" required />
                            </div>
                            <div class="space-y-2">
                                <Label>{{ t('ui.admin.invoices.due_date') }} *</Label>
                                <Input v-model="form.due_date" type="date" required />
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div class="space-y-2">
                                <Label>{{ t('ui.admin.invoices.subtotal') }} *</Label>
                                <Input v-model.number="form.subtotal" type="number" step="0.01" min="0" required />
                            </div>
                            <div class="space-y-2">
                                <Label>{{ t('ui.admin.invoices.tax_rate') }}</Label>
                                <Input v-model.number="form.tax_rate" type="number" step="0.01" min="0" max="100" />
                            </div>
                            <div class="space-y-2">
                                <Label>{{ t('ui.admin.invoices.discount') }}</Label>
                                <Input v-model.number="form.discount" type="number" step="0.01" min="0" />
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label>{{ t('ui.admin.invoices.notes') }}</Label>
                            <Textarea v-model="form.notes" rows="3" />
                        </div>
                    </CardContent>
                </Card>

                <div class="flex justify-end gap-4">
                    <Button type="button" variant="outline" @click="router.visit(route('admin.invoices.show', invoice.id))">{{
                        t('ui.actions.cancel')
                    }}</Button>
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? t('ui.admin.invoices.saving') : t('ui.actions.save') }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
