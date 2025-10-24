import { computed, ref } from 'vue';

export function useFormSteps(totalSteps: number) {
    const currentStep = ref(1);

    const isFirstStep = computed(() => currentStep.value === 1);
    const isLastStep = computed(() => currentStep.value === totalSteps);
    const progress = computed(() => (currentStep.value / totalSteps) * 100);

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

    const reset = () => {
        currentStep.value = 1;
    };

    return {
        currentStep,
        isFirstStep,
        isLastStep,
        progress,
        nextStep,
        previousStep,
        goToStep,
        reset,
        totalSteps,
    };
}
