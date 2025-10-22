<script setup lang="ts">
import { computed } from 'vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Calendar, User, FileText, ChevronRight } from 'lucide-vue-next';
import { Link } from '@inertiajs/vue3';

interface Consultation {
    id: number;
    date: string;
    doctor: string;
    doctorSpecialization?: string;
    reason: string;
    type: 'routine' | 'emergency' | 'follow-up';
    notes?: string;
    appointmentId?: number;
}

interface Props {
    consultations: Consultation[];
    maxItems?: number;
    showViewAll?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    maxItems: 10,
    showViewAll: true,
});

const displayedConsultations = computed(() => {
    return props.consultations.slice(0, props.maxItems);
});

const getTypeVariant = (type: string): 'default' | 'secondary' | 'destructive' | 'outline' => {
    switch (type) {
        case 'routine':
            return 'default';
        case 'emergency':
            return 'destructive';
        case 'follow-up':
            return 'secondary';
        default:
            return 'outline';
    }
};

const getTypeLabel = (type: string): string => {
    switch (type) {
        case 'routine':
            return 'Consultation de routine';
        case 'emergency':
            return 'Urgence';
        case 'follow-up':
            return 'Suivi';
        default:
            return 'Consultation';
    }
};

const getTypeColor = (type: string): string => {
    switch (type) {
        case 'routine':
            return 'bg-blue-100 dark:bg-blue-900/30 border-blue-300 dark:border-blue-700';
        case 'emergency':
            return 'bg-red-100 dark:bg-red-900/30 border-red-300 dark:border-red-700';
        case 'follow-up':
            return 'bg-green-100 dark:bg-green-900/30 border-green-300 dark:border-green-700';
        default:
            return 'bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600';
    }
};

const formatDate = (dateString: string): string => {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const formatTime = (dateString: string): string => {
    const date = new Date(dateString);
    return date.toLocaleTimeString('fr-FR', {
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <Card>
        <CardHeader>
            <div class="flex items-center justify-between">
                <div>
                    <CardTitle class="flex items-center gap-2">
                        <Calendar class="h-5 w-5" />
                        Historique des consultations
                    </CardTitle>
                    <CardDescription class="mt-1">
                        Vos {{ consultations.length }} dernières consultations
                    </CardDescription>
                </div>
                <Link v-if="showViewAll && consultations.length > maxItems" href="/patient/profile#appointments">
                    <Button variant="ghost" size="sm">
                        Voir tout
                        <ChevronRight class="ml-1 h-4 w-4" />
                    </Button>
                </Link>
            </div>
        </CardHeader>
        <CardContent>
            <div v-if="displayedConsultations.length === 0" class="text-center py-12">
                <Calendar class="mx-auto h-12 w-12 text-muted-foreground mb-4" />
                <p class="text-muted-foreground">Aucune consultation enregistrée</p>
                <p class="text-sm text-muted-foreground mt-1">
                    Vos consultations passées apparaîtront ici
                </p>
            </div>

            <div v-else class="relative space-y-4">
                <!-- Timeline line -->
                <div class="absolute left-6 top-0 bottom-0 w-0.5 bg-gray-200 dark:bg-gray-700" aria-hidden="true"></div>

                <div
                    v-for="(consultation, index) in displayedConsultations"
                    :key="consultation.id"
                    class="relative flex gap-4 pb-4 last:pb-0"
                >
                    <!-- Timeline dot -->
                    <div
                        :class="['relative z-10 flex h-12 w-12 items-center justify-center rounded-full border-2', getTypeColor(consultation.type)]"
                    >
                        <Calendar class="h-5 w-5" />
                    </div>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <div class="rounded-lg border bg-card p-4 hover:bg-accent/50 transition-colors">
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <h4 class="text-sm font-semibold">{{ formatDate(consultation.date) }}</h4>
                                        <span class="text-xs text-muted-foreground">{{ formatTime(consultation.date) }}</span>
                                    </div>
                                    <Badge :variant="getTypeVariant(consultation.type)" class="text-xs">
                                        {{ getTypeLabel(consultation.type) }}
                                    </Badge>
                                </div>
                            </div>

                            <div class="space-y-2 mt-3">
                                <div class="flex items-center gap-2 text-sm">
                                    <User class="h-4 w-4 text-muted-foreground flex-shrink-0" />
                                    <span class="font-medium">{{ consultation.doctor }}</span>
                                    <span v-if="consultation.doctorSpecialization" class="text-muted-foreground">
                                        - {{ consultation.doctorSpecialization }}
                                    </span>
                                </div>

                                <div class="flex items-start gap-2 text-sm">
                                    <FileText class="h-4 w-4 text-muted-foreground flex-shrink-0 mt-0.5" />
                                    <span class="text-muted-foreground">{{ consultation.reason }}</span>
                                </div>

                                <p v-if="consultation.notes" class="text-xs text-muted-foreground mt-2 pl-6">
                                    {{ consultation.notes }}
                                </p>
                            </div>

                            <div v-if="consultation.appointmentId" class="mt-3 pt-3 border-t">
                                <Link :href="`/patient/profile#appointments`">
                                    <Button variant="ghost" size="sm" class="h-8 text-xs">
                                        Voir les détails
                                        <ChevronRight class="ml-1 h-3 w-3" />
                                    </Button>
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </CardContent>
    </Card>
</template>
