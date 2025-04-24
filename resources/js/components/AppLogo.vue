<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
</script>

<template>
    <div class="flex items-center gap-2 rounded-md bg-muted/50 p-2 shadow-sm dark:bg-muted/30">
        <div class="flex aspect-square size-9 items-center justify-center rounded-md bg-[hsl(var(--primary))] text-[hsl(var(--primary-foreground))]">
            <AppLogoIcon class="size-5 fill-current" />
        </div>
        <div class="ml-1 grid flex-1 text-left text-sm">
            <span class="mb-0.5 truncate font-semibold leading-none">Masinga Medical</span>
        </div>
    </div>
</template>
