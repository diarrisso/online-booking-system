<script setup lang="ts">
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { computed } from 'vue';

/**
 * Supported input types for the FormField component
 */
export type FormFieldType = 'text' | 'number' | 'date' | 'datetime-local' | 'email' | 'tel' | 'password' | 'url' | 'time' | 'select' | 'textarea';

/**
 * Props for the FormField component
 */
interface Props {
    /** The field label */
    label: string;
    /** The current value (v-model) */
    modelValue: string | number | null | undefined;
    /** Error message to display */
    error?: string;
    /** Input type */
    type?: FormFieldType;
    /** Whether the field is required */
    required?: boolean;
    /** Placeholder text */
    placeholder?: string;
    /** Help text to display below the input */
    helpText?: string;
    /** Whether the field is disabled */
    disabled?: boolean;
    /** Additional CSS classes for the input */
    inputClass?: string;
    /** Unique ID for the input (auto-generated from label if not provided) */
    id?: string;
}

/**
 * Events emitted by the FormField component
 */
interface Emits {
    /** Emitted when the value changes */
    (e: 'update:modelValue', value: string | number | null): void;
}

const props = withDefaults(defineProps<Props>(), {
    type: 'text',
    required: false,
    disabled: false,
});

const emit = defineEmits<Emits>();

/**
 * Whether the field has an error
 */
const hasError = computed(() => !!props.error);

/**
 * CSS classes for the input based on error state
 */
const inputClasses = computed(() => ({
    'border-red-500 focus-visible:ring-red-500': hasError.value,
    [props.inputClass || '']: true,
}));

/**
 * Auto-generate ID from label if not provided
 */
const fieldId = computed(() => props.id || props.label.toLowerCase().replace(/\s+/g, '-'));

/**
 * Handle value change
 */
const handleChange = (value: string | number | null) => {
    emit('update:modelValue', value);
};
</script>

<template>
    <div class="space-y-2">
        <!-- Label -->
        <Label :for="fieldId">
            {{ label }}
            <span v-if="required" class="text-destructive">*</span>
        </Label>

        <!-- Input (text, number, date, email, etc.) -->
        <Input
            v-if="type !== 'textarea' && type !== 'select'"
            :id="fieldId"
            :type="type"
            :model-value="modelValue"
            @update:model-value="handleChange"
            :placeholder="placeholder"
            :required="required"
            :disabled="disabled"
            :class="inputClasses"
        />

        <!-- Textarea -->
        <Textarea
            v-else-if="type === 'textarea'"
            :id="fieldId"
            :model-value="modelValue"
            @update:model-value="handleChange"
            :placeholder="placeholder"
            :required="required"
            :disabled="disabled"
            :class="inputClasses"
        />

        <!-- Select (use slot for custom select component) -->
        <slot v-else-if="type === 'select'" name="select" :field-id="fieldId" :has-error="hasError" />

        <!-- Help Text (only show if no error) -->
        <p v-if="helpText && !error" class="text-sm text-muted-foreground">
            {{ helpText }}
        </p>

        <!-- Error Message -->
        <p v-if="error" class="text-sm text-red-500">
            {{ error }}
        </p>
    </div>
</template>
