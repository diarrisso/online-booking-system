<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Input } from '@/components/ui/input';
import AdminLayout from '@/layouts/admin/Layout.vue';
import { useTranslation } from '@/composables/features/useI18n';

const { t } = useTranslation();

interface Props {
    currentLocale: string;
    availableLocales: Array<{
        code: string;
        name: string;
        flag: string;
    }>;
    appSettings: {
        default_locale: string;
        fallback_locale: string;
        timezone: string;
        app_name: string;
    };
}

const props = defineProps<Props>();

const form = useForm({
    default_locale: props.appSettings.default_locale,
    app_name: props.appSettings.app_name,
    timezone: props.appSettings.timezone,
});

const submit = () => {
    form.put(route('admin.settings.appearance.update'), {
        preserveScroll: true,
        onSuccess: () => {
            // Optionally reload page to apply new locale
            if (form.default_locale !== props.currentLocale) {
                window.location.reload();
            }
        },
    });
};

const commonTimezones = [
    'UTC',
    'Europe/Paris',
    'Europe/Berlin',
    'Europe/London',
    'America/New_York',
    'America/Los_Angeles',
    'Asia/Tokyo',
];
</script>

<template>
    <Head :title="t('ui.settings.appearance')" />

    <AdminLayout>
        <div class="container mx-auto py-6">
            <div class="mb-6">
                <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.settings.appearance') }}</h1>
                <p class="text-muted-foreground">
                    {{ t('ui.settings.appearance_description') || 'Gérer les paramètres de langue et d\'apparence de l\'application' }}
                </p>
            </div>

            <div class="grid gap-6 max-w-2xl">
                <!-- Application Name -->
                <Card>
                    <CardHeader>
                        <CardTitle>{{ t('ui.settings.app_name') || 'Nom de l\'application' }}</CardTitle>
                        <CardDescription>
                            {{ t('ui.settings.app_name_description') || 'Le nom affiché dans l\'application' }}
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-2">
                            <Label for="app_name">{{ t('ui.settings.app_name') || 'Nom' }}</Label>
                            <Input
                                id="app_name"
                                v-model="form.app_name"
                                type="text"
                                :placeholder="t('ui.settings.app_name_placeholder') || 'Cabinet Médical'"
                            />
                            <p v-if="form.errors.app_name" class="text-sm text-destructive">
                                {{ form.errors.app_name }}
                            </p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Default Language -->
                <Card>
                    <CardHeader>
                        <CardTitle>{{ t('ui.settings.default_language') || 'Langue par défaut' }}</CardTitle>
                        <CardDescription>
                            {{ t('ui.settings.default_language_description') || 'Langue utilisée dans toute l\'application' }}
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-2">
                            <Label for="default_locale">{{ t('ui.settings.language') || 'Langue' }}</Label>
                            <Select v-model="form.default_locale">
                                <SelectTrigger id="default_locale">
                                    <SelectValue :placeholder="t('ui.settings.select_language') || 'Sélectionner une langue'" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem
                                        v-for="locale in availableLocales"
                                        :key="locale.code"
                                        :value="locale.code"
                                    >
                                        {{ locale.flag }} {{ locale.name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <p v-if="form.errors.default_locale" class="text-sm text-destructive">
                                {{ form.errors.default_locale }}
                            </p>
                            <p class="text-sm text-muted-foreground">
                                {{ t('ui.settings.language_reload_notice') || 'La page sera rechargée pour appliquer la nouvelle langue' }}
                            </p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Timezone -->
                <Card>
                    <CardHeader>
                        <CardTitle>{{ t('ui.settings.timezone') || 'Fuseau horaire' }}</CardTitle>
                        <CardDescription>
                            {{ t('ui.settings.timezone_description') || 'Fuseau horaire utilisé pour les dates et heures' }}
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-2">
                            <Label for="timezone">{{ t('ui.settings.timezone') || 'Fuseau horaire' }}</Label>
                            <Select v-model="form.timezone">
                                <SelectTrigger id="timezone">
                                    <SelectValue :placeholder="t('ui.settings.select_timezone') || 'Sélectionner un fuseau horaire'" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem
                                        v-for="tz in commonTimezones"
                                        :key="tz"
                                        :value="tz"
                                    >
                                        {{ tz }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <p v-if="form.errors.timezone" class="text-sm text-destructive">
                                {{ form.errors.timezone }}
                            </p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Save Button -->
                <div class="flex justify-end gap-4">
                    <Button
                        type="button"
                        variant="outline"
                        @click="form.reset()"
                        :disabled="form.processing"
                    >
                        {{ t('ui.actions.cancel') || 'Annuler' }}
                    </Button>
                    <Button
                        @click="submit"
                        :disabled="form.processing || !form.isDirty"
                    >
                        {{ form.processing ? (t('ui.actions.saving') || 'Enregistrement...') : (t('ui.actions.save') || 'Enregistrer') }}
                    </Button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
