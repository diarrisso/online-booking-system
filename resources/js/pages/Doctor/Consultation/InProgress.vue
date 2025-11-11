<script setup lang="ts">
import ImageAnalysisResults from '@/components/medical/ImageAnalysisResults.vue';
import MedicalImageUpload from '@/components/medical/MedicalImageUpload.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Separator } from '@/components/ui/separator';
import { Textarea } from '@/components/ui/textarea';
import { useTranslation } from '@/composables/features/useI18n';
import type { MedicalImageAnalysis } from '@/composables/features/useImageAnalysis';
import { Head, useForm } from '@inertiajs/vue3';
import { Activity, Calendar, CheckCircle2, ClipboardList, FileText, Pill, Save, Scan, Send, Stethoscope, User } from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface VitalSigns {
    blood_pressure?: string;
    temperature?: string;
    heart_rate?: string;
    weight?: string;
    height?: string;
}

interface Consultation {
    id: number;
    appointment_id: number;
    doctor_id: number;
    patient_id: number;
    chief_complaint?: string;
    symptoms?: string;
    diagnosis?: string;
    treatment_plan?: string;
    notes?: string;
    prescriptions_notes?: string;
    follow_up_notes?: string;
    next_appointment_date?: string;
    vital_signs?: VitalSigns;
    started_at: string;
    status: string;
}

interface Patient {
    id: number;
    first_name: string;
    last_name: string;
    date_of_birth: string;
    gender: string;
    user: {
        email: string;
        phone?: string;
    };
    insurances: any[];
    medicalRecords: any[];
    prescriptions: any[];
    appointments: any[];
}

interface Appointment {
    id: number;
    appointment_date: string;
    appointment_time: string;
    status: string;
    appointmentType: {
        name: string;
        duration: number;
    };
    timeSlot: {
        start_time: string;
        end_time: string;
    };
}

interface Secretary {
    id: number;
    name: string;
    email: string;
}

interface InternalMessage {
    id: number;
    subject: string;
    message: string;
    priority: string;
    type: string;
    created_at: string;
}

const props = defineProps<{
    consultation: Consultation;
    appointment: Appointment;
    patient: Patient;
    secretaries: Secretary[];
    recentMessages: InternalMessage[];
}>();

const { t } = useTranslation();

// Consultation form - auto-save every 30 seconds
const consultationForm = useForm({
    chief_complaint: props.consultation.chief_complaint || '',
    symptoms: props.consultation.symptoms || '',
    diagnosis: props.consultation.diagnosis || '',
    treatment_plan: props.consultation.treatment_plan || '',
    notes: props.consultation.notes || '',
    prescriptions_notes: props.consultation.prescriptions_notes || '',
    follow_up_notes: props.consultation.follow_up_notes || '',
    next_appointment_date: props.consultation.next_appointment_date || '',
    vital_signs: {
        blood_pressure: props.consultation.vital_signs?.blood_pressure || '',
        temperature: props.consultation.vital_signs?.temperature || '',
        heart_rate: props.consultation.vital_signs?.heart_rate || '',
        weight: props.consultation.vital_signs?.weight || '',
        height: props.consultation.vital_signs?.height || '',
    },
});

// Internal message form
const messageForm = useForm({
    to_user_id: null as number | null,
    to_role: 'secretary',
    subject: '',
    message: '',
    priority: 'normal',
    type: 'general',
});

const showMessagePanel = ref(false);
const lastSaved = ref<Date | null>(null);
const autoSaveInterval = ref<number | null>(null);
const imageAnalysisResult = ref<MedicalImageAnalysis | null>(null);

// Auto-save every 30 seconds
const startAutoSave = () => {
    autoSaveInterval.value = window.setInterval(() => {
        saveConsultation();
    }, 30000);
};

const saveConsultation = () => {
    consultationForm.patch(route('video-conferences.join', conferenceId), {
        preserveScroll: true,
        onSuccess: () => {
            lastSaved.value = new Date();
        },
    });
};

const completeConsultation = () => {
    if (!consultationForm.diagnosis) {
        alert('Le diagnostic est requis pour terminer la consultation');
        return;
    }

    if (confirm('Êtes-vous sûr de vouloir terminer cette consultation ?')) {
        consultationForm.post(route('video-conferences.join', conferenceId));
    }
};

