<script setup lang="ts">

interface Props {
    id: string;
    label: string;
    options: Array<{ id: number; value: string; name: string }>;
    modelValue?: str;
    ing;
    placeholder?: string;
    messageError?: string;
    disabled?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    placeholder: '',
    messageError: '',
    disabled: false,
});

const emit = defineEmits(['update:modelValue']);

const handleChange = (event: Event) => {
    const target = event.target as HTMLSelectElement;
    emit('update:modelValue', target.value);
};
</script>

<template>
    <div class="mb-4">
        <label :for="id" class="mb-1 block text-sm font-medium text-gray-700">
            {{ label }}
        </label>
        <select
            :id="id"
            :value="modelValue"
            @change="handleChange"
            :disabled="disabled"
            class="mt-1 h-14 w-full rounded-md border border-gray-300 p-3 focus:border-orange-500 focus:ring-orange-500"
        >
            <option value="" disabled selected hidden>{{ placeholder }}</option>
            <option v-for="option in options" :key="option.id" :value="option.id">
                {{ option.name }}
            </option>
        </select>

        <p v-if="messageError" class="mt-1 text-sm text-red-600">
            {{ messageError }}
        </p>
    </div>
</template>

<style scoped>
select {
    appearance: none;
    background: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23808080'><path d='M1.5 5.5l6 6 6-6H1.5z'/></svg>")
        no-repeat right 1rem center;
    background-size: 1rem;
    padding-right: 2rem;
    border: 1px solid #ccc;
    color: #333;
    font-size: 16px;
}
</style>
