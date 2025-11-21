<script setup lang="ts">
import { create, destroy, edit, index, show } from '@/actions/App/Http/Controllers/Admin/StaffController';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { Calendar, Clock, Edit, Eye, Search, Trash2, UserPlus, Users } from 'lucide-vue-next';
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

interface Staff {
    id: number;
    first_name: string;
    last_name: string;
    email: string;
    phone: string;
    employee_number: string;
    position: string;
    employment_type: string;
    status: string;
    hire_date: string;
    user?: {
        id: number;
        email: string;
    };
}

interface Props {
    staff: {
        data: Staff[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    stats: {
        total: number;
        active: number;
        on_leave: number;
        full_time: number;
    };
    filters: {
        search?: string;
        position?: string;
        status?: string;
        employment_type?: string;
    };
}

const props = defineProps<Props>();

// Filters
const searchQuery = ref(props.filters.search || '');
const positionFilter = ref(props.filters.position || 'all');
const statusFilter = ref(props.filters.status || 'all');
const employmentTypeFilter = ref(props.filters.employment_type || 'all');

// Position translations
const positionLabels: Record<string, string> = {
    nurse: t('ui.staff.positions.nurse'),
    receptionist: t('ui.staff.positions.receptionist'),
    technician: t('ui.staff.positions.technician'),
    administrator: t('ui.staff.positions.administrator'),
    cleaner: t('ui.staff.positions.cleaner'),
    security: t('ui.staff.positions.security'),
    other: t('ui.staff.positions.other'),
};

// Employment type translations
const employmentTypeLabels: Record<string, string> = {
    full_time: t('ui.staff.employment_types.full_time'),
    part_time: t('ui.staff.employment_types.part_time'),
    contract: t('ui.staff.employment_types.contract'),
    intern: t('ui.staff.employment_types.intern'),
};

// Status translations
const statusLabels: Record<string, string> = {
    active: t('ui.staff.statuses.active'),
    on_leave: t('ui.staff.statuses.on_leave'),
    suspended: t('ui.staff.statuses.suspended'),
    terminated: t('ui.staff.statuses.terminated'),
};

const statusVariants: Record<string, 'default' | 'secondary' | 'destructive' | 'outline'> = {
    active: 'default',
    on_leave: 'secondary',
    suspended: 'outline',
    terminated: 'destructive',
};

// Search and filter
const search = () => {
    router.get(
        index.url(),
        {
            search: searchQuery.value,
            position: positionFilter.value === 'all' ? '' : positionFilter.value,
            status: statusFilter.value === 'all' ? '' : statusFilter.value,
            employment_type: employmentTypeFilter.value === 'all' ? '' : employmentTypeFilter.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const resetFilters = () => {
    searchQuery.value = '';
    positionFilter.value = 'all';
    statusFilter.value = 'all';
    employmentTypeFilter.value = 'all';
    search();
};

// Actions
const handleCreate = () => {
    router.visit(create.url());
};

const handleShow = (staffId: number) => {
    router.visit(show.url({ staff: staffId }));
};

const handleEdit = (staffId: number) => {
    router.visit(edit.url({ staff: staffId }));
};

const handleDelete = (staffId: number, staffName: string) => {
    if (confirm(t('ui.staff.confirm_delete', { name: staffName }))) {
        router.delete(destroy.url({ staff: staffId }), {
            preserveScroll: true,
        });
    }
};

// Pagination
const changePage = (page: number) => {
    router.get(
        index.url(),
        {
            page,
            search: searchQuery.value,
            position: positionFilter.value === 'all' ? '' : positionFilter.value,
            status: statusFilter.value === 'all' ? '' : statusFilter.value,
            employment_type: employmentTypeFilter.value === 'all' ? '' : employmentTypeFilter.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};
</script>

<template>
    <AppLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.staff.title') }}</h1>
                    <p class="mt-2 text-muted-foreground">{{ t('ui.staff.subtitle') }}</p>
                </div>
                <Button @click="handleCreate">
                    <UserPlus class="mr-2 h-4 w-4" />
                    {{ t('ui.staff.new_member') }}
                </Button>
            </div>

            <!-- Stats Cards -->
            <div class="grid gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.staff.stats.total') }}</CardTitle>
                        <Users class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ props.stats.total }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.staff.stats.active') }}</CardTitle>
                        <Users class="h-4 w-4 text-green-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ props.stats.active }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.staff.stats.on_leave') }}</CardTitle>
                        <Calendar class="h-4 w-4 text-orange-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ props.stats.on_leave }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.staff.stats.full_time') }}</CardTitle>
                        <Clock class="h-4 w-4 text-blue-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ props.stats.full_time }}</div>
                    </CardContent>
                </Card>
            </div>

            <!-- Filters -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.common.filters') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="grid gap-4 md:grid-cols-5">
                        <!-- Search -->
                        <div class="relative md:col-span-2">
                            <Search class="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />
                            <Input v-model="searchQuery" :placeholder="t('ui.staff.search_placeholder')" class="pl-9" @keyup.enter="search" />
                        </div>

                        <!-- Position Filter -->
                        <Select v-model="positionFilter" @update:model-value="search">
                            <SelectTrigger>
                                <SelectValue :placeholder="t('ui.staff.all_positions')" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">{{ t('ui.staff.all_positions') }}</SelectItem>
                                <SelectItem value="nurse">{{ t('ui.staff.positions.nurse') }}</SelectItem>
                                <SelectItem value="receptionist">{{ t('ui.staff.positions.receptionist') }}</SelectItem>
                                <SelectItem value="technician">{{ t('ui.staff.positions.technician') }}</SelectItem>
                                <SelectItem value="administrator">{{ t('ui.staff.positions.administrator') }}</SelectItem>
                                <SelectItem value="cleaner">{{ t('ui.staff.positions.cleaner') }}</SelectItem>
                                <SelectItem value="security">{{ t('ui.staff.positions.security') }}</SelectItem>
                                <SelectItem value="other">{{ t('ui.staff.positions.other') }}</SelectItem>
                            </SelectContent>
                        </Select>

                        <!-- Status Filter -->
                        <Select v-model="statusFilter" @update:model-value="search">
                            <SelectTrigger>
                                <SelectValue :placeholder="t('ui.staff.all_statuses')" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">{{ t('ui.staff.all_statuses') }}</SelectItem>
                                <SelectItem value="active">{{ t('ui.staff.statuses.active') }}</SelectItem>
                                <SelectItem value="on_leave">{{ t('ui.staff.statuses.on_leave') }}</SelectItem>
                                <SelectItem value="suspended">{{ t('ui.staff.statuses.suspended') }}</SelectItem>
                                <SelectItem value="terminated">{{ t('ui.staff.statuses.terminated') }}</SelectItem>
                            </SelectContent>
                        </Select>

                        <!-- Employment Type Filter -->
                        <Select v-model="employmentTypeFilter" @update:model-value="search">
                            <SelectTrigger>
                                <SelectValue :placeholder="t('ui.staff.all_types')" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">{{ t('ui.staff.all_types') }}</SelectItem>
                                <SelectItem value="full_time">{{ t('ui.staff.employment_types.full_time') }}</SelectItem>
                                <SelectItem value="part_time">{{ t('ui.staff.employment_types.part_time') }}</SelectItem>
                                <SelectItem value="contract">{{ t('ui.staff.employment_types.contract') }}</SelectItem>
                                <SelectItem value="intern">{{ t('ui.staff.employment_types.intern') }}</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>

                    <div class="mt-4 flex justify-end">
                        <Button variant="outline" @click="resetFilters">{{ t('ui.actions.reset') }}</Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Staff Table -->
            <Card>
                <CardContent class="pt-6">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b">
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.staff.employee_number') }}</th>
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.staff.name') }}</th>
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.common.email') }}</th>
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.common.phone') }}</th>
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.staff.position') }}</th>
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.staff.type') }}</th>
                                    <th class="pb-3 text-left text-sm font-medium">{{ t('ui.common.status') }}</th>
                                    <th class="pb-3 text-right text-sm font-medium">{{ t('ui.common.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="member in props.staff.data" :key="member.id" class="border-b last:border-0 hover:bg-muted/50">
                                    <td class="py-4 text-sm">{{ member.employee_number }}</td>
                                    <td class="py-4 text-sm font-medium">{{ member.first_name }} {{ member.last_name }}</td>
                                    <td class="py-4 text-sm text-muted-foreground">{{ member.email }}</td>
                                    <td class="py-4 text-sm text-muted-foreground">{{ member.phone }}</td>
                                    <td class="py-4 text-sm">{{ positionLabels[member.position] }}</td>
                                    <td class="py-4 text-sm">{{ employmentTypeLabels[member.employment_type] }}</td>
                                    <td class="py-4">
                                        <Badge :variant="statusVariants[member.status]">
                                            {{ statusLabels[member.status] }}
                                        </Badge>
                                    </td>
                                    <td class="py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <Button variant="ghost" size="icon" @click="handleShow(member.id)">
                                                <Eye class="h-4 w-4" />
                                            </Button>
                                            <Button variant="ghost" size="icon" @click="handleEdit(member.id)">
                                                <Edit class="h-4 w-4" />
                                            </Button>
                                            <Button
                                                variant="ghost"
                                                size="icon"
                                                @click="handleDelete(member.id, `${member.first_name} ${member.last_name}`)"
                                            >
                                                <Trash2 class="h-4 w-4 text-destructive" />
                                            </Button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Empty State -->
                        <div v-if="props.staff.data.length === 0" class="flex flex-col items-center justify-center py-12">
                            <Users class="h-12 w-12 text-muted-foreground" />
                            <p class="mt-4 text-sm text-muted-foreground">{{ t('ui.staff.no_staff_found') }}</p>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="props.staff.last_page > 1" class="mt-4 flex items-center justify-between">
                        <div class="text-sm text-muted-foreground">
                            {{
                                t('ui.pagination.page_of', {
                                    current: props.staff.current_page,
                                    last: props.staff.last_page,
                                    total: props.staff.total,
                                })
                            }}
                        </div>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="props.staff.current_page === 1"
                                @click="changePage(props.staff.current_page - 1)"
                            >
                                {{ t('ui.pagination.previous') }}
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="props.staff.current_page === props.staff.last_page"
                                @click="changePage(props.staff.current_page + 1)"
                            >
                                {{ t('ui.pagination.next') }}
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