const sendMessage = () => {
    messageForm.post(route('video-conferences.join', conferenceId), {
        preserveScroll: true,
        onSuccess: () => {
            messageForm.reset();
            showMessagePanel.value = false;
        },
    });
};

const quickMessage = (type: string) => {
    showMessagePanel.value = true;
    messageForm.type = type;

    const subjects: Record<string, string> = {
        prescription: t('ui.consultation.prescription_todo'),
        appointment: 'Nouveau rendez-vous à planifier',
        certificate: t('ui.consultation.certificate_todo'),
        urgent: 'Action urgente requise',
    };

    messageForm.subject = subjects[type] || '';
};

// Handle medical image analysis completion
const handleAnalysisComplete = (analysis: MedicalImageAnalysis) => {
    imageAnalysisResult.value = analysis;

    // Auto-fill consultation notes with AI suggestions if diagnosis is empty
    if (analysis.success && !consultationForm.diagnosis && analysis.diagnosis_suggestions?.length) {
        const topDiagnosis = analysis.diagnosis_suggestions[0];
        consultationForm.diagnosis = topDiagnosis.diagnosis;

        if (topDiagnosis.reasoning) {
            consultationForm.diagnosis += `\n\nRaisonnement IA: ${topDiagnosis.reasoning}`;
        }
    }

    // Auto-fill treatment plan with AI recommendations if empty
    if (analysis.success && !consultationForm.treatment_plan && analysis.treatment_recommendations?.length) {
        const recommendations = analysis.treatment_recommendations
            .map((rec, idx) => `${idx + 1}. ${rec.recommendation}${rec.rationale ? ` (${rec.rationale})` : ''}`)
            .join('\n');
        consultationForm.treatment_plan = `Recommandations IA:\n${recommendations}`;
    }

    // Auto-fill follow-up notes if AI suggests follow-up
    if (analysis.success && analysis.follow_up_needed && analysis.follow_up_recommendations) {
        consultationForm.follow_up_notes = analysis.follow_up_recommendations;
    }
};

const patientAge = computed(() => {
    if (!props.patient.date_of_birth) return 'N/A';
    const birthDate = new Date(props.patient.date_of_birth);
    const ageDiff = Date.now() - birthDate.getTime();
    const ageDate = new Date(ageDiff);
    return Math.abs(ageDate.getUTCFullYear() - 1970);
});

const formatTime = (date: Date | null) => {
    if (!date) return '';
    return date.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
};

// Start auto-save on mount
import { onMounted, onUnmounted } from 'vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

onMounted(() => {
    startAutoSave();
});

onUnmounted(() => {
    if (autoSaveInterval.value) {
        clearInterval(autoSaveInterval.value);
    }
});
</script>

