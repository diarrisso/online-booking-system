<script setup lang="ts">
import { computed } from 'vue';
import {
    Chart as ChartJS,
    ArcElement,
    Tooltip,
    Legend,
    type ChartOptions
} from 'chart.js';
import { Doughnut } from 'vue-chartjs';

// Detect dark mode
const isDarkMode = computed(() => {
    if (typeof window !== 'undefined') {
        return document.documentElement.classList.contains('dark');
    }
    return false;
});

ChartJS.register(ArcElement, Tooltip, Legend);

interface Props {
    labels: string[];
    data: number[];
    title?: string;
    height?: number;
    colors?: string[];
}

const props = withDefaults(defineProps<Props>(), {
    height: 300,
});

const chartData = computed(() => ({
    labels: props.labels,
    datasets: [
        {
            data: props.data,
            backgroundColor: props.colors || getDefaultColors(props.data.length),
            borderWidth: 2,
            borderColor: isDarkMode.value ? '#0a0a0a' : '#ffffff',
            hoverOffset: 8,
        },
    ],
}));

const chartOptions = computed<ChartOptions<'doughnut'>>(() => ({
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: true,
            position: 'bottom',
            labels: {
                padding: 15,
                usePointStyle: true,
                font: {
                    size: 12,
                },
                color: isDarkMode.value ? 'rgb(249, 250, 251)' : 'rgb(17, 24, 39)',
            },
        },
        title: {
            display: !!props.title,
            text: props.title,
            font: {
                size: 16,
                weight: 'bold',
            },
            padding: {
                bottom: 20,
            },
            color: isDarkMode.value ? 'rgb(249, 250, 251)' : 'rgb(17, 24, 39)',
        },
        tooltip: {
            callbacks: {
                label: function(context) {
                    const label = context.label || '';
                    const value = context.parsed || 0;
                    const total = context.dataset.data.reduce((a: number, b: number) => a + b, 0);
                    const percentage = ((value / total) * 100).toFixed(1);
                    return `${label}: ${value} (${percentage}%)`;
                },
            },
        },
    },
    cutout: '65%',
}));

function getDefaultColors(count: number): string[] {
    const baseColors = [
        '#3b82f6', // Blue
        '#10b981', // Green
        '#f59e0b', // Amber
        '#ef4444', // Red
        '#8b5cf6', // Purple
        '#ec4899', // Pink
        '#06b6d4', // Cyan
        '#84cc16', // Lime
    ];

    const colors: string[] = [];
    for (let i = 0; i < count; i++) {
        colors.push(baseColors[i % baseColors.length]);
    }
    return colors;
}
</script>

<template>
    <div :style="{ height: `${height}px` }" class="flex items-center justify-center">
        <Doughnut :data="chartData" :options="chartOptions" />
    </div>
</template>
