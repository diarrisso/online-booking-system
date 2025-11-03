<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'

const form = useForm({
  email: '',
  password: '',
})

const submit = () => {
  form.post('/partners/login', {
    onError: () => {
      form.reset('password')
    },
  })
}
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-gray-900 dark:to-gray-800 p-4">
    <Card class="w-full max-w-md">
      <CardHeader class="space-y-1">
        <div class="flex items-center justify-center mb-4">
          <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              class="h-10 w-10 text-white"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
              />
            </svg>
          </div>
        </div>
        <CardTitle class="text-2xl text-center">Portail Partenaire</CardTitle>
        <CardDescription class="text-center">
          Connexion pour les partenaires externes (laboratoires, centres d'imagerie)
        </CardDescription>
      </CardHeader>

      <CardContent>
        <form @submit.prevent="submit" class="space-y-4">
          <div class="space-y-2">
            <Label for="email">Email</Label>
            <Input
              id="email"
              v-model="form.email"
              type="email"
              placeholder="votre.email@laboratoire.com"
              required
              :disabled="form.processing"
            />
            <p v-if="form.errors.email" class="text-sm text-red-600 dark:text-red-400">
              {{ form.errors.email }}
            </p>
          </div>

          <div class="space-y-2">
            <Label for="password">Mot de passe</Label>
            <Input
              id="password"
              v-model="form.password"
              type="password"
              placeholder="••••••••"
              required
              :disabled="form.processing"
            />
            <p v-if="form.errors.password" class="text-sm text-red-600 dark:text-red-400">
              {{ form.errors.password }}
            </p>
          </div>

          <Button
            type="submit"
            class="w-full"
            :disabled="form.processing"
          >
            <span v-if="form.processing">Connexion...</span>
            <span v-else>Se connecter</span>
          </Button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
          <p>
            Pour obtenir un accès partenaire, contactez l'administration du cabinet médical.
          </p>
        </div>

        <div class="mt-4 p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
          <p class="text-xs text-blue-800 dark:text-blue-200 text-center">
            <strong>Sécurité RGPD:</strong> Toutes les données patients sont chiffrées.
            Seuls les identifiants patients sont visibles.
          </p>
        </div>
      </CardContent>
    </Card>
  </div>
</template>
