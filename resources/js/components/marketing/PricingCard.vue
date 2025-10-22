<script setup lang="ts">
import { Card, CardContent, CardHeader, CardFooter } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Check } from 'lucide-vue-next';

interface Props {
    name: string;
    price: string | number;
    period?: string;
    description: string;
    features: string[];
    popular?: boolean;
    ctaText: string;
    ctaLink: string;
}

const props = withDefaults(defineProps<Props>(), {
    period: '/month',
    popular: false,
});
</script>

<template>
    <Card
        :class="[
            'relative overflow-hidden transition-all duration-300 hover:shadow-xl',
            popular
                ? 'border-primary/50 shadow-lg scale-105 bg-card dark:bg-card dark:border-primary/50'
                : 'border-border/50 hover:border-primary/30 bg-card dark:bg-card dark:border-border/50'
        ]"
    >
        <Badge
            v-if="popular"
            class="absolute right-4 top-4 bg-primary text-primary-foreground dark:bg-primary dark:text-primary-foreground"
        >
            Most Popular
        </Badge>

        <CardHeader class="pb-8 pt-8">
            <h3 class="text-2xl font-bold text-foreground dark:text-foreground">
                {{ name }}
            </h3>
            <p class="mt-2 text-sm text-muted-foreground dark:text-muted-foreground">
                {{ description }}
            </p>
            <div class="mt-6">
                <span class="text-5xl font-extrabold tracking-tight text-foreground dark:text-foreground">
                    {{ typeof price === 'number' ? `€${price}` : price }}
                </span>
                <span v-if="typeof price === 'number'" class="text-base font-medium text-muted-foreground dark:text-muted-foreground">
                    {{ period }}
                </span>
            </div>
        </CardHeader>

        <CardContent class="pb-6">
            <ul class="space-y-3" role="list">
                <li
                    v-for="(feature, index) in features"
                    :key="index"
                    class="flex items-start gap-3"
                >
                    <div class="flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary dark:bg-primary/20 dark:text-primary">
                        <Check class="h-3.5 w-3.5" aria-hidden="true" />
                    </div>
                    <span class="text-sm text-muted-foreground dark:text-muted-foreground">
                        {{ feature }}
                    </span>
                </li>
            </ul>
        </CardContent>

        <CardFooter class="pt-0 pb-8">
            <Button
                as="a"
                :href="ctaLink"
                :variant="popular ? 'default' : 'outline'"
                class="w-full"
                size="lg"
            >
                {{ ctaText }}
            </Button>
        </CardFooter>
    </Card>
</template>
