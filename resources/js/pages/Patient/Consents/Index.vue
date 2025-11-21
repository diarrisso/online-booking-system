<script setup lang="ts">
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { AlertTriangle, Check, Clock, FileCheck, Shield, XCircle } from 'lucide-vue-next';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

interface Consent {
    id: number;
    consent_type: string;
    title: string;
    description: string;
    status: string;
    granted_at: string | null;
    expires_at: string | null;
    created_at: string;
}

const props = defineProps<{
    consents: Consent[];
    stats: {
        pending: number;
        granted: number;
        total: number;
    };
}>();

const getConsentTypeLabel = (type: string) => {
    return t(`ui.gdpr.consent_types.${type}`, type);
};

const statusIcons: Record<string, any> = {
    pending: Clock,
    granted: Check,
    denied: XCircle,
    revoked: XCircle,
    expired: AlertTriangle,
};

const statusColors: Record<string, string> = {
    pending: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
    granted: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
    denied: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
    revoked: 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300',
    expired: 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-300',
};

const getStatusLabel = (status: string) => {
    return t(`ui.gdpr.consent_statuses.${status}`, status);
};

const formatDate = (date: string | null) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('fr-FR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
    });
};
</script>

<template>
    <Head :title="$t('ui.gdpr.my_consents')" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div>
                <h1 class="text-3xl font-bold tracking-tight">{{ $t('ui.gdpr.my_consents') }}</h1>
                <p class="text-muted-foreground">{{ $t('ui.gdpr.consent_management') }}</p>
            </div>

            <!-- Alert if pending consents -->
            <Alert v-if="stats.pending > 0" variant="destructive">
                <AlertTriangle class="h-4 w-4" />
                <AlertTitle>{{ $t('ui.common.action_required') }}</AlertTitle>
                <AlertDescription>
                    {{ $t('ui.gdpr.consent_required_alert') }}
                </AlertDescription>
            </Alert>

            <!-- Stats -->
            <div class="grid gap-4 md:grid-cols-3">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ $t('ui.gdpr.pending_consents') }}</CardTitle>
                        <Clock class="h-4 w-4 text-yellow-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-yellow-600">{{ stats.pending }}</div>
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
                        <CardTitle class="text-sm font-medium">{{ $t('ui.gdpr.total_consents') }}</CardTitle>
                        <Shield class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total }}</div>
                    </CardContent>
                </Card>
            </div>

            <!-- Consent List -->
            <div class="space-y-4">
                <!-- Pending consents first -->
                <Card
                    v-for="consent in consents"
                    :key="consent.id"
                    :class="{ 'border-yellow-500 dark:border-yellow-600': consent.status === 'pending' }"
                >
                    <CardHeader>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <FileCheck class="h-5 w-5 text-primary" />
                                <div>
                                    <CardTitle class="text-lg">{{ consent.title }}</CardTitle>
                                    <CardDescription>
                                        {{ getConsentTypeLabel(consent.consent_type) }}
                                    </CardDescription>
                                </div>
                            </div>
                            <Badge :class="statusColors[consent.status]">
                                <component :is="statusIcons[consent.status]" class="mr-1 h-3 w-3" />
                                {{ getStatusLabel(consent.status) }}
                            </Badge>
                        </div>
                    </CardHeader>
                    <CardContent>
                        <p class="mb-4 text-sm text-muted-foreground">{{ consent.description }}</p>
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-muted-foreground">
                                <span v-if="consent.granted_at">{{ $t('ui.gdpr.consent_granted_at') }} {{ formatDate(consent.granted_at) }}</span>
                                <span v-else-if="consent.expires_at">{{ $t('ui.gdpr.consent_expires') }} {{ formatDate(consent.expires_at) }}</span>
                                <span v-else>{{ $t('ui.gdpr.consent_created') }} {{ formatDate(consent.created_at) }}</span>
                            </div>
                            <Button v-if="consent.status === 'pending'" @click="router.visit(route('patient.consents.show', consent.id))">
                                {{ $t('ui.gdpr.sign_consent') }}
                            </Button>
                            <Button
                                v-else-if="consent.status === 'granted'"
                                variant="outline"
                                @click="router.visit(route('patient.consents.show', consent.id))"
                            >
                                {{ $t('ui.gdpr.view_consent') }}
                            </Button>
                            <Button v-else variant="ghost" @click="router.visit(route('patient.consents.show', consent.id))">{{
                                $t('ui.common.view')
                            }}</Button>
                        </div>
                    </CardContent>
                </Card>

                <!-- Empty state -->
                <Card v-if="consents.length === 0">
                    <CardContent class="py-8 text-center">
                        <Shield class="mx-auto mb-4 h-12 w-12 text-muted-foreground" />
                        <p class="text-muted-foreground">{{ $t('ui.gdpr.no_consents_found') }}</p>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
