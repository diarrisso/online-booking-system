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
        },
        title: {
            display: !!props.title,
            text: props.title,
            font: {
                size: 16,
                weight: 'bold',
            },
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
