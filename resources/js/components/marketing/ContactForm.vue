<script setup lang="ts">
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { useTranslation } from '@/composables/features/useI18n';

const { t } = useTranslation();

const form = useForm({
    name: '',
    email: '',
    phone: '',
    company: '',
    subject: 'sales',
    message: '',
});

const submitForm = () => {
    form.post('/contact', {
        onSuccess: () => {
            form.reset();
        },
    });
};
</script>

<template>
    <form @submit.prevent="submitForm" class="space-y-6">
        <div class="grid gap-6 sm:grid-cols-2">
            <div class="space-y-2">
                <Label for="name" class="text-foreground dark:text-foreground">
                    {{ t('ui.marketing.contact.form.name') }}
                    <span class="text-destructive dark:text-destructive">*</span>
                </Label>
                <Input
                    id="name"
                    v-model="form.name"
                    type="text"
                    required
                    :placeholder="t('ui.marketing.contact.form.name_placeholder')"
                    :class="{ 'border-destructive': form.errors.name }"
                    class="bg-background dark:bg-background"
                />
                <p v-if="form.errors.name" class="text-sm text-destructive dark:text-destructive">
                    {{ form.errors.name }}
                </p>
            </div>

            <div class="space-y-2">
                <Label for="email" class="text-foreground dark:text-foreground">
                    {{ t('ui.marketing.contact.form.email') }}
                    <span class="text-destructive dark:text-destructive">*</span>
                </Label>
                <Input
                    id="email"
                    v-model="form.email"
                    type="email"
                    required
                    :placeholder="t('ui.marketing.contact.form.email_placeholder')"
                    :class="{ 'border-destructive': form.errors.email }"
                    class="bg-background dark:bg-background"
                />
                <p v-if="form.errors.email" class="text-sm text-destructive dark:text-destructive">
                    {{ form.errors.email }}
                </p>
            </div>
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div class="space-y-2">
                <Label for="phone" class="text-foreground dark:text-foreground">
                    {{ t('ui.marketing.contact.form.phone') }}
                </Label>
                <Input
                    id="phone"
                    v-model="form.phone"
                    type="tel"
                    :placeholder="t('ui.marketing.contact.form.phone_placeholder')"
                    class="bg-background dark:bg-background"
                />
            </div>

            <div class="space-y-2">
                <Label for="company" class="text-foreground dark:text-foreground">
                    {{ t('ui.marketing.contact.form.company') }}
                </Label>
                <Input
                    id="company"
                    v-model="form.company"
                    type="text"
                    :placeholder="t('ui.marketing.contact.form.company_placeholder')"
                    class="bg-background dark:bg-background"
                />
            </div>
        </div>

        <div class="space-y-2">
            <Label for="subject" class="text-foreground dark:text-foreground">
                {{ t('ui.marketing.contact.form.subject') }}
                <span class="text-destructive dark:text-destructive">*</span>
            </Label>
            <Select v-model="form.subject" required>
                <SelectTrigger class="bg-background dark:bg-background">
                    <SelectValue :placeholder="t('ui.marketing.contact.form.subject_placeholder')" />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem value="sales">{{ t('ui.marketing.contact.form.subject_sales') }}</SelectItem>
                    <SelectItem value="support">{{ t('ui.marketing.contact.form.subject_support') }}</SelectItem>
                    <SelectItem value="partnership">{{ t('ui.marketing.contact.form.subject_partnership') }}</SelectItem>
                    <SelectItem value="other">{{ t('ui.marketing.contact.form.subject_other') }}</SelectItem>
                </SelectContent>
            </Select>
        </div>

        <div class="space-y-2">
            <Label for="message" class="text-foreground dark:text-foreground">
                {{ t('ui.marketing.contact.form.message') }}
                <span class="text-destructive dark:text-destructive">*</span>
            </Label>
            <Textarea
                id="message"
                v-model="form.message"
                required
                rows="6"
                :placeholder="t('ui.marketing.contact.form.message_placeholder')"
                :class="{ 'border-destructive': form.errors.message }"
                class="bg-background dark:bg-background resize-none"
            />
            <p v-if="form.errors.message" class="text-sm text-destructive dark:text-destructive">
                {{ form.errors.message }}
            </p>
        </div>

        <Button
            type="submit"
            size="lg"
            :disabled="form.processing"
            class="w-full sm:w-auto"
        >
            {{ form.processing ? t('ui.marketing.contact.form.sending') : t('ui.marketing.contact.form.send') }}
        </Button>
    </form>
</template>
