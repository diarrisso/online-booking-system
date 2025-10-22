<script setup lang="ts">
import { computed } from 'vue';
import {
    Chart as ChartJS,
    CategoryScale,
    LinearScale,
    BarElement,
    Title,
    Tooltip,
    Legend,
    type ChartOptions
} from 'chart.js';
import { Bar } from 'vue-chartjs';

// Detect dark mode
const isDarkMode = computed(() => {
    if (typeof window !== 'undefined') {
        return document.documentElement.classList.contains('dark');
    }
    return false;
});

ChartJS.register(
    CategoryScale,
    LinearScale,
    BarElement,
    Title,
    Tooltip,
    Legend
);

interface Props {
    labels: string[];
    datasets: {
        label: string;
        data: number[];
        backgroundColor?: string | string[];
        borderColor?: string | string[];
    }[];
    title?: string;
    height?: number;
    stacked?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    height: 300,
    stacked: false,
});

const chartData = computed(() => ({
    labels: props.labels,
    datasets: props.datasets.map((dataset, index) => ({
        label: dataset.label,
        data: dataset.data,
        backgroundColor: dataset.backgroundColor || getDefaultColors(dataset.data.length, 0.8),
        borderColor: dataset.borderColor || getDefaultColors(dataset.data.length, 1),
        borderWidth: 2,
        borderRadius: 6,
    })),
}));

const chartOptions = computed<ChartOptions<'bar'>>(() => ({
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: true,
            position: 'top',
            labels: {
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
            color: isDarkMode.value ? 'rgb(249, 250, 251)' : 'rgb(17, 24, 39)',
        },
        tooltip: {
            mode: 'index',
            intersect: false,
        },
    },
    scales: {
        x: {
            stacked: props.stacked,
            ticks: {
                color: isDarkMode.value ? 'rgb(156, 163, 175)' : 'rgb(107, 114, 128)',
            },
            grid: {
                color: isDarkMode.value ? 'rgba(75, 85, 99, 0.3)' : 'rgba(229, 231, 235, 0.5)',
            },
        },
        y: {
            stacked: props.stacked,
            beginAtZero: true,
            ticks: {
                precision: 0,
                color: isDarkMode.value ? 'rgb(156, 163, 175)' : 'rgb(107, 114, 128)',
            },
            grid: {
                color: isDarkMode.value ? 'rgba(75, 85, 99, 0.3)' : 'rgba(229, 231, 235, 0.5)',
            },
        },
    },
}));

function getDefaultColors(count: number, alpha: number = 1): string[] {
    const baseColors = [
        `rgba(59, 130, 246, ${alpha})`,   // Blue
        `rgba(16, 185, 129, ${alpha})`,   // Green
        `rgba(245, 158, 11, ${alpha})`,   // Amber
        `rgba(239, 68, 68, ${alpha})`,    // Red
        `rgba(139, 92, 246, ${alpha})`,   // Purple
        `rgba(236, 72, 153, ${alpha})`,   // Pink
        `rgba(6, 182, 212, ${alpha})`,    // Cyan
    ];

    const colors: string[] = [];
    for (let i = 0; i < count; i++) {
        colors.push(baseColors[i % baseColors.length]);
    }
    return colors;
}
</script>

<template>
    <div :style="{ height: `${height}px` }">
        <Bar :data="chartData" :options="chartOptions" />
    </div>
</template>
