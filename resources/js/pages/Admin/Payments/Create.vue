<script setup lang="ts">
import { ref, computed } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { ArrowLeft, Save, Search } from 'lucide-vue-next';

interface Appointment {
    id: number;
    patient: {
        id: number;
        user: {
            name: string;
        };
    };
    appointment_date: string;
    appointmentType: {
        name: string;
        price: number;
    };
}

interface Props {
    appointments: Appointment[];
}

const props = defineProps<Props>();

const searchQuery = ref('');
const selectedAppointment = ref<Appointment | null>(null);

const filteredAppointments = computed(() => {
    if (!searchQuery.value) return props.appointments;
    const query = searchQuery.value.toLowerCase();
    return props.appointments.filter(apt =>
        apt.patient.user.name.toLowerCase().includes(query) ||
        apt.appointmentType.name.toLowerCase().includes(query)
    );
});

const form = useForm({
    appointment_id: null as number | null,
    amount: 0,
    payment_method: 'cash' as 'cash' | 'credit_card' | 'debit_card' | 'bank_transfer' | 'check' | 'other',
    payment_status: 'completed' as 'pending' | 'completed' | 'failed' | 'refunded',
    payment_date: new Date().toISOString().split('T')[0],
    transaction_id: '',
    notes: '',
});

const selectAppointment = (appointment: Appointment) => {
    selectedAppointment.value = appointment;
    form.appointment_id = appointment.id;
    form.amount = appointment.appointmentType.price;
};

const submit = () => {
    form.post('/admin/payments', {
        preserveScroll: true,
        onSuccess: () => {
            router.visit('/admin/payments');
        },
    });
};

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR'
    }).format(amount);
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR');
};
</script>

