<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';
import { ref, watch } from 'vue';

const passwordRules = ref({
    min: number,
    mixedCase: false,
    numbers: false,
    symbols: false,
    uncompromised: false,
});

const props = defineProps<{
    appliedRules: {
        min: number;
        mixedCase: boolean;
        numbers: boolean;
        symbols: boolean;
        uncompromised: boolean;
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
    <AuthBase title="Create an account" description="Enter your details below to create your account">
        <Head title="Register" />

        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <ul class="text-sm">
                <li v-if="props.appliedRules.min" :class="passwordRules.min ? 'text-gray-900' : 'text-gray-400'">
                    Be at least {{ props.appliedRules.min }} characters long
                </li>

                <li v-if="props.appliedRules.mixedCase" :class="passwordRules.mixedCase ? 'text-gray-900' : 'text-gray-400'">
                    Include both uppercase and lowercase letters
                </li>

                <li v-if="props.appliedRules.numbers" :class="passwordRules.numbers ? 'text-gray-900' : 'text-gray-400'">
                    Include at least one number
                </li>

                <li v-if="props.appliedRules.symbols" :class="passwordRules.symbols ? 'text-gray-900' : 'text-gray-400'">
                    Include at least one symbol
                </li>

                <li v-if="props.appliedRules.uncompromised" :class="passwordRules.uncompromised ? 'text-gray-900' : 'text-gray-400'">
                    Not be found in any known data breaches
                </li>
            </ul>
            <div class="grid gap-6">
                <div class="grid gap-2">
                    <Label for="name">Name</Label>
                    <Input id="name" type="text" required autofocus :tabindex="1" autocomplete="name" v-model="form.name" placeholder="Full name" />
                    <InputError :message="form.errors.name" />
                </div>

                <div class="grid gap-2">
                    <Label for="email">Email address</Label>
                    <Input id="email" type="email" required :tabindex="2" autocomplete="email" v-model="form.email" placeholder="email@example.com" />
                    <InputError :message="form.errors.email" />
                </div>

                <div class="grid gap-2">
                    <Label for="password">Password</Label>
                    <Input
                        id="password"
                        type="password"
                        required
                        :tabindex="3"
                        autocomplete="new-password"
                        v-model="form.password"
                        placeholder="Password"
                    />
                    <InputError :message="form.errors.password" />
                </div>

                <div class="grid gap-2">
                    <Label for="password_confirmation">Confirm password</Label>
                    <Input
                        id="password_confirmation"
                        type="password"
                        required
                        :tabindex="4"
                        autocomplete="new-password"
                        v-model="form.password_confirmation"
                        placeholder="Confirm password"
                    />
                    <InputError :message="form.errors.password_confirmation" />
                </div>

                <Button type="submit" class="mt-2 w-full" tabindex="5" :disabled="form.processing">
                    <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                    Create account
                </Button>
            </div>

            <div class="text-center text-sm text-muted-foreground">
                Already have an account?
                <TextLink :href="route('login')" class="underline underline-offset-4" :tabindex="6">Log in</TextLink>
            </div>
        </form>
    </AuthBase>
</template>
