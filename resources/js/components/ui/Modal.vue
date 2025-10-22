<script setup lang="ts">
import { defineProps, defineEmits, onMounted, onBeforeUnmount, watch } from 'vue';

const props = defineProps<{ modelValue: boolean }>();
const emit = defineEmits<{
    (e: 'update:modelValue', value: boolean): void;
    (e: 'close'): void;
}>();

const close = (): void => {
    emit('update:modelValue', false);
    emit('close');
};

const onKeydown = (e: KeyboardEvent): void => {
    if (e.key === 'Escape') {
        close();
    }
};

watch(
    () => props.modelValue,
    (val: boolean) => {
        document.body.classList.toggle('overflow-hidden', val);
    }
);

onMounted((): void => {
    if (props.modelValue) {
        document.body.classList.add('overflow-hidden');
    }
    window.addEventListener('keydown', onKeydown);
});

onBeforeUnmount((): void => {
    document.body.classList.remove('overflow-hidden');
    window.removeEventListener('keydown', onKeydown);
});
</script>

<template>
    <Teleport to="body">
        <transition name="fade">
            <div v-if="modelValue" class="fixed inset-0 z-[999] flex items-center justify-center p-4 sm:p-6">
                <!-- Overlay -->
                <div class="absolute inset-0 bg-black/50" @click="close"></div>

                <!-- Modal Content -->
                <div
                    class="relative z-10 w-full max-w-lg max-h-[90vh] overflow-y-auto bg-white dark:bg-gray-900 rounded-lg shadow-xl"
                    role="dialog"
                    aria-modal="true"
                >
                    <!-- Header Slot -->
                    <header class="sticky top-0 bg-white dark:bg-gray-900 z-10 p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700">
                        <slot name="header">
                            <h2 class="text-lg sm:text-xl font-semibold">Titre du Modal</h2>
                        </slot>
                    </header>

                    <!-- Body Slot -->
                    <main class="p-4 sm:p-6">
                        <slot name="body">
                            <p>Contenu du modal ici.</p>
                        </slot>
                    </main>

                    <!-- Footer Slot -->
                    <footer class="sticky bottom-0 bg-white dark:bg-gray-900 z-10 p-4 sm:p-6 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2">
                            <slot name="footer">
                                <button
                                    class="w-full sm:w-auto px-4 py-2 bg-gray-100 dark:bg-gray-800 dark:text-gray-100 rounded hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors"
                                    @click="close"
                                >
                                    Annuler
                                </button>
                                <button class="w-full sm:w-auto px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">
                                    Confirmer
                                </button>
                            </slot>
                        </div>
                    </footer>
                </div>
            </div>
        </transition>
    </Teleport>
</template>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity .2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
