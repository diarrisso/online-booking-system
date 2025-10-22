<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { ArrowLeft, Edit, Trash2 } from 'lucide-vue-next';

interface Props {
    medicalRecord: any;
}

const props = defineProps<Props>();

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

const deleteRecord = () => {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce dossier médical ?')) {
        router.delete(route('admin.medical-records.destroy', props.medicalRecord.id));
    }
};
</script>

<template>
    <Head :title="`Dossier Médical #${medicalRecord.id}`" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button
                        variant="outline"
                        size="sm"
                        @click="router.visit(route('admin.medical-records.index'))"
                    >
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">Dossier Médical</h1>
                        <p class="text-muted-foreground">{{ medicalRecord.patient?.user?.name }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Button
                        variant="outline"
                        @click="router.visit(route('admin.medical-records.edit', medicalRecord.id))"
                    >
                        <Edit class="mr-2 h-4 w-4" />
                        Modifier
                    </Button>
                    <Button
                        variant="destructive"
                        @click="deleteRecord"
                    >
                        <Trash2 class="mr-2 h-4 w-4" />
                        Supprimer
                    </Button>
                </div>
            </div>

            <!-- Patient Info -->
            <Card>
                <CardHeader>
                    <CardTitle>Informations Patient</CardTitle>
                </CardHeader>
                <CardContent class="space-y-2">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Patient</p>
                            <p class="text-lg">{{ medicalRecord.patient?.user?.name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Médecin</p>
                            <p class="text-lg">Dr. {{ medicalRecord.doctor?.user?.name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Date de Visite</p>
                            <p class="text-lg">{{ formatDate(medicalRecord.visit_date) }}</p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Consultation Details -->
            <Card>
                <CardHeader>
                    <CardTitle>Détails de la Consultation</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div v-if="medicalRecord.chief_complaint">
                        <p class="text-sm font-medium text-muted-foreground">Motif de Consultation</p>
                        <p class="mt-1">{{ medicalRecord.chief_complaint }}</p>
                    </div>

                    <div v-if="medicalRecord.symptoms">
                        <p class="text-sm font-medium text-muted-foreground">Symptômes</p>
                        <p class="mt-1 whitespace-pre-wrap break-words">{{ medicalRecord.symptoms }}</p>
                    </div>

                    <div v-if="medicalRecord.diagnosis">
                        <p class="text-sm font-medium text-muted-foreground">Diagnostic</p>
                        <p class="mt-1 whitespace-pre-line">{{ medicalRecord.diagnosis }}</p>
                    </div>

                    <div v-if="medicalRecord.treatment_plan">
                        <p class="text-sm font-medium text-muted-foreground">Plan de Traitement</p>
                        <p class="mt-1 whitespace-pre-line">{{ medicalRecord.treatment_plan }}</p>
                    </div>

                    <div v-if="medicalRecord.notes">
                        <p class="text-sm font-medium text-muted-foreground">Notes</p>
                        <p class="mt-1 whitespace-pre-line">{{ medicalRecord.notes }}</p>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
