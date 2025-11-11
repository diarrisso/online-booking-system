<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import PhoneInput from '@/components/forms/PhoneInput.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { useTranslation } from '@/composables/features/useI18n';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { LoaderCircle, Mail, Smartphone } from 'lucide-vue-next';
import { ref } from 'vue';

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();

const { t } = useTranslation();

// Email/Password Form
const emailForm = useForm({
    email: '',
    password: '',
    remember: false,
});

// Phone Form
const phoneForm = useForm({
    phone_number: '',
    country_code: '+224',
    purpose: 'login' as const,
});

const loginMode = ref<'email' | 'phone'>('email');
const phoneNumber = ref('');
const countryCode = ref('+224');
const fullPhoneNumber = ref('');

const submitEmailLogin = () => {
    emailForm.post(route('login'), {
        onFinish: () => emailForm.reset('password'),
    });
};

const submitPhoneLogin = () => {
    phoneForm.phone_number = phoneNumber.value;
    phoneForm.country_code = countryCode.value;

    phoneForm.post(route('phone.send-code'), {
        preserveScroll: true,
        onSuccess: () => {
            // Redirect to OTP verification page
            router.visit(
                route('phone.verify', {
                    phone: fullPhoneNumber.value,
                    purpose: 'login',
                }),
            );
        },
    });
};

const handlePhoneUpdate = (data: { phoneNumber: string; countryCode: string; fullNumber: string }) => {
    phoneNumber.value = data.phoneNumber;
    countryCode.value = data.countryCode;
    fullPhoneNumber.value = data.fullNumber;
};
</script>

<template>
    <AuthBase :title="t('ui.auth.login_title')" :description="t('ui.auth.login_description')">
        <Head :title="t('ui.auth.login')" />

        <div v-if="status" class="mb-4 text-center text-sm font-medium text-green-600 dark:text-green-400">
            {{ status }}
        </div>

        <Tabs v-model="loginMode" default-value="email" class="w-full">
            <!-- Tabs Selector -->
            <TabsList class="mb-6 grid w-full grid-cols-2">
                <TabsTrigger value="email" class="flex items-center gap-2">
                    <Mail class="h-4 w-4" />
                    {{ t('ui.auth.email') }}
                </TabsTrigger>
                <TabsTrigger value="phone" class="flex items-center gap-2">
                    <Smartphone class="h-4 w-4" />
                    {{ t('ui.auth.phone') }}
                </TabsTrigger>
            </TabsList>

            <!-- Email Login Tab -->
            <TabsContent value="email">
                <form @submit.prevent="submitEmailLogin" class="flex flex-col gap-6">
                    <div class="grid gap-6">
                        <div class="grid gap-2">
                            <Label for="email">{{ t('ui.auth.email_address') }}</Label>
                            <Input
                                id="email"
                                type="email"
                                required
                                autofocus
                                :tabindex="1"
                                autocomplete="email"
                                v-model="emailForm.email"
                                placeholder="email@example.com"
                                class="w-full dark:bg-background dark:text-foreground"
                            />
                            <InputError :message="emailForm.errors.email" />
                        </div>

                        <div class="grid gap-2">
                            <div class="flex items-center justify-between">
                                <Label for="password">{{ t('ui.auth.password') }}</Label>
                                <TextLink v-if="canResetPassword" :href="route('password.request')" class="text-sm" :tabindex="5">
                                    {{ t('ui.auth.forgot_password') }}
                                </TextLink>
                            </div>
                            <Input
                                id="password"
                                type="password"
                                required
                                :tabindex="2"
                                autocomplete="current-password"
                                v-model="emailForm.password"
                                :placeholder="t('ui.auth.password')"
                                class="w-full dark:bg-background dark:text-foreground"
                            />
                            <InputError :message="emailForm.errors.password" />
                        </div>

                        <div class="flex items-center justify-between" :tabindex="3">
                            <Label for="remember" class="flex items-center space-x-3">
                                <Checkbox id="remember" v-model="emailForm.remember" :tabindex="4" />
                                <span>{{ t('ui.auth.remember_me') }}</span>
                            </Label>
                        </div>

                        <Button type="submit" class="mt-4 w-full" :tabindex="4" :disabled="emailForm.processing">
                            <LoaderCircle v-if="emailForm.processing" class="h-4 w-4 animate-spin" />
                            {{ t('ui.auth.log_in') }}
                        </Button>
                    </div>
                </form>
            </TabsContent>

            <!-- Phone Login Tab -->
            <TabsContent value="phone">
                <form @submit.prevent="submitPhoneLogin" class="flex flex-col gap-6">
                    <div class="grid gap-6">
                        <!-- Phone Input Component -->
                        <PhoneInput
                            v-model="phoneNumber"
                            v-model:country-code="countryCode"
                            @update:full-number="fullPhoneNumber = $event"
                            :label="t('ui.auth.phone_number')"
                            :placeholder="'621234567'"
                            :error="phoneForm.errors.phone_number"
                            required
                        />

                        <!-- Info Box -->
                        <div class="rounded-lg bg-blue-50 p-4 text-sm text-blue-900 dark:bg-blue-950/20 dark:text-blue-100">
                            <p class="mb-1 font-medium">{{ t('ui.auth.phone_login_info_title') }}</p>
                            <p class="text-blue-700 dark:text-blue-300">
                                {{ t('ui.auth.phone_login_info_text') }}
                            </p>
                        </div>

                        <Button type="submit" class="mt-4 w-full" :disabled="phoneForm.processing || !phoneNumber">
                            <LoaderCircle v-if="phoneForm.processing" class="mr-2 h-4 w-4 animate-spin" />
                            {{ t('ui.auth.send_verification_code') }}
                        </Button>
                    </div>
                </form>
            </TabsContent>
        </Tabs>

        <!-- Sign Up Link -->
        <div class="mt-6 text-center text-sm text-muted-foreground">
            {{ t('ui.auth.no_account') }}
            <TextLink :href="route('register')" :tabindex="5">{{ t('ui.auth.sign_up') }}</TextLink>
        </div>
    </AuthBase>
</template>
