<script setup>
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
    Users,
    Plus,
    Trash2,
    Edit,
    Search,
    Filter,
    Eye,
    Mail,
    Phone,
    MapPin,
    Calendar,
    Droplet,
    AlertCircle,
    UserPlus,
    Heart
} from 'lucide-vue-next'

const props = defineProps({
    patients: Object,
    filters: Object,
})

const showCreateModal = ref(false)
const showEditModal = ref(false)
const showViewModal = ref(false)
const selectedPatient = ref(null)

// Form data
const createForm = ref({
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
})

const editForm = ref({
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
})

const filterForm = ref({
    search: props.filters?.search || '',
    gender: props.filters?.gender || '',
    blood_type: props.filters?.blood_type || '',
})

const bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']

// Create patient
const createPatient = async () => {
    try {
        await axios.post(route('admin.patients.store'), createForm.value)
        showCreateModal.value = false
        router.reload()
        resetCreateForm()
    } catch (error) {
        console.error('Error creating patient:', error)
    }
}

// Update patient
const openEditModal = (patient) => {
    selectedPatient.value = patient
    editForm.value = {
        email: patient.user?.email || '',
        first_name: patient.first_name,
        last_name: patient.last_name,
        phone: patient.phone,
        date_of_birth: patient.date_of_birth,
        gender: patient.gender,
        national_id: patient.national_id || '',
        blood_type: patient.blood_type || '',
        address: patient.address || '',
        emergency_contact_name: patient.emergency_contact_name || '',
        emergency_contact_phone: patient.emergency_contact_phone || '',
        allergies: patient.allergies || '',
        chronic_diseases: patient.chronic_diseases || '',
    }
    showEditModal.value = true
}

const updatePatient = async () => {
    try {
        await axios.put(route('admin.patients.update', selectedPatient.value.id), editForm.value)
        showEditModal.value = false
        router.reload()
    } catch (error) {
        console.error('Error updating patient:', error)
    }
}

// Delete patient
const deletePatient = async (id) => {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce patient ?')) return

    try {
        await axios.delete(route('admin.patients.destroy', id))
        router.reload()
    } catch (error) {
        console.error('Error deleting patient:', error)
    }
}

// View patient details
const viewPatient = (patient) => {
    selectedPatient.value = patient
    showViewModal.value = true
}

// Apply filters
const applyFilters = () => {
    router.get(route('admin.patients.index'), filterForm.value, {
        preserveState: true,
    })
}

const resetFilters = () => {
    filterForm.value = {
        search: '',
        gender: '',
        blood_type: '',
    }
    router.get(route('admin.patients.index'))
}

const resetCreateForm = () => {
    createForm.value = {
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
    }
}

const getInitials = (patient) => {
    return `${patient.first_name?.[0] || ''}${patient.last_name?.[0] || ''}`.toUpperCase()
}

const getGenderLabel = (gender) => {
    const labels = {
        'male': 'Homme',
        'female': 'Femme',
        'other': 'Autre'
    }
    return labels[gender] || gender
}

const getGenderColor = (gender) => {
    const colors = {
        'male': 'bg-blue-100 text-blue-800',
        'female': 'bg-pink-100 text-pink-800',
        'other': 'bg-purple-100 text-purple-800'
    }
    return colors[gender] || 'bg-gray-100 text-gray-800'
}

const calculateAge = (dob) => {
    const today = new Date()
    const birthDate = new Date(dob)
    let age = today.getFullYear() - birthDate.getFullYear()
    const monthDiff = today.getMonth() - birthDate.getMonth()
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--
    }
    return age
}
</script>

