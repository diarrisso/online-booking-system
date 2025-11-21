<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Calendar, Check, Clock, User, X } from 'lucide-vue-next';
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';

interface Staff {
    id: number;
    first_name: string;
    last_name: string;
    employee_number: string;
}

interface User {
    id: number;
    name: string;
}

interface Leave {
    id: number;
    staff_id: number;
    leave_type: string;
    start_date: string;
    end_date: string;
    total_days: number;
    reason: string;
    status: string;
    approved_by?: number;
    approved_at?: string;
    rejection_reason?: string;
    created_at: string;
    staff: Staff;
    approver?: User;
}

interface Props {
    leave: Leave;
}

const props = defineProps<Props>();
const { t } = useI18n();

// Dialog states
const showRejectDialog = ref(false);
const showDeleteDialog = ref(false);

// Reject form
const rejectForm = useForm({
    rejection_reason: '',
});

// Leave type translations
const leaveTypeLabels: Record<string, string> = {
    annual: t('ui.leaves.types.annual', 'Congé annuel'),
    sick: t('ui.leaves.types.sick', 'Congé maladie'),
    maternity: t('ui.leaves.types.maternity', 'Congé maternité'),
    paternity: t('ui.leaves.types.paternity', 'Congé paternité'),
    unpaid: t('ui.leaves.types.unpaid', 'Congé sans solde'),
    compensatory: t('ui.leaves.types.compensatory', 'Congé compensatoire'),
    vacation: t('ui.leaves.types.annual', 'Congé annuel'),
    sick_leave: t('ui.leaves.types.sick', 'Congé maladie'),
};

// Status translations
const statusLabels: Record<string, string> = {
    pending: t('ui.leaves.status.pending', 'En attente'),
    approved: t('ui.leaves.status.approved', 'Approuvé'),
    rejected: t('ui.leaves.status.rejected', 'Refusé'),
};

const statusVariants: Record<string, 'default' | 'secondary' | 'destructive' | 'outline'> = {
    pending: 'outline',
    approved: 'default',
    rejected: 'destructive',
};

// Go back
const goBack = () => {
    router.visit(route('admin.staff-leaves.index'));
};

// Edit leave
const editLeave = () => {
    router.visit(route('admin.staff-leaves.edit', { leave: props.leave.id }));
};

// Format date
const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

