<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/Admin/AdminLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { ArrowLeft } from 'lucide-vue-next';
import { index, update } from '@/actions/App/Http/Controllers/Admin/StaffController';

interface Staff {
    id: number;
    first_name: string;
    last_name: string;
    email: string;
    phone: string;
    employee_number: string;
    position: string;
    employment_type: string;
    status: string;
    hire_date: string;
    contract_end_date?: string;
    hourly_rate?: number;
    weekly_hours?: number;
    specialization?: string;
    license_number?: string;
    qualifications?: string[];
    emergency_contact?: {
        name?: string;
        phone?: string;
        relationship?: string;
    };
}

interface Props {
    staff: Staff;
}

const props = defineProps<Props>();

const form = useForm({
    first_name: props.staff.first_name,
    last_name: props.staff.last_name,
    email: props.staff.email,
    phone: props.staff.phone,
    position: props.staff.position,
    employment_type: props.staff.employment_type,
    status: props.staff.status,
    contract_end_date: props.staff.contract_end_date || '',
    hourly_rate: props.staff.hourly_rate || '',
    weekly_hours: props.staff.weekly_hours || '',
    specialization: props.staff.specialization || '',
    license_number: props.staff.license_number || '',
    qualifications: props.staff.qualifications || [],
    emergency_contact: {
        name: props.staff.emergency_contact?.name || '',
        phone: props.staff.emergency_contact?.phone || '',
        relationship: props.staff.emergency_contact?.relationship || '',
    },
});

const submit = () => {
    form.put(update.url({ staff: props.staff.id }), {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(index.url());
        },
    });
};

const cancel = () => {
    router.visit(index.url());
};
</script>

