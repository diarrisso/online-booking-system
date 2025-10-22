<script setup>
import axios from 'axios'
import { ref, computed } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogDescription } from '@/components/ui/dialog'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Textarea } from '@/components/ui/textarea'
import { Badge } from '@/components/ui/badge'
import { Avatar, AvatarImage, AvatarFallback } from '@/components/ui/avatar'
import { Card, CardHeader, CardTitle, CardDescription, CardContent } from '@/components/ui/card'
import {
    Stethoscope,
    Plus,
    Trash2,
    Edit,
    Search,
    Filter,
    Eye,
    Mail,
    Phone,
    UserCheck,
    UserX,
    Upload,
    X
} from 'lucide-vue-next'

const props = defineProps({
    doctors: Object,
    specializations: Array,
    filters: Object,
})

const showCreateModal = ref(false)
const showEditModal = ref(false)
const showViewModal = ref(false)
const selectedDoctor = ref(null)
const photoPreview = ref(null)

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
})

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
})

const filterForm = ref({
    search: props.filters?.search || '',
    specialization_id: props.filters?.specialization_id || '',
    is_active: props.filters?.is_active || '',
})

// Create doctor
const createDoctor = async () => {
    try {
        const formData = new FormData()
        Object.keys(createForm.value).forEach(key => {
            if (createForm.value[key] !== null && createForm.value[key] !== '') {
                formData.append(key, createForm.value[key])
            }
        })

        await axios.post(route('admin.doctors.store'), formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
        })
        showCreateModal.value = false
        router.reload()
        resetCreateForm()
    } catch (error) {
        console.error('Error creating doctor:', error)
    }
}

// Update doctor
const openEditModal = (doctor) => {
    selectedDoctor.value = doctor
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
    }
    photoPreview.value = doctor.profile_photo_url
    showEditModal.value = true
}

const updateDoctor = async () => {
    try {
        const formData = new FormData()
        Object.keys(editForm.value).forEach(key => {
            if (editForm.value[key] !== null && editForm.value[key] !== '') {
                formData.append(key, editForm.value[key])
            }
        })
        formData.append('_method', 'PUT')

        await axios.post(route('admin.doctors.update', selectedDoctor.value.id), formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
        })
        showEditModal.value = false
        router.reload()
    } catch (error) {
        console.error('Error updating doctor:', error)
    }
}

// Delete doctor
const deleteDoctor = async (id) => {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce médecin ?')) return

    try {
        await axios.delete(route('admin.doctors.destroy', id))
        router.reload()
    } catch (error) {
        console.error('Error deleting doctor:', error)
    }
}

// View doctor details
const viewDoctor = (doctor) => {
    selectedDoctor.value = doctor
    showViewModal.value = true
}

// Handle photo upload
const handlePhotoChange = (event, formType) => {
    const file = event.target.files[0]
    if (file) {
        if (formType === 'create') {
            createForm.value.profile_photo = file
        } else {
            editForm.value.profile_photo = file
        }

        // Preview
        const reader = new FileReader()
        reader.onload = (e) => {
            photoPreview.value = e.target.result
        }
        reader.readAsDataURL(file)
    }
}

const removePhoto = () => {
    photoPreview.value = null
    createForm.value.profile_photo = null
    editForm.value.profile_photo = null
}

// Apply filters
const applyFilters = () => {
    router.get(route('admin.doctors.index'), filterForm.value, {
        preserveState: true,
    })
}

const resetFilters = () => {
    filterForm.value = {
        search: '',
        specialization_id: '',
        is_active: '',
    }
    router.get(route('admin.doctors.index'))
}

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
    }
    photoPreview.value = null
}

const getInitials = (doctor) => {
    // Try display_name first
    if (doctor.display_name) {
        const parts = doctor.display_name.split(' ')
        if (parts.length >= 2) {
            return `${parts[0][0]}${parts[1][0]}`.toUpperCase()
        }
        return doctor.display_name.substring(0, 2).toUpperCase()
    }

    // Fallback to first_name + last_name
    const first = doctor.first_name?.[0] || ''
    const last = doctor.last_name?.[0] || ''
    const initials = `${first}${last}`.toUpperCase()

    return initials || 'DR'
}
</script>