// Format datetime
const formatDateTime = (date: string) => {
    return new Date(date).toLocaleString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

// Approve leave
const approveLeave = () => {
    router.post(
        route('admin.staff-leaves.approve', { leave: props.leave.id }),
        {},
        {
            preserveScroll: true,
        },
    );
};

// Reject leave
const rejectLeave = () => {
    router.post(
        route('admin.staff-leaves.reject', { leave: props.leave.id }),
        {
            rejection_reason: rejectForm.rejection_reason,
        },
        {
            preserveScroll: true,
            onSuccess: () => {
                showRejectDialog.value = false;
                rejectForm.reset();
            },
        },
    );
};

// Delete leave
const deleteLeave = () => {
    router.delete(route('admin.staff-leaves.destroy', { leave: props.leave.id }), {
        onSuccess: () => {
            router.visit(route('admin.staff-leaves.index'));
        },
    });
};
</script>

<template>
    <AppLayout :title="t('ui.leaves.show.title', 'Détails du congé')">
        <div class="mx-auto max-w-3xl space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="ghost" size="icon" @click="goBack">
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.leaves.show.title', 'Détails du congé') }}</h1>
                        <p class="mt-1 text-muted-foreground">
                            {{ t('ui.leaves.show.subtitle', 'Informations complètes de la demande') }}
                        </p>
                    </div>
                </div>
                <Badge :variant="statusVariants[props.leave.status]" class="text-sm">
                    {{ statusLabels[props.leave.status] || props.leave.status }}
                </Badge>
            </div>

            <!-- Employee Info Card -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <User class="h-5 w-5" />
                        {{ t('ui.leaves.show.employee_info', 'Informations employé') }}
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <p class="text-sm text-muted-foreground">{{ t('ui.leaves.form.employee', 'Employé') }}</p>
                            <p class="font-medium">{{ props.leave.staff.first_name }} {{ props.leave.staff.last_name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">{{ t('ui.leaves.show.employee_number', 'Matricule') }}</p>
                            <p class="font-medium">{{ props.leave.staff.employee_number }}</p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Leave Details Card -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Calendar class="h-5 w-5" />
                        {{ t('ui.leaves.show.leave_details', 'Détails du congé') }}
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <p class="text-sm text-muted-foreground">{{ t('ui.leaves.form.type', 'Type de congé') }}</p>
                            <p class="font-medium">{{ leaveTypeLabels[props.leave.leave_type] || props.leave.leave_type }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">{{ t('ui.leaves.form.duration', 'Durée') }}</p>
                            <p class="font-medium">{{ props.leave.total_days }} {{ t('ui.common.day', 'jour') }}(s)</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">{{ t('ui.leaves.form.start_date', 'Date de début') }}</p>
                            <p class="font-medium">{{ formatDate(props.leave.start_date) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">{{ t('ui.leaves.form.end_date', 'Date de fin') }}</p>
                            <p class="font-medium">{{ formatDate(props.leave.end_date) }}</p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <p class="text-sm text-muted-foreground">{{ t('ui.leaves.form.reason', 'Motif') }}</p>
                        <p class="mt-1 rounded-lg bg-muted p-3">{{ props.leave.reason }}</p>
                    </div>
                </CardContent>
            </Card>

            <!-- Status & Approval Card -->
            <Card v-if="props.leave.status !== 'pending' || props.leave.approver">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Clock class="h-5 w-5" />
                        {{ t('ui.leaves.show.approval_info', 'Informations de traitement') }}
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="grid gap-4 md:grid-cols-2">
                        <div v-if="props.leave.approver">
                            <p class="text-sm text-muted-foreground">{{ t('ui.leaves.show.processed_by', 'Traité par') }}</p>
                            <p class="font-medium">{{ props.leave.approver.name }}</p>
                        </div>
                        <div v-if="props.leave.approved_at">
                            <p class="text-sm text-muted-foreground">{{ t('ui.leaves.show.processed_at', 'Date de traitement') }}</p>
                            <p class="font-medium">{{ formatDateTime(props.leave.approved_at) }}</p>
                        </div>
                    </div>

                    <div v-if="props.leave.rejection_reason" class="mt-4">
                        <p class="text-sm text-muted-foreground">{{ t('ui.leaves.form.rejection_reason', 'Raison du refus') }}</p>
                        <p class="mt-1 rounded-lg bg-destructive/10 p-3 text-destructive">{{ props.leave.rejection_reason }}</p>
                    </div>
                </CardContent>
            </Card>

            <!-- Actions -->
            <Card>
                <CardContent class="pt-6">
                    <div class="flex flex-wrap gap-3">
                        <Button variant="outline" @click="editLeave">
                            <Edit class="mr-2 h-4 w-4" />
                            {{ t('ui.common.edit', 'Modifier') }}
                        </Button>
                        <template v-if="props.leave.status === 'pending'">
                            <Button @click="approveLeave">
                                <Check class="mr-2 h-4 w-4" />
                                {{ t('ui.leaves.actions.approve', 'Approuver') }}
                            </Button>
                            <Button variant="destructive" @click="showRejectDialog = true">
                                <X class="mr-2 h-4 w-4" />
                                {{ t('ui.leaves.actions.reject', 'Refuser') }}
                            </Button>
                        </template>
                        <Button variant="secondary" @click="showDeleteDialog = true">
                            <Archive class="mr-2 h-4 w-4" />
                            {{ t('ui.common.archive', 'Archiver') }}
                        </Button>
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Reject Dialog -->
        <Dialog v-model:open="showRejectDialog">
            <DialogContent class="sm:max-w-[500px]">
                <DialogHeader>
                    <DialogTitle>{{ t('ui.leaves.dialog.reject_title', 'Refuser la demande de congé') }}</DialogTitle>
                    <DialogDescription>
                        {{ t('ui.leaves.dialog.reject_description', 'Indiquez la raison du refus de cette demande') }}
                    </DialogDescription>
                </DialogHeader>

                <form @submit.prevent="rejectLeave" class="space-y-4">
                    <div class="space-y-2">
                        <Label for="rejection_reason">{{ t('ui.leaves.form.rejection_reason', 'Raison du refus') }} *</Label>
                        <Textarea
                            id="rejection_reason"
                            v-model="rejectForm.rejection_reason"
                            :placeholder="t('ui.leaves.form.rejection_placeholder', 'Expliquez pourquoi cette demande est refusée')"
                            rows="4"
                            required
                        />
                    </div>

                    <DialogFooter>
                        <Button type="button" variant="outline" @click="showRejectDialog = false">
                            {{ t('ui.common.cancel', 'Annuler') }}
                        </Button>
                        <Button type="submit" variant="destructive" :disabled="rejectForm.processing">
                            {{ t('ui.leaves.form.reject_submit', 'Refuser la demande') }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <!-- Archive Dialog -->
        <Dialog v-model:open="showDeleteDialog">
            <DialogContent class="sm:max-w-[500px]">
                <DialogHeader>
                    <DialogTitle>{{ t('ui.common.confirm_archive', "Confirmer l'archivage") }}</DialogTitle>
                    <DialogDescription>
                        {{
                            t(
                                'ui.leaves.dialog.archive_description',
                                'Etes-vous sur de vouloir archiver cette demande de conge ? Elle ne sera plus visible dans la liste.',
                            )
                        }}
                    </DialogDescription>
                </DialogHeader>
                <div class="flex justify-end gap-3 pt-4">
                    <Button variant="outline" @click="showDeleteDialog = false">
                        {{ t('ui.common.cancel', 'Annuler') }}
                    </Button>
                    <Button variant="secondary" @click="deleteLeave">
                        {{ t('ui.common.archive', 'Archiver') }}
                    </Button>
                </div>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
