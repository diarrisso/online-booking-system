<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { useI18n } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Activity, ArrowLeft, Bed, CheckCircle, Clock, Eye, Settings, Wrench, XCircle } from 'lucide-vue-next';
import { ref } from 'vue';

const { t: $t } = useI18n();

interface Room {
    id: number;
    room_number: string;
    room_type: string;
    floor: number;
    capacity: number;
    occupied_beds: number;
    status: 'available' | 'occupied' | 'cleaning' | 'maintenance' | 'out_of_service';
    current_hospitalization: {
        id: number;
        patient: {
            user: {
                name: string;
            };
        };
        admission_datetime: string;
    } | null;
}

interface Props {
    roomsByDepartment: Record<string, Room[]>;
    stats: {
        total_rooms: number;
        available: number;
        occupied: number;
        cleaning: number;
        maintenance: number;
        occupancy_rate: number;
    };
}

const props = defineProps<Props>();

const selectedRoom = ref<Room | null>(null);
const showStatusModal = ref(false);

const statusForm = useForm({
    status: '' as 'available' | 'occupied' | 'cleaning' | 'maintenance' | 'out_of_service' | '',
});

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

const getStatusLabel = (status: string) => {
    const labels: Record<string, string> = {
        available: $t('ui.hospitalizations.room_status.available'),
        occupied: $t('ui.hospitalizations.room_status.occupied'),
        cleaning: $t('ui.hospitalizations.room_status.cleaning'),
        maintenance: $t('ui.hospitalizations.room_status.maintenance'),
        out_of_service: $t('ui.hospitalizations.room_status.out_of_service'),
    };
    return labels[status] || status;
};

