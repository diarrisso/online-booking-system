<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { Avatar, AvatarImage, AvatarFallback } from '@/components/ui/avatar'
import { Card, CardHeader, CardTitle, CardDescription, CardContent } from '@/components/ui/card'
// Tabs component removed - using simple button navigation instead
import {
    ArrowLeft,
    User,
    Mail,
    Phone,
    MapPin,
    Calendar,
    Droplet,
    AlertCircle,
    Heart,
    FileText,
    Pill,
    ClipboardList,
    UserPlus,
    Shield,
    Activity
} from 'lucide-vue-next'

const props = defineProps({
    patient: Object,
    statistics: Object,
})

const activeTab = ref('appointments')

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

const getGenderLabel = (gender) => {
    return gender === 'male' ? 'Homme' : gender === 'female' ? 'Femme' : 'Autre'
}

const formatDate = (date) => {
    if (!date) return 'N/A'
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    })
}

const formatDateTime = (date) => {
    if (!date) return 'N/A'
    return new Date(date).toLocaleString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    })
}

const getStatusBadgeVariant = (status) => {
    const variants = {
        confirmed: 'default',
        completed: 'default',
        cancelled: 'destructive',
        pending: 'secondary',
        no_show: 'destructive'
    }
    return variants[status] || 'outline'
}

const getStatusLabel = (status) => {
    const labels = {
        confirmed: 'Confirmé',
        completed: 'Complété',
        cancelled: 'Annulé',
        pending: 'En attente',
        no_show: 'Absent'
    }
    return labels[status] || status
}

const goBack = () => {
    router.visit(route('doctor.patients.index'))
}
</script>

