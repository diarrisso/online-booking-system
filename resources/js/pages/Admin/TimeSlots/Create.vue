<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Clock, Save } from 'lucide-vue-next';

interface Doctor {
    id: number;
    user?: {
        name: string;
    };
    first_name?: string;
    full_name?: string;
}

interface Props {
    doctors: Doctor[];
}

const props = defineProps<Props>();

const form = useForm({
    doctor_id: '',
    date: '',
    start_time: '',
    end_time: '',
    is_available: true,
});

const submit = () => {
    form.post(route('admin.time-slots.store'), {
        onSuccess: () => {
            // Redirection gérée par le contrôleur
        },
    });
};

const goBack = () => {
    router.visit(route('admin.time-slots.index'));
};
</script>

<template>
    <AppLayout>
        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button @click="goBack" variant="outline" size="icon">
                        <ArrowLeft class="h-5 w-5" />
                    </Button>
                    <div>
                        <h1 class="flex items-center gap-3 text-3xl font-bold">
                            <Clock class="h-8 w-8 text-primary" />
                            Créer un Créneau Horaire
                        </h1>
                        <p class="mt-1 text-muted-foreground">Ajoutez un nouveau créneau horaire pour un médecin</p>
                    </div>
                </div>
            </div>

            <!-- Form Card -->
            <Card class="mx-auto max-w-2xl">
                <CardHeader>
                    <CardTitle>Informations du Créneau</CardTitle>
                    <CardDescription>Remplissez les détails du nouveau créneau horaire</CardDescription>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Error Messages -->
                        <div
                            v-if="form.errors && Object.keys(form.errors).length > 0"
                            class="rounded-lg border border-destructive/50 bg-destructive/10 p-4"
                        >
                            <h4 class="mb-2 text-sm font-semibold text-destructive">Erreurs de validation :</h4>
                            <ul class="list-inside list-disc space-y-1 text-sm text-destructive">
                                <li v-for="(error, key) in form.errors" :key="key">{{ error }}</li>
                            </ul>
                        </div>

                        <!-- Doctor Selection -->
                        <div class="space-y-2">
                            <Label for="doctor_id" class="text-base font-medium">
                                Médecin
                                <span class="text-destructive">*</span>
                            </Label>
                            <select
                                id="doctor_id"
                                v-model="form.doctor_id"
                                required
                                class="w-full rounded-md border px-4 py-2.5 transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                :class="{ 'border-destructive': form.errors.doctor_id }"
                            >
                                <option value="">Sélectionner un médecin</option>
                                <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                                    {{ doctor.user?.name || (doctor.first_name ? 'Dr. ' + doctor.first_name : doctor.full_name || 'N/A') }}
                                </option>
                            </select>
                            <p v-if="form.errors.doctor_id" class="text-sm text-destructive">{{ form.errors.doctor_id }}</p>
                        </div>

                        <!-- Date -->
                        <div class="space-y-2">
                            <Label for="date" class="text-base font-medium">
                                Date
                                <span class="text-destructive">*</span>
                            </Label>
                            <Input
                                id="date"
                                v-model="form.date"
                                type="date"
                                required
                                class="py-2.5"
                                :class="{ 'border-destructive': form.errors.date }"
                            />
                            <p v-if="form.errors.date" class="text-sm text-destructive">{{ form.errors.date }}</p>
                        </div>

                        <!-- Time Range -->
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="start_time" class="text-base font-medium">
                                    Heure de Début
                                    <span class="text-destructive">*</span>
                                </Label>
                                <Input
                                    id="start_time"
                                    v-model="form.start_time"
                                    type="time"
                                    required
                                    class="py-2.5"
                                    :class="{ 'border-destructive': form.errors.start_time }"
                                />
                                <p v-if="form.errors.start_time" class="text-sm text-destructive">{{ form.errors.start_time }}</p>
                            </div>

                            <div class="space-y-2">
                                <Label for="end_time" class="text-base font-medium">
                                    Heure de Fin
                                    <span class="text-destructive">*</span>
                                </Label>
                                <Input
                                    id="end_time"
                                    v-model="form.end_time"
                                    type="time"
                                    required
                                    class="py-2.5"
                                    :class="{ 'border-destructive': form.errors.end_time }"
                                />
                                <p v-if="form.errors.end_time" class="text-sm text-destructive">{{ form.errors.end_time }}</p>
                            </div>
                        </div>

                        <!-- Availability Checkbox -->
                        <div class="space-y-2">
                            <div class="flex items-center gap-3 rounded-lg border bg-muted/30 p-4">
                                <input v-model="form.is_available" type="checkbox" id="is_available" class="h-5 w-5 rounded border-gray-300" />
                                <div>
                                    <Label for="is_available" class="cursor-pointer text-base font-medium">Marquer comme disponible</Label>
                                    <p class="text-sm text-muted-foreground">Le créneau sera visible et réservable par les patients</p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex justify-end gap-3 border-t pt-6">
                            <Button @click="goBack" type="button" variant="outline" size="lg" :disabled="form.processing">Annuler</Button>
                            <Button type="submit" size="lg" :disabled="form.processing">
                                <Save class="mr-2 h-5 w-5" />
                                {{ form.processing ? 'Création...' : 'Créer le Créneau' }}
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
