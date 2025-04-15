<script setup lang="ts">
import { ref, computed } from 'vue';
import SelectInput from '@/components/appointment/form/SelectInput.vue';
import DatePicker from 'primevue/datepicker';
import Message from 'primevue/message';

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
    formSubmitted: false
});

const emit = defineEmits(['update:doctor', 'update:date']);

const de = {
    firstDayOfWeek: 1,
    dayNames: ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'],
    dayNamesShort: ['dim', 'lun', 'mar', 'mer', 'jeu', 'ven', 'sam'],
    dayNamesMin: ['D', 'L', 'M', 'M', 'J', 'V', 'S'],
    monthNames: ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'],
    monthNamesShort: ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'],
    today: 'Aujourd\'hui',
    clear: 'Effacer',
};

const doctorSelectOptions = computed(() =>
    props.doctorOptions?.map(option => ({
        id: option.id,
        value: option.id,
        name: option.name,
    })) || []
);

const isDateEmpty = computed(() => !selectedDate.value);
const showDateEmptyError = computed(() => props.formSubmitted && isDateEmpty.value);
</script>

<template>
    <form class="space-y-4">

        <p class="text-lg  font-medium my-5">
            Bitte wählen Sie Ihren Behandler und ein Datum aus:
        </p>
        <SelectInput
            id="doctor-select"
            :modelValue="doctor"
            placeholder="Behandler"
            @update:modelValue="(value) => emit('update:doctor', value)"
            :options="doctorSelectOptions"
            :message-error="doctorError"
        />
        <div class="flex flex-col gap-1">
<!--            <label for="date">Datum</label>-->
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
                :locale="de"
                dateFormat="dd.mm.yy"
                class="w-full h-16"
            />

        </div>
    </form>
</template>

<style scoped>
select {
    height: 4rem !important;
}
</style>
