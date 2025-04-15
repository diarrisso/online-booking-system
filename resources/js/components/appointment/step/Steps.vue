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

const getStepIcon = (index: number): string =>  {
    const stepNumber = index + 1;

    if (stepNumber < currentStep.value) {
        return `
      <svg class="w-3.5 h-3.5 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 12">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5.917 5.724 10.5 15 1.5"/>
      </svg>
    `;
    }

    if (stepNumber === currentStep.value) {
        return `
      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-orange-600" viewBox="0 0 20 20" fill="currentColor">
        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
      </svg>
    `;
    }

    if (stepNumber === 3) {
        return `
       <svg class="w-3.5 h-3.5 text-gray" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 12">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5.917 5.724 10.5 15 1.5"/>
      </svg>
    `;
    }

    return `

              <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-gray" fill="currentColor" viewBox="0 0 24 24">
      <path d="M7 2v2H5a2 2 0 0 0-2 2v2h18V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2H7z"/>
      <path d="M3 10v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V10H3zm10 3h2v5h-5v-2h3v-3z"/>
    </svg>
  `;
}
</script>

<template>
    <div class="mb-6 md:mb-10">
        <div class="flex justify-between items-center md:hidden">
            <div
                v-for="(step, index) in steps"
                :key="step.id"
                class="flex flex-col items-center"
            >
                <div
                    :class="{
            'bg-orange-100 border-2 border-orange-600': index + 1 === currentStep,
            'bg-green-100 border-2 border-green-600': index + 1 < currentStep,
            'border-2 border-gray-400 bg-stepIcon': index + 1 > currentStep
          }"
                    class="w-8 h-8 rounded-full flex items-center justify-center"
                    v-html="getStepIcon(index)"
                ></div>

                <span class="text-xs mt-1 text-center">{{ index + 1 }}</span>
            </div>
        </div>

        <div class="relative h-1 bg-gray-200 mt-4 mb-2 md:hidden">
            <div
                :style="`width: ${(currentStep - 1) / (steps.length - 1) * 100}%`"
                class="absolute h-1 bg-orange-500"
            ></div>
        </div>

        <div class="hidden md:flex items-center gap-2">
            <div
                v-for="(step, index) in steps"
                :key="step.id"
                class="flex items-center"
            >
                <div
                    :class="{
            'text-orange-600': index + 1 === currentStep,
            'text-green-600': index + 1 < currentStep,
            'text-gray-400': index + 1 > currentStep
          }"
                    class="flex items-center gap-2"
                >
                    <div
                        :class="{
              'bg-orange-100 border border-orange-600': index + 1 === currentStep,
              'bg-green-100 border border-green-600': index + 1 < currentStep,
              'border border-gray-400 bg-stepIcon': index + 1 > currentStep
            }"
                        class="w-6 h-6 rounded-full flex items-center justify-center text-sm"
                        v-html="getStepIcon(index)"
                    ></div>

                    <span
                        :class="{
              'text-green-600 font-medium': index + 1 < currentStep,
              'text-orange-600 font-semibold': index + 1 === currentStep,
              'text-gray-400 font-medium': index + 1 > currentStep
            }"
                    >
            {{ step.label }}
          </span>
                </div>

                <div
                    v-if="index < steps.length - 1"
                    class="h-0.5 w-10 bg-gray-200 mx-2"
                ></div>
            </div>
        </div>
    </div>
</template>


<style scoped>
@media (min-width: 480px) {
    .xs\:inline-block {
        display: inline-block;
    }
}
</style>
