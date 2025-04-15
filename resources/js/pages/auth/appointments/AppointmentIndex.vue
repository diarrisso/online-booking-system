<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { Link, usePage,} from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { useToast } from 'primevue/usetoast';
import AppointmentStatusBadge from './AppointmentStatusBadge.vue';
import AppAppointmentLayout from '@/layouts/AppAppointmentLayout.vue';
const toast = useToast()
const page = usePage();

</script>

<template>

   <AppAppointmentLayout>
       <div class="container mx-auto px-4 py-8">
           <div class="flex justify-between items-center mb-6">
               <h1 class="text-2xl font-bold">Terminübersicht</h1>
               <Link
                   :href="route('appointments.create')"
                   class="px-4 py-2 bg-orange-500 text-white rounded-md hover:bg-orange-600 transition"
               >
                   Neuen Termin erstellen
               </Link>
           </div>

           <div class="bg-white rounded-lg shadow-md p-4 mb-6">
               <h2 class="text-lg font-semibold mb-4">Filter</h2>
               <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                   <div class="form-group">
                       <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                       <select class="w-full border-gray-300 rounded-md shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200">
                       </select>
                   </div>

                   <div class="form-group">
                       <label class="block text-sm font-medium text-gray-700 mb-1">Arzt</label>
                       <select class="w-full border-gray-300 rounded-md shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200">
                       </select>
                   </div>

                   <div class="form-group">
                       <label class="block text-sm font-medium text-gray-700 mb-1">Datum</label>
                       <input type="date" class="w-full border-gray-300 rounded-md shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200" />
                   </div>

                   <div class="form-group">
                       <label class="block text-sm font-medium text-gray-700 mb-1">Suche</label>
                       <input type="text" placeholder="Name, Referenz-Nr. oder E-Mail" class="w-full border-gray-300 rounded-md shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200" />
                   </div>
               </div>

               <div class="flex justify-end mt-4 space-x-2">
                   <button class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 bg-white hover:bg-gray-50">
                       Zurücksetzen
                   </button>
                   <button class="px-4 py-2 bg-orange-500 text-white rounded-md hover:bg-orange-600">
                       Filter anwenden
                   </button>
               </div>
           </div>

           <div class="bg-white rounded-lg shadow-md overflow-hidden">
               <div class="overflow-x-auto">
                   <table class="min-w-full divide-y divide-gray-200">
                       <thead class="bg-gray-50">
                       <tr>
                           <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                               Referenz-Nr.
                           </th>
                           <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                               Patient
                           </th>
                           <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                               Arzt
                           </th>
                           <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                               Datum
                           </th>
                           <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                               Uhrzeit
                           </th>
                           <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                               Terminart
                           </th>
                           <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                               Status
                           </th>
                           <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                               Aktionen
                           </th>
                       </tr>
                       </thead>

                   </table>
               </div>

               <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                   <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                       <div>
                           <p class="text-sm text-gray-700">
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
                           <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                               <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-gray-300 cursor-not-allowed text-sm font-medium">
                                   <span class="sr-only">Vorherige</span>
                                   &laquo;
                               </a>
                               <a href="#" class="z-10 bg-orange-50 border-orange-500 text-orange-600 relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                   1
                               </a>
                               <a href="#" class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                   2
                               </a>
                               <a href="#" class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                   3
                               </a>
                               <a href="#" class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                   4
                               </a>
                               <a href="#" class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                   5
                               </a>
                               <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-gray-500 hover:bg-gray-50 text-sm font-medium">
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
