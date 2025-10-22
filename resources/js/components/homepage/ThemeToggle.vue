<script setup lang="ts">
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { useTheme } from '@/composables/features/useTheme';
import { Sun, Moon, Monitor } from 'lucide-vue-next';

const { appearance, updateAppearance } = useTheme();

const themes = [
    { value: 'light', label: 'Light', icon: Sun },
    { value: 'dark', label: 'Dark', icon: Moon },
    { value: 'system', label: 'System', icon: Monitor },
] as const;
</script>

<template>
    <DropdownMenu>
        <DropdownMenuTrigger as-child>
            <Button
                variant="outline"
                size="icon"
                class="h-9 w-9 border-border bg-background/80 backdrop-blur-sm hover:bg-accent hover:text-accent-foreground dark:border-border dark:bg-background/80 dark:hover:bg-accent dark:hover:text-accent-foreground"
            >
                <Sun
                    class="h-4 w-4 rotate-0 scale-100 transition-all text-foreground dark:-rotate-90 dark:scale-0"
                    aria-hidden="true"
                />
                <Moon
                    class="absolute h-4 w-4 rotate-90 scale-0 transition-all dark:rotate-0 dark:scale-100 dark:text-foreground"
                    aria-hidden="true"
                />
                <span class="sr-only">Toggle theme</span>
            </Button>
        </DropdownMenuTrigger>
        <DropdownMenuContent align="end" class="bg-popover dark:bg-popover">
            <DropdownMenuItem
                v-for="theme in themes"
                :key="theme.value"
                @click="updateAppearance(theme.value)"
                class="cursor-pointer hover:bg-accent hover:text-accent-foreground dark:hover:bg-accent dark:hover:text-accent-foreground"
            >
                <component :is="theme.icon" class="mr-2 h-4 w-4" aria-hidden="true" />
                <span>{{ theme.label }}</span>
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>