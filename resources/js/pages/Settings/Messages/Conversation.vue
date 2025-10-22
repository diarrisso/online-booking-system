<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref, computed, onMounted, nextTick } from 'vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Textarea } from '@/components/ui/textarea';
import { ArrowLeft, Send, User } from 'lucide-vue-next';

interface Message {
    id: number;
    sender_id: number;
    recipient_id: number;
    subject: string | null;
    message: string;
    is_read: boolean;
    created_at: string;
    sender: {
        id: number;
        name: string;
    };
    recipient: {
        id: number;
        name: string;
    };
    replies: Message[];
}

interface Props {
    other_user: {
        id: number;
        name: string;
        email: string;
    };
    messages: {
        data: Message[];
        current_page: number;
        last_page: number;
    };
}

const props = defineProps<Props>();

const messageContainer = ref<HTMLElement | null>(null);

const form = useForm({
    recipient_id: props.other_user.id,
    message: '',
    parent_id: null as number | null,
});

const scrollToBottom = () => {
    nextTick(() => {
        if (messageContainer.value) {
            messageContainer.value.scrollTop = messageContainer.value.scrollHeight;
        }
    });
};

onMounted(() => {
    scrollToBottom();
});

const sendMessage = () => {
    form.post(route('messages.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset('message');
            scrollToBottom();
        },
    });
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleString('fr-FR', {
        day: 'numeric',
        month: 'short',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const goBack = () => {
    router.visit(route('messages.index'));
};

const currentUserId = computed(() => {
    // Get from page props or auth
    return props.messages.data[0]?.recipient_id === props.other_user.id
        ? props.messages.data[0]?.sender_id
        : props.messages.data[0]?.recipient_id;
});
</script>

<template>
    <Head :title="`Conversation avec ${other_user.name}`" />

    <SettingsLayout>
        <div class="flex h-full flex-1 flex-col">
            <!-- Header -->
            <Card class="rounded-b-none border-b-0">
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <Button variant="ghost" size="icon" @click="goBack">
                                <ArrowLeft class="h-4 w-4" />
                            </Button>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center">
                                    <User class="h-5 w-5 text-primary" />
                                </div>
                                <div>
                                    <CardTitle>{{ other_user.name }}</CardTitle>
                                    <p class="text-sm text-muted-foreground">{{ other_user.email }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </CardHeader>
            </Card>

            <!-- Messages Container -->
            <Card class="flex-1 rounded-t-none border-t-0 flex flex-col">
                <CardContent class="flex-1 flex flex-col p-0">
                    <div ref="messageContainer" class="flex-1 overflow-y-auto p-6 space-y-4">
                        <div
                            v-for="message in messages.data"
                            :key="message.id"
                            :class="[
                                'flex',
                                message.sender_id === other_user.id ? 'justify-start' : 'justify-end'
                            ]"
                        >
                            <div
                                :class="[
                                    'max-w-[70%] rounded-lg p-4',
                                    message.sender_id === other_user.id
                                        ? 'bg-muted'
                                        : 'bg-primary text-primary-foreground'
                                ]"
                            >
                                <div v-if="message.subject" class="font-semibold mb-1">
                                    {{ message.subject }}
                                </div>
                                <p class="text-sm whitespace-pre-wrap">{{ message.message }}</p>
                                <p
                                    :class="[
                                        'text-xs mt-2',
                                        message.sender_id === other_user.id
                                            ? 'text-muted-foreground'
                                            : 'text-primary-foreground/70'
                                    ]"
                                >
                                    {{ formatDate(message.created_at) }}
                                </p>
                            </div>
                        </div>

                        <div v-if="messages.data.length === 0" class="text-center py-12">
                            <p class="text-muted-foreground">Aucun message dans cette conversation</p>
                        </div>
                    </div>

                    <!-- Message Input -->
                    <div class="border-t p-4">
                        <form @submit.prevent="sendMessage" class="flex gap-2">
                            <Textarea
                                v-model="form.message"
                                placeholder="Écrivez votre message..."
                                rows="2"
                                class="flex-1 resize-none"
                                @keydown.enter.prevent="sendMessage"
                            />
                            <Button type="submit" :disabled="!form.message.trim() || form.processing">
                                <Send class="h-4 w-4" />
                            </Button>
                        </form>
                    </div>
                </CardContent>
            </Card>

            <!-- Pagination -->
            <div v-if="messages.last_page > 1" class="flex justify-center gap-2 mt-4">
                <Button
                    v-for="page in messages.last_page"
                    :key="page"
                    :variant="page === messages.current_page ? 'default' : 'outline'"
                    size="sm"
                    @click="router.get(route('messages.conversation', { userId: other_user.id, page }))"
                >
                    {{ page }}
                </Button>
            </div>
        </div>
    </SettingsLayout>
</template>
