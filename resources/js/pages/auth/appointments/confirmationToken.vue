<script setup lang="ts">
defineProps<{}>();
</script>

<template>
    <div class="flex min-h-screen flex-col justify-center bg-gray-100 py-12 dark:bg-gray-900 sm:px-6 lg:px-8">
        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white px-4 py-8 shadow dark:bg-gray-800 dark:shadow-gray-900 sm:rounded-lg sm:px-10">
                <div class="text-center">
                    <svg
                        class="mx-auto h-16 w-16 text-red-500 dark:text-red-400"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
                        />
                    </svg>

                    <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900 dark:text-white">Link is invalid</h2>

                    <p class="mt-2 text-center text-sm text-gray-600 dark:text-gray-300">
                        {{ message || 'The confirmation link of the meeting is invalid.' }}
                    </p>

                    <div class="mt-8">
                        <a
                            href="/appointments"
                            class="inline-flex w-full justify-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            Back to Aappointment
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