<template>
    <Head title="Nouveau Paiement" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Nouveau Paiement</h1>
                    <p class="text-muted-foreground">Enregistrer un nouveau paiement</p>
                </div>
                <Link href="/admin/payments">
                    <Button variant="outline">
                        <ArrowLeft class="mr-2 h-4 w-4" />
                        Retour
                    </Button>
                </Link>
            </div>

            <form @submit.prevent="submit">
                <div class="grid gap-6">
                    <!-- Appointment Selection -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Sélection du rendez-vous</CardTitle>
                            <CardDescription>Choisissez le rendez-vous pour ce paiement</CardDescription>
                        </CardHeader>
                        <CardContent class="grid gap-4">
                            <div class="space-y-2">
                                <Label for="search">Rechercher un rendez-vous</Label>
                                <div class="relative">
                                    <Search class="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
                                    <Input
                                        id="search"
                                        v-model="searchQuery"
                                        placeholder="Rechercher par patient ou type de rendez-vous..."
                                        class="pl-8 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder:text-gray-500 dark:placeholder:text-gray-400"
                                    />
                                </div>
                            </div>

                            <div v-if="selectedAppointment" class="p-4 border rounded-lg bg-blue-50 dark:bg-blue-950 dark:border-blue-800">
                                <p class="text-sm font-semibold">Rendez-vous sélectionné:</p>
                                <p class="text-sm">Patient: {{ selectedAppointment.patient.user.name }}</p>
                                <p class="text-sm">Type: {{ selectedAppointment.appointmentType.name }}</p>
                                <p class="text-sm">Date: {{ formatDate(selectedAppointment.appointment_date) }}</p>
                                <p class="text-sm font-semibold">Montant: {{ formatCurrency(selectedAppointment.appointmentType.price) }}</p>
                            </div>

                            <div class="max-h-64 overflow-y-auto border rounded-lg">
                                <div
                                    v-for="appointment in filteredAppointments.slice(0, 10)"
                                    :key="appointment.id"
                                    class="p-3 hover:bg-muted cursor-pointer border-b last:border-0"
                                    :class="{ 'bg-blue-100 dark:bg-blue-950': selectedAppointment?.id === appointment.id }"
                                    @click="selectAppointment(appointment)"
                                >
                                    <p class="text-sm font-medium">{{ appointment.patient.user.name }}</p>
                                    <p class="text-xs text-muted-foreground">
                                        {{ appointment.appointmentType.name }} - {{ formatDate(appointment.appointment_date) }}
                                        - {{ formatCurrency(appointment.appointmentType.price) }}
                                    </p>
                                </div>
                                <div v-if="filteredAppointments.length === 0" class="p-8 text-center text-muted-foreground">
                                    Aucun rendez-vous trouvé
                                </div>
                            </div>

                            <p v-if="form.errors.appointment_id" class="text-sm text-red-500 dark:text-red-400">{{ form.errors.appointment_id }}</p>
                        </CardContent>
                    </Card>

                    <!-- Payment Details -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Détails du paiement</CardTitle>
                            <CardDescription>Informations de paiement</CardDescription>
                        </CardHeader>
                        <CardContent class="grid gap-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <Label for="amount">Montant (EUR) *</Label>
                                    <Input
                                        id="amount"
                                        v-model.number="form.amount"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        :class="{ 'border-red-500': form.errors.amount }"
                                    />
                                    <p v-if="form.errors.amount" class="text-sm text-red-500 dark:text-red-400">{{ form.errors.amount }}</p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="payment_date">Date de paiement *</Label>
                                    <Input
                                        id="payment_date"
                                        v-model="form.payment_date"
                                        type="date"
                                        :class="{ 'border-red-500': form.errors.payment_date }"
                                    />
                                    <p v-if="form.errors.payment_date" class="text-sm text-red-500 dark:text-red-400">{{ form.errors.payment_date }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <Label for="payment_method">Méthode de paiement *</Label>
                                    <Select v-model="form.payment_method">
                                        <SelectTrigger :class="{ 'border-red-500': form.errors.payment_method }">
                                            <SelectValue placeholder="Sélectionner une méthode" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="cash">Espèces</SelectItem>
                                            <SelectItem value="credit_card">Carte de crédit</SelectItem>
                                            <SelectItem value="debit_card">Carte de débit</SelectItem>
                                            <SelectItem value="bank_transfer">Virement bancaire</SelectItem>
                                            <SelectItem value="check">Chèque</SelectItem>
                                            <SelectItem value="other">Autre</SelectItem>
                                        </SelectContent>
                                    </Select>
                                    <p v-if="form.errors.payment_method" class="text-sm text-red-500 dark:text-red-400">{{ form.errors.payment_method }}</p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="payment_status">Statut *</Label>
                                    <Select v-model="form.payment_status">
                                        <SelectTrigger :class="{ 'border-red-500': form.errors.payment_status }">
                                            <SelectValue placeholder="Sélectionner un statut" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="pending">En attente</SelectItem>
                                            <SelectItem value="completed">Complété</SelectItem>
                                            <SelectItem value="failed">Échoué</SelectItem>
                                            <SelectItem value="refunded">Remboursé</SelectItem>
                                        </SelectContent>
                                    </Select>
                                    <p v-if="form.errors.payment_status" class="text-sm text-red-500 dark:text-red-400">{{ form.errors.payment_status }}</p>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <Label for="transaction_id">ID de transaction</Label>
                                <Input
                                    id="transaction_id"
                                    v-model="form.transaction_id"
                                    placeholder="Ex: TXN-123456"
                                />
                                <p class="text-xs text-muted-foreground">Optionnel - ID de transaction externe</p>
                            </div>

                            <div class="space-y-2">
                                <Label for="notes">Notes</Label>
                                <Textarea
                                    id="notes"
                                    v-model="form.notes"
                                    placeholder="Notes supplémentaires..."
                                    rows="3"
                                />
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Actions -->
                    <div class="flex justify-end gap-2">
                        <Link href="/admin/payments">
                            <Button type="button" variant="outline">Annuler</Button>
                        </Link>
                        <Button type="submit" :disabled="form.processing || !form.appointment_id">
                            <Save class="mr-2 h-4 w-4" />
                            {{ form.processing ? 'Enregistrement...' : 'Enregistrer' }}
                        </Button>
                    </div>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
