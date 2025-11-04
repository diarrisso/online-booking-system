<script setup lang="ts">
import { ref } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/Admin/AdminLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Textarea } from '@/components/ui/textarea';
import { Badge } from '@/components/ui/badge';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Calendar, Check, X, Clock } from 'lucide-vue-next';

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
    staff: Staff;
}

interface Props {
    leaves: {
        data: Leave[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    staff: Staff[];
    leaveBalances?: LeaveBalance[];
}

const props = defineProps<Props>();

// Dialog states
const showCreateDialog = ref(false);
const showRejectDialog = ref(false);
const selectedLeave = ref<Leave | null>(null);

// Leave form
const leaveForm = useForm({
    staff_id: '',
    leave_type: '',
    start_date: '',
    end_date: '',
    reason: '',
});

// Reject form
const rejectForm = useForm({
    rejected_reason: '',
});

// Leave type translations
const leaveTypeLabels: Record<string, string> = {
    annual: 'Congé annuel',
    sick: 'Congé maladie',
    maternity: 'Congé maternité',
    paternity: 'Congé paternité',
    unpaid: 'Congé sans solde',
    compensatory: 'Congé compensatoire',
};

// Status translations
const statusLabels: Record<string, string> = {
    pending: 'En attente',
    approved: 'Approuvé',
    rejected: 'Refusé',
};

const statusVariants: Record<string, 'default' | 'secondary' | 'destructive' | 'outline'> = {
    pending: 'outline',
    approved: 'default',
    rejected: 'destructive',
};

// Calculate days between dates
const calculateDays = () => {
    if (leaveForm.start_date && leaveForm.end_date) {
        const start = new Date(leaveForm.start_date);
        const end = new Date(leaveForm.end_date);
        const days = Math.ceil((end.getTime() - start.getTime()) / (1000 * 60 * 60 * 24)) + 1;
        return days > 0 ? days : 0;
    }
    return 0;
};

// Submit leave request
const submitLeaveRequest = () => {
    leaveForm.post('/admin/staff-leaves', {
        preserveScroll: true,
        onSuccess: () => {
            showCreateDialog.value = false;
            leaveForm.reset();
        },
    });
};

// Approve leave
const approveLeave = (leave: Leave) => {
    if (confirm(`Approuver la demande de congé de ${leave.staff.first_name} ${leave.staff.last_name} ?`)) {
        router.post(
            `/admin/staff-leaves/${leave.id}/approve`,
            {},
            {
                preserveScroll: true,
            }
        );
    }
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
            `/admin/staff-leaves/${selectedLeave.value.id}/reject`,
            {
                rejected_reason: rejectForm.rejected_reason,
            },
            {
                preserveScroll: true,
                onSuccess: () => {
                    showRejectDialog.value = false;
                    rejectForm.reset();
                    selectedLeave.value = null;
                },
            }
        );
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
        '/admin/staff-leaves',
        { page },
        {
            preserveState: true,
            preserveScroll: true,
        }
    );
};
</script>

