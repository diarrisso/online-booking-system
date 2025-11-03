<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Baby, Calendar, User, Users } from 'lucide-vue-next';

interface Delivery {
    id: number;
    patient: { user: { name: string } };
    delivery_room: { room_name: string; room_number: string };
    doctor: { user: { name: string } };
    delivery_datetime: string | null;
    delivery_type: string;
    pregnancy_type: string;
    outcome: string | null;
}

interface Props {
    deliveries: { data: Delivery[] };
    rooms: Array<any>;
    patients: Array<any>;
    doctors: Array<any>;
}

defineProps<Props>();

const formatDateTime = (datetime: string | null) => {
    if (!datetime) return 'En cours';
    return new Date(datetime).toLocaleString('fr-FR');
};

const getTypeColor = (type: string) => {
    const colors: Record<string, string> = {
        natural: 'bg-green-100 text-green-800',
        cesarean: 'bg-blue-100 text-blue-800',
        emergency_cesarean: 'bg-red-100 text-red-800',
        assisted: 'bg-yellow-100 text-yellow-800',
    };
    return colors[type] || 'bg-gray-100';
};
</script>

<template>
    <Head title="Accouchements" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <div>
                <h1 class="text-3xl font-bold">Registre des Accouchements</h1>
                <p class="text-muted-foreground">Liste de tous les accouchements</p>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Accouchements</CardTitle>
                    <CardDescription>Historique complet</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div v-for="delivery in deliveries.data" :key="delivery.id" class="rounded-lg border p-4">
                            <div class="flex items-start justify-between">
                                <div class="space-y-2 flex-1">
                                    <div class="flex items-center gap-2">
                                        <User class="h-4 w-4" />
                                        <span class="font-medium">{{ delivery.patient.user.name }}</span>
                                        <Badge :class="getTypeColor(delivery.delivery_type)">{{ delivery.delivery_type }}</Badge>
                                    </div>
                                    <div class="flex items-center gap-4 text-sm text-muted-foreground">
                                        <span class="flex items-center gap-1">
                                            <Users class="h-3 w-3" />
                                            Dr. {{ delivery.doctor.user.name }}
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <Baby class="h-3 w-3" />
                                            {{ delivery.pregnancy_type }}
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <Calendar class="h-3 w-3" />
                                            {{ formatDateTime(delivery.delivery_datetime) }}
                                        </span>
                                    </div>
                                    <div class="text-sm">
                                        <span class="font-medium">Salle:</span>
                                        {{ delivery.delivery_room.room_name }} ({{ delivery.delivery_room.room_number }})
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-if="deliveries.data.length === 0" class="text-center text-muted-foreground py-8">
                            Aucun accouchement enregistré
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
