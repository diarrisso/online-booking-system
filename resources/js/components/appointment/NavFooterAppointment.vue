<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

defineProps<{
    items: { name: string; href: string }[];
}>();
</script>

<template>
    <footer class="container mx-auto px-4 py-4 mt-3">
        <ul class="flex flex-wrap justify-center gap-4 text-sm text-gray-500 sm:justify-start">
            <li
                v-for="item in items"
                :key="item.name"
                class="inline-block mx-1 first:after:content-['•'] first:after:ml-2 first:after:text-gray  first:after:text-gray:text-xl"
            >
                <Link :href="item.href">{{ item.name }}</Link>
            </li>
        </ul>
    </footer>
</template>
