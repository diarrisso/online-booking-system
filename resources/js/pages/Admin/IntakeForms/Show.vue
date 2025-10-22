<script setup lang="ts">
import { ref } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { Checkbox } from '@/components/ui/checkbox';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import {
    Accordion,
    AccordionContent,
    AccordionItem,
    AccordionTrigger,
} from '@/components/ui/accordion';
import { CheckCircle, XCircle, ArrowLeft, User, FileText, Heart, Briefcase, Phone, Shield } from 'lucide-vue-next';

interface Props {
    form: any;
}

const props = defineProps<Props>();

const showApproveDialog = ref(false);
const showRejectDialog = ref(false);

const approveForm = useForm({
    create_patient_account: true,
    notes: '',
});

const rejectForm = useForm({
    reason: '',
});

const handleApprove = () => {
    approveForm.post(route('admin.intake-forms.approve', props.form.id), {
        onSuccess: () => {
            showApproveDialog.value = false;
            router.visit(route('admin.intake-forms.index'));
        },
    });
};

const handleReject = () => {
    rejectForm.post(route('admin.intake-forms.reject', props.form.id), {
        onSuccess: () => {
            showRejectDialog.value = false;
            router.visit(route('admin.intake-forms.index'));
        },
    });
};

const getStatusColor = (status: string) => {
    const colors = {
        pending: 'warning',
        reviewed: 'secondary',
        approved: 'success',
        rejected: 'destructive',
    };
    return colors[status as keyof typeof colors] || 'secondary';
};

const formatDate = (dateString: string) => {
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleDateString('fr-FR', {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
    });
};
</script>

