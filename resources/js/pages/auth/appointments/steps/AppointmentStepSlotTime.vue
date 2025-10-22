<script setup lang="ts">
import { ref, computed } from 'vue';
import { Button } from '@/components/ui/button';
import AvailabilityCalendar from '@/components/appointment/AvailabilityCalendar.vue';
import QuickDatePicker from '@/components/appointment/QuickDatePicker.vue';
import SelectInput from '@/components/appointment/form/appointment/SelectInput.vue';

interface Props {
    doctor: string;
    doctorOptions: Array<{ id: number; value: number; name: string }>;
    doctorError?: string;
    noSlots?: boolean;
    date: string;
    formSubmitted?: boolean;
    availableSlots?: any[];
}

const props = withDefaults(defineProps<Props>(), {
    doctorError: '',
    noSlots: false,
    formSubmitted: false,
    availableSlots: () => []
});

const emit = defineEmits<{
    'update:doctor': [value: string];
    'update:date': [value: string];
}>();

const selectedTab = ref('quick');

/**
 * Handle date selection from calendar or quick picker
 */
function handleDateSelect(date: string, slotsCount: number) {
    emit('update:date', date);
}

/**
 * Handle doctor change
 */
function handleDoctorChange(value: string) {
    emit('update:doctor', value);
    // Reset date when doctor changes
    emit('update:date', '');
}
</script>

<template>
    <div class="space-y-6">
        <!-- Doctor Selection -->
        <div>
            <SelectInput
                label="Wählen Sie einen Arzt"
                placeholder="Bitte Arzt auswählen"
                :options="doctorOptions"
                :modelValue="doctor"
                @update:modelValue="handleDoctorChange"
                :error="doctorError"
                required
            />
        </div>

        <!-- Date Selection - Only show if doctor is selected -->
        <div v-if="doctor" class="space-y-4">
            <!-- Tab Buttons -->
            <div class="flex gap-2 rounded-lg border border-gray-200 bg-gray-50 p-1 dark:border-gray-700 dark:bg-gray-900">
                <Button
                    @click="selectedTab = 'quick'"
                    :variant="selectedTab === 'quick' ? 'default' : 'ghost'"
                    class="flex-1"
                >
                    Schnellauswahl
                </Button>
                <Button
                    @click="selectedTab = 'calendar'"
                    :variant="selectedTab === 'calendar' ? 'default' : 'ghost'"
                    class="flex-1"
                >
                    Kalenderansicht
                </Button>
            </div>

            <!-- Quick Date Picker View -->
            <div v-if="selectedTab === 'quick'" class="space-y-4">
                <QuickDatePicker
                    :available-slots="availableSlots"
                    :modelValue="date"
                    @update:modelValue="emit('update:date', $event)"
                    @select="handleDateSelect"
                    :max-suggestions="5"
                />

                <div class="text-center">
                    <button
                        @click="selectedTab = 'calendar'"
                        class="text-sm text-primary hover:underline"
                    >
                        Oder wählen Sie ein anderes Datum im Kalender
                    </button>
                </div>
            </div>

            <!-- Calendar View -->
            <div v-if="selectedTab === 'calendar'">
                <AvailabilityCalendar
                    :available-slots="availableSlots"
                    :modelValue="date"
                    @update:modelValue="emit('update:date', $event)"
                    @select="handleDateSelect"
                    :minDate="new Date().toISOString().split('T')[0]"
                />
            </div>
        </div>

        <!-- Helper text when no doctor selected -->
        <div v-else class="rounded-lg border border-dashed border-gray-300 bg-gray-50 p-6 text-center dark:border-gray-700 dark:bg-gray-900">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Bitte wählen Sie zuerst einen Arzt aus
            </p>
        </div>

        <!-- No slots message -->
        <div
            v-if="noSlots && doctor && date"
            class="rounded-lg border border-yellow-200 bg-yellow-50 p-4 text-yellow-800 dark:border-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-300"
        >
            <p class="text-sm font-medium">
                Keine Termine für diesen Tag verfügbar
            </p>
            <p class="mt-1 text-xs">
                Bitte wählen Sie einen anderen Tag oder Arzt aus
            </p>
        </div>
    </div>
</template>
