import { useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

export interface MedicalHistory {
    condition: string;
    year: number | null;
}

export interface SurgicalHistory {
    procedure: string;
    year: number | null;
}

export interface FamilyHistory {
    relation: string;
    condition: string;
}

export interface IntakeFormData {
    // Personal Information
    first_name: string;
    last_name: string;
    date_of_birth: string;
    gender: 'male' | 'female' | 'other' | null;
    email: string;
    phone: string;
    address: string;
    city: string;
    postal_code: string;
    country: string;

    // Medical Information
    blood_type: string;
    allergies: string;
    current_medications: string;
    chronic_conditions: string;
    medical_history: MedicalHistory[];
    surgical_history: SurgicalHistory[];
    family_history: FamilyHistory[];

    // Chief Complaint
    chief_complaint: string;
    symptoms: string;
    symptoms_start_date: string;

    // Lifestyle
    smoking_status: 'never' | 'former' | 'current' | null;
    alcohol_consumption: 'never' | 'occasional' | 'regular' | 'heavy' | null;
    occupation: string;

    // Emergency Contact
    emergency_contact_name: string;
    emergency_contact_phone: string;
    emergency_contact_relationship: string;

    // Insurance
    insurance_id: number | null;
    insurance_policy_number: string;

    // Consents
    gdpr_consent: boolean;
    data_sharing_consent: boolean;
}

export function useIntakeForm(initialData?: Partial<IntakeFormData>) {
    const currentStep = ref(1);
    const totalSteps = 5;

    const form = useForm<IntakeFormData>({
        // Personal Information (Step 1)
        first_name: initialData?.first_name || '',
        last_name: initialData?.last_name || '',
        date_of_birth: initialData?.date_of_birth || '',
        gender: initialData?.gender || null,
        email: initialData?.email || '',
        phone: initialData?.phone || '',
        address: initialData?.address || '',
        city: initialData?.city || '',
        postal_code: initialData?.postal_code || '',
        country: initialData?.country || 'Switzerland',

        // Medical Information (Step 2)
        blood_type: initialData?.blood_type || '',
        allergies: initialData?.allergies || '',
        current_medications: initialData?.current_medications || '',
        chronic_conditions: initialData?.chronic_conditions || '',
        medical_history: initialData?.medical_history || [],
        surgical_history: initialData?.surgical_history || [],
        family_history: initialData?.family_history || [],

        // Chief Complaint (Step 3)
        chief_complaint: initialData?.chief_complaint || '',
        symptoms: initialData?.symptoms || '',
        symptoms_start_date: initialData?.symptoms_start_date || '',

        // Lifestyle (Step 4 - Part 1)
        smoking_status: initialData?.smoking_status || null,
        alcohol_consumption: initialData?.alcohol_consumption || null,
        occupation: initialData?.occupation || '',

        // Emergency Contact & Insurance (Step 4 - Part 2)
        emergency_contact_name: initialData?.emergency_contact_name || '',
        emergency_contact_phone: initialData?.emergency_contact_phone || '',
        emergency_contact_relationship: initialData?.emergency_contact_relationship || '',
        insurance_id: initialData?.insurance_id || null,
        insurance_policy_number: initialData?.insurance_policy_number || '',

        // Consents (Step 5)
        gdpr_consent: initialData?.gdpr_consent || false,
        data_sharing_consent: initialData?.data_sharing_consent || false,
    });

    // Medical History Management
    const addMedicalHistory = () => {
        form.medical_history.push({ condition: '', year: null });
    };

    const removeMedicalHistory = (index: number) => {
        form.medical_history.splice(index, 1);
    };

    // Surgical History Management
    const addSurgicalHistory = () => {
        form.surgical_history.push({ procedure: '', year: null });
    };

    const removeSurgicalHistory = (index: number) => {
        form.surgical_history.splice(index, 1);
    };

    // Family History Management
    const addFamilyHistory = () => {
        form.family_history.push({ relation: '', condition: '' });
    };

    const removeFamilyHistory = (index: number) => {
        form.family_history.splice(index, 1);
    };

    // Step Navigation
    const nextStep = () => {
        if (currentStep.value < totalSteps) {
            currentStep.value++;
        }
    };

    const previousStep = () => {
        if (currentStep.value > 1) {
            currentStep.value--;
        }
    };

    const goToStep = (step: number) => {
        if (step >= 1 && step <= totalSteps) {
            currentStep.value = step;
        }
    };

    // Validation Helpers
    const isStep1Valid = computed(() => {
        return Boolean(form.first_name && form.last_name && form.date_of_birth && form.phone);
    });

    const isStep2Valid = computed(() => {
        // Medical information is mostly optional
        return true;
    });

    const isStep3Valid = computed(() => {
        // Chief complaint is optional
        return true;
    });

    const isStep4Valid = computed(() => {
        // Lifestyle and emergency contact are optional
        return true;
    });

    const isStep5Valid = computed(() => {
        return form.gdpr_consent === true;
    });

    const canProceed = computed(() => {
        switch (currentStep.value) {
            case 1:
                return isStep1Valid.value;
            case 2:
                return isStep2Valid.value;
            case 3:
                return isStep3Valid.value;
            case 4:
                return isStep4Valid.value;
            case 5:
                return isStep5Valid.value;
            default:
                return false;
        }
    });

    const progressPercentage = computed(() => {
        return (currentStep.value / totalSteps) * 100;
    });

    // Auto-save to localStorage (for public form)
    const saveToLocalStorage = (key: string) => {
        localStorage.setItem(key, JSON.stringify(form.data()));
    };

    const loadFromLocalStorage = (key: string) => {
        const saved = localStorage.getItem(key);
        if (saved) {
            try {
                const data = JSON.parse(saved);
                Object.assign(form, data);
            } catch (error) {
                console.error('Error loading saved form:', error);
            }
        }
    };

    const clearLocalStorage = (key: string) => {
        localStorage.removeItem(key);
    };

    return {
        form,
        currentStep,
        totalSteps,
        progressPercentage,

        // Step validation
        isStep1Valid,
        isStep2Valid,
        isStep3Valid,
        isStep4Valid,
        isStep5Valid,
        canProceed,

        // Navigation
        nextStep,
        previousStep,
        goToStep,

        // Medical history
        addMedicalHistory,
        removeMedicalHistory,

        // Surgical history
        addSurgicalHistory,
        removeSurgicalHistory,

        // Family history
        addFamilyHistory,
        removeFamilyHistory,

        // Local storage
        saveToLocalStorage,
        loadFromLocalStorage,
        clearLocalStorage,
    };
}
