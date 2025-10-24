<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Head, router } from '@inertiajs/vue3';
import { ArrowLeft, Phone } from 'lucide-vue-next';
import { onMounted, onUnmounted, ref } from 'vue';

interface Props {
    conference: {
        id: number;
        meeting_id: string;
        meeting_link: string;
        scheduled_at: string;
        status: string;
        host: {
            name: string;
        };
        patient: {
            user: {
                name: string;
            };
        };
    };
    meeting_link: string;
    is_host: boolean;
}

const props = defineProps<Props>();

const jitsiContainer = ref<HTMLElement | null>(null);
let jitsiApi: any = null;

const loadJitsiScript = () => {
    return new Promise((resolve, reject) => {
        if (document.getElementById('jitsi-script')) {
            resolve(true);
            return;
        }

        const script = document.createElement('script');
        script.id = 'jitsi-script';
        script.src = 'https://meet.jit.si/external_api.js';
        script.async = true;
        script.onload = () => resolve(true);
        script.onerror = () => reject(new Error('Failed to load Jitsi script'));
        document.head.appendChild(script);
    });
};

const initJitsi = async () => {
    try {
        await loadJitsiScript();

        if (!jitsiContainer.value) return;

        // @ts-ignore
        const JitsiMeetExternalAPI = window.JitsiMeetExternalAPI;

        if (!JitsiMeetExternalAPI) {
            console.error('Jitsi API not loaded');
            return;
        }

        const domain = 'meet.jit.si';
        const options = {
            roomName: props.conference.meeting_id,
            width: '100%',
            height: '100%',
            parentNode: jitsiContainer.value,
            userInfo: {
                displayName: props.is_host ? `Dr. ${props.conference.host.name}` : props.conference.patient.user.name,
            },
            configOverwrite: {
                startWithAudioMuted: false,
                startWithVideoMuted: false,
                prejoinPageEnabled: false,
                disableDeepLinking: true,
            },
            interfaceConfigOverwrite: {
                TOOLBAR_BUTTONS: [
                    'microphone',
                    'camera',
                    'closedcaptions',
                    'desktop',
                    'fullscreen',
                    'fodeviceselection',
                    'hangup',
                    'profile',
                    'chat',
                    'recording',
                    'livestreaming',
                    'etherpad',
                    'sharedvideo',
                    'settings',
                    'raisehand',
                    'videoquality',
                    'filmstrip',
                    'feedback',
                    'stats',
                    'shortcuts',
                    'tileview',
                    'videobackgroundblur',
                    'download',
                    'help',
                    'mute-everyone',
                ],
                SHOW_JITSI_WATERMARK: false,
                SHOW_WATERMARK_FOR_GUESTS: false,
            },
        };

        jitsiApi = new JitsiMeetExternalAPI(domain, options);

        // Event listeners
        jitsiApi.addEventListener('videoConferenceJoined', () => {
            console.log('Conference joined');
        });

        jitsiApi.addEventListener('videoConferenceLeft', () => {
            endConference();
        });

        jitsiApi.addEventListener('readyToClose', () => {
            endConference();
        });
    } catch (error) {
        console.error('Error initializing Jitsi:', error);
    }
};

const endConference = () => {
    if (jitsiApi) {
        jitsiApi.dispose();
        jitsiApi = null;
    }

    if (props.is_host) {
        // End conference on server
        router.post(
            route('video-conferences.end', props.conference.id),
            {},
            {
                onSuccess: () => {
                    router.visit(route('video-conferences.index'));
                },
            },
        );
    } else {
        router.visit(route('video-conferences.index'));
    }
};

const goBack = () => {
    if (confirm('Êtes-vous sûr de vouloir quitter la conférence ?')) {
        endConference();
    }
};

onMounted(() => {
    initJitsi();
});

onUnmounted(() => {
    if (jitsiApi) {
        jitsiApi.dispose();
    }
});
</script>

<template>
    <Head :title="`Vidéo Conférence - ${conference.meeting_id}`" />

    <div class="flex h-screen flex-col bg-background">
        <!-- Header -->
        <div class="border-b bg-card">
            <div class="container flex items-center justify-between p-4">
                <div class="flex items-center gap-4">
                    <Button variant="ghost" size="icon" @click="goBack">
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 class="text-lg font-semibold">{{ conference.meeting_id }}</h1>
                        <p class="text-sm text-muted-foreground">{{ is_host ? 'Hôte' : 'Participant' }} - {{ conference.patient.user.name }}</p>
                    </div>
                </div>
                <Button variant="destructive" @click="endConference">
                    <Phone class="rotate-135 mr-2 h-4 w-4" />
                    Quitter
                </Button>
            </div>
        </div>

        <!-- Jitsi Container -->
        <div class="relative flex-1">
            <div ref="jitsiContainer" class="absolute inset-0" />
        </div>
    </div>
</template>

<style scoped>
/* Ensure Jitsi iframe takes full space */
:deep(iframe) {
    border: none;
}
</style>
