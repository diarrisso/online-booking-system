<script setup lang="ts">
defineProps<{}>();
</script>

<template>
    <div class="flex min-h-screen flex-col justify-center bg-gray-100 py-12 dark:bg-gray-900 sm:px-6 lg:px-8">
        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white px-4 py-8 shadow dark:bg-gray-800 dark:shadow-gray-900 sm:rounded-lg sm:px-10">
                <div class="text-center">
                    <svg
                        class="mx-auto h-16 w-16 text-amber-500 dark:text-amber-400"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>

                    <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900 dark:text-white">Link is Expired</h2>

                    <p class="mt-2 text-center text-sm text-gray-600 dark:text-gray-300">
                        {{ message || 'The confirmation link of your appointment expired.' }}
                    </p>

                    <div class="mt-8">
                        <a
                            href="/appointments/new"
                            class="inline-flex w-full justify-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            Make a new appointment
                        </a>
                    </div>

                    <div class="mt-4">
                        <a
                            href="/contact"
                            class="inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                        >
                            Contact the support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