<template>
    <AppLayout>
        <div class="p-6 space-y-6">
            <!-- Header -->
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold flex items-center gap-3">
                        <Users class="w-8 h-8 text-primary" />
                        Gestion des Patients
                    </h1>
                    <p class="text-muted-foreground mt-1">Gérez les dossiers patients du cabinet médical</p>
                </div>
                <Button @click="showCreateModal = true" size="lg">
                    <UserPlus class="w-5 h-5 mr-2" />
                    Nouveau Patient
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
                                    placeholder="Nom, email, téléphone, ID national..."
                                    class="pl-10"
                                />
                            </div>
                        </div>
                        <div class="flex-1">
                            <Label>Genre</Label>
                            <select v-model="filterForm.gender" class="w-full border rounded-md px-3 py-2">
                                <option value="">Tous</option>
                                <option value="male">Homme</option>
                                <option value="female">Femme</option>
                                <option value="other">Autre</option>
                            </select>
                        </div>
                        <div class="flex-1">
                            <Label>Groupe Sanguin</Label>
                            <select v-model="filterForm.blood_type" class="w-full border rounded-md px-3 py-2">
                                <option value="">Tous</option>
                                <option v-for="type in bloodTypes" :key="type" :value="type">
                                    {{ type }}
                                </option>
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

            <!-- Patients Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <Card v-for="patient in patients.data" :key="patient.id" class="hover:shadow-lg transition-shadow">
                    <CardHeader>
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-4">
                                <Avatar class="w-16 h-16">
                                    <AvatarFallback class="bg-gradient-to-br from-blue-500 to-purple-600 text-white">
                                        {{ getInitials(patient) }}
                                    </AvatarFallback>
                                </Avatar>
                                <div>
                                    <CardTitle class="text-lg">
                                        {{ patient.first_name }} {{ patient.last_name }}
                                    </CardTitle>
                                    <CardDescription class="flex items-center gap-2 mt-1">
                                        <Calendar class="w-3 h-3" />
                                        {{ calculateAge(patient.date_of_birth) }} ans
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
                            <Mail class="w-4 h-4" />
                            <span class="truncate">{{ patient.user?.email }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-muted-foreground">
                            <Phone class="w-4 h-4" />
                            <span>{{ patient.phone }}</span>
                        </div>
                        <div v-if="patient.blood_type" class="flex items-center gap-2">
                            <Droplet class="w-4 h-4 text-red-500" />
                            <Badge variant="outline" class="text-red-600 border-red-300">
                                {{ patient.blood_type }}
                            </Badge>
                        </div>
                        <div v-if="patient.allergies || patient.chronic_diseases" class="flex items-center gap-2">
                            <AlertCircle class="w-4 h-4 text-orange-500" />
                            <span class="text-xs text-orange-600">Informations médicales</span>
                        </div>

                        <div class="flex gap-2 pt-3">
                            <Button @click="viewPatient(patient)" size="sm" variant="outline" class="flex-1">
                                <Eye class="w-4 h-4 mr-1" />
                                Dossier
                            </Button>
                            <Button @click="openEditModal(patient)" size="sm" variant="outline">
                                <Edit class="w-4 h-4" />
                            </Button>
                            <Button @click="deletePatient(patient.id)" size="sm" variant="destructive">
                                <Trash2 class="w-4 h-4" />
                            </Button>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Pagination -->
            <div v-if="patients.data.length > 0" class="flex justify-between items-center">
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
                    <Users class="w-16 h-16 mx-auto text-muted-foreground mb-4" />
                    <h3 class="text-lg font-semibold mb-2">Aucun patient trouvé</h3>
                    <p class="text-muted-foreground mb-4">Commencez par ajouter un nouveau patient</p>
                    <Button @click="showCreateModal = true">
                        <UserPlus class="w-4 h-4 mr-2" />
                        Ajouter un Patient
                    </Button>
                </CardContent>
            </Card>

            <!-- Create Modal -->
            <Dialog v-model:open="showCreateModal">
                <DialogContent class="max-w-3xl max-h-[90vh] overflow-y-auto">
                    <DialogHeader>
                        <DialogTitle>Créer un Nouveau Patient</DialogTitle>
                        <DialogDescription>Ajoutez un nouveau patient au système</DialogDescription>
                    </DialogHeader>
                    <div class="space-y-6 py-4">
                        <!-- Personal Information -->
                        <div class="space-y-4">
                            <h3 class="font-semibold text-lg flex items-center gap-2">
                                <Users class="w-5 h-5" />
                                Informations Personnelles
                            </h3>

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

                            <div class="grid grid-cols-3 gap-4">
                                <div>
                                    <Label>Téléphone *</Label>
                                    <Input v-model="createForm.phone" required />
                                </div>
                                <div>
                                    <Label>Date de Naissance *</Label>
                                    <Input v-model="createForm.date_of_birth" type="date" required />
                                </div>
                                <div>
                                    <Label>Genre *</Label>
                                    <select v-model="createForm.gender" required class="w-full border rounded-md px-3 py-2">
                                        <option value="">Sélectionner</option>
                                        <option value="male">Homme</option>
                                        <option value="female">Femme</option>
                                        <option value="other">Autre</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <Label>ID National</Label>
                                    <Input v-model="createForm.national_id" />
                                </div>
                                <div>
                                    <Label>Groupe Sanguin</Label>
                                    <select v-model="createForm.blood_type" class="w-full border rounded-md px-3 py-2">
                                        <option value="">Sélectionner</option>
                                        <option v-for="type in bloodTypes" :key="type" :value="type">
                                            {{ type }}
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <Label>Adresse</Label>
                                <Textarea v-model="createForm.address" rows="2" />
                            </div>
                        </div>

                        <!-- Emergency Contact -->
                        <div class="space-y-4">
                            <h3 class="font-semibold text-lg flex items-center gap-2">
                                <Phone class="w-5 h-5" />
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

                        <!-- Medical Information -->
                        <div class="space-y-4">
                            <h3 class="font-semibold text-lg flex items-center gap-2">
                                <Heart class="w-5 h-5" />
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
                    <div class="flex justify-end gap-2">
                        <Button @click="showCreateModal = false" variant="outline">Annuler</Button>
                        <Button @click="createPatient">Créer</Button>
                    </div>
                </DialogContent>
            </Dialog>

            <!-- Edit Modal -->
            <Dialog v-model:open="showEditModal">
                <DialogContent class="max-w-3xl max-h-[90vh] overflow-y-auto">
                    <DialogHeader>
                        <DialogTitle>Modifier le Patient</DialogTitle>
                    </DialogHeader>
                    <div v-if="selectedPatient" class="space-y-6 py-4">
                        <!-- Personal Information -->
                        <div class="space-y-4">
                            <h3 class="font-semibold text-lg">Informations Personnelles</h3>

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

                            <div class="grid grid-cols-3 gap-4">
                                <div>
                                    <Label>Date de Naissance</Label>
                                    <Input v-model="editForm.date_of_birth" type="date" />
                                </div>
                                <div>
                                    <Label>Genre</Label>
                                    <select v-model="editForm.gender" class="w-full border rounded-md px-3 py-2">
                                        <option value="male">Homme</option>
                                        <option value="female">Femme</option>
                                        <option value="other">Autre</option>
                                    </select>
                                </div>
                                <div>
                                    <Label>Groupe Sanguin</Label>
                                    <select v-model="editForm.blood_type" class="w-full border rounded-md px-3 py-2">
                                        <option value="">Sélectionner</option>
                                        <option v-for="type in bloodTypes" :key="type" :value="type">
                                            {{ type }}
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <Label>ID National</Label>
                                <Input v-model="editForm.national_id" />
                            </div>

                            <div>
                                <Label>Adresse</Label>
                                <Textarea v-model="editForm.address" rows="2" />
                            </div>
                        </div>

                        <!-- Emergency Contact -->
                        <div class="space-y-4">
                            <h3 class="font-semibold text-lg">Contact d'Urgence</h3>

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

                        <!-- Medical Information -->
                        <div class="space-y-4">
                            <h3 class="font-semibold text-lg">Informations Médicales</h3>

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
                    <div class="flex justify-end gap-2">
                        <Button @click="showEditModal = false" variant="outline">Annuler</Button>
                        <Button @click="updatePatient">Enregistrer</Button>
                    </div>
                </DialogContent>
            </Dialog>

            <!-- View Modal -->
            <Dialog v-model:open="showViewModal">
                <DialogContent class="max-w-3xl max-h-[90vh] overflow-y-auto">
                    <DialogHeader>
                        <DialogTitle>Dossier Patient</DialogTitle>
                    </DialogHeader>
                    <div v-if="selectedPatient" class="space-y-6">
                        <!-- Header -->
                        <div class="flex items-center gap-6 p-4 bg-gradient-to-br from-blue-50 to-purple-50 rounded-lg">
                            <Avatar class="w-24 h-24">
                                <AvatarFallback class="bg-gradient-to-br from-blue-500 to-purple-600 text-white text-2xl">
                                    {{ getInitials(selectedPatient) }}
                                </AvatarFallback>
                            </Avatar>
                            <div class="flex-1">
                                <h3 class="text-2xl font-bold">
                                    {{ selectedPatient.first_name }} {{ selectedPatient.last_name }}
                                </h3>
                                <div class="flex items-center gap-4 mt-2">
                                    <Badge :class="getGenderColor(selectedPatient.gender)">
                                        {{ getGenderLabel(selectedPatient.gender) }}
                                    </Badge>
                                    <span class="text-sm text-muted-foreground flex items-center gap-1">
                                        <Calendar class="w-3 h-3" />
                                        {{ calculateAge(selectedPatient.date_of_birth) }} ans
                                    </span>
                                    <Badge v-if="selectedPatient.blood_type" variant="outline" class="text-red-600 border-red-300">
                                        <Droplet class="w-3 h-3 mr-1" />
                                        {{ selectedPatient.blood_type }}
                                    </Badge>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Info -->
                        <div class="space-y-3">
                            <h4 class="font-semibold text-lg">Coordonnées</h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="flex items-center gap-2">
                                    <Mail class="w-4 h-4 text-muted-foreground" />
                                    <span class="text-sm">{{ selectedPatient.user?.email }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <Phone class="w-4 h-4 text-muted-foreground" />
                                    <span class="text-sm">{{ selectedPatient.phone }}</span>
                                </div>
                            </div>
                            <div v-if="selectedPatient.address" class="flex items-start gap-2">
                                <MapPin class="w-4 h-4 text-muted-foreground mt-1" />
                                <span class="text-sm">{{ selectedPatient.address }}</span>
                            </div>
                            <div v-if="selectedPatient.national_id" class="text-sm">
                                <strong>ID National:</strong> {{ selectedPatient.national_id }}
                            </div>
                        </div>

                        <!-- Emergency Contact -->
                        <div v-if="selectedPatient.emergency_contact_name" class="space-y-3">
                            <h4 class="font-semibold text-lg flex items-center gap-2">
                                <AlertCircle class="w-5 h-5 text-orange-500" />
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
                            <h4 class="font-semibold text-lg flex items-center gap-2">
                                <Heart class="w-5 h-5 text-red-500" />
                                Informations Médicales
                            </h4>

                            <div v-if="selectedPatient.allergies" class="p-4 bg-orange-50 border border-orange-200 rounded-lg">
                                <Label class="text-orange-800 font-semibold">Allergies</Label>
                                <p class="mt-2 text-sm">{{ selectedPatient.allergies }}</p>
                            </div>

                            <div v-if="selectedPatient.chronic_diseases" class="p-4 bg-red-50 border border-red-200 rounded-lg">
                                <Label class="text-red-800 font-semibold">Maladies Chroniques</Label>
                                <p class="mt-2 text-sm">{{ selectedPatient.chronic_diseases }}</p>
                            </div>
                        </div>
                    </div>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>
