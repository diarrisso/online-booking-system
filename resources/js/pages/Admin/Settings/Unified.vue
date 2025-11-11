<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Switch } from '@/components/ui/switch';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Bell, Brain, Building, Calendar, Clock, ExternalLink, Globe, Mail, Package2, Palette, Phone, Save, Settings } from 'lucide-vue-next';
import { ref } from 'vue';

interface Props {
    settings: {
        // General
        clinic_name?: string;
        clinic_address?: string;
        clinic_phone?: string;
        clinic_email?: string;
        clinic_website?: string;
        opening_hours?: string;
        appointment_duration?: number;
        booking_advance_days?: number;
        cancel_hours_before?: number;
        reminder_hours_before?: number;
        email_notifications?: boolean;
        sms_notifications?: boolean;

        // Application
        facility_type: 'clinic' | 'private_practice';
        facility_name: string;
        country_code: string;
        currency: string;
        timezone: string;
        language: string;
        enabled_languages: string[];
        default_vat_rate: number;
        enable_hospitalizations: boolean;
        enable_operating_rooms: boolean;
        enable_delivery_rooms: boolean;
        enable_emergency_rooms: boolean;
        enable_german_insurance: boolean;
        enable_inventory: boolean;
        auto_invoice_generation: boolean;

        // Appearance
        primary_color: string;
        secondary_color: string;
        default_locale: string;
        fallback_locale: string;
        app_name: string;
        default_theme: string;

        // AI
        ai_enabled?: boolean;
        ai_provider?: string;
        ai_api_key?: string;
        ai_model?: string;
        ollama_url?: string;
    };
    countries: Array<{ code: string; name: string; currency: string; vat: number }>;
    currencies: Array<{ code: string; name: string; symbol: string }>;
    timezones: Array<{ value: string; label: string }>;
    languages: Array<{ code: string; name: string }>;
    availableLocales: Array<{ code: string; name: string; flag: string }>;
    externalPartners?: Array<{
        id: number;
        name: string;
        type: string;
        email: string;
        phone: string;
        is_active: boolean;
    }>;
}

const props = defineProps<Props>();

const activeTab = ref('general');

const form = useForm({
    // General
    clinic_name: props.settings.clinic_name || '',
    clinic_address: props.settings.clinic_address || '',
    clinic_phone: props.settings.clinic_phone || '',
    clinic_email: props.settings.clinic_email || '',
    clinic_website: props.settings.clinic_website || '',
    opening_hours: props.settings.opening_hours || '',
    appointment_duration: props.settings.appointment_duration || 30,
    booking_advance_days: props.settings.booking_advance_days || 30,
    cancel_hours_before: props.settings.cancel_hours_before || 24,
    reminder_hours_before: props.settings.reminder_hours_before || 24,
    email_notifications: props.settings.email_notifications ?? true,
    sms_notifications: props.settings.sms_notifications ?? false,

    // Application
    facility_type: props.settings.facility_type,
    facility_name: props.settings.facility_name,
    country_code: props.settings.country_code,
    currency: props.settings.currency,
    timezone: props.settings.timezone,
    language: props.settings.language,
    enabled_languages: props.settings.enabled_languages || [],
    default_vat_rate: props.settings.default_vat_rate,
    enable_hospitalizations: props.settings.enable_hospitalizations,
    enable_operating_rooms: props.settings.enable_operating_rooms,
    enable_delivery_rooms: props.settings.enable_delivery_rooms,
    enable_emergency_rooms: props.settings.enable_emergency_rooms,
    enable_german_insurance: props.settings.enable_german_insurance,
    enable_inventory: props.settings.enable_inventory,
    auto_invoice_generation: props.settings.auto_invoice_generation,

    // Appearance
    primary_color: props.settings.primary_color,
    secondary_color: props.settings.secondary_color,
    default_locale: props.settings.default_locale,
    fallback_locale: props.settings.fallback_locale,
    app_name: props.settings.app_name,
    default_theme: props.settings.default_theme || 'system',

    // AI
    ai_enabled: props.settings.ai_enabled ?? false,
    ai_provider: props.settings.ai_provider ?? 'ollama',
    ai_api_key: props.settings.ai_api_key ?? '',
    ai_model: props.settings.ai_model ?? 'llama3:70b',
    ollama_url: props.settings.ollama_url ?? 'http://localhost:11434',
});

