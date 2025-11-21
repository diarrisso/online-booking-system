<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { QrCode } from 'lucide-vue-next';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const form = useForm({
    note: '',
});

const generateForm = () => {
    form.post(route('admin.intake-forms.store'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <AppLayout>
        <Head :title="t('ui.intake_forms.create.title')" />

        <div class="space-y-6">
            <!-- Header -->
            <div>
                <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.intake_forms.create.title') }}</h1>
                <p class="mt-2 text-muted-foreground">{{ t('ui.intake_forms.create.subtitle') }}</p>
            </div>

            <!-- Main Card -->
            <Card class="max-w-2xl">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <QrCode class="h-5 w-5" />
                        {{ t('ui.intake_forms.create.generate_title') }}
                    </CardTitle>
                    <CardDescription>{{ t('ui.intake_forms.create.generate_description') }}</CardDescription>
                </CardHeader>

                <CardContent class="space-y-6">
                    <!-- Optional Note -->
                    <div class="space-y-2">
                        <Label for="note">{{ t('ui.intake_forms.create.note_label') }}</Label>
                        <Textarea
                            id="note"
                            v-model="form.note"
                            :placeholder="t('ui.intake_forms.create.note_placeholder')"
                            rows="3"
                            :disabled="form.processing"
                        />
                        <p class="text-sm text-muted-foreground">{{ t('ui.intake_forms.create.note_info') }}</p>
                    </div>

                    <!-- Information Box -->
                    <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-900/20">
                        <h4 class="mb-2 font-semibold text-blue-900 dark:text-blue-100">{{ t('ui.intake_forms.create.how_it_works') }}</h4>
                        <ul class="space-y-1 text-sm text-blue-800 dark:text-blue-200">
                            <li>{{ t('ui.intake_forms.create.steps.qr_generated') }}</li>
                            <li>{{ t('ui.intake_forms.create.steps.patient_scans') }}</li>
                            <li>{{ t('ui.intake_forms.create.steps.fills_form') }}</li>
                            <li>{{ t('ui.intake_forms.create.steps.notification') }}</li>
                            <li>
                                {{ t('ui.intake_forms.create.steps.validity') }} <strong>7 {{ t('ui.intake_forms.create.steps.days') }}</strong>
                            </li>
                        </ul>
                    </div>

                    <!-- Errors -->
                    <div v-if="form.hasErrors" class="rounded-lg border border-red-200 bg-red-50 p-4 dark:border-red-800 dark:bg-red-900/20">
                        <p class="text-sm text-red-800 dark:text-red-200">
                            {{ Object.values(form.errors)[0] }}
                        </p>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3">
                        <Button @click="generateForm" :disabled="form.processing" class="flex-1">
                            <QrCode class="mr-2 h-4 w-4" />
                            {{ form.processing ? t('ui.intake_forms.create.generating') : t('ui.intake_forms.create.generate_button') }}
                        </Button>

                        <Button variant="outline" @click="$inertia.visit(route('admin.intake-forms.index'))" :disabled="form.processing">
                            {{ t('ui.intake_forms.create.cancel') }}
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Examples & Tips -->
            <Card class="max-w-2xl">
                <CardHeader>
                    <CardTitle class="text-lg">{{ t('ui.intake_forms.tips.title') }}</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4 text-sm">
                    <div>
                        <h4 class="mb-1 font-semibold">{{ t('ui.intake_forms.tips.waiting_room.title') }}</h4>
                        <p class="text-muted-foreground">
                            {{ t('ui.intake_forms.tips.waiting_room.description') }}
                        </p>
                    </div>
                    <div>
                        <h4 class="mb-1 font-semibold">{{ t('ui.intake_forms.tips.remote.title') }}</h4>
                        <p class="text-muted-foreground">
                            {{ t('ui.intake_forms.tips.remote.description') }}
                        </p>
                    </div>
                    <div>
                        <h4 class="mb-1 font-semibold">{{ t('ui.intake_forms.tips.permanent.title') }}</h4>
                        <p class="text-muted-foreground">
                            {{ t('ui.intake_forms.tips.permanent.description') }}
                        </p>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
