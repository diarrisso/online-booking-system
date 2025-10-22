<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { ChevronLeft, ChevronRight, Calendar } from 'lucide-vue-next';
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
    minDate?: string;
    maxDate?: string;
    disabled?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    modelValue: '',
    minDate: '',
    maxDate: '',
    disabled: false
});

const emit = defineEmits<{
    'update:modelValue': [value: string];
    'select': [date: string, slotsCount: number];
}>();

const currentMonth = ref(new Date());
const selectedDate = ref(props.modelValue);

// Watch for external changes
watch(() => props.modelValue, (newValue) => {
    selectedDate.value = newValue;
});

/**
 * Get calendar days for current month
 */
const calendarDays = computed(() => {
    const year = currentMonth.value.getFullYear();
    const month = currentMonth.value.getMonth();

    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);

    // Get day of week (0 = Sunday, 1 = Monday, etc.)
    const firstDayOfWeek = firstDay.getDay();
    const daysInMonth = lastDay.getDate();

    const days: Array<{
        date: Date;
        dateStr: string;
        isCurrentMonth: boolean;
        isToday: boolean;
        isDisabled: boolean;
        slotsCount: number;
        hasSlots: boolean;
    }> = [];

    // Add previous month days to fill the first week
    const prevMonthLastDay = new Date(year, month, 0).getDate();
    const daysFromPrevMonth = firstDayOfWeek === 0 ? 6 : firstDayOfWeek - 1;

    for (let i = daysFromPrevMonth; i > 0; i--) {
        const date = new Date(year, month - 1, prevMonthLastDay - i + 1);
        days.push(createDayObject(date, false));
    }

    // Add current month days
    for (let day = 1; day <= daysInMonth; day++) {
        const date = new Date(year, month, day);
        days.push(createDayObject(date, true));
    }

    // Add next month days to fill the last week
    const remainingDays = 42 - days.length; // 6 weeks * 7 days
    for (let day = 1; day <= remainingDays; day++) {
        const date = new Date(year, month + 1, day);
        days.push(createDayObject(date, false));
    }

    return days;
});

/**
 * Create day object with availability info
 */
function createDayObject(date: Date, isCurrentMonth: boolean) {
    const dateStr = formatDate(date);
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    const minDateObj = props.minDate ? new Date(props.minDate) : new Date();
    minDateObj.setHours(0, 0, 0, 0);

    const maxDateObj = props.maxDate ? new Date(props.maxDate) : null;
    if (maxDateObj) maxDateObj.setHours(23, 59, 59, 999);

    const isDisabled = props.disabled ||
        date < minDateObj ||
        (maxDateObj && date > maxDateObj);

    const slotsForDate = props.availableSlots.filter(slot => slot.date === dateStr);

    return {
        date,
        dateStr,
        isCurrentMonth,
        isToday: dateStr === formatDate(today),
        isDisabled,
        slotsCount: slotsForDate.length,
        hasSlots: slotsForDate.length > 0
    };
}

/**
 * Select a date
 */
function selectDate(day: any) {
    if (day.isDisabled) return;

    selectedDate.value = day.dateStr;
    emit('update:modelValue', day.dateStr);
    emit('select', day.dateStr, day.slotsCount);
}

/**
 * Navigate months
 */
function previousMonth() {
    currentMonth.value = new Date(
        currentMonth.value.getFullYear(),
        currentMonth.value.getMonth() - 1,
        1
    );
}

function nextMonth() {
    currentMonth.value = new Date(
        currentMonth.value.getFullYear(),
        currentMonth.value.getMonth() + 1,
        1
    );
}

/**
 * Format date to YYYY-MM-DD
 */
