<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useTranslation } from '@/composables/features/useI18n';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, LoaderCircle, Smartphone } from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref } from 'vue';

interface Props {
    phoneNumber: string;
    purpose: 'login' | 'register';
    expiresAt?: string;
}

const props = defineProps<Props>();
const { t } = useTranslation();

const form = useForm({
    phone_number: props.phoneNumber,
    code: '',
    purpose: props.purpose,
});

// Timer countdown
const timeRemaining = ref(300); // 5 minutes in seconds
const timerInterval = ref<number | null>(null);

const formattedTime = computed(() => {
    const minutes = Math.floor(timeRemaining.value / 60);
    const seconds = timeRemaining.value % 60;
    return `${minutes}:${seconds.toString().padStart(2, '0')}`;
});

const isExpired = computed(() => timeRemaining.value <= 0);

const canResend = ref(false);
const resendCooldown = ref(60); // 60 seconds between resends
const resendInterval = ref<number | null>(null);

// Start timer
onMounted(() => {
    startTimer();
});

onUnmounted(() => {
    if (timerInterval.value) clearInterval(timerInterval.value);
    if (resendInterval.value) clearInterval(resendInterval.value);
});

const startTimer = () => {
    if (timerInterval.value) clearInterval(timerInterval.value);

    timerInterval.value = window.setInterval(() => {
        if (timeRemaining.value > 0) {
            timeRemaining.value--;
        } else {
            if (timerInterval.value) clearInterval(timerInterval.value);
        }
    }, 1000);
};

const startResendCooldown = () => {
    canResend.value = false;
    resendCooldown.value = 60;

    if (resendInterval.value) clearInterval(resendInterval.value);

    resendInterval.value = window.setInterval(() => {
        if (resendCooldown.value > 0) {
            resendCooldown.value--;
        } else {
            canResend.value = true;
            if (resendInterval.value) clearInterval(resendInterval.value);
        }
    }, 1000);
};

// Auto-verify when 6 digits are entered
const handleCodeInput = (e: Event) => {
    const input = e.target as HTMLInputElement;
    const value = input.value.replace(/\D/g, '').slice(0, 6);
    form.code = value;

    // Auto-submit when 6 digits
    if (value.length === 6 && !form.processing) {
        submit();
    }
};

const submit = () => {
    if (form.code.length !== 6) return;

    form.post(route('phone.verify-code'), {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            if (props.purpose === 'register') {
                // Go to complete registration page
                router.visit(route('phone.complete-registration'));
            }
            // For login, backend will redirect to dashboard
        },
        onError: () => {
            form.code = '';
        },
    });
};

const resendCode = () => {
    if (!canResend.value && resendCooldown.value > 0) return;

    router.post(
        route('phone.send-code'),
        {
            phone_number: props.phoneNumber.replace(props.phoneNumber.match(/^\+\d+/)?.[0] || '', ''),
            country_code: props.phoneNumber.match(/^\+\d+/)?.[0] || '+224',
            purpose: props.purpose,
        },
        {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                timeRemaining.value = 300; // Reset to 5 minutes
                startTimer();
                startResendCooldown();
            },
        },
    );
};

const goBack = () => {
    router.visit(route('login'));
};

// Format phone number for display
const maskedPhone = computed(() => {
    const phone = props.phoneNumber;
    if (phone.length < 8) return phone;
    const start = phone.slice(0, -6);
    const end = phone.slice(-2);
    return `${start}****${end}`;
});
</script>

<template>
    <AuthBase :title="t('ui.auth.verify_phone')" :description="t('ui.auth.otp_sent_to', { phone: maskedPhone })">
        <Head :title="t('ui.auth.verify_phone')" />

        <!-- Back Button -->
        <Button variant="ghost" size="sm" class="-ml-2 mb-4" @click="goBack">
            <ArrowLeft class="mr-2 h-4 w-4" />
            {{ t('ui.common.back') }}
        </Button>

        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <!-- Icon -->
            <div class="flex justify-center">
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-primary/10">
                    <Smartphone class="h-8 w-8 text-primary" />
                </div>
            </div>

            <!-- Timer -->
            <div class="text-center">
                <div class="text-2xl font-bold" :class="isExpired ? 'text-destructive' : 'text-foreground'">
                    {{ formattedTime }}
                </div>
                <p class="mt-1 text-sm text-muted-foreground">
                    {{ isExpired ? t('ui.auth.code_expired') : t('ui.auth.time_remaining') }}
                </p>
            </div>

            <!-- Code Input -->
            <div class="grid gap-2">
                <Label for="code" class="text-center">
                    {{ t('ui.auth.enter_verification_code') }}
                </Label>
                <Input
                    id="code"
                    v-model="form.code"
                    type="text"
                    inputmode="numeric"
                    pattern="[0-9]*"
                    maxlength="6"
                    required
                    autofocus
                    :disabled="form.processing || isExpired"
                    @input="handleCodeInput"
                    placeholder="123456"
                    class="text-center font-mono text-2xl tracking-widest"
                />
                <InputError :message="form.errors.code" />
            </div>

            <!-- Submit Button -->
            <Button type="submit" class="w-full" :disabled="form.processing || form.code.length !== 6 || isExpired">
                <LoaderCircle v-if="form.processing" class="mr-2 h-4 w-4 animate-spin" />
                {{ purpose === 'login' ? t('ui.auth.verify_and_login') : t('ui.auth.verify_and_continue') }}
            </Button>

            <!-- Resend Code -->
            <div class="text-center">
                <p class="mb-2 text-sm text-muted-foreground">
                    {{ t('ui.auth.didnt_receive_code') }}
                </p>
                <Button variant="link" type="button" class="text-sm" :disabled="!canResend && resendCooldown > 0" @click="resendCode">
                    {{ canResend || isExpired ? t('ui.auth.resend_code') : t('ui.auth.resend_in_seconds', { seconds: resendCooldown }) }}
                </Button>
            </div>

            <!-- Help Text -->
            <div class="rounded-lg bg-muted p-4 text-sm text-muted-foreground">
                <p>{{ t('ui.auth.otp_help_text') }}</p>
            </div>
        </form>
    </AuthBase>
</template>
