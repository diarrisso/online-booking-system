<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { FileCheck } from 'lucide-vue-next';
</script>

<template>
    <Head title="Consentements Patients" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Consentements Patients</h1>
                <p class="text-muted-foreground">Gestion des consentements RGPD</p>
            </div>
            <Card>
                <CardHeader>
                    <div class="flex items-center gap-2">
                        <FileCheck class="h-5 w-5 text-green-500" />
                        <CardTitle>Consentements</CardTitle>
                    </div>
                </CardHeader>
                <CardContent>
                    <p class="text-muted-foreground">Fonctionnalité en cours de développement...</p>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
