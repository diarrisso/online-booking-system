<script setup>
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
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
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { useDataExportImport } from '@/composables/features/useDataExportImport';
import { useI18n } from '@/composables/features/useI18n';
import { useQueryFilters } from '@/composables/features/useQueryFilters';
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import {
    AlertCircle,
    Download,
    Edit,
    Eye,
    FileDown,
    FileUp,
    Mail,
    Phone,
    Plus,
    Search,
    Stethoscope,
    Trash2,
    Upload,
    UserCheck,
    UserX,
    X,
} from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps({
    doctors: Object,
    specializations: Array,
    filters: Object,
});

const showCreateModal = ref(false);
const showEditModal = ref(false);
const showViewModal = ref(false);
const selectedDoctor = ref(null);
const photoPreview = ref(null);

// i18n translation
const { t } = useI18n();

// Export/Import functionality
const { exportData, handleFileChange, importData, downloadTemplate, importFile, isImporting, showImportDialog } = useDataExportImport('doctors');

// Form data
const createForm = ref({
    email: '',
    password: '',
    first_name: '',
    last_name: '',
    phone: '',
    specialization_id: '',
    license_number: '',
    bio: '',
    consultation_fee: '',
    profile_photo: null,
});

const editForm = ref({
    email: '',
    first_name: '',
    last_name: '',
    phone: '',
    specialization_id: '',
    license_number: '',
    bio: '',
    consultation_fee: '',
    profile_photo: null,
    is_active: true,
});

// Query filters with Spatie QueryBuilder integration
const {
    filters: filterForm,
    isLoading,
    activeFiltersCount,
    hasActiveFilters,
    applyFilters,
    resetFilters,
} = useQueryFilters({
    defaultPerPage: 20,
    defaultSort: '-created_at',
});

// Create doctor
const createDoctor = async () => {
    try {
        const formData = new FormData();
        Object.keys(createForm.value).forEach((key) => {
            if (createForm.value[key] !== null && createForm.value[key] !== '') {
                formData.append(key, createForm.value[key]);
            }
        });

        await axios.post(route('admin.doctors.store'), formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });
        showCreateModal.value = false;
        router.reload();
        resetCreateForm();
    } catch (error) {
        console.error('Error creating doctor:', error);
    }
};

// Update doctor
const openEditModal = (doctor) => {
    selectedDoctor.value = doctor;
    editForm.value = {
        email: doctor.user?.email || '',
        first_name: doctor.first_name,
        last_name: doctor.last_name,
        phone: doctor.phone,
        specialization_id: doctor.specialization_id,
        license_number: doctor.license_number || '',
        bio: doctor.bio || '',
        consultation_fee: doctor.consultation_fee || '',
        profile_photo: null,
        is_active: doctor.user?.is_active ?? true,
    };
    photoPreview.value = doctor.profile_photo_url;
    showEditModal.value = true;
};

const updateDoctor = async () => {
    try {
        const formData = new FormData();
        Object.keys(editForm.value).forEach((key) => {
            if (editForm.value[key] !== null && editForm.value[key] !== '') {
                formData.append(key, editForm.value[key]);
            }
        });
        formData.append('_method', 'PUT');

        await axios.post(route('admin.doctors.update', selectedDoctor.value.id), formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });
        showEditModal.value = false;
        router.reload();
    } catch (error) {
        console.error('Error updating doctor:', error);
    }
};

// Delete doctor
const deleteDoctor = async (id) => {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce médecin ?')) return;

    try {
        await axios.delete(route('admin.doctors.destroy', id));
        router.reload();
    } catch (error) {
        console.error('Error deleting doctor:', error);
    }
};

// View doctor details
const viewDoctor = (doctor) => {
    selectedDoctor.value = doctor;
    showViewModal.value = true;
};

