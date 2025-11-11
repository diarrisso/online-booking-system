<script setup>
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogDescription, DialogHeader, DialogScrollContentFullWidth, DialogTitle } from '@/components/ui/dialog';
import { Textarea } from '@/components/ui/textarea';
import { useI18n } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Calendar, CheckCircle, ClipboardList, Clock, Edit, FileText, Pill, Stethoscope } from 'lucide-vue-next';
import { ref } from 'vue';

const { t } = useI18n();

const props = defineProps({
    appointment: Object,
});

const showStatusModal = ref(false);
const statusForm = useForm({
    status: props.appointment.status,
    notes: props.appointment.notes || '',
});

const goBack = () => {
    router.visit(route('doctor.appointments.index'));
};

const openStatusModal = () => {
    showStatusModal.value = true;
};

const updateStatus = () => {
    statusForm.patch(route('doctor.appointments.update-status', props.appointment.id), {
        onSuccess: () => {
            showStatusModal.value = false;
        },
    });
};

const formatDateTime = (date) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const formatDate = (date) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const getStatusBadgeVariant = (status) => {
    const variants = {
        confirmed: 'default',
        completed: 'default',
        cancelled: 'destructive',
        pending: 'secondary',
        no_show: 'destructive',
    };
    return variants[status] || 'outline';
};

const getStatusLabel = (status) => {
    const labels = {
        confirmed: 'Confirmé',
        completed: 'Complété',
        cancelled: 'Annulé',
        pending: 'En attente',
        no_show: 'Absent',
    };
    return labels[status] || status;
};

const getInitials = (patient) => {
    if (!patient) return '?';
    return `${patient.first_name?.[0] || ''}${patient.last_name?.[0] || ''}`.toUpperCase();
};

const viewPatient = () => {
    router.visit(route('doctor.patients.show', props.appointment.patient.id));
};

const startConsultation = () => {
    router.visit(route('doctor.consultations.start', props.appointment.id));
};

const canStartConsultation = () => {
    return ['confirmed', 'pending'].includes(props.appointment.status);
};
</script>

