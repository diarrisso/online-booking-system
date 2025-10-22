<script setup lang="ts">
import { computed } from 'vue';
import { Calendar, Clock, ChevronRight, User } from 'lucide-vue-next';
import { Button } from '@/components/ui/button';
import { cn } from '@/lib/utils';

interface TimeSlot {
    id: string | number;
    time: string;
    doctor: string;
    date: string;
}

interface Props {
    availableSlots: TimeSlot[];
    modelValue?: string;
    showAllWeekSlots?: boolean;
    groupByDoctor?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    modelValue: '',
    showAllWeekSlots: true,
    groupByDoctor: true
});

const emit = defineEmits<{
    'update:modelValue': [value: string];
    'select': [date: string, slotsCount: number];
    'selectSlot': [slot: TimeSlot];
}>();

/**
 * Get current week date range
 */
const currentWeekRange = computed(() => {
    const today = new Date();
    const startOfWeek = new Date(today);
    startOfWeek.setDate(today.getDate() - today.getDay() + 1); // Monday

    const endOfWeek = new Date(startOfWeek);
    endOfWeek.setDate(startOfWeek.getDate() + 6); // Sunday

    return { start: startOfWeek, end: endOfWeek };
});

/**
 * Filter slots for current week
 */
const weekSlots = computed(() => {
    const { start, end } = currentWeekRange.value;

    return props.availableSlots.filter(slot => {
        const slotDate = new Date(slot.date);
        return slotDate >= start && slotDate <= end;
    });
});

/**
 * Group slots by doctor and date
 */
const slotsByDoctor = computed(() => {
    if (!props.groupByDoctor) return null;

    const grouped = new Map<string, Map<string, TimeSlot[]>>();

    weekSlots.value.forEach(slot => {
        if (!grouped.has(slot.doctor)) {
            grouped.set(slot.doctor, new Map());
        }

        const doctorDates = grouped.get(slot.doctor)!;
        if (!doctorDates.has(slot.date)) {
            doctorDates.set(slot.date, []);
        }

        doctorDates.get(slot.date)!.push(slot);
    });

    // Convert to array and sort
    return Array.from(grouped.entries()).map(([doctor, dates]) => ({
        doctor,
        dates: Array.from(dates.entries())
            .map(([date, slots]) => ({
                date,
                slots: slots.sort((a, b) => a.time.localeCompare(b.time)),
                count: slots.length,
                label: formatDateLabel(date),
                dayName: formatDayName(date),
                timeRange: getTimeRange(slots)
            }))
            .sort((a, b) => new Date(a.date).getTime() - new Date(b.date).getTime())
    }));
});

/**
 * Get total slots count for display
 */
const totalSlotsCount = computed(() => weekSlots.value.length);

/**
 * Select a specific slot
 */
function selectSlot(slot: TimeSlot) {
    emit('update:modelValue', slot.date);
    emit('select', slot.date, 1);
    emit('selectSlot', slot);
}

/**
 * Format date label
 */
function formatDateLabel(dateStr: string): string {
    const date = new Date(dateStr);
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    const diffTime = date.getTime() - today.getTime();
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

    if (diffDays === 0) return 'Heute';
    if (diffDays === 1) return 'Morgen';
    if (diffDays === 2) return 'Übermorgen';

    return date.toLocaleDateString('de-DE', {
        day: 'numeric',
        month: 'short'
    });
}

/**
 * Format day name
 */
function formatDayName(dateStr: string): string {
    const date = new Date(dateStr);
    return date.toLocaleDateString('de-DE', { weekday: 'short' });
}

/**
 * Format full date
 */
function formatFullDate(dateStr: string): string {
    const date = new Date(dateStr);
    return date.toLocaleDateString('de-DE', {
        weekday: 'long',
        day: 'numeric',
        month: 'long'
    });
}

/**
 * Get time range for slots
 */
