<script setup lang="ts">
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { useTranslation } from '@/composables/features/useI18n';
import { AlertTriangle, Bell, CheckCircle2, Clock, Pill, Syringe } from 'lucide-vue-next';
import { computed } from 'vue';

const { t } = useTranslation();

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
    return sortedReminders.value.filter((r) => !r.taken && new Date(r.dueDate) < now);
});

const todayReminders = computed(() => {
    const today = new Date().toDateString();
    return sortedReminders.value.filter((r) => !r.taken && new Date(r.dueDate).toDateString() === today);
});

const upcomingReminders = computed(() => {
    const today = new Date();
    const nextWeek = new Date(today.getTime() + 7 * 24 * 60 * 60 * 1000);
    return sortedReminders.value.filter((r) => {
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
            return t('ui.medication_alerts.type_medication');
        case 'prescription_refill':
            return t('ui.medication_alerts.type_prescription_refill');
        case 'vaccination':
            return t('ui.medication_alerts.type_vaccination');
        case 'lab_result':
            return t('ui.medication_alerts.type_lab_result');
        default:
            return t('ui.medication_alerts.type_reminder');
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
        return t('ui.medication_alerts.today');
    }
    if (date.toDateString() === tomorrow.toDateString()) {
        return t('messages.tomorrow');
    }
    if (date < today) {
        return t('ui.medication_alerts.overdue');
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
                        {{ t('ui.medication_alerts.title') }}
                    </CardTitle>
                    <CardDescription class="mt-1">
                        {{ t('ui.medication_alerts.reminders_count', { count: overdueReminders.length + todayReminders.length }) }}
                    </CardDescription>
                </div>
            </div>
        </CardHeader>
        <CardContent>
            <div v-if="reminders.length === 0" class="py-12 text-center">
                <CheckCircle2 class="mx-auto mb-4 h-12 w-12 text-green-500" />
                <p class="text-lg font-medium text-gray-900 dark:text-white">{{ t('ui.medication_alerts.all_up_to_date') }}</p>
                <p class="mt-1 text-sm text-muted-foreground">{{ t('ui.medication_alerts.no_reminders') }}</p>
            </div>

            <div v-else class="space-y-4">
                <!-- Overdue reminders -->
                <div v-if="overdueReminders.length > 0">
                    <h3 class="mb-2 flex items-center gap-2 text-sm font-semibold text-red-600 dark:text-red-400">
                        <AlertTriangle class="h-4 w-4" />
                        {{ t('ui.medication_alerts.overdue') }} ({{ overdueReminders.length }})
                    </h3>
                    <div class="space-y-2">
                        <Alert v-for="reminder in overdueReminders" :key="reminder.id" variant="destructive">
                            <component :is="getTypeIcon(reminder.type)" class="h-4 w-4" />
                            <AlertTitle class="flex items-center justify-between">
                                <span>{{ reminder.name }}</span>
                                <Badge :variant="getPriorityBadgeVariant(reminder.priority)" class="ml-2">
                                    {{
                                        reminder.priority === 'high'
                                            ? t('ui.medication_alerts.priority_urgent')
                                            : reminder.priority === 'medium'
                                              ? t('ui.medication_alerts.priority_important')
                                              : t('ui.medication_alerts.priority_normal')
                                    }}
                                </Badge>
                            </AlertTitle>
                            <AlertDescription class="mt-2">
                                <div class="space-y-1">
                                    <p class="text-sm">{{ getTypeLabel(reminder.type) }} - {{ reminder.dosage }}</p>
                                    <p class="text-xs">
                                        <Clock class="mr-1 inline h-3 w-3" />
                                        {{ t('ui.medication_alerts.scheduled_for') }} {{ formatDate(reminder.dueDate) }}
                                        <span v-if="reminder.dueTime"> à {{ formatTime(reminder.dueTime) }}</span>
                                    </p>
                                    <p v-if="reminder.notes" class="mt-1 text-xs opacity-90">{{ reminder.notes }}</p>
                                </div>
                                <div class="mt-3 flex gap-2">
                                    <Button size="sm" variant="outline" class="h-8 text-xs" @click="emit('markAsTaken', reminder.id)">
                                        <CheckCircle2 class="mr-1 h-3 w-3" />
                                        {{ t('ui.medication_alerts.mark_as_taken') }}
                                    </Button>
                                    <Button size="sm" variant="ghost" class="h-8 text-xs" @click="emit('dismiss', reminder.id)">
                                        {{ t('ui.medication_alerts.postpone') }}
                                    </Button>
                                </div>
                            </AlertDescription>
                        </Alert>
                    </div>
                </div>

                <!-- Today's reminders -->
                <div v-if="todayReminders.length > 0">
                    <h3 class="mb-2 flex items-center gap-2 text-sm font-semibold text-blue-600 dark:text-blue-400">
                        <Bell class="h-4 w-4" />
                        {{ t('ui.medication_alerts.today') }} ({{ todayReminders.length }})
                    </h3>
                    <div class="space-y-2">
                        <Alert v-for="reminder in todayReminders" :key="reminder.id" class="border-blue-200 dark:border-blue-800">
                            <component :is="getTypeIcon(reminder.type)" class="h-4 w-4 text-blue-600 dark:text-blue-400" />
                            <AlertTitle class="flex items-center justify-between">
                                <span>{{ reminder.name }}</span>
                                <Badge :variant="getPriorityBadgeVariant(reminder.priority)" class="ml-2">
                                    {{
                                        reminder.priority === 'high'
                                            ? t('ui.medication_alerts.priority_urgent')
                                            : reminder.priority === 'medium'
                                              ? t('ui.medication_alerts.priority_important')
                                              : t('ui.medication_alerts.priority_normal')
                                    }}
                                </Badge>
                            </AlertTitle>
                            <AlertDescription class="mt-2">
                                <div class="space-y-1">
                                    <p class="text-sm">{{ getTypeLabel(reminder.type) }} - {{ reminder.dosage }}</p>
                                    <p class="text-xs">
                                        <Clock class="mr-1 inline h-3 w-3" />
                                        <span v-if="reminder.dueTime"
                                            >{{ t('ui.medication_alerts.take_at') }} {{ formatTime(reminder.dueTime) }}</span
                                        >
                                        <span v-else>{{ t('ui.medication_alerts.take_today') }}</span>
                                    </p>
                                    <p v-if="reminder.notes" class="mt-1 text-xs opacity-75">{{ reminder.notes }}</p>
                                </div>
                                <div class="mt-3 flex gap-2">
                                    <Button size="sm" variant="default" class="h-8 text-xs" @click="emit('markAsTaken', reminder.id)">
                                        <CheckCircle2 class="mr-1 h-3 w-3" />
                                        {{ t('ui.medication_alerts.mark_as_taken') }}
                                    </Button>
                                    <Button size="sm" variant="ghost" class="h-8 text-xs" @click="emit('dismiss', reminder.id)">
                                        {{ t('ui.medication_alerts.postpone') }}
                                    </Button>
                                </div>
                            </AlertDescription>
                        </Alert>
                    </div>
                </div>

                <!-- Upcoming reminders -->
                <div v-if="upcomingReminders.length > 0 && showAll">
                    <h3 class="mb-2 flex items-center gap-2 text-sm font-semibold text-gray-600 dark:text-gray-400">
                        <Clock class="h-4 w-4" />
                        {{ t('ui.medication_alerts.upcoming') }} ({{ upcomingReminders.length }})
                    </h3>
                    <div class="space-y-2">
                        <Alert v-for="reminder in upcomingReminders.slice(0, 3)" :key="reminder.id" class="border-gray-200 dark:border-gray-700">
                            <component :is="getTypeIcon(reminder.type)" class="h-4 w-4" />
                            <AlertTitle class="flex items-center justify-between">
                                <span>{{ reminder.name }}</span>
                                <span class="text-xs text-muted-foreground">{{ formatDate(reminder.dueDate) }}</span>
                            </AlertTitle>
                            <AlertDescription class="mt-2">
                                <p class="text-sm">{{ getTypeLabel(reminder.type) }} - {{ reminder.dosage }}</p>
                                <p v-if="reminder.notes" class="mt-1 text-xs opacity-75">{{ reminder.notes }}</p>
                            </AlertDescription>
                        </Alert>
                    </div>
                </div>
            </div>
        </CardContent>
    </Card>
</template>
