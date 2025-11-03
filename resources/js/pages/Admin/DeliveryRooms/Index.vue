<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { Baby, Calendar, CheckCircle2, DoorOpen } from 'lucide-vue-next';

interface Props {
    rooms: Array<{ id: number; room_number: string; room_name: string; status: string; deliveries_today: number }>;
    stats: { total_rooms: number; available_rooms: number; deliveries_today: number; deliveries_this_week: number };
}

defineProps<Props>();

const getStatusColor = (status: string) => {
    const colors: Record<string, string> = {
        available: 'bg-green-100 text-green-800',
        occupied: 'bg-red-100 text-red-800',
        cleaning: 'bg-yellow-100 text-yellow-800',
    };
    return colors[status] || 'bg-gray-100';
};
</script>

<template>
    <Head title="Maternité" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold">Maternité</h1>
                    <p class="text-muted-foreground">Gestion des salles d'accouchement</p>
                </div>
                <Button @click="router.visit(route('admin.delivery-rooms.deliveries'))">
                    <Calendar class="mr-2 h-4 w-4" />
                    Voir les Accouchements
                </Button>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between pb-2">
                        <CardTitle class="text-sm font-medium">Total Salles</CardTitle>
                        <DoorOpen class="h-4 w-4" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_rooms }}</div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between pb-2">
                        <CardTitle class="text-sm font-medium">Disponibles</CardTitle>
                        <CheckCircle2 class="h-4 w-4 text-green-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.available_rooms }}</div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between pb-2">
                        <CardTitle class="text-sm font-medium">Aujourd'hui</CardTitle>
                        <Baby class="h-4 w-4 text-blue-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.deliveries_today }}</div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between pb-2">
                        <CardTitle class="text-sm font-medium">Cette Semaine</CardTitle>
                        <Calendar class="h-4 w-4" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.deliveries_this_week }}</div>
                    </CardContent>
                </Card>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Salles d'Accouchement</CardTitle>
                    <CardDescription>Liste de toutes les salles de la maternité</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <Card v-for="room in rooms" :key="room.id">
                            <CardHeader>
                                <div class="flex justify-between">
                                    <div>
                                        <CardTitle class="text-lg">{{ room.room_name }}</CardTitle>
                                        <CardDescription>Salle {{ room.room_number }}</CardDescription>
                                    </div>
                                    <Badge :class="getStatusColor(room.status)">{{ room.status }}</Badge>
                                </div>
                            </CardHeader>
                            <CardContent>
                                <div class="text-sm">
                                    <span class="font-medium">Accouchements aujourd'hui:</span>
                                    <span class="ml-2 text-lg font-bold text-blue-600">{{ room.deliveries_today }}</span>
                                </div>
                            </CardContent>
                        </Card>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
