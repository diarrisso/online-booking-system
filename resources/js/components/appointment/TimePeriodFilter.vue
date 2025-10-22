<script setup lang="ts">
import { computed } from 'vue';
import { Sunrise, Sun, Sunset } from 'lucide-vue-next';
import { cn } from '@/lib/utils';

export type TimePeriod = 'all' | 'morning' | 'afternoon' | 'evening';

interface Props {
    modelValue: TimePeriod;
    availableSlots: any[];
    selectedDate?: string;
}

const props = withDefaults(defineProps<Props>(), {
    modelValue: 'all',
    selectedDate: ''
});

const emit = defineEmits<{
    'update:modelValue': [value: TimePeriod];
}>();

/**
 * Time period options with icons and labels
 */
const periods = [
    {
        value: 'all' as TimePeriod,
        label: 'Alle',
        icon: Sun,
        range: 'Ganztags'
    },
    {
        value: 'morning' as TimePeriod,
        label: 'Morgen',
        icon: Sunrise,
        range: '06:00 - 12:00'
    },
    {
        value: 'afternoon' as TimePeriod,
        label: 'Nachmittag',
        icon: Sun,
        range: '12:00 - 17:00'
    },
    {
        value: 'evening' as TimePeriod,
        label: 'Abend',
        icon: Sunset,
        range: '17:00 - 22:00'
    }
];

/**
 * Get slots count for each period
 */
const periodCounts = computed(() => {
    const counts = {
        all: props.availableSlots.length,
        morning: 0,
        afternoon: 0,
        evening: 0
    };

    props.availableSlots.forEach(slot => {
        const hour = parseInt(slot.time.split(':')[0]);

        if (hour >= 6 && hour < 12) counts.morning++;
        else if (hour >= 12 && hour < 17) counts.afternoon++;
        else if (hour >= 17 && hour < 22) counts.evening++;
    });

    return counts;
});

/**
 * Select period
 */
function selectPeriod(period: TimePeriod) {
    emit('update:modelValue', period);
}
</script>

<template>
    <div class="space-y-3">
        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">
            Tageszeit
        </h3>

        <div class="grid grid-cols-2 gap-2 lg:grid-cols-4">
            <button
                v-for="period in periods"
                :key="period.value"
                @click="selectPeriod(period.value)"
                :disabled="period.value !== 'all' && periodCounts[period.value] === 0"
                :class="cn(
                    'flex flex-col items-center gap-2 rounded-lg border p-3 transition-all',
                    'hover:border-primary hover:bg-primary/5 dark:hover:bg-primary/10',
                    'focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2',
                    'disabled:cursor-not-allowed disabled:opacity-40',
                    modelValue === period.value
                        ? 'border-primary bg-primary/10 dark:bg-primary/20'
                        : 'border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800'
                )"
            >
                <!-- Icon -->
                <component
                    :is="period.icon"
                    :class="cn(
                        'h-6 w-6',
                        modelValue === period.value
                            ? 'text-primary'
                            : 'text-gray-600 dark:text-gray-400'
                    )"
                />

                <!-- Label -->
                <div class="text-center">
                    <div
                        :class="cn(
                            'text-sm font-medium',
                            modelValue === period.value
                                ? 'text-primary'
                                : 'text-gray-900 dark:text-white'
                        )"
                    >
                        {{ period.label }}
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">
                        {{ period.range }}
                    </div>

                    <!-- Count badge -->
                    <div
                        v-if="period.value !== 'all'"
                        :class="cn(
                            'mt-1 inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold',
                            periodCounts[period.value] > 0
                                ? modelValue === period.value
                                    ? 'bg-primary text-white'
                                    : 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400'
                                : 'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-500'
                        )"
                    >
                        {{ periodCounts[period.value] }}
                    </div>
                </div>
            </button>
        </div>
    </div>
</template>
