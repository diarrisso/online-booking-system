<script setup lang="ts">
import { Check } from 'lucide-vue-next'

interface Step {
    label: string
    description?: string
}

interface Props {
    steps: Step[]
    currentStep: number
}

const props = defineProps<Props>()

const getStepStatus = (stepIndex: number) => {
    if (stepIndex < props.currentStep) return 'completed'
    if (stepIndex === props.currentStep) return 'current'
    return 'upcoming'
}
</script>

<template>
    <nav aria-label="Progress" class="overflow-x-auto pb-2">
        <ol class="flex items-center gap-2 sm:gap-4 min-w-max sm:min-w-0">
            <li
                v-for="(step, index) in steps"
                :key="index"
                class="flex items-center gap-2 sm:gap-4"
            >
                <div class="flex flex-col items-center gap-2 min-w-[80px] sm:min-w-[100px]">
                    <!-- Step Circle -->
                    <div
                        :class="[
                            'flex h-8 w-8 sm:h-10 sm:w-10 items-center justify-center rounded-full border-2 transition-all flex-shrink-0',
                            getStepStatus(index + 1) === 'completed'
                                ? 'border-primary bg-primary text-primary-foreground'
                                : getStepStatus(index + 1) === 'current'
                                ? 'border-primary bg-background text-primary'
                                : 'border-muted bg-background text-muted-foreground',
                        ]"
                    >
                        <Check
                            v-if="getStepStatus(index + 1) === 'completed'"
                            class="h-4 w-4 sm:h-5 sm:w-5"
                        />
                        <span v-else class="text-xs sm:text-sm font-semibold">{{ index + 1 }}</span>
                    </div>

                    <!-- Step Label -->
                    <div class="text-center">
                        <p
                            :class="[
                                'text-xs sm:text-sm font-medium whitespace-nowrap',
                                getStepStatus(index + 1) === 'current'
                                    ? 'text-foreground'
                                    : 'text-muted-foreground',
                            ]"
                        >
                            {{ step.label }}
                        </p>
                        <p
                            v-if="step.description"
                            class="hidden sm:block text-xs text-muted-foreground mt-1 whitespace-nowrap"
                        >
                            {{ step.description }}
                        </p>
                    </div>
                </div>

                <!-- Connector Line -->
                <div
                    v-if="index < steps.length - 1"
                    :class="[
                        'h-0.5 w-8 sm:w-12 flex-shrink-0 -mt-8 sm:-mt-10',
                        getStepStatus(index + 1) === 'completed'
                            ? 'bg-primary'
                            : 'bg-muted',
                    ]"
                />
            </li>
        </ol>
    </nav>
</template>
