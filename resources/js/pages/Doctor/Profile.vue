<script setup lang="ts">
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Separator } from '@/components/ui/separator';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Briefcase, Calendar, Clock, GraduationCap, Languages, Mail, Phone, Save, Stethoscope, Upload, User } from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface DoctorProfile {
    id: number;
    user_id: number;
    specialization_id?: number;
    license_number?: string;
    years_of_experience?: number;
    education?: string;
    languages?: string;
    bio?: string;
    consultation_fee?: number;
    created_at: string;
    user: {
        id: number;
        name: string;
        email: string;
        phone?: string;
        profile_photo_url?: string;
    };
    specialization?: {
        id: number;
        name: string;
    };
}

interface Specialization {
    id: number;
    name: string;
}

const props = defineProps<{
    doctor: DoctorProfile;
    specializations: Specialization[];
}>();

const form = useForm({
    license_number: props.doctor.license_number || '',
    specialization_id: props.doctor.specialization_id || null,
    years_of_experience: props.doctor.years_of_experience || 0,
    education: props.doctor.education || '',
    languages: props.doctor.languages || '',
    bio: props.doctor.bio || '',
    consultation_fee: props.doctor.consultation_fee || 0,
});

const userForm = useForm({
    name: props.doctor.user.name,
    email: props.doctor.user.email,
    phone: props.doctor.user.phone || '',
});

const photoForm = useForm({
    photo: null as File | null,
});

const photoInput = ref<HTMLInputElement | null>(null);
const photoPreview = ref<string | null>(null);

const updateProfile = () => {
    form.patch(route('doctor.profile.update'), {
        preserveScroll: true,
        onSuccess: () => {
            // Success notification handled by backend
        },
    });
};

const updateUserInfo = () => {
    userForm.patch(route('doctor.profile.update-user'), {
        preserveScroll: true,
    });
};

const selectNewPhoto = () => {
    photoInput.value?.click();
};

const updatePhotoPreview = () => {
    const photo = photoInput.value?.files?.[0];

    if (!photo) {
        return;
    }

    const reader = new FileReader();

    reader.onload = (e) => {
        photoPreview.value = e.target?.result as string;
    };

    reader.readAsDataURL(photo);

    photoForm.photo = photo;
    uploadPhoto();
};

const uploadPhoto = () => {
    if (photoForm.photo) {
        photoForm.post(route('doctor.profile.photo'), {
            preserveScroll: true,
            onSuccess: () => {
                photoPreview.value = null;
                photoForm.reset();
            },
        });
    }
};

const deletePhoto = () => {
    if (confirm('Êtes-vous sûr de vouloir supprimer votre photo de profil ?')) {
        router.delete(route('doctor.profile.photo'), {
            preserveScroll: true,
        });
    }
};

const getInitials = (name: string) => {
    return name
        .split(' ')
        .map((word) => word[0])
        .join('')
        .toUpperCase()
        .substring(0, 2);
};

const profilePhotoUrl = computed(() => {
    return photoPreview.value || props.doctor.user.profile_photo_url;
});
</script>

