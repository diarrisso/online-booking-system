<script setup lang="ts">
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Checkbox } from '@/components/ui/checkbox';
import { Separator } from '@/components/ui/separator';
import { Save, Bell, Mail, MessageSquare, Clock } from 'lucide-vue-next';

interface NotificationPreferences {
    email_enabled: boolean;
    sms_enabled: boolean;
    appointment_reminders: boolean;
    appointment_confirmations: boolean;
    appointment_cancellations: boolean;
    payment_confirmations: boolean;
    inventory_alerts: boolean;
    low_stock_alerts: boolean;
    expiry_alerts: boolean;
    quiet_hours_enabled: boolean;
    quiet_hours_start: string;
    quiet_hours_end: string;
    reminder_hours_before: number;
}

interface Props {
    preferences: NotificationPreferences;
}

const props = defineProps<Props>();

const form = useForm({
    email_enabled: props.preferences.email_enabled,
    sms_enabled: props.preferences.sms_enabled,
    appointment_reminders: props.preferences.appointment_reminders,
    appointment_confirmations: props.preferences.appointment_confirmations,
    appointment_cancellations: props.preferences.appointment_cancellations,
    payment_confirmations: props.preferences.payment_confirmations,
    inventory_alerts: props.preferences.inventory_alerts,
    low_stock_alerts: props.preferences.low_stock_alerts,
    expiry_alerts: props.preferences.expiry_alerts,
    quiet_hours_enabled: props.preferences.quiet_hours_enabled,
    quiet_hours_start: props.preferences.quiet_hours_start || '22:00',
    quiet_hours_end: props.preferences.quiet_hours_end || '08:00',
    reminder_hours_before: props.preferences.reminder_hours_before || 24,
});

const submit = () => {
    form.put('/admin/notification-preferences', {
        preserveScroll: true,
    });
};

const successMessage = ref(false);

const savePreferences = () => {
    submit();
    successMessage.value = true;
    setTimeout(() => {
        successMessage.value = false;
    }, 3000);
};
</script>

