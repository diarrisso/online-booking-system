import { useForm } from '@inertiajs/vue3';
import { useValidation, validationRules } from './useValidation';
import { useFormMessages } from './useFormMessages';

export interface PatientFormData {
    first_name: string;
    last_name: string;
    date_of_birth: string;
    gender: string;
    email: string;
    phone: string;
    address: string;
    city: string;
    state: string;
    country: string;
    postal_code: string;
    primary_insurance: string;
    doctor: string;
    relation: string;
    comment: string;
    blood_type: string;
    allergies: string;
}

/**
 * Patient form management composable
 * Handles patient profile creation/editing with validation
 *
 * @param initialData Optional initial form data
 * @returns Patient form utilities
 *
 * @example
 * ```ts
 * const { form, errors, saveProfile, successMessage, errorMessage } = usePatientForm();
 *
 * await saveProfile(); // Validates and submits the form
 * ```
 */
export function usePatientForm(initialData?: Partial<PatientFormData>) {
    // Form state
    const form = useForm<PatientFormData>({
        first_name: initialData?.first_name || '',
        last_name: initialData?.last_name || '',
        date_of_birth: initialData?.date_of_birth || '',
        gender: initialData?.gender || '',
        email: initialData?.email || '',
        phone: initialData?.phone || '',
        address: initialData?.address || '',
        city: initialData?.city || '',
        state: initialData?.state || '',
        country: initialData?.country || '',
        postal_code: initialData?.postal_code || '',
        primary_insurance: initialData?.primary_insurance || '',
        doctor: initialData?.doctor || '',
        relation: initialData?.relation || '',
        comment: initialData?.comment || '',
        blood_type: initialData?.blood_type || '',
        allergies: initialData?.allergies || '',
    });

    // Validation schema
    const { validate, errors, setErrors } = useValidation({
        first_name: [validationRules.required('First name is required')],
        last_name: [validationRules.required('Last name is required')],
        date_of_birth: [
            validationRules.required('Date of birth is required'),
            validationRules.pastDate('Date of birth must be in the past'),
        ],
        gender: [validationRules.required('Gender is required')],
        email: [
            validationRules.required('Email is required'),
            validationRules.email(),
        ],
        phone: [
            validationRules.required('Phone is required'),
            validationRules.phone(),
        ],
    });

    // Messages
    const { successMessage, errorMessage, showSuccess, showError, clearMessages } =
        useFormMessages(5000);

    /**
     * Save patient profile
     */
    async function saveProfile() {
        // Validate form
        if (!validate(form.data())) {
            showError('Please fill in all required fields correctly.');
            return false;
        }

        clearMessages();

        form.post(route('patient-profile.store'), {
            onSuccess: () => {
                showSuccess('Patient profile saved successfully.');
            },
            onError: (backendErrors) => {
                showError('Failed to save the profile. Please check the form for errors.');
                console.error('Validation errors:', backendErrors);
                // Set backend validation errors
                if (backendErrors && typeof backendErrors === 'object') {
                    setErrors(backendErrors as Record<string, string>);
                }
            },
        });
    }

    /**
     * Reset form to initial state
     */
    function resetForm() {
        form.reset();
        clearMessages();
    }

    /**
     * Navigate to appointment booking
     */
    function navigateToAppointment() {
        form.get(route('appointment.create'));
    }

    return {
        form,
        errors,
        successMessage,
        errorMessage,
        saveProfile,
        resetForm,
        clearMessages,
        navigateToAppointment,
    };
}
