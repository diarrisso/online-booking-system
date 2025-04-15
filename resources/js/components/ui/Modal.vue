<script setup lang="ts">
import { defineEmits } from 'vue';

const emit = defineEmits(['close']);
</script>

<template>
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <!-- Overlay -->
        <div
            class="absolute inset-0"
            @click="emit('close')"
        ></div>

        <!-- Modal Content -->
        <div class="relative z-10 w-full max-w-lg bg-white rounded-lg shadow-lg p-6">
            <!-- Header Slot -->
            <header class="mb-4">
                <slot name="header">
                    <h2 class="text-xl font-semibold">Titre du Modal</h2>
                </slot>
            </header>

            <!-- Body Slot -->
            <main>
                <slot name="body">
                    <p>Contenu du modal ici.</p>
                </slot>
            </main>

            <!-- Footer Slot -->
            <footer class="mt-4 flex justify-end">
                <slot name="footer">
                    <button
                        class="px-4 py-2 bg-gray-300 rounded mr-2"
                        @click="emit('close')"
                    >
                        Annuler
                    </button>
                    <button class="px-4 py-2 bg-blue-500 text-white rounded">
                        Confirmer
                    </button>
                </slot>
            </footer>
        </div>
    </div>
</template>

<style scoped>
/* Ajoutez des styles personnalisés si nécessaire */
</style>
