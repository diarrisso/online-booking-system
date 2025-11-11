<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import axios from 'axios';
import { onMounted, ref } from 'vue';

import HeadingSmall from '@/components/HeadingSmall.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useTranslation } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { type BreadcrumbItem } from '@/types';
import { Copy, Key, RefreshCw, Shield, ShieldCheck } from 'lucide-vue-next';

// ✨ Wayfinder imports
import {
    confirm as twoFactorConfirm,
    disable as twoFactorDisable,
    enable as twoFactorEnable,
    qrCode as twoFactorQrCode,
    recoveryCodes as twoFactorRecoveryCodes,
    regenerate as twoFactorRegenerate,
} from '@/actions/App/Http/Controllers/Api/Settings/TwoFactorController';

interface Props {
    twoFactorEnabled: boolean;
    twoFactorConfirmed: boolean;
}

const props = defineProps<Props>();

const { t } = useTranslation();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: t('ui.two_factor.title'),
        href: '/settings/two-factor',
    },
];

const qrCode = ref<string | null>(null);
const recoveryCodes = ref<string[]>([]);
const showingQrCode = ref(false);
const showingRecoveryCodes = ref(false);

const confirmForm = useForm({
    code: '',
});

const disableForm = useForm({
    password: '',
});

const enable = () => {
    router.post(
        twoFactorEnable.url(),
        {},
        {
            // ✨ Wayfinder
            preserveScroll: true,
            onSuccess: () => {
                loadQrCode();
                showingQrCode.value = true;
            },
        },
    );
};

const loadQrCode = async () => {
    const response = await axios.get(twoFactorQrCode.url()); // ✨ Wayfinder
    qrCode.value = response.data.svg;
};

const loadRecoveryCodes = async () => {
    const response = await axios.get(twoFactorRecoveryCodes.url()); // ✨ Wayfinder
    recoveryCodes.value = response.data.codes;
    showingRecoveryCodes.value = true;
};

const confirmTwoFactor = () => {
    confirmForm.post(twoFactorConfirm.url(), {
        // ✨ Wayfinder
        preserveScroll: true,
        onSuccess: () => {
            loadRecoveryCodes();
            showingQrCode.value = false;
            confirmForm.reset();
        },
    });
};

const regenerateRecoveryCodes = () => {
    router.post(
        twoFactorRegenerate.url(),
        {},
        {
            // ✨ Wayfinder
            preserveScroll: true,
            onSuccess: () => {
                loadRecoveryCodes();
            },
        },
    );
};

const disableTwoFactor = () => {
    disableForm.delete(twoFactorDisable.url(), {
        // ✨ Wayfinder
        preserveScroll: true,
        onSuccess: () => {
            showingQrCode.value = false;
            showingRecoveryCodes.value = false;
            disableForm.reset();
        },
    });
};

const copyRecoveryCodes = () => {
    navigator.clipboard.writeText(recoveryCodes.value.join('\n'));
};

