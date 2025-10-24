<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { useTranslation } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const { t } = useTranslation();

interface Props {
    currentLocale: string;
    availableLocales: Array<{
        code: string;
        name: string;
        flag: string;
    }>;
    availableThemes: Array<{
        value: string;
        label: string;
    }>;
    appSettings: {
        primary_color: string;
        secondary_color: string;
        default_locale: string;
        fallback_locale: string;
        timezone: string;
        app_name: string;
        default_theme: string;
    };
    defaultSettings: {
        primary_color: string;
        secondary_color: string;
        default_locale: string;
        fallback_locale: string;
        timezone: string;
        app_name: string;
        default_theme: string;
    };
}

const props = defineProps<Props>();

const form = useForm({
    primary_color: props.appSettings.primary_color,
    secondary_color: props.appSettings.secondary_color,
    default_locale: props.appSettings.default_locale,
    fallback_locale: props.appSettings.fallback_locale ?? 'en',
    app_name: props.appSettings.app_name,
    timezone: props.appSettings.timezone,
    default_theme: props.appSettings.default_theme ?? 'system',
});

const previewPrimary = ref(props.appSettings.primary_color);
const previewSecondary = ref(props.appSettings.secondary_color);

const submit = () => {
    form.put(route('admin.settings.appearance.update'), {
        preserveScroll: true,
        onSuccess: () => {
            // Reload page to apply new settings
            if (
                form.default_locale !== props.currentLocale ||
                form.primary_color !== props.appSettings.primary_color ||
                form.secondary_color !== props.appSettings.secondary_color
            ) {
                window.location.reload();
            }
        },
    });
};

const resetToDefaults = () => {
    if (confirm(t('ui.settings.confirm_reset') || 'Êtes-vous sûr de vouloir réinitialiser les paramètres ?')) {
        router.post(
            route('admin.settings.appearance.reset'),
            {},
            {
                preserveScroll: true,
                onSuccess: () => {
                    window.location.reload();
                },
            },
        );
    }
};

const commonTimezones = ['UTC', 'Europe/Paris', 'Europe/Berlin', 'Europe/London', 'America/New_York', 'America/Los_Angeles', 'Asia/Tokyo'];

// Convert HSL to hex for color picker
const hslToHex = (hsl: string): string => {
    const [h, s, l] = hsl.match(/\d+\.?\d*/g)?.map(Number) ?? [0, 0, 0];

    const hDecimal = l / 100;
    const a = (s * Math.min(hDecimal, 1 - hDecimal)) / 100;
    const f = (n: number) => {
        const k = (n + h / 30) % 12;
        const color = hDecimal - a * Math.max(Math.min(k - 3, 9 - k, 1), -1);
        return Math.round(255 * color)
            .toString(16)
            .padStart(2, '0');
    };
    return `#${f(0)}${f(8)}${f(4)}`;
};

// Convert hex to HSL for form submission
const hexToHsl = (hex: string): string => {
    const r = parseInt(hex.slice(1, 3), 16) / 255;
    const g = parseInt(hex.slice(3, 5), 16) / 255;
    const b = parseInt(hex.slice(5, 7), 16) / 255;

    const max = Math.max(r, g, b);
    const min = Math.min(r, g, b);
    let h = 0,
        s = 0;
    const l = (max + min) / 2;

    if (max !== min) {
        const d = max - min;
        s = l > 0.5 ? d / (2 - max - min) : d / (max + min);

        switch (max) {
            case r:
                h = ((g - b) / d + (g < b ? 6 : 0)) / 6;
                break;
            case g:
                h = ((b - r) / d + 2) / 6;
                break;
            case b:
                h = ((r - g) / d + 4) / 6;
                break;
        }
    }

    return `${Math.round(h * 360)} ${Math.round(s * 100)}% ${Math.round(l * 100)}%`;
};

const primaryColorHex = computed(() => hslToHex(previewPrimary.value));
const secondaryColorHex = computed(() => hslToHex(previewSecondary.value));

const updatePrimaryColor = (event: Event) => {
    const hex = (event.target as HTMLInputElement).value;
    const hsl = hexToHsl(hex);
    previewPrimary.value = hsl;
    form.primary_color = hsl;
};

const updateSecondaryColor = (event: Event) => {
    const hex = (event.target as HTMLInputElement).value;
    const hsl = hexToHsl(hex);
    previewSecondary.value = hsl;
    form.secondary_color = hsl;
};
</script>

