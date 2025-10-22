<template>
    <div class="relative w-full">
        <label v-if="label" class="block text-sm font-medium mb-1">{{ label }}</label>
        <div
            class="w-full border border-gray-300 dark:border-gray-600 rounded-md p-4 h-16 cursor-pointer bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors"
            @click="triggerInputClick"
        >
            <span v-if="formattedDate" class="text-gray-900 dark:text-white">{{ formattedDate }}</span>
            <span v-else class="text-gray-400 dark:text-gray-500">{{ placeholder }}</span>
        </div>

        <input
            ref="hiddenInput"
            type="date"
            :value="modelValue"
            @input="handleInput"
            :min="minDate"
            :max="maxDate"
            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
            :disabled="disabled"
        />

        <p v-if="errorMessage" class="text-red-500 text-sm mt-1">{{ errorMessage }}</p>
    </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'

const props = defineProps({
    modelValue: String,
    label: { type: String, default: '' },
    placeholder: { type: String, default: 'Sélectionnez une date' },
    minDate: { type: String, default: '' },
    maxDate: { type: String, default: '' },
    disabled: { type: Boolean, default: false },
    error: String,
})

const emits = defineEmits<{
    (e: 'update:modelValue', payload: string): void
}>()

const hiddenInput = ref<HTMLInputElement>()
const errorMessage = ref('')

const triggerInputClick = () => {
    if (!props.disabled && hiddenInput.value) {
        hiddenInput.value.click()
    }
}

const handleInput = (event: Event) => {
    const target = event.target as HTMLInputElement
    const value = target.value
    emits('update:modelValue', value)
}

const formattedDate = computed(() => {
    if (!props.modelValue) return ''
    const date = new Date(props.modelValue)
    return date.toLocaleDateString('fr-FR', {
        weekday: 'long',
        day: '2-digit',
        month: 'long',
        year: 'numeric',
    })
})
</script>