const getStatusIcon = (status: string) => {
    const icons: Record<string, any> = {
        available: CheckCircle,
        occupied: Activity,
        cleaning: Clock,
        maintenance: Wrench,
        out_of_service: XCircle,
    };
    return icons[status] || Activity;
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const goBack = () => {
    router.visit(route('admin.hospitalizations.index'));
};

const viewHospitalization = (id: number) => {
    router.visit(route('admin.hospitalizations.show', id));
};

const openStatusModal = (room: Room) => {
    selectedRoom.value = room;
    statusForm.status = room.status;
    showStatusModal.value = true;
};

const updateRoomStatus = () => {
    if (!selectedRoom.value) return;

    statusForm.patch(route('admin.hospitalizations.rooms.update-status', selectedRoom.value.id), {
        onSuccess: () => {
            showStatusModal.value = false;
            selectedRoom.value = null;
            statusForm.reset();
        },
    });
};
</script>

<template>
    <Head :title="$t('ui.hospitalizations.rooms_dashboard')" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <Button @click="goBack" variant="ghost" size="sm">
                            <ArrowLeft class="h-4 w-4" />
                        </Button>
                        <h1 class="text-3xl font-bold tracking-tight">{{ $t('ui.hospitalizations.rooms_dashboard') }}</h1>
                    </div>
                    <p class="text-muted-foreground">{{ $t('ui.hospitalizations.room_availability_overview') }}</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid gap-4 md:grid-cols-5">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ $t('ui.hospitalizations.total_rooms') }}</CardTitle>
                        <Bed class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_rooms }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ $t('ui.hospitalizations.available_rooms') }}</CardTitle>
                        <CheckCircle class="h-4 w-4 text-green-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-green-600">{{ stats.available }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ $t('ui.hospitalizations.occupied_rooms') }}</CardTitle>
                        <Activity class="h-4 w-4 text-red-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-red-600">{{ stats.occupied }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ $t('ui.hospitalizations.cleaning_maintenance') }}</CardTitle>
                        <Wrench class="h-4 w-4 text-orange-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.cleaning + stats.maintenance }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">{{ $t('ui.hospitalizations.occupancy_rate') }}</CardTitle>
                        <Activity class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.occupancy_rate }}%</div>
                    </CardContent>
                </Card>
            </div>

            <!-- Rooms by Department -->
            <div class="space-y-6">
                <Card v-for="(rooms, departmentName) in roomsByDepartment" :key="departmentName">
                    <CardHeader>
                        <CardTitle>{{ departmentName }}</CardTitle>
                        <CardDescription>
                            {{ rooms.length }} {{ $t('ui.hospitalizations.rooms_count') }} -
                            {{ rooms.filter((r) => r.status === 'available').length }} {{ $t('ui.hospitalizations.available_count') }}
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                            <Card v-for="room in rooms" :key="room.id" class="overflow-hidden">
                                <CardHeader class="pb-3">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <component :is="getStatusIcon(room.status)" class="h-5 w-5" />
                                            <span class="font-mono text-xl font-bold">{{ room.room_number }}</span>
                                        </div>
                                        <Badge :class="getStatusColor(room.status)">
                                            {{ getStatusLabel(room.status) }}
                                        </Badge>
                                    </div>
                                    <div class="text-sm text-muted-foreground">
                                        {{ room.room_type }} - {{ $t('ui.hospitalizations.floor') }} {{ room.floor }}
                                    </div>
                                </CardHeader>
                                <CardContent class="space-y-3">
                                    <!-- Capacity -->
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="text-muted-foreground">{{ $t('ui.hospitalizations.capacity') }}:</span>
                                        <span class="font-medium"
                                            >{{ room.occupied_beds }}/{{ room.capacity }} {{ $t('ui.hospitalizations.beds') }}</span
                                        >
                                    </div>

                                    <!-- Current Patient -->
                                    <div v-if="room.current_hospitalization" class="space-y-2">
                                        <div class="text-sm font-medium text-muted-foreground">{{ $t('ui.hospitalizations.patient') }}:</div>
                                        <div class="rounded-md bg-muted p-2">
                                            <p class="text-sm font-medium">{{ room.current_hospitalization.patient.user.name }}</p>
                                            <p class="text-xs text-muted-foreground">
                                                {{ $t('ui.hospitalizations.since') }}:
                                                {{ formatDate(room.current_hospitalization.admission_datetime) }}
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Actions -->
                                    <div class="flex gap-2 pt-2">
                                        <Button
                                            v-if="room.current_hospitalization"
                                            @click="viewHospitalization(room.current_hospitalization.id)"
                                            variant="outline"
                                            size="sm"
                                            class="flex-1"
                                        >
                                            <Eye class="mr-1 h-3 w-3" />
                                            {{ $t('ui.actions.view') }}
                                        </Button>
                                        <Button @click="openStatusModal(room)" variant="ghost" size="sm" class="flex-1">
                                            <Settings class="mr-1 h-3 w-3" />
                                            {{ $t('ui.labels.status') }}
                                        </Button>
                                    </div>
                                </CardContent>
                            </Card>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>

        <!-- Status Update Modal -->
        <Dialog v-model:open="showStatusModal">
            <DialogContent>
                <form @submit.prevent="updateRoomStatus">
                    <DialogHeader>
                        <DialogTitle>{{ $t('ui.hospitalizations.update_room_status') }}</DialogTitle>
                        <DialogDescription v-if="selectedRoom">
                            {{ $t('ui.hospitalizations.room') }} {{ selectedRoom.room_number }} - {{ $t('ui.hospitalizations.current_status') }}:
                            {{ getStatusLabel(selectedRoom.status) }}
                        </DialogDescription>
                    </DialogHeader>

                    <div class="space-y-4 py-4">
                        <div class="space-y-2">
                            <label for="status" class="text-sm font-medium">{{ $t('ui.hospitalizations.new_status') }}</label>
                            <Select v-model="statusForm.status" required>
                                <SelectTrigger id="status">
                                    <SelectValue :placeholder="$t('ui.hospitalizations.select_status')" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="available">{{ getStatusLabel('available') }}</SelectItem>
                                    <SelectItem value="occupied">{{ getStatusLabel('occupied') }}</SelectItem>
                                    <SelectItem value="cleaning">{{ getStatusLabel('cleaning') }}</SelectItem>
                                    <SelectItem value="maintenance">{{ getStatusLabel('maintenance') }}</SelectItem>
                                    <SelectItem value="out_of_service">{{ getStatusLabel('out_of_service') }}</SelectItem>
                                </SelectContent>
                            </Select>
                            <p v-if="statusForm.errors.status" class="text-sm text-red-500">{{ statusForm.errors.status }}</p>
                        </div>
                    </div>

                    <DialogFooter>
                        <Button
                            @click="
                                () => {
                                    showStatusModal = false;
                                    selectedRoom = null;
                                    statusForm.reset();
                                }
                            "
                            type="button"
                            variant="outline"
                            :disabled="statusForm.processing"
                        >
                            {{ $t('ui.actions.cancel') }}
                        </Button>
                        <Button type="submit" :disabled="statusForm.processing">
                            {{ statusForm.processing ? $t('ui.hospitalizations.updating') : $t('ui.hospitalizations.update_status') }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
