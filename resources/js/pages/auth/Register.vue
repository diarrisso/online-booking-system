<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useTranslation } from '@/composables/features/useI18n';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';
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

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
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
    <AuthBase :title="t('ui.auth.register_title')" :description="t('ui.auth.register_description')">
        <Head :title="t('ui.auth.register')" />

        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <ul class="text-sm">
                <li v-if="props.appliedRules.min" :class="passwordRules.min ? 'text-gray-900 dark:text-white' : 'text-gray-700 dark:text-gray-400'">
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
                        v-model="form.name"
                        :placeholder="t('ui.auth.full_name')"
                    />
                    <InputError :message="form.errors.name" />
                </div>

                <div class="grid gap-2">
                    <Label for="email">{{ t('ui.auth.email_address') }}</Label>
                    <Input id="email" type="email" required :tabindex="2" autocomplete="email" v-model="form.email" placeholder="email@example.com" />
                    <InputError :message="form.errors.email" />
                </div>

                <div class="grid gap-2">
                    <Label for="password">{{ t('ui.auth.password') }}</Label>
                    <Input
                        id="password"
                        type="password"
                        required
                        :tabindex="3"
                        autocomplete="new-password"
                        v-model="form.password"
                        :placeholder="t('ui.auth.password')"
                    />
                    <InputError :message="form.errors.password" />
                </div>

                <div class="grid gap-2">
                    <Label for="password_confirmation">{{ t('ui.auth.confirm_password') }}</Label>
                    <Input
                        id="password_confirmation"
                        type="password"
                        required
                        :tabindex="4"
                        autocomplete="new-password"
                        v-model="form.password_confirmation"
                        :placeholder="t('ui.auth.confirm_password')"
                    />
                    <InputError :message="form.errors.password_confirmation" />
                </div>

                <Button type="submit" class="mt-2 w-full" tabindex="5" :disabled="form.processing">
                    <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                    {{ t('ui.auth.create_account') }}
                </Button>
            </div>

            <div class="text-center text-sm text-muted-foreground">
                {{ t('ui.auth.already_have_account') }}
                <TextLink :href="route('login')" class="underline underline-offset-4" :tabindex="6">{{ t('ui.auth.log_in') }}</TextLink>
            </div>
        </form>
    </AuthBase>
</template>
