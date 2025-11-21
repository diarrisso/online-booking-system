<script setup lang="ts">
import BarChart from '@/components/charts/BarChart.vue';
import LineChart from '@/components/charts/LineChart.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { useTranslation } from '@/composables/features/useI18n';
import { LucideIcon } from 'lucide-vue-next';
import { computed } from 'vue';

const { t } = useTranslation();

interface Props {
    title: string;
    description?: string;
    icon?: LucideIcon;
    chartType: 'line' | 'bar';
    labels: string[];
    datasets: Array<{
        label: string;
        data: number[];
        borderColor?: string;
        backgroundColor?: string;
        fill?: boolean;
    }>;
    height?: number;
    unit?: string;
    showLegend?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    height: 300,
    showLegend: true,
});

const chartComponent = computed(() => {
    return props.chartType === 'line' ? LineChart : BarChart;
});

const hasData = computed(() => {
    return props.labels.length > 0 && props.datasets.some((d) => d.data.length > 0);
});
</script>

<template>
    <Card>
        <CardHeader>
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <CardTitle class="flex items-center gap-2">
                        <component v-if="icon" :is="icon" class="h-5 w-5 text-primary" />
                        {{ title }}
                    </CardTitle>
                    <CardDescription v-if="description" class="mt-1">
                        {{ description }}
                    </CardDescription>
                </div>
            </div>
        </CardHeader>
        <CardContent>
            <div v-if="!hasData" class="flex h-[300px] items-center justify-center">
                <div class="text-center">
                    <component v-if="icon" :is="icon" class="mx-auto mb-4 h-12 w-12 text-muted-foreground" />
                    <p class="text-muted-foreground">{{ t('ui.health_chart.no_data') }}</p>
                    <p class="mt-1 text-sm text-muted-foreground">{{ t('ui.health_chart.data_will_appear') }}</p>
                </div>
            </div>

            <component v-else :is="chartComponent" :labels="labels" :datasets="datasets" :height="height" />

            <div v-if="unit && hasData" class="mt-4 text-center text-xs text-muted-foreground">{{ t('ui.health_chart.unit') }}: {{ unit }}</div>
        </CardContent>
    </Card>
</template>
