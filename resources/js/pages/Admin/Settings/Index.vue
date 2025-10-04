<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import {
    Settings,
    Save,
    Building,
    Mail,
    Phone,
    Globe,
    Clock,
    Calendar,
    Bell
} from 'lucide-vue-next';

const form = useForm({
    clinic_name: '',
    clinic_address: '',
    clinic_phone: '',
    clinic_email: '',
    clinic_website: '',
    opening_hours: '',
    appointment_duration: 30,
    booking_advance_days: 30,
    cancel_hours_before: 24,
    reminder_hours_before: 24,
    email_notifications: true,
    sms_notifications: false,
});

const submit = () => {
    form.put(route('admin.settings.update'), {
        preserveScroll: true,
        onSuccess: () => {
            // Success handled by toast
        },
    });
};
</script>

<template>
    <Head title="Paramètres" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Paramètres</h1>
                    <p class="text-muted-foreground">Configuration du système</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Informations de la Clinique -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Building class="h-5 w-5 text-blue-500" />
                            <CardTitle>Informations de la Clinique</CardTitle>
                        </div>
                        <CardDescription>
                            Informations générales sur votre établissement
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="clinic_name">Nom de la Clinique</Label>
                                <Input
                                    id="clinic_name"
                                    v-model="form.clinic_name"
                                    placeholder="Centre Médical..."
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="clinic_email">
                                    <Mail class="inline h-4 w-4 mr-1" />
                                    Email
                                </Label>
                                <Input
                                    id="clinic_email"
                                    v-model="form.clinic_email"
                                    type="email"
                                    placeholder="contact@clinic.com"
                                />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="clinic_phone">
                                    <Phone class="inline h-4 w-4 mr-1" />
                                    Téléphone
                                </Label>
                                <Input
                                    id="clinic_phone"
                                    v-model="form.clinic_phone"
                                    placeholder="+33 1 23 45 67 89"
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="clinic_website">
                                    <Globe class="inline h-4 w-4 mr-1" />
                                    Site Web
                                </Label>
                                <Input
                                    id="clinic_website"
                                    v-model="form.clinic_website"
                                    placeholder="https://www.clinic.com"
                                />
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
                        <CardDescription>
                            Configuration des créneaux et délais de réservation
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="appointment_duration">
                                    <Clock class="inline h-4 w-4 mr-1" />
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
                                <Label for="booking_advance_days">
                                    Réservation à l'avance (jours)
                                </Label>
                                <Input
                                    id="booking_advance_days"
                                    v-model.number="form.booking_advance_days"
                                    type="number"
                                    min="1"
                                />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="cancel_hours_before">
                                    Annulation minimale (heures avant)
                                </Label>
                                <Input
                                    id="cancel_hours_before"
                                    v-model.number="form.cancel_hours_before"
                                    type="number"
                                    min="1"
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="reminder_hours_before">
                                    Rappel (heures avant)
                                </Label>
                                <Input
                                    id="reminder_hours_before"
                                    v-model.number="form.reminder_hours_before"
                                    type="number"
                                    min="1"
                                />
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
                        <CardDescription>
                            Configuration des notifications
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label>Notifications Email</Label>
                                <p class="text-sm text-muted-foreground">
                                    Envoyer des notifications par email
                                </p>
                            </div>
                            <input
                                type="checkbox"
                                v-model="form.email_notifications"
                                class="h-4 w-4"
                            />
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label>Notifications SMS</Label>
                                <p class="text-sm text-muted-foreground">
                                    Envoyer des notifications par SMS
                                </p>
                            </div>
                            <input
                                type="checkbox"
                                v-model="form.sms_notifications"
                                class="h-4 w-4"
                            />
                        </div>
                    </CardContent>
                </Card>

                <!-- Actions -->
                <div class="flex justify-end gap-4">
                    <Button
                        type="button"
                        variant="outline"
                        @click="router.visit(route('admin.dashboard'))"
                    >
                        Annuler
                    </Button>
                    <Button
                        type="submit"
                        :disabled="form.processing"
                    >
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? 'Enregistrement...' : 'Enregistrer' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
