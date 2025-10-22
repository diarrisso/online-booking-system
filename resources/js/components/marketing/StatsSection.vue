<script setup lang="ts">
import { TrendingUp } from 'lucide-vue-next';

interface Stat {
    value: string;
    label: string;
    change?: string;
}

interface Props {
    stats: Stat[];
}

defineProps<Props>();
</script>

<template>
    <div class="grid grid-cols-2 gap-8 md:grid-cols-4">
        <div
            v-for="(stat, index) in stats"
            :key="index"
            class="text-center"
        >
            <div class="mb-2 text-4xl font-bold tracking-tight text-foreground sm:text-5xl dark:text-foreground">
                {{ stat.value }}
            </div>
            <div class="text-sm text-muted-foreground sm:text-base dark:text-muted-foreground">
                {{ stat.label }}
            </div>
            <div
                v-if="stat.change"
                class="mt-2 flex items-center justify-center gap-1 text-xs text-green-600 dark:text-green-400"
            >
                <TrendingUp class="h-3 w-3" aria-hidden="true" />
                <span>{{ stat.change }}</span>
            </div>
        </div>
    </div>
</template>
