<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ArrowLeft, Baby, Calendar, User, Users } from 'lucide-vue-next';

interface Props {
    delivery: {
        id: number;
        patient: { user: { name: string } };
        delivery_room: { room_name: string; room_number: string };
        doctor: { user: { name: string } };
        pediatrician?: { user: { name: string } } | null;
        admission_datetime: string;
        delivery_datetime: string | null;
        delivery_type: string;
        pregnancy_type: string;
        gestational_weeks: number;
        had_epidural: boolean;
        complications: string | null;
        maternal_condition: string | null;
        outcome: string | null;
        newborn_data: any;
    };
}

defineProps<Props>();

const formatDateTime = (datetime: string | null) => {
    if (!datetime) return 'En cours';
    return new Date(datetime).toLocaleString('fr-FR');
};
</script>

<template>
    <Head title="Détails Accouchement" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <div class="flex items-center gap-4">
                <Button @click="router.visit(route('admin.delivery-rooms.deliveries'))" variant="outline" size="sm">
                    <ArrowLeft class="h-4 w-4 mr-2" />
                    Retour
                </Button>
                <div>
                    <h1 class="text-3xl font-bold">Détails de l'Accouchement</h1>
                    <p class="text-muted-foreground">Accouchement #{{ delivery.id }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>Informations Patient</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-2">
                        <div class="flex items-center gap-2">
                            <User class="h-4 w-4" />
                            <span class="font-medium">{{ delivery.patient.user.name }}</span>
                        </div>
                        <div class="text-sm">
                            <span class="font-medium">Salle:</span>
                            <span class="ml-2">{{ delivery.delivery_room.room_name }}</span>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Équipe Médicale</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-2">
                        <div class="flex items-center gap-2">
                            <Users class="h-4 w-4" />
                            <span class="font-medium">Dr. {{ delivery.doctor.user.name }}</span>
                        </div>
                        <div v-if="delivery.pediatrician" class="text-sm">
                            <span class="font-medium">Pédiatre:</span>
                            <span class="ml-2">Dr. {{ delivery.pediatrician.user.name }}</span>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Détails de l'Accouchement</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-2">
                        <div>
                            <span class="font-medium">Type:</span>
                            <Badge class="ml-2">{{ delivery.delivery_type }}</Badge>
                        </div>
                        <div>
                            <span class="font-medium">Grossesse:</span>
                            <Badge class="ml-2">{{ delivery.pregnancy_type }}</Badge>
                        </div>
                        <div class="text-sm">
                            <span class="font-medium">Semaines gestationnelles:</span>
                            <span class="ml-2">{{ delivery.gestational_weeks }}</span>
                        </div>
                        <div class="text-sm">
                            <span class="font-medium">Péridurale:</span>
                            <span class="ml-2">{{ delivery.had_epidural ? 'Oui' : 'Non' }}</span>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Dates</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-2">
                        <div class="flex items-center gap-2 text-sm">
                            <Calendar class="h-3 w-3" />
                            <span class="font-medium">Admission:</span>
                            <span>{{ formatDateTime(delivery.admission_datetime) }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            <Baby class="h-3 w-3" />
                            <span class="font-medium">Accouchement:</span>
                            <span>{{ formatDateTime(delivery.delivery_datetime) }}</span>
                        </div>
                    </CardContent>
                </Card>

                <Card v-if="delivery.complications" class="md:col-span-2">
                    <CardHeader>
                        <CardTitle>Complications</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <p>{{ delivery.complications }}</p>
                    </CardContent>
                </Card>

                <Card v-if="delivery.maternal_condition" class="md:col-span-2">
                    <CardHeader>
                        <CardTitle>État Maternel</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <p>{{ delivery.maternal_condition }}</p>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
