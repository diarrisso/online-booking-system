<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Switch } from '@/components/ui/switch';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Archive, CreditCard, Receipt, Save, Shield, Zap } from 'lucide-vue-next';

interface Props {
    settings: {
        auto_send_appointment_confirmation: boolean;
        auto_send_appointment_reminder: boolean;
        auto_create_patient_record: boolean;
        auto_archive_old_records: boolean;
        auto_archive_after_days: number;
        require_consent_before_appointment: boolean;
        auto_generate_invoice_number: boolean;
        invoice_number_prefix: string;
        invoice_number_format: string;
        late_payment_fee_percent: number;
        payment_reminder_days: number;
        default_discount_percent: number;
        session_timeout_minutes: number;
        require_2fa_for_staff: boolean;
        data_retention_years: number;
        audit_log_enabled: boolean;
        gdpr_consent_required: boolean;
    };
}

const props = defineProps<Props>();

const form = useForm({
    auto_send_appointment_confirmation: props.settings.auto_send_appointment_confirmation,
    auto_send_appointment_reminder: props.settings.auto_send_appointment_reminder,
    auto_create_patient_record: props.settings.auto_create_patient_record,
    auto_archive_old_records: props.settings.auto_archive_old_records,
    auto_archive_after_days: props.settings.auto_archive_after_days,
    require_consent_before_appointment: props.settings.require_consent_before_appointment,
    auto_generate_invoice_number: props.settings.auto_generate_invoice_number,
    invoice_number_prefix: props.settings.invoice_number_prefix,
    invoice_number_format: props.settings.invoice_number_format,
    late_payment_fee_percent: props.settings.late_payment_fee_percent,
    payment_reminder_days: props.settings.payment_reminder_days,
    default_discount_percent: props.settings.default_discount_percent,
    session_timeout_minutes: props.settings.session_timeout_minutes,
    require_2fa_for_staff: props.settings.require_2fa_for_staff,
    data_retention_years: props.settings.data_retention_years,
    audit_log_enabled: props.settings.audit_log_enabled,
    gdpr_consent_required: props.settings.gdpr_consent_required,
});

