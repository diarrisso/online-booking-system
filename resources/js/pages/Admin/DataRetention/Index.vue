<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { FileText } from 'lucide-vue-next';
</script>

<template>
    <Head title="Conservation des Données" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Politiques de Conservation</h1>
                <p class="text-muted-foreground">Gestion de la rétention des données RGPD</p>
            </div>
            <Card>
                <CardHeader>
                    <div class="flex items-center gap-2">
                        <FileText class="h-5 w-5 text-purple-500" />
                        <CardTitle>Politiques de Conservation</CardTitle>
                    </div>
                </CardHeader>
                <CardContent>
                    <p class="text-muted-foreground">Fonctionnalité en cours de développement...</p>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
