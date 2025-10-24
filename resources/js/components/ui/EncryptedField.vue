<script setup lang="ts">
import { ref, computed } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Tooltip, TooltipContent, TooltipProvider, TooltipTrigger } from '@/components/ui/tooltip';
import { Lock, Eye, EyeOff, Copy, Check } from 'lucide-vue-next';
import { cn } from '@/lib/utils';

interface Props {
    value?: string | null;
    label?: string;
    maxLength?: number;
    showCopyButton?: boolean;
    variant?: 'inline' | 'card';
}

const props = withDefaults(defineProps<Props>(), {
    maxLength: 80,
    showCopyButton: false,
    variant: 'inline',
});

const isExpanded = ref(false);
const isCopied = ref(false);

// Detect if value looks like encrypted data (base64 JSON)
const isEncrypted = computed(() => {
    if (!props.value) return false;

    // Check if it's a long base64-like string (typical of Laravel encrypted data)
    const base64Regex = /^[A-Za-z0-9+/]+=*$/;
    const isBase64 = base64Regex.test(props.value);
    const isLong = props.value.length > 100;

    // Also check for JSON structure with 'iv', 'value', 'mac' (Laravel encryption format)
    try {
        const decoded = atob(props.value);
        const parsed = JSON.parse(decoded);
        return parsed.iv && parsed.value && parsed.mac;
    } catch {
        return isBase64 && isLong;
    }
});

const displayValue = computed(() => {
    if (!props.value) return '';

    if (isEncrypted.value) {
        if (isExpanded.value) {
            return props.value;
        }
        return props.value.substring(0, props.maxLength) + '...';
    }

    return props.value;
});

const characterCount = computed(() => {
    return props.value?.length || 0;
});

const toggleExpanded = () => {
    isExpanded.value = !isExpanded.value;
};

const copyToClipboard = async () => {
    if (!props.value) return;

    try {
        await navigator.clipboard.writeText(props.value);
        isCopied.value = true;
        setTimeout(() => {
            isCopied.value = false;
        }, 2000);
    } catch (err) {
        console.error('Failed to copy:', err);
    }
};
</script>

<template>
    <div :class="cn(
        'encrypted-field',
        variant === 'card' && 'rounded-lg border bg-muted/30 p-3'
    )">
        <!-- Label -->
        <div v-if="label" class="mb-2 flex items-center gap-2">
            <p class="text-sm font-medium text-muted-foreground">{{ label }}</p>
            <Badge v-if="isEncrypted" variant="outline" class="gap-1 text-xs">
                <Lock class="h-3 w-3" />
                Encrypted
            </Badge>
        </div>

        <!-- Empty State -->
        <div v-if="!value" class="text-sm text-muted-foreground italic">
            No data available
        </div>

        <!-- Encrypted Data Display -->
        <div v-else-if="isEncrypted" class="space-y-2">
            <!-- Encrypted Value with Scroll Container -->
            <div class="relative">
                <div
                    :class="cn(
                        'rounded-md border bg-background/50 px-3 py-2 font-mono text-xs',
                        'break-all overflow-hidden',
                        isExpanded ? 'max-h-64 overflow-y-auto' : 'max-h-16',
                        'transition-all duration-200'
                    )"
                >
                    <code class="text-muted-foreground">{{ displayValue }}</code>
                </div>

                <!-- Gradient Overlay when collapsed -->
                <div
                    v-if="!isExpanded && characterCount > maxLength"
                    class="pointer-events-none absolute bottom-0 left-0 right-0 h-8 bg-gradient-to-t from-background/90 to-transparent"
                />
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2">
                <!-- Toggle Expand/Collapse -->
                <Button
                    v-if="characterCount > maxLength"
                    @click="toggleExpanded"
                    variant="ghost"
                    size="sm"
                    class="h-7 gap-1 text-xs"
                >
                    <component :is="isExpanded ? EyeOff : Eye" class="h-3 w-3" />
                    {{ isExpanded ? 'Hide' : 'Show Full Data' }}
                </Button>

                <!-- Character Count Badge -->
                <TooltipProvider>
                    <Tooltip>
                        <TooltipTrigger as-child>
                            <Badge variant="secondary" class="text-xs">
                                {{ characterCount }} chars
                            </Badge>
                        </TooltipTrigger>
                        <TooltipContent>
                            <p>Encrypted data length: {{ characterCount }} characters</p>
                        </TooltipContent>
                    </Tooltip>
                </TooltipProvider>

                <!-- Copy Button -->
                <Button
                    v-if="showCopyButton"
                    @click="copyToClipboard"
                    variant="ghost"
                    size="sm"
                    class="h-7 gap-1 text-xs"
                >
                    <component :is="isCopied ? Check : Copy" class="h-3 w-3" />
                    {{ isCopied ? 'Copied' : 'Copy' }}
                </Button>
            </div>

            <!-- Security Notice -->
            <div class="flex items-start gap-2 rounded-md bg-amber-50 dark:bg-amber-950/20 border border-amber-200 dark:border-amber-900 px-3 py-2">
                <Lock class="h-4 w-4 text-amber-600 dark:text-amber-500 flex-shrink-0 mt-0.5" />
                <p class="text-xs text-amber-800 dark:text-amber-300">
                    This data is encrypted for security. If you see this message, decryption may have failed.
                    Contact your system administrator if you need access to this information.
                </p>
            </div>
        </div>

        <!-- Normal Data Display -->
        <div v-else>
            <p class="whitespace-pre-wrap break-words text-sm">{{ value }}</p>
        </div>
    </div>
</template>

<style scoped>
.encrypted-field code {
    word-break: break-all;
    overflow-wrap: anywhere;
}

/* Custom scrollbar for encrypted data container */
.encrypted-field ::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}

.encrypted-field ::-webkit-scrollbar-track {
    @apply bg-muted rounded;
}

.encrypted-field ::-webkit-scrollbar-thumb {
    @apply bg-muted-foreground/30 rounded;
}

.encrypted-field ::-webkit-scrollbar-thumb:hover {
    @apply bg-muted-foreground/50;
}
</style>