<template>
    <AppLayout>
        <div class="p-6 space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Button @click="goBack" variant="outline" size="icon">
                    <ArrowLeft class="w-4 h-4" />
                </Button>
                <div class="flex-1">
                    <h1 class="text-3xl font-bold flex items-center gap-3">
                        <User class="w-8 h-8 text-primary" />
                        Profil du Patient
                    </h1>
                    <p class="text-muted-foreground mt-1">Dossier médical complet</p>
                </div>
            </div>

            <!-- Patient Info Card -->
            <Card>
                <CardContent class="pt-6">
                    <div class="flex items-start gap-6">
                        <Avatar class="w-24 h-24">
                            <AvatarImage :src="patient.profile_photo_url" :alt="patient.first_name" />
                            <AvatarFallback>{{ getInitials(patient) }}</AvatarFallback>
                        </Avatar>
                        <div class="flex-1">
                            <h2 class="text-2xl font-bold">{{ patient.first_name }} {{ patient.last_name }}</h2>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                                <div class="flex items-center gap-2 text-sm">
                                    <Calendar class="w-4 h-4 text-muted-foreground" />
                                    <span>{{ calculateAge(patient.date_of_birth) }} ans ({{ formatDate(patient.date_of_birth) }})</span>
                                </div>
                                <div class="flex items-center gap-2 text-sm">
                                    <User class="w-4 h-4 text-muted-foreground" />
                                    <span>{{ getGenderLabel(patient.gender) }}</span>
                                </div>
                                <div v-if="patient.blood_type" class="flex items-center gap-2 text-sm">
                                    <Droplet class="w-4 h-4 text-red-500" />
                                    <span class="font-semibold">{{ patient.blood_type }}</span>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <div v-if="patient.email" class="flex items-center gap-2 text-sm text-muted-foreground">
                                    <Mail class="w-4 h-4" />
                                    <span>{{ patient.email }}</span>
                                </div>
                                <div v-if="patient.phone" class="flex items-center gap-2 text-sm text-muted-foreground">
                                    <Phone class="w-4 h-4" />
                                    <span>{{ patient.phone }}</span>
                                </div>
                                <div v-if="patient.address" class="flex items-center gap-2 text-sm text-muted-foreground">
                                    <MapPin class="w-4 h-4" />
                                    <span>{{ patient.address }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Statistics -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <Card>
                    <CardContent class="pt-6 text-center">
                        <Calendar class="w-8 h-8 mx-auto text-primary mb-2" />
                        <p class="text-2xl font-bold">{{ statistics.total_appointments }}</p>
                        <p class="text-xs text-muted-foreground">Total RDV</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="pt-6 text-center">
                        <Activity class="w-8 h-8 mx-auto text-green-500 mb-2" />
                        <p class="text-2xl font-bold">{{ statistics.completed_appointments }}</p>
                        <p class="text-xs text-muted-foreground">Complétés</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="pt-6 text-center">
                        <FileText class="w-8 h-8 mx-auto text-blue-500 mb-2" />
                        <p class="text-2xl font-bold">{{ statistics.total_records }}</p>
                        <p class="text-xs text-muted-foreground">Dossiers</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="pt-6 text-center">
                        <Pill class="w-8 h-8 mx-auto text-purple-500 mb-2" />
                        <p class="text-2xl font-bold">{{ statistics.total_prescriptions }}</p>
                        <p class="text-xs text-muted-foreground">Prescriptions</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="pt-6 text-center">
                        <ClipboardList class="w-8 h-8 mx-auto text-orange-500 mb-2" />
                        <p class="text-2xl font-bold">{{ statistics.total_certificates }}</p>
                        <p class="text-xs text-muted-foreground">Certificats</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="pt-6 text-center">
                        <AlertCircle class="w-8 h-8 mx-auto text-red-500 mb-2" />
                        <p class="text-2xl font-bold">{{ statistics.cancelled_appointments }}</p>
                        <p class="text-xs text-muted-foreground">Annulés</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Tabs Navigation -->
            <div class="border-b">
                <div class="flex gap-4 overflow-x-auto">
                    <Button
                        @click="activeTab = 'appointments'"
                        :variant="activeTab === 'appointments' ? 'default' : 'ghost'"
                        class="rounded-b-none"
                    >
                        Rendez-vous
                    </Button>
                    <Button
                        @click="activeTab = 'records'"
                        :variant="activeTab === 'records' ? 'default' : 'ghost'"
                        class="rounded-b-none"
                    >
                        Dossiers Médicaux
                    </Button>
                    <Button
                        @click="activeTab = 'prescriptions'"
                        :variant="activeTab === 'prescriptions' ? 'default' : 'ghost'"
                        class="rounded-b-none"
                    >
                        Prescriptions
                    </Button>
                    <Button
                        @click="activeTab = 'certificates'"
                        :variant="activeTab === 'certificates' ? 'default' : 'ghost'"
                        class="rounded-b-none"
                    >
                        Certificats
                    </Button>
                    <Button
                        @click="activeTab = 'info'"
                        :variant="activeTab === 'info' ? 'default' : 'ghost'"
                        class="rounded-b-none"
                    >
                        Informations
                    </Button>
                </div>
            </div>

            <!-- Tab Content -->
            <div class="mt-6">
                <!-- Appointments Tab -->
                <div v-if="activeTab === 'appointments'" class="space-y-4">
                    <Card v-for="appointment in patient.appointments" :key="appointment.id">
                        <CardContent class="pt-6">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <Calendar class="w-4 h-4 text-primary" />
                                        <span class="font-semibold">{{ formatDateTime(appointment.appointment_date) }}</span>
                                        <Badge :variant="getStatusBadgeVariant(appointment.status)">
                                            {{ getStatusLabel(appointment.status) }}
                                        </Badge>
                                    </div>
                                    <p v-if="appointment.appointment_type" class="text-sm text-muted-foreground">
                                        {{ appointment.appointment_type.name }}
                                    </p>
                                    <p v-if="appointment.notes" class="text-sm mt-2">{{ appointment.notes }}</p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                    <Card v-if="!patient.appointments || patient.appointments.length === 0">
                        <CardContent class="py-12 text-center">
                            <Calendar class="w-12 h-12 mx-auto text-muted-foreground mb-2" />
                            <p class="text-muted-foreground">Aucun rendez-vous</p>
                        </CardContent>
                    </Card>
                </div>

                <!-- Medical Records Tab -->
                <div v-if="activeTab === 'records'" class="space-y-4">
                    <Card v-for="record in patient.medical_records" :key="record.id">
                        <CardContent class="pt-6">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <FileText class="w-4 h-4 text-blue-500" />
                                        <span class="font-semibold">{{ formatDate(record.record_date) }}</span>
                                    </div>
                                    <p v-if="record.diagnosis" class="text-sm font-medium mt-2">Diagnostic: {{ record.diagnosis }}</p>
                                    <p v-if="record.symptoms" class="text-sm text-muted-foreground mt-1">Symptômes: {{ record.symptoms }}</p>
                                    <p v-if="record.treatment_plan" class="text-sm text-muted-foreground mt-1">Traitement: {{ record.treatment_plan }}</p>
                                    <p v-if="record.notes" class="text-sm mt-2">{{ record.notes }}</p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                    <Card v-if="!patient.medical_records || patient.medical_records.length === 0">
                        <CardContent class="py-12 text-center">
                            <FileText class="w-12 h-12 mx-auto text-muted-foreground mb-2" />
                            <p class="text-muted-foreground">Aucun dossier médical</p>
                        </CardContent>
                    </Card>
                </div>

                <!-- Prescriptions Tab -->
                <div v-if="activeTab === 'prescriptions'" class="space-y-4">
                    <Card v-for="prescription in patient.prescriptions" :key="prescription.id">
                        <CardContent class="pt-6">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <Pill class="w-4 h-4 text-purple-500" />
                                        <span class="font-semibold">{{ formatDate(prescription.prescription_date) }}</span>
                                    </div>
                                    <p v-if="prescription.medications" class="text-sm mt-2">{{ prescription.medications }}</p>
                                    <p v-if="prescription.instructions" class="text-sm text-muted-foreground mt-1">{{ prescription.instructions }}</p>
                                    <p v-if="prescription.duration" class="text-sm text-muted-foreground mt-1">Durée: {{ prescription.duration }}</p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                    <Card v-if="!patient.prescriptions || patient.prescriptions.length === 0">
                        <CardContent class="py-12 text-center">
                            <Pill class="w-12 h-12 mx-auto text-muted-foreground mb-2" />
                            <p class="text-muted-foreground">Aucune prescription</p>
                        </CardContent>
                    </Card>
                </div>

                <!-- Certificates Tab -->
                <div v-if="activeTab === 'certificates'" class="space-y-4">
                    <Card v-for="certificate in patient.certificates" :key="certificate.id">
                        <CardContent class="pt-6">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <ClipboardList class="w-4 h-4 text-orange-500" />
                                        <span class="font-semibold">{{ formatDate(certificate.issue_date) }}</span>
                                    </div>
                                    <p v-if="certificate.type" class="text-sm font-medium mt-2">Type: {{ certificate.type }}</p>
                                    <p v-if="certificate.duration_days" class="text-sm text-muted-foreground mt-1">Durée: {{ certificate.duration_days }} jours</p>
                                    <p v-if="certificate.notes" class="text-sm mt-2">{{ certificate.notes }}</p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                    <Card v-if="!patient.certificates || patient.certificates.length === 0">
                        <CardContent class="py-12 text-center">
                            <ClipboardList class="w-12 h-12 mx-auto text-muted-foreground mb-2" />
                            <p class="text-muted-foreground">Aucun certificat</p>
                        </CardContent>
                    </Card>
                </div>

                <!-- Patient Info Tab -->
                <div v-if="activeTab === 'info'" class="space-y-4">
                    <!-- Medical Information -->
                    <Card>
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <Heart class="w-5 h-5 text-red-500" />
                                Informations Médicales
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div v-if="patient.allergies" class="border-l-4 border-red-500 pl-4">
                                <p class="text-sm font-semibold text-red-600">Allergies</p>
                                <p class="text-sm">{{ patient.allergies }}</p>
                            </div>
                            <div v-if="patient.chronic_diseases" class="border-l-4 border-orange-500 pl-4">
                                <p class="text-sm font-semibold text-orange-600">Maladies Chroniques</p>
                                <p class="text-sm">{{ patient.chronic_diseases }}</p>
                            </div>
                            <div v-if="patient.blood_type">
                                <p class="text-sm font-semibold">Groupe Sanguin</p>
                                <p class="text-sm">{{ patient.blood_type }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Emergency Contact -->
                    <Card v-if="patient.emergency_contact_name || patient.emergency_contact_phone">
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <AlertCircle class="w-5 h-5 text-orange-500" />
                                Contact d'Urgence
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-2">
                            <div v-if="patient.emergency_contact_name">
                                <p class="text-sm font-semibold">Nom</p>
                                <p class="text-sm">{{ patient.emergency_contact_name }}</p>
                            </div>
                            <div v-if="patient.emergency_contact_phone">
                                <p class="text-sm font-semibold">Téléphone</p>
                                <p class="text-sm">{{ patient.emergency_contact_phone }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Insurance -->
                    <Card v-if="patient.insurances && patient.insurances.length > 0">
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <Shield class="w-5 h-5 text-blue-500" />
                                Assurances
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div v-for="insurance in patient.insurances" :key="insurance.id" class="mb-3">
                                <p class="text-sm font-semibold">{{ insurance.name }}</p>
                                <p class="text-sm text-muted-foreground">{{ insurance.policy_number }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Family Members -->
                    <Card v-if="patient.family_members && patient.family_members.length > 0">
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <UserPlus class="w-5 h-5 text-green-500" />
                                Membres de la Famille
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div v-for="member in patient.family_members" :key="member.id" class="mb-3">
                                <p class="text-sm font-semibold">{{ member.first_name }} {{ member.last_name }}</p>
                                <p class="text-sm text-muted-foreground">{{ member.relationship }}</p>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
