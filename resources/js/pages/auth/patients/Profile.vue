<script lang="ts" setup>

import { usePatientForm} from '@/composables/usePatientForm';
import { useForm } from '@inertiajs/inertia-vue3';



const {
    form,
    loading,
    successMessage,
    errorMessage,
    saveProfile,
    resetForm,
    clearMessages} = usePatientForm();


// Méthode du composant qui utilise le composable
async function handleSubmit() {
    const success = await saveProfile();


    // Rediriger ou faire autre chose après sauvegarde réussie
    if (success) console.log('Formulaire soumis avec succès');
    // router.push('/appointment');

}
</script>
<template>
    <div class="min-h-screen bg-gray-100">
        <div class="mb-10 bg-white shadow">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 justify-between">
                    <div class="flex items-center">
                        <h1 class="text-2xl font-bold text-gray-900">Formulaire Patient</h1>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="successMessage" class="container relative mx-auto mb-4 rounded border border-green-400 bg-green-100 px-4 py-3 text-green-700">
            {{ successMessage }}
            <button @click="clearMessages" class="absolute right-0 top-0 p-3">
                <span class="text-green-500">&times;</span>
            </button>
        </div>

        <div v-if="errorMessage" class="container relative mx-auto mb-4 rounded border border-red-400 bg-red-100 px-4 py-3 text-red-700">
            {{ errorMessage }}
            <button @click="clearMessages" class="absolute right-0 top-0 p-3">
                <span class="text-red-500">&times;</span>
            </button>
        </div>

        <div v-if="loading" class="flex items-center justify-center py-12">
            <div class="h-12 w-12 animate-spin rounded-full border-b-2 border-blue-500"></div>
        </div>

        <div v-else class="container mx-auto px-4">
            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h2 class="text-lg font-medium leading-6 text-gray-900">Informations patient</h2>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                        Veuillez compléter toutes les informations obligatoires (*) avant de réserver un rendez-vous.
                    </p>
                </div>

                <form @submit.prevent="handleSubmit">
                    <div class="border-t border-gray-200 px-4 py-5 sm:p-6">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700">Nom* :</label>
                                <input
                                    id="last_name"
                                    type="text"
                                    v-model="form.last_name"
                                    class="mt-1 block w-full rounded-md border border-gray-300 p-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                    placeholder="Votre nom de famille"
                                    required
                                />
                            </div>

                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700">Prénom* :</label>
                                <input
                                    id="first_name"
                                    type="text"
                                    v-model="form.first_name"
                                    class="mt-1 block w-full rounded-md border border-gray-300 p-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                    placeholder="Votre prénom"
                                    required
                                />
                            </div>

                            <div>
                                <label for="date_of_birth" class="block text-sm font-medium text-gray-700">Date de naissance* :</label>
                                <input
                                    id="date_of_birth"
                                    type="date"
                                    v-model="form.date_of_birth"
                                    class="mt-1 block w-full rounded-md border border-gray-300 p-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                    required
                                />
                            </div>

                            <div>
                                <label for="gender" class="block text-sm font-medium text-gray-700">Genre* :</label>
                                <select
                                    id="gender"
                                    v-model="form.gender"
                                    class="mt-1 block w-full rounded-md border border-gray-300 p-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                    required
                                >
                                    <option value="">Sélectionnez</option>
                                    <option value="Male">Homme</option>
                                    <option value="Female">Femme</option>
                                    <option value="Other">Autre</option>
                                </select>
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email* :</label>
                                <input
                                    id="email"
                                    type="email"
                                    v-model="form.email"
                                    class="mt-1 block w-full rounded-md border border-gray-300 p-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                    placeholder="votre.email@exemple.com"
                                    required
                                />
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">Téléphone* :</label>
                                <input
                                    id="phone"
                                    type="tel"
                                    v-model="form.phone"
                                    class="mt-1 block w-full rounded-md border border-gray-300 p-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                    placeholder="Votre numéro de téléphone"
                                    required
                                />
                            </div>

                            <!-- Autres champs... -->
                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-700">Adresse :</label>
                                <input
                                    id="address"
                                    type="text"
                                    v-model="form.address"
                                    class="mt-1 block w-full rounded-md border border-gray-300 p-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                    placeholder="Votre adresse"
                                />
                            </div>

                            <!-- Autres champs omis pour la brièveté -->

                        </div>

                        <div class="mt-8 flex justify-end gap-4">
                            <button
                                type="button"
                                @click="resetForm"
                                class="rounded-md bg-gray-200 px-6 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
                            >
                                Réinitialiser
                            </button>
                            <button
                                type="submit"
                                class="rounded-md bg-blue-600 px-6 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                            >
                                Enregistrer et continuer
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
