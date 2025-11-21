<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogScrollContent, DialogTitle } from '@/components/ui/dialog';
import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuSeparator, DropdownMenuTrigger } from '@/components/ui/dropdown-menu';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { useI18n } from '@/composables/features/useI18n';
import { useQueryFilters } from '@/composables/features/useQueryFilters';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    Ban,
    Check,
    ChevronLeft,
    ChevronRight,
    Download,
    Edit,
    Eye,
    FileCheck,
    MoreHorizontal,
    Plus,
    Search,
    Shield,
    Trash2,
    X,
    XCircle,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface Patient {
    id: number;
    user: {
        name: string;
        email: string;
    };
}

interface Consent {
    id: number;
    patient_id: number;
    consent_type: string;
    title: string;
    description: string;
    full_text: string | null;
    status: string;
    granted_at: string | null;
    expires_at: string | null;
    revoked_at: string | null;
    revocation_reason: string | null;
    patient: Patient;
}

const props = defineProps<{
    consents: {
        data: Consent[];
        links: any;
        meta: any;
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    patients: Patient[];
    filters: any;
}>();

const { t } = useI18n();

// Modals
const showCreateModal = ref(false);
const showWithdrawModal = ref(false);
const showDeleteModal = ref(false);
const selectedConsent = ref<Consent | null>(null);

// Query filters
const { filters, isLoading, applyFilters, resetFilters, setPerPage, perPage } = useQueryFilters({
    defaultPerPage: 15,
    defaultSort: '-created_at',
});

// Consent types
const consentTypeValues = [
    'medical_treatment',
    'data_sharing',
    'research',
    'marketing',
    'photography',
    'emergency_contact',
    'third_party_sharing',
    'electronic_records',
    'telehealth',
    'genetic_testing',
    'billing_contact',
    'custom',
];

// Status options
const statusValues = ['pending', 'granted', 'denied', 'revoked', 'expired'];

const statusColors: Record<string, string> = {
    pending: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
    granted: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
    denied: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
    revoked: 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300',
    expired: 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-300',
};

// Form for creating consent
const createForm = useForm({
    patient_id: '',
    consent_type: '',
    title: '',
    description: '',
    full_text: '',
    status: 'pending',
    granted_at: '',
    expires_at: '',
});

// Form for withdrawal
const withdrawForm = useForm({
    withdrawal_reason: '',
});

// Helpers
const getStatusBadge = (status: string) => {
    return {
        label: t(`ui.gdpr.consent_statuses.${status}`, status),
        color: statusColors[status] || statusColors.pending,
    };
};

const getConsentTypeLabel = (type: string) => {
    return t(`ui.gdpr.consent_types.${type}`, type);
};

const formatDate = (date: string | null) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('fr-FR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
    });
};

// Stats
const stats = computed(() => {
    const data = props.consents.data;
    return {
        total: props.consents.total,
        granted: data.filter((c) => c.status === 'granted').length,
        pending: data.filter((c) => c.status === 'pending').length,
        revoked: data.filter((c) => c.status === 'revoked').length,
    };
});

// Actions
const createConsent = () => {
    createForm.post(route('admin.patient-consents.store'), {
        preserveScroll: true,
        onSuccess: () => {
            showCreateModal.value = false;
            createForm.reset();
        },
    });
};

const grantConsent = (consent: Consent) => {
    router.post(
        route('admin.patient-consents.grant', consent.id),
        {},
        {
            preserveScroll: true,
        },
    );
};

const denyConsent = (consent: Consent) => {
    router.post(
        route('admin.patient-consents.deny', consent.id),
        {},
        {
            preserveScroll: true,
        },
    );
};

const openWithdrawModal = (consent: Consent) => {
    selectedConsent.value = consent;
    withdrawForm.reset();
    showWithdrawModal.value = true;
};

const withdrawConsent = () => {
    if (!selectedConsent.value) return;
    withdrawForm.post(route('admin.patient-consents.withdraw', selectedConsent.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            showWithdrawModal.value = false;
            selectedConsent.value = null;
        },
    });
};

const openDeleteModal = (consent: Consent) => {
    selectedConsent.value = consent;
    showDeleteModal.value = true;
};

const deleteConsent = () => {
    if (!selectedConsent.value) return;
    router.delete(route('admin.patient-consents.destroy', selectedConsent.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            showDeleteModal.value = false;
            selectedConsent.value = null;
        },
    });
};

const exportConsents = () => {
    window.location.href = route('admin.patient-consents.export', filters.value);
};
</script>

