<script setup lang="ts">
import { cn } from '@/lib/utils';
import type { HTMLAttributes } from 'vue';

interface Props {
    id: string
    label: string
    options: Array<{ value: string; text: string }>
    placeholder?: string
    messageError?: string
    defaultValue?: string | number;
    modelValue?: string | number;
    class?: HTMLAttributes['class'];
}

const props = withDefaults(defineProps<Props>(), {
    placeholder: '',
    messageError: ''
})

const emit = defineEmits(['update:modelValue'])

const handleChange = (event: Event) => {
    const target = event.target as HTMLSelectElement
    emit('update:modelValue', target.value)
}
</script>

<template>
    <select
        :value="modelValue"
        @change="handleChange"
        :class="
            cn(
                'flex h-16 w-full rounded-md border border-gray-300 bg-background px-3 py-2 text-lg ring-offset-background focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 disabled:cursor-not-allowed disabled:opacity-50',
                props.class,
            )
        "
    >
        <option value="" disabled selected class="text-lg text-gray-500">{{ placeholder }}</option>
        <option
            v-for="option in options"
            :key="option.value"
            :value="option.value"
            class="text-lg"
        >
            {{ option.text }}
        </option>
    </select>
</template>

<style scoped>
select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23808080'%3E%3Cpath d='M1.5 5.5l6 6 6-6H1.5z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 1rem center;
    background-size: 1rem;
    padding-right: 2.5rem;
    font-size: 1.125rem;
}

select option {
    font-size: 1.125rem;
}
select option:first-child {
    color: #6B7280;
    font-size: 1.125rem;
}
</style>
