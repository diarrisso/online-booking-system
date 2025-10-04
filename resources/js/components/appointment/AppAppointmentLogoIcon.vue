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
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 361 139" class="w-80">
        <text x="40" y="90" font-family="Arial, sans-serif" font-size="60" font-weight="bold">
            <tspan fill="#000000">MASINGA</tspan>
            <tspan fill="#000000">TECH</tspan>
        </text>
        <path d="M30 100 a70 70 0 0 1 135 -40" stroke="#000000" stroke-width="6" fill="none" stroke-linecap="round" />
        <text x="40" y="115" font-family="Arial, sans-serif" font-size="18" fill="#333333">Medical Practice</text>
    </svg>
</template>