function formatDate(date: Date): string {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

/**
 * Month/Year display
 */
const currentMonthLabel = computed(() => {
    return currentMonth.value.toLocaleDateString('de-DE', {
        month: 'long',
        year: 'numeric'
    });
});

const weekDays = ['Mo', 'Di', 'Mi', 'Do', 'Fr', 'Sa', 'So'];
</script>

<template>
    <div class="w-full rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
        <!-- Header -->
        <div class="mb-4 flex items-center justify-between">
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-900 dark:text-white">
                <Calendar class="h-5 w-5" />
                Verfügbare Termine
            </h3>

            <div class="flex items-center gap-2">
                <Button
                    variant="outline"
                    size="icon"
                    @click="previousMonth"
                    class="h-8 w-8"
                >
                    <ChevronLeft class="h-4 w-4" />
                </Button>

                <span class="min-w-[150px] text-center text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ currentMonthLabel }}
                </span>

                <Button
                    variant="outline"
                    size="icon"
                    @click="nextMonth"
                    class="h-8 w-8"
                >
                    <ChevronRight class="h-4 w-4" />
                </Button>
            </div>
        </div>

        <!-- Week days -->
        <div class="mb-2 grid grid-cols-7 gap-1">
            <div
                v-for="day in weekDays"
                :key="day"
                class="text-center text-xs font-medium text-gray-600 dark:text-gray-400"
            >
                {{ day }}
            </div>
        </div>

        <!-- Calendar grid -->
        <div class="grid grid-cols-7 gap-1">
            <button
                v-for="(day, index) in calendarDays"
                :key="index"
                @click="selectDate(day)"
                :disabled="day.isDisabled"
                :class="cn(
                    'relative min-h-[60px] rounded-lg border p-2 text-left transition-all',
                    'hover:border-primary hover:bg-primary/5 dark:hover:bg-primary/10',
                    'focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2',

                    // Current month vs other months
                    day.isCurrentMonth
                        ? 'border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800'
                        : 'border-gray-100 bg-gray-50 dark:border-gray-800 dark:bg-gray-900',

                    // Today
                    day.isToday && 'ring-2 ring-blue-500',

                    // Selected
                    selectedDate === day.dateStr && 'border-primary bg-primary text-white dark:bg-primary',

                    // Disabled
                    day.isDisabled && 'cursor-not-allowed opacity-40',

                    // Has slots
                    !day.isDisabled && day.hasSlots && 'border-green-300 dark:border-green-700',

                    // No slots
                    !day.isDisabled && !day.hasSlots && 'opacity-60'
                )"
            >
                <!-- Day number -->
                <div
                    :class="cn(
                        'text-sm font-medium',
                        day.isCurrentMonth
                            ? 'text-gray-900 dark:text-gray-100'
                            : 'text-gray-400 dark:text-gray-600',
                        selectedDate === day.dateStr && 'text-white'
                    )"
                >
                    {{ day.date.getDate() }}
                </div>

                <!-- Availability indicator -->
                <div
                    v-if="day.hasSlots && !day.isDisabled"
                    :class="cn(
                        'mt-1 text-xs font-semibold',
                        selectedDate === day.dateStr
                            ? 'text-white'
                            : 'text-green-600 dark:text-green-400'
                    )"
                >
                    {{ day.slotsCount }} {{ day.slotsCount === 1 ? 'Termin' : 'Termine' }}
                </div>

                <!-- No slots indicator -->
                <div
                    v-else-if="!day.isDisabled && day.isCurrentMonth"
                    class="mt-1 text-xs text-gray-400 dark:text-gray-600"
                >
                    Keine Termine
                </div>

                <!-- Today badge -->
                <div
                    v-if="day.isToday"
                    class="absolute right-1 top-1 h-2 w-2 rounded-full bg-blue-500"
                    title="Heute"
                />
            </button>
        </div>

        <!-- Legend -->
        <div class="mt-4 flex flex-wrap gap-3 border-t border-gray-200 pt-4 text-xs dark:border-gray-700">
            <div class="flex items-center gap-2">
                <div class="h-4 w-4 rounded border-2 border-blue-500"></div>
                <span class="text-gray-600 dark:text-gray-400">Heute</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="h-4 w-4 rounded border-2 border-green-300 bg-white dark:border-green-700 dark:bg-gray-800"></div>
                <span class="text-gray-600 dark:text-gray-400">Verfügbar</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="h-4 w-4 rounded border-2 border-primary bg-primary"></div>
                <span class="text-gray-600 dark:text-gray-400">Ausgewählt</span>
            </div>
        </div>
    </div>
</template>
