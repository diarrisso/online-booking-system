<script setup lang="ts">
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectGroup, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { useTranslation } from '@/composables/features/useI18n';
import { computed, ref, watch } from 'vue';

interface Country {
    code: string;
    dial_code: string;
    name: string;
    flag: string;
}

interface Props {
    modelValue?: string;
    countryCode?: string;
    error?: string;
    label?: string;
    placeholder?: string;
    required?: boolean;
    disabled?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    modelValue: '',
    countryCode: '+224', // Guinée par défaut
    label: '',
    placeholder: '621234567',
    required: false,
    disabled: false,
});

const emit = defineEmits<{
    'update:modelValue': [value: string];
    'update:countryCode': [value: string];
    'update:fullNumber': [value: string];
}>();

const { t } = useTranslation();

// Liste des pays supportés (from backend)
const countries = ref<Country[]>([
    { code: 'GN', dial_code: '+224', name: 'Guinée', flag: '🇬🇳' },
    { code: 'CI', dial_code: '+225', name: "Côte d'Ivoire", flag: '🇨🇮' },
    { code: 'SN', dial_code: '+221', name: 'Sénégal', flag: '🇸🇳' },
    { code: 'ML', dial_code: '+223', name: 'Mali', flag: '🇲🇱' },
    { code: 'BF', dial_code: '+226', name: 'Burkina Faso', flag: '🇧🇫' },
    { code: 'NE', dial_code: '+227', name: 'Niger', flag: '🇳🇪' },
    { code: 'TG', dial_code: '+228', name: 'Togo', flag: '🇹🇬' },
    { code: 'BJ', dial_code: '+229', name: 'Bénin', flag: '🇧🇯' },
    { code: 'CM', dial_code: '+237', name: 'Cameroun', flag: '🇨🇲' },
    { code: 'GA', dial_code: '+241', name: 'Gabon', flag: '🇬🇦' },
    { code: 'CG', dial_code: '+242', name: 'Congo', flag: '🇨🇬' },
    { code: 'CD', dial_code: '+243', name: 'RD Congo', flag: '🇨🇩' },
    { code: 'MA', dial_code: '+212', name: 'Maroc', flag: '🇲🇦' },
    { code: 'DZ', dial_code: '+213', name: 'Algérie', flag: '🇩🇿' },
    { code: 'TN', dial_code: '+216', name: 'Tunisie', flag: '🇹🇳' },
    { code: 'FR', dial_code: '+33', name: 'France', flag: '🇫🇷' },
    { code: 'DE', dial_code: '+49', name: 'Allemagne', flag: '🇩🇪' },
    { code: 'BE', dial_code: '+32', name: 'Belgique', flag: '🇧🇪' },
    { code: 'CH', dial_code: '+41', name: 'Suisse', flag: '🇨🇭' },
]);

const selectedCountryCode = ref(props.countryCode);
const phoneNumber = ref(props.modelValue);

const selectedCountry = computed(() => {
    return countries.value.find((c) => c.dial_code === selectedCountryCode.value);
});

const fullPhoneNumber = computed(() => {
    if (!phoneNumber.value) return '';
    // Remove leading zero if present
    const cleanNumber = phoneNumber.value.replace(/^0+/, '');
    return `${selectedCountryCode.value}${cleanNumber}`;
});

// Format phone number for display
const formatPhoneNumber = (value: string): string => {
    // Remove all non-digits
    const digits = value.replace(/\D/g, '');
    return digits;
};

watch(phoneNumber, (newValue) => {
    const formatted = formatPhoneNumber(newValue);
    if (formatted !== newValue) {
        phoneNumber.value = formatted;
    }
    emit('update:modelValue', formatted);
    emit('update:fullNumber', fullPhoneNumber.value);
});

watch(selectedCountryCode, (newValue) => {
    emit('update:countryCode', newValue);
    emit('update:fullNumber', fullPhoneNumber.value);
});

// Update internal values when props change
watch(
    () => props.modelValue,
    (newValue) => {
        if (newValue !== phoneNumber.value) {
            phoneNumber.value = newValue;
        }
    },
);

watch(
    () => props.countryCode,
    (newValue) => {
        if (newValue !== selectedCountryCode.value) {
            selectedCountryCode.value = newValue;
        }
    },
);
</script>

<template>
    <div class="grid gap-2">
        <Label v-if="label" class="text-sm font-medium">
            {{ label }}
            <span v-if="required" class="text-destructive">*</span>
        </Label>

        <div class="flex gap-2">
            <!-- Country Selector -->
            <Select v-model="selectedCountryCode" :disabled="disabled">
                <SelectTrigger class="w-[140px]">
                    <SelectValue>
                        <div class="flex items-center gap-2">
                            <span class="text-lg">{{ selectedCountry?.flag }}</span>
                            <span class="text-sm">{{ selectedCountry?.dial_code }}</span>
                        </div>
                    </SelectValue>
                </SelectTrigger>
                <SelectContent>
                    <SelectGroup>
                        <SelectItem v-for="country in countries" :key="country.code" :value="country.dial_code">
                            <div class="flex items-center gap-2">
                                <span class="text-lg">{{ country.flag }}</span>
                                <span class="text-sm">{{ country.name }}</span>
                                <span class="text-xs text-muted-foreground">{{ country.dial_code }}</span>
                            </div>
                        </SelectItem>
                    </SelectGroup>
                </SelectContent>
            </Select>

            <!-- Phone Number Input -->
            <div class="flex-1">
                <Input
                    v-model="phoneNumber"
                    type="tel"
                    :placeholder="placeholder"
                    :required="required"
                    :disabled="disabled"
                    inputmode="numeric"
                    pattern="[0-9]*"
                    maxlength="15"
                    class="w-full"
                />
            </div>
        </div>

        <!-- Error Message -->
        <p v-if="error" class="text-sm text-destructive">{{ error }}</p>

        <!-- Full Number Display (for debugging) -->
        <p v-if="phoneNumber" class="text-xs text-muted-foreground">{{ t('ui.auth.full_number') }}: {{ fullPhoneNumber }}</p>
    </div>
</template>
