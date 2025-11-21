<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Separator } from '@/components/ui/separator';
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { ArrowLeft, Building2, Calendar, Edit, FileText, Globe, Key, Mail, MapPin, Phone, Power, Trash2, TrendingUp, User } from 'lucide-vue-next';
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps<{
    partner: {
        id: number;
        name: string;
        type: string;
        company_name: string;
        siret: string;
        contact_name: string;
        contact_email: string;
        contact_phone: string;
        email: string;
        address?: string;
        city?: string;
        postal_code?: string;
        country?: string;
        website?: string;
        notes?: string;
        status: string;
        last_login_at?: string;
        last_login_ip?: string;
        created_at: string;
        updated_at: string;
    };
    stats?: {
        total_results: number;
        pending_results: number;
        this_month: number;
        this_week: number;
    };
}>();

const showDeleteDialog = ref(false);
const showPasswordResetDialog = ref(false);

// Partner type labels
const partnerTypes: Record<string, string> = {
    laboratory: t('ui.partners.types.laboratory'),
    pharmacy: t('ui.partners.types.pharmacy'),
    imaging_center: t('ui.partners.types.imaging_center'),
    supplier: t('ui.partners.types.supplier'),
    other: t('ui.partners.types.other'),
};

// Status badge variant
const getStatusVariant = (status: string) => {
    return status === 'active' ? 'success' : 'secondary';
};

// Navigate actions
const goBack = () => {
    router.visit(route('admin.partners.index'));
};

const editPartner = () => {
    router.visit(route('admin.partners.edit', props.partner.id));
};

