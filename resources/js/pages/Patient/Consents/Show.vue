<script setup lang="ts">
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';
import SignaturePad from '@/components/ui/SignaturePad.vue';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { AlertTriangle, ArrowLeft, Check, FileCheck, Info, XCircle } from 'lucide-vue-next';
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

interface Consent {
    id: number;
    consent_type: string;
    title: string;
    description: string;
    full_text: string | null;
    status: string;
    granted_at: string | null;
    expires_at: string | null;
    signature_path: string | null;
    created_at: string;
}

const props = defineProps<{
    consent: Consent;
}>();

const showRevokeModal = ref(false);
const hasReadContent = ref(false);

const signForm = useForm({
    action: 'grant' as 'grant' | 'deny',
    signature: '',
});

const revokeForm = useForm({
    reason: '',
});

const getConsentTypeLabel = (type: string) => {
    return t(`ui.gdpr.consent_types.${type}`, type);
};

const statusColors: Record<string, string> = {
    pending: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
    granted: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
    denied: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
    revoked: 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300',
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
        hour: '2-digit',
        minute: '2-digit',
    });
};

const handleScroll = (e: Event) => {
    const target = e.target as HTMLElement;
    const scrolledToBottom = target.scrollHeight - target.scrollTop <= target.clientHeight + 50;
    if (scrolledToBottom) {
        hasReadContent.value = true;
    }
};

const grantConsent = () => {
    signForm.action = 'grant';
    signForm.post(route('patient.consents.sign', props.consent.id), {
        preserveScroll: true,
    });
};

const denyConsent = () => {
    signForm.action = 'deny';
    signForm.signature = '';
    signForm.post(route('patient.consents.sign', props.consent.id), {
        preserveScroll: true,
    });
};

const revokeConsent = () => {
    revokeForm.post(route('patient.consents.revoke', props.consent.id), {
        preserveScroll: true,
        onSuccess: () => {
            showRevokeModal.value = false;
        },
    });
};
</script>

<template>
    <Head :title="consent.title" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Back button -->
            <div>
                <Button variant="ghost" @click="router.visit(route('patient.consents.index'))">
                    <ArrowLeft class="mr-2 h-4 w-4" />
                    {{ $t('ui.gdpr.back_to_consents') }}
                </Button>
            </div>

            <!-- Header -->
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ consent.title }}</h1>
                    <p class="mt-1 text-muted-foreground">
                        {{ getConsentTypeLabel(consent.consent_type) }}
                    </p>
                </div>
                <Badge :class="statusColors[consent.status]" class="text-sm">
                    {{ getStatusLabel(consent.status) }}
                </Badge>
            </div>

            <!-- Alert for pending -->
            <Alert v-if="consent.status === 'pending'">
                <Info class="h-4 w-4" />
                <AlertDescription>
                    {{ $t('ui.gdpr.read_before_sign') }}
                    <strong>{{ $t('ui.gdpr.required_before_appointment') }}</strong>
                </AlertDescription>
            </Alert>

            <!-- Consent Content -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <FileCheck class="h-5 w-5" />
                        {{ $t('ui.gdpr.consent_content') }}
                    </CardTitle>
                    <CardDescription>{{ consent.description }}</CardDescription>
                </CardHeader>
                <CardContent>
                    <div
                        v-if="consent.full_text"
                        class="prose dark:prose-invert max-h-96 max-w-none overflow-y-auto rounded-lg bg-muted/50 p-4"
                        @scroll="handleScroll"
                    >
                        <div v-html="consent.full_text.replace(/\n/g, '<br>')" />
                    </div>
                    <p v-else class="italic text-muted-foreground">{{ $t('ui.gdpr.no_detailed_text') }}</p>
                </CardContent>

                <!-- Signature Section (only for pending) -->
                <CardFooter v-if="consent.status === 'pending'" class="flex-col items-stretch gap-4 border-t pt-6">
                    <div v-if="!hasReadContent && consent.full_text" class="text-center text-sm text-muted-foreground">
                        <AlertTriangle class="mr-1 inline h-4 w-4" />
                        {{ $t('ui.gdpr.scroll_to_read') }}
                    </div>

                    <div v-else class="space-y-4">
                        <div>
                            <Label class="text-base font-semibold">{{ $t('ui.gdpr.your_signature') }}</Label>
                            <p class="mb-2 text-sm text-muted-foreground">{{ $t('ui.gdpr.draw_signature') }}</p>
                            <SignaturePad v-model="signForm.signature" :width="500" :height="200" />
                            <p v-if="signForm.errors.signature" class="mt-1 text-sm text-red-500">
                                {{ signForm.errors.signature }}
                            </p>
                        </div>

                        <div class="flex justify-end gap-3">
                            <Button variant="outline" @click="denyConsent" :disabled="signForm.processing">
                                <XCircle class="mr-2 h-4 w-4" />
                                {{ $t('ui.gdpr.deny_consent') }}
                            </Button>
                            <Button @click="grantConsent" :disabled="signForm.processing || !signForm.signature">
                                <Check class="mr-2 h-4 w-4" />
                                {{ signForm.processing ? $t('ui.gdpr.signing') : $t('ui.gdpr.sign_and_accept') }}
                            </Button>
                        </div>
                    </div>
                </CardFooter>

                <!-- Info for signed consents -->
                <CardFooter v-else-if="consent.status === 'granted'" class="flex-col items-stretch gap-4 border-t pt-6">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-muted-foreground">
                            <Check class="mr-1 inline h-4 w-4 text-green-500" />
                            {{ $t('ui.gdpr.consent_granted_at') }} {{ formatDate(consent.granted_at) }}
                        </div>
                        <Button variant="destructive" size="sm" @click="showRevokeModal = true">{{ $t('ui.gdpr.revoke_consent') }}</Button>
                    </div>
                </CardFooter>
            </Card>
        </div>

        <!-- Revoke Modal -->
        <Dialog v-model:open="showRevokeModal">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ $t('ui.gdpr.revoke_consent') }}</DialogTitle>
                    <DialogDescription>
                        {{ $t('ui.gdpr.revoke_warning') }}
                    </DialogDescription>
                </DialogHeader>
                <form @submit.prevent="revokeConsent" class="space-y-4">
                    <div class="space-y-2">
                        <Label for="reason">{{ $t('ui.gdpr.revoke_reason') }}</Label>
                        <Textarea v-model="revokeForm.reason" rows="3" :placeholder="$t('ui.gdpr.revoke_reason')" />
                    </div>
                    <DialogFooter>
                        <Button type="button" variant="outline" @click="showRevokeModal = false">{{ $t('ui.common.cancel') }}</Button>
                        <Button type="submit" variant="destructive" :disabled="revokeForm.processing">
                            {{ revokeForm.processing ? $t('ui.gdpr.revoking') : $t('ui.gdpr.confirm_revoke') }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
