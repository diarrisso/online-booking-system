<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Switch } from '@/components/ui/switch';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Bell, Building, Calendar, Clock, Globe, Mail, Phone, Save } from 'lucide-vue-next';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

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
    <Head :title="t('admin_settings.title')" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('admin_settings.title') }}</h1>
                    <p class="text-muted-foreground">{{ t('admin_settings.subtitle') }}</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Informations de la Clinique -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Building class="h-5 w-5 text-blue-500" />
                            <CardTitle>{{ t('admin_settings.clinic.title') }}</CardTitle>
                        </div>
                        <CardDescription>{{ t('admin_settings.clinic.description') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="clinic_name">{{ t('admin_settings.clinic.name') }}</Label>
                                <Input id="clinic_name" v-model="form.clinic_name" :placeholder="t('admin_settings.clinic.name_placeholder')" />
                            </div>
                            <div class="space-y-2">
                                <Label for="clinic_email">
                                    <Mail class="mr-1 inline h-4 w-4" />
                                    {{ t('admin_settings.clinic.email') }}
                                </Label>
                                <Input id="clinic_email" v-model="form.clinic_email" type="email" :placeholder="t('admin_settings.clinic.email_placeholder')" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="clinic_phone">
                                    <Phone class="mr-1 inline h-4 w-4" />
                                    {{ t('admin_settings.clinic.phone') }}
                                </Label>
                                <Input id="clinic_phone" v-model="form.clinic_phone" :placeholder="t('admin_settings.clinic.phone_placeholder')" />
                            </div>
                            <div class="space-y-2">
                                <Label for="clinic_website">
                                    <Globe class="mr-1 inline h-4 w-4" />
                                    {{ t('admin_settings.clinic.website') }}
                                </Label>
                                <Input id="clinic_website" v-model="form.clinic_website" :placeholder="t('admin_settings.clinic.website_placeholder')" />
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label for="clinic_address">{{ t('admin_settings.clinic.address') }}</Label>
                            <Textarea id="clinic_address" v-model="form.clinic_address" :placeholder="t('admin_settings.clinic.address_placeholder')" rows="3" />
                        </div>

                        <div class="space-y-2">
                            <Label for="opening_hours">{{ t('admin_settings.clinic.opening_hours') }}</Label>
                            <Textarea
                                id="opening_hours"
                                v-model="form.opening_hours"
                                :placeholder="t('admin_settings.clinic.opening_hours_placeholder')"
                                rows="3"
                            />
                        </div>
                    </CardContent>
                </Card>

                <!-- Parametres des Rendez-vous -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Calendar class="h-5 w-5 text-green-500" />
                            <CardTitle>{{ t('admin_settings.appointments.title') }}</CardTitle>
                        </div>
                        <CardDescription>{{ t('admin_settings.appointments.description') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="appointment_duration">
                                    <Clock class="mr-1 inline h-4 w-4" />
                                    {{ t('admin_settings.appointments.duration') }}
                                </Label>
                                <Input id="appointment_duration" v-model.number="form.appointment_duration" type="number" min="15" step="15" />
                            </div>
                            <div class="space-y-2">
                                <Label for="booking_advance_days">{{ t('admin_settings.appointments.booking_advance') }}</Label>
                                <Input id="booking_advance_days" v-model.number="form.booking_advance_days" type="number" min="1" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="cancel_hours_before">{{ t('admin_settings.appointments.cancel_hours') }}</Label>
                                <Input id="cancel_hours_before" v-model.number="form.cancel_hours_before" type="number" min="1" />
                            </div>
                            <div class="space-y-2">
                                <Label for="reminder_hours_before">{{ t('admin_settings.appointments.reminder_hours') }}</Label>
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
                            <CardTitle>{{ t('admin_settings.notifications.title') }}</CardTitle>
                        </div>
                        <CardDescription>{{ t('admin_settings.notifications.description') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label>{{ t('admin_settings.notifications.email') }}</Label>
                                <p class="text-sm text-muted-foreground">{{ t('admin_settings.notifications.email_description') }}</p>
                            </div>
                            <Switch v-model:checked="form.email_notifications" />
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label>{{ t('admin_settings.notifications.sms') }}</Label>
                                <p class="text-sm text-muted-foreground">{{ t('admin_settings.notifications.sms_description') }}</p>
                            </div>
                            <Switch v-model:checked="form.sms_notifications" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Actions -->
                <div class="flex justify-end gap-4">
                    <Button type="button" variant="outline" @click="router.visit(route('admin.dashboard'))">{{ t('admin_settings.actions.cancel') }}</Button>
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? t('admin_settings.actions.saving') : t('admin_settings.actions.save') }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
