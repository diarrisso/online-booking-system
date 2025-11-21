<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Check, Copy, Printer, QrCode as QrCodeIcon } from 'lucide-vue-next';
import QrcodeVue from 'qrcode.vue';
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

interface Props {
    form: {
        id: number;
        access_token: string;
        token_expires_at: string;
        created_at: string;
    };
    publicUrl: string;
}

const props = defineProps<Props>();

const copied = ref(false);

const copyToClipboard = async () => {
    try {
        await navigator.clipboard.writeText(props.publicUrl);
        copied.value = true;
        setTimeout(() => {
            copied.value = false;
        }, 2000);
    } catch (error) {
        console.error('Failed to copy:', error);
    }
};

const printQrCode = () => {
    window.print();
};

const expiresIn = () => {
    const now = new Date();
    const expires = new Date(props.form.token_expires_at);
    const diff = expires.getTime() - now.getTime();
    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
    const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    return `${days}j ${hours}h`;
};
</script>

<template>
    <AppLayout>
        <Head :title="t('ui.intake_forms.qr_code.title')" />

        <div class="mx-auto max-w-4xl space-y-6 print:max-w-full">
            <!-- Header -->
            <div class="flex items-center justify-between print:hidden">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.intake_forms.qr_code.title') }}</h1>
                    <p class="mt-1 text-muted-foreground">{{ t('ui.intake_forms.qr_code.subtitle') }}</p>
                </div>
                <div class="flex gap-2">
                    <Button @click="printQrCode" variant="outline">
                        <Printer class="mr-2 h-4 w-4" />
                        {{ t('ui.intake_forms.qr_code.print') }}
                    </Button>
                </div>
            </div>

            <!-- QR Code Card -->
            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <div>
                            <CardTitle>{{ t('ui.intake_forms.qr_code.access_code') }}</CardTitle>
                            <CardDescription
                                >{{ t('ui.intake_forms.qr_code.form_number', { id: form.id }) }} -
                                {{ t('ui.intake_forms.qr_code.expires_in', { time: expiresIn() }) }}</CardDescription
                            >
                        </div>
                        <Badge variant="outline" class="print:hidden">
                            <QrCodeIcon class="mr-1 h-3 w-3" />
                            {{ t('ui.intake_forms.qr_code.active') }}
                        </Badge>
                    </div>
                </CardHeader>
                <CardContent class="space-y-6">
                    <!-- QR Code Display -->
                    <div class="flex justify-center rounded-lg bg-white py-8 dark:bg-gray-800">
                        <QrcodeVue :value="publicUrl" :size="300" level="H" />
                    </div>

                    <!-- URL Section -->
                    <div class="space-y-2">
                        <label class="text-sm font-medium">{{ t('ui.intake_forms.qr_code.link_label') }}</label>
                        <div class="flex gap-2">
                            <div class="flex-1 break-all rounded-md bg-muted p-3 font-mono text-sm">
                                {{ publicUrl }}
                            </div>
                            <Button @click="copyToClipboard" variant="outline" size="icon" class="print:hidden">
                                <Check v-if="copied" class="h-4 w-4 text-green-600" />
                                <Copy v-else class="h-4 w-4" />
                            </Button>
                        </div>
                        <p v-if="copied" class="text-sm text-green-600 print:hidden">{{ t('ui.intake_forms.qr_code.copied') }}</p>
                    </div>

                    <!-- Instructions -->
                    <div class="space-y-3 text-sm text-muted-foreground">
                        <p class="font-medium text-foreground">{{ t('ui.intake_forms.qr_code.instructions') }}</p>
                        <ol class="list-inside list-decimal space-y-2">
                            <li>{{ t('ui.intake_forms.qr_code.instruction_steps.display') }}</li>
                            <li>{{ t('ui.intake_forms.qr_code.instruction_steps.scan') }}</li>
                            <li>{{ t('ui.intake_forms.qr_code.instruction_steps.redirect') }}</li>
                            <li>{{ t('ui.intake_forms.qr_code.instruction_steps.expires') }}</li>
                        </ol>
                    </div>

                    <!-- Expiration Info -->
                    <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 dark:border-amber-800 dark:bg-amber-950">
                        <div class="flex items-start gap-3">
                            <QrCodeIcon class="mt-0.5 h-5 w-5 text-amber-600 dark:text-amber-400" />
                            <div class="flex-1 space-y-1">
                                <p class="font-medium text-amber-900 dark:text-amber-100">{{ t('ui.intake_forms.qr_code.temporary') }}</p>
                                <p class="text-sm text-amber-700 dark:text-amber-300">
                                    {{
                                        t('ui.intake_forms.qr_code.expiration_message', {
                                            date: new Date(form.token_expires_at).toLocaleDateString('fr-FR', {
                                                day: 'numeric',
                                                month: 'long',
                                                year: 'numeric',
                                                hour: '2-digit',
                                                minute: '2-digit',
                                            }),
                                        })
                                    }}
                                </p>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>

<style scoped>
@media print {
    .print\:hidden {
        display: none !important;
    }

    .print\:max-w-full {
        max-width: 100% !important;
    }
}
</style>