onMounted(() => {
    if (props.twoFactorEnabled && !props.twoFactorConfirmed) {
        loadQrCode();
        showingQrCode.value = true;
    }
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head :title="t('ui.two_factor.title')" />

        <SettingsLayout>
            <div class="flex flex-col space-y-6">
                <HeadingSmall :title="t('ui.two_factor.title')" :description="t('ui.two_factor.description')" />

                <!-- Not Enabled -->
                <div v-if="!twoFactorEnabled">
                    <Card>
                        <CardHeader>
                            <div class="flex items-center gap-3">
                                <Shield class="h-8 w-8 text-muted-foreground" />
                                <div>
                                    <CardTitle>{{ t('ui.two_factor.enable_title') }}</CardTitle>
                                    <CardDescription>
                                        {{ t('ui.two_factor.enable_description') }}
                                    </CardDescription>
                                </div>
                            </div>
                        </CardHeader>
                        <CardContent>
                            <p class="mb-4 text-sm text-muted-foreground">
                                {{ t('ui.two_factor.enable_info') }}
                            </p>
                            <Button @click="enable">
                                <Shield class="mr-2 h-4 w-4" />
                                {{ t('ui.two_factor.enable') }}
                            </Button>
                        </CardContent>
                    </Card>
                </div>

                <!-- Enabled but not confirmed -->
                <div v-if="twoFactorEnabled && !twoFactorConfirmed">
                    <Card>
                        <CardHeader>
                            <div class="flex items-center gap-3">
                                <Key class="h-8 w-8 text-orange-500" />
                                <div>
                                    <CardTitle>{{ t('ui.two_factor.finish_enabling_title') }}</CardTitle>
                                    <CardDescription>
                                        {{ t('ui.two_factor.finish_enabling_description') }}
                                    </CardDescription>
                                </div>
                            </div>
                        </CardHeader>
                        <CardContent class="space-y-6">
                            <!-- QR Code -->
                            <div v-if="showingQrCode && qrCode">
                                <p class="mb-4 text-sm text-muted-foreground">
                                    {{ t('ui.two_factor.scan_qr_description') }}
                                </p>
                                <div
                                    class="flex justify-center rounded-lg border bg-white p-4 dark:border-gray-700 dark:bg-gray-800"
                                    v-html="qrCode"
                                ></div>
                            </div>

                            <!-- Confirm Code -->
                            <form @submit.prevent="confirmTwoFactor" class="space-y-4">
                                <div class="grid gap-2">
                                    <Label for="code">{{ t('ui.two_factor.enter_code_from_app') }}</Label>
                                    <Input
                                        id="code"
                                        v-model="confirmForm.code"
                                        type="text"
                                        inputmode="numeric"
                                        autofocus
                                        autocomplete="one-time-code"
                                        placeholder="000000"
                                        maxlength="6"
                                    />
                                    <InputError :message="confirmForm.errors.code" />
                                </div>
                                <Button type="submit" :disabled="confirmForm.processing">
                                    {{ t('ui.two_factor.confirm_and_enable') }}
                                </Button>
                            </form>
                        </CardContent>
                    </Card>
                </div>

                <!-- Enabled and confirmed -->
                <div v-if="twoFactorEnabled && twoFactorConfirmed">
                    <Card>
                        <CardHeader>
                            <div class="flex items-center gap-3">
                                <ShieldCheck class="h-8 w-8 text-green-500" />
                                <div>
                                    <CardTitle>{{ t('ui.two_factor.enabled_title') }}</CardTitle>
                                    <CardDescription>
                                        {{ t('ui.two_factor.enabled_description') }}
                                    </CardDescription>
                                </div>
                            </div>
                        </CardHeader>
                        <CardContent class="space-y-6">
                            <div
                                class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800 dark:border-green-800 dark:bg-green-900/20 dark:text-green-400"
                            >
                                {{ t('ui.two_factor.enabled_notice') }}
                            </div>

                            <!-- Recovery Codes -->
                            <div>
                                <div class="mb-4 flex items-center justify-between">
                                    <div>
                                        <h3 class="text-lg font-semibold">{{ t('ui.two_factor.recovery_codes') }}</h3>
                                        <p class="text-sm text-muted-foreground">
                                            {{ t('ui.two_factor.recovery_codes_store') }}
                                        </p>
                                    </div>
                                    <Button variant="outline" size="sm" @click="loadRecoveryCodes">
                                        <Key class="mr-2 h-4 w-4" />
                                        {{ showingRecoveryCodes ? t('ui.two_factor.hide_codes') : t('ui.two_factor.show_codes') }}
                                    </Button>
                                </div>

                                <div v-if="showingRecoveryCodes && recoveryCodes.length > 0" class="space-y-4">
                                    <div class="space-y-2 rounded-lg bg-muted p-4 font-mono text-sm">
                                        <div v-for="(code, index) in recoveryCodes" :key="index">
                                            {{ code }}
                                        </div>
                                    </div>
                                    <div class="flex gap-3">
                                        <Button variant="outline" size="sm" @click="copyRecoveryCodes">
                                            <Copy class="mr-2 h-4 w-4" />
                                            {{ t('ui.two_factor.copy_codes') }}
                                        </Button>
                                        <Button variant="outline" size="sm" @click="regenerateRecoveryCodes">
                                            <RefreshCw class="mr-2 h-4 w-4" />
                                            {{ t('ui.two_factor.regenerate_codes') }}
                                        </Button>
                                    </div>
                                </div>
                            </div>

                            <!-- Disable 2FA -->
                            <div class="border-t pt-6">
                                <h3 class="mb-2 text-lg font-semibold">{{ t('ui.two_factor.disable_title') }}</h3>
                                <p class="mb-4 text-sm text-muted-foreground">
                                    {{ t('ui.two_factor.disable_description') }}
                                </p>
                                <form @submit.prevent="disableTwoFactor" class="space-y-4">
                                    <div class="grid gap-2">
                                        <Label for="password">{{ t('ui.two_factor.confirm_your_password') }}</Label>
                                        <Input
                                            id="password"
                                            v-model="disableForm.password"
                                            type="password"
                                            autocomplete="current-password"
                                            :placeholder="t('ui.two_factor.your_password')"
                                        />
                                        <InputError :message="disableForm.errors.password" />
                                    </div>
                                    <Button type="submit" variant="destructive" :disabled="disableForm.processing">
                                        {{ t('ui.two_factor.disable') }}
                                    </Button>
                                </form>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </SettingsLayout>
    </AppLayout>
</template>
