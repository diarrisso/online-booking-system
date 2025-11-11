<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useTranslation } from '@/composables/features/useI18n';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { CheckCircle2, LoaderCircle } from 'lucide-vue-next';
import { ref, watch } from 'vue';

interface Props {
    phoneNumber: string;
    appliedRules: {
        min?: number;
        mixedCase?: boolean;
        numbers?: boolean;
        symbols?: boolean;
        uncompromised?: boolean;
    };
}

const props = defineProps<Props>();
const { t } = useTranslation();

const passwordRules = ref({
    min: false,
    mixedCase: false,
    numbers: false,
    symbols: false,
    uncompromised: false,
});

const form = useForm({
    phone_number: props.phoneNumber,
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('phone.complete-registration'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};

watch(
    () => form.password,
    (newPassword) => {
        passwordRules.value.min = newPassword.length >= (props.appliedRules.min || 8);
        passwordRules.value.mixedCase = /[a-z]/.test(newPassword) && /[A-Z]/.test(newPassword);
        passwordRules.value.numbers = /[0-9]/.test(newPassword);
        passwordRules.value.symbols = /[^A-Za-z0-9]/.test(newPassword);
    },
);
</script>

<template>
    <AuthBase :title="t('ui.auth.complete_registration')" :description="t('ui.auth.complete_registration_description')">
        <Head :title="t('ui.auth.complete_registration')" />

        <!-- Success Icon -->
        <div class="mb-4 flex justify-center">
            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-green-100 dark:bg-green-900/20">
                <CheckCircle2 class="h-8 w-8 text-green-600 dark:text-green-400" />
            </div>
        </div>

        <!-- Verified Phone Display -->
        <div class="mb-6 text-center">
            <p class="text-sm text-muted-foreground">
                {{ t('ui.auth.phone_verified') }}
            </p>
            <p class="text-lg font-semibold text-foreground">
                {{ phoneNumber }}
            </p>
        </div>

        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <!-- Password Requirements -->
            <div class="rounded-lg bg-muted p-4">
                <p class="mb-2 text-sm font-medium">{{ t('ui.auth.password_requirements.title') }}</p>
                <ul class="space-y-1 text-sm">
                    <li v-if="props.appliedRules.min" :class="passwordRules.min ? 'text-green-600 dark:text-green-400' : 'text-muted-foreground'">
                        {{ t('ui.auth.password_requirements.min', { min: props.appliedRules.min }) }}
                    </li>

                    <li
                        v-if="props.appliedRules.mixedCase"
                        :class="passwordRules.mixedCase ? 'text-green-600 dark:text-green-400' : 'text-muted-foreground'"
                    >
                        {{ t('ui.auth.password_requirements.mixed_case') }}
                    </li>

                    <li
                        v-if="props.appliedRules.numbers"
                        :class="passwordRules.numbers ? 'text-green-600 dark:text-green-400' : 'text-muted-foreground'"
                    >
                        {{ t('ui.auth.password_requirements.numbers') }}
                    </li>

                    <li
                        v-if="props.appliedRules.symbols"
                        :class="passwordRules.symbols ? 'text-green-600 dark:text-green-400' : 'text-muted-foreground'"
                    >
                        {{ t('ui.auth.password_requirements.symbols') }}
                    </li>
                </ul>
            </div>

            <div class="grid gap-6">
                <!-- Name Field -->
                <div class="grid gap-2">
                    <Label for="name">
                        {{ t('ui.auth.name') }}
                        <span class="text-destructive">*</span>
                    </Label>
                    <Input id="name" type="text" required autofocus autocomplete="name" v-model="form.name" :placeholder="t('ui.auth.full_name')" />
                    <InputError :message="form.errors.name" />
                </div>

                <!-- Email Field (Optional) -->
                <div class="grid gap-2">
                    <Label for="email">
                        {{ t('ui.auth.email_address') }}
                        <span class="text-xs text-muted-foreground">({{ t('ui.common.optional') }})</span>
                    </Label>
                    <Input id="email" type="email" autocomplete="email" v-model="form.email" placeholder="email@example.com" />
                    <InputError :message="form.errors.email" />
                    <p class="text-xs text-muted-foreground">
                        {{ t('ui.auth.email_optional_help') }}
                    </p>
                </div>

                <!-- Password Field -->
                <div class="grid gap-2">
                    <Label for="password">
                        {{ t('ui.auth.password') }}
                        <span class="text-destructive">*</span>
                    </Label>
                    <Input
                        id="password"
                        type="password"
                        required
                        autocomplete="new-password"
                        v-model="form.password"
                        :placeholder="t('ui.auth.password')"
                    />
                    <InputError :message="form.errors.password" />
                </div>

                <!-- Password Confirmation Field -->
                <div class="grid gap-2">
                    <Label for="password_confirmation">
                        {{ t('ui.auth.confirm_password') }}
                        <span class="text-destructive">*</span>
                    </Label>
                    <Input
                        id="password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                        v-model="form.password_confirmation"
                        :placeholder="t('ui.auth.confirm_password')"
                    />
                    <InputError :message="form.errors.password_confirmation" />
                </div>

                <!-- Submit Button -->
                <Button type="submit" class="mt-4 w-full" :disabled="form.processing">
                    <LoaderCircle v-if="form.processing" class="mr-2 h-4 w-4 animate-spin" />
                    {{ t('ui.auth.complete_registration_button') }}
                </Button>
            </div>
        </form>
    </AuthBase>
</template>
