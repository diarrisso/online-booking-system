<script setup lang="ts">
import { Card, CardContent } from '@/components/ui/card';
import { Quote } from 'lucide-vue-next';

interface Props {
    content: string;
    author: string;
    role: string;
    image?: string;
}

defineProps<Props>();
</script>

<template>
    <Card class="relative border-border/50 bg-card transition-all duration-300 hover:border-primary/30 hover:shadow-lg dark:bg-card dark:border-border/50">
        <CardContent class="p-6">
            <Quote class="h-8 w-8 text-primary/20 dark:text-primary/30 mb-4" aria-hidden="true" />
            <p class="mb-6 text-base leading-relaxed text-muted-foreground dark:text-muted-foreground">
                "{{ content }}"
            </p>
            <div class="flex items-center gap-4">
                <div
                    v-if="image"
                    class="h-12 w-12 overflow-hidden rounded-full bg-muted dark:bg-muted"
                >
                    <img
                        :src="image"
                        :alt="author"
                        class="h-full w-full object-cover"
                    />
                </div>
                <div
                    v-else
                    class="flex h-12 w-12 items-center justify-center rounded-full bg-primary/10 text-primary dark:bg-primary/20 dark:text-primary"
                >
                    <span class="text-sm font-semibold">
                        {{ author.split(' ').map(n => n[0]).join('') }}
                    </span>
                </div>
                <div>
                    <div class="font-semibold text-foreground dark:text-foreground">
                        {{ author }}
                    </div>
                    <div class="text-sm text-muted-foreground dark:text-muted-foreground">
                        {{ role }}
                    </div>
                </div>
            </div>
        </CardContent>
    </Card>
</template>
