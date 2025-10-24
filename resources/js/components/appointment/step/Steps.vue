<script lang="ts" setup>
import { computed } from 'vue';

interface step {
    id: number;
    label: string;
    completed?: boolean;
    active?: boolean;
}

const props = defineProps<{
    steps: step[];
    activeStep?: number;
}>();

const currentStep = computed(() => props.activeStep || 1);

const isStepCompleted = (stepNumber: number): boolean => {
    return stepNumber < currentStep.value;
};

const isStepActive = (stepNumber: number): boolean => {
    return stepNumber === currentStep.value;
};

const isStepPending = (stepNumber: number): boolean => {
    return stepNumber > currentStep.value;
};

const getStepIcon = (index: number): string => {
    const stepNumber = index + 1;

    // Completed step: Show checkmark
    if (isStepCompleted(stepNumber)) {
        return `
      <svg class="w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 12">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5.917 5.724 10.5 15 1.5"/>
      </svg>
    `;
    }

    // Active step: Show step number
    if (isStepActive(stepNumber)) {
        return `<span class="text-sm font-semibold text-white">${stepNumber}</span>`;
    }

    // Pending step: Show step number in gray
    return `<span class="text-sm font-medium text-gray-400 dark:text-gray-500">${stepNumber}</span>`;
};
</script>

<template>
    <nav aria-label="Progress" class="mb-6 md:mb-10">
        <!-- Mobile View -->
        <div class="md:hidden">
            <div class="flex items-start justify-between">
                <div v-for="(step, index) in steps" :key="step.id" class="flex flex-1 flex-col items-center">
                    <div class="relative flex w-full items-center justify-center">
                        <!-- Step Circle -->
                        <div
                            :class="{
                                'scale-110 border-2 border-primary bg-primary shadow-lg': isStepActive(index + 1),
                                'border-2 border-green-600 bg-green-600': isStepCompleted(index + 1),
                                'border-2 border-gray-300 bg-gray-100 dark:border-gray-600 dark:bg-gray-700': isStepPending(index + 1),
                            }"
                            class="relative z-10 flex h-10 w-10 items-center justify-center rounded-full transition-all duration-300"
                            :aria-current="isStepActive(index + 1) ? 'step' : undefined"
                            :aria-label="`Schritt ${index + 1}: ${step.label} - ${isStepCompleted(index + 1) ? 'Abgeschlossen' : isStepActive(index + 1) ? 'Aktuell' : 'Ausstehend'}`"
                            v-html="getStepIcon(index)"
                        ></div>

                        <!-- Connector Line -->
                        <div
                            v-if="index < steps.length - 1"
                            :class="{
                                'bg-green-600': isStepCompleted(index + 1),
                                'bg-gray-300 dark:bg-gray-600': !isStepCompleted(index + 1),
                            }"
                            class="absolute left-1/2 top-5 h-0.5 w-full transition-colors duration-300"
                        ></div>
                    </div>

                    <span
                        :class="{
                            'font-bold text-primary': isStepActive(index + 1),
                            'font-medium text-green-700 dark:text-green-400': isStepCompleted(index + 1),
                            'font-normal text-gray-500 dark:text-gray-400': isStepPending(index + 1),
                        }"
                        class="mt-3 px-1 text-center text-xs transition-colors duration-300"
                    >
                        {{ step.label }}
                    </span>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="relative mt-6 h-1.5 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                <div
                    :style="`width: ${((currentStep - 1) / (steps.length - 1)) * 100}%`"
                    class="absolute h-full rounded-full bg-gradient-to-r from-primary to-primary/80 transition-all duration-500 ease-out"
                ></div>
            </div>
        </div>

        <!-- Desktop View -->
        <div class="hidden items-center justify-between md:flex">
            <div v-for="(step, index) in steps" :key="step.id" class="flex flex-1 items-center">
                <div class="flex flex-1 items-center gap-3">
                    <!-- Step Circle -->
                    <div
                        :class="{
                            'border-2 border-primary bg-primary shadow-lg ring-4 ring-primary/20': isStepActive(index + 1),
                            'border-2 border-green-600 bg-green-600': isStepCompleted(index + 1),
                            'border-2 border-gray-300 bg-gray-100 dark:border-gray-600 dark:bg-gray-700': isStepPending(index + 1),
                        }"
                        class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full text-sm transition-all duration-300"
                        :aria-current="isStepActive(index + 1) ? 'step' : undefined"
                        :aria-label="`Schritt ${index + 1}: ${step.label} - ${isStepCompleted(index + 1) ? 'Abgeschlossen' : isStepActive(index + 1) ? 'Aktuell' : 'Ausstehend'}`"
                        v-html="getStepIcon(index)"
                    ></div>

                    <!-- Step Label -->
                    <div class="flex flex-col">
                        <span
                            :class="{
                                'font-bold text-primary': isStepActive(index + 1),
                                'font-semibold text-green-700 dark:text-green-400': isStepCompleted(index + 1),
                                'font-medium text-gray-500 dark:text-gray-400': isStepPending(index + 1),
                            }"
                            class="text-sm transition-colors duration-300"
                        >
                            {{ step.label }}
                        </span>
                        <span
                            :class="{
                                'text-primary/70': isStepActive(index + 1),
                                'text-green-600/70 dark:text-green-400/70': isStepCompleted(index + 1),
                                'text-gray-400 dark:text-gray-500': isStepPending(index + 1),
                            }"
                            class="mt-0.5 text-xs"
                        >
                            {{ isStepCompleted(index + 1) ? 'Abgeschlossen' : isStepActive(index + 1) ? 'In Bearbeitung' : 'Ausstehend' }}
                        </span>
                    </div>
                </div>

                <!-- Connector Line -->
                <div
                    v-if="index < steps.length - 1"
                    :class="{
                        'bg-green-600': isStepCompleted(index + 1),
                        'bg-gray-300 dark:bg-gray-600': !isStepCompleted(index + 1),
                    }"
                    class="mx-4 h-0.5 flex-1 transition-colors duration-300"
                ></div>
            </div>
        </div>
    </nav>
</template>

<style scoped>
@media (min-width: 480px) {
    .xs\:inline-block {
        display: inline-block;
    }
}
</style>