<template>
    <AppLayout>
        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Button @click="goBack" variant="outline" size="icon">
                    <ArrowLeft class="h-4 w-4" />
                </Button>
                <div class="flex-1">
                    <h1 class="flex items-center gap-3 text-3xl font-bold">
                        <Calendar class="h-8 w-8 text-primary" />
                        {{ $t('ui.admin.appointments.appointment_details') }}
                    </h1>
                    <p class="mt-1 text-muted-foreground">{{ formatDateTime(appointment.appointment_date) }}</p>
                </div>
                <Button v-if="canStartConsultation()" @click="startConsultation" class="mr-2">
                    <Stethoscope class="mr-2 h-4 w-4" />
                    Démarrer la consultation
                </Button>
                <Button @click="openStatusModal" variant="outline">
                    <Edit class="mr-2 h-4 w-4" />
                    Modifier le statut
                </Button>
            </div>

            <!-- Appointment Info -->
            <Card>
                <CardContent class="pt-6">
                    <div class="flex items-start gap-6">
                        <Avatar class="h-20 w-20 cursor-pointer" @click="viewPatient">
                            <AvatarImage :src="appointment.patient?.profile_photo_url" />
                            <AvatarFallback>{{ getInitials(appointment.patient) }}</AvatarFallback>
                        </Avatar>
                        <div class="flex-1">
                            <div class="mb-3 flex items-center gap-3">
                                <h2 class="cursor-pointer text-2xl font-bold hover:text-primary" @click="viewPatient">
                                    {{ appointment.patient?.first_name }} {{ appointment.patient?.last_name }}
                                </h2>
                                <Badge :variant="getStatusBadgeVariant(appointment.status)" class="text-sm">
                                    {{ getStatusLabel(appointment.status) }}
                                </Badge>
                            </div>
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                <div class="flex items-center gap-2">
                                    <Calendar class="h-5 w-5 text-primary" />
                                    <div>
                                        <p class="text-xs text-muted-foreground">Date et heure</p>
                                        <p class="font-medium">{{ formatDateTime(appointment.appointment_date) }}</p>
                                    </div>
                                </div>
                                <div v-if="appointment.time_slot" class="flex items-center gap-2">
                                    <Clock class="h-5 w-5 text-blue-500" />
                                    <div>
                                        <p class="text-xs text-muted-foreground">Créneau</p>
                                        <p class="font-medium">{{ appointment.time_slot.start_time }} - {{ appointment.time_slot.end_time }}</p>
                                    </div>
                                </div>
                                <div v-if="appointment.appointment_type" class="flex items-center gap-2">
                                    <FileText class="h-5 w-5 text-green-500" />
                                    <div>
                                        <p class="text-xs text-muted-foreground">Type</p>
                                        <p class="font-medium">{{ appointment.appointment_type.name }}</p>
                                    </div>
                                </div>
                            </div>
                            <div v-if="appointment.notes" class="mt-4 rounded-lg bg-muted p-4">
                                <p class="mb-1 text-sm font-semibold">Notes</p>
                                <p class="text-sm">{{ appointment.notes }}</p>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Medical Records -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <FileText class="h-5 w-5 text-blue-500" />
                            Dossiers Médicaux
                        </CardTitle>
                        <CardDescription>Dossiers liés à ce rendez-vous</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div v-if="appointment.medical_records && appointment.medical_records.length > 0" class="space-y-3">
                            <div v-for="record in appointment.medical_records" :key="record.id" class="rounded-lg border p-3">
                                <p class="text-sm font-semibold">{{ formatDate(record.record_date) }}</p>
                                <p v-if="record.diagnosis" class="mt-1 text-sm">
                                    <span class="font-medium">Diagnostic:</span> {{ record.diagnosis }}
                                </p>
                                <p v-if="record.symptoms" class="text-sm text-muted-foreground">
                                    <span class="font-medium">Symptômes:</span> {{ record.symptoms }}
                                </p>
                            </div>
                        </div>
                        <div v-else class="py-8 text-center text-muted-foreground">
                            <FileText class="mx-auto mb-2 h-12 w-12 opacity-20" />
                            <p>Aucun dossier médical</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Prescriptions -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Pill class="h-5 w-5 text-purple-500" />
                            {{ $t('ui.nav.prescriptions') }}
                        </CardTitle>
                        <CardDescription>{{ $t('ui.consultation.related_prescriptions') }}</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div v-if="appointment.prescriptions && appointment.prescriptions.length > 0" class="space-y-3">
                            <div v-for="prescription in appointment.prescriptions" :key="prescription.id" class="rounded-lg border p-3">
                                <p class="text-sm font-semibold">{{ formatDate(prescription.prescription_date) }}</p>
                                <p v-if="prescription.medications" class="mt-1 text-sm">{{ prescription.medications }}</p>
                                <p v-if="prescription.instructions" class="text-sm text-muted-foreground">{{ prescription.instructions }}</p>
                            </div>
                        </div>
                        <div v-else class="py-8 text-center text-muted-foreground">
                            <Pill class="mx-auto mb-2 h-12 w-12 opacity-20" />
                            <p>Aucune prescription</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Certificates -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <ClipboardList class="h-5 w-5 text-orange-500" />
                            {{ $t('ui.nav.certificates') }}
                        </CardTitle>
                        <CardDescription>{{ $t('ui.consultation.related_certificates') }}</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div v-if="appointment.certificates && appointment.certificates.length > 0" class="space-y-3">
                            <div v-for="certificate in appointment.certificates" :key="certificate.id" class="rounded-lg border p-3">
                                <p class="text-sm font-semibold">{{ formatDate(certificate.issue_date) }}</p>
                                <p v-if="certificate.type" class="mt-1 text-sm"><span class="font-medium">Type:</span> {{ certificate.type }}</p>
                                <p v-if="certificate.duration_days" class="text-sm text-muted-foreground">
                                    Durée: {{ certificate.duration_days }} jours
                                </p>
                            </div>
                        </div>
                        <div v-else class="py-8 text-center text-muted-foreground">
                            <ClipboardList class="mx-auto mb-2 h-12 w-12 opacity-20" />
                            <p>Aucun certificat</p>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Status Update Modal -->
            <Dialog v-model:open="showStatusModal">
                <DialogScrollContentFullWidth>
                    <DialogHeader>
                        <DialogTitle>{{ $t('ui.admin.appointments.change_appointment_status') }}</DialogTitle>
                        <DialogDescription>Changez le statut et ajoutez des notes</DialogDescription>
                    </DialogHeader>
                    <div class="space-y-4 py-4">
                        <div>
                            <label class="mb-2 block text-sm font-medium">Statut</label>
                            <select v-model="statusForm.status" class="w-full rounded-md border bg-white px-3 py-2 dark:bg-gray-800">
                                <option value="pending">En attente</option>
                                <option value="confirmed">Confirmé</option>
                                <option value="completed">Complété</option>
                                <option value="cancelled">Annulé</option>
                                <option value="no_show">Absent</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium">Notes</label>
                            <Textarea v-model="statusForm.notes" rows="4" placeholder="Notes additionnelles..." />
                        </div>
                    </div>
                    <div class="flex justify-end gap-2">
                        <Button @click="showStatusModal = false" variant="outline">Annuler</Button>
                        <Button @click="updateStatus" :disabled="statusForm.processing">
                            <CheckCircle class="mr-2 h-4 w-4" />
                            Enregistrer
                        </Button>
                    </div>
                </DialogScrollContentFullWidth>
            </Dialog>
        </div>
    </AppLayout>
</template>
