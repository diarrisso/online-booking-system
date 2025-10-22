<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { ArrowLeft, Edit, Download, Trash2, Send } from 'lucide-vue-next';

interface Props {
    certificate: any;
}

const props = defineProps<Props>();

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

const getCertificateTypeLabel = (type: string) => {
    const types: Record<string, string> = {
        sick_leave: 'Arrêt de travail',
        fitness_to_work: 'Aptitude au travail',
        sports: 'Certificat sport',
        school: 'Certificat scolaire',
        disability: 'Invalidité',
        death: 'Décès',
        birth: 'Naissance',
        vaccination: 'Vaccination',
        general: 'Général',
        driving: 'Permis de conduire',
        travel: 'Voyage'
    };
    return types[type] || type;
};

const getStatusBadge = (status: string) => {
    const badges: Record<string, string> = {
        active: 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
        expired: 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300',
        amended: 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
        cancelled: 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400'
    };
    return badges[status] || 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300';
};

const deleteCertificate = () => {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce certificat médical ?')) {
        router.delete(route('admin.medical-certificates.destroy', props.certificate.id));
    }
};

const downloadPdf = () => {
    window.location.href = route('admin.medical-certificates.download', props.certificate.id);
};

const sendToEmployer = () => {
    router.post(route('admin.medical-certificates.send-employer', props.certificate.id));
};

const sendToInsurance = () => {
    router.post(route('admin.medical-certificates.send-insurance', props.certificate.id));
};
</script>

<template>
    <Head :title="`Certificat Médical ${certificate.certificate_number}`" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button
                        variant="outline"
                        size="sm"
                        @click="router.visit(route('admin.medical-certificates.index'))"
                    >
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">Certificat Médical</h1>
                        <p class="text-muted-foreground">{{ certificate.certificate_number }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Button variant="outline" @click="downloadPdf">
                        <Download class="mr-2 h-4 w-4" />
                        Télécharger PDF
                    </Button>
                    <Button
                        variant="outline"
                        @click="router.visit(route('admin.medical-certificates.edit', certificate.id))"
                    >
                        <Edit class="mr-2 h-4 w-4" />
                        Modifier
                    </Button>
                    <Button variant="destructive" @click="deleteCertificate">
                        <Trash2 class="mr-2 h-4 w-4" />
                        Supprimer
                    </Button>
                </div>
            </div>

            <!-- Certificate Info -->
            <Card>
                <CardHeader>
                    <CardTitle>Informations du Certificat</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Patient</p>
                            <p class="text-lg">{{ certificate.patient?.user?.name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Médecin</p>
                            <p class="text-lg">Dr. {{ certificate.doctor?.user?.name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Type</p>
                            <p class="text-lg">{{ getCertificateTypeLabel(certificate.certificate_type) }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Date d'émission</p>
                            <p class="text-lg">{{ formatDate(certificate.issue_date) }}</p>
                        </div>
                        <div v-if="certificate.valid_from">
                            <p class="text-sm font-medium text-muted-foreground">Valide du</p>
                            <p class="text-lg">{{ formatDate(certificate.valid_from) }}</p>
                        </div>
                        <div v-if="certificate.valid_until">
                            <p class="text-sm font-medium text-muted-foreground">Valide jusqu'au</p>
                            <p class="text-lg">{{ formatDate(certificate.valid_until) }}</p>
                        </div>
                    </div>

                    <div v-if="certificate.duration_days">
                        <p class="text-sm font-medium text-muted-foreground">Durée</p>
                        <p class="text-lg">{{ certificate.duration_days }} jour(s)</p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-muted-foreground">Statut</p>
                        <span
                            class="inline-block px-3 py-1 text-sm rounded-full mt-1"
                            :class="getStatusBadge(certificate.status)"
                        >
                            {{ certificate.status === 'active' ? 'Actif' : certificate.status }}
                        </span>
                    </div>
                </CardContent>
            </Card>

            <!-- Medical Details -->
            <Card>
                <CardHeader>
                    <CardTitle>Détails Médicaux</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div v-if="certificate.diagnosis_summary">
                        <p class="text-sm font-medium text-muted-foreground">Résumé du Diagnostic</p>
                        <p class="mt-1 whitespace-pre-line">{{ certificate.diagnosis_summary }}</p>
                    </div>

                    <div v-if="certificate.medical_findings">
                        <p class="text-sm font-medium text-muted-foreground">Constatations Médicales</p>
                        <p class="mt-1 whitespace-pre-line">{{ certificate.medical_findings }}</p>
                    </div>

                    <div v-if="certificate.recommendations">
                        <p class="text-sm font-medium text-muted-foreground">Recommandations</p>
                        <p class="mt-1 whitespace-pre-line">{{ certificate.recommendations }}</p>
                    </div>

                    <div v-if="certificate.restrictions">
                        <p class="text-sm font-medium text-muted-foreground">Restrictions</p>
                        <p class="mt-1 whitespace-pre-line">{{ certificate.restrictions }}</p>
                    </div>

                    <div v-if="certificate.additional_notes">
                        <p class="text-sm font-medium text-muted-foreground">Notes Additionnelles</p>
                        <p class="mt-1 whitespace-pre-line">{{ certificate.additional_notes }}</p>
                    </div>
                </CardContent>
            </Card>

            <!-- Actions -->
            <Card>
                <CardHeader>
                    <CardTitle>Actions</CardTitle>
                </CardHeader>
                <CardContent class="flex gap-4">
                    <Button
                        v-if="certificate.certificate_type === 'sick_leave'"
                        variant="outline"
                        @click="sendToEmployer"
                        :disabled="certificate.sent_to_employer"
                    >
                        <Send class="mr-2 h-4 w-4" />
                        {{ certificate.sent_to_employer ? 'Envoyé à l\'employeur' : 'Envoyer à l\'employeur' }}
                    </Button>
                    <Button
                        variant="outline"
                        @click="sendToInsurance"
                        :disabled="certificate.sent_to_insurance"
                    >
                        <Send class="mr-2 h-4 w-4" />
                        {{ certificate.sent_to_insurance ? 'Envoyé à l\'assurance' : 'Envoyer à l\'assurance' }}
                    </Button>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
