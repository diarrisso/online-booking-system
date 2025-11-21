<script setup>
import { Avatar, AvatarFallback } from '@/components/ui/avatar';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogScrollContentFullWidth,
    DialogTitle,
} from '@/components/ui/dialog';
import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuTrigger } from '@/components/ui/dropdown-menu';
import FormSteps from '@/components/ui/FormSteps.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { useDataExportImport } from '@/composables/features/useDataExportImport';
import { useI18n } from '@/composables/features/useI18n';
import { useQueryFilters } from '@/composables/features/useQueryFilters';
import { useFormSteps } from '@/composables/utils/useFormSteps';
import AppLayout from '@/layouts/AppLayout.vue';
import { router, useForm } from '@inertiajs/vue3';
import {
    AlertCircle,
    Calendar,
    ChevronLeft,
    ChevronRight,
    Download,
    Droplet,
    Edit,
    Eye,
    FileDown,
    Heart,
    Mail,
    MapPin,
    Phone,
    Search,
    Trash2,
    Upload,
    UserPlus,
    Users,
    X,
} from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps({
    patients: Object,
    doctors: Array,
    filters: Object,
});

const showCreateModal = ref(false);
const showEditModal = ref(false);
const showViewModal = ref(false);
const selectedPatient = ref(null);

// i18n translation
const { t } = useI18n();

// Export/Import functionality
const { exportData, handleFileChange, importData, downloadTemplate, importFile, isImporting, showImportDialog } = useDataExportImport('patients');

// Form steps for create/edit modals
const createSteps = useFormSteps(3);
const editSteps = useFormSteps(3);

const formSteps = [
    { label: 'Informations', description: 'Données personnelles' },
    { label: 'Contact', description: 'Urgence' },
    { label: 'Médical', description: 'Santé' },
];

// Form data using Inertia useForm
const createForm = useForm({
    email: '',
    password: '',
    first_name: '',
    last_name: '',
    phone: '',
    date_of_birth: '',
    gender: '',
    national_id: '',
    blood_type: '',
    address: '',
    emergency_contact_name: '',
    emergency_contact_phone: '',
    allergies: '',
    chronic_diseases: '',
    primary_doctor_id: '',
});

const editForm = useForm({
    email: '',
    first_name: '',
    last_name: '',
    phone: '',
    date_of_birth: '',
    gender: '',
    national_id: '',
    blood_type: '',
    address: '',
    emergency_contact_name: '',
    emergency_contact_phone: '',
    allergies: '',
    chronic_diseases: '',
    primary_doctor_id: '',
});

// Query filters with Spatie QueryBuilder integration
const { filters, isLoading, activeFiltersCount, hasActiveFilters, applyFilters, resetFilters, setPerPage, perPage } = useQueryFilters({
    defaultPerPage: 20,
    defaultSort: '-created_at',
});

const bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

// Create patient
const createPatient = () => {
    createForm.post(route('admin.patients.store'), {
        preserveScroll: true,
        onSuccess: () => {
            showCreateModal.value = false;
            createForm.reset();
            createSteps.reset();
        },
    });
};

// Update patient
const openEditModal = (patient) => {
    selectedPatient.value = patient;
    editForm.clearErrors();
    editForm.email = patient.user?.email || '';
    editForm.first_name = patient.first_name;
    editForm.last_name = patient.last_name;
    editForm.phone = patient.phone;
    editForm.date_of_birth = patient.date_of_birth;
    editForm.gender = patient.gender;
    editForm.national_id = patient.national_id || '';
    editForm.blood_type = patient.blood_type || '';
    editForm.address = patient.address || '';
    editForm.emergency_contact_name = patient.emergency_contact_name || '';
    editForm.emergency_contact_phone = patient.emergency_contact_phone || '';
    editForm.allergies = patient.allergies || '';
    editForm.chronic_diseases = patient.chronic_diseases || '';
    editForm.primary_doctor_id = patient.primary_doctor_id ? String(patient.primary_doctor_id) : '';
    showEditModal.value = true;
};

