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
    <!--    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 42" :class="className" v-bind="$attrs">
            <path
                fill="currentColor"
                fill-rule="evenodd"
                clip-rule="evenodd"
                d="M17.2 5.633 8.6.855 0 5.633v26.51l16.2 9 16.2-9v-8.442l7.6-4.223V9.856l-8.6-4.777-8.6 4.777V18.3l-5.6 3.111V5.633ZM38 18.301l-5.6 3.11v-6.157l5.6-3.11V18.3Zm-1.06-7.856-5.54 3.078-5.54-3.079 5.54-3.078 5.54 3.079ZM24.8 18.3v-6.157l5.6 3.111v6.158L24.8 18.3Zm-1 1.732 5.54 3.078-13.14 7.302-5.54-3.078 13.14-7.3v-.002Zm-16.2 7.89 7.6 4.222V38.3L2 30.966V7.92l5.6 3.111v16.892ZM8.6 9.3 3.06 6.222 8.6 3.143l5.54 3.08L8.6 9.3Zm21.8 15.51-13.2 7.334V38.3l13.2-7.334v-6.156ZM9.6 11.034l5.6-3.11v14.6l-5.6 3.11v-14.6Z"
            />
        </svg>-->

    <svg viewBox="0 0 400 120" xmlns="http://www.w3.org/2000/svg" :class="className" v-bind="$attrs">
        <rect x="10" y="10" width="380" height="100" rx="20" ry="20" fill="#3498db" />
        <rect x="15" y="15" width="380" height="100" rx="20" ry="20" fill="#2980b9" />
        <circle cx="60" cy="60" r="30" fill="#ffffff" />
        <path d="M60 40 L60 80 M40 60 L80 60" stroke="#3498db" stroke-width="8" stroke-linecap="round" />
        <text x="110" y="70" font-family="Arial, sans-serif" font-size="40" font-weight="bold" fill="#ffffff">MASINGA</text>
        <text x="110" y="90" font-family="Arial, sans-serif" font-size="16" fill="#e8f4fc">Medical Practice</text>
    </svg>
</template>