function getTimeRange(slots: TimeSlot[]): string {
    if (slots.length === 0) return '';

    const times = slots.map(s => s.time).sort();
    const first = times[0];
    const last = times[times.length - 1];

    if (times.length === 1) return first;
    return `${first} - ${last}`;
}

/**
 * Get week display string
 */
const weekDisplay = computed(() => {
    const { start, end } = currentWeekRange.value;
    return `${start.getDate()}.${start.getMonth() + 1} - ${end.getDate()}.${end.getMonth() + 1}.${end.getFullYear()}`;
});
</script>

<template>
    <div class="space-y-4">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <Clock class="h-5 w-5 text-gray-500 dark:text-gray-400" />
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white">
                        Verfügbare Termine diese Woche
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        {{ weekDisplay }}
                    </p>
                </div>
            </div>
            <div class="rounded-full bg-primary/10 px-3 py-1 text-sm font-semibold text-primary">
                {{ totalSlotsCount }} {{ totalSlotsCount === 1 ? 'Termin' : 'Termine' }}
            </div>
        </div>

        <!-- No slots available -->
        <div
            v-if="totalSlotsCount === 0"
            class="rounded-lg border border-dashed border-gray-300 p-8 text-center dark:border-gray-700"
        >
            <Calendar class="mx-auto mb-3 h-12 w-12 text-gray-400" />
            <p class="text-sm font-medium text-gray-900 dark:text-white">
                Keine Termine diese Woche verfügbar
            </p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                Versuchen Sie die Kalenderansicht für spätere Termine
            </p>
        </div>

        <!-- Slots grouped by doctor -->
        <div v-else class="space-y-6">
            <div
                v-for="doctorGroup in slotsByDoctor"
                :key="doctorGroup.doctor"
                class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800"
            >
                <!-- Doctor Header -->
                <div class="mb-4 flex items-center gap-3 border-b border-gray-200 pb-3 dark:border-gray-700">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary/10">
                        <User class="h-5 w-5 text-primary" />
                    </div>
                    <div class="flex-1">
                        <h4 class="font-semibold text-gray-900 dark:text-white">
                            {{ doctorGroup.doctor }}
                        </h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ doctorGroup.dates.reduce((sum, d) => sum + d.count, 0) }} Termine verfügbar
                        </p>
                    </div>
                </div>

                <!-- Dates for this doctor -->
                <div class="space-y-2">
                    <div
                        v-for="dateGroup in doctorGroup.dates"
                        :key="dateGroup.date"
                        class="space-y-2"
                    >
                        <!-- Date Header -->
                        <div class="flex items-baseline gap-2 text-sm">
                            <span class="font-semibold text-gray-900 dark:text-white">
                                {{ dateGroup.label }}
                            </span>
                            <span class="text-gray-500 dark:text-gray-400">
                                {{ dateGroup.dayName }}, {{ formatFullDate(dateGroup.date).split(',')[1] }}
                            </span>
                        </div>

                        <!-- Time slots for this date -->
                        <div class="grid grid-cols-3 gap-2 sm:grid-cols-4 md:grid-cols-5 lg:grid-cols-6">
                            <button
                                v-for="slot in dateGroup.slots"
                                :key="slot.id"
                                @click="selectSlot(slot)"
                                :class="cn(
                                    'group rounded-lg border px-3 py-2 text-center text-sm font-medium transition-all',
                                    'hover:border-primary hover:bg-primary hover:text-white',
                                    'focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2',
                                    'border-gray-200 bg-white text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white',
                                    'dark:hover:bg-primary dark:hover:text-white'
                                )"
                            >
                                {{ slot.time }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alternative view hint -->
        <div
            v-if="totalSlotsCount > 0"
            class="rounded-lg bg-blue-50 p-3 text-center dark:bg-blue-900/20"
        >
            <p class="text-xs text-blue-700 dark:text-blue-300">
                💡 Tipp: Nutzen Sie die Kalenderansicht für eine Übersicht weiterer Wochen
            </p>
        </div>
    </div>
</template>
