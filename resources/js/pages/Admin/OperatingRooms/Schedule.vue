<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogDescription, DialogFooter, DialogHeader, DialogScrollContentFullWidth, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Calendar, Clock, Plus, User, Users } from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface Surgery {
    id: number;
    operating_room_id: number;
    patient_id: number;
    surgeon_id: number;
    anesthesiologist_id: number | null;
    scheduled_start: string;
    estimated_duration_minutes: number;
    operation_type: string;
    operation_category: string;
    anesthesia_type: string;
    status: string;
    patient: { id: number; user: { name: string } };
    surgeon: { id: number; user: { name: string } };
    anesthesiologist: { id: number; user: { name: string } } | null;
    operating_room: { room_number: string; room_name: string };
}

interface Props {
    schedules: Surgery[];
    selectedDate: string;
    rooms: Array<{ id: number; room_number: string; room_name: string; room_type: string; status: string }>;
    patients: Array<{ id: number; user: { name: string } }>;
    doctors: Array<{ id: number; user: { name: string }; specialty: string }>;
}

const props = defineProps<Props>();

const showCreateDialog = ref(false);

const form = useForm({
    operating_room_id: null as number | null,
    patient_id: null as number | null,
    surgeon_id: null as number | null,
    anesthesiologist_id: null as number | null,
    assistant_surgeon_ids: [] as number[],
    scheduled_start: '',
    estimated_duration_minutes: 60,
    operation_type: '',
    operation_category: 'major',
    anesthesia_type: 'general',
    preoperative_notes: '',
    required_equipment: [] as string[],
    blood_type_required: '',
    estimated_cost: null as number | null,
});

const selectedDate = ref(props.selectedDate);

const changeDate = (days: number) => {
    const date = new Date(selectedDate.value);
    date.setDate(date.getDate() + days);
    const newDate = date.toISOString().split('T')[0];
    router.visit(route('admin.operating-rooms.schedule', { date: newDate }));
};

const formatTime = (datetime: string) => {
    return new Date(datetime).toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
};

const getCategoryColor = (category: string) => {
    const colors: Record<string, string> = {
        minor: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        major: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        critical: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
        emergency: 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200',
    };
    return colors[category] || 'bg-gray-100 text-gray-800';
};

const getStatusColor = (status: string) => {
    const colors: Record<string, string> = {
        scheduled: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        in_progress: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
        completed: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        cancelled: 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
        postponed: 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200',
    };
    return colors[status] || 'bg-gray-100 text-gray-800';
};

const schedulesByCategoryRoom = computed(() => {
    const grouped: Record<number, Surgery[]> = {};
    props.schedules.forEach((schedule) => {
        if (!grouped[schedule.operating_room_id]) {
            grouped[schedule.operating_room_id] = [];
        }
        grouped[schedule.operating_room_id].push(schedule);
    });
    return grouped;
});

const openCreateDialog = () => {
    form.reset();
    form.scheduled_start = `${selectedDate.value}T08:00`;
    showCreateDialog.value = true;
};

const submit = () => {
    form.post(route('admin.operating-rooms.schedule.store'), {
        preserveScroll: true,
        onSuccess: () => {
            showCreateDialog.value = false;
            form.reset();
        },
    });
};
</script>