<template>
    <Head :title="`Consultation - ${patient.first_name} ${patient.last_name}`" />

    <div class="min-h-screen bg-background p-4 md:p-6 lg:p-8">
        <!-- Header -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Consultation en cours</h1>
                <p class="text-muted-foreground">Commencée à {{ new Date(consultation.started_at).toLocaleTimeString('fr-FR') }}</p>
            </div>
            <div class="flex items-center gap-3">
                <div v-if="lastSaved" class="flex items-center gap-2 text-sm text-muted-foreground">
                    <Save class="h-4 w-4" />
                    Sauvegardé à {{ formatTime(lastSaved) }}
                </div>
                <Button @click="saveConsultation" variant="outline" :disabled="consultationForm.processing">
                    <Save class="mr-2 h-4 w-4" />
                    Sauvegarder
                </Button>
                <Button @click="completeConsultation" :disabled="consultationForm.processing">
                    <CheckCircle2 class="mr-2 h-4 w-4" />
                    Terminer
                </Button>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <!-- Main Content - Consultation Notes -->
            <div class="space-y-6 lg:col-span-2">
                <!-- Patient Info Card -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <User class="h-5 w-5" />
                            Patient
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <p class="text-2xl font-semibold">{{ patient.first_name }} {{ patient.last_name }}</p>
                                <p class="text-muted-foreground">{{ patientAge }} ans • {{ patient.gender === 'male' ? 'Homme' : 'Femme' }}</p>
                                <p class="mt-1 text-sm text-muted-foreground">{{ patient.user.email }}</p>
                            </div>
                            <div>
                                <p class="text-sm">
                                    <strong>{{ $t('ui.admin.appointments.appointment') }}:</strong> {{ appointment.appointmentType.name }}
                                </p>
                                <p class="text-sm"><strong>Date:</strong> {{ new Date(appointment.appointment_date).toLocaleDateString('fr-FR') }}</p>
                                <p class="text-sm">
                                    <strong>Heure:</strong> {{ appointment.timeSlot.start_time }} - {{ appointment.timeSlot.end_time }}
                                </p>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Vital Signs -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Activity class="h-5 w-5" />
                            Signes vitaux
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="grid gap-4 md:grid-cols-3">
                            <div>
                                <Label>Tension artérielle</Label>
                                <Input v-model="consultationForm.vital_signs.blood_pressure" placeholder="120/80" />
                            </div>
                            <div>
                                <Label>Température (°C)</Label>
                                <Input v-model="consultationForm.vital_signs.temperature" type="number" step="0.1" placeholder="37.0" />
                            </div>
                            <div>
                                <Label>Fréquence cardiaque</Label>
                                <Input v-model="consultationForm.vital_signs.heart_rate" type="number" placeholder="75" />
                            </div>
                            <div>
                                <Label>Poids (kg)</Label>
                                <Input v-model="consultationForm.vital_signs.weight" type="number" step="0.1" placeholder="70.0" />
                            </div>
                            <div>
                                <Label>Taille (cm)</Label>
                                <Input v-model="consultationForm.vital_signs.height" type="number" placeholder="170" />
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Consultation Notes -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Stethoscope class="h-5 w-5" />
                            Notes de consultation
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div>
                            <Label>Motif de consultation</Label>
                            <Textarea v-model="consultationForm.chief_complaint" placeholder="Raison de la visite..." rows="2" />
                        </div>

                        <div>
                            <Label>Symptômes</Label>
                            <Textarea v-model="consultationForm.symptoms" placeholder="Description des symptômes..." rows="3" />
                        </div>

                        <div>
                            <Label>Diagnostic <span class="text-destructive">*</span></Label>
                            <Textarea v-model="consultationForm.diagnosis" placeholder="Diagnostic principal..." rows="3" />
                        </div>

                        <div>
                            <Label>Plan de traitement</Label>
                            <Textarea v-model="consultationForm.treatment_plan" placeholder="Traitement prescrit, recommandations..." rows="4" />
                        </div>

                        <div>
                            <Label>Notes privées</Label>
                            <Textarea v-model="consultationForm.notes" placeholder="Notes personnelles (non visibles au patient)..." rows="3" />
                        </div>

                        <div>
                            <Label>Notes prescriptions</Label>
                            <Textarea
                                v-model="consultationForm.prescriptions_notes"
                                placeholder="Médicaments à prescrire, instructions..."
                                rows="3"
                            />
                        </div>

                        <div>
                            <Label>Notes de suivi</Label>
                            <Textarea
                                v-model="consultationForm.follow_up_notes"
                                :placeholder="$t('ui.admin.appointments.follow_up_placeholder')"
                                rows="3"
                            />
                        </div>

                        <div>
                            <Label>Prochain rendez-vous suggéré</Label>
                            <Input v-model="consultationForm.next_appointment_date" type="date" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Medical Image Analysis (AI) -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Scan class="h-5 w-5" />
                            Analyse d'Images Médicales par IA
                        </CardTitle>
                        <CardDescription>
                            Téléversez une radiographie, échographie, scanner ou IRM pour une analyse assistée par intelligence artificielle
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <MedicalImageUpload
                            :consultation-id="consultation.id"
                            :patient-id="patient.id"
                            :on-analysis-complete="handleAnalysisComplete"
                        >
                            <template #result="{ analysis }">
                                <div v-if="analysis" class="mt-6">
                                    <Separator class="mb-6" />
                                    <ImageAnalysisResults :analysis="analysis" />
                                </div>
                            </template>
                        </MedicalImageUpload>
                    </CardContent>
                </Card>
            </div>

            <!-- Sidebar - Quick Actions & Messages -->
            <div class="space-y-6">
                <!-- Quick Actions -->
                <Card>
                    <CardHeader>
                        <CardTitle>Actions rapides</CardTitle>
                        <CardDescription>Envoyer une demande à la secrétaire</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-2">
                        <Button @click="quickMessage('prescription')" variant="outline" class="w-full justify-start">
                            <Pill class="mr-2 h-4 w-4" />
                            {{ $t('ui.consultation.prescription') }}
                        </Button>
                        <Button @click="quickMessage('appointment')" variant="outline" class="w-full justify-start">
                            <Calendar class="mr-2 h-4 w-4" />
                            {{ $t('ui.admin.appointments.new_appt') }}
                        </Button>
                        <Button @click="quickMessage('certificate')" variant="outline" class="w-full justify-start">
                            <FileText class="mr-2 h-4 w-4" />
                            {{ $t('ui.consultation.certificate') }}
                        </Button>
                        <Button @click="quickMessage('urgent')" variant="outline" class="w-full justify-start text-destructive">
                            <ClipboardList class="mr-2 h-4 w-4" />
                            Urgent
                        </Button>
                    </CardContent>
                </Card>

                <!-- Message Panel -->
                <Card v-if="showMessagePanel">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Send class="h-5 w-5" />
                            Message à la secrétaire
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div>
                            <Label>Destinataire</Label>
                            <Select v-model="messageForm.to_user_id">
                                <SelectTrigger>
                                    <SelectValue placeholder="Toutes les secrétaires" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="secretary in secretaries" :key="secretary.id" :value="secretary.id">
                                        {{ secretary.name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <div>
                            <Label>Type</Label>
                            <Select v-model="messageForm.type">
                                <SelectTrigger>
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="general">Général</SelectItem>
                                    <SelectItem value="prescription">{{ $t('ui.consultation.prescription') }}</SelectItem>
                                    <SelectItem value="appointment">{{ $t('ui.admin.appointments.appointment') }}</SelectItem>
                                    <SelectItem value="certificate">{{ $t('ui.consultation.certificate') }}</SelectItem>
                                    <SelectItem value="urgent">Urgent</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <div>
                            <Label>Priorité</Label>
                            <Select v-model="messageForm.priority">
                                <SelectTrigger>
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="low">Basse</SelectItem>
                                    <SelectItem value="normal">Normale</SelectItem>
                                    <SelectItem value="high">Haute</SelectItem>
                                    <SelectItem value="urgent">Urgente</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <div>
                            <Label>Sujet</Label>
                            <Input v-model="messageForm.subject" placeholder="Sujet du message..." />
                        </div>

                        <div>
                            <Label>Message</Label>
                            <Textarea v-model="messageForm.message" placeholder="Détails de la demande..." rows="4" />
                        </div>

                        <div class="flex gap-2">
                            <Button @click="sendMessage" :disabled="messageForm.processing" class="flex-1">
                                <Send class="mr-2 h-4 w-4" />
                                Envoyer
                            </Button>
                            <Button @click="showMessagePanel = false" variant="outline"> Annuler </Button>
                        </div>
                    </CardContent>
                </Card>

                <!-- Recent Messages -->
                <Card v-if="recentMessages.length > 0">
                    <CardHeader>
                        <CardTitle>Messages récents</CardTitle>
                        <CardDescription>Pour ce patient</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div v-for="msg in recentMessages" :key="msg.id" class="rounded-lg border p-3">
                            <div class="flex items-start justify-between">
                                <p class="text-sm font-medium">{{ msg.subject }}</p>
                                <Badge :variant="msg.priority === 'urgent' ? 'destructive' : 'secondary'" class="text-xs">
                                    {{ msg.priority }}
                                </Badge>
                            </div>
                            <p class="mt-1 text-sm text-muted-foreground">{{ msg.message }}</p>
                            <p class="mt-2 text-xs text-muted-foreground">
                                {{ new Date(msg.created_at).toLocaleString('fr-FR') }}
                            </p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Patient History Summary -->
                <Card>
                    <CardHeader>
                        <CardTitle>Historique récent</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div>
                            <p class="text-sm font-medium">Dossiers médicaux</p>
                            <p class="text-2xl font-bold">{{ patient.medicalRecords.length }}</p>
                        </div>
                        <Separator />
                        <div>
                            <p class="text-sm font-medium">{{ $t('ui.nav.prescriptions') }}</p>
                            <p class="text-2xl font-bold">{{ patient.prescriptions.length }}</p>
                        </div>
                        <Separator />
                        <div>
                            <p class="text-sm font-medium">{{ $t('ui.nav.appointments') }}</p>
                            <p class="text-2xl font-bold">{{ patient.appointments.length }}</p>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </div>
</template>
