<script setup lang="ts">
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Head } from '@inertiajs/vue3';
import { CheckCircle2 } from 'lucide-vue-next';

interface Props {
    form: {
        id: number;
        first_name: string;
        last_name: string;
        created_at: string;
    };
}

defineProps<Props>();
</script>

<template>
    <div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 p-4 dark:from-gray-900 dark:to-gray-800">
        <Head title="Formulaire Soumis - Merci" />

        <Card class="w-full max-w-2xl shadow-2xl">
            <CardHeader class="pb-2 text-center">
                <div class="mb-4 flex justify-center">
                    <div class="rounded-full bg-green-100 p-4 dark:bg-green-900">
                        <CheckCircle2 class="h-16 w-16 text-green-600 dark:text-green-400" />
                    </div>
                </div>
                <CardTitle class="text-3xl font-bold text-green-700 dark:text-green-400"> Merci {{ form.first_name }} ! </CardTitle>
                <CardDescription class="mt-2 text-lg"> Votre formulaire d'admission a été envoyé avec succès </CardDescription>
            </CardHeader>

            <CardContent class="space-y-6 pt-6">
                <!-- Success Message -->
                <div class="rounded-lg border border-green-200 bg-green-50 p-6 dark:border-green-800 dark:bg-green-900/20">
                    <h3 class="mb-2 font-semibold text-green-900 dark:text-green-100">Que se passe-t-il maintenant ?</h3>
                    <ul class="space-y-2 text-green-800 dark:text-green-200">
                        <li class="flex items-start">
                            <span class="mr-2">✓</span>
                            <span>Notre secrétaire a reçu votre formulaire</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2">✓</span>
                            <span>Vos informations médicales sont en cours de révision</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2">✓</span>
                            <span>Nous vous contacterons sous 24-48 heures pour confirmer votre rendez-vous</span>
                        </li>
                    </ul>
                </div>

                <!-- Form Details -->
                <div class="rounded-lg bg-gray-50 p-6 dark:bg-gray-800">
                    <h3 class="mb-3 font-semibold text-gray-900 dark:text-gray-100">Détails de votre soumission</h3>
                    <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                        <div class="flex justify-between">
                            <span>Numéro de référence :</span>
                            <span class="font-mono font-semibold text-gray-900 dark:text-gray-100"> #{{ form.id.toString().padStart(6, '0') }} </span>
                        </div>
                        <div class="flex justify-between">
                            <span>Nom complet :</span>
                            <span class="font-semibold text-gray-900 dark:text-gray-100"> {{ form.first_name }} {{ form.last_name }} </span>
                        </div>
                        <div class="flex justify-between">
                            <span>Date de soumission :</span>
                            <span class="font-semibold text-gray-900 dark:text-gray-100">
                                {{
                                    new Date(form.created_at).toLocaleDateString('fr-FR', {
                                        day: '2-digit',
                                        month: 'long',
                                        year: 'numeric',
                                        hour: '2-digit',
                                        minute: '2-digit',
                                    })
                                }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="border-t border-gray-200 pt-6 dark:border-gray-700">
                    <h3 class="mb-3 font-semibold text-gray-900 dark:text-gray-100">Besoin d'aide ?</h3>
                    <p class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                        Si vous avez des questions ou souhaitez modifier vos informations, contactez-nous :
                    </p>
                    <div class="flex flex-col gap-4 sm:flex-row">
                        <a
                            href="tel:+41123456789"
                            class="flex items-center justify-center gap-2 rounded-lg border border-gray-300 px-4 py-2 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:hover:bg-gray-700"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                                />
                            </svg>
                            <span class="font-medium">Appeler</span>
                        </a>
                        <a
                            href="mailto:contact@cabinet.ch"
                            class="flex items-center justify-center gap-2 rounded-lg border border-gray-300 px-4 py-2 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:hover:bg-gray-700"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                />
                            </svg>
                            <span class="font-medium">Email</span>
                        </a>
                    </div>
                </div>

                <!-- Info Notice -->
                <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-900/20">
                    <p class="text-sm text-blue-900 dark:text-blue-100">
                        <strong>Note :</strong> Conservez ce numéro de référence pour toute correspondance future.
                    </p>
                </div>
            </CardContent>
        </Card>
    </div>
</template>
