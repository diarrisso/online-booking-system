<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogDescription, DialogFooter, DialogHeader, DialogScrollContentFullWidth, DialogTitle } from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';
import { Separator } from '@/components/ui/separator';
import { Textarea } from '@/components/ui/textarea';
import { useI18n } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { AlertCircle, ArrowLeft, Calendar, Clock, Edit, LogOut, Receipt, User } from 'lucide-vue-next';
import { ref } from 'vue';

const { t: $t } = useI18n();

interface Hospitalization {
    id: number;
    patient: {
        id: number;
        user: {
            name: string;
            email: string;
        };
    };
    room: {
        room_number: string;
        room_type: string;
        department: {
            name: string;
        };
    };
    admitting_doctor: {
        user: {
            name: string;
        };
    };
    attending_doctor: {
        user: {
            name: string;
        };
    };
    admission_datetime: string;
    discharge_datetime: string | null;
    expected_discharge_date: string | null;
    admission_type: string;
    admission_reason: string;
    diagnosis: string | null;
    treatment_plan: string | null;
    status: 'admitted' | 'in_care' | 'discharge_pending' | 'discharged' | 'transferred';
    isolation_required: boolean;
    special_requirements: string | null;
    discharge_summary: string | null;
    follow_up_instructions: string | null;
    medications_prescribed: string | null;
    total_days: number | null;
    total_cost: number | null;
    invoice: {
        id: number;
        invoice_number: string;
        total_amount: number;
    } | null;
}

interface Props {
    hospitalization: Hospitalization;
}

const props = defineProps<Props>();

const showDischargeModal = ref(false);

const dischargeForm = useForm({
    discharge_datetime: new Date().toISOString().slice(0, 16),
    discharge_type: 'normal' as 'normal' | 'ama' | 'transferred' | 'deceased',
    discharge_summary: '',
    follow_up_instructions: '',
    medications_prescribed: '',
    generate_invoice: true,
});

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const formatDateOnly = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const getStatusColor = (status: string) => {
    const colors: Record<string, string> = {
        admitted: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
        in_care: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        discharge_pending: 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200',
        discharged: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        transferred: 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
    };
    return colors[status] || 'bg-gray-100 text-gray-800';
};

const getStatusLabel = (status: string) => {
    const labels: Record<string, string> = {
        admitted: $t('ui.hospitalizations.status_labels.admitted'),
        in_care: $t('ui.hospitalizations.status_labels.in_care'),
        discharge_pending: $t('ui.hospitalizations.status_labels.discharge_pending'),
        discharged: $t('ui.hospitalizations.status_labels.discharged'),
        transferred: $t('ui.hospitalizations.status_labels.transferred'),
    };
    return labels[status] || status;
};

const getAdmissionTypeLabel = (type: string) => {
    const labels: Record<string, string> = {
        emergency: $t('ui.hospitalizations.admission_types.emergency'),
        scheduled: $t('ui.hospitalizations.admission_types.scheduled'),
        transfer: $t('ui.hospitalizations.admission_types.transfer'),
        observation: $t('ui.hospitalizations.admission_types.observation'),
    };
    return labels[type] || type;
};

const getDischargeTypeLabel = (type: string) => {
    const labels: Record<string, string> = {
        normal: $t('ui.hospitalizations.discharge_types.normal'),
        ama: $t('ui.hospitalizations.discharge_types.ama'),
        transferred: $t('ui.hospitalizations.discharge_types.transferred'),
        deceased: $t('ui.hospitalizations.discharge_types.deceased'),
    };
    return labels[type] || type;
};

const calculateStayDuration = () => {
    const start = new Date(props.hospitalization.admission_datetime);
    const end = props.hospitalization.discharge_datetime ? new Date(props.hospitalization.discharge_datetime) : new Date();
    return Math.floor((end.getTime() - start.getTime()) / (1000 * 60 * 60 * 24));
};

const goBack = () => {
    router.visit(route('admin.hospitalizations.index'));
};

const editHospitalization = () => {
    router.visit(route('admin.hospitalizations.edit', props.hospitalization.id));
};

const openDischargeModal = () => {
    showDischargeModal.value = true;
};

const submitDischarge = () => {
    dischargeForm.post(route('admin.hospitalizations.discharge', props.hospitalization.id), {
        onSuccess: () => {
            showDischargeModal.value = false;
        },
    });
};