<template>
    <Head title="Mon Profil" />

    <AppLayout>
        <div class="space-y-6 p-6">
            <!-- Header -->
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Mon Profil</h1>
                <p class="text-muted-foreground">Gérez vos informations professionnelles et personnelles</p>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <!-- Sidebar - Photo & Quick Info -->
                <div class="space-y-6">
                    <!-- Photo de profil -->
                    <Card>
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <User class="h-5 w-5" />
                                Photo de profil
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="flex flex-col items-center">
                                <Avatar class="h-32 w-32">
                                    <AvatarImage :src="profilePhotoUrl" />
                                    <AvatarFallback class="text-2xl">
                                        {{ getInitials(doctor.user.name) }}
                                    </AvatarFallback>
                                </Avatar>

                                <input ref="photoInput" type="file" class="hidden" accept="image/*" @change="updatePhotoPreview" />

                                <div class="mt-4 flex gap-2">
                                    <Button @click="selectNewPhoto" variant="outline" size="sm" :disabled="photoForm.processing">
                                        <Upload class="mr-2 h-4 w-4" />
                                        {{ doctor.user.profile_photo_url ? 'Changer' : 'Ajouter' }}
                                    </Button>

                                    <Button v-if="doctor.user.profile_photo_url" @click="deletePhoto" variant="destructive" size="sm">
                                        Supprimer
                                    </Button>
                                </div>
                            </div>

                            <Separator />

                            <div class="space-y-2 text-center">
                                <p class="text-lg font-semibold">{{ doctor.user.name }}</p>
                                <Badge v-if="doctor.specialization" variant="secondary">
                                    {{ doctor.specialization.name }}
                                </Badge>
                                <p class="text-sm text-muted-foreground">Dr. {{ doctor.license_number || 'N/A' }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Informations rapides -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Informations rapides</CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-3">
                            <div class="flex items-center gap-3 text-sm">
                                <Briefcase class="h-4 w-4 text-muted-foreground" />
                                <span>{{ doctor.years_of_experience || 0 }} ans d'expérience</span>
                            </div>
                            <div class="flex items-center gap-3 text-sm">
                                <Calendar class="h-4 w-4 text-muted-foreground" />
                                <span>Membre depuis {{ new Date(doctor.created_at).toLocaleDateString('fr-FR', { year: 'numeric' }) }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-sm">
                                <Clock class="h-4 w-4 text-muted-foreground" />
                                <span>Tarif: {{ doctor.consultation_fee || 0 }} €</span>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <!-- Main Content - Forms -->
                <div class="space-y-6 lg:col-span-2">
                    <!-- Informations personnelles -->
                    <Card>
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <User class="h-5 w-5" />
                                Informations personnelles
                            </CardTitle>
                            <CardDescription> Vos informations de base et de contact </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <form @submit.prevent="updateUserInfo" class="space-y-4">
                                <div class="grid gap-4 md:grid-cols-2">
                                    <div>
                                        <Label for="name">Nom complet</Label>
                                        <div class="relative">
                                            <User class="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />
                                            <Input id="name" v-model="userForm.name" class="pl-10" required />
                                        </div>
                                        <p v-if="userForm.errors.name" class="mt-1 text-sm text-destructive">
                                            {{ userForm.errors.name }}
                                        </p>
                                    </div>

                                    <div>
                                        <Label for="email">Email</Label>
                                        <div class="relative">
                                            <Mail class="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />
                                            <Input id="email" v-model="userForm.email" type="email" class="pl-10" required />
                                        </div>
                                        <p v-if="userForm.errors.email" class="mt-1 text-sm text-destructive">
                                            {{ userForm.errors.email }}
                                        </p>
                                    </div>

                                    <div>
                                        <Label for="phone">Téléphone</Label>
                                        <div class="relative">
                                            <Phone class="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />
                                            <Input id="phone" v-model="userForm.phone" type="tel" class="pl-10" />
                                        </div>
                                        <p v-if="userForm.errors.phone" class="mt-1 text-sm text-destructive">
                                            {{ userForm.errors.phone }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex justify-end">
                                    <Button type="submit" :disabled="userForm.processing">
                                        <Save class="mr-2 h-4 w-4" />
                                        Enregistrer
                                    </Button>
                                </div>
                            </form>
                        </CardContent>
                    </Card>

                    <!-- Informations professionnelles -->
                    <Card>
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <Stethoscope class="h-5 w-5" />
                                Informations professionnelles
                            </CardTitle>
                            <CardDescription> Vos qualifications et spécialisations </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <form @submit.prevent="updateProfile" class="space-y-4">
                                <div class="grid gap-4 md:grid-cols-2">
                                    <div>
                                        <Label for="license_number">Numéro de licence</Label>
                                        <Input id="license_number" v-model="form.license_number" placeholder="Ex: 12345" />
                                        <p v-if="form.errors.license_number" class="mt-1 text-sm text-destructive">
                                            {{ form.errors.license_number }}
                                        </p>
                                    </div>

                                    <div>
                                        <Label for="specialization_id">Spécialisation</Label>
                                        <select
                                            id="specialization_id"
                                            v-model="form.specialization_id"
                                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                                        >
                                            <option :value="null">Sélectionner une spécialisation</option>
                                            <option v-for="spec in specializations" :key="spec.id" :value="spec.id">
                                                {{ spec.name }}
                                            </option>
                                        </select>
                                        <p v-if="form.errors.specialization_id" class="mt-1 text-sm text-destructive">
                                            {{ form.errors.specialization_id }}
                                        </p>
                                    </div>

                                    <div>
                                        <Label for="years_of_experience">
                                            <Briefcase class="mr-1 inline h-4 w-4" />
                                            Années d'expérience
                                        </Label>
                                        <Input id="years_of_experience" v-model.number="form.years_of_experience" type="number" min="0" />
                                        <p v-if="form.errors.years_of_experience" class="mt-1 text-sm text-destructive">
                                            {{ form.errors.years_of_experience }}
                                        </p>
                                    </div>

                                    <div>
                                        <Label for="consultation_fee">Tarif de consultation (€)</Label>
                                        <Input id="consultation_fee" v-model.number="form.consultation_fee" type="number" min="0" step="0.01" />
                                        <p v-if="form.errors.consultation_fee" class="mt-1 text-sm text-destructive">
                                            {{ form.errors.consultation_fee }}
                                        </p>
                                    </div>
                                </div>

                                <div>
                                    <Label for="education">
                                        <GraduationCap class="mr-1 inline h-4 w-4" />
                                        Formation
                                    </Label>
                                    <Textarea
                                        id="education"
                                        v-model="form.education"
                                        rows="3"
                                        placeholder="Ex: Doctorat en médecine, Université de Paris, 2010"
                                    />
                                    <p v-if="form.errors.education" class="mt-1 text-sm text-destructive">
                                        {{ form.errors.education }}
                                    </p>
                                </div>

                                <div>
                                    <Label for="languages">
                                        <Languages class="mr-1 inline h-4 w-4" />
                                        Langues parlées
                                    </Label>
                                    <Input id="languages" v-model="form.languages" placeholder="Ex: Français, Anglais, Espagnol" />
                                    <p v-if="form.errors.languages" class="mt-1 text-sm text-destructive">
                                        {{ form.errors.languages }}
                                    </p>
                                </div>

                                <div>
                                    <Label for="bio">Biographie</Label>
                                    <Textarea id="bio" v-model="form.bio" rows="4" placeholder="Présentez-vous brièvement..." />
                                    <p v-if="form.errors.bio" class="mt-1 text-sm text-destructive">
                                        {{ form.errors.bio }}
                                    </p>
                                </div>

                                <div class="flex justify-end">
                                    <Button type="submit" :disabled="form.processing">
                                        <Save class="mr-2 h-4 w-4" />
                                        Enregistrer les modifications
                                    </Button>
                                </div>
                            </form>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
