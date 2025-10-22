<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue';
import {
    Chart as ChartJS,
    CategoryScale,
    LinearScale,
    PointElement,
    LineElement,
    Title,
    Tooltip,
    Legend,
    Filler,
    type ChartOptions
} from 'chart.js';
import { Line } from 'vue-chartjs';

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
    PointElement,
    LineElement,
    Title,
    Tooltip,
    Legend,
    Filler
);

interface Props {
    labels: string[];
    datasets: {
        label: string;
        data: number[];
        borderColor?: string;
        backgroundColor?: string;
        fill?: boolean;
    }[];
    title?: string;
    height?: number;
}

const props = withDefaults(defineProps<Props>(), {
    height: 300,
});

const chartData = computed(() => ({
    labels: props.labels,
    datasets: props.datasets.map((dataset, index) => ({
        label: dataset.label,
        data: dataset.data,
        borderColor: dataset.borderColor || getDefaultColor(index),
        backgroundColor: dataset.backgroundColor || getDefaultColor(index, 0.1),
        fill: dataset.fill ?? true,
        tension: 0.4,
        pointRadius: 4,
        pointHoverRadius: 6,
    })),
}));

const chartOptions = computed<ChartOptions<'line'>>(() => ({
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
        y: {
            beginAtZero: true,
            ticks: {
                precision: 0,
                color: isDarkMode.value ? 'rgb(156, 163, 175)' : 'rgb(107, 114, 128)',
            },
            grid: {
                color: isDarkMode.value ? 'rgba(75, 85, 99, 0.3)' : 'rgba(229, 231, 235, 0.5)',
            },
        },
        x: {
            ticks: {
                color: isDarkMode.value ? 'rgb(156, 163, 175)' : 'rgb(107, 114, 128)',
            },
            grid: {
                color: isDarkMode.value ? 'rgba(75, 85, 99, 0.3)' : 'rgba(229, 231, 235, 0.5)',
            },
        },
    },
    interaction: {
        mode: 'nearest',
        axis: 'x',
        intersect: false,
    },
}));

function getDefaultColor(index: number, alpha: number = 1): string {
    const colors = [
        `rgba(59, 130, 246, ${alpha})`, // Blue
        `rgba(16, 185, 129, ${alpha})`, // Green
        `rgba(245, 158, 11, ${alpha})`, // Amber
        `rgba(239, 68, 68, ${alpha})`,  // Red
        `rgba(139, 92, 246, ${alpha})`, // Purple
    ];
    return colors[index % colors.length];
}
</script>

<template>
    <div :style="{ height: `${height}px` }">
        <Line :data="chartData" :options="chartOptions" />
    </div>
</template>
