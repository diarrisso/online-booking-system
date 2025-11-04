<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { Activity, AlertCircle, AlertTriangle, CheckCircle2, Plus, UserPlus } from 'lucide-vue-next';

interface EmergencyAdmission {
    id: number;
    patient: {
        id: number;
        user: {
            name: string;
        };
    };
    emergency_room: {
        room_number: string;
    } | null;
    triage_nurse: {
        name: string;
    } | null;
    attending_doctor: {
        user: {
            name: string;
        };
    } | null;
    admission_datetime: string;
    triage_level: 'immediate' | 'very_urgent' | 'urgent' | 'semi_urgent' | 'non_urgent';
    arrival_mode: string;
    chief_complaint: string;
    vital_signs: {
        blood_pressure?: string;
        heart_rate?: number;
        temperature?: number;
        respiratory_rate?: number;
        oxygen_saturation?: number;
        pain_level?: number;
    } | null;
    status: 'waiting' | 'in_treatment' | 'completed';
}

interface Props {
    admissions: EmergencyAdmission[];
    triageStats: {
        immediate: number;
        very_urgent: number;
        urgent: number;
        semi_urgent: number;
        non_urgent: number;
    };
    rooms: Array<any>;
    patients: Array<any>;
    doctors: Array<any>;
}

const props = defineProps<Props>();

const getTriageColor = (level: string) => {
    const colors: Record<string, string> = {
        immediate: 'bg-red-500 text-white border-red-600',
        very_urgent: 'bg-orange-500 text-white border-orange-600',
        urgent: 'bg-yellow-500 text-black border-yellow-600',
        semi_urgent: 'bg-green-500 text-white border-green-600',
        non_urgent: 'bg-blue-500 text-white border-blue-600',
    };
    return colors[level] || 'bg-gray-500 text-white';
};

const getTriageLabel = (level: string) => {
    const labels: Record<string, string> = {
        immediate: 'Immédiat',
        very_urgent: 'Très Urgent',
        urgent: 'Urgent',
        semi_urgent: 'Semi-Urgent',
        non_urgent: 'Non-Urgent',
    };
    return labels[level] || level;
};

const getTriageTime = (level: string) => {
    const times: Record<string, string> = {
        immediate: '0 min',
        very_urgent: '10 min',
        urgent: '60 min',
        semi_urgent: '120 min',
        non_urgent: '240 min',
    };
    return times[level] || '';
};

const getArrivalModeLabel = (mode: string) => {
    const modes: Record<string, string> = {
        ambulance: 'Ambulance',
        walk_in: 'À pied',
        police: 'Police',
        helicopter: 'Hélicoptère',
        other: 'Autre',
    };
    return modes[mode] || mode;
};

const getWaitingTime = (admissionDate: string) => {
    const now = new Date();
    const admission = new Date(admissionDate);
    const diff = Math.floor((now.getTime() - admission.getTime()) / (1000 * 60));

    if (diff < 60) {
        return `${diff} min`;
    } else {
        const hours = Math.floor(diff / 60);
        const minutes = diff % 60;
        return `${hours}h ${minutes}min`;
    }
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleTimeString('fr-FR', {
        hour: '2-digit',
        minute: '2-digit',
    });
};

const createAdmission = () => {
    router.visit(route('admin.emergency.triage'));
};

const viewAdmission = (id: number) => {
    router.visit(route('video-conferences.join', conferenceId));
};

const assignTreatment = (admissionId: number) => {
    // Logic to open assignment dialog
    console.log('Assign treatment for:', admissionId);
};
</script>

