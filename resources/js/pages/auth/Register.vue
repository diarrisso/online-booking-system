<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import PhoneInput from '@/components/forms/PhoneInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { useTranslation } from '@/composables/features/useI18n';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { LoaderCircle, Mail, Smartphone } from 'lucide-vue-next';
import { ref, watch } from 'vue';

const { t } = useTranslation();

const passwordRules = ref({
    min: '',
    mixedCase: false,
    numbers: false,
    symbols: false,
    uncompromised: false,
});

const props = defineProps<{
    appliedRules: {
        type: object;
        required: true;
    };
}>();

// Email Registration Form
const emailForm = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

// Phone Registration Form
const phoneForm = useForm({
    phone_number: '',
    country_code: '+224',
    purpose: 'register' as const,
});

const registerMode = ref<'email' | 'phone'>('email');
const phoneNumber = ref('');
const countryCode = ref('+224');
const fullPhoneNumber = ref('');

const submitEmailRegister = () => {
    emailForm.post(route('register'), {
        onFinish: () => emailForm.reset('password', 'password_confirmation'),
    });
};

const submitPhoneRegister = () => {
    phoneForm.phone_number = phoneNumber.value;
    phoneForm.country_code = countryCode.value;

    phoneForm.post(route('phone.send-code'), {
        preserveScroll: true,
        onSuccess: () => {
            // Redirect to OTP verification page
            router.visit(
                route('phone.verify', {
                    phone: fullPhoneNumber.value,
                    purpose: 'register',
                }),
            );
        },
    });
};

watch(
    () => emailForm.password,
    (newPassword) => {
        passwordRules.value.min = newPassword.length >= (props.appliedRules.min || 8);
        passwordRules.value.mixedCase = /[a-z]/.test(newPassword) && /[A-Z]/.test(newPassword);
        passwordRules.value.numbers = /[0-9]/.test(newPassword);
        passwordRules.value.symbols = /[^A-Za-z0-9]/.test(newPassword);
    },
);
</script>

<template>
    <AuthBase :title="t('ui.auth.register_title')" :description="t('ui.auth.register_description')">
        <Head :title="t('ui.auth.register')" />

        <Tabs v-model="registerMode" default-value="email" class="w-full">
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

            <!-- Email Registration Tab -->
            <TabsContent value="email">
                <form @submit.prevent="submitEmailRegister" class="flex flex-col gap-6">
                    <!-- Password Requirements -->
                    <ul class="text-sm">
                        <li
                            v-if="props.appliedRules.min"
                            :class="passwordRules.min ? 'text-gray-900 dark:text-white' : 'text-gray-700 dark:text-gray-400'"
                        >
                            {{ t('ui.auth.password_requirements.min', { min: props.appliedRules.min }) }}
                        </li>

                        <li
                            v-if="props.appliedRules.mixedCase"
                            :class="passwordRules.mixedCase ? 'text-gray-900 dark:text-white' : 'text-gray-700 dark:text-gray-400'"
                        >
                            {{ t('ui.auth.password_requirements.mixed_case') }}
                        </li>

                        <li
                            v-if="props.appliedRules.numbers"
                            :class="passwordRules.numbers ? 'text-gray-900 dark:text-white' : 'text-gray-700 dark:text-gray-400'"
                        >
                            {{ t('ui.auth.password_requirements.numbers') }}
                        </li>

                        <li
                            v-if="props.appliedRules.symbols"
                            :class="passwordRules.symbols ? 'text-gray-900 dark:text-white' : 'text-gray-700 dark:text-gray-400'"
                        >
                            {{ t('ui.auth.password_requirements.symbols') }}
                        </li>

                        <li
                            v-if="props.appliedRules.uncompromised"
                            :class="passwordRules.uncompromised ? 'text-gray-900 dark:text-white' : 'text-gray-700 dark:text-gray-400'"
                        >
                            {{ t('ui.auth.password_requirements.uncompromised') }}
                        </li>
                    </ul>

                    <div class="grid gap-6">
                        <div class="grid gap-2">
                            <Label for="name">{{ t('ui.auth.name') }}</Label>
                            <Input
                                id="name"
                                type="text"
                                required
                                autofocus
                                :tabindex="1"
                                autocomplete="name"
                                v-model="emailForm.name"
                                :placeholder="t('ui.auth.full_name')"
                            />
                            <InputError :message="emailForm.errors.name" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="email">{{ t('ui.auth.email_address') }}</Label>
                            <Input
                                id="email"
                                type="email"
                                required
                                :tabindex="2"
                                autocomplete="email"
                                v-model="emailForm.email"
                                placeholder="email@example.com"
                            />
                            <InputError :message="emailForm.errors.email" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="password">{{ t('ui.auth.password') }}</Label>
                            <Input
                                id="password"
                                type="password"
                                required
                                :tabindex="3"
                                autocomplete="new-password"
                                v-model="emailForm.password"
                                :placeholder="t('ui.auth.password')"
                            />
                            <InputError :message="emailForm.errors.password" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="password_confirmation">{{ t('ui.auth.confirm_password') }}</Label>
                            <Input
                                id="password_confirmation"
                                type="password"
                                required
                                :tabindex="4"
                                autocomplete="new-password"
                                v-model="emailForm.password_confirmation"
                                :placeholder="t('ui.auth.confirm_password')"
                            />
                            <InputError :message="emailForm.errors.password_confirmation" />
                        </div>

                        <Button type="submit" class="mt-2 w-full" tabindex="5" :disabled="emailForm.processing">
                            <LoaderCircle v-if="emailForm.processing" class="h-4 w-4 animate-spin" />
                            {{ t('ui.auth.create_account') }}
                        </Button>
                    </div>
                </form>
            </TabsContent>

            <!-- Phone Registration Tab -->
            <TabsContent value="phone">
                <form @submit.prevent="submitPhoneRegister" class="flex flex-col gap-6">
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
                            <p class="mb-1 font-medium">{{ t('ui.auth.phone_register_info_title') }}</p>
                            <p class="text-blue-700 dark:text-blue-300">
                                {{ t('ui.auth.phone_register_info_text') }}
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

        <!-- Login Link -->
        <div class="mt-6 text-center text-sm text-muted-foreground">
            {{ t('ui.auth.already_have_account') }}
            <TextLink :href="route('login')" class="underline underline-offset-4" :tabindex="6">{{ t('ui.auth.log_in') }}</TextLink>
        </div>
    </AuthBase>
</template>
