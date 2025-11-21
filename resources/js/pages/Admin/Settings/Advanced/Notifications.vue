<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Switch } from '@/components/ui/switch';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Mail, MessageSquare, Save, Smartphone } from 'lucide-vue-next';

interface Props {
    settings: {
        sms_reminders_enabled: boolean;
        sms_reminder_hours_before: number;
        email_reminders_enabled: boolean;
        email_reminder_hours_before: number;
        whatsapp_notifications_enabled: boolean;
        default_email_signature: string | null;
        sms_provider: string | null;
    };
}

const props = defineProps<Props>();

const form = useForm({
    sms_reminders_enabled: props.settings.sms_reminders_enabled,
    sms_reminder_hours_before: props.settings.sms_reminder_hours_before,
    email_reminders_enabled: props.settings.email_reminders_enabled,
    email_reminder_hours_before: props.settings.email_reminder_hours_before,
    whatsapp_notifications_enabled: props.settings.whatsapp_notifications_enabled,
    default_email_signature: props.settings.default_email_signature || '',
    sms_provider: props.settings.sms_provider || '',
});

const submit = () => {
    form.put(route('admin.settings.notifications.update'), {
        preserveScroll: true,
    });
};

const smsProviders = [
    { value: 'twilio', label: 'Twilio' },
    { value: 'vonage', label: 'Vonage (Nexmo)' },
    { value: 'messagebird', label: 'MessageBird' },
    { value: 'orange', label: 'Orange SMS' },
];
</script>

<template>
    <Head title="Paramètres Notifications" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Notifications & Communication</h1>
                    <p class="text-muted-foreground">Configuration des rappels et notifications automatiques</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Email Notifications -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Mail class="h-5 w-5 text-blue-500" />
                            <CardTitle>Notifications Email</CardTitle>
                        </div>
                        <CardDescription>Rappels et confirmations par email</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label for="email_reminders_enabled">Rappels Email Activés</Label>
                                <p class="text-sm text-muted-foreground">Envoyer des rappels automatiques par email</p>
                            </div>
                            <Switch id="email_reminders_enabled" v-model:checked="form.email_reminders_enabled" />
                        </div>

                        <div v-if="form.email_reminders_enabled" class="space-y-2">
                            <Label for="email_reminder_hours_before">Heures avant le rendez-vous</Label>
                            <Input
                                id="email_reminder_hours_before"
                                v-model.number="form.email_reminder_hours_before"
                                type="number"
                                min="1"
                                max="168"
                            />
                            <p class="text-sm text-muted-foreground">Le rappel sera envoyé X heures avant le rendez-vous</p>
                        </div>

                        <div class="space-y-2">
                            <Label for="default_email_signature">Signature Email par Défaut</Label>
                            <Textarea
                                id="default_email_signature"
                                v-model="form.default_email_signature"
                                placeholder="Cordialement,&#10;L'équipe du Cabinet Médical"
                                rows="4"
                            />
                        </div>
                    </CardContent>
                </Card>

                <!-- SMS Notifications -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Smartphone class="h-5 w-5 text-green-500" />
                            <CardTitle>Notifications SMS</CardTitle>
                        </div>
                        <CardDescription>Rappels par SMS (nécessite un fournisseur)</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label for="sms_reminders_enabled">Rappels SMS Activés</Label>
                                <p class="text-sm text-muted-foreground">Envoyer des rappels automatiques par SMS</p>
                            </div>
                            <Switch id="sms_reminders_enabled" v-model:checked="form.sms_reminders_enabled" />
                        </div>

                        <div v-if="form.sms_reminders_enabled" class="space-y-4">
                            <div class="space-y-2">
                                <Label for="sms_provider">Fournisseur SMS</Label>
                                <Select v-model="form.sms_provider">
                                    <SelectTrigger>
                                        <SelectValue placeholder="Sélectionner un fournisseur" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="provider in smsProviders" :key="provider.value" :value="provider.value">
                                            {{ provider.label }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>

                            <div class="space-y-2">
                                <Label for="sms_reminder_hours_before">Heures avant le rendez-vous</Label>
                                <Input
                                    id="sms_reminder_hours_before"
                                    v-model.number="form.sms_reminder_hours_before"
                                    type="number"
                                    min="1"
                                    max="72"
                                />
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- WhatsApp Notifications -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <MessageSquare class="h-5 w-5 text-emerald-500" />
                            <CardTitle>WhatsApp Business</CardTitle>
                        </div>
                        <CardDescription>Notifications via WhatsApp (bientôt disponible)</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label for="whatsapp_notifications_enabled">WhatsApp Activé</Label>
                                <p class="text-sm text-muted-foreground">Envoyer des notifications via WhatsApp Business</p>
                            </div>
                            <Switch id="whatsapp_notifications_enabled" v-model:checked="form.whatsapp_notifications_enabled" />
                        </div>

                        <div v-if="form.whatsapp_notifications_enabled" class="rounded-lg bg-amber-50 p-4 dark:bg-amber-950">
                            <p class="text-sm text-amber-900 dark:text-amber-100">
                                <strong>Note:</strong> L'intégration WhatsApp Business nécessite une configuration supplémentaire. Contactez le
                                support pour activer cette fonctionnalité.
                            </p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Actions -->
                <div class="flex justify-end gap-2">
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? 'Enregistrement...' : 'Enregistrer' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
