<script setup lang="ts">
import { computed } from 'vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { LucideIcon } from 'lucide-vue-next';

interface Props {
    title: string;
    value: string | number;
    description?: string;
    icon: LucideIcon;
    iconColor?: string;
    trend?: number;
    trendLabel?: string;
    variant?: 'default' | 'success' | 'warning' | 'danger';
}

const props = withDefaults(defineProps<Props>(), {
    iconColor: 'text-blue-600 dark:text-blue-400',
    variant: 'default',
});

const variantClasses = computed(() => {
    switch (props.variant) {
        case 'success':
            return 'border-green-200 dark:border-green-800 bg-green-50 dark:bg-green-900/10';
        case 'warning':
            return 'border-yellow-200 dark:border-yellow-800 bg-yellow-50 dark:bg-yellow-900/10';
        case 'danger':
            return 'border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-900/10';
        default:
            return '';
    }
});

const trendColor = computed(() => {
    if (!props.trend) return '';
    if (props.trend > 0) return 'text-green-600 dark:text-green-400';
    if (props.trend < 0) return 'text-red-600 dark:text-red-400';
    return 'text-gray-600 dark:text-gray-400';
});

const trendIcon = computed(() => {
    if (!props.trend) return '';
    return props.trend > 0 ? '↗' : props.trend < 0 ? '↘' : '→';
});
</script>

<template>
    <Card :class="variantClasses">
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">{{ title }}</CardTitle>
            <component :is="icon" :class="iconColor" class="h-5 w-5" />
        </CardHeader>
        <CardContent>
            <div class="text-2xl font-bold">{{ value }}</div>
            <div class="mt-1 flex items-center gap-2">
                <p v-if="description" class="text-xs text-muted-foreground">
                    {{ description }}
                </p>
                <span v-if="trend !== undefined" :class="['text-xs font-semibold ml-auto', trendColor]">
                    {{ trendIcon }} {{ Math.abs(trend) }}%
                    <span v-if="trendLabel" class="font-normal text-muted-foreground ml-1">{{ trendLabel }}</span>
                </span>
            </div>
        </CardContent>
    </Card>
</template>
