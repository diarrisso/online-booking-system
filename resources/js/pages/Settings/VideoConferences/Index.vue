<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle, DialogTrigger } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { useTranslation } from '@/composables/features/useI18n';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { Head, router } from '@inertiajs/vue3';
import { Calendar, Clock, ExternalLink, Plus, User, Video } from 'lucide-vue-next';
import { ref } from 'vue';

const { t } = useTranslation();

interface VideoConference {
    id: number;
    meeting_id: string;
    meeting_link: string;
    scheduled_at: string;
    started_at: string | null;
    ended_at: string | null;
    duration_minutes: number | null;
    status: 'scheduled' | 'active' | 'completed' | 'cancelled';
    host: {
        name: string;
    };
    patient: {
        user: {
            name: string;
        };
    };
    appointment: {
        id: number;
        appointmentType: {
            name: string;
        };
    } | null;
}

interface Props {
    conferences: {
        data: VideoConference[];
        current_page: number;
        last_page: number;
        total: number;
    };
}

const props = defineProps<Props>();

const showNewConferenceDialog = ref(false);

const newConferenceForm = ref({
    patient_id: null as number | null,
    scheduled_at: '',
    notes: '',
});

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
    return t(`ui.video_conferences.status.${status}`) || status;
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleString('fr-FR', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const joinConference = (conferenceId: number) => {
    router.visit(route('video-conferences.join', conferenceId));
};

const cancelConference = (conferenceId: number) => {
    if (confirm(t('ui.video_conferences.confirm_cancel'))) {
        router.post(route('video-conferences.cancel', conferenceId));
    }
};

const createConference = () => {
    router.post(route('video-conferences.store'), newConferenceForm.value, {
        onSuccess: () => {
            showNewConferenceDialog.value = false;
            newConferenceForm.value = {
                patient_id: null,
                scheduled_at: '',
                notes: '',
            };
        },
    });
};
</script>

<template>
    <Head :title="t('ui.video_conferences.title')" />

    <SettingsLayout>
        <div class="flex h-full flex-1 flex-col gap-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.video_conferences.title') }}</h1>
                    <p class="text-muted-foreground">{{ t('ui.video_conferences.subtitle') }}</p>
                </div>
                <Dialog v-model:open="showNewConferenceDialog">
                    <DialogTrigger as-child>
                        <Button>
                            <Plus class="mr-2 h-4 w-4" />
                            {{ t('ui.video_conferences.schedule_conference_short') }}
                        </Button>
                    </DialogTrigger>
                    <DialogContent class="sm:max-w-[500px]">
                        <DialogHeader>
                            <DialogTitle>{{ t('ui.video_conferences.new_conference') }}</DialogTitle>
                            <DialogDescription>
                                {{ t('ui.video_conferences.new_conference_description') }}
                            </DialogDescription>
                        </DialogHeader>
                        <div class="space-y-4 py-4">
                            <div class="space-y-2">
                                <Label>{{ t('ui.video_conferences.date_time') }}</Label>
                                <Input v-model="newConferenceForm.scheduled_at" type="datetime-local" />
                            </div>
                            <div class="space-y-2">
                                <Label>{{ t('ui.video_conferences.notes') }}</Label>
                                <Textarea v-model="newConferenceForm.notes" :placeholder="t('ui.video_conferences.notes_placeholder')" rows="3" />
                            </div>
                        </div>
                        <div class="flex justify-end gap-2">
                            <Button variant="outline" @click="showNewConferenceDialog = false">{{ t('ui.video_conferences.cancel') }}</Button>
                            <Button @click="createConference" :disabled="!newConferenceForm.scheduled_at">
                                {{ t('ui.video_conferences.schedule_conference_short') }}
                            </Button>
                        </div>
                    </DialogContent>
                </Dialog>
            </div>

            <!-- Conferences List -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.video_conferences.my_conferences') }}</CardTitle>
                    <CardDescription>{{ t('ui.video_conferences.conference_count', { count: conferences.total }) }}</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div
                            v-for="conference in conferences.data"
                            :key="conference.id"
                            class="flex items-center justify-between rounded-lg border p-4 transition-colors hover:bg-accent"
                        >
                            <div class="flex flex-1 items-start gap-4">
                                <div class="flex-shrink-0">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary/10">
                                        <Video class="h-6 w-6 text-primary" />
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="mb-2 flex items-center gap-2">
                                        <p class="text-sm font-semibold">{{ conference.meeting_id }}</p>
                                        <Badge :class="getStatusBadge(conference.status)">
                                            {{ getStatusLabel(conference.status) }}
                                        </Badge>
                                    </div>
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2 text-sm text-muted-foreground">
                                            <User class="h-4 w-4" />
                                            <span>{{ conference.patient.user.name }}</span>
                                        </div>
                                        <div class="flex items-center gap-2 text-sm text-muted-foreground">
                                            <Calendar class="h-4 w-4" />
                                            <span>{{ formatDate(conference.scheduled_at) }}</span>
                                        </div>
                                        <div v-if="conference.duration_minutes" class="flex items-center gap-2 text-sm text-muted-foreground">
                                            <Clock class="h-4 w-4" />
                                            <span>{{ t('ui.video_conferences.duration_label', { minutes: conference.duration_minutes }) }}</span>
                                        </div>
                                        <div v-if="conference.appointment?.appointmentType?.name" class="text-sm text-muted-foreground">
                                            {{ t('ui.video_conferences.type_label', { type: conference.appointment.appointmentType.name }) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <Button
                                    v-if="conference.status === 'scheduled' || conference.status === 'active'"
                                    @click="joinConference(conference.id)"
                                    size="sm"
                                >
                                    <Video class="mr-2 h-4 w-4" />
                                    {{ t('ui.video_conferences.join_conference') }}
                                </Button>
                                <Button v-if="conference.status === 'scheduled'" variant="outline" size="sm" @click="cancelConference(conference.id)">
                                    {{ t('ui.video_conferences.cancel_conference') }}
                                </Button>
                                <Button variant="ghost" size="sm" @click="router.visit(route('video-conferences.show', conference.id))">
                                    <ExternalLink class="h-4 w-4" />
                                </Button>
                            </div>
                        </div>

                        <div v-if="conferences.data.length === 0" class="py-12 text-center">
                            <Video class="mx-auto h-12 w-12 text-muted-foreground" />
                            <h3 class="mt-4 text-lg font-semibold">{{ t('ui.video_conferences.no_conferences') }}</h3>
                            <p class="mt-2 text-sm text-muted-foreground">
                                {{ t('ui.video_conferences.no_conferences_message') }}
                            </p>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="conferences.last_page > 1" class="mt-6 flex justify-center gap-2">
                        <Button
                            v-for="page in conferences.last_page"
                            :key="page"
                            :variant="page === conferences.current_page ? 'default' : 'outline'"
                            size="sm"
                            @click="router.get(route('video-conferences.index', { page }))"
                        >
                            {{ page }}
                        </Button>
                    </div>
                </CardContent>
            </Card>
        </div>
    </SettingsLayout>
</template>