<template>
    <Head title="Préférences Notifications" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Préférences Notifications</h1>
                    <p class="text-muted-foreground">Configurez vos préférences de notifications</p>
                </div>
            </div>

            <!-- Success Message -->
            <div v-if="successMessage" class="p-4 bg-green-50 border border-green-200 rounded-lg dark:bg-green-950 dark:border-green-800">
                <p class="text-sm text-green-800 font-medium dark:text-green-200">Préférences enregistrées avec succès!</p>
            </div>

            <form @submit.prevent="savePreferences">
                <div class="grid gap-6">
                    <!-- Communication Channels -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Canaux de communication</CardTitle>
                            <CardDescription>Choisissez vos méthodes de notification préférées</CardDescription>
                        </CardHeader>
                        <CardContent class="grid gap-4">
                            <div class="flex items-center justify-between p-4 border rounded-lg">
                                <div class="flex items-center gap-3">
                                    <Mail class="h-5 w-5 text-muted-foreground" />
                                    <div>
                                        <p class="text-sm font-medium">Notifications par Email</p>
                                        <p class="text-xs text-muted-foreground">Recevoir les notifications par email</p>
                                    </div>
                                </div>
                                <Checkbox
                                    v-model:checked="form.email_enabled"
                                    id="email_enabled"
                                />
                            </div>

                            <div class="flex items-center justify-between p-4 border rounded-lg">
                                <div class="flex items-center gap-3">
                                    <MessageSquare class="h-5 w-5 text-muted-foreground" />
                                    <div>
                                        <p class="text-sm font-medium">Notifications par SMS</p>
                                        <p class="text-xs text-muted-foreground">Recevoir les notifications par SMS</p>
                                    </div>
                                </div>
                                <Checkbox
                                    v-model:checked="form.sms_enabled"
                                    id="sms_enabled"
                                />
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Appointment Notifications -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Notifications de rendez-vous</CardTitle>
                            <CardDescription>Configurez les notifications liées aux rendez-vous</CardDescription>
                        </CardHeader>
                        <CardContent class="grid gap-4">
                            <div class="flex items-center justify-between p-4 border rounded-lg">
                                <div class="flex items-center gap-3">
                                    <Bell class="h-5 w-5 text-muted-foreground" />
                                    <div>
                                        <p class="text-sm font-medium">Rappels de rendez-vous</p>
                                        <p class="text-xs text-muted-foreground">Recevoir des rappels avant les rendez-vous</p>
                                    </div>
                                </div>
                                <Checkbox
                                    v-model:checked="form.appointment_reminders"
                                    id="appointment_reminders"
                                />
                            </div>

                            <div v-if="form.appointment_reminders" class="ml-8 p-4 bg-muted/50 rounded-lg">
                                <Label for="reminder_hours_before" class="text-sm">Envoyer le rappel (heures avant)</Label>
                                <Input
                                    id="reminder_hours_before"
                                    v-model.number="form.reminder_hours_before"
                                    type="number"
                                    min="1"
                                    max="168"
                                    class="mt-2 w-32"
                                />
                                <p class="text-xs text-muted-foreground mt-1">Par défaut: 24 heures</p>
                            </div>

                            <div class="flex items-center justify-between p-4 border rounded-lg">
                                <div class="flex items-center gap-3">
                                    <Bell class="h-5 w-5 text-muted-foreground" />
                                    <div>
                                        <p class="text-sm font-medium">Confirmations de rendez-vous</p>
                                        <p class="text-xs text-muted-foreground">Recevoir une confirmation lors de la création d'un rendez-vous</p>
                                    </div>
                                </div>
                                <Checkbox
                                    v-model:checked="form.appointment_confirmations"
                                    id="appointment_confirmations"
                                />
                            </div>

                            <div class="flex items-center justify-between p-4 border rounded-lg">
                                <div class="flex items-center gap-3">
                                    <Bell class="h-5 w-5 text-muted-foreground" />
                                    <div>
                                        <p class="text-sm font-medium">Annulations de rendez-vous</p>
                                        <p class="text-xs text-muted-foreground">Recevoir une notification lors de l'annulation d'un rendez-vous</p>
                                    </div>
                                </div>
                                <Checkbox
                                    v-model:checked="form.appointment_cancellations"
                                    id="appointment_cancellations"
                                />
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Payment Notifications -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Notifications de paiement</CardTitle>
                            <CardDescription>Configurez les notifications liées aux paiements</CardDescription>
                        </CardHeader>
                        <CardContent class="grid gap-4">
                            <div class="flex items-center justify-between p-4 border rounded-lg">
                                <div class="flex items-center gap-3">
                                    <Bell class="h-5 w-5 text-muted-foreground" />
                                    <div>
                                        <p class="text-sm font-medium">Confirmations de paiement</p>
                                        <p class="text-xs text-muted-foreground">Recevoir une confirmation après chaque paiement</p>
                                    </div>
                                </div>
                                <Checkbox
                                    v-model:checked="form.payment_confirmations"
                                    id="payment_confirmations"
                                />
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Inventory Notifications -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Notifications d'inventaire</CardTitle>
                            <CardDescription>Configurez les alertes liées à l'inventaire</CardDescription>
                        </CardHeader>
                        <CardContent class="grid gap-4">
                            <div class="flex items-center justify-between p-4 border rounded-lg">
                                <div class="flex items-center gap-3">
                                    <Bell class="h-5 w-5 text-muted-foreground" />
                                    <div>
                                        <p class="text-sm font-medium">Alertes d'inventaire</p>
                                        <p class="text-xs text-muted-foreground">Recevoir des alertes générales d'inventaire</p>
                                    </div>
                                </div>
                                <Checkbox
                                    v-model:checked="form.inventory_alerts"
                                    id="inventory_alerts"
                                />
                            </div>

                            <div class="flex items-center justify-between p-4 border rounded-lg">
                                <div class="flex items-center gap-3">
                                    <Bell class="h-5 w-5 text-muted-foreground" />
                                    <div>
                                        <p class="text-sm font-medium">Alertes de stock faible</p>
                                        <p class="text-xs text-muted-foreground">Recevoir une alerte lorsqu'un article est en stock faible</p>
                                    </div>
                                </div>
                                <Checkbox
                                    v-model:checked="form.low_stock_alerts"
                                    id="low_stock_alerts"
                                />
                            </div>

                            <div class="flex items-center justify-between p-4 border rounded-lg">
                                <div class="flex items-center gap-3">
                                    <Bell class="h-5 w-5 text-muted-foreground" />
                                    <div>
                                        <p class="text-sm font-medium">Alertes d'expiration</p>
                                        <p class="text-xs text-muted-foreground">Recevoir une alerte pour les articles expirant bientôt</p>
                                    </div>
                                </div>
                                <Checkbox
                                    v-model:checked="form.expiry_alerts"
                                    id="expiry_alerts"
                                />
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Quiet Hours -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Heures calmes</CardTitle>
                            <CardDescription>Définissez une période pendant laquelle les notifications ne seront pas envoyées</CardDescription>
                        </CardHeader>
                        <CardContent class="grid gap-4">
                            <div class="flex items-center justify-between p-4 border rounded-lg">
                                <div class="flex items-center gap-3">
                                    <Clock class="h-5 w-5 text-muted-foreground" />
                                    <div>
                                        <p class="text-sm font-medium">Activer les heures calmes</p>
                                        <p class="text-xs text-muted-foreground">Désactiver les notifications pendant certaines heures</p>
                                    </div>
                                </div>
                                <Checkbox
                                    v-model:checked="form.quiet_hours_enabled"
                                    id="quiet_hours_enabled"
                                />
                            </div>

                            <div v-if="form.quiet_hours_enabled" class="ml-8 p-4 bg-muted/50 rounded-lg grid md:grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <Label for="quiet_hours_start" class="text-sm">Début</Label>
                                    <Input
                                        id="quiet_hours_start"
                                        v-model="form.quiet_hours_start"
                                        type="time"
                                    />
                                </div>
                                <div class="space-y-2">
                                    <Label for="quiet_hours_end" class="text-sm">Fin</Label>
                                    <Input
                                        id="quiet_hours_end"
                                        v-model="form.quiet_hours_end"
                                        type="time"
                                    />
                                </div>
                                <p class="text-xs text-muted-foreground col-span-2">
                                    Les notifications ne seront pas envoyées entre {{ form.quiet_hours_start }} et {{ form.quiet_hours_end }}
                                </p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Actions -->
                    <div class="flex justify-end">
                        <Button type="submit" :disabled="form.processing">
                            <Save class="mr-2 h-4 w-4" />
                            {{ form.processing ? 'Enregistrement...' : 'Enregistrer les préférences' }}
                        </Button>
                    </div>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
