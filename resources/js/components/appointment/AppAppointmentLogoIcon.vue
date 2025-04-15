<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

interface Props {
    className?: HTMLAttributes['class'];
}

defineProps<Props>();
</script>

<template>
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 361 139" class="w-24" :class="className" v-bind="$attrs">
        <text x="40" y="90" font-family="Arial, sans-serif" font-size="60" font-weight="bold">
            <tspan fill="#f75010">syn</tspan><tspan fill="#1a1a1a">Medico</tspan>
        </text>
        <path d="M30 100
           a70 70 0 0 1 135 -40"
              stroke="#f75010"
              stroke-width="8"
              fill="none"
              stroke-linecap="round"
        />
    </svg>
</template>
