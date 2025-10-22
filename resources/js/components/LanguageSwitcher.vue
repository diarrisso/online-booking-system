<script setup lang="ts">
import { computed } from 'vue';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Button } from '@/components/ui/button';
import { Languages, Check } from 'lucide-vue-next';
import { useTranslation } from '@/composables/features/useI18n';

const { locale, availableLocales, currentLocaleInfo, switchLocale } = useTranslation();

const handleLocaleChange = async (newLocale: string) => {
    if (newLocale !== locale.value) {
        await switchLocale(newLocale);
    }
};
</script>

<template>
    <DropdownMenu>
        <DropdownMenuTrigger as-child>
            <Button
                variant="outline"
                size="icon"
                class="relative h-9 w-9 border-border bg-background/80 backdrop-blur-sm hover:bg-accent hover:text-accent-foreground dark:border-border dark:bg-background/80 dark:hover:bg-accent dark:hover:text-accent-foreground"
            >
                <Languages class="h-5 w-5 text-foreground dark:text-foreground" />
                <span class="sr-only">Switch language</span>
            </Button>
        </DropdownMenuTrigger>
        <DropdownMenuContent align="end" class="w-48 bg-popover dark:bg-popover">
            <DropdownMenuItem
                v-for="lang in availableLocales"
                :key="lang.code"
                @click="handleLocaleChange(lang.code)"
                class="cursor-pointer flex items-center justify-between hover:bg-accent hover:text-accent-foreground dark:hover:bg-accent dark:hover:text-accent-foreground"
            >
                <div class="flex items-center gap-2">
                    <span class="text-lg">{{ lang.flag }}</span>
                    <span class="text-foreground dark:text-foreground">{{ lang.name }}</span>
                </div>
                <Check
                    v-if="locale === lang.code"
                    class="h-4 w-4 text-primary dark:text-primary"
                />
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>