<template>
    <Head :title="t('ui.settings.appearance')" />

    <AppLayout>
        <div class="container mx-auto py-6">
            <div class="mb-6">
                <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.settings.appearance') }}</h1>
                <p class="text-muted-foreground">
                    {{ t('ui.settings.appearance_description') || "Gérer les paramètres de langue, couleurs et apparence de l'application" }}
                </p>
            </div>

            <div class="grid max-w-2xl gap-6">
                <!-- Color Scheme -->
                <Card>
                    <CardHeader>
                        <CardTitle>{{ t('ui.settings.color_scheme') || 'Couleurs du thème' }}</CardTitle>
                        <CardDescription>
                            {{ t('ui.settings.color_scheme_description') || "Personnalisez les couleurs principale et secondaire de l'application" }}
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-4">
                            <!-- Primary Color -->
                            <div class="space-y-2">
                                <Label for="primary_color">{{ t('ui.settings.primary_color') || 'Couleur principale' }}</Label>
                                <div class="flex items-center gap-4">
                                    <input
                                        id="primary_color"
                                        type="color"
                                        :value="primaryColorHex"
                                        @input="updatePrimaryColor"
                                        class="h-10 w-20 cursor-pointer rounded border"
                                    />
                                    <Input :value="form.primary_color" readonly class="flex-1" placeholder="204 70% 57%" />
                                </div>
                                <p v-if="form.errors.primary_color" class="text-sm text-destructive">
                                    {{ form.errors.primary_color }}
                                </p>
                            </div>

                            <!-- Secondary Color -->
                            <div class="space-y-2">
                                <Label for="secondary_color">{{ t('ui.settings.secondary_color') || 'Couleur secondaire' }}</Label>
                                <div class="flex items-center gap-4">
                                    <input
                                        id="secondary_color"
                                        type="color"
                                        :value="secondaryColorHex"
                                        @input="updateSecondaryColor"
                                        class="h-10 w-20 cursor-pointer rounded border"
                                    />
                                    <Input :value="form.secondary_color" readonly class="flex-1" placeholder="0 0% 92.1%" />
                                </div>
                                <p v-if="form.errors.secondary_color" class="text-sm text-destructive">
                                    {{ form.errors.secondary_color }}
                                </p>
                            </div>

                            <!-- Preview -->
                            <div class="space-y-2 rounded-lg border p-4">
                                <p class="text-sm font-medium">{{ t('ui.settings.preview') || 'Aperçu' }}</p>
                                <div class="flex gap-2">
                                    <div class="h-12 w-full rounded" :style="{ backgroundColor: `hsl(${previewPrimary})` }"></div>
                                    <div class="h-12 w-full rounded" :style="{ backgroundColor: `hsl(${previewSecondary})` }"></div>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Application Name -->
                <Card>
                    <CardHeader>
                        <CardTitle>{{ t('ui.settings.app_name') || "Nom de l'application" }}</CardTitle>
                        <CardDescription>
                            {{ t('ui.settings.app_name_description') || "Le nom affiché dans l'application" }}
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
                            {{ t('ui.settings.default_language_description') || "Langue utilisée dans toute l'application" }}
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
                                    <SelectItem v-for="locale in availableLocales" :key="locale.code" :value="locale.code">
                                        {{ locale.flag }} {{ locale.name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <p v-if="form.errors.default_locale" class="text-sm text-destructive">
                                {{ form.errors.default_locale }}
                            </p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Default Theme -->
                <Card>
                    <CardHeader>
                        <CardTitle>{{ t('ui.settings.default_theme') || 'Thème par défaut' }}</CardTitle>
                        <CardDescription>
                            {{ t('ui.settings.default_theme_description') || 'Thème appliqué pour les nouveaux utilisateurs' }}
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-2">
                            <Label for="default_theme">{{ t('ui.settings.theme') || 'Thème' }}</Label>
                            <Select v-model="form.default_theme">
                                <SelectTrigger id="default_theme">
                                    <SelectValue :placeholder="t('ui.settings.select_theme') || 'Sélectionner un thème'" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="theme in availableThemes" :key="theme.value" :value="theme.value">
                                        {{ theme.label }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <p v-if="form.errors.default_theme" class="text-sm text-destructive">
                                {{ form.errors.default_theme }}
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
                                    <SelectItem v-for="tz in commonTimezones" :key="tz" :value="tz">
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

                <!-- Action Buttons -->
                <div class="flex justify-between gap-4">
                    <Button type="button" variant="destructive" @click="resetToDefaults" :disabled="form.processing">
                        {{ t('ui.actions.reset_defaults') || 'Réinitialiser' }}
                    </Button>
                    <div class="flex gap-4">
                        <Button type="button" variant="outline" @click="form.reset()" :disabled="form.processing">
                            {{ t('ui.actions.cancel') || 'Annuler' }}
                        </Button>
                        <Button @click="submit" :disabled="form.processing || !form.isDirty">
                            {{ form.processing ? t('ui.actions.saving') || 'Enregistrement...' : t('ui.actions.save') || 'Enregistrer' }}
                        </Button>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
