<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { router, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';

interface Staff {
    id: number;
    first_name: string;
    last_name: string;
    employee_number: string;
}

interface Props {
    staff: Staff[];
}

const props = defineProps<Props>();
const { t } = useI18n();

// Leave form
const form = useForm({
    staff_id: '',
    leave_type: '',
    start_date: '',
    end_date: '',
    reason: '',
});

// Calculate days between dates
const calculateDays = computed(() => {
    if (form.start_date && form.end_date) {
        const start = new Date(form.start_date);
        const end = new Date(form.end_date);
        const days = Math.ceil((end.getTime() - start.getTime()) / (1000 * 60 * 60 * 24)) + 1;
        return days > 0 ? days : 0;
    }
    return 0;
});

// Submit leave request
const submit = () => {
    form.post(route('admin.staff-leaves.store'), {
        preserveScroll: true,
    });
};

// Go back
const goBack = () => {
    router.visit(route('admin.staff-leaves.index'));
};
</script>

<template>
    <AppLayout :title="t('ui.leaves.dialog.create_title', 'Nouvelle demande de congé')">
        <div class="mx-auto max-w-2xl space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Button variant="ghost" size="icon" @click="goBack">
                    <ArrowLeft class="h-4 w-4" />
                </Button>
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.leaves.dialog.create_title', 'Nouvelle demande de congé') }}</h1>
                    <p class="mt-1 text-muted-foreground">
                        {{ t('ui.leaves.dialog.create_description', 'Créer une demande de congé pour un membre du personnel') }}
                    </p>
                </div>
            </div>

            <!-- Form Card -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.leaves.form.details', 'Détails de la demande') }}</CardTitle>
                    <CardDescription>{{ t('ui.leaves.form.fill_info', 'Remplissez les informations du congé') }}</CardDescription>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Employee -->
                        <div class="space-y-2">
                            <Label for="staff_id">{{ t('ui.leaves.form.employee', 'Employé') }} *</Label>
                            <Select v-model="form.staff_id" required>
                                <SelectTrigger>
                                    <SelectValue :placeholder="t('ui.leaves.form.select_employee', 'Sélectionner un employé')" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="member in props.staff" :key="member.id" :value="member.id.toString()">
                                        {{ member.first_name }} {{ member.last_name }} ({{ member.employee_number }})
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <span v-if="form.errors.staff_id" class="text-sm text-destructive">
                                {{ form.errors.staff_id }}
                            </span>
                        </div>

                        <!-- Leave Type -->
                        <div class="space-y-2">
                            <Label for="leave_type">{{ t('ui.leaves.form.type', 'Type de congé') }} *</Label>
                            <Select v-model="form.leave_type" required>
                                <SelectTrigger>
                                    <SelectValue :placeholder="t('ui.leaves.form.select_type', 'Sélectionner le type')" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="annual">{{ t('ui.leaves.types.annual', 'Congé annuel') }}</SelectItem>
                                    <SelectItem value="sick">{{ t('ui.leaves.types.sick', 'Congé maladie') }}</SelectItem>
                                    <SelectItem value="maternity">{{ t('ui.leaves.types.maternity', 'Congé maternité') }}</SelectItem>
                                    <SelectItem value="paternity">{{ t('ui.leaves.types.paternity', 'Congé paternité') }}</SelectItem>
                                    <SelectItem value="unpaid">{{ t('ui.leaves.types.unpaid', 'Congé sans solde') }}</SelectItem>
                                    <SelectItem value="compensatory">{{ t('ui.leaves.types.compensatory', 'Congé compensatoire') }}</SelectItem>
                                </SelectContent>
                            </Select>
                            <span v-if="form.errors.leave_type" class="text-sm text-destructive">
                                {{ form.errors.leave_type }}
                            </span>
                        </div>

                        <!-- Dates -->
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="start_date">{{ t('ui.leaves.form.start_date', 'Date de début') }} *</Label>
                                <Input id="start_date" v-model="form.start_date" type="date" required />
                                <span v-if="form.errors.start_date" class="text-sm text-destructive">
                                    {{ form.errors.start_date }}
                                </span>
                            </div>

                            <div class="space-y-2">
                                <Label for="end_date">{{ t('ui.leaves.form.end_date', 'Date de fin') }} *</Label>
                                <Input id="end_date" v-model="form.end_date" type="date" required />
                                <span v-if="form.errors.end_date" class="text-sm text-destructive">
                                    {{ form.errors.end_date }}
                                </span>
                            </div>
                        </div>

                        <!-- Duration Display -->
                        <div v-if="calculateDays > 0" class="rounded-lg bg-muted p-4">
                            <p class="text-sm">
                                <span class="font-medium">{{ t('ui.leaves.form.duration', 'Durée') }}:</span>
                                {{ calculateDays }} {{ t('ui.common.day', 'jour') }}(s)
                            </p>
                        </div>

                        <!-- Reason -->
                        <div class="space-y-2">
                            <Label for="reason">{{ t('ui.leaves.form.reason', 'Motif') }} *</Label>
                            <Textarea
                                id="reason"
                                v-model="form.reason"
                                :placeholder="t('ui.leaves.form.reason_placeholder', 'Raison de la demande de congé')"
                                rows="4"
                                required
                            />
                            <span v-if="form.errors.reason" class="text-sm text-destructive">
                                {{ form.errors.reason }}
                            </span>
                        </div>

                        <!-- Actions -->
                        <div class="flex justify-end gap-3 pt-4">
                            <Button type="button" variant="outline" @click="goBack">
                                {{ t('ui.common.cancel', 'Annuler') }}
                            </Button>
                            <Button type="submit" :disabled="form.processing">
                                {{ form.processing ? t('ui.common.creating', 'Création...') : t('ui.leaves.form.submit', 'Créer la demande') }}
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
