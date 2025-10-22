<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { Checkbox } from '@/components/ui/checkbox';
import { ArrowLeft, Save } from 'lucide-vue-next';

interface Props {
    recurringInvoice: any;
    patients: any[];
    doctors: any[];
    insurances: any[];
}

const props = defineProps<Props>();

const form = useForm({
    patient_id: props.recurringInvoice.patient_id,
    doctor_id: props.recurringInvoice.doctor_id || '',
    frequency: props.recurringInvoice.frequency,
    interval: props.recurringInvoice.interval,
    subtotal: props.recurringInvoice.subtotal,
    tax_rate: props.recurringInvoice.tax_rate,
    discount: props.recurringInvoice.discount || 0,
    insurance_id: props.recurringInvoice.insurance_id || '',
    insurance_coverage: props.recurringInvoice.insurance_coverage || 0,
    description: props.recurringInvoice.description,
    notes: props.recurringInvoice.notes || '',
    start_date: props.recurringInvoice.start_date,
    end_date: props.recurringInvoice.end_date || '',
    max_occurrences: props.recurringInvoice.max_occurrences || null,
    auto_send_email: props.recurringInvoice.auto_send_email || false,
    auto_send_sms: props.recurringInvoice.auto_send_sms || false,
});

const total = computed(() => {
    const subtotal = parseFloat(String(form.subtotal)) || 0;
    const taxRate = parseFloat(String(form.tax_rate)) || 0;
    const discount = parseFloat(String(form.discount)) || 0;
    const insuranceCoverage = parseFloat(String(form.insurance_coverage)) || 0;

    const subtotalAfterDiscount = subtotal - discount;
    const taxAmount = (subtotalAfterDiscount * taxRate) / 100;
    const totalBeforeInsurance = subtotalAfterDiscount + taxAmount;
    const finalTotal = totalBeforeInsurance - insuranceCoverage;

    return Math.max(0, finalTotal);
});

const submit = () => {
    form.put(route('admin.recurring-invoices.update', props.recurringInvoice.id));
};
</script>

