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

const getStepIcon = (index: number): string =>  {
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
}
</script>

<template>
    <nav aria-label="Progress" class="mb-6 md:mb-10">
        <!-- Mobile View -->
        <div class="md:hidden">
            <div class="flex justify-between items-start">
                <div
                    v-for="(step, index) in steps"
                    :key="step.id"
                    class="flex flex-col items-center flex-1"
                >
                    <div class="relative flex items-center justify-center w-full">
                        <!-- Step Circle -->
                        <div
                            :class="{
                                'bg-primary border-2 border-primary shadow-lg scale-110': isStepActive(index + 1),
                                'bg-green-600 border-2 border-green-600': isStepCompleted(index + 1),
                                'bg-gray-100 dark:bg-gray-700 border-2 border-gray-300 dark:border-gray-600': isStepPending(index + 1)
                            }"
                            class="w-10 h-10 rounded-full flex items-center justify-center relative z-10 transition-all duration-300"
                            :aria-current="isStepActive(index + 1) ? 'step' : undefined"
                            :aria-label="`Schritt ${index + 1}: ${step.label} - ${isStepCompleted(index + 1) ? 'Abgeschlossen' : isStepActive(index + 1) ? 'Aktuell' : 'Ausstehend'}`"
                            v-html="getStepIcon(index)"
                        ></div>

                        <!-- Connector Line -->
                        <div
                            v-if="index < steps.length - 1"
                            :class="{
                                'bg-green-600': isStepCompleted(index + 1),
                                'bg-gray-300 dark:bg-gray-600': !isStepCompleted(index + 1)
                            }"
                            class="absolute left-1/2 top-5 h-0.5 w-full transition-colors duration-300"
                        ></div>
                    </div>

                    <span
                        :class="{
                            'text-primary font-bold': isStepActive(index + 1),
                            'text-green-700 dark:text-green-400 font-medium': isStepCompleted(index + 1),
                            'text-gray-500 dark:text-gray-400 font-normal': isStepPending(index + 1)
                        }"
                        class="text-xs mt-3 text-center transition-colors duration-300 px-1"
                    >
                        {{ step.label }}
                    </span>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="relative h-1.5 bg-gray-200 dark:bg-gray-700 rounded-full mt-6 overflow-hidden">
                <div
                    :style="`width: ${((currentStep - 1) / (steps.length - 1)) * 100}%`"
                    class="absolute h-full bg-gradient-to-r from-primary to-primary/80 transition-all duration-500 ease-out rounded-full"
                ></div>
            </div>
        </div>

        <!-- Desktop View -->
        <div class="hidden md:flex items-center justify-between">
            <div
                v-for="(step, index) in steps"
                :key="step.id"
                class="flex items-center flex-1"
            >
                <div class="flex items-center gap-3 flex-1">
                    <!-- Step Circle -->
                    <div
                        :class="{
                            'bg-primary border-2 border-primary shadow-lg ring-4 ring-primary/20': isStepActive(index + 1),
                            'bg-green-600 border-2 border-green-600': isStepCompleted(index + 1),
                            'bg-gray-100 dark:bg-gray-700 border-2 border-gray-300 dark:border-gray-600': isStepPending(index + 1)
                        }"
                        class="w-12 h-12 rounded-full flex items-center justify-center text-sm flex-shrink-0 transition-all duration-300"
                        :aria-current="isStepActive(index + 1) ? 'step' : undefined"
                        :aria-label="`Schritt ${index + 1}: ${step.label} - ${isStepCompleted(index + 1) ? 'Abgeschlossen' : isStepActive(index + 1) ? 'Aktuell' : 'Ausstehend'}`"
                        v-html="getStepIcon(index)"
                    ></div>

                    <!-- Step Label -->
                    <div class="flex flex-col">
                        <span
                            :class="{
                                'text-primary font-bold': isStepActive(index + 1),
                                'text-green-700 dark:text-green-400 font-semibold': isStepCompleted(index + 1),
                                'text-gray-500 dark:text-gray-400 font-medium': isStepPending(index + 1)
                            }"
                            class="text-sm transition-colors duration-300"
                        >
                            {{ step.label }}
                        </span>
                        <span
                            :class="{
                                'text-primary/70': isStepActive(index + 1),
                                'text-green-600/70 dark:text-green-400/70': isStepCompleted(index + 1),
                                'text-gray-400 dark:text-gray-500': isStepPending(index + 1)
                            }"
                            class="text-xs mt-0.5"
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
                        'bg-gray-300 dark:bg-gray-600': !isStepCompleted(index + 1)
                    }"
                    class="h-0.5 flex-1 mx-4 transition-colors duration-300"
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