const submit = () => {
    form.put(route('admin.settings.automation.update'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Paramètres Automatisation" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Automatisation & Sécurité</h1>
                    <p class="text-muted-foreground">Processus automatiques, facturation et conformité</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Workflow Automation -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Zap class="h-5 w-5 text-yellow-500" />
                            <CardTitle>Automatisation Workflow</CardTitle>
                        </div>
                        <CardDescription>Actions automatiques pour les rendez-vous et patients</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label>Confirmation Automatique</Label>
                                <p class="text-sm text-muted-foreground">Envoyer une confirmation après réservation</p>
                            </div>
                            <Switch v-model:checked="form.auto_send_appointment_confirmation" />
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label>Rappel Automatique</Label>
                                <p class="text-sm text-muted-foreground">Envoyer un rappel avant le rendez-vous</p>
                            </div>
                            <Switch v-model:checked="form.auto_send_appointment_reminder" />
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label>Créer Dossier Patient Auto</Label>
                                <p class="text-sm text-muted-foreground">Créer automatiquement un dossier médical pour les nouveaux patients</p>
                            </div>
                            <Switch v-model:checked="form.auto_create_patient_record" />
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label>Exiger Consentement</Label>
                                <p class="text-sm text-muted-foreground">Exiger le consentement RGPD avant le rendez-vous</p>
                            </div>
                            <Switch v-model:checked="form.require_consent_before_appointment" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Archiving -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Archive class="h-5 w-5 text-gray-500" />
                            <CardTitle>Archivage</CardTitle>
                        </div>
                        <CardDescription>Archivage automatique des anciens dossiers</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label>Archivage Automatique</Label>
                                <p class="text-sm text-muted-foreground">Archiver automatiquement les anciens dossiers</p>
                            </div>
                            <Switch v-model:checked="form.auto_archive_old_records" />
                        </div>

                        <div v-if="form.auto_archive_old_records" class="space-y-2">
                            <Label for="auto_archive_after_days">Archiver après (jours)</Label>
                            <Input id="auto_archive_after_days" v-model.number="form.auto_archive_after_days" type="number" min="30" max="3650" />
                            <p class="text-sm text-muted-foreground">Archiver les dossiers inactifs depuis X jours</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Invoice Automation -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Receipt class="h-5 w-5 text-green-500" />
                            <CardTitle>Facturation Automatique</CardTitle>
                        </div>
                        <CardDescription>Numérotation et paramètres des factures</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label>Numéro Auto</Label>
                                <p class="text-sm text-muted-foreground">Générer automatiquement les numéros de facture</p>
                            </div>
                            <Switch v-model:checked="form.auto_generate_invoice_number" />
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="invoice_number_prefix">Préfixe Facture</Label>
                                <Input id="invoice_number_prefix" v-model="form.invoice_number_prefix" placeholder="INV" />
                            </div>

                            <div class="space-y-2">
                                <Label for="invoice_number_format">Format</Label>
                                <Input id="invoice_number_format" v-model="form.invoice_number_format" placeholder="Y-{number}" />
                                <p class="text-sm text-muted-foreground">Ex: INV-2024-00001</p>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Payment Settings -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <CreditCard class="h-5 w-5 text-purple-500" />
                            <CardTitle>Paramètres de Paiement</CardTitle>
                        </div>
                        <CardDescription>Frais de retard et rappels de paiement</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div class="space-y-2">
                                <Label for="late_payment_fee_percent">Frais de Retard (%)</Label>
                                <Input
                                    id="late_payment_fee_percent"
                                    v-model.number="form.late_payment_fee_percent"
                                    type="number"
                                    min="0"
                                    max="20"
                                    step="0.5"
                                />
                            </div>

                            <div class="space-y-2">
                                <Label for="payment_reminder_days">Rappel après (jours)</Label>
                                <Input id="payment_reminder_days" v-model.number="form.payment_reminder_days" type="number" min="1" max="90" />
                            </div>

                            <div class="space-y-2">
                                <Label for="default_discount_percent">Réduction par Défaut (%)</Label>
                                <Input
                                    id="default_discount_percent"
                                    v-model.number="form.default_discount_percent"
                                    type="number"
                                    min="0"
                                    max="50"
                                    step="0.5"
                                />
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Security & Compliance -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Shield class="h-5 w-5 text-red-500" />
                            <CardTitle>Sécurité & Conformité</CardTitle>
                        </div>
                        <CardDescription>Paramètres de sécurité et conformité RGPD</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="session_timeout_minutes">Timeout Session (minutes)</Label>
                                <Input id="session_timeout_minutes" v-model.number="form.session_timeout_minutes" type="number" min="5" max="480" />
                                <p class="text-sm text-muted-foreground">Déconnexion après inactivité</p>
                            </div>

                            <div class="space-y-2">
                                <Label for="data_retention_years">Conservation Données (années)</Label>
                                <Input id="data_retention_years" v-model.number="form.data_retention_years" type="number" min="1" max="50" />
                                <p class="text-sm text-muted-foreground">Durée légale de conservation</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label>2FA Obligatoire pour le Personnel</Label>
                                <p class="text-sm text-muted-foreground">Exiger l'authentification à deux facteurs</p>
                            </div>
                            <Switch v-model:checked="form.require_2fa_for_staff" />
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label>Journal d'Audit</Label>
                                <p class="text-sm text-muted-foreground">Enregistrer toutes les actions pour conformité</p>
                            </div>
                            <Switch v-model:checked="form.audit_log_enabled" />
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label>Consentement RGPD Requis</Label>
                                <p class="text-sm text-muted-foreground">Exiger le consentement RGPD pour tous les patients</p>
                            </div>
                            <Switch v-model:checked="form.gdpr_consent_required" />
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
