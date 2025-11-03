<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { Calendar, CheckCircle2, Clock, DoorOpen, Syringe } from 'lucide-vue-next';

interface Room {
    id: number;
    room_number: string;
    room_name: string;
    room_type: string;
    status: string;
    has_anesthesia_machine: boolean;
    has_monitoring_system: boolean;
    has_imaging_equipment: boolean;
    surgeries_today: number;
    department?: { name: string };
}

interface Stats {
    total_rooms: number;
    available_rooms: number;
    surgeries_today: number;
    surgeries_this_week: number;
}

interface Props {
    rooms: Room[];
    stats: Stats;
}

defineProps<Props>();

const getStatusColor = (status: string) => {
    const colors: Record<string, string> = {
        available: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        occupied: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
        cleaning: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
        maintenance: 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200',
        out_of_service: 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
    };
    return colors[status] || 'bg-gray-100 text-gray-800';
};

const goToSchedule = () => {
    router.visit(route('admin.operating-rooms.schedule'));
};
</script>

<template>
    <Head title="Salles d'Opération" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Bloc Opératoire</h1>
                    <p class="text-muted-foreground">Gestion des salles d'opération</p>
                </div>
                <Button @click="goToSchedule">
                    <Calendar class="mr-2 h-4 w-4" />
                    Voir le Planning
                </Button>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Salles</CardTitle>
                        <DoorOpen class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_rooms }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Salles Disponibles</CardTitle>
                        <CheckCircle2 class="h-4 w-4 text-green-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.available_rooms }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Interventions Aujourd'hui</CardTitle>
                        <Syringe class="h-4 w-4 text-blue-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.surgeries_today }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Cette Semaine</CardTitle>
                        <Clock class="h-4 w-4 text-orange-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.surgeries_this_week }}</div>
                    </CardContent>
                </Card>
            </div>

            <!-- Rooms List -->
            <Card>
                <CardHeader>
                    <CardTitle>Salles d'Opération</CardTitle>
                    <CardDescription>Liste de toutes les salles du bloc opératoire</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                        <Card v-for="room in rooms" :key="room.id" class="border-2">
                            <CardHeader>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <CardTitle class="text-lg">{{ room.room_name }}</CardTitle>
                                        <CardDescription>Salle {{ room.room_number }}</CardDescription>
                                    </div>
                                    <Badge :class="getStatusColor(room.status)">
                                        {{ room.status }}
                                    </Badge>
                                </div>
                            </CardHeader>
                            <CardContent class="space-y-2">
                                <div class="text-sm">
                                    <span class="font-medium">Type:</span>
                                    <span class="ml-2 text-muted-foreground">{{ room.room_type }}</span>
                                </div>

                                <div v-if="room.department" class="text-sm">
                                    <span class="font-medium">Département:</span>
                                    <span class="ml-2 text-muted-foreground">{{ room.department.name }}</span>
                                </div>

                                <div class="flex flex-wrap gap-2 pt-2">
                                    <Badge v-if="room.has_anesthesia_machine" variant="outline" class="text-xs">Anesthésie</Badge>
                                    <Badge v-if="room.has_monitoring_system" variant="outline" class="text-xs">Monitoring</Badge>
                                    <Badge v-if="room.has_imaging_equipment" variant="outline" class="text-xs">Imagerie</Badge>
                                </div>

                                <div class="pt-2 text-sm">
                                    <span class="font-medium">Interventions aujourd'hui:</span>
                                    <span class="ml-2 text-lg font-bold text-blue-600">{{ room.surgeries_today }}</span>
                                </div>
                            </CardContent>
                        </Card>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
