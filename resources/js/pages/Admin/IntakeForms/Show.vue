<script setup lang="ts">
import { Accordion, AccordionContent, AccordionItem, AccordionTrigger } from '@/components/ui/accordion';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Briefcase, CheckCircle, FileText, Heart, Phone, Shield, User, XCircle } from 'lucide-vue-next';
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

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
                    <Button variant="ghost" size="sm" @click="router.visit(route('admin.intake-forms.index'))">
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">{{ form.first_name }} {{ form.last_name }}</h1>
                        <p class="mt-1 text-muted-foreground">Formulaire #{{ form.id }} - Reçu le {{ formatDate(form.created_at) }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <Badge :variant="getStatusColor(form.status) as any" class="px-3 py-1 text-sm">
                        {{ t(`ui.intake_forms.status.${form.status}`) }}
                    </Badge>
                    <Badge :variant="form.is_completed ? 'success' : 'secondary'" class="px-3 py-1 text-sm">
                        {{ form.is_completed ? t('ui.intake_forms.show.completed') : t('ui.intake_forms.show.not_completed') }}
                    </Badge>
                </div>
            </div>

            <!-- Actions (si pending) -->
            <Card
                v-if="form.status === 'pending' && form.is_completed"
                class="border-orange-200 bg-orange-50 dark:border-orange-800 dark:bg-orange-950"
            >
                <CardHeader>
                    <CardTitle class="text-orange-900 dark:text-orange-100">{{ t('ui.intake_forms.show.action_required') }}</CardTitle>
                    <CardDescription class="text-orange-800 dark:text-orange-200">
                        {{ t('ui.intake_forms.show.action_description') }}
                    </CardDescription>
                </CardHeader>
                <CardContent class="flex gap-3">
                    <Button @click="showApproveDialog = true" class="flex-1">
                        <CheckCircle class="mr-2 h-4 w-4" />
                        {{ t('ui.intake_forms.show.approve_create') }}
                    </Button>
                    <Button variant="destructive" @click="showRejectDialog = true" class="flex-1">
                        <XCircle class="mr-2 h-4 w-4" />
                        {{ t('ui.intake_forms.show.reject_form') }}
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
                            {{ t('ui.intake_forms.personal_info.title') }}
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label class="text-muted-foreground">{{ t('ui.intake_forms.personal_info.first_name') }}</Label>
                                <p class="font-medium">{{ form.first_name }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">{{ t('ui.intake_forms.personal_info.last_name') }}</Label>
                                <p class="font-medium">{{ form.last_name }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">{{ t('ui.intake_forms.personal_info.date_of_birth') }}</Label>
                                <p class="font-medium">{{ formatDate(form.date_of_birth) }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">{{ t('ui.intake_forms.personal_info.gender') }}</Label>
                                <p class="font-medium">{{ form.gender || t('ui.intake_forms.not_specified') }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">{{ t('ui.intake_forms.personal_info.email') }}</Label>
                                <p class="font-medium">{{ form.email || t('ui.intake_forms.not_provided') }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">{{ t('ui.intake_forms.personal_info.phone') }}</Label>
                                <p class="font-medium">{{ form.phone }}</p>
                            </div>
                        </div>
                        <div v-if="form.address">
                            <Label class="text-muted-foreground">{{ t('ui.intake_forms.personal_info.address') }}</Label>
                            <p class="font-medium">
                                {{ form.address }}<br />
                                {{ form.postal_code }} {{ form.city }}<br />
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
                            {{ t('ui.intake_forms.medical_info.title') }}
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div v-if="form.blood_type">
                            <Label class="text-muted-foreground">{{ t('ui.intake_forms.medical_info.blood_type') }}</Label>
                            <p class="font-medium">{{ form.blood_type }}</p>
                        </div>
                        <div v-if="form.allergies">
                            <Label class="text-muted-foreground">{{ t('ui.intake_forms.medical_info.allergies') }}</Label>
                            <p class="whitespace-pre-wrap font-medium">{{ form.allergies }}</p>
                        </div>
                        <div v-if="form.current_medications">
                            <Label class="text-muted-foreground">{{ t('ui.intake_forms.medical_info.current_medications') }}</Label>
                            <p class="whitespace-pre-wrap font-medium">{{ form.current_medications }}</p>
                        </div>
                        <div v-if="form.chronic_conditions">
                            <Label class="text-muted-foreground">{{ t('ui.intake_forms.medical_info.chronic_conditions') }}</Label>
                            <p class="whitespace-pre-wrap font-medium">{{ form.chronic_conditions }}</p>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Detailed Medical History -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <FileText class="h-5 w-5" />
                        {{ t('ui.intake_forms.history.title') }}
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <Accordion type="single" collapsible class="w-full">
                        <AccordionItem value="medical-history" v-if="form.medical_history && form.medical_history.length > 0">
                            <AccordionTrigger>{{ t('ui.intake_forms.history.medical') }} ({{ form.medical_history.length }})</AccordionTrigger>
                            <AccordionContent>
                                <ul class="space-y-2">
                                    <li v-for="(item, index) in form.medical_history" :key="index" class="flex justify-between border-b pb-2">
                                        <span>{{ item.condition }}</span>
                                        <span class="text-muted-foreground">{{ item.year || t('ui.intake_forms.not_specified') }}</span>
                                    </li>
                                </ul>
                            </AccordionContent>
                        </AccordionItem>

                        <AccordionItem value="surgical-history" v-if="form.surgical_history && form.surgical_history.length > 0">
                            <AccordionTrigger>{{ t('ui.intake_forms.history.surgical') }} ({{ form.surgical_history.length }})</AccordionTrigger>
                            <AccordionContent>
                                <ul class="space-y-2">
                                    <li v-for="(item, index) in form.surgical_history" :key="index" class="flex justify-between border-b pb-2">
                                        <span>{{ item.procedure }}</span>
                                        <span class="text-muted-foreground">{{ item.year || t('ui.intake_forms.not_specified') }}</span>
                                    </li>
                                </ul>
                            </AccordionContent>
                        </AccordionItem>

                        <AccordionItem value="family-history" v-if="form.family_history && form.family_history.length > 0">
                            <AccordionTrigger>{{ t('ui.intake_forms.history.family') }} ({{ form.family_history.length }})</AccordionTrigger>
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
                    <CardTitle>{{ t('ui.intake_forms.consultation.title') }}</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div v-if="form.chief_complaint">
                        <Label class="text-muted-foreground">{{ t('ui.intake_forms.consultation.chief_complaint') }}</Label>
                        <p class="mt-1 font-medium">{{ form.chief_complaint }}</p>
                    </div>
                    <div v-if="form.symptoms">
                        <Label class="text-muted-foreground">{{ t('ui.intake_forms.consultation.symptoms') }}</Label>
                        <p class="mt-1 whitespace-pre-wrap font-medium">{{ form.symptoms }}</p>
                    </div>
                    <div v-if="form.symptoms_start_date">
                        <Label class="text-muted-foreground">{{ t('ui.intake_forms.consultation.symptoms_start') }}</Label>
                        <p class="mt-1 font-medium">{{ formatDate(form.symptoms_start_date) }}</p>
                    </div>
                </CardContent>
            </Card>

            <!-- Lifestyle & Emergency Contact -->
            <div class="grid gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Briefcase class="h-5 w-5" />
                            {{ t('ui.intake_forms.lifestyle.title') }}
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div v-if="form.occupation">
                            <Label class="text-muted-foreground">{{ t('ui.intake_forms.lifestyle.occupation') }}</Label>
                            <p class="font-medium">{{ form.occupation }}</p>
                        </div>
                        <div v-if="form.smoking_status">
                            <Label class="text-muted-foreground">{{ t('ui.intake_forms.lifestyle.smoking') }}</Label>
                            <p class="font-medium">
                                {{
                                    form.smoking_status === 'never'
                                        ? t('ui.intake_forms.lifestyle.smoking_never')
                                        : form.smoking_status === 'former'
                                          ? t('ui.intake_forms.lifestyle.smoking_former')
                                          : t('ui.intake_forms.lifestyle.smoking_current')
                                }}
                            </p>
                        </div>
                        <div v-if="form.alcohol_consumption">
                            <Label class="text-muted-foreground">{{ t('ui.intake_forms.lifestyle.alcohol') }}</Label>
                            <p class="font-medium">
                                {{
                                    form.alcohol_consumption === 'never'
                                        ? t('ui.intake_forms.lifestyle.alcohol_never')
                                        : form.alcohol_consumption === 'occasional'
                                          ? t('ui.intake_forms.lifestyle.alcohol_occasional')
                                          : form.alcohol_consumption === 'regular'
                                            ? t('ui.intake_forms.lifestyle.alcohol_regular')
                                            : t('ui.intake_forms.lifestyle.alcohol_heavy')
                                }}
                            </p>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Phone class="h-5 w-5" />
                            {{ t('ui.intake_forms.emergency.title') }}
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div v-if="form.emergency_contact_name">
                            <Label class="text-muted-foreground">{{ t('ui.intake_forms.emergency.name') }}</Label>
                            <p class="font-medium">{{ form.emergency_contact_name }}</p>
                        </div>
                        <div v-if="form.emergency_contact_phone">
                            <Label class="text-muted-foreground">{{ t('ui.intake_forms.emergency.phone') }}</Label>
                            <p class="font-medium">{{ form.emergency_contact_phone }}</p>
                        </div>
                        <div v-if="form.emergency_contact_relationship">
                            <Label class="text-muted-foreground">{{ t('ui.intake_forms.emergency.relationship') }}</Label>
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
                        {{ t('ui.intake_forms.gdpr.title') }}
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-3">
                    <div class="flex items-center gap-2">
                        <Checkbox :checked="form.gdpr_consent" disabled />
                        <Label>{{ t('ui.intake_forms.gdpr.consent') }}</Label>
                    </div>
                    <div class="flex items-center gap-2">
                        <Checkbox :checked="form.data_sharing_consent" disabled />
                        <Label>{{ t('ui.intake_forms.gdpr.data_sharing') }}</Label>
                    </div>
                    <div class="border-t pt-4 text-sm text-muted-foreground">
                        <p>IP: {{ form.ip_address || t('ui.intake_forms.na') }}</p>
                        <p>User Agent: {{ form.user_agent || t('ui.intake_forms.na') }}</p>
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Approve Dialog -->
        <Dialog v-model:open="showApproveDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ t('ui.intake_forms.approve_dialog.title') }}</DialogTitle>
                    <DialogDescription>{{ t('ui.intake_forms.approve_dialog.description') }}</DialogDescription>
                </DialogHeader>

                <div class="space-y-4 py-4">
                    <div class="flex items-center space-x-2">
                        <Checkbox id="create_account" v-model:checked="approveForm.create_patient_account" />
                        <Label for="create_account" class="text-sm font-normal">
                            {{ t('ui.intake_forms.approve_dialog.create_account') }}
                        </Label>
                    </div>

                    <div class="space-y-2">
                        <Label for="notes">{{ t('ui.intake_forms.approve_dialog.notes_label') }}</Label>
                        <Textarea
                            id="notes"
                            v-model="approveForm.notes"
                            :placeholder="t('ui.intake_forms.approve_dialog.notes_placeholder')"
                            rows="3"
                        />
                    </div>
                </div>

                <DialogFooter>
                    <Button variant="outline" @click="showApproveDialog = false">{{ t('ui.intake_forms.approve_dialog.cancel') }}</Button>
                    <Button @click="handleApprove" :disabled="approveForm.processing">
                        {{ approveForm.processing ? t('ui.intake_forms.approve_dialog.processing') : t('ui.intake_forms.approve_dialog.approve') }}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>

        <!-- Reject Dialog -->
        <Dialog v-model:open="showRejectDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ t('ui.intake_forms.reject_dialog.title') }}</DialogTitle>
                    <DialogDescription>{{ t('ui.intake_forms.reject_dialog.description') }}</DialogDescription>
                </DialogHeader>

                <div class="space-y-4 py-4">
                    <div class="space-y-2">
                        <Label for="reason">{{ t('ui.intake_forms.reject_dialog.reason_label') }} *</Label>
                        <Textarea
                            id="reason"
                            v-model="rejectForm.reason"
                            :placeholder="t('ui.intake_forms.reject_dialog.reason_placeholder')"
                            rows="4"
                            required
                        />
                        <p class="text-sm text-muted-foreground">{{ t('ui.intake_forms.reject_dialog.reason_note') }}</p>
                    </div>
                </div>

                <DialogFooter>
                    <Button variant="outline" @click="showRejectDialog = false">{{ t('ui.intake_forms.reject_dialog.cancel') }}</Button>
                    <Button variant="destructive" @click="handleReject" :disabled="rejectForm.processing || !rejectForm.reason">
                        {{ rejectForm.processing ? t('ui.intake_forms.reject_dialog.processing') : t('ui.intake_forms.reject_dialog.reject') }}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
