<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { useQueryFilters } from '@/composables/features/useQueryFilters_EXAMPLE';
import { computed } from 'vue';

interface Props {
    patients: {
        data: any[];
        links: any[];
        meta: any;
    };
    doctors: Array<{ id: number; name: string }>;
    filters: {
        search?: string;
        gender?: string;
        blood_type?: string;
        primary_doctor_id?: number;
    };
}

const props = defineProps<Props>();

// Utilisation du composable de filtres
const { filters, applyFilters, resetFilters, setFilter, sortBy } = useQueryFilters(props.filters);

const genderOptions = [
    { value: 'male', label: 'Homme' },
    { value: 'female', label: 'Femme' },
    { value: 'other', label: 'Autre' },
];

const bloodTypeOptions = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

const hasActiveFilters = computed(() => {
    return Object.keys(filters.value).length > 0;
});
</script>

<template>
    <div class="space-y-4">
        <!-- Barre de filtres -->
        <div class="flex items-end gap-4">
            <!-- Recherche -->
            <div class="flex-1">
                <label class="text-sm font-medium">Recherche</label>
                <Input v-model="filters.search" placeholder="Nom, email, téléphone, ID national..." class="w-full" />
            </div>

            <!-- Filtre Genre -->
            <div class="w-48">
                <label class="text-sm font-medium">Genre</label>
                <Select v-model="filters.gender" @update:model-value="applyFilters()">
                    <SelectTrigger>
                        <SelectValue placeholder="Tous" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="">Tous</SelectItem>
                        <SelectItem v-for="option in genderOptions" :key="option.value" :value="option.value">
                            {{ option.label }}
                        </SelectItem>
                    </SelectContent>
                </Select>
            </div>

            <!-- Filtre Groupe sanguin -->
            <div class="w-32">
                <label class="text-sm font-medium">Groupe sanguin</label>
                <Select v-model="filters.blood_type" @update:model-value="applyFilters()">
                    <SelectTrigger>
                        <SelectValue placeholder="Tous" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="">Tous</SelectItem>
                        <SelectItem v-for="bloodType in bloodTypeOptions" :key="bloodType" :value="bloodType">
                            {{ bloodType }}
                        </SelectItem>
                    </SelectContent>
                </Select>
            </div>

            <!-- Filtre Médecin -->
            <div class="w-48">
                <label class="text-sm font-medium">Médecin</label>
                <Select v-model="filters.primary_doctor_id" @update:model-value="applyFilters()">
                    <SelectTrigger>
                        <SelectValue placeholder="Tous" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="">Tous</SelectItem>
                        <SelectItem v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                            {{ doctor.name }}
                        </SelectItem>
                    </SelectContent>
                </Select>
            </div>

            <!-- Bouton Reset -->
            <Button v-if="hasActiveFilters" variant="outline" @click="resetFilters()"> Réinitialiser </Button>
        </div>

        <!-- Table avec tri -->
        <table class="w-full">
            <thead>
                <tr>
                    <th class="cursor-pointer hover:bg-gray-100" @click="sortBy('first_name')">
                        Nom
                        <span v-if="filters.sort === 'first_name'">↑</span>
                        <span v-else-if="filters.sort === '-first_name'">↓</span>
                    </th>
                    <th class="cursor-pointer hover:bg-gray-100" @click="sortBy('date_of_birth')">
                        Date de naissance
                        <span v-if="filters.sort === 'date_of_birth'">↑</span>
                        <span v-else-if="filters.sort === '-date_of_birth'">↓</span>
                    </th>
                    <!-- ... autres colonnes ... -->
                </tr>
            </thead>
            <tbody>
                <tr v-for="patient in patients.data" :key="patient.id">
                    <!-- ... contenu du tableau ... -->
                </tr>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="flex items-center justify-between">
            <div>Affichage de {{ patients.meta.from }} à {{ patients.meta.to }} sur {{ patients.meta.total }} résultats</div>
            <!-- ... liens de pagination ... -->
        </div>
    </div>
</template>
