<script setup lang="ts">
import { computed } from 'vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    AlertTriangle,
    Bell,
    CheckCircle2,
    Clock,
    Pill,
    Syringe,
    XCircle,
    ChevronRight
} from 'lucide-vue-next';

interface MedicationReminder {
    id: number;
    name: string;
    dosage: string;
    dueDate: string;
    dueTime?: string;
    taken: boolean;
    type: 'medication' | 'prescription_refill' | 'vaccination' | 'lab_result';
    priority: 'high' | 'medium' | 'low';
    notes?: string;
}

interface Props {
    reminders: MedicationReminder[];
    showAll?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    showAll: false,
});

const emit = defineEmits<{
    markAsTaken: [id: number];
    dismiss: [id: number];
}>();

const sortedReminders = computed(() => {
    return [...props.reminders].sort((a, b) => {
        // Priority order
        const priorityOrder = { high: 0, medium: 1, low: 2 };
        if (priorityOrder[a.priority] !== priorityOrder[b.priority]) {
            return priorityOrder[a.priority] - priorityOrder[b.priority];
        }

        // Then by due date
        return new Date(a.dueDate).getTime() - new Date(b.dueDate).getTime();
    });
});

const overdueReminders = computed(() => {
    const now = new Date();
    return sortedReminders.value.filter(r => !r.taken && new Date(r.dueDate) < now);
});

const todayReminders = computed(() => {
    const today = new Date().toDateString();
    return sortedReminders.value.filter(r => !r.taken && new Date(r.dueDate).toDateString() === today);
});

const upcomingReminders = computed(() => {
    const today = new Date();
    const nextWeek = new Date(today.getTime() + 7 * 24 * 60 * 60 * 1000);
    return sortedReminders.value.filter(r => {
        const dueDate = new Date(r.dueDate);
        return !r.taken && dueDate > today && dueDate <= nextWeek;
    });
});

const getAlertVariant = (reminder: MedicationReminder): 'default' | 'destructive' => {
    if (reminder.priority === 'high' || new Date(reminder.dueDate) < new Date()) {
        return 'destructive';
    }
    return 'default';
};

const getTypeIcon = (type: string) => {
    switch (type) {
        case 'medication':
            return Pill;
        case 'prescription_refill':
            return Pill;
        case 'vaccination':
            return Syringe;
        case 'lab_result':
            return AlertTriangle;
        default:
            return Bell;
    }
};

const getTypeLabel = (type: string): string => {
    switch (type) {
        case 'medication':
            return 'Médicament';
        case 'prescription_refill':
            return 'Renouvellement ordonnance';
        case 'vaccination':
            return 'Vaccination';
        case 'lab_result':
            return 'Résultats disponibles';
        default:
            return 'Rappel';
    }
};

const getPriorityBadgeVariant = (priority: string): 'default' | 'secondary' | 'destructive' => {
    switch (priority) {
        case 'high':
            return 'destructive';
        case 'medium':
            return 'default';
        case 'low':
            return 'secondary';
        default:
            return 'default';
    }
};

const formatDate = (dateString: string): string => {
    const date = new Date(dateString);
    const today = new Date();
    const tomorrow = new Date(today);
    tomorrow.setDate(tomorrow.getDate() + 1);

    if (date.toDateString() === today.toDateString()) {
        return "Aujourd'hui";
    }
    if (date.toDateString() === tomorrow.toDateString()) {
        return 'Demain';
    }
    if (date < today) {
        return 'En retard';
    }

    return date.toLocaleDateString('fr-FR', {
        day: 'numeric',
        month: 'short',
    });
};

const formatTime = (timeString?: string): string => {
    if (!timeString) return '';
    return timeString;
};
</script>

