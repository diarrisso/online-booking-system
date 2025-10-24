<template>
    <div class="flex items-center justify-center py-2">
        <div class="w-full max-w-3xl space-y-6">
            <h1 v-if="description" class="text-gray mt-2 text-xl">{{ description }}</h1>
            <slot />
        </div>
    </div>
</template>

<script setup lang="ts">
defineProps<{
    description?: string;
}>();
</script>