<template>
    <Head :title="$t('ui.gdpr.patient_consents')" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ $t('ui.gdpr.patient_consents') }}</h1>
                    <p class="text-muted-foreground">{{ $t('ui.gdpr.consent_management') }}</p>
                </div>
                <div class="flex gap-2">
                    <Button variant="outline" @click="exportConsents">
                        <Download class="mr-2 h-4 w-4" />
                        {{ $t('ui.common.export') }}
                    </Button>
                    <Button @click="showCreateModal = true">
                        <Plus class="mr-2 h-4 w-4" />
                        {{ $t('ui.gdpr.new_consent') }}
                    </Button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ $t('ui.gdpr.total_consents') }}</CardTitle>
                        <Shield class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total }}</div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ $t('ui.gdpr.granted_consents') }}</CardTitle>
                        <Check class="h-4 w-4 text-green-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-green-600">{{ stats.granted }}</div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ $t('ui.gdpr.pending_consents') }}</CardTitle>
                        <FileCheck class="h-4 w-4 text-yellow-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-yellow-600">{{ stats.pending }}</div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ $t('ui.gdpr.revoked_consents') }}</CardTitle>
                        <XCircle class="h-4 w-4 text-gray-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-gray-600">{{ stats.revoked }}</div>
                    </CardContent>
                </Card>
            </div>

            <!-- Filters -->
            <Card>
                <CardContent class="pt-6">
                    <div class="flex flex-wrap items-end gap-4">
                        <div class="min-w-[200px] flex-1">
                            <Label>{{ $t('ui.common.search') }}</Label>
                            <div class="relative">
                                <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                                <Input
                                    v-model="filters.search"
                                    :placeholder="$t('ui.gdpr.search_consents')"
                                    class="pl-9"
                                    @keyup.enter="applyFilters"
                                />
                            </div>
                        </div>
                        <div class="w-[200px]">
                            <Label>{{ $t('ui.gdpr.consent_patient') }}</Label>
                            <Select v-model="filters.patient_id" @update:model-value="applyFilters">
                                <SelectTrigger>
                                    <SelectValue :placeholder="$t('ui.gdpr.select_patient')" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="all">{{ $t('ui.gdpr.select_patient') }}</SelectItem>
                                    <SelectItem v-for="patient in patients" :key="patient.id" :value="String(patient.id)">
                                        {{ patient.user.name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                        <div class="w-[180px]">
                            <Label>{{ $t('ui.gdpr.consent_type') }}</Label>
                            <Select v-model="filters.consent_type" @update:model-value="applyFilters">
                                <SelectTrigger>
                                    <SelectValue :placeholder="$t('ui.gdpr.all_types')" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="all">{{ $t('ui.gdpr.all_types') }}</SelectItem>
                                    <SelectItem v-for="type in consentTypeValues" :key="type" :value="type">
                                        {{ $t(`ui.gdpr.consent_types.${type}`) }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                        <div class="w-[150px]">
                            <Label>{{ $t('ui.gdpr.consent_status') }}</Label>
                            <Select v-model="filters.status" @update:model-value="applyFilters">
                                <SelectTrigger>
                                    <SelectValue :placeholder="$t('ui.gdpr.all_statuses')" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="all">{{ $t('ui.gdpr.all_statuses') }}</SelectItem>
                                    <SelectItem v-for="status in statusValues" :key="status" :value="status">
                                        {{ $t(`ui.gdpr.consent_statuses.${status}`) }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                        <Button variant="outline" @click="resetFilters">
                            <X class="mr-2 h-4 w-4" />
                            {{ $t('ui.common.reset') }}
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Table -->
            <Card>
                <CardContent class="p-0">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="border-b bg-muted/50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-sm font-medium">{{ $t('ui.gdpr.consent_patient') }}</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">{{ $t('ui.gdpr.consent_type') }}</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">
                                        {{ $t('ui.gdpr.consent_title') }} / {{ $t('ui.gdpr.consent_description') }}
                                    </th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">{{ $t('ui.gdpr.consent_status') }}</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">{{ $t('ui.gdpr.consent_granted_at') }}</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">{{ $t('ui.gdpr.consent_expires') }}</th>
                                    <th class="px-4 py-3 text-right text-sm font-medium">{{ $t('ui.gdpr.consent_actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                <tr v-for="consent in consents.data" :key="consent.id" class="hover:bg-muted/50">
                                    <td class="px-4 py-3">
                                        <div class="font-medium">{{ consent.patient?.user?.name || 'N/A' }}</div>
                                        <div class="text-sm text-muted-foreground">{{ consent.patient?.user?.email }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-sm">{{ getConsentTypeLabel(consent.consent_type) }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-sm font-medium">{{ consent.title }}</div>
                                        <div class="line-clamp-1 text-sm text-muted-foreground">{{ consent.description }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <Badge :class="getStatusBadge(consent.status).color">
                                            {{ getStatusBadge(consent.status).label }}
                                        </Badge>
                                    </td>
                                    <td class="px-4 py-3 text-sm">{{ formatDate(consent.granted_at) }}</td>
                                    <td class="px-4 py-3 text-sm">{{ formatDate(consent.expires_at) }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <DropdownMenu>
                                            <DropdownMenuTrigger as-child>
                                                <Button variant="ghost" size="icon">
                                                    <MoreHorizontal class="h-4 w-4" />
                                                </Button>
                                            </DropdownMenuTrigger>
                                            <DropdownMenuContent align="end">
                                                <DropdownMenuItem @click="router.visit(route('admin.patient-consents.show', consent.id))">
                                                    <Eye class="mr-2 h-4 w-4" />
                                                    {{ $t('ui.common.view') }}
                                                </DropdownMenuItem>
                                                <DropdownMenuItem @click="router.visit(route('admin.patient-consents.edit', consent.id))">
                                                    <Edit class="mr-2 h-4 w-4" />
                                                    {{ $t('ui.common.edit') }}
                                                </DropdownMenuItem>
                                                <DropdownMenuSeparator />
                                                <DropdownMenuItem
                                                    v-if="consent.status === 'pending'"
                                                    @click="grantConsent(consent)"
                                                    class="text-green-600"
                                                >
                                                    <Check class="mr-2 h-4 w-4" />
                                                    {{ $t('ui.gdpr.grant_consent') }}
                                                </DropdownMenuItem>
                                                <DropdownMenuItem
                                                    v-if="consent.status === 'pending'"
                                                    @click="denyConsent(consent)"
                                                    class="text-red-600"
                                                >
                                                    <Ban class="mr-2 h-4 w-4" />
                                                    {{ $t('ui.gdpr.deny_consent') }}
                                                </DropdownMenuItem>
                                                <DropdownMenuItem
                                                    v-if="consent.status === 'granted'"
                                                    @click="openWithdrawModal(consent)"
                                                    class="text-orange-600"
                                                >
                                                    <XCircle class="mr-2 h-4 w-4" />
                                                    {{ $t('ui.gdpr.revoke_consent') }}
                                                </DropdownMenuItem>
                                                <DropdownMenuItem v-if="consent.status === 'revoked'" disabled class="text-gray-400">
                                                    <XCircle class="mr-2 h-4 w-4" />
                                                    {{ $t('ui.gdpr.consent_statuses.revoked') }}
                                                </DropdownMenuItem>
                                                <DropdownMenuSeparator />
                                                <DropdownMenuItem @click="openDeleteModal(consent)" class="text-red-600">
                                                    <Trash2 class="mr-2 h-4 w-4" />
                                                    {{ $t('ui.common.delete') }}
                                                </DropdownMenuItem>
                                            </DropdownMenuContent>
                                        </DropdownMenu>
                                    </td>
                                </tr>
                                <tr v-if="consents.data.length === 0">
                                    <td colspan="7" class="px-4 py-8 text-center text-muted-foreground">{{ $t('ui.gdpr.no_consents_found') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="flex items-center justify-between border-t px-4 py-3">
                        <div class="text-sm text-muted-foreground">{{ consents.total }} {{ $t('ui.gdpr.total_consents').toLowerCase() }}</div>
                        <div class="flex items-center gap-2">
                            <Button variant="outline" size="sm" :disabled="consents.current_page === 1" @click="router.visit(consents.links?.prev)">
                                <ChevronLeft class="h-4 w-4" />
                            </Button>
                            <span class="text-sm"> Page {{ consents.current_page }} / {{ consents.last_page }} </span>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="consents.current_page === consents.last_page"
                                @click="router.visit(consents.links?.next)"
                            >
                                <ChevronRight class="h-4 w-4" />
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Create Modal -->
        <Dialog v-model:open="showCreateModal">
            <DialogScrollContent class="sm:max-w-2xl">
                <DialogHeader>
                    <DialogTitle>{{ $t('ui.gdpr.new_consent') }}</DialogTitle>
                    <DialogDescription>{{ $t('ui.gdpr.create_consent') }}</DialogDescription>
                </DialogHeader>
                <form @submit.prevent="createConsent" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="patient_id">{{ $t('ui.gdpr.consent_patient') }} *</Label>
                            <Select v-model="createForm.patient_id">
                                <SelectTrigger>
                                    <SelectValue :placeholder="$t('ui.gdpr.select_patient')" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="patient in patients" :key="patient.id" :value="String(patient.id)">
                                        {{ patient.user.name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <p v-if="createForm.errors.patient_id" class="text-sm text-red-500">{{ createForm.errors.patient_id }}</p>
                        </div>
                        <div class="space-y-2">
                            <Label for="consent_type">{{ $t('ui.gdpr.consent_type') }} *</Label>
                            <Select v-model="createForm.consent_type">
                                <SelectTrigger>
                                    <SelectValue :placeholder="$t('ui.gdpr.select_consent_type')" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="type in consentTypeValues" :key="type" :value="type">
                                        {{ $t(`ui.gdpr.consent_types.${type}`) }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <p v-if="createForm.errors.consent_type" class="text-sm text-red-500">{{ createForm.errors.consent_type }}</p>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <Label for="title">{{ $t('ui.gdpr.consent_title') }} *</Label>
                        <Input v-model="createForm.title" :placeholder="$t('ui.gdpr.consent_title')" />
                        <p v-if="createForm.errors.title" class="text-sm text-red-500">{{ createForm.errors.title }}</p>
                    </div>
                    <div class="space-y-2">
                        <Label for="description">{{ $t('ui.gdpr.consent_description') }} *</Label>
                        <Textarea v-model="createForm.description" rows="2" :placeholder="$t('ui.gdpr.consent_description')" />
                        <p v-if="createForm.errors.description" class="text-sm text-red-500">{{ createForm.errors.description }}</p>
                    </div>
                    <div class="space-y-2">
                        <Label for="full_text">{{ $t('ui.gdpr.consent_full_text') }}</Label>
                        <Textarea v-model="createForm.full_text" rows="4" :placeholder="$t('ui.gdpr.consent_full_text')" />
                        <p v-if="createForm.errors.full_text" class="text-sm text-red-500">{{ createForm.errors.full_text }}</p>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="space-y-2">
                            <Label for="status">{{ $t('ui.gdpr.consent_status') }}</Label>
                            <Select v-model="createForm.status">
                                <SelectTrigger>
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="status in statusValues" :key="status" :value="status">
                                        {{ $t(`ui.gdpr.consent_statuses.${status}`) }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                        <div class="space-y-2">
                            <Label for="granted_at">{{ $t('ui.gdpr.consent_granted_at') }}</Label>
                            <Input v-model="createForm.granted_at" type="date" />
                        </div>
                        <div class="space-y-2">
                            <Label for="expires_at">{{ $t('ui.gdpr.consent_expires') }}</Label>
                            <Input v-model="createForm.expires_at" type="date" />
                        </div>
                    </div>
                    <DialogFooter>
                        <Button type="button" variant="outline" @click="showCreateModal = false">{{ $t('ui.common.cancel') }}</Button>
                        <Button type="submit" :disabled="createForm.processing">
                            {{ createForm.processing ? $t('ui.common.creating') : $t('ui.common.create') }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogScrollContent>
        </Dialog>

        <!-- Withdraw Modal -->
        <Dialog v-model:open="showWithdrawModal">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ $t('ui.gdpr.revoke_consent') }}</DialogTitle>
                    <DialogDescription>{{ $t('ui.gdpr.revoke_warning') }}</DialogDescription>
                </DialogHeader>
                <form @submit.prevent="withdrawConsent" class="space-y-4">
                    <div class="space-y-2">
                        <Label for="withdrawal_reason">{{ $t('ui.gdpr.revoke_reason') }}</Label>
                        <Textarea v-model="withdrawForm.withdrawal_reason" rows="3" :placeholder="$t('ui.gdpr.revoke_reason')" />
                    </div>
                    <DialogFooter>
                        <Button type="button" variant="outline" @click="showWithdrawModal = false">{{ $t('ui.common.cancel') }}</Button>
                        <Button type="submit" variant="destructive" :disabled="withdrawForm.processing">
                            {{ withdrawForm.processing ? $t('ui.gdpr.revoking') : $t('ui.gdpr.confirm_revoke') }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <!-- Delete Modal -->
        <Dialog v-model:open="showDeleteModal">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ $t('ui.gdpr.delete_consent') }}</DialogTitle>
                    <DialogDescription>{{ $t('ui.common.confirm_delete') }}</DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <Button variant="outline" @click="showDeleteModal = false">{{ $t('ui.common.cancel') }}</Button>
                    <Button variant="destructive" @click="deleteConsent">{{ $t('ui.common.delete') }}</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