<template>
    <Card>
        <CardHeader>
            <div class="flex items-center justify-between">
                <div>
                    <CardTitle class="flex items-center gap-2">
                        <Bell class="h-5 w-5" />
                        Rappels médicaux
                    </CardTitle>
                    <CardDescription class="mt-1">
                        {{ overdueReminders.length + todayReminders.length }} rappels nécessitent votre attention
                    </CardDescription>
                </div>
            </div>
        </CardHeader>
        <CardContent>
            <div v-if="reminders.length === 0" class="text-center py-12">
                <CheckCircle2 class="mx-auto h-12 w-12 text-green-500 mb-4" />
                <p class="text-lg font-medium text-gray-900 dark:text-white">Tout est à jour!</p>
                <p class="text-sm text-muted-foreground mt-1">
                    Aucun rappel médical en cours
                </p>
            </div>

            <div v-else class="space-y-4">
                <!-- Overdue reminders -->
                <div v-if="overdueReminders.length > 0">
                    <h3 class="text-sm font-semibold text-red-600 dark:text-red-400 mb-2 flex items-center gap-2">
                        <AlertTriangle class="h-4 w-4" />
                        En retard ({{ overdueReminders.length }})
                    </h3>
                    <div class="space-y-2">
                        <Alert
                            v-for="reminder in overdueReminders"
                            :key="reminder.id"
                            variant="destructive"
                        >
                            <component :is="getTypeIcon(reminder.type)" class="h-4 w-4" />
                            <AlertTitle class="flex items-center justify-between">
                                <span>{{ reminder.name }}</span>
                                <Badge :variant="getPriorityBadgeVariant(reminder.priority)" class="ml-2">
                                    {{ reminder.priority === 'high' ? 'Urgent' : reminder.priority === 'medium' ? 'Important' : 'Normal' }}
                                </Badge>
                            </AlertTitle>
                            <AlertDescription class="mt-2">
                                <div class="space-y-1">
                                    <p class="text-sm">{{ getTypeLabel(reminder.type) }} - {{ reminder.dosage }}</p>
                                    <p class="text-xs">
                                        <Clock class="inline h-3 w-3 mr-1" />
                                        Prévu le {{ formatDate(reminder.dueDate) }}
                                        <span v-if="reminder.dueTime"> à {{ formatTime(reminder.dueTime) }}</span>
                                    </p>
                                    <p v-if="reminder.notes" class="text-xs mt-1 opacity-90">{{ reminder.notes }}</p>
                                </div>
                                <div class="flex gap-2 mt-3">
                                    <Button
                                        size="sm"
                                        variant="outline"
                                        class="h-8 text-xs"
                                        @click="emit('markAsTaken', reminder.id)"
                                    >
                                        <CheckCircle2 class="h-3 w-3 mr-1" />
                                        Marquer comme pris
                                    </Button>
                                    <Button
                                        size="sm"
                                        variant="ghost"
                                        class="h-8 text-xs"
                                        @click="emit('dismiss', reminder.id)"
                                    >
                                        Reporter
                                    </Button>
                                </div>
                            </AlertDescription>
                        </Alert>
                    </div>
                </div>

                <!-- Today's reminders -->
                <div v-if="todayReminders.length > 0">
                    <h3 class="text-sm font-semibold text-blue-600 dark:text-blue-400 mb-2 flex items-center gap-2">
                        <Bell class="h-4 w-4" />
                        Aujourd'hui ({{ todayReminders.length }})
                    </h3>
                    <div class="space-y-2">
                        <Alert
                            v-for="reminder in todayReminders"
                            :key="reminder.id"
                            class="border-blue-200 dark:border-blue-800"
                        >
                            <component :is="getTypeIcon(reminder.type)" class="h-4 w-4 text-blue-600 dark:text-blue-400" />
                            <AlertTitle class="flex items-center justify-between">
                                <span>{{ reminder.name }}</span>
                                <Badge :variant="getPriorityBadgeVariant(reminder.priority)" class="ml-2">
                                    {{ reminder.priority === 'high' ? 'Urgent' : reminder.priority === 'medium' ? 'Important' : 'Normal' }}
                                </Badge>
                            </AlertTitle>
                            <AlertDescription class="mt-2">
                                <div class="space-y-1">
                                    <p class="text-sm">{{ getTypeLabel(reminder.type) }} - {{ reminder.dosage }}</p>
                                    <p class="text-xs">
                                        <Clock class="inline h-3 w-3 mr-1" />
                                        <span v-if="reminder.dueTime">À prendre à {{ formatTime(reminder.dueTime) }}</span>
                                        <span v-else>À prendre aujourd'hui</span>
                                    </p>
                                    <p v-if="reminder.notes" class="text-xs mt-1 opacity-75">{{ reminder.notes }}</p>
                                </div>
                                <div class="flex gap-2 mt-3">
                                    <Button
                                        size="sm"
                                        variant="default"
                                        class="h-8 text-xs"
                                        @click="emit('markAsTaken', reminder.id)"
                                    >
                                        <CheckCircle2 class="h-3 w-3 mr-1" />
                                        Marquer comme pris
                                    </Button>
                                    <Button
                                        size="sm"
                                        variant="ghost"
                                        class="h-8 text-xs"
                                        @click="emit('dismiss', reminder.id)"
                                    >
                                        Reporter
                                    </Button>
                                </div>
                            </AlertDescription>
                        </Alert>
                    </div>
                </div>

                <!-- Upcoming reminders -->
                <div v-if="upcomingReminders.length > 0 && showAll">
                    <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-400 mb-2 flex items-center gap-2">
                        <Clock class="h-4 w-4" />
                        Prochainement ({{ upcomingReminders.length }})
                    </h3>
                    <div class="space-y-2">
                        <Alert
                            v-for="reminder in upcomingReminders.slice(0, 3)"
                            :key="reminder.id"
                            class="border-gray-200 dark:border-gray-700"
                        >
                            <component :is="getTypeIcon(reminder.type)" class="h-4 w-4" />
                            <AlertTitle class="flex items-center justify-between">
                                <span>{{ reminder.name }}</span>
                                <span class="text-xs text-muted-foreground">{{ formatDate(reminder.dueDate) }}</span>
                            </AlertTitle>
                            <AlertDescription class="mt-2">
                                <p class="text-sm">{{ getTypeLabel(reminder.type) }} - {{ reminder.dosage }}</p>
                                <p v-if="reminder.notes" class="text-xs mt-1 opacity-75">{{ reminder.notes }}</p>
                            </AlertDescription>
                        </Alert>
                    </div>
                </div>
            </div>
        </CardContent>
    </Card>
</template>
