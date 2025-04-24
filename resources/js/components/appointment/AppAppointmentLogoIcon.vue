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
    <svg viewBox="0 0 400 120" xmlns="http://www.w3.org/2000/svg">
        <rect x="10" y="10" width="380" height="100" rx="20" ry="20" fill="#3498db" />
        <rect x="15" y="15" width="380" height="100" rx="20" ry="20" fill="#2980b9" />
        <circle cx="60" cy="60" r="30" fill="#ffffff" />
        <path d="M60 40 L60 80 M40 60 L80 60" stroke="#3498db" stroke-width="8" stroke-linecap="round" />
        <text x="110" y="70" font-family="Arial, sans-serif" font-size="40" font-weight="bold" fill="#ffffff">MASINGA</text>
        <text x="110" y="90" font-family="Arial, sans-serif" font-size="16" fill="#e8f4fc">Medical Practice</text>
    </svg>
</template>
