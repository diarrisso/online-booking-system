<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Badge } from '@/components/ui/badge'
import { Avatar, AvatarImage, AvatarFallback } from '@/components/ui/avatar'
import { Card, CardHeader, CardTitle, CardDescription, CardContent } from '@/components/ui/card'
import {
    Users,
    Search,
    Filter,
    Eye,
    Mail,
    Phone,
    Calendar,
    FileText,
    Activity,
    User
} from 'lucide-vue-next'

const props = defineProps({
    patients: Object,
    filters: Object,
    statistics: Object,
})

const filterForm = ref({
    search: props.filters?.search || '',
    gender: props.filters?.gender || '',
    age_min: props.filters?.age_min || '',
    age_max: props.filters?.age_max || '',
})

// Apply filters
const applyFilters = () => {
    router.get(route('doctor.patients.index'), filterForm.value, {
        preserveState: true,
    })
}

const resetFilters = () => {
    filterForm.value = {
        search: '',
        gender: '',
        age_min: '',
        age_max: '',
    }
    router.get(route('doctor.patients.index'))
}

const viewPatient = (patient) => {
    router.visit(route('doctor.patients.show', patient.id))
}

const getInitials = (patient) => {
    return `${patient.first_name?.[0] || ''}${patient.last_name?.[0] || ''}`.toUpperCase()
}

const calculateAge = (dateOfBirth) => {
    if (!dateOfBirth) return 'N/A'
    const today = new Date()
    const birthDate = new Date(dateOfBirth)
    let age = today.getFullYear() - birthDate.getFullYear()
    const monthDiff = today.getMonth() - birthDate.getMonth()
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--
    }
    return age
}

const getGenderBadgeVariant = (gender) => {
    return gender === 'male' ? 'default' : gender === 'female' ? 'secondary' : 'outline'
}

const getGenderLabel = (gender) => {
    return gender === 'male' ? 'Homme' : gender === 'female' ? 'Femme' : 'Autre'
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
                        Mes Patients
                    </h1>
                    <p class="text-muted-foreground mt-1">Gérez les patients que vous suivez</p>
                </div>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <Card>
                    <CardContent class="pt-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-muted-foreground">Total Patients</p>
                                <p class="text-3xl font-bold">{{ statistics.total_patients }}</p>
                            </div>
                            <Users class="w-12 h-12 text-primary opacity-20" />
                        </div>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="pt-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-muted-foreground">Nouveaux ce mois</p>
                                <p class="text-3xl font-bold">{{ statistics.new_this_month }}</p>
                            </div>
                            <Activity class="w-12 h-12 text-green-500 opacity-20" />
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Filters -->
            <Card>
                <CardContent class="pt-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="md:col-span-2">
                            <Label>Rechercher</Label>
                            <div class="relative">
                                <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground" />
                                <Input
                                    v-model="filterForm.search"
                                    placeholder="Nom, prénom, téléphone, email..."
                                    class="pl-10"
                                    @keyup.enter="applyFilters"
                                />
                            </div>
                        </div>
                        <div>
                            <Label>Genre</Label>
                            <select v-model="filterForm.gender" class="w-full border rounded-md px-3 py-2 bg-white dark:bg-gray-800">
                                <option value="">Tous</option>
                                <option value="male">Homme</option>
                                <option value="female">Femme</option>
                                <option value="other">Autre</option>
                            </select>
                        </div>
                        <div class="flex items-end gap-2">
                            <Button @click="applyFilters" class="flex-1">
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
                <Card
                    v-for="patient in patients.data"
                    :key="patient.id"
                    class="hover:shadow-lg transition-shadow cursor-pointer"
                    @click="viewPatient(patient)"
                >
                    <CardHeader>
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-4">
                                <Avatar class="w-16 h-16">
                                    <AvatarImage :src="patient.profile_photo_url" :alt="patient.first_name" />
                                    <AvatarFallback>{{ getInitials(patient) }}</AvatarFallback>
                                </Avatar>
                                <div>
                                    <CardTitle class="text-lg">
                                        {{ patient.first_name }} {{ patient.last_name }}
                                    </CardTitle>
                                    <CardDescription>
                                        <Badge :variant="getGenderBadgeVariant(patient.gender)" class="mt-1">
                                            {{ getGenderLabel(patient.gender) }}
                                        </Badge>
                                    </CardDescription>
                                </div>
                            </div>
                        </div>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div class="flex items-center gap-2 text-sm text-muted-foreground">
                            <Calendar class="w-4 h-4" />
                            <span>{{ calculateAge(patient.date_of_birth) }} ans</span>
                        </div>
                        <div v-if="patient.email" class="flex items-center gap-2 text-sm text-muted-foreground">
                            <Mail class="w-4 h-4" />
                            <span class="truncate">{{ patient.email }}</span>
                        </div>
                        <div v-if="patient.phone" class="flex items-center gap-2 text-sm text-muted-foreground">
                            <Phone class="w-4 h-4" />
                            <span>{{ patient.phone }}</span>
                        </div>

                        <!-- Statistics -->
                        <div class="pt-3 border-t grid grid-cols-2 gap-2 text-sm">
                            <div class="flex items-center gap-2">
                                <Calendar class="w-4 h-4 text-primary" />
                                <span class="font-semibold">{{ patient.appointments_count }}</span>
                                <span class="text-muted-foreground">RDV</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <FileText class="w-4 h-4 text-primary" />
                                <span class="font-semibold">{{ patient.medical_records_count }}</span>
                                <span class="text-muted-foreground">Dossiers</span>
                            </div>
                        </div>

                        <div class="pt-3">
                            <Button @click.stop="viewPatient(patient)" size="sm" class="w-full">
                                <Eye class="w-4 h-4 mr-2" />
                                Voir le profil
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
                    <p class="text-muted-foreground">Vous n'avez pas encore de patients ou aucun patient ne correspond aux filtres.</p>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