<template>
    <Head title="Tableau de Triage - Urgences" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Tableau de Triage - Urgences</h1>
                    <p class="text-muted-foreground">Système de triage Manchester - Gestion des priorités</p>
                </div>
                <Button @click="createAdmission">
                    <Plus class="mr-2 h-4 w-4" />
                    Nouvelle Admission
                </Button>
            </div>

            <!-- Triage Stats - Color Coded -->
            <div class="grid gap-4 md:grid-cols-5">
                <Card class="border-l-4 border-l-red-500">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Immédiat</CardTitle>
                        <AlertCircle class="h-4 w-4 text-red-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-red-600">{{ triageStats.immediate }}</div>
                        <p class="text-xs text-muted-foreground">Rouge - 0 min</p>
                    </CardContent>
                </Card>

                <Card class="border-l-4 border-l-orange-500">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Très Urgent</CardTitle>
                        <AlertTriangle class="h-4 w-4 text-orange-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-orange-600">{{ triageStats.very_urgent }}</div>
                        <p class="text-xs text-muted-foreground">Orange - 10 min</p>
                    </CardContent>
                </Card>

                <Card class="border-l-4 border-l-yellow-500">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Urgent</CardTitle>
                        <Activity class="h-4 w-4 text-yellow-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-yellow-600">{{ triageStats.urgent }}</div>
                        <p class="text-xs text-muted-foreground">Jaune - 60 min</p>
                    </CardContent>
                </Card>

                <Card class="border-l-4 border-l-green-500">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Semi-Urgent</CardTitle>
                        <CheckCircle2 class="h-4 w-4 text-green-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-green-600">{{ triageStats.semi_urgent }}</div>
                        <p class="text-xs text-muted-foreground">Vert - 120 min</p>
                    </CardContent>
                </Card>

                <Card class="border-l-4 border-l-blue-500">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Non-Urgent</CardTitle>
                        <Activity class="h-4 w-4 text-blue-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-blue-600">{{ triageStats.non_urgent }}</div>
                        <p class="text-xs text-muted-foreground">Bleu - 240 min</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Triage Board -->
            <Card>
                <CardHeader>
                    <CardTitle>File d'Attente Urgences</CardTitle>
                    <CardDescription>Patients en attente et en traitement - Triés par priorité</CardDescription>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead class="w-[120px]">Priorité</TableHead>
                                <TableHead>Patient</TableHead>
                                <TableHead>Motif</TableHead>
                                <TableHead>Arrivée</TableHead>
                                <TableHead>Attente</TableHead>
                                <TableHead>Signes Vitaux</TableHead>
                                <TableHead>Salle</TableHead>
                                <TableHead>Médecin</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="admission in admissions"
                                :key="admission.id"
                                class="hover:bg-muted/50"
                                :class="{
                                    'bg-red-50 dark:bg-red-950': admission.triage_level === 'immediate',
                                    'bg-orange-50 dark:bg-orange-950': admission.triage_level === 'very_urgent',
                                }"
                            >
                                <TableCell>
                                    <Badge :class="getTriageColor(admission.triage_level)" class="border-2">
                                        {{ getTriageLabel(admission.triage_level) }}
                                    </Badge>
                                    <div class="mt-1 text-xs text-muted-foreground">{{ getTriageTime(admission.triage_level) }}</div>
                                </TableCell>
                                <TableCell>
                                    <div class="font-medium">{{ admission.patient.user.name }}</div>
                                    <div class="text-sm text-muted-foreground">{{ getArrivalModeLabel(admission.arrival_mode) }}</div>
                                </TableCell>
                                <TableCell>
                                    <div class="max-w-[200px] truncate" :title="admission.chief_complaint">
                                        {{ admission.chief_complaint }}
                                    </div>
                                </TableCell>
                                <TableCell>
                                    {{ formatDate(admission.admission_datetime) }}
                                </TableCell>
                                <TableCell>
                                    <span
                                        class="font-medium"
                                        :class="{
                                            'text-red-600': admission.triage_level === 'immediate',
                                            'text-orange-600': admission.triage_level === 'very_urgent',
                                        }"
                                    >
                                        {{ getWaitingTime(admission.admission_datetime) }}
                                    </span>
                                </TableCell>
                                <TableCell>
                                    <div v-if="admission.vital_signs" class="space-y-1 text-xs">
                                        <div v-if="admission.vital_signs.blood_pressure">TA: {{ admission.vital_signs.blood_pressure }}</div>
                                        <div v-if="admission.vital_signs.heart_rate">FC: {{ admission.vital_signs.heart_rate }} bpm</div>
                                        <div v-if="admission.vital_signs.oxygen_saturation">SpO2: {{ admission.vital_signs.oxygen_saturation }}%</div>
                                        <div v-if="admission.vital_signs.pain_level !== undefined">
                                            Douleur: {{ admission.vital_signs.pain_level }}/10
                                        </div>
                                    </div>
                                    <span v-else class="text-muted-foreground">-</span>
                                </TableCell>
                                <TableCell>
                                    <span v-if="admission.emergency_room" class="font-mono">
                                        {{ admission.emergency_room.room_number }}
                                    </span>
                                    <Badge v-else variant="outline">En attente</Badge>
                                </TableCell>
                                <TableCell>
                                    <span v-if="admission.attending_doctor">Dr. {{ admission.attending_doctor.user.name }}</span>
                                    <Badge v-else variant="outline">Non assigné</Badge>
                                </TableCell>
                                <TableCell class="text-right">
                                    <div class="flex justify-end gap-2">
                                        <Button
                                            v-if="admission.status === 'waiting'"
                                            @click="assignTreatment(admission.id)"
                                            variant="outline"
                                            size="sm"
                                        >
                                            <UserPlus class="mr-1 h-3 w-3" />
                                            Assigner
                                        </Button>
                                        <Button @click="viewAdmission(admission.id)" variant="ghost" size="sm"> Détails </Button>
                                    </div>
                                </TableCell>
                            </TableRow>
                            <TableRow v-if="admissions.length === 0">
                                <TableCell colspan="9" class="text-center text-muted-foreground"> Aucun patient aux urgences </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

            <!-- Legend -->
            <Card>
                <CardHeader>
                    <CardTitle class="text-sm">Légende - Système de Triage Manchester</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="grid grid-cols-5 gap-4 text-sm">
                        <div class="flex items-center gap-2">
                            <div class="h-4 w-4 rounded bg-red-500"></div>
                            <span>Rouge: Immédiat (0 min) - Arrêt cardiaque, hémorragie massive</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="h-4 w-4 rounded bg-orange-500"></div>
                            <span>Orange: Très Urgent (10 min) - AVC, infarctus, traumatisme sévère</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="h-4 w-4 rounded bg-yellow-500"></div>
                            <span>Jaune: Urgent (60 min) - Fractures, douleur intense</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="h-4 w-4 rounded bg-green-500"></div>
                            <span>Vert: Semi-Urgent (120 min) - Plaies mineures, fièvre modérée</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="h-4 w-4 rounded bg-blue-500"></div>
                            <span>Bleu: Non-Urgent (240 min) - Consultation simple</span>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