const toggleStatus = () => {
    router.post(
        route('admin.partners.toggle-status', props.partner.id),
        {},
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const confirmResetPassword = () => {
    showPasswordResetDialog.value = true;
};

const resetPassword = () => {
    router.post(
        route('admin.partners.reset-password', props.partner.id),
        {},
        {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                showPasswordResetDialog.value = false;
            },
        },
    );
};

const confirmDelete = () => {
    showDeleteDialog.value = true;
};

const deletePartner = () => {
    router.delete(route('admin.partners.destroy', props.partner.id), {
        onSuccess: () => {
            router.visit(route('admin.partners.index'));
        },
    });
};
</script>

<template>
    <AppLayout :title="partner.name">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="ghost" size="icon" @click="goBack">
                        <ArrowLeft class="h-5 w-5" />
                    </Button>
                    <div>
                        <div class="flex items-center gap-3">
                            <h2 class="text-3xl font-bold tracking-tight">{{ partner.name }}</h2>
                            <Badge :variant="getStatusVariant(partner.status)">
                                {{ partner.status === 'active' ? t('ui.partners.statuses.active') : t('ui.partners.statuses.inactive') }}
                            </Badge>
                        </div>
                        <p class="text-muted-foreground">{{ partner.company_name }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Button variant="outline" @click="confirmResetPassword">
                        <Key class="mr-2 h-4 w-4" />
                        {{ t('ui.partners.reset_password') }}
                    </Button>
                    <Button variant="outline" @click="toggleStatus">
                        <Power class="mr-2 h-4 w-4" />
                        {{ partner.status === 'active' ? t('ui.partners.deactivate') : t('ui.partners.activate') }}
                    </Button>
                    <Button @click="editPartner">
                        <Edit class="mr-2 h-4 w-4" />
                        {{ t('ui.actions.edit') }}
                    </Button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div v-if="stats" class="grid gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.partners.stats.total_results') }}</CardTitle>
                        <FileText class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_results }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('ui.partners.all_results_sent') }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.partners.stats.pending') }}</CardTitle>
                        <TrendingUp class="h-4 w-4 text-amber-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.pending_results }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('ui.partners.unread_results') }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.partners.stats.this_month') }}</CardTitle>
                        <Calendar class="h-4 w-4 text-blue-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.this_month }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('ui.partners.results_this_month') }}</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ t('ui.partners.stats.this_week') }}</CardTitle>
                        <TrendingUp class="h-4 w-4 text-green-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.this_week }}</div>
                        <p class="text-xs text-muted-foreground">{{ t('ui.partners.results_this_week') }}</p>
                    </CardContent>
                </Card>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <!-- Main Content -->
                <div class="space-y-6 lg:col-span-2">
                    <!-- Company Information Card -->
                    <Card>
                        <CardHeader>
                            <div class="flex items-center gap-2">
                                <Building2 class="h-5 w-5 text-primary" />
                                <CardTitle>{{ t('ui.partners.company_info') }}</CardTitle>
                            </div>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="grid gap-4 md:grid-cols-2">
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">{{ t('ui.partners.type') }}</p>
                                    <p class="mt-1">{{ partnerTypes[partner.type] || partner.type }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">{{ t('ui.partners.siret') }}</p>
                                    <p class="mt-1 font-mono">{{ partner.siret }}</p>
                                </div>
                            </div>

                            <Separator />

                            <div>
                                <p class="text-sm font-medium text-muted-foreground">{{ t('ui.partners.company_name') }}</p>
                                <p class="mt-1">{{ partner.company_name }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Contact Information Card -->
                    <Card>
                        <CardHeader>
                            <div class="flex items-center gap-2">
                                <User class="h-5 w-5 text-primary" />
                                <CardTitle>{{ t('ui.partners.contact_person') }}</CardTitle>
                            </div>
                        </CardHeader>
                        <CardContent class="space-y-3">
                            <div class="flex items-center gap-3">
                                <User class="h-4 w-4 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">{{ t('ui.common.name') }}</p>
                                    <p>{{ partner.contact_name }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <Mail class="h-4 w-4 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">{{ t('ui.common.email') }}</p>
                                    <a :href="`mailto:${partner.contact_email}`" class="text-primary hover:underline">
                                        {{ partner.contact_email }}
                                    </a>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <Phone class="h-4 w-4 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">{{ t('ui.common.phone') }}</p>
                                    <a :href="`tel:${partner.contact_phone}`" class="hover:underline">
                                        {{ partner.contact_phone }}
                                    </a>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Address Card -->
                    <Card v-if="partner.address || partner.city || partner.website">
                        <CardHeader>
                            <div class="flex items-center gap-2">
                                <MapPin class="h-5 w-5 text-primary" />
                                <CardTitle>{{ t('ui.partners.location') }}</CardTitle>
                            </div>
                        </CardHeader>
                        <CardContent class="space-y-3">
                            <div v-if="partner.address" class="flex items-start gap-3">
                                <MapPin class="h-4 w-4 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">{{ t('ui.common.address') }}</p>
                                    <p>{{ partner.address }}</p>
                                    <p v-if="partner.postal_code && partner.city">{{ partner.postal_code }} {{ partner.city }}</p>
                                    <p v-if="partner.country">{{ partner.country }}</p>
                                </div>
                            </div>

                            <div v-if="partner.website" class="flex items-center gap-3">
                                <Globe class="h-4 w-4 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">{{ t('ui.partners.website') }}</p>
                                    <a :href="partner.website" target="_blank" rel="noopener" class="text-primary hover:underline">
                                        {{ partner.website }}
                                    </a>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Notes Card -->
                    <Card v-if="partner.notes">
                        <CardHeader>
                            <CardTitle>{{ t('ui.partners.internal_notes') }}</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <p class="whitespace-pre-wrap text-sm">{{ partner.notes }}</p>
                        </CardContent>
                    </Card>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Login Information Card -->
                    <Card>
                        <CardHeader>
                            <CardTitle>{{ t('ui.partners.login_credentials') }}</CardTitle>
                            <CardDescription>{{ t('ui.partners.login_credentials_desc') }}</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-3">
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">{{ t('ui.partners.login_email') }}</p>
                                <p class="mt-1 break-all">{{ partner.email }}</p>
                            </div>

                            <Separator />

                            <div v-if="partner.last_login_at">
                                <p class="text-sm font-medium text-muted-foreground">{{ t('ui.partners.last_login') }}</p>
                                <p class="mt-1 text-sm">{{ partner.last_login_at }}</p>
                                <p v-if="partner.last_login_ip" class="mt-0.5 text-xs text-muted-foreground">IP: {{ partner.last_login_ip }}</p>
                            </div>
                            <div v-else>
                                <p class="text-sm text-muted-foreground">{{ t('ui.partners.never_connected') }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- System Information Card -->
                    <Card>
                        <CardHeader>
                            <CardTitle>{{ t('ui.partners.system_info') }}</CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-3 text-sm">
                            <div>
                                <p class="font-medium text-muted-foreground">{{ t('ui.common.created_at') }}</p>
                                <p class="mt-1">{{ partner.created_at }}</p>
                            </div>
                            <div>
                                <p class="font-medium text-muted-foreground">{{ t('ui.common.updated_at') }}</p>
                                <p class="mt-1">{{ partner.updated_at }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- GDPR Notice Card -->
                    <Card class="border-amber-200 bg-amber-50 dark:border-amber-900 dark:bg-amber-950">
                        <CardHeader>
                            <CardTitle class="text-amber-900 dark:text-amber-400">{{ t('ui.partners.gdpr_protection') }}</CardTitle>
                        </CardHeader>
                        <CardContent class="text-sm text-amber-800 dark:text-amber-300">
                            <p>{{ t('ui.partners.gdpr_notice_show') }}</p>
                        </CardContent>
                    </Card>

                    <!-- Danger Zone Card -->
                    <Card class="border-destructive">
                        <CardHeader>
                            <CardTitle class="text-destructive">{{ t('ui.partners.danger_zone') }}</CardTitle>
                            <CardDescription>{{ t('ui.partners.danger_zone_desc') }}</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <Button variant="destructive" class="w-full" @click="confirmDelete">
                                <Trash2 class="mr-2 h-4 w-4" />
                                {{ t('ui.partners.delete_partner') }}
                            </Button>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>

        <!-- Password Reset Dialog -->
        <Dialog v-model:open="showPasswordResetDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ t('ui.partners.reset_password_title') }}</DialogTitle>
                    <DialogDescription>
                        {{ t('ui.partners.reset_password_desc') }}
                    </DialogDescription>
                </DialogHeader>
                <div class="flex justify-end gap-3 pt-4">
                    <Button variant="outline" @click="showPasswordResetDialog = false">{{ t('ui.actions.cancel') }}</Button>
                    <Button @click="resetPassword">{{ t('ui.partners.generate_new_password') }}</Button>
                </div>
            </DialogContent>
        </Dialog>

        <!-- Delete Confirmation Dialog -->
        <Dialog v-model:open="showDeleteDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ t('ui.partners.confirm_delete_title') }}</DialogTitle>
                    <DialogDescription>
                        {{ t('ui.partners.confirm_delete_show_desc', { name: partner.name }) }}
                    </DialogDescription>
                </DialogHeader>
                <div class="flex justify-end gap-3 pt-4">
                    <Button variant="outline" @click="showDeleteDialog = false">{{ t('ui.actions.cancel') }}</Button>
                    <Button variant="destructive" @click="deletePartner">{{ t('ui.partners.delete_permanently') }}</Button>
                </div>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