const submit = () => {
    form.put(route('admin.settings.update'), {
        preserveScroll: true,
        onSuccess: () => {
            if (form.default_locale !== props.settings.default_locale || form.primary_color !== props.settings.primary_color) {
                window.location.reload();
            }
        },
    });
};
</script>

<template>
    <Head title="Paramètres de l'Application" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Paramètres de l'Application</h1>
                    <p class="text-muted-foreground">Configuration complète du système</p>
                </div>
            </div>

            <form @submit.prevent="submit">
                <Tabs v-model="activeTab" class="space-y-6">
                    <TabsList class="grid w-full grid-cols-5">
                        <TabsTrigger value="general">
                            <Building class="mr-2 h-4 w-4" />
                            Général
                        </TabsTrigger>
                        <TabsTrigger value="application">
                            <Settings class="mr-2 h-4 w-4" />
                            Application
                        </TabsTrigger>
                        <TabsTrigger value="appearance">
                            <Palette class="mr-2 h-4 w-4" />
                            Apparence
                        </TabsTrigger>
                        <TabsTrigger value="ai">
                            <Brain class="mr-2 h-4 w-4" />
                            IA
                        </TabsTrigger>
                        <TabsTrigger value="partners">
                            <ExternalLink class="mr-2 h-4 w-4" />
                            Partenaires
                        </TabsTrigger>
                    </TabsList>

                    <!-- General Tab -->
                    <TabsContent value="general" class="space-y-6">
                        <!-- Informations de la Clinique -->
                        <Card>
                            <CardHeader>
                                <div class="flex items-center gap-2">
                                    <Building class="h-5 w-5 text-blue-500" />
                                    <CardTitle>Informations de la Clinique</CardTitle>
                                </div>
                                <CardDescription>Informations générales sur votre établissement</CardDescription>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                    <div class="space-y-2">
                                        <Label for="clinic_name">Nom de la Clinique</Label>
                                        <Input id="clinic_name" v-model="form.clinic_name" placeholder="Centre Médical..." />
                                    </div>
                                    <div class="space-y-2">
                                        <Label for="clinic_email">
                                            <Mail class="mr-1 inline h-4 w-4" />
                                            Email
                                        </Label>
                                        <Input id="clinic_email" v-model="form.clinic_email" type="email" placeholder="contact@clinic.com" />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                    <div class="space-y-2">
                                        <Label for="clinic_phone">
                                            <Phone class="mr-1 inline h-4 w-4" />
                                            Téléphone
                                        </Label>
                                        <Input id="clinic_phone" v-model="form.clinic_phone" placeholder="+33 1 23 45 67 89" />
                                    </div>
                                    <div class="space-y-2">
                                        <Label for="clinic_website">
                                            <Globe class="mr-1 inline h-4 w-4" />
                                            Site Web
                                        </Label>
                                        <Input id="clinic_website" v-model="form.clinic_website" placeholder="https://www.clinic.com" />
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <Label for="clinic_address">Adresse</Label>
                                    <Textarea
                                        id="clinic_address"
                                        v-model="form.clinic_address"
                                        placeholder="123 Rue de la Santé, 75001 Paris"
                                        rows="3"
                                    />
                                </div>

                                <div class="space-y-2">
                                    <Label for="opening_hours">Horaires d'Ouverture</Label>
                                    <Textarea
                                        id="opening_hours"
                                        v-model="form.opening_hours"
                                        placeholder="Lundi - Vendredi: 9h00 - 18h00&#10;Samedi: 9h00 - 13h00"
                                        rows="3"
                                    />
                                </div>
                            </CardContent>
                        </Card>

                        <!-- Paramètres des Rendez-vous -->
                        <Card>
                            <CardHeader>
                                <div class="flex items-center gap-2">
                                    <Calendar class="h-5 w-5 text-green-500" />
                                    <CardTitle>Paramètres des Rendez-vous</CardTitle>
                                </div>
                                <CardDescription>Configuration des créneaux et délais de réservation</CardDescription>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                    <div class="space-y-2">
                                        <Label for="appointment_duration">
                                            <Clock class="mr-1 inline h-4 w-4" />
                                            Durée par défaut (minutes)
                                        </Label>
                                        <Input
                                            id="appointment_duration"
                                            v-model.number="form.appointment_duration"
                                            type="number"
                                            min="15"
                                            step="15"
                                        />
                                    </div>
                                    <div class="space-y-2">
                                        <Label for="booking_advance_days">Réservation à l'avance (jours)</Label>
                                        <Input id="booking_advance_days" v-model.number="form.booking_advance_days" type="number" min="1" />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                    <div class="space-y-2">
                                        <Label for="cancel_hours_before">Annulation minimale (heures avant)</Label>
                                        <Input id="cancel_hours_before" v-model.number="form.cancel_hours_before" type="number" min="1" />
                                    </div>
                                    <div class="space-y-2">
                                        <Label for="reminder_hours_before">Rappel (heures avant)</Label>
                                        <Input id="reminder_hours_before" v-model.number="form.reminder_hours_before" type="number" min="1" />
                                    </div>
                                </div>
                            </CardContent>
                        </Card>

                        <!-- Notifications -->
                        <Card>
                            <CardHeader>
                                <div class="flex items-center gap-2">
                                    <Bell class="h-5 w-5 text-purple-500" />
                                    <CardTitle>Notifications</CardTitle>
                                </div>
                                <CardDescription>Configuration des notifications</CardDescription>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div class="space-y-0.5">
                                        <Label>Notifications Email</Label>
                                        <p class="text-sm text-muted-foreground">Envoyer des notifications par email</p>
                                    </div>
                                    <Switch v-model:checked="form.email_notifications" />
                                </div>

                                <div class="flex items-center justify-between">
                                    <div class="space-y-0.5">
                                        <Label>Notifications SMS</Label>
                                        <p class="text-sm text-muted-foreground">Envoyer des notifications par SMS</p>
                                    </div>
                                    <Switch v-model:checked="form.sms_notifications" />
                                </div>
                            </CardContent>
                        </Card>
                    </TabsContent>

                    <!-- Application Tab -->
                    <TabsContent value="application" class="space-y-6">
                        <Card>
                            <CardHeader>
                                <CardTitle>Type d'Établissement</CardTitle>
                                <CardDescription>Configuration du type de facilité médicale</CardDescription>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div class="space-y-2">
                                    <Label>Type de Facilité</Label>
                                    <div class="flex items-center gap-4">
                                        <Badge :variant="form.facility_type === 'clinic' ? 'default' : 'outline'" class="text-sm">
                                            {{ form.facility_type === 'clinic' ? 'Clinique' : 'Cabinet Privé' }}
                                        </Badge>
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <Label for="facility_name">Nom de l'Établissement</Label>
                                    <Input id="facility_name" v-model="form.facility_name" />
                                </div>

                                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                    <div class="space-y-2">
                                        <Label for="country_code">Pays</Label>
                                        <Select v-model="form.country_code">
                                            <SelectTrigger id="country_code">
                                                <SelectValue placeholder="Sélectionner" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectItem v-for="country in countries" :key="country.code" :value="country.code">
                                                    {{ country.name }}
                                                </SelectItem>
                                            </SelectContent>
                                        </Select>
                                    </div>

                                    <div class="space-y-2">
                                        <Label for="currency">Devise</Label>
                                        <Select v-model="form.currency">
                                            <SelectTrigger id="currency">
                                                <SelectValue placeholder="Sélectionner" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectItem v-for="currency in currencies" :key="currency.code" :value="currency.code">
                                                    {{ currency.name }} ({{ currency.symbol }})
                                                </SelectItem>
                                            </SelectContent>
                                        </Select>
                                    </div>

                                    <div class="space-y-2">
                                        <Label for="timezone">Fuseau Horaire</Label>
                                        <Select v-model="form.timezone">
                                            <SelectTrigger id="timezone">
                                                <SelectValue placeholder="Sélectionner" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectItem v-for="tz in timezones" :key="tz.value" :value="tz.value">
                                                    {{ tz.label }}
                                                </SelectItem>
                                            </SelectContent>
                                        </Select>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>

                        <Card>
                            <CardHeader>
                                <CardTitle>Fonctionnalités</CardTitle>
                                <CardDescription>Activer ou désactiver les modules</CardDescription>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div class="grid gap-4 md:grid-cols-2">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <Label>Hospitalisations</Label>
                                            <p class="text-sm text-muted-foreground">Module de gestion des hospitalisations</p>
                                        </div>
                                        <Switch v-model:checked="form.enable_hospitalizations" />
                                    </div>

                                    <div class="flex items-center justify-between">
                                        <div>
                                            <Label>Bloc Opératoire</Label>
                                            <p class="text-sm text-muted-foreground">Gestion des salles d'opération</p>
                                        </div>
                                        <Switch v-model:checked="form.enable_operating_rooms" />
                                    </div>

                                    <div class="flex items-center justify-between">
                                        <div>
                                            <Label>Maternité</Label>
                                            <p class="text-sm text-muted-foreground">Salles d'accouchement</p>
                                        </div>
                                        <Switch v-model:checked="form.enable_delivery_rooms" />
                                    </div>

                                    <div class="flex items-center justify-between">
                                        <div>
                                            <Label>Service des Urgences</Label>
                                            <p class="text-sm text-muted-foreground">Module d'urgences</p>
                                        </div>
                                        <Switch v-model:checked="form.enable_emergency_rooms" />
                                    </div>

                                    <div class="flex items-center justify-between">
                                        <div>
                                            <Label>Inventaire Médical</Label>
                                            <p class="text-sm text-muted-foreground">Gestion des stocks</p>
                                        </div>
                                        <Switch v-model:checked="form.enable_inventory" />
                                    </div>

                                    <div class="flex items-center justify-between">
                                        <div>
                                            <Label>Assurance Allemande</Label>
                                            <p class="text-sm text-muted-foreground">Support des assurances allemandes</p>
                                        </div>
                                        <Switch v-model:checked="form.enable_german_insurance" />
                                    </div>

                                    <div class="flex items-center justify-between">
                                        <div>
                                            <Label>Facturation Automatique</Label>
                                            <p class="text-sm text-muted-foreground">Génération automatique de factures</p>
                                        </div>
                                        <Switch v-model:checked="form.auto_invoice_generation" />
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    </TabsContent>

                    <!-- Appearance Tab -->
                    <TabsContent value="appearance" class="space-y-6">
                        <Card>
                            <CardHeader>
                                <CardTitle>Apparence</CardTitle>
                                <CardDescription>Personnalisez les couleurs et le thème</CardDescription>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div class="space-y-2">
                                    <Label for="app_name">Nom de l'Application</Label>
                                    <Input id="app_name" v-model="form.app_name" />
                                </div>

                                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                    <div class="space-y-2">
                                        <Label for="default_theme">Thème par Défaut</Label>
                                        <Select v-model="form.default_theme">
                                            <SelectTrigger id="default_theme">
                                                <SelectValue placeholder="Sélectionner" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectItem value="light">Clair</SelectItem>
                                                <SelectItem value="dark">Sombre</SelectItem>
                                                <SelectItem value="system">Système</SelectItem>
                                            </SelectContent>
                                        </Select>
                                    </div>

                                    <div class="space-y-2">
                                        <Label for="default_locale">Langue par Défaut</Label>
                                        <Select v-model="form.default_locale">
                                            <SelectTrigger id="default_locale">
                                                <SelectValue placeholder="Sélectionner" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectItem v-for="locale in availableLocales" :key="locale.code" :value="locale.code">
                                                    {{ locale.flag }} {{ locale.name }}
                                                </SelectItem>
                                            </SelectContent>
                                        </Select>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    </TabsContent>

                    <!-- AI Tab -->
                    <TabsContent value="ai" class="space-y-6">
                        <Card>
                            <CardHeader>
                                <div class="flex items-center gap-2">
                                    <Brain class="h-5 w-5 text-purple-500" />
                                    <CardTitle>Assistant Médical IA</CardTitle>
                                </div>
                                <CardDescription>Configuration de l'intelligence artificielle pour l'analyse médicale</CardDescription>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div class="space-y-0.5">
                                        <Label>Activer l'IA</Label>
                                        <p class="text-sm text-muted-foreground">
                                            Active les fonctionnalités d'analyse et de génération de rapports médicaux
                                        </p>
                                    </div>
                                    <Switch v-model:checked="form.ai_enabled" />
                                </div>

                                <div class="space-y-2">
                                    <Label for="ai_provider">Fournisseur IA</Label>
                                    <Select v-model="form.ai_provider" :disabled="!form.ai_enabled">
                                        <SelectTrigger id="ai_provider">
                                            <SelectValue placeholder="Sélectionner un fournisseur" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="ollama"> Ollama (Local - 100% RGPD) ⭐ </SelectItem>
                                            <SelectItem value="anthropic">Anthropic (Claude)</SelectItem>
                                            <SelectItem value="openai">OpenAI (GPT-4)</SelectItem>
                                        </SelectContent>
                                    </Select>
                                    <p class="text-xs text-muted-foreground">
                                        <span v-if="form.ai_provider === 'ollama'">
                                            🔒 <strong>Ollama</strong> : IA locale - Les données ne quittent JAMAIS votre serveur (100% RGPD)
                                        </span>
                                        <span v-else-if="form.ai_provider === 'anthropic'">
                                            Anthropic Claude est recommandé pour une meilleure conformité RGPD en Europe
                                        </span>
                                        <span v-else> OpenAI (USA) - Attention aux données médicales (RGPD) </span>
                                    </p>
                                </div>

                                <!-- Ollama URL (only for local AI) -->
                                <div v-if="form.ai_provider === 'ollama'" class="space-y-2">
                                    <Label for="ollama_url">URL Serveur Ollama</Label>
                                    <Input
                                        id="ollama_url"
                                        v-model="form.ollama_url"
                                        :disabled="!form.ai_enabled"
                                        placeholder="http://localhost:11434"
                                    />
                                    <p class="text-xs text-muted-foreground">
                                        URL de votre serveur Ollama local (par défaut: http://localhost:11434)
                                    </p>
                                </div>

                                <!-- API Key (only for cloud providers) -->
                                <div v-if="form.ai_provider !== 'ollama'" class="space-y-2">
                                    <Label for="ai_api_key">Clé API</Label>
                                    <Input
                                        id="ai_api_key"
                                        v-model="form.ai_api_key"
                                        type="password"
                                        :disabled="!form.ai_enabled"
                                        :placeholder="form.ai_api_key === '********' ? 'Clé masquée (non modifiée)' : 'sk-...'"
                                    />
                                    <p class="text-xs text-muted-foreground">
                                        <span v-if="form.ai_provider === 'openai'">
                                            Obtenez votre clé sur
                                            <a href="https://platform.openai.com/api-keys" target="_blank" class="text-primary underline">
                                                platform.openai.com
                                            </a>
                                        </span>
                                        <span v-else-if="form.ai_provider === 'anthropic'">
                                            Obtenez votre clé sur
                                            <a href="https://console.anthropic.com" target="_blank" class="text-primary underline">
                                                console.anthropic.com
                                            </a>
                                        </span>
                                    </p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="ai_model">Modèle IA</Label>
                                    <Select v-model="form.ai_model" :disabled="!form.ai_enabled">
                                        <SelectTrigger id="ai_model">
                                            <SelectValue placeholder="Sélectionner un modèle" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <!-- Ollama Models (Local) -->
                                            <SelectItem v-if="form.ai_provider === 'ollama'" value="llama3:70b">
                                                Llama 3 70B (Recommandé - Meilleur qualité)
                                            </SelectItem>
                                            <SelectItem v-if="form.ai_provider === 'ollama'" value="llama3:8b"> Llama 3 8B (Rapide) </SelectItem>
                                            <SelectItem v-if="form.ai_provider === 'ollama'" value="mistral:latest">
                                                Mistral Latest (Très bon)
                                            </SelectItem>
                                            <SelectItem v-if="form.ai_provider === 'ollama'" value="mixtral:8x7b">
                                                Mixtral 8x7B (Puissant)
                                            </SelectItem>
                                            <SelectItem v-if="form.ai_provider === 'ollama'" value="gemma:7b"> Gemma 7B (Google) </SelectItem>
                                            <SelectItem v-if="form.ai_provider === 'ollama'" value="medllama2:latest">
                                                MedLlama2 (Spécialisé médical)
                                            </SelectItem>

                                            <!-- OpenAI Models (Cloud) -->
                                            <SelectItem v-if="form.ai_provider === 'openai'" value="gpt-4-turbo-preview">
                                                GPT-4 Turbo (Recommandé)
                                            </SelectItem>
                                            <SelectItem v-if="form.ai_provider === 'openai'" value="gpt-4">GPT-4</SelectItem>
                                            <SelectItem v-if="form.ai_provider === 'openai'" value="gpt-3.5-turbo">
                                                GPT-3.5 Turbo (Économique)
                                            </SelectItem>

                                            <!-- Anthropic Claude Models (Cloud) -->
                                            <SelectItem v-if="form.ai_provider === 'anthropic'" value="claude-3-opus-20240229">
                                                Claude 3 Opus (Le plus puissant)
                                            </SelectItem>
                                            <SelectItem v-if="form.ai_provider === 'anthropic'" value="claude-3-sonnet-20240229">
                                                Claude 3 Sonnet (Recommandé)
                                            </SelectItem>
                                            <SelectItem v-if="form.ai_provider === 'anthropic'" value="claude-3-haiku-20240307">
                                                Claude 3 Haiku (Économique)
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                    <p class="text-xs text-muted-foreground">
                                        <span v-if="form.ai_provider === 'ollama'">
                                            💡 Llama 3 70B offre la meilleure qualité. Assurez-vous d'avoir téléchargé le modèle :
                                            <code>ollama pull {{ form.ai_model }}</code>
                                        </span>
                                        <span v-else> Les modèles "Turbo" et "Haiku" sont plus économiques mais légèrement moins précis </span>
                                    </p>
                                </div>

                                <div class="mt-6 rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-950">
                                    <h4 class="flex items-center gap-2 font-semibold text-blue-900 dark:text-blue-100">
                                        <Brain class="h-4 w-4" />
                                        Fonctionnalités IA Disponibles
                                    </h4>
                                    <ul class="mt-2 space-y-1 text-sm text-blue-800 dark:text-blue-200">
                                        <li>• Analyse complète de dossier patient</li>
                                        <li>• Génération de rapports médicaux</li>
                                        <li>• Détection d'interactions médicamenteuses</li>
                                        <li>• Suggestions de diagnostics différentiels</li>
                                        <li>• Résumés de transmission</li>
                                        <li>• Analyse de tendances des paramètres vitaux</li>
                                    </ul>
                                    <p class="mt-3 text-xs text-blue-700 dark:text-blue-300">
                                        Accédez aux fonctionnalités IA via le menu <strong>IA & Analytique</strong> après activation
                                    </p>
                                </div>
                            </CardContent>
                        </Card>
                    </TabsContent>

                    <!-- Partners Tab -->
                    <TabsContent value="partners" class="space-y-6">
                        <Card>
                            <CardHeader>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <CardTitle>Partenaires Externes</CardTitle>
                                        <CardDescription>Laboratoires, centres d'imagerie, pharmacies</CardDescription>
                                    </div>
                                    <Button @click="router.visit(route('external.login'))" variant="outline" size="sm">
                                        <ExternalLink class="mr-2 h-4 w-4" />
                                        Portail Partenaires
                                    </Button>
                                </div>
                            </CardHeader>
                            <CardContent>
                                <div class="rounded-lg border bg-muted/50 p-8 text-center">
                                    <Package2 class="mx-auto h-12 w-12 text-muted-foreground" />
                                    <h3 class="mt-4 text-lg font-semibold">Gestion des Partenaires</h3>
                                    <p class="mt-2 text-sm text-muted-foreground">
                                        Gérez vos partenaires externes (laboratoires, centres d'imagerie, pharmacies) qui peuvent accéder aux
                                        résultats et documents.
                                    </p>
                                    <Button @click="router.visit(route('external.login'))" class="mt-6">Accéder au Portail</Button>
                                </div>
                            </CardContent>
                        </Card>
                    </TabsContent>
                </Tabs>

                <!-- Actions -->
                <div class="flex justify-end gap-4">
                    <Button type="button" variant="outline" @click="router.visit(route('admin.dashboard'))">Annuler</Button>
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? 'Enregistrement...' : 'Enregistrer' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