<template>
    <AppLayout>
        <div class="p-6 space-y-6">
            <!-- Header -->
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold flex items-center gap-3">
                        <Stethoscope class="w-8 h-8 text-primary" />
                        Gestion des Médecins
                    </h1>
                    <p class="text-muted-foreground mt-1">Gérez les médecins du cabinet médical</p>
                </div>
                <Button @click="showCreateModal = true" size="lg">
                    <Plus class="w-5 h-5 mr-2" />
                    Nouveau Médecin
                </Button>
            </div>

            <!-- Filters -->
            <Card>
                <CardContent class="pt-6">
                    <div class="flex items-end gap-4">
                        <div class="flex-1">
                            <Label>Rechercher</Label>
                            <div class="relative">
                                <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground" />
                                <Input
                                    v-model="filterForm.search"
                                    placeholder="Nom, email, téléphone..."
                                    class="pl-10 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder:text-gray-500 dark:placeholder:text-gray-400"
                                />
                            </div>
                        </div>
                        <div class="flex-1">
                            <Label>Spécialité</Label>
                            <select v-model="filterForm.specialization_id" class="w-full border rounded-md px-3 py-2">
                                <option value="">Toutes les spécialités</option>
                                <option v-for="spec in specializations" :key="spec.id" :value="spec.id">
                                    {{ spec.name }}
                                </option>
                            </select>
                        </div>
                        <div class="flex-1">
                            <Label>Statut</Label>
                            <select v-model="filterForm.is_active" class="w-full border rounded-md px-3 py-2">
                                <option value="">Tous</option>
                                <option value="1">Actif</option>
                                <option value="0">Inactif</option>
                            </select>
                        </div>
                        <div class="flex gap-2">
                            <Button @click="applyFilters">
                                <Filter class="w-4 h-4 mr-2" />
                                Filtrer
                            </Button>
                            <Button @click="resetFilters" variant="outline">
                                Réinitialiser
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Doctors Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <Card v-for="doctor in doctors.data" :key="doctor.id" class="hover:shadow-lg transition-shadow">
                    <CardHeader>
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-4">
                                <Avatar class="w-16 h-16">
                                    <AvatarImage :src="doctor.profile_photo_url" :alt="doctor.first_name" />
                                    <AvatarFallback>{{ getInitials(doctor) }}</AvatarFallback>
                                </Avatar>
                                <div>
                                    <CardTitle class="text-lg">
                                        Dr. {{ doctor.display_name || `${doctor.first_name || ''} ${doctor.last_name || ''}`.trim() || 'Médecin' }}
                                    </CardTitle>
                                    <CardDescription>{{ doctor.specialization?.name || doctor.specialty || 'Spécialité non définie' }}</CardDescription>
                                </div>
                            </div>
                            <Badge :variant="doctor.user?.is_active ? 'default' : 'secondary'">
                                <UserCheck v-if="doctor.user?.is_active" class="w-3 h-3 mr-1" />
                                <UserX v-else class="w-3 h-3 mr-1" />
                                {{ doctor.user?.is_active ? 'Actif' : 'Inactif' }}
                            </Badge>
                        </div>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div class="flex items-center gap-2 text-sm text-muted-foreground">
                            <Mail class="w-4 h-4" />
                            <span>{{ doctor.user?.email }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-muted-foreground">
                            <Phone class="w-4 h-4" />
                            <span>{{ doctor.phone }}</span>
                        </div>
                        <div v-if="doctor.consultation_fee" class="text-sm font-semibold text-primary">
                            Consultation: {{ doctor.consultation_fee }}€
                        </div>

                        <div class="flex gap-2 pt-3">
                            <Button @click="viewDoctor(doctor)" size="sm" variant="outline" class="flex-1">
                                <Eye class="w-4 h-4 mr-1" />
                                Voir
                            </Button>
                            <Button @click="openEditModal(doctor)" size="sm" variant="outline">
                                <Edit class="w-4 h-4" />
                            </Button>
                            <Button @click="deleteDoctor(doctor.id)" size="sm" variant="destructive">
                                <Trash2 class="w-4 h-4" />
                            </Button>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Pagination -->
            <div v-if="doctors.data.length > 0" class="flex justify-between items-center">
                <div class="text-sm text-muted-foreground">
                    Affichage de {{ doctors.from }} à {{ doctors.to }} sur {{ doctors.total }} médecins
                </div>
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
                    <Stethoscope class="w-16 h-16 mx-auto text-muted-foreground mb-4" />
                    <h3 class="text-lg font-semibold mb-2">Aucun médecin trouvé</h3>
                    <p class="text-muted-foreground mb-4">Commencez par ajouter un nouveau médecin</p>
                    <Button @click="showCreateModal = true">
                        <Plus class="w-4 h-4 mr-2" />
                        Ajouter un Médecin
                    </Button>
                </CardContent>
            </Card>

            <!-- Create Modal -->
            <Dialog v-model:open="showCreateModal">
                <DialogContent class="max-w-2xl max-h-[90vh] overflow-y-auto">
                    <DialogHeader>
                        <DialogTitle>Créer un Nouveau Médecin</DialogTitle>
                        <DialogDescription>Ajoutez un nouveau médecin au cabinet médical</DialogDescription>
                    </DialogHeader>
                    <div class="space-y-4 py-4">
                        <!-- Photo -->
                        <div>
                            <Label>Photo de Profil</Label>
                            <div class="flex items-center gap-4 mt-2">
                                <Avatar class="w-20 h-20">
                                    <AvatarImage v-if="photoPreview" :src="photoPreview" />
                                    <AvatarFallback><Upload class="w-8 h-8" /></AvatarFallback>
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
                                        <Button
                                            as="label"
                                            for="photo-upload-create"
                                            variant="outline"
                                            size="sm"
                                        >
                                            <Upload class="w-4 h-4 mr-2" />
                                            Choisir une photo
                                        </Button>
                                        <Button
                                            v-if="photoPreview"
                                            @click="removePhoto"
                                            variant="destructive"
                                            size="sm"
                                        >
                                            <X class="w-4 h-4" />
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
                                <select v-model="createForm.specialization_id" required class="w-full border rounded-md px-3 py-2">
                                    <option value="">Sélectionner</option>
                                    <option v-for="spec in specializations" :key="spec.id" :value="spec.id">
                                        {{ spec.name }}
                                    </option>
                                </select>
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
                    <div class="flex justify-end gap-2">
                        <Button @click="showCreateModal = false" variant="outline">Annuler</Button>
                        <Button @click="createDoctor">Créer</Button>
                    </div>
                </DialogContent>
            </Dialog>

            <!-- Edit Modal -->
            <Dialog v-model:open="showEditModal">
                <DialogContent class="max-w-2xl max-h-[90vh] overflow-y-auto">
                    <DialogHeader>
                        <DialogTitle>Modifier le Médecin</DialogTitle>
                    </DialogHeader>
                    <div v-if="selectedDoctor" class="space-y-4 py-4">
                        <!-- Photo -->
                        <div>
                            <Label>Photo de Profil</Label>
                            <div class="flex items-center gap-4 mt-2">
                                <Avatar class="w-20 h-20">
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
                                        <Button
                                            as="label"
                                            for="photo-upload-edit"
                                            variant="outline"
                                            size="sm"
                                        >
                                            <Upload class="w-4 h-4 mr-2" />
                                            Changer la photo
                                        </Button>
                                        <Button
                                            v-if="photoPreview"
                                            @click="removePhoto"
                                            variant="destructive"
                                            size="sm"
                                        >
                                            <X class="w-4 h-4" />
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
                                <select v-model="editForm.specialization_id" class="w-full border rounded-md px-3 py-2">
                                    <option v-for="spec in specializations" :key="spec.id" :value="spec.id">
                                        {{ spec.name }}
                                    </option>
                                </select>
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
                    <div class="flex justify-end gap-2">
                        <Button @click="showEditModal = false" variant="outline">Annuler</Button>
                        <Button @click="updateDoctor">Enregistrer</Button>
                    </div>
                </DialogContent>
            </Dialog>

            <!-- View Modal -->
            <Dialog v-model:open="showViewModal">
                <DialogContent class="max-w-2xl">
                    <DialogHeader>
                        <DialogTitle>Détails du Médecin</DialogTitle>
                    </DialogHeader>
                    <div v-if="selectedDoctor" class="space-y-6">
                        <div class="flex items-center gap-6">
                            <Avatar class="w-24 h-24">
                                <AvatarImage :src="selectedDoctor.profile_photo_url" />
                                <AvatarFallback>{{ getInitials(selectedDoctor) }}</AvatarFallback>
                            </Avatar>
                            <div>
                                <h3 class="text-2xl font-bold">
                                    Dr. {{ selectedDoctor.display_name || `${selectedDoctor.first_name || ''} ${selectedDoctor.last_name || ''}`.trim() || 'Médecin' }}
                                </h3>
                                <p class="text-muted-foreground">{{ selectedDoctor.specialization?.name || selectedDoctor.specialty || 'Spécialité non définie' }}</p>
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
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>