<template>
    <AppLayout>
        <Head :title="`Formulaire - ${form.first_name} ${form.last_name}`" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button
                        variant="ghost"
                        size="sm"
                        @click="router.visit(route('admin.intake-forms.index'))"
                    >
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">
                            {{ form.first_name }} {{ form.last_name }}
                        </h1>
                        <p class="text-muted-foreground mt-1">
                            Formulaire #{{ form.id }} - Reçu le {{ formatDate(form.created_at) }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <Badge :variant="getStatusColor(form.status) as any" class="text-sm px-3 py-1">
                        {{ form.status === 'pending' ? 'En attente' : form.status === 'approved' ? 'Approuvé' : form.status === 'rejected' ? 'Rejeté' : 'Révisé' }}
                    </Badge>
                    <Badge :variant="form.is_completed ? 'success' : 'secondary'" class="text-sm px-3 py-1">
                        {{ form.is_completed ? 'Complété' : 'Non complété' }}
                    </Badge>
                </div>
            </div>

            <!-- Actions (si pending) -->
            <Card v-if="form.status === 'pending' && form.is_completed" class="border-orange-200 bg-orange-50 dark:bg-orange-950 dark:border-orange-800">
                <CardHeader>
                    <CardTitle class="text-orange-900 dark:text-orange-100">
                        Action Requise
                    </CardTitle>
                    <CardDescription class="text-orange-800 dark:text-orange-200">
                        Ce formulaire attend votre révision. Veuillez l'approuver ou le rejeter.
                    </CardDescription>
                </CardHeader>
                <CardContent class="flex gap-3">
                    <Button
                        @click="showApproveDialog = true"
                        class="flex-1"
                    >
                        <CheckCircle class="mr-2 h-4 w-4" />
                        Approuver et Créer le Patient
                    </Button>
                    <Button
                        variant="destructive"
                        @click="showRejectDialog = true"
                        class="flex-1"
                    >
                        <XCircle class="mr-2 h-4 w-4" />
                        Rejeter le Formulaire
                    </Button>
                </CardContent>
            </Card>

            <!-- Information Sections -->
            <div class="grid gap-6 md:grid-cols-2">
                <!-- Personal Information -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <User class="h-5 w-5" />
                            Informations Personnelles
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label class="text-muted-foreground">Prénom</Label>
                                <p class="font-medium">{{ form.first_name }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">Nom</Label>
                                <p class="font-medium">{{ form.last_name }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">Date de naissance</Label>
                                <p class="font-medium">{{ formatDate(form.date_of_birth) }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">Genre</Label>
                                <p class="font-medium">{{ form.gender || 'Non spécifié' }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">Email</Label>
                                <p class="font-medium">{{ form.email || 'Non fourni' }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">Téléphone</Label>
                                <p class="font-medium">{{ form.phone }}</p>
                            </div>
                        </div>
                        <div v-if="form.address">
                            <Label class="text-muted-foreground">Adresse</Label>
                            <p class="font-medium">
                                {{ form.address }}<br>
                                {{ form.postal_code }} {{ form.city }}<br>
                                {{ form.country }}
                            </p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Medical Information -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Heart class="h-5 w-5" />
                            Informations Médicales
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div v-if="form.blood_type">
                            <Label class="text-muted-foreground">Groupe sanguin</Label>
                            <p class="font-medium">{{ form.blood_type }}</p>
                        </div>
                        <div v-if="form.allergies">
                            <Label class="text-muted-foreground">Allergies</Label>
                            <p class="font-medium whitespace-pre-wrap">{{ form.allergies }}</p>
                        </div>
                        <div v-if="form.current_medications">
                            <Label class="text-muted-foreground">Médicaments actuels</Label>
                            <p class="font-medium whitespace-pre-wrap">{{ form.current_medications }}</p>
                        </div>
                        <div v-if="form.chronic_conditions">
                            <Label class="text-muted-foreground">Maladies chroniques</Label>
                            <p class="font-medium whitespace-pre-wrap">{{ form.chronic_conditions }}</p>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Detailed Medical History -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <FileText class="h-5 w-5" />
                        Antécédents Détaillés
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <Accordion type="single" collapsible class="w-full">
                        <AccordionItem value="medical-history" v-if="form.medical_history && form.medical_history.length > 0">
                            <AccordionTrigger>Antécédents Médicaux ({{ form.medical_history.length }})</AccordionTrigger>
                            <AccordionContent>
                                <ul class="space-y-2">
                                    <li v-for="(item, index) in form.medical_history" :key="index" class="flex justify-between border-b pb-2">
                                        <span>{{ item.condition }}</span>
                                        <span class="text-muted-foreground">{{ item.year || 'Non spécifié' }}</span>
                                    </li>
                                </ul>
                            </AccordionContent>
                        </AccordionItem>

                        <AccordionItem value="surgical-history" v-if="form.surgical_history && form.surgical_history.length > 0">
                            <AccordionTrigger>Antécédents Chirurgicaux ({{ form.surgical_history.length }})</AccordionTrigger>
                            <AccordionContent>
                                <ul class="space-y-2">
                                    <li v-for="(item, index) in form.surgical_history" :key="index" class="flex justify-between border-b pb-2">
                                        <span>{{ item.procedure }}</span>
                                        <span class="text-muted-foreground">{{ item.year || 'Non spécifié' }}</span>
                                    </li>
                                </ul>
                            </AccordionContent>
                        </AccordionItem>

                        <AccordionItem value="family-history" v-if="form.family_history && form.family_history.length > 0">
                            <AccordionTrigger>Antécédents Familiaux ({{ form.family_history.length }})</AccordionTrigger>
                            <AccordionContent>
                                <ul class="space-y-2">
                                    <li v-for="(item, index) in form.family_history" :key="index" class="flex justify-between border-b pb-2">
                                        <span>{{ item.condition }}</span>
                                        <span class="text-muted-foreground">{{ item.relation }}</span>
                                    </li>
                                </ul>
                            </AccordionContent>
                        </AccordionItem>
                    </Accordion>
                </CardContent>
            </Card>

            <!-- Chief Complaint & Symptoms -->
            <Card v-if="form.chief_complaint || form.symptoms">
                <CardHeader>
                    <CardTitle>Motif de Consultation</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div v-if="form.chief_complaint">
                        <Label class="text-muted-foreground">Motif principal</Label>
                        <p class="font-medium mt-1">{{ form.chief_complaint }}</p>
                    </div>
                    <div v-if="form.symptoms">
                        <Label class="text-muted-foreground">Symptômes</Label>
                        <p class="font-medium mt-1 whitespace-pre-wrap">{{ form.symptoms }}</p>
                    </div>
                    <div v-if="form.symptoms_start_date">
                        <Label class="text-muted-foreground">Début des symptômes</Label>
                        <p class="font-medium mt-1">{{ formatDate(form.symptoms_start_date) }}</p>
                    </div>
                </CardContent>
            </Card>

            <!-- Lifestyle & Emergency Contact -->
            <div class="grid gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Briefcase class="h-5 w-5" />
                            Style de Vie
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div v-if="form.occupation">
                            <Label class="text-muted-foreground">Profession</Label>
                            <p class="font-medium">{{ form.occupation }}</p>
                        </div>
                        <div v-if="form.smoking_status">
                            <Label class="text-muted-foreground">Tabagisme</Label>
                            <p class="font-medium">{{ form.smoking_status === 'never' ? 'Jamais fumé' : form.smoking_status === 'former' ? 'Ancien fumeur' : 'Fumeur actuel' }}</p>
                        </div>
                        <div v-if="form.alcohol_consumption">
                            <Label class="text-muted-foreground">Alcool</Label>
                            <p class="font-medium">{{ form.alcohol_consumption === 'never' ? 'Jamais' : form.alcohol_consumption === 'occasional' ? 'Occasionnel' : form.alcohol_consumption === 'regular' ? 'Régulier' : 'Important' }}</p>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Phone class="h-5 w-5" />
                            Contact d'Urgence
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div v-if="form.emergency_contact_name">
                            <Label class="text-muted-foreground">Nom</Label>
                            <p class="font-medium">{{ form.emergency_contact_name }}</p>
                        </div>
                        <div v-if="form.emergency_contact_phone">
                            <Label class="text-muted-foreground">Téléphone</Label>
                            <p class="font-medium">{{ form.emergency_contact_phone }}</p>
                        </div>
                        <div v-if="form.emergency_contact_relationship">
                            <Label class="text-muted-foreground">Relation</Label>
                            <p class="font-medium">{{ form.emergency_contact_relationship }}</p>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- GDPR & Metadata -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Shield class="h-5 w-5" />
                        Consentements & Métadonnées
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-3">
                    <div class="flex items-center gap-2">
                        <Checkbox :checked="form.gdpr_consent" disabled />
                        <Label>Consentement RGPD</Label>
                    </div>
                    <div class="flex items-center gap-2">
                        <Checkbox :checked="form.data_sharing_consent" disabled />
                        <Label>Consentement de partage de données</Label>
                    </div>
                    <div class="pt-4 border-t text-sm text-muted-foreground">
                        <p>IP: {{ form.ip_address || 'N/A' }}</p>
                        <p>User Agent: {{ form.user_agent || 'N/A' }}</p>
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Approve Dialog -->
        <Dialog v-model:open="showApproveDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Approuver le Formulaire</DialogTitle>
                    <DialogDescription>
                        Confirmez l'approbation et la création du compte patient
                    </DialogDescription>
                </DialogHeader>

                <div class="space-y-4 py-4">
                    <div class="flex items-center space-x-2">
                        <Checkbox
                            id="create_account"
                            v-model:checked="approveForm.create_patient_account"
                        />
                        <Label for="create_account" class="text-sm font-normal">
                            Créer automatiquement le compte patient et le dossier médical
                        </Label>
                    </div>

                    <div class="space-y-2">
                        <Label for="notes">Notes internes (optionnel)</Label>
                        <Textarea
                            id="notes"
                            v-model="approveForm.notes"
                            placeholder="Ajoutez des notes pour référence future..."
                            rows="3"
                        />
                    </div>
                </div>

                <DialogFooter>
                    <Button variant="outline" @click="showApproveDialog = false">
                        Annuler
                    </Button>
                    <Button @click="handleApprove" :disabled="approveForm.processing">
                        {{ approveForm.processing ? 'Traitement...' : 'Approuver' }}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>

        <!-- Reject Dialog -->
        <Dialog v-model:open="showRejectDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Rejeter le Formulaire</DialogTitle>
                    <DialogDescription>
                        Veuillez indiquer la raison du rejet
                    </DialogDescription>
                </DialogHeader>

                <div class="space-y-4 py-4">
                    <div class="space-y-2">
                        <Label for="reason">Raison du rejet *</Label>
                        <Textarea
                            id="reason"
                            v-model="rejectForm.reason"
                            placeholder="Ex: Informations incomplètes, données incorrectes..."
                            rows="4"
                            required
                        />
                        <p class="text-sm text-muted-foreground">
                            Cette raison sera enregistrée dans le système
                        </p>
                    </div>
                </div>

                <DialogFooter>
                    <Button variant="outline" @click="showRejectDialog = false">
                        Annuler
                    </Button>
                    <Button
                        variant="destructive"
                        @click="handleReject"
                        :disabled="rejectForm.processing || !rejectForm.reason"
                    >
                        {{ rejectForm.processing ? 'Traitement...' : 'Rejeter' }}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
