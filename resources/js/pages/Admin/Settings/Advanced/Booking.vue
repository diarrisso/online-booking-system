<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Switch } from '@/components/ui/switch';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Calendar, Clock, Globe, Save } from 'lucide-vue-next';

interface Props {
    settings: {
        allow_online_booking: boolean;
        min_booking_notice_hours: number;
        max_booking_advance_days: number;
        cancellation_notice_hours: number;
        overbooking_limit: number;
        buffer_between_appointments: number;
        require_phone_verification: boolean;
        allow_guest_booking: boolean;
    };
}

const props = defineProps<Props>();

const form = useForm({
    allow_online_booking: props.settings.allow_online_booking,
    min_booking_notice_hours: props.settings.min_booking_notice_hours,
    max_booking_advance_days: props.settings.max_booking_advance_days,
    cancellation_notice_hours: props.settings.cancellation_notice_hours,
    overbooking_limit: props.settings.overbooking_limit,
    buffer_between_appointments: props.settings.buffer_between_appointments,
    require_phone_verification: props.settings.require_phone_verification,
    allow_guest_booking: props.settings.allow_guest_booking,
});

const submit = () => {
    form.put(route('admin.settings.booking.update'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Paramètres Réservation" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Réservation en Ligne</h1>
                    <p class="text-muted-foreground">Configuration de la prise de rendez-vous par les patients</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Online Booking -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Globe class="h-5 w-5 text-blue-500" />
                            <CardTitle>Réservation en Ligne</CardTitle>
                        </div>
                        <CardDescription>Permettre aux patients de réserver via le portail</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label for="allow_online_booking">Activer la Réservation en Ligne</Label>
                                <p class="text-sm text-muted-foreground">Les patients peuvent prendre rendez-vous depuis le portail</p>
                            </div>
                            <Switch id="allow_online_booking" v-model:checked="form.allow_online_booking" />
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label for="allow_guest_booking">Réservation sans Compte</Label>
                                <p class="text-sm text-muted-foreground">Permettre les réservations sans créer de compte patient</p>
                            </div>
                            <Switch id="allow_guest_booking" v-model:checked="form.allow_guest_booking" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Timing Constraints -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Clock class="h-5 w-5 text-orange-500" />
                            <CardTitle>Contraintes de Temps</CardTitle>
                        </div>
                        <CardDescription>Limites pour la prise et l'annulation de rendez-vous</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="min_booking_notice_hours">Délai Minimum (heures)</Label>
                                <Input id="min_booking_notice_hours" v-model.number="form.min_booking_notice_hours" type="number" min="0" max="168" />
                                <p class="text-sm text-muted-foreground">Réservation au moins X heures à l'avance</p>
                            </div>

                            <div class="space-y-2">
                                <Label for="max_booking_advance_days">Maximum à l'Avance (jours)</Label>
                                <Input id="max_booking_advance_days" v-model.number="form.max_booking_advance_days" type="number" min="1" max="365" />
                                <p class="text-sm text-muted-foreground">Réservation jusqu'à X jours à l'avance</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="cancellation_notice_hours">Délai d'Annulation (heures)</Label>
                                <Input
                                    id="cancellation_notice_hours"
                                    v-model.number="form.cancellation_notice_hours"
                                    type="number"
                                    min="0"
                                    max="168"
                                />
                                <p class="text-sm text-muted-foreground">Annulation possible jusqu'à X heures avant</p>
                            </div>

                            <div class="space-y-2">
                                <Label for="buffer_between_appointments">Pause entre RDV (minutes)</Label>
                                <Input
                                    id="buffer_between_appointments"
                                    v-model.number="form.buffer_between_appointments"
                                    type="number"
                                    min="0"
                                    max="60"
                                />
                                <p class="text-sm text-muted-foreground">Temps de pause entre deux rendez-vous</p>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Capacity & Verification -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Calendar class="h-5 w-5 text-purple-500" />
                            <CardTitle>Capacité & Vérification</CardTitle>
                        </div>
                        <CardDescription>Gestion de la capacité et vérification des patients</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="overbooking_limit">Limite de Surréservation</Label>
                            <Input id="overbooking_limit" v-model.number="form.overbooking_limit" type="number" min="0" max="10" />
                            <p class="text-sm text-muted-foreground">Nombre de réservations supplémentaires autorisées par créneau (0 = désactivé)</p>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label for="require_phone_verification">Vérification Téléphone</Label>
                                <p class="text-sm text-muted-foreground">Exiger une vérification SMS du numéro de téléphone</p>
                            </div>
                            <Switch id="require_phone_verification" v-model:checked="form.require_phone_verification" />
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
