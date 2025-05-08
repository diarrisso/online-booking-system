// composables/usePatientForm.ts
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
    comment: string;
}

export function usePatientForm(initialData?: Partial<Patient>) {
    // État du formulaire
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
        comment: initialData?.comment || ''
    });

    // États UI
    const loading = ref(false);
    const successMessage = ref('');
    const errorMessage = ref('');
    const requiredFields = ['first_name', 'last_name', 'date_of_birth', 'gender', 'email', 'phone'];

    // Méthodes
    function validateForm(): boolean {
        errorMessage.value = '';

        // Vérifier les champs obligatoires
        for (const field of requiredFields) {
            // Utilisation de la vérification sécurisée pour TypeScript
            if (!form.data[field as keyof FormData]) {
                errorMessage.value = `Veuillez remplir tous les champs obligatoires avant de continuer.`;
                return false;
            }
        }

        // Validation email
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(form.data.email)) {
            errorMessage.value = 'Veuillez entrer une adresse email valide.';
            return false;
        }

        return true;
    }

    async function saveProfile() {
        if (!validateForm()) {
            return false;
        }

        try {
            loading.value = true;

            // Envoyer les données du formulaire
            await form.post(route("patient-profile.create"), {
                preserveScroll: true, // Conserve la position de défilement
                onSuccess: (res) => {
                    successMessage.value = 'Profil enregistré avec succès! Vous pouvez maintenant prendre rendez-vous.';
                    loading.value = false;
                },
                onError: (error) => {
                    errorMessage.value = "Une erreur s'est produite lors de l'enregistrement du profil.";
                    loading.value = false;
                    console.log(error);
                }
            });

            return true;
        } catch (error) {
            errorMessage.value = "Une erreur inattendue s'est produite lors de l'enregistrement du profil.";
            loading.value = false;
            console.error(error);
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

    // Exposer l'API du composable
    return {
        form,
        loading,
        successMessage,
        errorMessage,
        validateForm,
        saveProfile,
        resetForm,
        clearMessages
    };
}
