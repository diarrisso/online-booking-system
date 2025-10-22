<script setup lang="ts">
import SelectInput from '@/components/appointment/form/appointment/SelectInput.vue';
import { computed } from 'vue';

interface Option {
    id: string;
    name: string;
}

interface Props {
    insurance?: string;
    appointmentType?: string;
    appointmentTypeOptions?: Option[];
    insurancesOptions?: Option[];
    insuranceError?: string;
    appointmentTypeError?: string;
    disabled: Boolean;
}

const props = defineProps<Props>();

const emit = defineEmits(['update:insurances', 'update:appointmentType']);

const insurancesOptions = computed(
    () =>
        props.insurancesOptions?.map((option) => ({
            id: option.id,
            value: option.id,
            name: option.name,
        })) || [],
);

const appointmentTypeOptions = computed(
    () =>
        props.appointmentTypeOptions?.map((option) => ({
            id: option.id,
            value: option.id,
            name: option.name,
        })) || [],
);
</script>

<template>
    <div class="space-y-4">
        <p class="my-5 text-lg font-medium text-foreground dark:text-foreground">Bitte wählen Sie ihre Versicherungs- und Terminart aus:</p>
        <SelectInput
            id=" insurances-select"
            label="Versicherungsart"
            :modelValue="insurance"
            @update:modelValue="(value) => emit('update:insurance', value)"
            :options="insurancesOptions"
            placeholder="Versicherungsart"
            :message-error="insuranceError"
        />

        <SelectInput
            id="appointmentType-select"
            label="Terminart"
            :modelValue="appointmentType"
            @update:modelValue="(value) => emit('update:appointmentType', value)"
            :options="appointmentTypeOptions"
            placeholder="Terminart"
            :message-error="appointmentTypeError"
            :disabled="disabled || !insurance"
        />
    </div>
</template>
