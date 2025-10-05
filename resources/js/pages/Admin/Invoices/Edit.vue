<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { ArrowLeft, Save, Plus, Trash2 } from 'lucide-vue-next';

interface Props {
    invoice: any;
    patients?: any[];
    doctors?: any[];
}

const props = defineProps<Props>();

const form = useForm({
    patient_id: props.invoice.patient_id,
    doctor_id: props.invoice.doctor_id,
    issue_date: props.invoice.issue_date,
    due_date: props.invoice.due_date || '',
    items: props.invoice.items || [],
    subtotal: props.invoice.subtotal || 0,
    tax_rate: props.invoice.tax_rate || 0,
    tax_amount: props.invoice.tax_amount || 0,
    total: props.invoice.total || 0,
    notes: props.invoice.notes || '',
    status: props.invoice.status,
});

const addItem = () => {
    form.items.push({
        description: '',
        quantity: 1,
        unit_price: 0,
        amount: 0
    });
};

const removeItem = (index: number) => {
    form.items.splice(index, 1);
    calculateTotal();
};

const calculateItemAmount = (index: number) => {
    const item = form.items[index];
    item.amount = item.quantity * item.unit_price;
    calculateTotal();
};

const calculateTotal = () => {
    form.subtotal = form.items.reduce((sum, item) => sum + item.amount, 0);
    form.tax_amount = form.subtotal * (form.tax_rate / 100);
    form.total = form.subtotal + form.tax_amount;
};

const submit = () => {
    form.put(route('admin.invoices.update', props.invoice.id), {
        onSuccess: () => {
            router.visit(route('admin.invoices.show', props.invoice.id));
        },
    });
};
</script>

<template>
    <Head title="Modifier Facture" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="sm" @click="router.visit(route('admin.invoices.show', invoice.id))">
                    <ArrowLeft class="h-4 w-4" />
                </Button>
                <div>
                    <h1 class="text-3xl font-bold">Modifier Facture</h1>
                    <p class="text-muted-foreground">{{ invoice.invoice_number }}</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <Card>
                    <CardHeader><CardTitle>Informations de Base</CardTitle></CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label>Patient *</Label>
                                <select v-model="form.patient_id" class="w-full rounded-md border px-3 py-2" required>
                                    <option v-for="p in patients" :key="p.id" :value="p.id">{{ p.user.name }}</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <Label>Médecin *</Label>
                                <select v-model="form.doctor_id" class="w-full rounded-md border px-3 py-2" required>
                                    <option v-for="d in doctors" :key="d.id" :value="d.id">Dr. {{ d.user.name }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div class="space-y-2">
                                <Label>Date d'émission *</Label>
                                <Input v-model="form.issue_date" type="date" required />
                            </div>
                            <div class="space-y-2">
                                <Label>Date d'échéance</Label>
                                <Input v-model="form.due_date" type="date" />
                            </div>
                            <div class="space-y-2">
                                <Label>Statut</Label>
                                <select v-model="form.status" class="w-full rounded-md border px-3 py-2">
                                    <option value="draft">Brouillon</option>
                                    <option value="sent">Envoyée</option>
                                    <option value="paid">Payée</option>
                                    <option value="partial">Partiellement payée</option>
                                    <option value="overdue">En retard</option>
                                    <option value="cancelled">Annulée</option>
                                </select>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <div class="flex justify-between items-center">
                            <CardTitle>Lignes de facturation</CardTitle>
                            <Button type="button" variant="outline" size="sm" @click="addItem">
                                <Plus class="mr-2 h-4 w-4" />
                                Ajouter une ligne
                            </Button>
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-4">
                            <div v-for="(item, idx) in form.items" :key="idx" class="border rounded p-4 relative">
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="sm"
                                    class="absolute top-2 right-2"
                                    @click="removeItem(idx)"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </Button>
                                <div class="grid grid-cols-4 gap-4">
                                    <div class="col-span-2 space-y-2">
                                        <Label>Description</Label>
                                        <Input v-model="item.description" required />
                                    </div>
                                    <div class="space-y-2">
                                        <Label>Quantité</Label>
                                        <Input v-model.number="item.quantity" type="number" @input="calculateItemAmount(idx)" />
                                    </div>
                                    <div class="space-y-2">
                                        <Label>Prix unitaire (€)</Label>
                                        <Input v-model.number="item.unit_price" type="number" step="0.01" @input="calculateItemAmount(idx)" />
                                    </div>
                                </div>
                                <p class="text-right mt-2 font-semibold">Total: {{ item.amount.toFixed(2) }} €</p>
                            </div>
                        </div>
                        <div class="mt-6 space-y-2 border-t pt-4">
                            <div class="flex justify-between">
                                <span>Sous-total:</span>
                                <span class="font-semibold">{{ form.subtotal.toFixed(2) }} €</span>
                            </div>
                            <div class="flex items-center gap-4">
                                <Label>TVA (%):</Label>
                                <Input v-model.number="form.tax_rate" type="number" step="0.01" class="w-24" @input="calculateTotal" />
                                <span class="font-semibold">{{ form.tax_amount.toFixed(2) }} €</span>
                            </div>
                            <div class="flex justify-between text-lg font-bold border-t pt-2">
                                <span>Total:</span>
                                <span>{{ form.total.toFixed(2) }} €</span>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader><CardTitle>Notes</CardTitle></CardHeader>
                    <CardContent>
                        <Textarea v-model="form.notes" rows="3" placeholder="Notes additionnelles..." />
                    </CardContent>
                </Card>

                <div class="flex justify-end gap-4">
                    <Button type="button" variant="outline" @click="router.visit(route('admin.invoices.show', invoice.id))">Annuler</Button>
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? 'Enregistrement...' : 'Enregistrer' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
