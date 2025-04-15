<script setup lang="ts">
import { ref } from 'vue';
import { Button } from '@/components/ui/button';

interface Slot {
    id: string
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
    emit('update:selected',!!slot);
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

        <p class="text-lg font-medium mb-2">Bitte wählen Sie ihr gewünschtes Zeitfenster aus:</p>
        <p class="text-lg font-bold text-gray-500 uppercase mb-6">
            {{ formatDate(date) }}
        </p>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
            <button
                v-for="slot in slots"
                :key="slot.id"
                @click="selectSlot(slot)"
                :class="[
          'p-2 rounded-md border text-left',
          selectedSlot?.time === slot.time ? 'bg-orange-500 text-white border-orange-600' : 'bg-red-100 text-gray-900 hover:bg-red-200',
        ]"
            >
                <div class="font-semibold">{{ slot.time }} </div>
                <div class="text-xs">{{ slot.doctor }}  </div>
                <div class="text-sm hidden" >{{ slot.id }}</div>
            </button>
        </div>

    </div>
</template>
