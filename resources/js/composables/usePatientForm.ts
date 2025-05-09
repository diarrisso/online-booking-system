
import { ref } from 'vue';
import { useForm } from "@inertiajs/vue3";

export interface Patient {
    first_name: string;
    last_name: string;
    date_of_birth: string;
    gender: string;
    email?: string;
    phone?: string;
    doctor?: string;
    primary_insurance?: string;
    relation?: string;
    comment?: string;
    address?: string;
    city?: string;
    state?: string;
    country?: string;
    postal_code?: string;
    blood_type?: string;
    allergies?: string;
    [key: string]: string | undefined;
}


type FormData = {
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

export function usePatientForm(initialData?: Partial<Patient>) {

    const form = useForm<FormData>({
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
        allergies: initialData?.allergies || ''
    });


    const loading = ref(false);
    const successMessage = ref('');
    const errorMessage = ref('');

  
    const requiredFields = ['first_name', 'last_name', 'date_of_birth', 'gender', 'email', 'phone'];

  
    function validateForm(): boolean {
      
        errorMessage.value = '';

       
        for (const field of requiredFields as (keyof FormData)[]) {

            console.log("field", form.data()[field]);
           
            if (!form.data()[field]) {
                errorMessage.value = `Please fill in all required fields before continuing.`;
                return false;
            }
        }

      
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(form.data()?.email)) {
            errorMessage.value = 'Please enter a valid email address.';
            return false;
        }

        const phoneRegex = /^(?:(?:\+49|0049|0)[\s.-]?)?(?:\(0\)[\s.-]?)?(?:[\s.-]?[0-9]){6,13}$/;
        if (!phoneRegex.test(form.data()?.phone)) {
            errorMessage.value = 'Please enter a valid phone number.';
            return false;
        }

       
        const birthDate = new Date(form.data()?.date_of_birth);
        const today = new Date();
        if (birthDate > today) {
            errorMessage.value = 'Date of birth must be in the past.';
            return false;
        }

        return true;
    }


    async function saveProfile() {
        if (!validateForm()) {
            return false;   
        }

        loading.value = true;
        clearMessages();

        try {


            form.post(route('patient-profile.store'), {
        
                onSuccess: () => {
                    successMessage.value = "Patient profile saved successfully.";
                },
                onError: (errors) => {
                    errorMessage.value = "Failed to save the profile. Please check the form for errors." + merrors;
                    console.error('Validation errors:', errors);
                },
                onFinish: () => {
                    loading.value = false;
                }
            });
        } catch (error) {
            console.error('Unexpected error saving patient profile:', error);
            errorMessage.value = "An unexpected error occurred while saving the profile.";
            loading.value = false;
            return false;
        }
    }

    

    function resetForm() {
        form.reset();
        successMessage.value = '';
        errorMessage.value = '';
    }

   
    function clearMessages() {
        successMessage.value = '';
        errorMessage.value = '';
    }

   
    function navigateToAppointment() {

        form.get(route("appointment.create"));
    }


    return {
        form,
        loading,
        successMessage,
        errorMessage,
        validateForm,
        saveProfile,
        resetForm,
        clearMessages,
        navigateToAppointment
    };
}