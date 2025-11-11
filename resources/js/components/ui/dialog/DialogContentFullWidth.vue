<script setup lang="ts">
import { cn } from '@/lib/utils';
import { X } from 'lucide-vue-next';
import {
    DialogClose,
    DialogContent,
    DialogOverlay,
    DialogPortal,
    useForwardPropsEmits,
    type DialogContentEmits,
    type DialogContentProps,
} from 'reka-ui';
import { computed, type HTMLAttributes } from 'vue';

const props = defineProps<DialogContentProps & { class?: HTMLAttributes['class'] }>();
const emits = defineEmits<DialogContentEmits>();

const delegatedProps = computed(() => {
    const { class: _, ...delegated } = props;

    return delegated;
});

const forwarded = useForwardPropsEmits(delegatedProps, emits);
</script>

<template>
    <DialogPortal>
        <DialogOverlay
            class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0"
        />
        <DialogContent
            v-bind="forwarded"
            :class="
                cn(
                    'fixed inset-0 z-[100] flex items-center justify-center p-3 sm:p-4 md:p-6 transform-none',
                    props.class,
                )
            "
        >
            <div
                class="relative grid w-full max-w-[calc(100vw-1.5rem)] sm:max-w-[calc(100vw-2rem)] md:max-w-[calc(100vw-3rem)] lg:max-w-[calc(100vw-4rem)] max-h-[calc(100vh-1.5rem)] gap-3 sm:gap-4 border bg-white p-4 sm:p-6 shadow-xl duration-200 overflow-y-auto transform-none data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0 data-[state=closed]:zoom-out-95 data-[state=open]:zoom-in-95 rounded-lg dark:bg-gray-900 dark:border-gray-800"
            >
                <slot />

                <DialogClose
                    class="absolute right-3 top-3 sm:right-4 sm:top-4 rounded-md p-1.5 opacity-70 transition-colors hover:opacity-100 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 disabled:pointer-events-none touch-manipulation"
                    aria-label="Close dialog"
                >
                    <X class="h-4 w-4 sm:h-4 sm:w-4" />
                    <span class="sr-only">Close</span>
                </DialogClose>
            </div>
        </DialogContent>
    </DialogPortal>
</template>
