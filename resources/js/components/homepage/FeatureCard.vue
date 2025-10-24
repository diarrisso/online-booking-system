<script setup lang="ts">
import { Card, CardContent } from '@/components/ui/card/';
import type { Component } from 'vue';

interface Props {
    icon: Component;
    title: string;
    description: string;
}

defineProps<Props>();
</script>

<template>
    <Card
        class="group relative overflow-hidden border-border/50 bg-card transition-all duration-300 hover:-translate-y-1 hover:border-primary/50 hover:shadow-lg dark:border-border/50 dark:bg-card dark:hover:border-primary/50"
    >
        <CardContent class="p-6">
            <div
                class="mb-4 flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary transition-colors duration-300 group-hover:bg-primary group-hover:text-primary-foreground dark:bg-primary/20 dark:text-primary dark:group-hover:bg-primary dark:group-hover:text-primary-foreground"
            >
                <component :is="icon" class="h-6 w-6" aria-hidden="true" />
            </div>
            <h3 class="mb-2 text-lg font-semibold text-foreground dark:text-foreground">
                {{ title }}
            </h3>
            <p class="text-sm leading-relaxed text-muted-foreground dark:text-muted-foreground">
                {{ description }}
            </p>
        </CardContent>
    </Card>
</template>
