<script setup lang="ts">
import { ref } from 'vue';
import { Button } from '@/components/ui/button';

interface Slot {
    id: string;
    time: string;
    doctor: string;
}

const props = defineProps<{
    date: string;
    slots: Slot[];
    isChoise: false;
}>();

const emit = defineEmits(['select', 'update:selected']);

const selectedSlot = ref<Slot | null>(null);

const selectSlot = (slot: Slot) => {
    selectedSlot.value = slot;
    emit('select', slot);
    emit('update:selected', !!slot);
    emit('valid', !!slot);
};

const formatDate = (dateStr: string) => {
    const date = new Date(dateStr);
    return date.toLocaleDateString('de-DE', {
        weekday: 'long',
        day: '2-digit',
        month: 'long',
        year: 'numeric',
    });
};
</script>

<template>
    <div>
        <p class="mb-2 text-lg font-medium">Bitte wählen Sie ihr gewünschtes Zeitfenster aus:</p>
        <p class="mb-6 text-lg font-bold uppercase text-gray-500">
            {{ formatDate(date) }}
        </p>

        <div class="grid grid-cols-2 gap-2 md:grid-cols-4">
            <Button
                v-for="slot in slots"
                :key="slot.id"
                @click="selectSlot(slot)"
                :class="[
                    'rounded-md border p-2 text-left',
                    selectedSlot?.time === slot.time ? 'border-orange-600 bg-orange-500 text-white' : 'bg-red-100 text-gray-900 hover:bg-red-200',
                ]"
            >
                <div class="font-semibold">{{ slot.time }}</div>
                <div class="text-xs">{{ slot.doctor }}</div>
                <div class="hidden text-sm">{{ slot.id }}</div>
            </Button>
        </div>
    </div>
</template>
