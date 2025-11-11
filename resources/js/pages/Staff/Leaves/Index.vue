<script setup lang="ts">
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogDescription, DialogFooter, DialogHeader, DialogScrollContentFullWidth, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { router, useForm } from '@inertiajs/vue3';
import { AlertCircle, Calendar, CheckCircle, Clock, FileText, Plus, X } from 'lucide-vue-next';
import { ref } from 'vue';

interface Staff {
    id: number;
    first_name: string;
    last_name: string;
    employee_number: string;
    position: string;
}

interface LeaveBalance {
    leave_type: string;
    total_days: number;
    used_days: number;
    remaining_days: number;
}

interface Leave {
    id: number;
    leave_type: string;
    start_date: string;
    end_date: string;
    total_days: number;
    reason: string;
    status: string;
    approved_at?: string;
    rejected_reason?: string;
    created_at: string;
}

interface Props {
    leaves: {
        data: Leave[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    balances: Record<string, LeaveBalance>;
    staff: Staff;
}

const props = defineProps<Props>();

// Dialog state
const showCreateDialog = ref(false);

// Leave form
const leaveForm = useForm({
    leave_type: '',
    start_date: '',
    end_date: '',
    reason: '',
    medical_certificate: null as File | null,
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

const statusIcons: Record<string, any> = {
    pending: Clock,
    approved: CheckCircle,
    rejected: X,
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

// Get remaining balance for selected leave type
const getRemainingBalance = () => {
    if (!leaveForm.leave_type) return null;
    return props.balances[leaveForm.leave_type]?.remaining_days ?? null;
};

// Handle file upload
const handleFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        leaveForm.medical_certificate = target.files[0];
    }
};

// Submit leave request
const submitLeaveRequest = () => {
    leaveForm.post('/staff/leaves', {
        preserveScroll: true,
        onSuccess: () => {
            showCreateDialog.value = false;
            leaveForm.reset();
        },
    });
};

// Cancel leave request
const cancelRequest = (leaveId: number) => {
    if (confirm('Êtes-vous sûr de vouloir annuler cette demande ?')) {
        router.delete(`/staff/leaves/${leaveId}`, {
            preserveScroll: true,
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
        '/staff/leaves',
        { page },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};
</script>

<template>
    <AppLayout>
        <div class="container mx-auto space-y-6 px-4 py-8">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Mes demandes de congés</h1>
                    <p class="mt-2 text-muted-foreground">
                        {{ props.staff.first_name }} {{ props.staff.last_name }} - {{ props.staff.employee_number }}
                    </p>
                </div>
                <Button @click="showCreateDialog = true">
                    <Plus class="mr-2 h-4 w-4" />
                    Nouvelle demande
                </Button>
            </div>

            <!-- Leave Balances -->
            <div v-if="Object.keys(props.balances).length > 0" class="grid gap-4 md:grid-cols-3 lg:grid-cols-4">
                <Card v-for="(balance, type) in props.balances" :key="type">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">
                            {{ leaveTypeLabels[type] }}
                        </CardTitle>
                        <Calendar class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ balance.remaining_days }}</div>
                        <p class="text-xs text-muted-foreground">sur {{ balance.total_days }} jours disponibles</p>
                        <p class="mt-1 text-xs text-muted-foreground">{{ balance.used_days }} jour(s) utilisé(s)</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Leaves List -->
            <Card>
                <CardHeader>
                    <CardTitle>Historique des demandes</CardTitle>
                    <CardDescription>Liste de toutes vos demandes de congés</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div v-for="leave in props.leaves.data" :key="leave.id" class="flex items-start justify-between rounded-lg border p-4">
                            <div class="flex-1 space-y-2">
                                <div class="flex items-center gap-2">
                                    <Badge :variant="statusVariants[leave.status]">
                                        <component :is="statusIcons[leave.status]" class="mr-1 h-3 w-3" />
                                        {{ statusLabels[leave.status] }}
                                    </Badge>
                                    <span class="font-medium">{{ leaveTypeLabels[leave.leave_type] }}</span>
                                </div>

                                <div class="text-sm text-muted-foreground">
                                    <p>
                                        <Calendar class="mr-1 inline h-3 w-3" />
                                        Du {{ formatDate(leave.start_date) }} au {{ formatDate(leave.end_date) }}
                                    </p>
                                    <p class="mt-1">{{ leave.total_days }} jour(s)</p>
                                </div>

                                <div class="text-sm">
                                    <p class="font-medium">Motif:</p>
                                    <p class="text-muted-foreground">{{ leave.reason }}</p>
                                </div>

                                <div v-if="leave.status === 'rejected' && leave.rejected_reason">
                                    <Alert variant="destructive" class="mt-2">
                                        <AlertCircle class="h-4 w-4" />
                                        <AlertTitle>Refusée</AlertTitle>
                                        <AlertDescription>{{ leave.rejected_reason }}</AlertDescription>
                                    </Alert>
                                </div>

                                <p class="text-xs text-muted-foreground">Demandé le {{ formatDate(leave.created_at) }}</p>
                            </div>

                            <div v-if="leave.status === 'pending'" class="ml-4">
                                <Button variant="ghost" size="sm" @click="cancelRequest(leave.id)">
                                    <X class="h-4 w-4 text-destructive" />
                                </Button>
                            </div>
                        </div>

                        <!-- Empty State -->
                        <div v-if="props.leaves.data.length === 0" class="flex flex-col items-center justify-center py-12">
                            <FileText class="h-12 w-12 text-muted-foreground" />
                            <p class="mt-4 text-sm text-muted-foreground">Aucune demande de congé</p>
                            <Button class="mt-4" @click="showCreateDialog = true">
                                <Plus class="mr-2 h-4 w-4" />
                                Créer votre première demande
                            </Button>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="props.leaves.last_page > 1" class="mt-4 flex items-center justify-between">
                        <div class="text-sm text-muted-foreground">Page {{ props.leaves.current_page }} sur {{ props.leaves.last_page }}</div>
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
            <DialogScrollContentFullWidth class="max-w-2xl">
                <DialogHeader>
                    <DialogTitle>Nouvelle demande de congé</DialogTitle>
                    <DialogDescription> Remplissez le formulaire ci-dessous pour soumettre votre demande </DialogDescription>
                </DialogHeader>

                <form @submit.prevent="submitLeaveRequest" class="space-y-4">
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

                    <div v-if="getRemainingBalance() !== null" class="rounded-lg bg-muted p-3">
                        <p class="text-sm">
                            <span class="font-medium">Solde disponible:</span>
                            {{ getRemainingBalance() }} jour(s) de {{ leaveTypeLabels[leaveForm.leave_type] }}
                        </p>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <Label for="start_date">Date de début *</Label>
                            <Input
                                id="start_date"
                                v-model="leaveForm.start_date"
                                type="date"
                                :min="new Date().toISOString().split('T')[0]"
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
                                :min="leaveForm.start_date || new Date().toISOString().split('T')[0]"
                                required
                            />
                            <span v-if="leaveForm.errors.end_date" class="text-sm text-destructive">
                                {{ leaveForm.errors.end_date }}
                            </span>
                        </div>
                    </div>

                    <div v-if="calculateDays() > 0" class="rounded-lg bg-muted p-3">
                        <p class="text-sm"><span class="font-medium">Durée:</span> {{ calculateDays() }} jour(s)</p>
                    </div>

                    <div class="space-y-2">
                        <Label for="reason">Motif de la demande *</Label>
                        <Textarea
                            id="reason"
                            v-model="leaveForm.reason"
                            placeholder="Expliquez la raison de votre demande de congé"
                            rows="4"
                            required
                        />
                        <span v-if="leaveForm.errors.reason" class="text-sm text-destructive">
                            {{ leaveForm.errors.reason }}
                        </span>
                    </div>

                    <div v-if="leaveForm.leave_type === 'sick'" class="space-y-2">
                        <Label for="medical_certificate">Certificat médical (optionnel)</Label>
                        <Input id="medical_certificate" type="file" accept=".pdf,.jpg,.jpeg,.png" @change="handleFileChange" />
                        <p class="text-xs text-muted-foreground">Formats acceptés: PDF, JPG, PNG (max 5 Mo)</p>
                        <span v-if="leaveForm.errors.medical_certificate" class="text-sm text-destructive">
                            {{ leaveForm.errors.medical_certificate }}
                        </span>
                    </div>

                    <DialogFooter>
                        <Button type="button" variant="outline" @click="showCreateDialog = false"> Annuler </Button>
                        <Button type="submit" :disabled="leaveForm.processing">
                            {{ leaveForm.processing ? 'Envoi...' : 'Soumettre la demande' }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogScrollContentFullWidth>
        </Dialog>
    </AppLayout>
</template>
