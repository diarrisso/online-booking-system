<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Separator } from '@/components/ui/separator';
import { ArrowLeft, Video, Calendar, Clock, User, Copy, ExternalLink } from 'lucide-vue-next';

interface Props {
    conference: {
        id: number;
        meeting_id: string;
        meeting_link: string;
        scheduled_at: string;
        started_at: string | null;
        ended_at: string | null;
        duration_minutes: number | null;
        status: 'scheduled' | 'active' | 'completed' | 'cancelled';
        notes: string | null;
        host: {
            name: string;
        };
        patient: {
            user: {
                name: string;
                email: string;
            };
        };
        appointment: {
            id: number;
            appointmentType: {
                name: string;
            };
        } | null;
    };
}

const props = defineProps<Props>();

const getStatusBadge = (status: string) => {
    const badges: Record<string, string> = {
        scheduled: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        active: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        completed: 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
        cancelled: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
    };
    return badges[status] || '';
};

const getStatusLabel = (status: string) => {
    const labels: Record<string, string> = {
        scheduled: 'Programmée',
        active: 'En cours',
        completed: 'Terminée',
        cancelled: 'Annulée',
    };
    return labels[status] || status;
};

const formatDate = (date: string | null) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleString('fr-FR', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const copyLink = async () => {
    try {
        await navigator.clipboard.writeText(props.conference.meeting_link);
        alert('Lien copié dans le presse-papiers!');
    } catch (error) {
        console.error('Error copying link:', error);
    }
};

const joinConference = () => {
    router.visit(route('video-conferences.join', props.conference.id));
};

const cancelConference = () => {
    if (confirm('Êtes-vous sûr de vouloir annuler cette vidéo conférence ?')) {
        router.post(route('video-conferences.cancel', props.conference.id));
    }
};

const goBack = () => {
    router.visit(route('video-conferences.index'));
};
</script>

<template>
    <Head :title="`Vidéo Conférence - ${conference.meeting_id}`" />

    <SettingsLayout>
        <div class="flex h-full flex-1 flex-col gap-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="ghost" size="icon" @click="goBack">
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                    <div>
                        <div class="flex items-center gap-3">
                            <h1 class="text-3xl font-bold tracking-tight">{{ conference.meeting_id }}</h1>
                            <Badge :class="getStatusBadge(conference.status)">
                                {{ getStatusLabel(conference.status) }}
                            </Badge>
                        </div>
                        <p class="text-muted-foreground">Détails de la vidéo conférence</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Button
                        v-if="conference.status === 'scheduled' || conference.status === 'active'"
                        @click="joinConference"
                    >
                        <Video class="mr-2 h-4 w-4" />
                        Rejoindre
                    </Button>
                    <Button
                        v-if="conference.status === 'scheduled'"
                        variant="outline"
                        @click="cancelConference"
                    >
                        Annuler
                    </Button>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <!-- Conference Details -->
                <Card>
                    <CardHeader>
                        <CardTitle>Informations de la Conférence</CardTitle>
                        <CardDescription>Détails de la consultation vidéo</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <Video class="h-5 w-5 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">ID de réunion</p>
                                    <p class="text-sm font-semibold">{{ conference.meeting_id }}</p>
                                </div>
                            </div>

                            <Separator />

                            <div class="flex items-center gap-3">
                                <Calendar class="h-5 w-5 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Programmée pour</p>
                                    <p class="text-sm font-semibold">{{ formatDate(conference.scheduled_at) }}</p>
                                </div>
                            </div>

                            <Separator v-if="conference.started_at" />

                            <div v-if="conference.started_at" class="flex items-center gap-3">
                                <Clock class="h-5 w-5 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Démarrée à</p>
                                    <p class="text-sm font-semibold">{{ formatDate(conference.started_at) }}</p>
                                </div>
                            </div>

                            <Separator v-if="conference.ended_at" />

                            <div v-if="conference.ended_at" class="flex items-center gap-3">
                                <Clock class="h-5 w-5 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Terminée à</p>
                                    <p class="text-sm font-semibold">{{ formatDate(conference.ended_at) }}</p>
                                </div>
                            </div>

                            <Separator v-if="conference.duration_minutes" />

                            <div v-if="conference.duration_minutes" class="flex items-center gap-3">
                                <Clock class="h-5 w-5 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Durée</p>
                                    <p class="text-sm font-semibold">{{ conference.duration_minutes }} minutes</p>
                                </div>
                            </div>

                            <Separator />

                            <div>
                                <p class="text-sm font-medium text-muted-foreground mb-2">Lien de réunion</p>
                                <div class="flex gap-2">
                                    <Button variant="outline" size="sm" @click="copyLink" class="flex-1">
                                        <Copy class="mr-2 h-4 w-4" />
                                        Copier le lien
                                    </Button>
                                    <Button variant="outline" size="sm" as="a" :href="conference.meeting_link" target="_blank">
                                        <ExternalLink class="h-4 w-4" />
                                    </Button>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Participants -->
                <Card>
                    <CardHeader>
                        <CardTitle>Participants</CardTitle>
                        <CardDescription>Informations sur les participants</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <User class="h-5 w-5 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Hôte (Médecin)</p>
                                    <p class="text-sm font-semibold">Dr. {{ conference.host.name }}</p>
                                </div>
                            </div>

                            <Separator />

                            <div class="flex items-center gap-3">
                                <User class="h-5 w-5 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Patient</p>
                                    <p class="text-sm font-semibold">{{ conference.patient.user.name }}</p>
                                    <p class="text-xs text-muted-foreground">{{ conference.patient.user.email }}</p>
                                </div>
                            </div>

                            <Separator v-if="conference.appointment" />

                            <div v-if="conference.appointment">
                                <p class="text-sm font-medium text-muted-foreground">Type de consultation</p>
                                <p class="text-sm font-semibold">{{ conference.appointment.appointmentType.name }}</p>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Notes -->
            <Card v-if="conference.notes">
                <CardHeader>
                    <CardTitle>Notes</CardTitle>
                </CardHeader>
                <CardContent>
                    <p class="whitespace-pre-wrap text-sm">{{ conference.notes }}</p>
                </CardContent>
            </Card>
        </div>
    </SettingsLayout>
</template>
