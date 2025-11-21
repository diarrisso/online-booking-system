<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { router, useForm } from '@inertiajs/vue3';
import { Archive, Calendar, Check, ChevronLeft, ChevronRight, Clock, Edit, Eye, Plus, X } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';

interface Staff {
    id: number;
    first_name: string;
    last_name: string;
    employee_number: string;
}

interface LeaveBalance {
    leave_type: string;
    total_days: number;
    used_days: number;
    remaining_days: number;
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
    rejected_reason?: string;
    rejection_reason?: string;
    staff: Staff;
}

interface Props {
    leaves: {
        data: Leave[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        from?: number;
        to?: number;
    };
    staff: Staff[];
    stats: {
        pending: number;
        approved: number;
        rejected: number;
    };
    leaveBalances?: LeaveBalance[];
    filters: {
        status?: string;
        leave_type?: string;
        staff_id?: string;
        from_date?: string;
        to_date?: string;
        sort?: string;
        per_page?: string;
    };
}

const props = defineProps<Props>();
const { t } = useI18n();

// Filter refs
const statusFilter = ref(props.filters.status || 'all');
const leaveTypeFilter = ref(props.filters.leave_type || 'all');
const staffFilter = ref(props.filters.staff_id || 'all');
const fromDateFilter = ref(props.filters.from_date || '');
const toDateFilter = ref(props.filters.to_date || '');

// Dialog states
const showRejectDialog = ref(false);
const showDeleteDialog = ref(false);
const selectedLeave = ref<Leave | null>(null);
const leaveToDelete = ref<Leave | null>(null);

// Reject form
const rejectForm = useForm({
    rejection_reason: '',
});

// Leave type translations
const leaveTypeLabels: Record<string, string> = {
    annual: t('ui.leaves.types.annual', 'Conge annuel'),
    sick: t('ui.leaves.types.sick', 'Conge maladie'),
    maternity: t('ui.leaves.types.maternity', 'Conge maternite'),
    paternity: t('ui.leaves.types.paternity', 'Conge paternite'),
    unpaid: t('ui.leaves.types.unpaid', 'Conge sans solde'),
    compensatory: t('ui.leaves.types.compensatory', 'Conge compensatoire'),
};

// Status translations
const statusLabels: Record<string, string> = {
    pending: t('ui.leaves.status.pending', 'En attente'),
    approved: t('ui.leaves.status.approved', 'Approuve'),
    rejected: t('ui.leaves.status.rejected', 'Refuse'),
};

const statusVariants: Record<string, 'default' | 'secondary' | 'destructive' | 'outline'> = {
    pending: 'outline',
    approved: 'default',
    rejected: 'destructive',
};

// Total leaves count
const totalLeaves = computed(() => props.stats.pending + props.stats.approved + props.stats.rejected);

// Navigate to create page
const goToCreate = () => {
    router.visit(route('admin.staff-leaves.create'));
};

// Navigate to show page
const viewLeave = (leave: Leave) => {
    router.visit(route('admin.staff-leaves.show', { leave: leave.id }));
};

// Navigate to edit page
const editLeave = (leave: Leave) => {
    router.visit(route('admin.staff-leaves.edit', { leave: leave.id }));
};

// Apply filters
const applyFilters = () => {
    router.get(
        route('admin.staff-leaves.index'),
        {
            'filter[status]': statusFilter.value === 'all' ? '' : statusFilter.value,
            'filter[leave_type]': leaveTypeFilter.value === 'all' ? '' : leaveTypeFilter.value,
            'filter[staff_id]': staffFilter.value === 'all' ? '' : staffFilter.value,
            'filter[from_date]': fromDateFilter.value,
            'filter[to_date]': toDateFilter.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

// Reset filters
const resetFilters = () => {
    statusFilter.value = 'all';
    leaveTypeFilter.value = 'all';
    staffFilter.value = 'all';
    fromDateFilter.value = '';
    toDateFilter.value = '';
    router.get(
        route('admin.staff-leaves.index'),
        {},
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

// Approve leave
const approveLeave = (leave: Leave) => {
    router.post(
        route('admin.staff-leaves.approve', { leave: leave.id }),
        {},
        {
            preserveScroll: true,
        },
    );
};

// Show reject dialog
const showRejectForm = (leave: Leave) => {
    selectedLeave.value = leave;
    showRejectDialog.value = true;
};

// Reject leave
const rejectLeave = () => {
    if (selectedLeave.value) {
        router.post(
            route('admin.staff-leaves.reject', { leave: selectedLeave.value.id }),
            {
                rejection_reason: rejectForm.rejection_reason,
            },
            {
                preserveScroll: true,
                onSuccess: () => {
                    showRejectDialog.value = false;
                    rejectForm.reset();
                    selectedLeave.value = null;
                },
            },
        );
    }
};

// Show delete confirmation
const confirmDelete = (leave: Leave) => {
    leaveToDelete.value = leave;
    showDeleteDialog.value = true;
};

// Delete leave
const deleteLeave = () => {
    if (leaveToDelete.value) {
        router.delete(route('admin.staff-leaves.destroy', { leave: leaveToDelete.value.id }), {
            preserveScroll: true,
            onSuccess: () => {
                showDeleteDialog.value = false;
                leaveToDelete.value = null;
            },
        });
    }
};

// Format date
const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

// Pagination
const changePage = (page: number) => {
    router.get(
        route('admin.staff-leaves.index'),
        {
            page,
            'filter[status]': statusFilter.value === 'all' ? '' : statusFilter.value,
            'filter[leave_type]': leaveTypeFilter.value === 'all' ? '' : leaveTypeFilter.value,
            'filter[staff_id]': staffFilter.value === 'all' ? '' : staffFilter.value,
            'filter[from_date]': fromDateFilter.value,
            'filter[to_date]': toDateFilter.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};
</script>

<template>
    <AppLayout :title="t('ui.leaves.title', 'Gestion des conges')">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.leaves.title', 'Gestion des conges') }}</h1>
                    <p class="mt-2 text-muted-foreground">{{ t('ui.leaves.subtitle', 'Demandes de conges et soldes disponibles') }}</p>
                </div>
                <Button @click="goToCreate">
                    <Plus class="mr-2 h-4 w-4" />
                    {{ t('ui.leaves.new_request', 'Nouvelle demande') }}
                </Button>
            </div>

            <!-- Stats Cards -->
            <div class="grid gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.leaves.stats.total', 'Total') }}</CardTitle>
                        <Calendar class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ totalLeaves }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.leaves.stats.pending', 'En attente') }}</CardTitle>
                        <Clock class="h-4 w-4 text-orange-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ props.stats.pending }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.leaves.stats.approved', 'Approuves') }}</CardTitle>
                        <Check class="h-4 w-4 text-green-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ props.stats.approved }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.leaves.stats.rejected', 'Refuses') }}</CardTitle>
                        <X class="h-4 w-4 text-destructive" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ props.stats.rejected }}</div>
                    </CardContent>
                </Card>
            </div>

            <!-- Filters Card -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.common.filters', 'Filtres') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="grid gap-4 md:grid-cols-6">
                        <!-- Status Filter -->
                        <Select v-model="statusFilter" @update:model-value="applyFilters">
                            <SelectTrigger>
                                <SelectValue :placeholder="t('ui.leaves.filters.all_statuses', 'Tous les statuts')" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">{{ t('ui.leaves.filters.all_statuses', 'Tous les statuts') }}</SelectItem>
                                <SelectItem value="pending">{{ t('ui.leaves.status.pending', 'En attente') }}</SelectItem>
                                <SelectItem value="approved">{{ t('ui.leaves.status.approved', 'Approuve') }}</SelectItem>
                                <SelectItem value="rejected">{{ t('ui.leaves.status.rejected', 'Refuse') }}</SelectItem>
                            </SelectContent>
                        </Select>

                        <!-- Leave Type Filter -->
                        <Select v-model="leaveTypeFilter" @update:model-value="applyFilters">
                            <SelectTrigger>
                                <SelectValue :placeholder="t('ui.leaves.filters.all_types', 'Tous les types')" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">{{ t('ui.leaves.filters.all_types', 'Tous les types') }}</SelectItem>
                                <SelectItem value="annual">{{ t('ui.leaves.types.annual', 'Conge annuel') }}</SelectItem>
                                <SelectItem value="sick">{{ t('ui.leaves.types.sick', 'Conge maladie') }}</SelectItem>
                                <SelectItem value="maternity">{{ t('ui.leaves.types.maternity', 'Conge maternite') }}</SelectItem>
                                <SelectItem value="paternity">{{ t('ui.leaves.types.paternity', 'Conge paternite') }}</SelectItem>
                                <SelectItem value="unpaid">{{ t('ui.leaves.types.unpaid', 'Conge sans solde') }}</SelectItem>
                                <SelectItem value="compensatory">{{ t('ui.leaves.types.compensatory', 'Conge compensatoire') }}</SelectItem>
                            </SelectContent>
                        </Select>

                        <!-- Staff Filter -->
                        <Select v-model="staffFilter" @update:model-value="applyFilters">
                            <SelectTrigger>
                                <SelectValue :placeholder="t('ui.leaves.filters.all_staff', 'Tous les employes')" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">{{ t('ui.leaves.filters.all_staff', 'Tous les employes') }}</SelectItem>
                                <SelectItem v-for="member in props.staff" :key="member.id" :value="member.id.toString()">
                                    {{ member.first_name }} {{ member.last_name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>

                        <!-- From Date -->
                        <div class="space-y-1">
                            <Input
                                v-model="fromDateFilter"
                                type="date"
                                :placeholder="t('ui.leaves.filters.from_date', 'Date debut')"
                                @change="applyFilters"
                            />
                        </div>

                        <!-- To Date -->
                        <div class="space-y-1">
                            <Input
                                v-model="toDateFilter"
                                type="date"
                                :placeholder="t('ui.leaves.filters.to_date', 'Date fin')"
                                @change="applyFilters"
                            />
                        </div>

                        <!-- Reset Button -->
                        <Button variant="outline" @click="resetFilters">
                            {{ t('ui.common.reset', 'Reinitialiser') }}
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Leaves Table -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.leaves.list_title', 'Demandes de conges') }}</CardTitle>
                    <CardDescription>
                        {{ props.leaves.from || 0 }}-{{ props.leaves.to || 0 }} {{ t('ui.common.of', 'sur') }} {{ props.leaves.total }}
                        {{ t('ui.leaves.requests', 'demandes') }}
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b">
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.leaves.columns.employee', 'Employe') }}</th>
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.leaves.columns.type', 'Type') }}</th>
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.leaves.columns.period', 'Periode') }}</th>
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.leaves.columns.days', 'Jours') }}</th>
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.leaves.columns.reason', 'Motif') }}</th>
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.leaves.columns.status', 'Statut') }}</th>
                                    <th class="pb-3 text-right text-sm font-medium">{{ t('ui.common.actions', 'Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="leave in props.leaves.data" :key="leave.id" class="border-b last:border-0 hover:bg-muted/50">
                                    <td class="py-4">
                                        <div>
                                            <p class="font-medium">{{ leave.staff.first_name }} {{ leave.staff.last_name }}</p>
                                            <p class="text-sm text-muted-foreground">
                                                {{ leave.staff.employee_number }}
                                            </p>
                                        </div>
                                    </td>
                                    <td class="py-4 text-sm">{{ leaveTypeLabels[leave.leave_type] || leave.leave_type }}</td>
                                    <td class="py-4 text-sm">
                                        <div>
                                            <p>{{ formatDate(leave.start_date) }}</p>
                                            <p class="text-muted-foreground">{{ formatDate(leave.end_date) }}</p>
                                        </div>
                                    </td>
                                    <td class="py-4 text-sm">{{ leave.total_days }} {{ t('ui.common.day', 'jour') }}(s)</td>
                                    <td class="py-4 text-sm">
                                        <p class="max-w-xs truncate" :title="leave.reason">
                                            {{ leave.reason }}
                                        </p>
                                    </td>
                                    <td class="py-4">
                                        <Badge :variant="statusVariants[leave.status]">
                                            {{ statusLabels[leave.status] || leave.status }}
                                        </Badge>
                                    </td>
                                    <td class="py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <Button variant="ghost" size="icon" :title="t('ui.common.view', 'Voir')" @click="viewLeave(leave)">
                                                <Eye class="h-4 w-4" />
                                            </Button>
                                            <Button variant="ghost" size="icon" :title="t('ui.common.edit', 'Modifier')" @click="editLeave(leave)">
                                                <Edit class="h-4 w-4" />
                                            </Button>
                                            <template v-if="leave.status === 'pending'">
                                                <Button
                                                    variant="ghost"
                                                    size="icon"
                                                    :title="t('ui.leaves.actions.approve', 'Approuver')"
                                                    @click="approveLeave(leave)"
                                                >
                                                    <Check class="h-4 w-4 text-green-600" />
                                                </Button>
                                                <Button
                                                    variant="ghost"
                                                    size="icon"
                                                    :title="t('ui.leaves.actions.reject', 'Refuser')"
                                                    @click="showRejectForm(leave)"
                                                >
                                                    <X class="h-4 w-4 text-destructive" />
                                                </Button>
                                            </template>
                                            <Button
                                                variant="ghost"
                                                size="icon"
                                                :title="t('ui.common.archive', 'Archiver')"
                                                @click="confirmDelete(leave)"
                                            >
                                                <Archive class="h-4 w-4 text-muted-foreground" />
                                            </Button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Empty State -->
                        <div v-if="props.leaves.data.length === 0" class="flex flex-col items-center justify-center py-12">
                            <Calendar class="h-12 w-12 text-muted-foreground" />
                            <p class="mt-4 text-sm text-muted-foreground">{{ t('ui.leaves.empty', 'Aucune demande de conge') }}</p>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="props.leaves.last_page > 1" class="mt-6 flex items-center justify-between">
                        <div class="text-sm text-muted-foreground">
                            {{ t('ui.common.page', 'Page') }} {{ props.leaves.current_page }} {{ t('ui.common.of', 'sur') }}
                            {{ props.leaves.last_page }}
                        </div>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="props.leaves.current_page === 1"
                                @click="changePage(props.leaves.current_page - 1)"
                            >
                                <ChevronLeft class="h-4 w-4" />
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="props.leaves.current_page === props.leaves.last_page"
                                @click="changePage(props.leaves.current_page + 1)"
                            >
                                <ChevronRight class="h-4 w-4" />
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Reject Leave Dialog -->
        <Dialog v-model:open="showRejectDialog">
            <DialogContent class="sm:max-w-[500px]">
                <DialogHeader>
                    <DialogTitle>{{ t('ui.leaves.dialog.reject_title', 'Refuser la demande de conge') }}</DialogTitle>
                    <DialogDescription>{{
                        t('ui.leaves.dialog.reject_description', 'Indiquez la raison du refus de cette demande')
                    }}</DialogDescription>
                </DialogHeader>

                <form @submit.prevent="rejectLeave" class="space-y-4">
                    <div class="space-y-2">
                        <Label for="rejection_reason">{{ t('ui.leaves.form.rejection_reason', 'Raison du refus') }} *</Label>
                        <Textarea
                            id="rejection_reason"
                            v-model="rejectForm.rejection_reason"
                            :placeholder="t('ui.leaves.form.rejection_placeholder', 'Expliquez pourquoi cette demande est refusee')"
                            rows="4"
                            required
                        />
                        <span v-if="rejectForm.errors.rejection_reason" class="text-sm text-destructive">
                            {{ rejectForm.errors.rejection_reason }}
                        </span>
                    </div>

                    <DialogFooter>
                        <Button type="button" variant="outline" @click="showRejectDialog = false">{{ t('ui.common.cancel', 'Annuler') }}</Button>
                        <Button type="submit" variant="destructive" :disabled="rejectForm.processing">
                            {{
                                rejectForm.processing
                                    ? t('ui.common.processing', 'Traitement...')
                                    : t('ui.leaves.form.reject_submit', 'Refuser la demande')
                            }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <!-- Archive Confirmation Dialog -->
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
                    <Button variant="outline" @click="showDeleteDialog = false">{{ t('ui.common.cancel', 'Annuler') }}</Button>
                    <Button variant="secondary" @click="deleteLeave">{{ t('ui.common.archive', 'Archiver') }}</Button>
                </div>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