<template>
    <Head title="Planning Bloc Opératoire" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Planning Bloc Opératoire</h1>
                    <p class="text-muted-foreground">Gestion des interventions chirurgicales</p>
                </div>
                <Button @click="openCreateDialog">
                    <Plus class="mr-2 h-4 w-4" />
                    Programmer une Intervention
                </Button>
            </div>

            <!-- Date Navigation -->
            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <Button @click="changeDate(-1)" variant="outline" size="sm">← Jour précédent</Button>
                        <div class="flex items-center gap-2">
                            <Calendar class="h-5 w-5" />
                            <span class="text-lg font-semibold">{{ formatDate(selectedDate) }}</span>
                        </div>
                        <Button @click="changeDate(1)" variant="outline" size="sm">Jour suivant →</Button>
                    </div>
                </CardHeader>
            </Card>

            <!-- Schedules by Room -->
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                <Card v-for="room in rooms" :key="room.id">
                    <CardHeader>
                        <CardTitle class="text-lg">{{ room.room_name }}</CardTitle>
                        <CardDescription>Salle {{ room.room_number }} - {{ room.room_type }}</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-2">
                        <div
                            v-if="!schedulesByCategoryRoom[room.id] || schedulesByCategoryRoom[room.id].length === 0"
                            class="text-sm text-muted-foreground"
                        >
                            Aucune intervention programmée
                        </div>
                        <div v-else v-for="surgery in schedulesByCategoryRoom[room.id]" :key="surgery.id" class="space-y-2 rounded-lg border p-3">
                            <div class="flex items-start justify-between">
                                <div class="flex items-center gap-2">
                                    <Clock class="h-4 w-4" />
                                    <span class="font-medium">{{ formatTime(surgery.scheduled_start) }}</span>
                                    <span class="text-sm text-muted-foreground">({{ surgery.estimated_duration_minutes }} min)</span>
                                </div>
                                <span :class="['rounded-full px-2 py-1 text-xs', getStatusColor(surgery.status)]">
                                    {{ surgery.status }}
                                </span>
                            </div>

                            <div class="space-y-1">
                                <div class="flex items-center gap-2 text-sm">
                                    <User class="h-3 w-3" />
                                    <span class="font-medium">Patient:</span>
                                    {{ surgery.patient.user.name }}
                                </div>
                                <div class="flex items-center gap-2 text-sm">
                                    <Users class="h-3 w-3" />
                                    <span class="font-medium">Chirurgien:</span>
                                    {{ surgery.surgeon.user.name }}
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <span :class="['rounded-full px-2 py-1 text-xs', getCategoryColor(surgery.operation_category)]">
                                    {{ surgery.operation_category }}
                                </span>
                                <span class="text-xs text-muted-foreground">{{ surgery.operation_type }}</span>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>

        <!-- Create Surgery Dialog -->
        <Dialog v-model:open="showCreateDialog">
            <DialogScrollContentFullWidth class="max-w-3xl">
                <DialogHeader>
                    <DialogTitle>Programmer une Intervention</DialogTitle>
                    <DialogDescription>Planifier une intervention chirurgicale</DialogDescription>
                </DialogHeader>

                <form @submit.prevent="submit" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="operating_room_id">Salle d'Opération</Label>
                            <Select v-model="form.operating_room_id">
                                <SelectTrigger>
                                    <SelectValue placeholder="Sélectionner une salle" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="room in rooms" :key="room.id" :value="room.id">
                                        {{ room.room_name }} ({{ room.room_number }})
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <div class="space-y-2">
                            <Label for="patient_id">Patient</Label>
                            <Select v-model="form.patient_id">
                                <SelectTrigger>
                                    <SelectValue placeholder="Sélectionner un patient" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="patient in patients" :key="patient.id" :value="patient.id">
                                        {{ patient.user.name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="surgeon_id">Chirurgien</Label>
                            <Select v-model="form.surgeon_id">
                                <SelectTrigger>
                                    <SelectValue placeholder="Sélectionner un chirurgien" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                                        {{ doctor.user.name }} - {{ doctor.specialty }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <div class="space-y-2">
                            <Label for="anesthesiologist_id">Anesthésiste (Optionnel)</Label>
                            <Select v-model="form.anesthesiologist_id">
                                <SelectTrigger>
                                    <SelectValue placeholder="Sélectionner un anesthésiste" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem :value="null">Aucun</SelectItem>
                                    <SelectItem v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                                        {{ doctor.user.name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="scheduled_start">Date et Heure</Label>
                            <Input id="scheduled_start" v-model="form.scheduled_start" type="datetime-local" />
                        </div>

                        <div class="space-y-2">
                            <Label for="estimated_duration_minutes">Durée Estimée (minutes)</Label>
                            <Input
                                id="estimated_duration_minutes"
                                v-model.number="form.estimated_duration_minutes"
                                type="number"
                                min="15"
                                step="15"
                            />
                        </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="operation_type">Type d'Opération</Label>
                        <Input id="operation_type" v-model="form.operation_type" placeholder="Ex: Appendicectomie, Césarienne" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="operation_category">Catégorie</Label>
                            <Select v-model="form.operation_category">
                                <SelectTrigger>
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="minor">Mineure</SelectItem>
                                    <SelectItem value="major">Majeure</SelectItem>
                                    <SelectItem value="critical">Critique</SelectItem>
                                    <SelectItem value="emergency">Urgence</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <div class="space-y-2">
                            <Label for="anesthesia_type">Type d'Anesthésie</Label>
                            <Select v-model="form.anesthesia_type">
                                <SelectTrigger>
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="general">Générale</SelectItem>
                                    <SelectItem value="spinal">Rachianesthésie</SelectItem>
                                    <SelectItem value="epidural">Péridurale</SelectItem>
                                    <SelectItem value="local">Locale</SelectItem>
                                    <SelectItem value="sedation">Sédation</SelectItem>
                                    <SelectItem value="none">Aucune</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="preoperative_notes">Notes Préopératoires</Label>
                        <Textarea id="preoperative_notes" v-model="form.preoperative_notes" rows="3" />
                    </div>

                    <DialogFooter>
                        <Button @click="showCreateDialog = false" type="button" variant="outline">Annuler</Button>
                        <Button type="submit" :disabled="form.processing">
                            {{ form.processing ? 'Enregistrement...' : 'Programmer' }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogScrollContentFullWidth>
        </Dialog>
    </AppLayout>
</template>