<template>
    <Head title="Modifier Facture Récurrente" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <div class="flex items-center gap-4">
                <Button
                    variant="outline"
                    size="sm"
                    @click="router.visit(route('admin.recurring-invoices.show', recurringInvoice.id))"
                >
                    <ArrowLeft class="h-4 w-4" />
                </Button>
                <h1 class="text-3xl font-bold tracking-tight">Modifier Facture Récurrente</h1>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Informations Patient et Médecin -->
                <Card>
                    <CardHeader>
                        <CardTitle>Informations Générales</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label>Patient *</Label>
                                <select
                                    v-model="form.patient_id"
                                    class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                    required
                                >
                                    <option value="">Sélectionner un patient</option>
                                    <option v-for="patient in patients" :key="patient.id" :value="patient.id">
                                        {{ patient.name }} - {{ patient.email }}
                                    </option>
                                </select>
                                <p v-if="form.errors.patient_id" class="text-sm text-red-600">{{ form.errors.patient_id }}</p>
                            </div>

                            <div class="space-y-2">
                                <Label>Médecin</Label>
                                <select
                                    v-model="form.doctor_id"
                                    class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                >
                                    <option value="">Sélectionner un médecin</option>
                                    <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                                        Dr. {{ doctor.name }}
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label>Description *</Label>
                            <Input
                                v-model="form.description"
                                placeholder="Ex: Consultation mensuelle, Abonnement kinésithérapie..."
                                required
                            />
                            <p v-if="form.errors.description" class="text-sm text-red-600">{{ form.errors.description }}</p>
                        </div>

                        <div class="space-y-2">
                            <Label>Notes</Label>
                            <Textarea v-model="form.notes" rows="3" placeholder="Notes internes..." />
                        </div>
                    </CardContent>
                </Card>

                <!-- Fréquence et Récurrence -->
                <Card>
                    <CardHeader>
                        <CardTitle>Paramètres de Récurrence</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label>Fréquence *</Label>
                                <select
                                    v-model="form.frequency"
                                    class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                    required
                                >
                                    <option value="daily">Quotidien</option>
                                    <option value="weekly">Hebdomadaire</option>
                                    <option value="biweekly">Bimensuel</option>
                                    <option value="monthly">Mensuel</option>
                                    <option value="quarterly">Trimestriel</option>
                                    <option value="yearly">Annuel</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <Label>Intervalle *</Label>
                                <Input
                                    v-model.number="form.interval"
                                    type="number"
                                    min="1"
                                    placeholder="Ex: 2 pour tous les 2 mois"
                                    required
                                />
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div class="space-y-2">
                                <Label>Date de Début *</Label>
                                <Input v-model="form.start_date" type="date" required />
                            </div>

                            <div class="space-y-2">
                                <Label>Date de Fin</Label>
                                <Input v-model="form.end_date" type="date" />
                            </div>

                            <div class="space-y-2">
                                <Label>Nombre Max d'Occurrences</Label>
                                <Input v-model.number="form.max_occurrences" type="number" min="1" />
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Montants et Calculs -->
                <Card>
                    <CardHeader>
                        <CardTitle>Détails Financiers</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label>Sous-total (HT) *</Label>
                                <Input v-model.number="form.subtotal" type="number" step="0.01" min="0" required />
                            </div>

                            <div class="space-y-2">
                                <Label>Taux de TVA (%) *</Label>
                                <Input v-model.number="form.tax_rate" type="number" step="0.01" min="0" max="100" required />
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label>Remise</Label>
                                <Input v-model.number="form.discount" type="number" step="0.01" min="0" />
                            </div>

                            <div class="space-y-2">
                                <Label>Assurance</Label>
                                <select
                                    v-model="form.insurance_id"
                                    class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                >
                                    <option value="">Aucune</option>
                                    <option v-for="insurance in insurances" :key="insurance.id" :value="insurance.id">
                                        {{ insurance.name }}
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div v-if="form.insurance_id" class="space-y-2">
                            <Label>Couverture Assurance</Label>
                            <Input v-model.number="form.insurance_coverage" type="number" step="0.01" min="0" />
                        </div>

                        <!-- Total Calculé -->
                        <div class="rounded-lg border bg-muted p-4">
                            <div class="space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span>Sous-total:</span>
                                    <span>{{ form.subtotal.toFixed(2) }} €</span>
                                </div>
                                <div v-if="form.discount > 0" class="flex justify-between text-sm text-red-600 dark:text-red-400">
                                    <span>Remise:</span>
                                    <span>- {{ form.discount.toFixed(2) }} €</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span>TVA ({{ form.tax_rate }}%):</span>
                                    <span>{{ (((form.subtotal - form.discount) * form.tax_rate) / 100).toFixed(2) }} €</span>
                                </div>
                                <div v-if="form.insurance_coverage > 0" class="flex justify-between text-sm text-green-600 dark:text-green-400">
                                    <span>Couverture Assurance:</span>
                                    <span>- {{ form.insurance_coverage.toFixed(2) }} €</span>
                                </div>
                                <div class="flex justify-between border-t pt-2 text-lg font-bold">
                                    <span>Total TTC:</span>
                                    <span>{{ total.toFixed(2) }} €</span>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Options de Notification -->
                <Card>
                    <CardHeader>
                        <CardTitle>Notifications Automatiques</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center space-x-2">
                            <Checkbox id="auto_send_email" v-model:checked="form.auto_send_email" />
                            <Label for="auto_send_email" class="cursor-pointer">
                                Envoyer automatiquement par email au patient
                            </Label>
                        </div>

                        <div class="flex items-center space-x-2">
                            <Checkbox id="auto_send_sms" v-model:checked="form.auto_send_sms" />
                            <Label for="auto_send_sms" class="cursor-pointer">
                                Envoyer automatiquement par SMS au patient
                            </Label>
                        </div>
                    </CardContent>
                </Card>

                <!-- Actions -->
                <div class="flex justify-end gap-4">
                    <Button
                        type="button"
                        variant="outline"
                        @click="router.visit(route('admin.recurring-invoices.show', recurringInvoice.id))"
                    >
                        Annuler
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? 'Enregistrement...' : 'Enregistrer les Modifications' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
