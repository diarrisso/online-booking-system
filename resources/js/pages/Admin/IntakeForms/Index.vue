<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { CheckCircle, Clock, Eye, FileText, Plus, Search, XCircle } from 'lucide-vue-next';
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

interface IntakeForm {
    id: number;
    first_name: string;
    last_name: string;
    email: string | null;
    phone: string;
    status: 'pending' | 'reviewed' | 'approved' | 'rejected';
    is_completed: boolean;
    created_at: string;
    patient: any | null;
    reviewer: any | null;
}

interface Props {
    forms: {
        data: IntakeForm[];
        links: any[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        from: number;
        to: number;
    };
    filters: {
        status?: string;
        is_completed?: boolean;
        show_all?: boolean;
    };
    stats: {
        pending: number;
        total_today: number;
        approved_this_week: number;
    };
}

const props = defineProps<Props>();

const searchQuery = ref('');
const statusFilter = ref(props.filters.status || 'all');

const getStatusBadge = (status: string) => {
    const variants = {
        pending: { variant: 'warning', label: t('ui.intake_forms.status.pending'), icon: Clock },
        reviewed: { variant: 'secondary', label: t('ui.intake_forms.status.reviewed'), icon: Eye },
        approved: { variant: 'success', label: t('ui.intake_forms.status.approved'), icon: CheckCircle },
        rejected: { variant: 'destructive', label: t('ui.intake_forms.status.rejected'), icon: XCircle },
    };
    return variants[status as keyof typeof variants] || variants.pending;
};

const applyFilters = () => {
    router.get(
        route('admin.intake-forms.index'),
        {
            status: statusFilter.value !== 'all' ? statusFilter.value : undefined,
            show_all: statusFilter.value === 'all' ? true : undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const viewForm = (formId: number) => {
    router.visit(route('admin.intake-forms.show', formId));
};

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('fr-FR', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <AppLayout>
        <Head :title="t('ui.intake_forms.title')" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.intake_forms.title') }}</h1>
                    <p class="mt-2 text-muted-foreground">{{ t('ui.intake_forms.subtitle') }}</p>
                </div>

                <Button @click="router.visit(route('admin.intake-forms.create'))">
                    <Plus class="mr-2 h-4 w-4" />
                    {{ t('ui.intake_forms.new_form') }}
                </Button>
            </div>

            <!-- Statistics Cards -->
            <div class="grid gap-4 md:grid-cols-3">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.intake_forms.stats.pending_review') }}</CardTitle>
                        <Clock class="h-4 w-4 text-orange-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.pending }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('ui.intake_forms.stats.need_attention') }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.intake_forms.stats.received_today') }}</CardTitle>
                        <FileText class="h-4 w-4 text-blue-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_today }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('ui.intake_forms.stats.new_forms') }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.intake_forms.stats.approved_week') }}</CardTitle>
                        <CheckCircle class="h-4 w-4 text-green-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.approved_this_week }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('ui.intake_forms.stats.patients_created') }}</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Filters -->
            <Card>
                <CardHeader>
                    <CardTitle class="text-lg">{{ t('ui.intake_forms.filters.title') }}</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="flex flex-wrap gap-4">
                        <div class="min-w-[200px] flex-1">
                            <label class="mb-2 block text-sm font-medium">{{ t('ui.intake_forms.filters.status') }}</label>
                            <Select v-model="statusFilter" @update:model-value="applyFilters">
                                <SelectTrigger>
                                    <SelectValue :placeholder="t('ui.intake_forms.filters.all_statuses')" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="all">{{ t('ui.intake_forms.filters.all_statuses') }}</SelectItem>
                                    <SelectItem value="pending">{{ t('ui.intake_forms.status.pending') }}</SelectItem>
                                    <SelectItem value="reviewed">{{ t('ui.intake_forms.status.reviewed') }}</SelectItem>
                                    <SelectItem value="approved">{{ t('ui.intake_forms.status.approved') }}</SelectItem>
                                    <SelectItem value="rejected">{{ t('ui.intake_forms.status.rejected') }}</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <div class="min-w-[200px] flex-1">
                            <label class="mb-2 block text-sm font-medium">{{ t('ui.intake_forms.filters.search') }}</label>
                            <div class="relative">
                                <Search class="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />
                                <Input v-model="searchQuery" :placeholder="t('ui.intake_forms.filters.search_placeholder')" class="pl-9" />
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Forms Table -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.intake_forms.form_list') }}</CardTitle>
                    <CardDescription>{{ t('ui.intake_forms.table.total_forms', { count: forms.total }) }}</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="rounded-md border">
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>{{ t('ui.intake_forms.table.patient') }}</TableHead>
                                    <TableHead>{{ t('ui.intake_forms.table.contact') }}</TableHead>
                                    <TableHead>{{ t('ui.intake_forms.table.status') }}</TableHead>
                                    <TableHead>{{ t('ui.intake_forms.table.completed') }}</TableHead>
                                    <TableHead>{{ t('ui.intake_forms.table.date') }}</TableHead>
                                    <TableHead class="text-right">{{ t('ui.intake_forms.table.actions') }}</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow v-if="forms.data.length === 0">
                                    <TableCell colspan="6" class="py-8 text-center text-muted-foreground">{{
                                        t('ui.intake_forms.table.no_forms')
                                    }}</TableCell>
                                </TableRow>
                                <TableRow
                                    v-for="form in forms.data"
                                    :key="form.id"
                                    class="cursor-pointer hover:bg-muted/50"
                                    @click="viewForm(form.id)"
                                >
                                    <TableCell class="font-medium">
                                        <div>{{ form.first_name }} {{ form.last_name }}</div>
                                        <div v-if="form.patient" class="text-xs text-muted-foreground">
                                            {{ t('ui.intake_forms.table.patient_created', { id: form.patient.id }) }}
                                        </div>
                                    </TableCell>
                                    <TableCell>
                                        <div class="text-sm">
                                            <div v-if="form.email" class="flex items-center gap-1">
                                                <span class="text-muted-foreground">✉</span>
                                                {{ form.email }}
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <span class="text-muted-foreground">📱</span>
                                                {{ form.phone }}
                                            </div>
                                        </div>
                                    </TableCell>
                                    <TableCell>
                                        <Badge :variant="getStatusBadge(form.status).variant as any">
                                            <component :is="getStatusBadge(form.status).icon" class="mr-1 h-3 w-3" />
                                            {{ getStatusBadge(form.status).label }}
                                        </Badge>
                                    </TableCell>
                                    <TableCell>
                                        <Badge :variant="form.is_completed ? 'success' : 'secondary'">
                                            {{ form.is_completed ? t('ui.intake_forms.yes') : t('ui.intake_forms.no') }}
                                        </Badge>
                                    </TableCell>
                                    <TableCell class="text-sm text-muted-foreground">
                                        {{ formatDate(form.created_at) }}
                                    </TableCell>
                                    <TableCell class="text-right">
                                        <Button variant="ghost" size="sm" @click.stop="viewForm(form.id)">
                                            <Eye class="h-4 w-4" />
                                        </Button>
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>

                    <!-- Pagination -->
                    <div v-if="forms.links.length > 3" class="mt-4 flex items-center justify-center gap-2">
                        <Button
                            v-for="link in forms.links"
                            :key="link.label"
                            :variant="link.active ? 'default' : 'outline'"
                            size="sm"
                            :disabled="!link.url"
                            @click="router.visit(link.url)"
                            v-html="link.label"
                        />
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