const updatePatient = () => {
    editForm.put(route('admin.patients.update', selectedPatient.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            showEditModal.value = false;
            editSteps.reset();
        },
    });
};

// Delete patient
const deletePatient = (id) => {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce patient ?')) return;

    router.delete(route('admin.patients.destroy', id), {
        preserveScroll: true,
    });
};

// View patient details
const viewPatient = (patient) => {
    selectedPatient.value = patient;
    showViewModal.value = true;
};

const getInitials = (patient) => {
    return `${patient.first_name?.[0] || ''}${patient.last_name?.[0] || ''}`.toUpperCase();
};

const getGenderLabel = (gender) => {
    const labels = {
        male: 'Homme',
        female: 'Femme',
        other: 'Autre',
    };
    return labels[gender] || gender;
};

const getGenderColor = (gender) => {
    const colors = {
        male: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        female: 'bg-pink-100 text-pink-800 dark:bg-pink-900 dark:text-pink-200',
        other: 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
    };
    return colors[gender] || 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-200';
};

const calculateAge = (dob) => {
    const today = new Date();
    const birthDate = new Date(dob);
    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDiff = today.getMonth() - birthDate.getMonth();
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    return age;
};
</script>

<template>
    <AppLayout>
        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="flex items-center gap-3 text-3xl font-bold">
                        <Users class="h-8 w-8 text-primary" />
                        Gestion des Patients
                    </h1>
                    <p class="mt-1 text-muted-foreground">Gérez les dossiers patients du cabinet médical</p>
                </div>
                <div class="flex gap-2">
                    <!-- Export Dropdown -->
                    <DropdownMenu>
                        <DropdownMenuTrigger as-child>
                            <Button variant="outline" size="lg">
                                <Download class="mr-2 h-5 w-5" />
                                {{ t('ui.admin.common.import_export.export_button') }}
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end">
                            <DropdownMenuItem @click="exportData('xlsx')">
                                <FileDown class="mr-2 h-4 w-4" />
                                {{ t('ui.admin.common.import_export.export_excel') }}
                            </DropdownMenuItem>
                            <DropdownMenuItem @click="exportData('csv')">
                                <FileDown class="mr-2 h-4 w-4" />
                                {{ t('ui.admin.common.import_export.export_csv') }}
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>

                    <!-- Import Button -->
                    <Button @click="showImportDialog = true" variant="outline" size="lg">
                        <Upload class="mr-2 h-5 w-5" />
                        {{ t('ui.admin.common.import_export.import_button') }}
                    </Button>

                    <!-- Create Button -->
                    <Button @click="showCreateModal = true" size="lg">
                        <UserPlus class="mr-2 h-5 w-5" />
                        Nouveau Patient
                    </Button>
                </div>
            </div>

            <!-- Filters -->
            <Card>
                <CardContent class="pt-6">
                    <div class="flex items-end gap-4">
                        <div class="flex-1">
                            <Label>{{ t('ui.actions.search') }}</Label>
                            <div class="relative">
                                <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                                <Input
                                    v-model="filters.search"
                                    :placeholder="t('ui.admin.patients.search_placeholder')"
                                    class="border-gray-300 bg-white pl-10 text-gray-900 placeholder:text-gray-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                                />
                            </div>
                        </div>
                        <div class="flex-1">
                            <Label>{{ t('ui.admin.patients.filter_by_gender') }}</Label>
                            <Select v-model:modelValue="filters.gender" @update:modelValue="applyFilters()">
                                <SelectTrigger>
                                    <SelectValue :placeholder="t('ui.admin.patients.all_genders')" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="male">{{ t('ui.admin.patients.gender_male') }}</SelectItem>
                                    <SelectItem value="female">{{ t('ui.admin.patients.gender_female') }}</SelectItem>
                                    <SelectItem value="other">{{ t('ui.admin.patients.gender_other') }}</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                        <div class="flex-1">
                            <Label>{{ t('ui.admin.patients.filter_by_blood_type') }}</Label>
                            <Select v-model:modelValue="filters.blood_type" @update:modelValue="applyFilters()">
                                <SelectTrigger>
                                    <SelectValue :placeholder="t('ui.admin.patients.all_blood_types')" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="type in bloodTypes" :key="type" :value="type">
                                        {{ type }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                        <div class="flex gap-2">
                            <Button v-if="hasActiveFilters" @click="resetFilters" variant="outline" class="text-red-600 hover:text-red-700">
                                <X class="mr-2 h-4 w-4" />
                                {{ t('ui.admin.patients.reset_filters') }} ({{ activeFiltersCount }})
                            </Button>
                        </div>
                    </div>

                    <!-- Loading indicator -->
                    <div v-if="isLoading" class="mt-4 flex items-center justify-center">
                        <div class="h-5 w-5 animate-spin rounded-full border-2 border-primary border-t-transparent"></div>
                        <span class="ml-2 text-sm text-muted-foreground">Chargement...</span>
                    </div>
                </CardContent>
            </Card>

            <!-- Patients Grid -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                <Card v-for="patient in patients.data" :key="patient.id" class="transition-shadow hover:shadow-lg">
                    <CardHeader>
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-4">
                                <Avatar class="h-16 w-16">
                                    <AvatarFallback class="bg-gradient-to-br from-blue-500 to-purple-600 text-white">
                                        {{ getInitials(patient) }}
                                    </AvatarFallback>
                                </Avatar>
                                <div>
                                    <CardTitle class="text-lg"> {{ patient.first_name }} {{ patient.last_name }} </CardTitle>
                                    <CardDescription class="mt-1 flex items-center gap-2">
                                        <Calendar class="h-3 w-3" />
                                        {{ calculateAge(patient.date_of_birth) }} {{ t('ui.admin.patients.years_old') }}
                                    </CardDescription>
                                </div>
                            </div>
                            <Badge :class="getGenderColor(patient.gender)" variant="secondary">
                                {{ getGenderLabel(patient.gender) }}
                            </Badge>
                        </div>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div class="flex items-center gap-2 text-sm text-muted-foreground">
                            <Mail class="h-4 w-4" />
                            <span class="truncate">{{ patient.user?.email }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-muted-foreground">
                            <Phone class="h-4 w-4" />
                            <span>{{ patient.phone }}</span>
                        </div>
                        <div v-if="patient.blood_type" class="flex items-center gap-2">
                            <Droplet class="h-4 w-4 text-red-500 dark:text-red-400" />
                            <Badge variant="outline" class="border-red-300 text-red-600 dark:border-red-700 dark:text-red-400">
                                {{ patient.blood_type }}
                            </Badge>
                        </div>
                        <div v-if="patient.allergies || patient.chronic_diseases" class="flex items-center gap-2">
                            <AlertCircle class="h-4 w-4 text-orange-500 dark:text-orange-400" />
                            <span class="text-xs text-orange-600 dark:text-orange-400">{{ t('ui.admin.patients.medical_alerts') }}</span>
                        </div>

                        <div class="flex gap-2 pt-3">
                            <Button @click="viewPatient(patient)" size="sm" variant="outline" class="flex-1">
                                <Eye class="mr-1 h-4 w-4" />
                                Dossier
                            </Button>
                            <Button @click="openEditModal(patient)" size="sm" variant="outline">
                                <Edit class="h-4 w-4" />
                            </Button>
                            <Button @click="deletePatient(patient.id)" size="sm" variant="destructive">
                                <Trash2 class="h-4 w-4" />
                            </Button>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Pagination -->
            <div v-if="patients.data.length > 0" class="flex items-center justify-between">
                <div class="text-sm text-muted-foreground">
                    Affichage de {{ patients.from }} à {{ patients.to }} sur {{ patients.total }} patients
                </div>
                <div class="flex gap-2">
                    <Button
                        v-for="link in patients.links"
                        :key="link.label"
                        @click="router.get(link.url)"
                        :disabled="!link.url"
                        :variant="link.active ? 'default' : 'outline'"
                        size="sm"
                        v-html="link.label"
                    />
                </div>
            </div>

            <!-- Empty State -->
            <Card v-if="patients.data.length === 0">
                <CardContent class="py-12 text-center">
                    <Users class="mx-auto mb-4 h-16 w-16 text-muted-foreground" />
                    <h3 class="mb-2 text-lg font-semibold">Aucun patient trouvé</h3>
                    <p class="mb-4 text-muted-foreground">Commencez par ajouter un nouveau patient</p>
                    <Button @click="showCreateModal = true">
                        <UserPlus class="mr-2 h-4 w-4" />
                        Ajouter un Patient
                    </Button>
                </CardContent>
            </Card>

            <!-- Create Modal -->
            <Dialog v-model:open="showCreateModal" @update:open="(open) => !open && createSteps.reset()">
                <DialogScrollContentFullWidth class="max-w-3xl">
                    <DialogHeader>
                        <DialogTitle>Créer un Nouveau Patient</DialogTitle>
                        <DialogDescription>Étape {{ createSteps.currentStep.value }} sur {{ createSteps.totalSteps }}</DialogDescription>
                    </DialogHeader>

                    <!-- Steps Indicator -->
                    <FormSteps :steps="formSteps" :current-step="createSteps.currentStep.value" class="mb-6" />

                    <div class="space-y-6 py-4">
                        <!-- Step 1: Personal Information -->
                        <div v-if="createSteps.currentStep.value === 1" class="space-y-4">
                            <h3 class="flex items-center gap-2 text-lg font-semibold">
                                <Users class="h-5 w-5" />
                                Informations Personnelles
                            </h3>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <Label>Prénom *</Label>
                                    <Input v-model="createForm.first_name" required />
                                    <p v-if="createForm.errors.first_name" class="mt-1 text-sm text-destructive">
                                        {{ createForm.errors.first_name }}
                                    </p>
                                </div>
                                <div>
                                    <Label>Nom *</Label>
                                    <Input v-model="createForm.last_name" required />
                                    <p v-if="createForm.errors.last_name" class="mt-1 text-sm text-destructive">{{ createForm.errors.last_name }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <Label>Email *</Label>
                                    <Input v-model="createForm.email" type="email" required />
                                    <p v-if="createForm.errors.email" class="mt-1 text-sm text-destructive">{{ createForm.errors.email }}</p>
                                </div>
                                <div>
                                    <Label>Mot de Passe *</Label>
                                    <Input v-model="createForm.password" type="password" required />
                                    <p v-if="createForm.errors.password" class="mt-1 text-sm text-destructive">{{ createForm.errors.password }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-4">
                                <div>
                                    <Label>Téléphone *</Label>
                                    <Input v-model="createForm.phone" required />
                                    <p v-if="createForm.errors.phone" class="mt-1 text-sm text-destructive">{{ createForm.errors.phone }}</p>
                                </div>
                                <div>
                                    <Label>Date de Naissance *</Label>
                                    <Input v-model="createForm.date_of_birth" type="date" required />
                                    <p v-if="createForm.errors.date_of_birth" class="mt-1 text-sm text-destructive">
                                        {{ createForm.errors.date_of_birth }}
                                    </p>
                                </div>
                                <div>
                                    <Label>Genre *</Label>
                                    <Select v-model:modelValue="createForm.gender">
                                        <SelectTrigger>
                                            <SelectValue placeholder="Sélectionner" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="male">Homme</SelectItem>
                                            <SelectItem value="female">Femme</SelectItem>
                                            <SelectItem value="other">Autre</SelectItem>
                                        </SelectContent>
                                    </Select>
                                    <p v-if="createForm.errors.gender" class="mt-1 text-sm text-destructive">{{ createForm.errors.gender }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <Label>ID National</Label>
                                    <Input v-model="createForm.national_id" />
                                    <p v-if="createForm.errors.national_id" class="mt-1 text-sm text-destructive">
                                        {{ createForm.errors.national_id }}
                                    </p>
                                </div>
                                <div>
                                    <Label>Groupe Sanguin</Label>
                                    <Select v-model:modelValue="createForm.blood_type">
                                        <SelectTrigger>
                                            <SelectValue placeholder="Aucun" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem v-for="type in bloodTypes" :key="type" :value="type">
                                                {{ type }}
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                    <p v-if="createForm.errors.blood_type" class="mt-1 text-sm text-destructive">
                                        {{ createForm.errors.blood_type }}
                                    </p>
                                </div>
                            </div>

                            <div>
                                <Label>Adresse</Label>
                                <Textarea v-model="createForm.address" rows="2" />
                            </div>

                            <div>
                                <Label>Médecin Traitant</Label>
                                <Select v-model:modelValue="createForm.primary_doctor_id">
                                    <SelectTrigger>
                                        <SelectValue placeholder="Aucun médecin assigné" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="doctor in doctors" :key="doctor.id" :value="String(doctor.id)">
                                            Dr. {{ doctor.name }} - {{ doctor.specialization }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <p v-if="createForm.errors.primary_doctor_id" class="mt-1 text-sm text-destructive">
                                    {{ createForm.errors.primary_doctor_id }}
                                </p>
                            </div>
                        </div>

                        <!-- Step 2: Emergency Contact -->
                        <div v-if="createSteps.currentStep.value === 2" class="space-y-4">
                            <h3 class="flex items-center gap-2 text-lg font-semibold">
                                <Phone class="h-5 w-5" />
                                Contact d'Urgence
                            </h3>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <Label>Nom du Contact</Label>
                                    <Input v-model="createForm.emergency_contact_name" />
                                </div>
                                <div>
                                    <Label>Téléphone du Contact</Label>
                                    <Input v-model="createForm.emergency_contact_phone" />
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Medical Information -->
                        <div v-if="createSteps.currentStep.value === 3" class="space-y-4">
                            <h3 class="flex items-center gap-2 text-lg font-semibold">
                                <Heart class="h-5 w-5" />
                                Informations Médicales
                            </h3>

                            <div>
                                <Label>Allergies</Label>
                                <Textarea v-model="createForm.allergies" rows="2" placeholder="Listez les allergies connues..." />
                            </div>

                            <div>
                                <Label>Maladies Chroniques</Label>
                                <Textarea v-model="createForm.chronic_diseases" rows="2" placeholder="Listez les maladies chroniques..." />
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="flex justify-between gap-2 border-t pt-4">
                        <Button
                            v-if="!createSteps.isFirstStep.value"
                            @click="createSteps.previousStep"
                            variant="outline"
                            :disabled="createForm.processing"
                        >
                            <ChevronLeft class="mr-2 h-4 w-4" />
                            Précédent
                        </Button>
                        <Button v-else @click="showCreateModal = false" variant="outline" :disabled="createForm.processing"> Annuler </Button>

                        <Button v-if="!createSteps.isLastStep.value" @click="createSteps.nextStep" :disabled="createForm.processing">
                            Suivant
                            <ChevronRight class="ml-2 h-4 w-4" />
                        </Button>
                        <Button v-else @click="createPatient" :disabled="createForm.processing">
                            <span v-if="createForm.processing">Création en cours...</span>
                            <span v-else>Créer le Patient</span>
                        </Button>
                    </div>
                </DialogScrollContentFullWidth>
            </Dialog>

            <!-- Edit Modal -->
            <Dialog v-model:open="showEditModal" @update:open="(open) => !open && editSteps.reset()">
                <DialogScrollContentFullWidth class="max-w-3xl">
                    <DialogHeader>
                        <DialogTitle>Modifier le Patient</DialogTitle>
                        <DialogDescription>Étape {{ editSteps.currentStep.value }} sur {{ editSteps.totalSteps }}</DialogDescription>
                    </DialogHeader>

                    <!-- Steps Indicator -->
                    <FormSteps :steps="formSteps" :current-step="editSteps.currentStep.value" class="mb-6" />

                    <div v-if="selectedPatient" class="space-y-6 py-4">
                        <!-- Step 1: Personal Information -->
                        <div v-if="editSteps.currentStep.value === 1" class="space-y-4">
                            <h3 class="text-lg font-semibold">Informations Personnelles</h3>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <Label>Prénom</Label>
                                    <Input v-model="editForm.first_name" />
                                    <p v-if="editForm.errors.first_name" class="mt-1 text-sm text-destructive">{{ editForm.errors.first_name }}</p>
                                </div>
                                <div>
                                    <Label>Nom</Label>
                                    <Input v-model="editForm.last_name" />
                                    <p v-if="editForm.errors.last_name" class="mt-1 text-sm text-destructive">{{ editForm.errors.last_name }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <Label>Email</Label>
                                    <Input v-model="editForm.email" type="email" />
                                    <p v-if="editForm.errors.email" class="mt-1 text-sm text-destructive">{{ editForm.errors.email }}</p>
                                </div>
                                <div>
                                    <Label>Téléphone</Label>
                                    <Input v-model="editForm.phone" />
                                    <p v-if="editForm.errors.phone" class="mt-1 text-sm text-destructive">{{ editForm.errors.phone }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-4">
                                <div>
                                    <Label>Date de Naissance</Label>
                                    <Input v-model="editForm.date_of_birth" type="date" />
                                    <p v-if="editForm.errors.date_of_birth" class="mt-1 text-sm text-destructive">
                                        {{ editForm.errors.date_of_birth }}
                                    </p>
                                </div>
                                <div>
                                    <Label>Genre</Label>
                                    <Select v-model:modelValue="editForm.gender">
                                        <SelectTrigger>
                                            <SelectValue placeholder="Sélectionner" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="male">Homme</SelectItem>
                                            <SelectItem value="female">Femme</SelectItem>
                                            <SelectItem value="other">Autre</SelectItem>
                                        </SelectContent>
                                    </Select>
                                    <p v-if="editForm.errors.gender" class="mt-1 text-sm text-destructive">{{ editForm.errors.gender }}</p>
                                </div>
                                <div>
                                    <Label>Groupe Sanguin</Label>
                                    <Select v-model:modelValue="editForm.blood_type">
                                        <SelectTrigger>
                                            <SelectValue placeholder="Aucun" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem v-for="type in bloodTypes" :key="type" :value="type">
                                                {{ type }}
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                    <p v-if="editForm.errors.blood_type" class="mt-1 text-sm text-destructive">{{ editForm.errors.blood_type }}</p>
                                </div>
                            </div>

                            <div>
                                <Label>ID National</Label>
                                <Input v-model="editForm.national_id" />
                                <p v-if="editForm.errors.national_id" class="mt-1 text-sm text-destructive">{{ editForm.errors.national_id }}</p>
                            </div>

                            <div>
                                <Label>Adresse</Label>
                                <Textarea v-model="editForm.address" rows="2" />
                            </div>

                            <div>
                                <Label>Médecin Traitant</Label>
                                <Select v-model:modelValue="editForm.primary_doctor_id">
                                    <SelectTrigger>
                                        <SelectValue placeholder="Aucun médecin assigné" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="doctor in doctors" :key="doctor.id" :value="String(doctor.id)">
                                            Dr. {{ doctor.name }} - {{ doctor.specialization }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <p v-if="editForm.errors.primary_doctor_id" class="mt-1 text-sm text-destructive">
                                    {{ editForm.errors.primary_doctor_id }}
                                </p>
                            </div>
                        </div>

                        <!-- Step 2: Emergency Contact -->
                        <div v-if="editSteps.currentStep.value === 2" class="space-y-4">
                            <h3 class="text-lg font-semibold">Contact d'Urgence</h3>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <Label>Nom du Contact</Label>
                                    <Input v-model="editForm.emergency_contact_name" />
                                </div>
                                <div>
                                    <Label>Téléphone du Contact</Label>
                                    <Input v-model="editForm.emergency_contact_phone" />
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Medical Information -->
                        <div v-if="editSteps.currentStep.value === 3" class="space-y-4">
                            <h3 class="text-lg font-semibold">Informations Médicales</h3>

                            <div>
                                <Label>Allergies</Label>
                                <Textarea v-model="editForm.allergies" rows="2" />
                            </div>

                            <div>
                                <Label>Maladies Chroniques</Label>
                                <Textarea v-model="editForm.chronic_diseases" rows="2" />
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="flex justify-between gap-2 border-t pt-4">
                        <Button v-if="!editSteps.isFirstStep.value" @click="editSteps.previousStep" variant="outline" :disabled="editForm.processing">
                            <ChevronLeft class="mr-2 h-4 w-4" />
                            Précédent
                        </Button>
                        <Button v-else @click="showEditModal = false" variant="outline" :disabled="editForm.processing"> Annuler </Button>

                        <Button v-if="!editSteps.isLastStep.value" @click="editSteps.nextStep" :disabled="editForm.processing">
                            Suivant
                            <ChevronRight class="ml-2 h-4 w-4" />
                        </Button>
                        <Button v-else @click="updatePatient" :disabled="editForm.processing">
                            <span v-if="editForm.processing">Enregistrement en cours...</span>
                            <span v-else>Enregistrer</span>
                        </Button>
                    </div>
                </DialogScrollContentFullWidth>
            </Dialog>

            <!-- View Modal -->
            <Dialog v-model:open="showViewModal">
                <DialogScrollContentFullWidth class="max-w-3xl">
                    <DialogHeader>
                        <DialogTitle>Dossier Patient</DialogTitle>
                    </DialogHeader>
                    <div v-if="selectedPatient" class="space-y-6">
                        <!-- Header -->
                        <div class="flex items-center gap-6 rounded-lg bg-gradient-to-br from-blue-50 to-purple-50 p-4">
                            <Avatar class="h-24 w-24">
                                <AvatarFallback class="bg-gradient-to-br from-blue-500 to-purple-600 text-2xl text-white">
                                    {{ getInitials(selectedPatient) }}
                                </AvatarFallback>
                            </Avatar>
                            <div class="flex-1">
                                <h3 class="text-2xl font-bold">{{ selectedPatient.first_name }} {{ selectedPatient.last_name }}</h3>
                                <div class="mt-2 flex items-center gap-4">
                                    <Badge :class="getGenderColor(selectedPatient.gender)">
                                        {{ getGenderLabel(selectedPatient.gender) }}
                                    </Badge>
                                    <span class="flex items-center gap-1 text-sm text-muted-foreground">
                                        <Calendar class="h-3 w-3" />
                                        {{ calculateAge(selectedPatient.date_of_birth) }} ans
                                    </span>
                                    <Badge v-if="selectedPatient.blood_type" variant="outline" class="border-red-300 text-red-600">
                                        <Droplet class="mr-1 h-3 w-3" />
                                        {{ selectedPatient.blood_type }}
                                    </Badge>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Info -->
                        <div class="space-y-3">
                            <h4 class="text-lg font-semibold">Coordonnées</h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="flex items-center gap-2">
                                    <Mail class="h-4 w-4 text-muted-foreground" />
                                    <span class="text-sm">{{ selectedPatient.user?.email }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <Phone class="h-4 w-4 text-muted-foreground" />
                                    <span class="text-sm">{{ selectedPatient.phone }}</span>
                                </div>
                            </div>
                            <div v-if="selectedPatient.address" class="flex items-start gap-2">
                                <MapPin class="mt-1 h-4 w-4 text-muted-foreground" />
                                <span class="text-sm">{{ selectedPatient.address }}</span>
                            </div>
                            <div v-if="selectedPatient.national_id" class="text-sm">
                                <strong>ID National:</strong> {{ selectedPatient.national_id }}
                            </div>
                        </div>

                        <!-- Emergency Contact -->
                        <div v-if="selectedPatient.emergency_contact_name" class="space-y-3">
                            <h4 class="flex items-center gap-2 text-lg font-semibold">
                                <AlertCircle class="h-5 w-5 text-orange-500" />
                                Contact d'Urgence
                            </h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <Label class="text-muted-foreground">Nom</Label>
                                    <p class="font-medium">{{ selectedPatient.emergency_contact_name }}</p>
                                </div>
                                <div>
                                    <Label class="text-muted-foreground">Téléphone</Label>
                                    <p class="font-medium">{{ selectedPatient.emergency_contact_phone }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Medical Information -->
                        <div v-if="selectedPatient.allergies || selectedPatient.chronic_diseases" class="space-y-3">
                            <h4 class="flex items-center gap-2 text-lg font-semibold">
                                <Heart class="h-5 w-5 text-red-500" />
                                Informations Médicales
                            </h4>

                            <div
                                v-if="selectedPatient.allergies"
                                class="rounded-lg border border-orange-200 bg-orange-50 p-4 dark:border-orange-800 dark:bg-orange-950"
                            >
                                <Label class="font-semibold text-orange-800 dark:text-orange-200">Allergies</Label>
                                <p class="mt-2 text-sm">{{ selectedPatient.allergies }}</p>
                            </div>

                            <div
                                v-if="selectedPatient.chronic_diseases"
                                class="rounded-lg border border-red-200 bg-red-50 p-4 dark:border-red-800 dark:bg-red-950"
                            >
                                <Label class="font-semibold text-red-800 dark:text-red-200">Maladies Chroniques</Label>
                                <p class="mt-2 text-sm">{{ selectedPatient.chronic_diseases }}</p>
                            </div>
                        </div>
                    </div>
                </DialogScrollContentFullWidth>
            </Dialog>

            <!-- Import Dialog -->
            <Dialog v-model:open="showImportDialog">
                <DialogContent class="sm:max-w-[500px]">
                    <DialogHeader>
                        <DialogTitle>{{ t('ui.admin.common.import_export.import_patients_title') }}</DialogTitle>
                        <DialogDescription>{{ t('ui.admin.common.import_export.import_description_patients') }}</DialogDescription>
                    </DialogHeader>

                    <div class="space-y-4 py-4">
                        <div class="space-y-2">
                            <Label for="import-file">{{ t('ui.admin.common.import_export.file_label') }}</Label>
                            <Input id="import-file" type="file" accept=".xlsx,.csv,.xls" @change="handleFileChange" class="cursor-pointer" />
                            <p class="text-sm text-muted-foreground">{{ t('ui.admin.common.import_export.file_formats') }}</p>
                        </div>

                        <div class="rounded-lg bg-blue-50 p-3 dark:bg-blue-950">
                            <p class="text-sm text-blue-900 dark:text-blue-100">
                                <strong>{{ t('ui.admin.common.import_export.template_section_title') }}</strong>
                                {{ t('ui.admin.common.import_export.template_section_description') }}
                            </p>
                            <Button @click="downloadTemplate" variant="outline" size="sm" class="mt-2">
                                <Download class="mr-2 h-3 w-3" />
                                {{ t('ui.admin.common.import_export.download_template') }}
                            </Button>
                        </div>

                        <div class="rounded-lg bg-orange-50 p-3 dark:bg-orange-950">
                            <div class="flex gap-2">
                                <AlertCircle class="h-5 w-5 text-orange-600" />
                                <div class="text-sm text-orange-900 dark:text-orange-100">
                                    <p class="font-medium">{{ t('ui.admin.common.import_export.warning_title') }}</p>
                                    <ul class="ml-4 mt-1 list-disc space-y-1">
                                        <li>{{ t('ui.admin.common.import_export.warning_duplicates') }}</li>
                                        <li>{{ t('ui.admin.common.import_export.warning_errors') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <DialogFooter>
                        <Button variant="outline" @click="showImportDialog = false">{{ t('ui.admin.common.import_export.cancel') }}</Button>
                        <Button @click="importData" :disabled="!importFile || isImporting">
                            <Upload class="mr-2 h-4 w-4" />
                            {{
                                isImporting ? t('ui.admin.common.import_export.import_in_progress') : t('ui.admin.common.import_export.import_button')
                            }}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>
