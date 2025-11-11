<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Head, useForm } from '@inertiajs/vue3';
import { Building2, Lock, Mail } from 'lucide-vue-next';

defineProps<{
    status?: string;
}>();

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('partner.login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-primary/5 via-background to-secondary/5 p-4">
        <Head title="Connexion Partenaire" />

        <Card class="w-full max-w-md">
            <CardHeader class="space-y-4 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-primary/10">
                    <Building2 class="h-8 w-8 text-primary" />
                </div>
                <div>
                    <CardTitle class="text-2xl">Portail Partenaire</CardTitle>
                    <CardDescription class="mt-2"> Connectez-vous pour accéder au portail des laboratoires et centres d'imagerie </CardDescription>
                </div>
            </CardHeader>

            <CardContent>
                <!-- Success Message -->
                <div v-if="status" class="mb-4 rounded-lg bg-green-50 p-3 text-sm text-green-800 dark:bg-green-900/20 dark:text-green-400">
                    {{ status }}
                </div>

                <!-- Login Form -->
                <form @submit.prevent="submit" class="space-y-4">
                    <!-- Email Field -->
                    <div class="space-y-2">
                        <Label for="email">Email de Connexion</Label>
                        <div class="relative">
                            <Mail class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                            <Input
                                id="email"
                                v-model="form.email"
                                type="email"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="partenaire@laboratoire.fr"
                                class="pl-10"
                                :class="{ 'border-destructive': form.errors.email }"
                            />
                        </div>
                        <p v-if="form.errors.email" class="text-sm text-destructive">{{ form.errors.email }}</p>
                    </div>

                    <!-- Password Field -->
                    <div class="space-y-2">
                        <Label for="password">Mot de Passe</Label>
                        <div class="relative">
                            <Lock class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                            <Input
                                id="password"
                                v-model="form.password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••"
                                class="pl-10"
                                :class="{ 'border-destructive': form.errors.password }"
                            />
                        </div>
                        <p v-if="form.errors.password" class="text-sm text-destructive">{{ form.errors.password }}</p>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center gap-2">
                        <input
                            id="remember"
                            v-model="form.remember"
                            type="checkbox"
                            class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary"
                        />
                        <Label for="remember" class="cursor-pointer text-sm font-normal">Se souvenir de moi</Label>
                    </div>

                    <!-- Submit Button -->
                    <Button type="submit" class="w-full" size="lg" :disabled="form.processing">
                        <span v-if="form.processing">Connexion...</span>
                        <span v-else>Se Connecter</span>
                    </Button>
                </form>

                <!-- Help Text -->
                <div class="mt-6 space-y-3 rounded-lg bg-muted/50 p-4 text-sm">
                    <p class="font-medium">Besoin d'aide ?</p>
                    <p class="text-muted-foreground">
                        Si vous avez oublié vos identifiants ou rencontrez des problèmes de connexion, veuillez contacter l'administration du cabinet
                        médical.
                    </p>
                </div>

                <!-- GDPR Notice -->
                <div
                    class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-3 text-xs text-amber-800 dark:border-amber-900 dark:bg-amber-950 dark:text-amber-400"
                >
                    <p class="font-medium">🔒 Protection des Données RGPD</p>
                    <p class="mt-1">
                        En tant que partenaire externe, vous ne verrez <strong>que les identifiants des patients (ID)</strong>, jamais leurs noms ni
                        informations personnelles.
                    </p>
                </div>
            </CardContent>
        </Card>
    </div>
</template>