const viewInvoice = () => {
    if (props.hospitalization.invoice) {
        router.visit(route('admin.invoices.show', props.hospitalization.invoice.id));
    }
};
</script>

<template>
    <Head :title="`${$t('ui.hospitalizations.hospitalization')} - ${hospitalization.patient.user.name}`" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <Button @click="goBack" variant="ghost" size="sm">
                            <ArrowLeft class="h-4 w-4" />
                        </Button>
                        <h1 class="text-3xl font-bold tracking-tight">{{ $t('ui.hospitalizations.hospitalization_details') }}</h1>
                    </div>
                    <p class="text-muted-foreground">{{ hospitalization.patient.user.name }}</p>
                </div>
                <div class="flex gap-2">
                    <Button v-if="hospitalization.invoice" @click="viewInvoice" variant="outline">
                        <Receipt class="mr-2 h-4 w-4" />
                        {{ $t('ui.hospitalizations.view_invoice') }}
                    </Button>
                    <Button
                        v-if="hospitalization.status === 'admitted' || hospitalization.status === 'in_care'"
                        @click="editHospitalization"
                        variant="outline"
                    >
                        <Edit class="mr-2 h-4 w-4" />
                        {{ $t('ui.actions.edit') }}
                    </Button>
                    <Button
                        v-if="hospitalization.status === 'admitted' || hospitalization.status === 'in_care'"
                        @click="openDischargeModal"
                        variant="default"
                    >
                        <LogOut class="mr-2 h-4 w-4" />
                        {{ $t('ui.hospitalizations.proceed_to_discharge') }}
                    </Button>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                <!-- Main Information -->
                <div class="space-y-6 md:col-span-2">
                    <!-- Patient & Status -->
                    <Card>
                        <CardHeader>
                            <div class="flex items-center justify-between">
                                <CardTitle>{{ $t('ui.hospitalizations.patient_info') }}</CardTitle>
                                <Badge :class="getStatusColor(hospitalization.status)">
                                    {{ getStatusLabel(hospitalization.status) }}
                                </Badge>
                            </div>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="grid gap-4 md:grid-cols-2">
                                <div>
                                    <Label class="text-muted-foreground">{{ $t('ui.hospitalizations.patient') }}</Label>
                                    <div class="flex items-center gap-2 font-medium">
                                        <User class="h-4 w-4 text-muted-foreground" />
                                        {{ hospitalization.patient.user.name }}
                                    </div>
                                </div>
                                <div>
                                    <Label class="text-muted-foreground">{{ $t('ui.labels.email') }}</Label>
                                    <p class="font-medium">{{ hospitalization.patient.user.email }}</p>
                                </div>
                            </div>

                            <Separator />

                            <div class="grid gap-4 md:grid-cols-2">
                                <div>
                                    <Label class="text-muted-foreground">{{ $t('ui.hospitalizations.admission_date') }}</Label>
                                    <div class="flex items-center gap-2 font-medium">
                                        <Calendar class="h-4 w-4 text-muted-foreground" />
                                        {{ formatDate(hospitalization.admission_datetime) }}
                                    </div>
                                </div>
                                <div>
                                    <Label class="text-muted-foreground">{{ $t('ui.hospitalizations.length_of_stay') }}</Label>
                                    <div class="flex items-center gap-2 font-medium">
                                        <Clock class="h-4 w-4 text-muted-foreground" />
                                        {{ calculateStayDuration() }} {{ $t('ui.hospitalizations.days') }}
                                    </div>
                                </div>
                            </div>

                            <div v-if="hospitalization.expected_discharge_date" class="grid gap-4 md:grid-cols-2">
                                <div>
                                    <Label class="text-muted-foreground">{{ $t('ui.hospitalizations.expected_discharge_date') }}</Label>
                                    <p class="font-medium">{{ formatDateOnly(hospitalization.expected_discharge_date) }}</p>
                                </div>
                            </div>

                            <div v-if="hospitalization.discharge_datetime">
                                <Label class="text-muted-foreground">{{ $t('ui.hospitalizations.actual_discharge_date') }}</Label>
                                <p class="font-medium">{{ formatDate(hospitalization.discharge_datetime) }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Medical Information -->
                    <Card>
                        <CardHeader>
                            <CardTitle>{{ $t('ui.hospitalizations.medical_information') }}</CardTitle>
                            <CardDescription>{{ $t('ui.hospitalizations.diagnosis_and_treatment') }}</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div>
                                <Label class="text-muted-foreground">{{ $t('ui.hospitalizations.admission_type') }}</Label>
                                <p class="font-medium">{{ getAdmissionTypeLabel(hospitalization.admission_type) }}</p>
                            </div>

                            <div>
                                <Label class="text-muted-foreground">{{ $t('ui.hospitalizations.admission_reason') }}</Label>
                                <p class="whitespace-pre-wrap">{{ hospitalization.admission_reason }}</p>
                            </div>

                            <div v-if="hospitalization.diagnosis">
                                <Label class="text-muted-foreground">{{ $t('ui.hospitalizations.diagnosis') }}</Label>
                                <p class="whitespace-pre-wrap">{{ hospitalization.diagnosis }}</p>
                            </div>

                            <div v-if="hospitalization.treatment_plan">
                                <Label class="text-muted-foreground">{{ $t('ui.hospitalizations.treatment_plan') }}</Label>
                                <p class="whitespace-pre-wrap">{{ hospitalization.treatment_plan }}</p>
                            </div>

                            <div v-if="hospitalization.isolation_required" class="rounded-md bg-orange-50 p-4 dark:bg-orange-900/20">
                                <div class="flex items-center gap-2 text-orange-800 dark:text-orange-200">
                                    <AlertCircle class="h-5 w-5" />
                                    <span class="font-medium">{{ $t('ui.hospitalizations.isolation_required') }}</span>
                                </div>
                            </div>

                            <div v-if="hospitalization.special_requirements">
                                <Label class="text-muted-foreground">{{ $t('ui.hospitalizations.special_requirements') }}</Label>
                                <p class="whitespace-pre-wrap">{{ hospitalization.special_requirements }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Discharge Information -->
                    <Card v-if="hospitalization.status === 'discharged'">
                        <CardHeader>
                            <CardTitle>{{ $t('ui.hospitalizations.discharge_information') }}</CardTitle>
                            <CardDescription>{{ $t('ui.hospitalizations.discharge_summary_and_followup') }}</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div v-if="hospitalization.discharge_summary">
                                <Label class="text-muted-foreground">{{ $t('ui.hospitalizations.discharge_summary') }}</Label>
                                <p class="whitespace-pre-wrap">{{ hospitalization.discharge_summary }}</p>
                            </div>

                            <div v-if="hospitalization.follow_up_instructions">
                                <Label class="text-muted-foreground">{{ $t('ui.hospitalizations.follow_up_instructions') }}</Label>
                                <p class="whitespace-pre-wrap">{{ hospitalization.follow_up_instructions }}</p>
                            </div>

                            <div v-if="hospitalization.medications_prescribed">
                                <Label class="text-muted-foreground">{{ $t('ui.hospitalizations.medications_prescribed') }}</Label>
                                <p class="whitespace-pre-wrap">{{ hospitalization.medications_prescribed }}</p>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Room & Location -->
                    <Card>
                        <CardHeader>
                            <CardTitle>{{ $t('ui.hospitalizations.room_and_location') }}</CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div>
                                <Label class="text-muted-foreground">{{ $t('ui.hospitalizations.department') }}</Label>
                                <p class="font-medium">{{ hospitalization.room.department.name }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">{{ $t('ui.hospitalizations.room') }}</Label>
                                <p class="font-mono text-lg font-bold">{{ hospitalization.room.room_number }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">{{ $t('ui.labels.type') }}</Label>
                                <p class="font-medium">{{ hospitalization.room.room_type }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Medical Staff -->
                    <Card>
                        <CardHeader>
                            <CardTitle>{{ $t('ui.hospitalizations.medical_team') }}</CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div>
                                <Label class="text-muted-foreground">{{ $t('ui.hospitalizations.admitting_doctor') }}</Label>
                                <p class="font-medium">Dr. {{ hospitalization.admitting_doctor.user.name }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">{{ $t('ui.hospitalizations.attending_doctor') }}</Label>
                                <p class="font-medium">Dr. {{ hospitalization.attending_doctor.user.name }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Cost Information -->
                    <Card v-if="hospitalization.total_cost">
                        <CardHeader>
                            <CardTitle>{{ $t('ui.hospitalizations.financial_information') }}</CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div>
                                <Label class="text-muted-foreground">{{ $t('ui.hospitalizations.total_cost') }}</Label>
                                <p class="text-2xl font-bold">{{ hospitalization.total_cost }} €</p>
                            </div>
                            <div v-if="hospitalization.invoice">
                                <Label class="text-muted-foreground">{{ $t('ui.hospitalizations.invoice') }}</Label>
                                <p class="font-medium">#{{ hospitalization.invoice.invoice_number }}</p>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>

        <!-- Discharge Modal -->
        <Dialog v-model:open="showDischargeModal">
            <DialogScrollContentFullWidth class="max-w-2xl">
                <form @submit.prevent="submitDischarge">
                    <DialogHeader>
                        <DialogTitle>{{ $t('ui.hospitalizations.discharge_patient') }}</DialogTitle>
                        <DialogDescription
                            >{{ $t('ui.hospitalizations.fill_discharge_info') }} {{ hospitalization.patient.user.name }}</DialogDescription
                        >
                    </DialogHeader>

                    <div class="space-y-4 py-4">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="discharge_datetime">{{ $t('ui.hospitalizations.discharge_datetime') }} *</Label>
                                <input
                                    id="discharge_datetime"
                                    v-model="dischargeForm.discharge_datetime"
                                    type="datetime-local"
                                    required
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                                    :class="{ 'border-red-500': dischargeForm.errors.discharge_datetime }"
                                />
                                <p v-if="dischargeForm.errors.discharge_datetime" class="text-sm text-red-500">
                                    {{ dischargeForm.errors.discharge_datetime }}
                                </p>
                            </div>

                            <div class="space-y-2">
                                <Label for="discharge_type">{{ $t('ui.hospitalizations.discharge_type') }} *</Label>
                                <select
                                    id="discharge_type"
                                    v-model="dischargeForm.discharge_type"
                                    required
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                                >
                                    <option value="normal">{{ getDischargeTypeLabel('normal') }}</option>
                                    <option value="ama">{{ getDischargeTypeLabel('ama') }}</option>
                                    <option value="transferred">{{ getDischargeTypeLabel('transferred') }}</option>
                                    <option value="deceased">{{ getDischargeTypeLabel('deceased') }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label for="discharge_summary">{{ $t('ui.hospitalizations.discharge_summary') }} *</Label>
                            <Textarea
                                id="discharge_summary"
                                v-model="dischargeForm.discharge_summary"
                                :placeholder="$t('ui.hospitalizations.discharge_summary_placeholder')"
                                rows="4"
                                required
                                :class="{ 'border-red-500': dischargeForm.errors.discharge_summary }"
                            />
                            <p v-if="dischargeForm.errors.discharge_summary" class="text-sm text-red-500">
                                {{ dischargeForm.errors.discharge_summary }}
                            </p>
                        </div>

                        <div class="space-y-2">
                            <Label for="follow_up_instructions">{{ $t('ui.hospitalizations.follow_up_instructions') }}</Label>
                            <Textarea
                                id="follow_up_instructions"
                                v-model="dischargeForm.follow_up_instructions"
                                :placeholder="$t('ui.hospitalizations.follow_up_instructions_placeholder')"
                                rows="3"
                            />
                        </div>

                        <div class="space-y-2">
                            <Label for="medications_prescribed">{{ $t('ui.hospitalizations.medications_prescribed') }}</Label>
                            <Textarea
                                id="medications_prescribed"
                                v-model="dischargeForm.medications_prescribed"
                                :placeholder="$t('ui.hospitalizations.medications_prescribed_placeholder')"
                                rows="3"
                            />
                        </div>

                        <div class="flex items-center space-x-2">
                            <input id="generate_invoice" v-model="dischargeForm.generate_invoice" type="checkbox" class="h-4 w-4" />
                            <Label for="generate_invoice" class="cursor-pointer font-normal">{{
                                $t('ui.hospitalizations.generate_invoice_automatically')
                            }}</Label>
                        </div>
                    </div>

                    <DialogFooter>
                        <Button @click="showDischargeModal = false" type="button" variant="outline" :disabled="dischargeForm.processing">
                            {{ $t('ui.actions.cancel') }}
                        </Button>
                        <Button type="submit" :disabled="dischargeForm.processing">
                            {{ dischargeForm.processing ? $t('ui.hospitalizations.processing') : $t('ui.hospitalizations.confirm_discharge') }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogScrollContentFullWidth>
        </Dialog>
    </AppLayout>
</template>
