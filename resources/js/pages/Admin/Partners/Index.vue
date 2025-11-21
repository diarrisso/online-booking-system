<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuTrigger } from '@/components/ui/dropdown-menu';
import { Input } from '@/components/ui/input';
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { Building2, ChevronLeft, ChevronRight, Edit, Eye, Filter, Key, MoreVertical, Plus, Power, Search, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps<{
    partners: {
        data: Array<any>;
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        from: number;
        to: number;
    };
    filters: {
        search?: string;
        status?: string;
        type?: string;
    };
}>();

const searchQuery = ref(props.filters.search || '');
const statusFilter = ref(props.filters.status || '');
const typeFilter = ref(props.filters.type || '');
const showDeleteDialog = ref(false);
const partnerToDelete = ref<any>(null);

// Partner type labels
const partnerTypes: Record<string, string> = {
    laboratory: t('ui.partners.types.laboratory'),
    pharmacy: t('ui.partners.types.pharmacy'),
    imaging_center: t('ui.partners.types.imaging_center'),
    supplier: t('ui.partners.types.supplier'),
    other: t('ui.partners.types.other'),
};

// Status badge variants
const getStatusVariant = (status: string) => {
    return status === 'active' ? 'success' : 'secondary';
};

// Search function
const handleSearch = () => {
    router.get(
        route('admin.partners.index'),
        {
            search: searchQuery.value,
            status: statusFilter.value,
            type: typeFilter.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

// Navigate to pages
const goToPage = (page: number) => {
    router.get(
        route('admin.partners.index', { page }),
        {
            search: searchQuery.value,
            status: statusFilter.value,
            type: typeFilter.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

// Create partner
const createPartner = () => {
    router.visit(route('admin.partners.create'));
};

// View partner
const viewPartner = (id: number) => {
    router.visit(route('admin.partners.show', id));
};

// Edit partner
const editPartner = (id: number) => {
    router.visit(route('admin.partners.edit', id));
};

// Toggle status
const toggleStatus = (id: number) => {
    router.post(
        route('admin.partners.toggle-status', id),
        {},
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

// Reset password
const resetPassword = (id: number) => {
    if (confirm(t('ui.partners.confirm_reset_password'))) {
        router.post(
            route('admin.partners.reset-password', id),
            {},
            {
                preserveState: true,
                preserveScroll: true,
            },
        );
    }
};

// Delete partner
const confirmDelete = (partner: any) => {
    partnerToDelete.value = partner;
    showDeleteDialog.value = true;
};

const deletePartner = () => {
    if (partnerToDelete.value) {
        router.delete(route('admin.partners.destroy', partnerToDelete.value.id), {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                showDeleteDialog.value = false;
                partnerToDelete.value = null;
            },
        });
    }
};
</script>

<template>
    <AppLayout :title="t('ui.partners.title')">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold tracking-tight">{{ t('ui.partners.title') }}</h2>
                    <p class="text-muted-foreground">{{ t('ui.partners.subtitle') }}</p>
                </div>
                <Button @click="createPartner" size="lg">
                    <Plus class="mr-2 h-4 w-4" />
                    {{ t('ui.partners.new_partner') }}
                </Button>
            </div>

            <!-- Stats Cards -->
            <div class="grid gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.partners.stats.total') }}</CardTitle>
                        <Building2 class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ partners.total }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.partners.stats.active') }}</CardTitle>
                        <Power class="h-4 w-4 text-green-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ partners.data.filter((p: any) => p.status === 'active').length }}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.partners.stats.laboratories') }}</CardTitle>
                        <Building2 class="h-4 w-4 text-blue-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ partners.data.filter((p: any) => p.type === 'laboratory').length }}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.partners.stats.imaging_centers') }}</CardTitle>
                        <Building2 class="h-4 w-4 text-purple-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ partners.data.filter((p: any) => p.type === 'imaging_center').length }}
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Filters Card -->
            <Card>
                <CardContent class="pt-6">
                    <div class="flex flex-col gap-4 md:flex-row md:items-end">
                        <div class="flex-1">
                            <label class="mb-2 block text-sm font-medium">{{ t('ui.common.search') }}</label>
                            <div class="relative">
                                <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                                <Input
                                    v-model="searchQuery"
                                    :placeholder="t('ui.partners.search_placeholder')"
                                    class="pl-10"
                                    @keyup.enter="handleSearch"
                                />
                            </div>
                        </div>

                        <div class="w-full md:w-48">
                            <label class="mb-2 block text-sm font-medium">{{ t('ui.partners.type') }}</label>
                            <select
                                v-model="typeFilter"
                                class="w-full rounded-md border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                @change="handleSearch"
                            >
                                <option value="">{{ t('ui.partners.all_types') }}</option>
                                <option value="laboratory">{{ t('ui.partners.types.laboratory') }}</option>
                                <option value="pharmacy">{{ t('ui.partners.types.pharmacy') }}</option>
                                <option value="imaging_center">{{ t('ui.partners.types.imaging_center') }}</option>
                                <option value="supplier">{{ t('ui.partners.types.supplier') }}</option>
                                <option value="other">{{ t('ui.partners.types.other') }}</option>
                            </select>
                        </div>

                        <div class="w-full md:w-48">
                            <label class="mb-2 block text-sm font-medium">{{ t('ui.common.status') }}</label>
                            <select
                                v-model="statusFilter"
                                class="w-full rounded-md border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                @change="handleSearch"
                            >
                                <option value="">{{ t('ui.partners.all_statuses') }}</option>
                                <option value="active">{{ t('ui.partners.statuses.active') }}</option>
                                <option value="inactive">{{ t('ui.partners.statuses.inactive') }}</option>
                            </select>
                        </div>

                        <Button @click="handleSearch">
                            <Filter class="mr-2 h-4 w-4" />
                            {{ t('ui.actions.filter') }}
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Partners Table -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.partners.list_title') }}</CardTitle>
                    <CardDescription>{{ t('ui.partners.showing', { from: partners.from, to: partners.to, total: partners.total }) }}</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="border-b">
                                <tr class="text-left">
                                    <th class="pb-3 text-sm font-medium">{{ t('ui.partners.name_company') }}</th>
                                    <th class="pb-3 text-sm font-medium">{{ t('ui.partners.type') }}</th>
                                    <th class="pb-3 text-sm font-medium">{{ t('ui.partners.contact') }}</th>
                                    <th class="pb-3 text-sm font-medium">{{ t('ui.partners.login_email') }}</th>
                                    <th class="pb-3 text-sm font-medium">{{ t('ui.common.status') }}</th>
                                    <th class="pb-3 text-sm font-medium">{{ t('ui.partners.last_login') }}</th>
                                    <th class="pb-3 text-right text-sm font-medium">{{ t('ui.common.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                <tr v-for="partner in partners.data" :key="partner.id" class="group hover:bg-muted/50">
                                    <td class="py-4">
                                        <div>
                                            <div class="font-medium">{{ partner.name }}</div>
                                            <div class="text-sm text-muted-foreground">{{ partner.company_name }}</div>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <Badge variant="outline">{{ partnerTypes[partner.type] || partner.type }}</Badge>
                                    </td>
                                    <td class="py-4">
                                        <div class="text-sm">
                                            <div>{{ partner.contact_name }}</div>
                                            <div class="text-muted-foreground">{{ partner.contact_phone }}</div>
                                        </div>
                                    </td>
                                    <td class="py-4 text-sm">{{ partner.email }}</td>
                                    <td class="py-4">
                                        <Badge :variant="getStatusVariant(partner.status)">
                                            {{ partner.status === 'active' ? t('ui.partners.statuses.active') : t('ui.partners.statuses.inactive') }}
                                        </Badge>
                                    </td>
                                    <td class="py-4 text-sm text-muted-foreground">
                                        {{ partner.last_login_at || t('ui.partners.never_connected') }}
                                    </td>
                                    <td class="py-4">
                                        <div class="flex justify-end gap-2">
                                            <Button variant="ghost" size="icon" @click="viewPartner(partner.id)">
                                                <Eye class="h-4 w-4" />
                                            </Button>

                                            <DropdownMenu>
                                                <DropdownMenuTrigger as-child>
                                                    <Button variant="ghost" size="icon">
                                                        <MoreVertical class="h-4 w-4" />
                                                    </Button>
                                                </DropdownMenuTrigger>
                                                <DropdownMenuContent align="end">
                                                    <DropdownMenuItem @click="editPartner(partner.id)">
                                                        <Edit class="mr-2 h-4 w-4" />
                                                        {{ t('ui.actions.edit') }}
                                                    </DropdownMenuItem>
                                                    <DropdownMenuItem @click="toggleStatus(partner.id)">
                                                        <Power class="mr-2 h-4 w-4" />
                                                        {{ partner.status === 'active' ? t('ui.partners.deactivate') : t('ui.partners.activate') }}
                                                    </DropdownMenuItem>
                                                    <DropdownMenuItem @click="resetPassword(partner.id)">
                                                        <Key class="mr-2 h-4 w-4" />
                                                        {{ t('ui.partners.reset_password') }}
                                                    </DropdownMenuItem>
                                                    <DropdownMenuItem class="text-destructive" @click="confirmDelete(partner)">
                                                        <Trash2 class="mr-2 h-4 w-4" />
                                                        {{ t('ui.actions.delete') }}
                                                    </DropdownMenuItem>
                                                </DropdownMenuContent>
                                            </DropdownMenu>
                                        </div>
                                    </td>
                                </tr>

                                <tr v-if="partners.data.length === 0">
                                    <td colspan="7" class="py-12 text-center text-muted-foreground">{{ t('ui.partners.no_partners_found') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div v-if="partners.last_page > 1" class="mt-6 flex items-center justify-between">
                        <p class="text-sm text-muted-foreground">
                            {{ t('ui.pagination.page_info', { current: partners.current_page, last: partners.last_page }) }}
                        </p>
                        <div class="flex gap-2">
                            <Button variant="outline" size="sm" :disabled="partners.current_page === 1" @click="goToPage(partners.current_page - 1)">
                                <ChevronLeft class="h-4 w-4" />
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="partners.current_page === partners.last_page"
                                @click="goToPage(partners.current_page + 1)"
                            >
                                <ChevronRight class="h-4 w-4" />
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Delete Confirmation Dialog -->
        <Dialog v-model:open="showDeleteDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ t('ui.partners.confirm_delete_title') }}</DialogTitle>
                    <DialogDescription>
                        {{ t('ui.partners.confirm_delete_desc', { name: partnerToDelete?.name }) }}
                    </DialogDescription>
                </DialogHeader>
                <div class="flex justify-end gap-3 pt-4">
                    <Button variant="outline" @click="showDeleteDialog = false">{{ t('ui.actions.cancel') }}</Button>
                    <Button variant="destructive" @click="deletePartner">{{ t('ui.actions.delete') }}</Button>
                </div>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
