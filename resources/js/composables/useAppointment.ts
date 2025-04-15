// composables/useAppointment.ts
import { ref, computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import axios from 'axios';
import { useToast } from 'primevue/usetoast';

export function useAppointment(pageProps) {
  const toast = useToast();

  // État global organisé par étapes
  const currentStep = ref(1);
  const bookingSteps = [
    { id: 1, label: 'Terminart Wählen', completed: true },
    { id: 2, label: 'Zeitfenster Auswählen', icon: '📅' },
    { id: 3, label: 'Termin Bestätigen' }
  ];

  // État de l'étape 1: Type de rendez-vous
  const step1State = useStep1State(pageProps);

  // État de l'étape 2: Sélection du créneau
  const step2State = useStep2State(pageProps, step1State.insurance, step1State.appointmentType);

  // État de l'étape 3: Confirmation
  const step3State = useStep3State();

  // Form Inertia pour soumission
  const form = useForm({
    firstName: '',
    lastname: '',
    gendre: '',
    birthDate: '',
    email: '',
    phone: '',
    message: '',
    insurance: '',
    appointmentType: '',
    doctor: '',
    date: '',
    slot: { time: '', doctor: '' },
    appointmentDetails: {}
  });

  // Navigation entre étapes
  function nextStep() {
    if (currentStep.value === 2 && !step2State.isSlotSelected.value) {
      toast.add({
        severity: 'warn',
        summary: 'Achtung',
        detail: 'Bitte wählen Sie einen Zeitslot aus',
        life: 3000
      });
      return;
    }

    const isValid = validateCurrentStep();
    if (isValid) {
      currentStep.value++;
      if (currentStep.value > 1) {
        bookingSteps[currentStep.value - 2].completed = true;
      }
    }
  }

  function prevStep() {
    if (currentStep.value > 1) {
      // Réinitialisation selon l'étape qu'on quitte
      if (currentStep.value === 3) {
        step3State.resetStep();
      } else if (currentStep.value === 2) {
        step2State.resetStep();
      }

      currentStep.value--;
    }
  }

  // Validation par étape
  function validateCurrentStep() {
    if (currentStep.value === 1) {
      return step1State.validateStep();
    } else if (currentStep.value === 2) {
      return step2State.validateStep();
    } else if (currentStep.value === 3) {
      return step3State.validateStep();
    }
    return true;
  }

  // Soumission du formulaire
  function handleSubmit() {
    const isValidStep1 = step1State.validateStep();
    const isValidStep2 = step2State.validateStep();
    const isValidStep3 = step3State.validateStep();

    if (isValidStep1 && isValidStep2 && isValidStep3) {
      // Préparation des données du formulaire
      prepareFormData();
      submitAppointment();
    } else {
      console.error("❌ Validation échouée. Vérifiez les champs du formulaire.");
    }
  }

  function prepareFormData() {
    // Données utilisateur
    form.firstName = step3State.userData.value.firstName;
    form.lastname = step3State.userData.value.lastname;
    form.gendre = step3State.userData.value.gendre;
    form.birthDate = step3State.userData.value.birthDate;
    form.email = step3State.userData.value.email;
    form.phone = step3State.userData.value.phone;
    form.message = step3State.userData.value.message;

    // Données du rendez-vous
    form.insurance = step1State.insurance.value;
    form.appointmentType = step1State.appointmentType.value;
    form.doctor = step2State.doctor.value;
    form.date = step2State.dateISO.value;
    form.slot = step2State.slots.value;

    // Détails du rendez-vous pour affichage
    form.appointmentDetails = {
      insurance: step1State.insurance.value,
      appointmentType: step1State.appointmentType.value,
      doctor: step2State.selecteddoctorName.value,
      appointmentDate: step2State.date.value,
      appointmentTime: step2State.slots.value.time,
      formattedDate: step2State.date.value
    };
  }

  async function submitAppointment() {
    try {
      await form.post(route('appointment-details.store'));
    } catch (error) {
      console.error(error);
    }
  }

  function submitForSelectedUser() {
    if (step3State.isUserSelected.value) {
      handleSubmit();
    } else {
      toast.add({
        severity: 'warn',
        summary: 'Achtung',
        detail: 'Bitte wählen Sie einen Benutzer aus',
        life: 3000
      });
    }
  }

  function showWarningIfNotSelected() {
    if (!step3State.isUserSelected.value) {
      toast.add({
        severity: 'warn',
        summary: 'Achtung',
        detail: 'Bitte wählen Sie einen Benutzer aus, bevor Sie fortfahren',
        life: 3000
      });
    } else {
      step3State.showForm.value = true;
    }
  }

  return {
    // État global
    currentStep,
    bookingSteps,

    // État par étape
    ...step1State,
    ...step2State,
    ...step3State,

    // Actions
    nextStep,
    prevStep,
    handleSubmit,
    submitForSelectedUser,
    showWarningIfNotSelected
  };
}

// Composable pour l'étape 1: Sélection du type de rendez-vous
function useStep1State(pageProps) {
  const insurance = ref('');
  const appointmentType = ref('');
  const insuranceError = ref('');
  const appointmentTypeError = ref('');
  const appointmentData = ref({
    appointmentDataInsurance: '',
    appointmentType: '',
    doctors: '',
    date: '',
    slots: []
  });

  // Options des assurances et types de rendez-vous
  const insurancesOptions = computed(() =>
    pageProps.insurances?.data?.map(insurance => ({
      id: insurance.id,
      value: insurance.id,
      name: insurance.name,
    }))
  );

  const appointmentTypeOptions = computed(() =>
    pageProps.appointmentTypes?.data?.map(appointmentType => ({
      id: appointmentType.id,
      value: appointmentType.id,
      name: appointmentType.name,
    })) || []
  );

  // Mise à jour des données sur changement
  watch(insurance, (newValue) => {
    appointmentData.value.appointmentDataInsurance = newValue;
  });

  watch(appointmentType, (newValue) => {
    appointmentData.value.appointmentType = newValue;
  });

  // Validation
  function validateStep() {
    let isValid = true;

    if (!insurance.value) {
      insuranceError.value = 'Bitte wählen Sie eine versicherungsart aus.';
      isValid = false;
    } else {
      insuranceError.value = '';
    }

    if (!appointmentType.value) {
      appointmentTypeError.value = 'Bitte wählen Sie eine terminart aus.';
      isValid = false;
    } else {
      appointmentTypeError.value = '';
    }

    return isValid;
  }

  // Réinitialisation
  function resetStep() {
    insurance.value = '';
    appointmentType.value = '';
    insuranceError.value = '';
    appointmentTypeError.value = '';
  }

  return {
    // État
    insurance,
    appointmentType,
    insuranceError,
    appointmentTypeError,
    appointmentData,

    // Computed
    insurancesOptions,
    appointmentTypeOptions,

    // Actions
    validateStep,
    resetStep
  };
}

// Composable pour l'étape 2: Sélection du créneau horaire
function useStep2State(pageProps, insurance, appointmentType) {
  const doctor = ref('');
  const date = ref('');
  const slots = ref({ id: '', time: '', doctor: '' });
  const doctorError = ref('');
  const dateError = ref('');
  const noSlots = ref(false);
  const errorMessage = ref('');
  const isSlotSelected = ref(false);
  const formSubmitted = ref(false);
  const doctorSlots = ref([]);
  const loadingSlots = ref(false);

  // Computed properties
  const dateISO = computed(() => {
    if (!date.value) return 'dddd';
    const d = new Date(date.value);
    return d.getFullYear() + '-' +
      String(d.getMonth() + 1).padStart(2, '0') + '-' +
      String(d.getDate()).padStart(2, '0');
  });

  const displayDate = computed(() => {
    if (!date.value) return 'wait';
    return new Date(date.value).toLocaleDateString('de-DE', {
      weekday: 'long',
      day: '2-digit',
      month: 'long',
      year: 'numeric',
    });
  });

  const doctorOptions = computed(() =>
    pageProps.doctors?.data?.map(doctor => ({
      id: doctor.id,
      value: doctor.id,
      name: doctor.name,
    }))
  );

  const doctorNames = computed(() =>
    pageProps.doctors?.data?.map((doctor) => doctor.name) || []
  );

  const selecteddoctorName = computed(() => {
    const selected = doctorOptions.value.find(b => b.value === doctor.value);
    return selected ? selected.name : '';
  });

  const filteredSlots = computed(() => {
    if (doctorSlots.value.length > 0) {
      return doctorSlots.value;
    }
    return pageProps.timeSlots?.data?.filter(slot =>
      slot.date === dateISO.value &&
      (!doctor.value || doctorNames.value.includes(slot.doctor))
    ) || [];
  });

  const noSlotsMessage = computed(() => {
    const name = selecteddoctorName.value;
    const formattedDate = dateISO.value ? dateISO.value : '';
    return `Keine Slots für diesen Tag verfügbar (${name}) am ${formattedDate}`;
  });

  // Chargement des créneaux
  const getDoctorSlots = async () => {
    if (!doctor.value || !dateISO.value || dateISO.value === 'dddd') {
      return;
    }

    loadingSlots.value = true;
    try {
      const response = await axios.get(route('doctor-date-slots'), {
        params: {
          doctorId: doctor.value,
          date: dateISO.value
        }
      });

      doctorSlots.value = response.data;
      noSlots.value = doctorSlots.value.length === 0;
    } catch (error) {
      console.error('Erreur lors du chargement des slots:', error);
      doctorSlots.value = [];
      noSlots.value = true;
    } finally {
      loadingSlots.value = false;
    }
  };

  // Observers
  watch([doctor, dateISO], ([newDoctor, newDate]) => {
    if (newDoctor && newDate && newDate !== 'dddd') {
      getDoctorSlots();
    } else {
      doctorSlots.value = [];
    }
  }, { immediate: false });

  watch(doctor, (newValue) => {
    if (errorMessage.value && newValue) {
      errorMessage.value = '';
    }
  });

  watch(date, (newValue) => {
    if (errorMessage.value && newValue) {
      errorMessage.value = '';
    }
  });

  // Actions
  function handleSlotSelect(slot) {
    slots.value = slot;
    isSlotSelected.value = true;
  }

  function resetSelection() {
    doctor.value = '';
    date.value = '';
    doctorSlots.value = [];
    noSlots.value = false;
  }

  function validateStep() {
    let isValid = true;

    if (!doctor.value) {
      doctorError.value = 'Bitte wählen Sie eine doctor aus.';
      isValid = false;
    } else {
      doctorError.value = '';
    }

    if (!dateISO.value || isNaN(Date.parse(date.value))) {
      dateError.value = 'Bitte wählen Sie ein gültiges Datum aus.';
      isValid = false;
    } else {
      dateError.value = '';
    }

    if (filteredSlots.value.length === 0) {
      noSlots.value = true;
      dateError.value = 'Bitte wählen Sie ein gültiges Datum aus.';
      isValid = false;
    } else {
      noSlots.value = false;
    }

    if (!slots.value.time || !slots.value.doctor) {
      errorMessage.value = 'Bitte wählen Sie einen Slot aus.';
      isValid = false;
    } else {
      errorMessage.value = '';
    }

    return isValid;
  }

  function resetStep() {
    doctor.value = '';
    date.value = '';
    slots.value = { id: '', time: '', doctor: '' };
    doctorError.value = '';
    dateError.value = '';
    noSlots.value = false;
    errorMessage.value = '';
    isSlotSelected.value = false;
    formSubmitted.value = false;
    doctorSlots.value = [];
    loadingSlots.value = false;
  }

  return {
    // État
    doctor,
    date,
    slots,
    doctorError,
    dateError,
    noSlots,
    errorMessage,
    isSlotSelected,
    formSubmitted,
    doctorSlots,
    loadingSlots,

    // Computed
    dateISO,
    displayDate,
    doctorOptions,
    doctorNames,
    selecteddoctorName,
    filteredSlots,
    noSlotsMessage,

    // Actions
    getDoctorSlots,
    handleSlotSelect,
    resetSelection,
    validateStep,
    resetStep
  };
}

// Composable pour l'étape 3: Confirmation
function useStep3State() {
  const isUserSelected = ref(false);
  const showForm = ref(false);

  const userData = ref({
    firstName: '',
    lastname: '',
    gendre: '',
    birthDate: '',
    email: '',
    phone: '',
    message: ''
  });

  const formErrors = ref({
    firstName: '',
    lastname: '',
    gendre: '',
    birthDate: '',
    email: '',
    phone: '',
    message: ''
  });

  // Validation
  function validateStep() {
    let isValid = true;

    if (!userData.value.firstName) {
      formErrors.value.firstName = 'Vorname ist erforderlich.';
      isValid = false;
    } else {
      formErrors.value.firstName = '';
    }

    if (!userData.value.lastname) {
      formErrors.value.lastname = 'Nachname ist erforderlich.';
      isValid = false;
    } else {
      formErrors.value.lastname = '';
    }

    if (!userData.value.email) {
      formErrors.value.email = 'E-Mail ist erforderlich.';
      isValid = false;
    } else {
      formErrors.value.email = '';
    }

    if (!userData.value.phone) {
      formErrors.value.phone = 'Telefonnummer ist erforderlich.';
      isValid = false;
    } else {
      formErrors.value.phone = '';
    }

    return isValid;
  }

  // Réinitialisation
  function resetStep() {
    userData.value = {
      firstName: '',
      lastname: '',
      gendre: '',
      birthDate: '',
      email: '',
      phone: '',
      message: ''
    };

    Object.keys(formErrors.value).forEach(key => {
      formErrors.value[key] = '';
    });

    isUserSelected.value = false;
    showForm.value = false;
  }

  // Observers
  watch(isUserSelected, (newValue) => {
    console.log('isUserSelected modifié:', newValue);
  });

  return {
    // État
    isUserSelected,
    showForm,
    userData,
    formErrors,

    // Actions
    validateStep,
    resetStep
  };
}