<template>
    <AdminLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Gestion des congés</h1>
                    <p class="mt-2 text-muted-foreground">
                        Demandes de congés et soldes disponibles
                    </p>
                </div>
                <Button @click="showCreateDialog = true">
                    <Calendar class="mr-2 h-4 w-4" />
                    Nouvelle demande
                </Button>
            </div>

            <!-- Leave Balances -->
            <div v-if="props.leaveBalances && props.leaveBalances.length > 0" class="grid gap-4 md:grid-cols-3">
                <Card v-for="balance in props.leaveBalances" :key="balance.leave_type">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">
                            {{ leaveTypeLabels[balance.leave_type] }}
                        </CardTitle>
                        <Calendar class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ balance.remaining_days }}</div>
                        <p class="text-xs text-muted-foreground">
                            sur {{ balance.total_days }} jours disponibles
                        </p>
                    </CardContent>
                </Card>
            </div>

            <!-- Leaves List -->
            <Card>
                <CardHeader>
                    <CardTitle>Demandes de congés</CardTitle>
                    <CardDescription>Historique et statut des demandes</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b">
                                    <th class="pb-3 text-left text-sm font-medium">Employé</th>
                                    <th class="pb-3 text-left text-sm font-medium">Type</th>
                                    <th class="pb-3 text-left text-sm font-medium">Période</th>
                                    <th class="pb-3 text-left text-sm font-medium">Jours</th>
                                    <th class="pb-3 text-left text-sm font-medium">Motif</th>
                                    <th class="pb-3 text-left text-sm font-medium">Statut</th>
                                    <th class="pb-3 text-right text-sm font-medium">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="leave in props.leaves.data"
                                    :key="leave.id"
                                    class="border-b last:border-0 hover:bg-muted/50"
                                >
                                    <td class="py-4">
                                        <div>
                                            <p class="font-medium">
                                                {{ leave.staff.first_name }} {{ leave.staff.last_name }}
                                            </p>
                                            <p class="text-sm text-muted-foreground">
                                                {{ leave.staff.employee_number }}
                                            </p>
                                        </div>
                                    </td>
                                    <td class="py-4 text-sm">{{ leaveTypeLabels[leave.leave_type] }}</td>
                                    <td class="py-4 text-sm">
                                        <div>
                                            <p>{{ formatDate(leave.start_date) }}</p>
                                            <p class="text-muted-foreground">{{ formatDate(leave.end_date) }}</p>
                                        </div>
                                    </td>
                                    <td class="py-4 text-sm">{{ leave.total_days }} jour(s)</td>
                                    <td class="py-4 text-sm">
                                        <p class="max-w-xs truncate" :title="leave.reason">
                                            {{ leave.reason }}
                                        </p>
                                    </td>
                                    <td class="py-4">
                                        <Badge :variant="statusVariants[leave.status]">
                                            {{ statusLabels[leave.status] }}
                                        </Badge>
                                    </td>
                                    <td class="py-4 text-right">
                                        <div v-if="leave.status === 'pending'" class="flex justify-end gap-2">
                                            <Button
                                                variant="ghost"
                                                size="icon"
                                                @click="approveLeave(leave)"
                                            >
                                                <Check class="h-4 w-4 text-green-600" />
                                            </Button>
                                            <Button
                                                variant="ghost"
                                                size="icon"
                                                @click="showRejectForm(leave)"
                                            >
                                                <X class="h-4 w-4 text-destructive" />
                                            </Button>
                                        </div>
                                        <div v-else class="flex justify-end">
                                            <Clock class="h-4 w-4 text-muted-foreground" />
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Empty State -->
                        <div
                            v-if="props.leaves.data.length === 0"
                            class="flex flex-col items-center justify-center py-12"
                        >
                            <Calendar class="h-12 w-12 text-muted-foreground" />
                            <p class="mt-4 text-sm text-muted-foreground">Aucune demande de congé</p>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div
                        v-if="props.leaves.last_page > 1"
                        class="mt-4 flex items-center justify-between"
                    >
                        <div class="text-sm text-muted-foreground">
                            Page {{ props.leaves.current_page }} sur {{ props.leaves.last_page }}
                        </div>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="props.leaves.current_page === 1"
                                @click="changePage(props.leaves.current_page - 1)"
                            >
                                Précédent
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="props.leaves.current_page === props.leaves.last_page"
                                @click="changePage(props.leaves.current_page + 1)"
                            >
                                Suivant
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Create Leave Dialog -->
        <Dialog v-model:open="showCreateDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Nouvelle demande de congé</DialogTitle>
                    <DialogDescription>
                        Créer une demande de congé pour un membre du personnel
                    </DialogDescription>
                </DialogHeader>

                <form @submit.prevent="submitLeaveRequest" class="space-y-4">
                    <div class="space-y-2">
                        <Label for="staff_id">Employé *</Label>
                        <Select v-model="leaveForm.staff_id" required>
                            <SelectTrigger>
                                <SelectValue placeholder="Sélectionner un employé" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="member in props.staff"
                                    :key="member.id"
                                    :value="member.id.toString()"
                                >
                                    {{ member.first_name }} {{ member.last_name }} ({{ member.employee_number }})
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <span v-if="leaveForm.errors.staff_id" class="text-sm text-destructive">
                            {{ leaveForm.errors.staff_id }}
                        </span>
                    </div>

                    <div class="space-y-2">
                        <Label for="leave_type">Type de congé *</Label>
                        <Select v-model="leaveForm.leave_type" required>
                            <SelectTrigger>
                                <SelectValue placeholder="Sélectionner le type" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="annual">Congé annuel</SelectItem>
                                <SelectItem value="sick">Congé maladie</SelectItem>
                                <SelectItem value="maternity">Congé maternité</SelectItem>
                                <SelectItem value="paternity">Congé paternité</SelectItem>
                                <SelectItem value="unpaid">Congé sans solde</SelectItem>
                                <SelectItem value="compensatory">Congé compensatoire</SelectItem>
                            </SelectContent>
                        </Select>
                        <span v-if="leaveForm.errors.leave_type" class="text-sm text-destructive">
                            {{ leaveForm.errors.leave_type }}
                        </span>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <Label for="start_date">Date de début *</Label>
                            <Input
                                id="start_date"
                                v-model="leaveForm.start_date"
                                type="date"
                                required
                            />
                            <span v-if="leaveForm.errors.start_date" class="text-sm text-destructive">
                                {{ leaveForm.errors.start_date }}
                            </span>
                        </div>

                        <div class="space-y-2">
                            <Label for="end_date">Date de fin *</Label>
                            <Input
                                id="end_date"
                                v-model="leaveForm.end_date"
                                type="date"
                                required
                            />
                            <span v-if="leaveForm.errors.end_date" class="text-sm text-destructive">
                                {{ leaveForm.errors.end_date }}
                            </span>
                        </div>
                    </div>

                    <div v-if="calculateDays() > 0" class="rounded-lg bg-muted p-3">
                        <p class="text-sm">
                            <span class="font-medium">Durée:</span> {{ calculateDays() }} jour(s)
                        </p>
                    </div>

                    <div class="space-y-2">
                        <Label for="reason">Motif *</Label>
                        <Textarea
                            id="reason"
                            v-model="leaveForm.reason"
                            placeholder="Raison de la demande de congé"
                            rows="3"
                            required
                        />
                        <span v-if="leaveForm.errors.reason" class="text-sm text-destructive">
                            {{ leaveForm.errors.reason }}
                        </span>
                    </div>

                    <DialogFooter>
                        <Button type="button" variant="outline" @click="showCreateDialog = false">
                            Annuler
                        </Button>
                        <Button type="submit" :disabled="leaveForm.processing">
                            {{ leaveForm.processing ? 'Création...' : 'Créer la demande' }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <!-- Reject Leave Dialog -->
        <Dialog v-model:open="showRejectDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Refuser la demande de congé</DialogTitle>
                    <DialogDescription>
                        Indiquez la raison du refus de cette demande
                    </DialogDescription>
                </DialogHeader>

                <form @submit.prevent="rejectLeave" class="space-y-4">
                    <div class="space-y-2">
                        <Label for="rejected_reason">Raison du refus *</Label>
                        <Textarea
                            id="rejected_reason"
                            v-model="rejectForm.rejected_reason"
                            placeholder="Expliquez pourquoi cette demande est refusée"
                            rows="4"
                            required
                        />
                        <span v-if="rejectForm.errors.rejected_reason" class="text-sm text-destructive">
                            {{ rejectForm.errors.rejected_reason }}
                        </span>
                    </div>

                    <DialogFooter>
                        <Button type="button" variant="outline" @click="showRejectDialog = false">
                            Annuler
                        </Button>
                        <Button type="submit" variant="destructive" :disabled="rejectForm.processing">
                            {{ rejectForm.processing ? 'Refus...' : 'Refuser la demande' }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </AdminLayout>
</template>
