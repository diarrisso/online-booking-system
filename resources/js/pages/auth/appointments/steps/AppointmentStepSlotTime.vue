<script setup lang="ts">
import { computed, ref } from 'vue';
import SelectInput from '@/components/appointment/form/appointment/SelectInput.vue';
import DatePicker from 'primevue/datepicker';

const selectedDate = ref<Date | null>(null);

interface Option {
    id: number;
    name: string;
    value: string;
}

interface Props {
    doctor: string;
    doctorError: string;
    dateError: string;
    noSlots: boolean;
    doctorOptions?: Option[];
    formSubmitted?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    placeholder: 'Bitte wählen Sie einen doctor',
    doctor: '',
    doctorError: '',
    dateError: '',
    noSlots: false,
    formSubmitted: false,
});

const emit = defineEmits(['update:doctor', 'update:date']);

const doctorSelectOptions = computed(
    () =>
        props.doctorOptions?.map((option) => ({
            id: option.id,
            value: option.id,
            name: option.name,
        })) || [],
);

const isDateEmpty = computed(() => !selectedDate.value);
</script>

<template>
    <form class="space-y-4">
        <p class="my-5 text-lg font-medium">Bitte wählen Sie Ihren Behandler und ein Datum aus:</p>
        <SelectInput
            id="doctor-select"
            :modelValue="doctor"
            placeholder="Behandler"
            @update:modelValue="(value) => emit('update:doctor', value)"
            :options="doctorSelectOptions"
            :message-error="doctorError"
        />
        <div class="flex flex-col gap-1">
            <DatePicker
                v-model="selectedDate"
                name="date"
                placeholder="Datum"
                :min="new Date().toISOString().split('T')[0]"
                :max="new Date(new Date().getFullYear(), 11, 31).toISOString().split('T')[0]"
                @update:modelValue="(value) => emit('update:date', value)"
                :showTime="false"
                showIcon
                iconDisplay="input"
                dateFormat="dd.mm.yy"
                class="h-16 w-full"
            />
        </div>
    </form>
</template>

<style scoped>
select {
    height: 4rem !important;
}
</style>