// Handle photo upload
const handlePhotoChange = (event, formType) => {
    const file = event.target.files[0];
    if (file) {
        if (formType === 'create') {
            createForm.value.profile_photo = file;
        } else {
            editForm.value.profile_photo = file;
        }

        // Preview
        const reader = new FileReader();
        reader.onload = (e) => {
            photoPreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const removePhoto = () => {
    photoPreview.value = null;
    createForm.value.profile_photo = null;
    editForm.value.profile_photo = null;
};

const resetCreateForm = () => {
    createForm.value = {
        email: '',
        password: '',
        first_name: '',
        last_name: '',
        phone: '',
        specialization_id: '',
        license_number: '',
        bio: '',
        consultation_fee: '',
        profile_photo: null,
    };
    photoPreview.value = null;
};

const getInitials = (doctor) => {
    // Try display_name first
    if (doctor.display_name) {
        const parts = doctor.display_name.split(' ');
        if (parts.length >= 2) {
            return `${parts[0][0]}${parts[1][0]}`.toUpperCase();
        }
        return doctor.display_name.substring(0, 2).toUpperCase();
    }

    // Fallback to first_name + last_name
    const first = doctor.first_name?.[0] || '';
    const last = doctor.last_name?.[0] || '';
    const initials = `${first}${last}`.toUpperCase();

    return initials || 'DR';
};
</script>

<template>
    <AppLayout>
        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="flex items-center gap-3 text-3xl font-bold">
                        <Stethoscope class="h-8 w-8 text-primary" />
                        Gestion des Médecins
                    </h1>
                    <p class="mt-1 text-muted-foreground">Gérez les médecins du cabinet médical</p>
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
                        <Plus class="mr-2 h-5 w-5" />
                        Nouveau Médecin
                    </Button>
                </div>
            </div>

            <!-- Filters -->
            <Card>
                <CardContent class="pt-6">
                    <div class="flex items-end gap-4">
                        <div class="flex-1">
                            <Label>Rechercher</Label>
                            <div class="relative">
                                <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                                <Input
                                    v-model="filterForm.search"
                                    placeholder="Nom, email, téléphone..."
                                    class="border-gray-300 bg-white pl-10 text-gray-900 placeholder:text-gray-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                                />
                            </div>
                        </div>
                        <div class="flex-1">
                            <Label>Spécialité</Label>
                            <select v-model="filterForm.specialization_id" class="w-full rounded-md border px-3 py-2">
                                <option value="">Toutes les spécialités</option>
                                <option v-for="spec in specializations" :key="spec.id" :value="spec.id">
                                    {{ spec.name }}
                                </option>
                            </select>
                        </div>
                        <div class="flex-1">
                            <Label>Statut</Label>
                            <select v-model="filterForm.is_active" class="w-full rounded-md border px-3 py-2">
                                <option value="">Tous</option>
                                <option value="1">Actif</option>
                                <option value="0">Inactif</option>
                            </select>
                        </div>
                        <div class="flex items-center gap-2">
                            <Button v-if="hasActiveFilters" @click="resetFilters" variant="outline" class="text-red-600 hover:text-red-700">
                                <X class="mr-2 h-4 w-4" />
                                Reset ({{ activeFiltersCount }})
                            </Button>
                            <!-- Loading indicator -->
                            <div v-if="isLoading" class="flex items-center">
                                <div class="h-4 w-4 animate-spin rounded-full border-2 border-primary border-t-transparent"></div>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Doctors Grid -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                <Card v-for="doctor in doctors.data" :key="doctor.id" class="transition-shadow hover:shadow-lg">
                    <CardHeader>
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-4">
                                <Avatar class="h-16 w-16">
                                    <AvatarImage :src="doctor.profile_photo_url" :alt="doctor.first_name" />
                                    <AvatarFallback>{{ getInitials(doctor) }}</AvatarFallback>
                                </Avatar>
                                <div>
                                    <CardTitle class="text-lg">
                                        Dr. {{ doctor.display_name || `${doctor.first_name || ''} ${doctor.last_name || ''}`.trim() || 'Médecin' }}
                                    </CardTitle>
                                    <CardDescription>{{
                                        doctor.specialization?.name || doctor.specialty || 'Spécialité non définie'
                                    }}</CardDescription>
                                </div>
                            </div>
                            <Badge :variant="doctor.user?.is_active ? 'default' : 'secondary'">
                                <UserCheck v-if="doctor.user?.is_active" class="mr-1 h-3 w-3" />
                                <UserX v-else class="mr-1 h-3 w-3" />
                                {{ doctor.user?.is_active ? 'Actif' : 'Inactif' }}
                            </Badge>
                        </div>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div class="flex items-center gap-2 text-sm text-muted-foreground">
                            <Mail class="h-4 w-4" />
                            <span>{{ doctor.user?.email }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-muted-foreground">
                            <Phone class="h-4 w-4" />
                            <span>{{ doctor.phone }}</span>
                        </div>
                        <div v-if="doctor.consultation_fee" class="text-sm font-semibold text-primary">
                            Consultation: {{ doctor.consultation_fee }}€
                        </div>

                        <div class="flex gap-2 pt-3">
                            <Button @click="viewDoctor(doctor)" size="sm" variant="outline" class="flex-1">
                                <Eye class="mr-1 h-4 w-4" />
                                Voir
                            </Button>
                            <Button @click="openEditModal(doctor)" size="sm" variant="outline">
                                <Edit class="h-4 w-4" />
                            </Button>
                            <Button @click="deleteDoctor(doctor.id)" size="sm" variant="destructive">
                                <Trash2 class="h-4 w-4" />
                            </Button>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Pagination -->
            <div v-if="doctors.data.length > 0" class="flex items-center justify-between">
                <div class="text-sm text-muted-foreground">Affichage de {{ doctors.from }} à {{ doctors.to }} sur {{ doctors.total }} médecins</div>
                <div class="flex gap-2">
                    <Button
                        v-for="link in doctors.links"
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
            <Card v-if="doctors.data.length === 0">
                <CardContent class="py-12 text-center">
                    <Stethoscope class="mx-auto mb-4 h-16 w-16 text-muted-foreground" />
                    <h3 class="mb-2 text-lg font-semibold">Aucun médecin trouvé</h3>
                    <p class="mb-4 text-muted-foreground">Commencez par ajouter un nouveau médecin</p>
                    <Button @click="showCreateModal = true">
                        <Plus class="mr-2 h-4 w-4" />
                        Ajouter un Médecin
                    </Button>
                </CardContent>
            </Card>

            <!-- Create Modal -->
            <Dialog v-model:open="showCreateModal">
                <DialogScrollContentFullWidth class="max-w-2xl">
                    <DialogHeader>
                        <DialogTitle>Créer un Nouveau Médecin</DialogTitle>
                        <DialogDescription>Ajoutez un nouveau médecin au cabinet médical</DialogDescription>
                    </DialogHeader>
                    <div class="space-y-4 py-4">
                        <!-- Photo -->
                        <div>
                            <Label>Photo de Profil</Label>
                            <div class="mt-2 flex items-center gap-4">
                                <Avatar class="h-20 w-20">
                                    <AvatarImage v-if="photoPreview" :src="photoPreview" />
                                    <AvatarFallback><Upload class="h-8 w-8" /></AvatarFallback>
                                </Avatar>
                                <div class="flex-1">
                                    <input
                                        type="file"
                                        @change="handlePhotoChange($event, 'create')"
                                        accept="image/*"
                                        class="hidden"
                                        id="photo-upload-create"
                                    />
                                    <div class="flex gap-2">
                                        <Button as="label" for="photo-upload-create" variant="outline" size="sm">
                                            <Upload class="mr-2 h-4 w-4" />
                                            Choisir une photo
                                        </Button>
                                        <Button v-if="photoPreview" @click="removePhoto" variant="destructive" size="sm">
                                            <X class="h-4 w-4" />
                                        </Button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label>Prénom *</Label>
                                <Input v-model="createForm.first_name" required />
                            </div>
                            <div>
                                <Label>Nom *</Label>
                                <Input v-model="createForm.last_name" required />
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label>Email *</Label>
                                <Input v-model="createForm.email" type="email" required />
                            </div>
                            <div>
                                <Label>Mot de Passe *</Label>
                                <Input v-model="createForm.password" type="password" required />
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label>Téléphone *</Label>
                                <Input v-model="createForm.phone" required />
                            </div>
                            <div>
                                <Label>Spécialité *</Label>
                                <Select v-model="createForm.specialization_id" required>
                                    <SelectTrigger>
                                        <SelectValue placeholder="Sélectionner une spécialité" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="spec in specializations" :key="spec.id" :value="spec.id.toString()">
                                            {{ spec.name }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label>Numéro de Licence</Label>
                                <Input v-model="createForm.license_number" />
                            </div>
                            <div>
                                <Label>Tarif Consultation (€)</Label>
                                <Input v-model="createForm.consultation_fee" type="number" step="0.01" />
                            </div>
                        </div>

                        <div>
                            <Label>Biographie</Label>
                            <Textarea v-model="createForm.bio" rows="3" />
                        </div>
                    </div>
                    <DialogFooter>
                        <Button @click="showCreateModal = false" variant="outline">Annuler</Button>
                        <Button @click="createDoctor">Créer</Button>
                    </DialogFooter>
                </DialogScrollContentFullWidth>
            </Dialog>

            <!-- Edit Modal -->
            <Dialog v-model:open="showEditModal">
                <DialogScrollContentFullWidth class="max-w-2xl">
                    <DialogHeader>
                        <DialogTitle>Modifier le Médecin</DialogTitle>
                    </DialogHeader>
                    <div v-if="selectedDoctor" class="space-y-4 py-4">
                        <!-- Photo -->
                        <div>
                            <Label>Photo de Profil</Label>
                            <div class="mt-2 flex items-center gap-4">
                                <Avatar class="h-20 w-20">
                                    <AvatarImage v-if="photoPreview" :src="photoPreview" />
                                    <AvatarFallback>{{ getInitials(selectedDoctor) }}</AvatarFallback>
                                </Avatar>
                                <div class="flex-1">
                                    <input
                                        type="file"
                                        @change="handlePhotoChange($event, 'edit')"
                                        accept="image/*"
                                        class="hidden"
                                        id="photo-upload-edit"
                                    />
                                    <div class="flex gap-2">
                                        <Button as="label" for="photo-upload-edit" variant="outline" size="sm">
                                            <Upload class="mr-2 h-4 w-4" />
                                            Changer la photo
                                        </Button>
                                        <Button v-if="photoPreview" @click="removePhoto" variant="destructive" size="sm">
                                            <X class="h-4 w-4" />
                                        </Button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label>Prénom</Label>
                                <Input v-model="editForm.first_name" />
                            </div>
                            <div>
                                <Label>Nom</Label>
                                <Input v-model="editForm.last_name" />
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label>Email</Label>
                                <Input v-model="editForm.email" type="email" />
                            </div>
                            <div>
                                <Label>Téléphone</Label>
                                <Input v-model="editForm.phone" />
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label>Spécialité</Label>
                                <Select v-model="editForm.specialization_id">
                                    <SelectTrigger>
                                        <SelectValue placeholder="Sélectionner une spécialité" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="spec in specializations" :key="spec.id" :value="spec.id.toString()">
                                            {{ spec.name }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                            <div>
                                <Label>Tarif Consultation (€)</Label>
                                <Input v-model="editForm.consultation_fee" type="number" step="0.01" />
                            </div>
                        </div>

                        <div>
                            <Label>Numéro de Licence</Label>
                            <Input v-model="editForm.license_number" />
                        </div>

                        <div>
                            <Label>Biographie</Label>
                            <Textarea v-model="editForm.bio" rows="3" />
                        </div>

                        <div class="flex items-center gap-2">
                            <input v-model="editForm.is_active" type="checkbox" id="edit-active" class="rounded" />
                            <Label for="edit-active">Compte actif</Label>
                        </div>
                    </div>
                    <DialogFooter>
                        <Button @click="showEditModal = false" variant="outline">Annuler</Button>
                        <Button @click="updateDoctor">Enregistrer</Button>
                    </DialogFooter>
                </DialogScrollContentFullWidth>
            </Dialog>

            <!-- View Modal -->
            <Dialog v-model:open="showViewModal">
                <DialogScrollContentFullWidth class="max-w-2xl">
                    <DialogHeader>
                        <DialogTitle>Détails du Médecin</DialogTitle>
                    </DialogHeader>
                    <div v-if="selectedDoctor" class="space-y-6">
                        <div class="flex items-center gap-6">
                            <Avatar class="h-24 w-24">
                                <AvatarImage :src="selectedDoctor.profile_photo_url" />
                                <AvatarFallback>{{ getInitials(selectedDoctor) }}</AvatarFallback>
                            </Avatar>
                            <div>
                                <h3 class="text-2xl font-bold">
                                    Dr.
                                    {{
                                        selectedDoctor.display_name ||
                                        `${selectedDoctor.first_name || ''} ${selectedDoctor.last_name || ''}`.trim() ||
                                        'Médecin'
                                    }}
                                </h3>
                                <p class="text-muted-foreground">
                                    {{ selectedDoctor.specialization?.name || selectedDoctor.specialty || 'Spécialité non définie' }}
                                </p>
                                <Badge :variant="selectedDoctor.user?.is_active ? 'default' : 'secondary'" class="mt-2">
                                    {{ selectedDoctor.user?.is_active ? 'Actif' : 'Inactif' }}
                                </Badge>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label class="text-muted-foreground">Email</Label>
                                <p class="font-medium">{{ selectedDoctor.user?.email }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">Téléphone</Label>
                                <p class="font-medium">{{ selectedDoctor.phone }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">Numéro de Licence</Label>
                                <p class="font-medium">{{ selectedDoctor.license_number || 'N/A' }}</p>
                            </div>
                            <div>
                                <Label class="text-muted-foreground">Tarif Consultation</Label>
                                <p class="font-medium">{{ selectedDoctor.consultation_fee }}€</p>
                            </div>
                        </div>

                        <div v-if="selectedDoctor.bio">
                            <Label class="text-muted-foreground">Biographie</Label>
                            <p class="mt-2">{{ selectedDoctor.bio }}</p>
                        </div>
                    </div>
                </DialogScrollContentFullWidth>
            </Dialog>

            <!-- Import Dialog -->
            <Dialog v-model:open="showImportDialog">
                <DialogContent class="sm:max-w-[500px]">
                    <DialogHeader>
                        <DialogTitle>{{ t('ui.admin.common.import_export.import_doctors_title') }}</DialogTitle>
                        <DialogDescription>{{ t('ui.admin.common.import_export.import_description_doctors') }}</DialogDescription>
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
                            <FileUp class="mr-2 h-4 w-4" />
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
