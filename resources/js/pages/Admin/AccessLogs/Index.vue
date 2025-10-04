<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Shield } from 'lucide-vue-next';
</script>

<template>
    <Head title="Logs d'Accès" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Logs d'Accès</h1>
                <p class="text-muted-foreground">Historique des accès aux données sensibles</p>
            </div>
            <Card>
                <CardHeader>
                    <div class="flex items-center gap-2">
                        <Shield class="h-5 w-5 text-blue-500" />
                        <CardTitle>Logs d'Activité</CardTitle>
                    </div>
                </CardHeader>
                <CardContent>
                    <p class="text-muted-foreground">Fonctionnalité en cours de développement...</p>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
