<script setup lang="ts">
import AppAppointmentLayout from '@/layouts/AppAppointmentLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { useToast } from 'primevue/usetoast';

const toast = useToast();
const page = usePage();
</script>

<template>
    <AppAppointmentLayout>
        <div class="container mx-auto px-4 py-8">
            <div class="mb-6 flex items-center justify-between">
                <h1 class="text-2xl font-bold">Terminübersicht</h1>
                <Link :href="route('appointments.create')" class="hover:bg-primary-600 rounded-md bg-primary px-4 py-2 text-white transition">
                    Neuen Termin erstellen
                </Link>
            </div>

            <div class="mb-6 rounded-lg bg-white p-4 shadow-md dark:bg-gray-800 dark:shadow-gray-900">
                s
                <h2 class="mb-4 text-lg font-semibold">Filter</h2>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                    <div class="form-group">
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                        <select
                            class="focus:border-primary-500 focus:ring-primary-200 w-full rounded-md border border-gray-300 bg-white text-gray-900 shadow-sm focus:ring dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                        ></select>
                    </div>

                    <div class="form-group">
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Arzt</label>
                        <select
                            class="focus:border-primary-500 focus:ring-primary-200 w-full rounded-md border border-gray-300 bg-white text-gray-900 shadow-sm focus:ring dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                        ></select>
                    </div>

                    <div class="form-group">
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Datum</label>
                        <input
                            type="date"
                            class="focus:border-primary-500 focus:ring-primary-200 w-full rounded-md border border-gray-300 bg-white text-gray-900 shadow-sm focus:ring dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                        />
                    </div>

                    <div class="form-group">
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Suche</label>
                        <input
                            type="text"
                            placeholder="Name, Referenz-Nr. oder E-Mail"
                            class="focus:border-primary-500 focus:ring-primary-200 w-full rounded-md border border-gray-300 bg-white text-gray-900 shadow-sm placeholder:text-gray-500 focus:ring dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                        />
                    </div>
                </div>

                <div class="mt-4 flex justify-end space-x-2">
                    <button
                        class="rounded-md border border-gray-300 bg-white px-4 py-2 text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                    >
                        Zurücksetzen
                    </button>
                    <button class="hover:bg-primary-600 rounded-md bg-primary px-4 py-2 text-white">Filter anwenden</button>
                </div>
            </div>

            <div class="overflow-hidden rounded-lg bg-white shadow-md dark:bg-gray-800 dark:shadow-gray-900">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-900 dark:text-gray-200">
                                    Referenz-Nr.
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-900 dark:text-gray-200">
                                    Patient
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-900 dark:text-gray-200">
                                    Arzt
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-900 dark:text-gray-200">
                                    Datum
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-900 dark:text-gray-200">
                                    Uhrzeit
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-900 dark:text-gray-200">
                                    Terminart
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-900 dark:text-gray-200">
                                    Status
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-900 dark:text-gray-200">
                                    Aktionen
                                </th>
                            </tr>
                        </thead>
                    </table>
                </div>

                <div
                    class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 dark:border-gray-700 dark:bg-gray-800 sm:px-6"
                >
                    <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-900 dark:text-gray-200">
                                Zeige
                                <span class="font-medium">1</span>
                                bis
                                <span class="font-medium">10</span>
                                von
                                <span class="font-medium">45</span>
                                Ergebnissen
                            </p>
                        </div>
                        <div>
                            <nav class="relative z-0 inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                                <a
                                    href="#"
                                    class="relative inline-flex cursor-not-allowed items-center rounded-l-md border border-gray-300 bg-white px-2 py-2 text-sm font-medium text-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-500"
                                >
                                    <span class="sr-only">Vorherige</span>
                                    &laquo;
                                </a>
                                <a
                                    href="#"
                                    class="bg-primary-50 border-primary-500 text-primary-600 relative z-10 inline-flex items-center border px-4 py-2 text-sm font-medium"
                                >
                                    1
                                </a>
                                <a
                                    href="#"
                                    class="relative inline-flex items-center border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                                >
                                    2
                                </a>
                                <a
                                    href="#"
                                    class="relative inline-flex items-center border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                                >
                                    3
                                </a>
                                <a
                                    href="#"
                                    class="relative inline-flex items-center border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                                >
                                    4
                                </a>
                                <a
                                    href="#"
                                    class="relative inline-flex items-center border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                                >
                                    5
                                </a>
                                <a
                                    href="#"
                                    class="relative inline-flex items-center rounded-r-md border border-gray-300 bg-white px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400 dark:hover:bg-gray-600"
                                >
                                    <span class="sr-only">Nächste</span>
                                    &raquo;
                                </a>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppAppointmentLayout>
</template>
