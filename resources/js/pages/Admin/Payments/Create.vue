<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save, Search } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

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
    return props.appointments.filter(
        (apt) => apt.patient.user.name.toLowerCase().includes(query) || apt.appointmentType.name.toLowerCase().includes(query),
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
        currency: 'EUR',
    }).format(amount);
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR');
};
</script>

<template>
    <Head :title="t('payments.create.title')" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('payments.create.title') }}</h1>
                    <p class="text-muted-foreground">{{ t('payments.create.subtitle') }}</p>
                </div>
                <Link href="/admin/payments">
                    <Button variant="outline">
                        <ArrowLeft class="mr-2 h-4 w-4" />
                        {{ t('payments.back') }}
                    </Button>
                </Link>
            </div>

            <form @submit.prevent="submit">
                <div class="grid gap-6">
                    <!-- Appointment Selection -->
                    <Card>
                        <CardHeader>
                            <CardTitle>{{ t('payments.create.appointment_selection') }}</CardTitle>
                            <CardDescription>{{ t('payments.create.appointment_selection_desc') }}</CardDescription>
                        </CardHeader>
                        <CardContent class="grid gap-4">
                            <div class="space-y-2">
                                <Label for="search">{{ t('payments.create.search_appointment') }}</Label>
                                <div class="relative">
                                    <Search class="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
                                    <Input
                                        id="search"
                                        v-model="searchQuery"
                                        :placeholder="t('payments.create.search_appointment_placeholder')"
                                        class="border-gray-300 bg-white pl-8 text-gray-900 placeholder:text-gray-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                                    />
                                </div>
                            </div>

                            <div v-if="selectedAppointment" class="rounded-lg border bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-950">
                                <p class="text-sm font-semibold">{{ t('payments.create.selected_appointment') }}:</p>
                                <p class="text-sm">{{ t('payments.show.patient') }}: {{ selectedAppointment.patient.user.name }}</p>
                                <p class="text-sm">{{ t('payments.show.type') }}: {{ selectedAppointment.appointmentType.name }}</p>
                                <p class="text-sm">{{ t('payments.show.date') }}: {{ formatDate(selectedAppointment.appointment_date) }}</p>
                                <p class="text-sm font-semibold">
                                    {{ t('payments.table.amount') }}: {{ formatCurrency(selectedAppointment.appointmentType.price) }}
                                </p>
                            </div>

                            <div class="max-h-64 overflow-y-auto rounded-lg border">
                                <div
                                    v-for="appointment in filteredAppointments.slice(0, 10)"
                                    :key="appointment.id"
                                    class="cursor-pointer border-b p-3 last:border-0 hover:bg-muted"
                                    :class="{ 'bg-blue-100 dark:bg-blue-950': selectedAppointment?.id === appointment.id }"
                                    @click="selectAppointment(appointment)"
                                >
                                    <p class="text-sm font-medium">{{ appointment.patient.user.name }}</p>
                                    <p class="text-xs text-muted-foreground">
                                        {{ appointment.appointmentType.name }} - {{ formatDate(appointment.appointment_date) }} -
                                        {{ formatCurrency(appointment.appointmentType.price) }}
                                    </p>
                                </div>
                                <div v-if="filteredAppointments.length === 0" class="p-8 text-center text-muted-foreground">
                                    {{ t('payments.create.no_appointments') }}
                                </div>
                            </div>

                            <p v-if="form.errors.appointment_id" class="text-sm text-red-500 dark:text-red-400">{{ form.errors.appointment_id }}</p>
                        </CardContent>
                    </Card>

                    <!-- Payment Details -->
                    <Card>
                        <CardHeader>
                            <CardTitle>{{ t('payments.show.payment_details') }}</CardTitle>
                            <CardDescription>{{ t('payments.show.transaction_info') }}</CardDescription>
                        </CardHeader>
                        <CardContent class="grid gap-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <Label for="amount">{{ t('payments.create.amount_eur') }} *</Label>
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
                                    <Label for="payment_date">{{ t('payments.create.payment_date') }} *</Label>
                                    <Input
                                        id="payment_date"
                                        v-model="form.payment_date"
                                        type="date"
                                        :class="{ 'border-red-500': form.errors.payment_date }"
                                    />
                                    <p v-if="form.errors.payment_date" class="text-sm text-red-500 dark:text-red-400">
                                        {{ form.errors.payment_date }}
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <Label for="payment_method">{{ t('payments.create.payment_method') }} *</Label>
                                    <Select v-model="form.payment_method">
                                        <SelectTrigger :class="{ 'border-red-500': form.errors.payment_method }">
                                            <SelectValue :placeholder="t('payments.create.select_method')" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="cash">{{ t('payments.methods.cash') }}</SelectItem>
                                            <SelectItem value="credit_card">{{ t('payments.methods.credit_card') }}</SelectItem>
                                            <SelectItem value="debit_card">{{ t('payments.methods.debit_card') }}</SelectItem>
                                            <SelectItem value="bank_transfer">{{ t('payments.methods.bank_transfer') }}</SelectItem>
                                            <SelectItem value="check">{{ t('payments.methods.check') }}</SelectItem>
                                            <SelectItem value="other">{{ t('payments.methods.other') }}</SelectItem>
                                        </SelectContent>
                                    </Select>
                                    <p v-if="form.errors.payment_method" class="text-sm text-red-500 dark:text-red-400">
                                        {{ form.errors.payment_method }}
                                    </p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="payment_status">{{ t('payments.table.status') }} *</Label>
                                    <Select v-model="form.payment_status">
                                        <SelectTrigger :class="{ 'border-red-500': form.errors.payment_status }">
                                            <SelectValue :placeholder="t('payments.create.select_status')" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="pending">{{ t('payments.status.pending') }}</SelectItem>
                                            <SelectItem value="completed">{{ t('payments.status.completed') }}</SelectItem>
                                            <SelectItem value="failed">{{ t('payments.status.failed') }}</SelectItem>
                                            <SelectItem value="refunded">{{ t('payments.status.refunded') }}</SelectItem>
                                        </SelectContent>
                                    </Select>
                                    <p v-if="form.errors.payment_status" class="text-sm text-red-500 dark:text-red-400">
                                        {{ form.errors.payment_status }}
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <Label for="transaction_id">{{ t('payments.show.transaction_id') }}</Label>
                                <Input id="transaction_id" v-model="form.transaction_id" placeholder="Ex: TXN-123456" />
                                <p class="text-xs text-muted-foreground">{{ t('payments.create.transaction_id_hint') }}</p>
                            </div>

                            <div class="space-y-2">
                                <Label for="notes">{{ t('payments.show.notes') }}</Label>
                                <Textarea id="notes" v-model="form.notes" :placeholder="t('payments.create.notes_placeholder')" rows="3" />
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Actions -->
                    <div class="flex justify-end gap-2">
                        <Link href="/admin/payments">
                            <Button type="button" variant="outline">{{ t('payments.cancel') }}</Button>
                        </Link>
                        <Button type="submit" :disabled="form.processing || !form.appointment_id">
                            <Save class="mr-2 h-4 w-4" />
                            {{ form.processing ? t('payments.saving') : t('payments.save') }}
                        </Button>
                    </div>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
