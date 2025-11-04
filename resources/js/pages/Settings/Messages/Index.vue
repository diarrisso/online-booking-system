<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle, DialogTrigger } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { useTranslation } from '@/composables/features/useI18n';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { Head, router } from '@inertiajs/vue3';
import axios from 'axios';
import { Mail, MessageSquare, Plus, Search, Send } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const { t } = useTranslation();

interface Conversation {
    user: {
        id: number;
        name: string;
        email: string;
    };
    latest_message: {
        id: number;
        message: string;
        created_at: string;
    };
    unread_count: number;
}

interface Props {
    conversations: Conversation[];
}

const props = defineProps<Props>();

const showNewMessageDialog = ref(false);
const doctors = ref<any[]>([]);
const searchQuery = ref('');

const newMessageForm = ref({
    recipient_id: null as number | null,
    subject: '',
    message: '',
});

const filteredConversations = computed(() => {
    if (!searchQuery.value) return props.conversations;

    const query = searchQuery.value.toLowerCase();
    return props.conversations.filter((conv) => conv.user.name.toLowerCase().includes(query) || conv.user.email.toLowerCase().includes(query));
});

const loadDoctors = async () => {
    try {
        const response = await axios.get(route('messages.doctors'));
        doctors.value = response.data;
    } catch (error) {
        console.error('Error loading doctors:', error);
    }
};

const sendMessage = () => {
    router.post(route('messages.store'), newMessageForm.value, {
        onSuccess: () => {
            showNewMessageDialog.value = false;
            newMessageForm.value = {
                recipient_id: null,
                subject: '',
                message: '',
            };
        },
    });
};

const openConversation = (userId: number) => {
    router.visit(route('video-conferences.join', conferenceId));
};

const formatDate = (date: string) => {
    const d = new Date(date);
    const now = new Date();
    const diffMs = now.getTime() - d.getTime();
    const diffMins = Math.floor(diffMs / 60000);
    const diffHours = Math.floor(diffMs / 3600000);
    const diffDays = Math.floor(diffMs / 86400000);

    if (diffMins < 1) return t('ui.messaging.just_now');
    if (diffMins < 60) return t('ui.messaging.minutes_ago', { count: diffMins });
    if (diffHours < 24) return t('ui.messaging.hours_ago', { count: diffHours });
    if (diffDays < 7) return t('ui.messaging.days_ago', { count: diffDays });

    return d.toLocaleDateString('fr-FR', {
        day: 'numeric',
        month: 'short',
    });
};
</script>

<template>
    <Head :title="t('ui.messaging.title')" />

    <SettingsLayout>
        <div class="flex h-full flex-1 flex-col gap-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('ui.messaging.title') }}</h1>
                    <p class="text-muted-foreground">{{ t('ui.messaging.subtitle') }}</p>
                </div>
                <Dialog v-model:open="showNewMessageDialog">
                    <DialogTrigger as-child>
                        <Button @click="loadDoctors">
                            <Plus class="mr-2 h-4 w-4" />
                            {{ t('ui.messaging.new_message') }}
                        </Button>
                    </DialogTrigger>
                    <DialogContent class="sm:max-w-[500px]">
                        <DialogHeader>
                            <DialogTitle>{{ t('ui.messaging.new_message_title') }}</DialogTitle>
                            <DialogDescription>
                                {{ t('ui.messaging.new_message_description') }}
                            </DialogDescription>
                        </DialogHeader>
                        <div class="space-y-4 py-4">
                            <div class="space-y-2">
                                <Label>{{ t('ui.messaging.doctor') }}</Label>
                                <Select v-model="newMessageForm.recipient_id">
                                    <SelectTrigger>
                                        <SelectValue :placeholder="t('ui.messaging.select_doctor')" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                                            Dr. {{ doctor.name }} - {{ doctor.specialty }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                            <div class="space-y-2">
                                <Label>{{ t('ui.messaging.subject') }}</Label>
                                <Input v-model="newMessageForm.subject" :placeholder="t('ui.messaging.subject_placeholder')" />
                            </div>
                            <div class="space-y-2">
                                <Label>{{ t('ui.messaging.message') }}</Label>
                                <Textarea v-model="newMessageForm.message" :placeholder="t('ui.messaging.message_placeholder')" rows="4" />
                            </div>
                        </div>
                        <div class="flex justify-end gap-2">
                            <Button variant="outline" @click="showNewMessageDialog = false">{{ t('ui.messaging.cancel') }}</Button>
                            <Button @click="sendMessage" :disabled="!newMessageForm.recipient_id || !newMessageForm.message">
                                <Send class="mr-2 h-4 w-4" />
                                {{ t('ui.messaging.send') }}
                            </Button>
                        </div>
                    </DialogContent>
                </Dialog>
            </div>

            <!-- Search -->
            <Card>
                <CardContent class="pt-6">
                    <div class="relative">
                        <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                        <Input
                            v-model="searchQuery"
                            :placeholder="t('ui.messaging.search_placeholder')"
                            class="border-gray-300 bg-white pl-10 text-gray-900 placeholder:text-gray-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                        />
                    </div>
                </CardContent>
            </Card>

            <!-- Conversations List -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('ui.messaging.conversations') }}</CardTitle>
                    <CardDescription>{{ t('ui.messaging.conversation_count', { count: filteredConversations.length }) }}</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-2">
                        <div
                            v-for="conversation in filteredConversations"
                            :key="conversation.user.id"
                            @click="openConversation(conversation.user.id)"
                            class="flex cursor-pointer items-start gap-4 rounded-lg border p-4 transition-colors hover:bg-accent"
                        >
                            <div class="flex-shrink-0">
                                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary/10">
                                    <Mail class="h-6 w-6 text-primary" />
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="mb-1 flex items-center justify-between">
                                    <p class="text-sm font-semibold">{{ conversation.user.name }}</p>
                                    <span class="text-xs text-muted-foreground">
                                        {{ formatDate(conversation.latest_message.created_at) }}
                                    </span>
                                </div>
                                <p class="line-clamp-2 text-sm text-muted-foreground">
                                    {{ conversation.latest_message.message }}
                                </p>
                            </div>
                            <div v-if="conversation.unread_count > 0" class="flex-shrink-0">
                                <div class="flex h-6 w-6 items-center justify-center rounded-full bg-primary">
                                    <span class="text-xs font-bold text-primary-foreground">
                                        {{ conversation.unread_count }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div v-if="filteredConversations.length === 0" class="py-12 text-center">
                            <MessageSquare class="mx-auto h-12 w-12 text-muted-foreground" />
                            <h3 class="mt-4 text-lg font-semibold">{{ t('ui.messaging.no_conversations') }}</h3>
                            <p class="mt-2 text-sm text-muted-foreground">
                                {{ t('ui.messaging.no_conversations_message') }}
                            </p>
                            <Button
                                class="mt-4"
                                @click="
                                    showNewMessageDialog = true;
                                    loadDoctors();
                                "
                            >
                                <Plus class="mr-2 h-4 w-4" />
                                {{ t('ui.messaging.new_message') }}
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </SettingsLayout>
</template>