<template>
    <AdminLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Button variant="ghost" size="icon" @click="cancel">
                    <ArrowLeft class="h-4 w-4" />
                </Button>
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">
                        Modifier {{ props.staff.first_name }} {{ props.staff.last_name }}
                    </h1>
                    <p class="mt-2 text-muted-foreground">
                        N° {{ props.staff.employee_number }}
                    </p>
                </div>
            </div>

            <form @submit.prevent="submit">
                <div class="grid gap-6 lg:grid-cols-2">
                    <!-- Basic Information -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Informations personnelles</CardTitle>
                            <CardDescription>Informations de base du membre du personnel</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="grid gap-4 md:grid-cols-2">
                                <div class="space-y-2">
                                    <Label for="first_name">Prénom *</Label>
                                    <Input
                                        id="first_name"
                                        v-model="form.first_name"
                                        required
                                    />
                                    <span v-if="form.errors.first_name" class="text-sm text-destructive">
                                        {{ form.errors.first_name }}
                                    </span>
                                </div>

                                <div class="space-y-2">
                                    <Label for="last_name">Nom *</Label>
                                    <Input
                                        id="last_name"
                                        v-model="form.last_name"
                                        required
                                    />
                                    <span v-if="form.errors.last_name" class="text-sm text-destructive">
                                        {{ form.errors.last_name }}
                                    </span>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <Label for="email">Email *</Label>
                                <Input
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    required
                                />
                                <span v-if="form.errors.email" class="text-sm text-destructive">
                                    {{ form.errors.email }}
                                </span>
                            </div>

                            <div class="space-y-2">
                                <Label for="phone">Téléphone *</Label>
                                <Input
                                    id="phone"
                                    v-model="form.phone"
                                    type="tel"
                                    required
                                />
                                <span v-if="form.errors.phone" class="text-sm text-destructive">
                                    {{ form.errors.phone }}
                                </span>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Employment Information -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Informations d'emploi</CardTitle>
                            <CardDescription>Détails du poste et de l'emploi</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="space-y-2">
                                <Label for="position">Poste *</Label>
                                <Select v-model="form.position" required>
                                    <SelectTrigger>
                                        <SelectValue placeholder="Sélectionner un poste" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="nurse">Infirmier(ère)</SelectItem>
                                        <SelectItem value="receptionist">Réceptionniste</SelectItem>
                                        <SelectItem value="technician">Technicien(ne)</SelectItem>
                                        <SelectItem value="administrator">Administrateur/trice</SelectItem>
                                        <SelectItem value="cleaner">Agent d'entretien</SelectItem>
                                        <SelectItem value="security">Agent de sécurité</SelectItem>
                                        <SelectItem value="other">Autre</SelectItem>
                                    </SelectContent>
                                </Select>
                                <span v-if="form.errors.position" class="text-sm text-destructive">
                                    {{ form.errors.position }}
                                </span>
                            </div>

                            <div class="space-y-2">
                                <Label for="employment_type">Type d'emploi *</Label>
                                <Select v-model="form.employment_type" required>
                                    <SelectTrigger>
                                        <SelectValue placeholder="Sélectionner le type" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="full_time">Temps plein</SelectItem>
                                        <SelectItem value="part_time">Temps partiel</SelectItem>
                                        <SelectItem value="contract">Contractuel</SelectItem>
                                        <SelectItem value="intern">Stagiaire</SelectItem>
                                    </SelectContent>
                                </Select>
                                <span v-if="form.errors.employment_type" class="text-sm text-destructive">
                                    {{ form.errors.employment_type }}
                                </span>
                            </div>

                            <div class="space-y-2">
                                <Label for="status">Statut *</Label>
                                <Select v-model="form.status" required>
                                    <SelectTrigger>
                                        <SelectValue placeholder="Sélectionner le statut" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="active">Actif</SelectItem>
                                        <SelectItem value="on_leave">En congé</SelectItem>
                                        <SelectItem value="suspended">Suspendu</SelectItem>
                                        <SelectItem value="terminated">Licencié</SelectItem>
                                    </SelectContent>
                                </Select>
                                <span v-if="form.errors.status" class="text-sm text-destructive">
                                    {{ form.errors.status }}
                                </span>
                            </div>

                            <div class="space-y-2">
                                <Label for="contract_end_date">Fin de contrat</Label>
                                <Input
                                    id="contract_end_date"
                                    v-model="form.contract_end_date"
                                    type="date"
                                />
                                <span v-if="form.errors.contract_end_date" class="text-sm text-destructive">
                                    {{ form.errors.contract_end_date }}
                                </span>
                            </div>

                            <div class="grid gap-4 md:grid-cols-2">
                                <div class="space-y-2">
                                    <Label for="hourly_rate">Taux horaire (€)</Label>
                                    <Input
                                        id="hourly_rate"
                                        v-model="form.hourly_rate"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                    />
                                    <span v-if="form.errors.hourly_rate" class="text-sm text-destructive">
                                        {{ form.errors.hourly_rate }}
                                    </span>
                                </div>

                                <div class="space-y-2">
                                    <Label for="weekly_hours">Heures/semaine</Label>
                                    <Input
                                        id="weekly_hours"
                                        v-model="form.weekly_hours"
                                        type="number"
                                        min="0"
                                        max="168"
                                    />
                                    <span v-if="form.errors.weekly_hours" class="text-sm text-destructive">
                                        {{ form.errors.weekly_hours }}
                                    </span>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Professional Details -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Détails professionnels</CardTitle>
                            <CardDescription>Qualifications et licences</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="space-y-2">
                                <Label for="specialization">Spécialisation</Label>
                                <Input
                                    id="specialization"
                                    v-model="form.specialization"
                                    placeholder="Ex: Soins intensifs, Pédiatrie..."
                                />
                                <span v-if="form.errors.specialization" class="text-sm text-destructive">
                                    {{ form.errors.specialization }}
                                </span>
                            </div>

                            <div class="space-y-2">
                                <Label for="license_number">Numéro de licence</Label>
                                <Input
                                    id="license_number"
                                    v-model="form.license_number"
                                    placeholder="Pour les professionnels de santé"
                                />
                                <span v-if="form.errors.license_number" class="text-sm text-destructive">
                                    {{ form.errors.license_number }}
                                </span>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Emergency Contact -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Contact d'urgence</CardTitle>
                            <CardDescription>Personne à contacter en cas d'urgence</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="space-y-2">
                                <Label for="emergency_name">Nom</Label>
                                <Input
                                    id="emergency_name"
                                    v-model="form.emergency_contact.name"
                                />
                            </div>

                            <div class="space-y-2">
                                <Label for="emergency_phone">Téléphone</Label>
                                <Input
                                    id="emergency_phone"
                                    v-model="form.emergency_contact.phone"
                                    type="tel"
                                />
                            </div>

                            <div class="space-y-2">
                                <Label for="emergency_relationship">Relation</Label>
                                <Input
                                    id="emergency_relationship"
                                    v-model="form.emergency_contact.relationship"
                                    placeholder="Ex: Conjoint, Parent..."
                                />
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <!-- Form Actions -->
                <div class="mt-6 flex justify-end gap-4">
                    <Button type="button" variant="outline" @click="cancel">
                        Annuler
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        {{ form.processing ? 'Enregistrement...' : 'Enregistrer les modifications' }}
                    </Button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
