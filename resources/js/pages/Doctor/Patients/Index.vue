<script setup>
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useI18n } from '@/composables/features/useI18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { Activity, Calendar, Eye, FileText, Filter, Mail, Phone, Search, Users } from 'lucide-vue-next';
import { ref } from 'vue';

const { t } = useI18n();

const props = defineProps({
    patients: Object,
    filters: Object,
    statistics: Object,
});

const filterForm = ref({
    search: props.filters?.search || '',
    gender: props.filters?.gender || '',
    age_min: props.filters?.age_min || '',
    age_max: props.filters?.age_max || '',
});

// Apply filters
const applyFilters = () => {
    router.get(route('doctor.patients.index'), filterForm.value, {
        preserveState: true,
    });
};

const resetFilters = () => {
    filterForm.value = {
        search: '',
        gender: '',
        age_min: '',
        age_max: '',
    };
    router.get(route('doctor.patients.index'));
};

const viewPatient = (patient) => {
    router.visit(route('doctor.patients.show', patient.id));
};

const getInitials = (patient) => {
    return `${patient.first_name?.[0] || ''}${patient.last_name?.[0] || ''}`.toUpperCase();
};

const calculateAge = (dateOfBirth) => {
    if (!dateOfBirth) return 'N/A';
    const today = new Date();
    const birthDate = new Date(dateOfBirth);
    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDiff = today.getMonth() - birthDate.getMonth();
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    return age;
};

const getGenderBadgeVariant = (gender) => {
    return gender === 'male' ? 'default' : gender === 'female' ? 'secondary' : 'outline';
};

const getGenderLabel = (gender) => {
    return gender === 'male' ? t('ui.doctor.male') : gender === 'female' ? t('ui.doctor.female') : t('ui.doctor.other');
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
                        {{ t('ui.doctor.my_patients') }}
                    </h1>
                    <p class="mt-1 text-muted-foreground">{{ t('ui.doctor.manage_patients') }}</p>
                </div>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <Card>
                    <CardContent class="pt-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-muted-foreground">{{ $t('ui.dashboard.total_patients') }}</p>
                                <p class="text-3xl font-bold">{{ statistics.total_patients }}</p>
                            </div>
                            <Users class="h-12 w-12 text-primary opacity-20" />
                        </div>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="pt-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-muted-foreground">{{ $t('ui.dashboard.new_this_month') }}</p>
                                <p class="text-3xl font-bold">{{ statistics.new_this_month }}</p>
                            </div>
                            <Activity class="h-12 w-12 text-green-500 opacity-20" />
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Filters -->
            <Card>
                <CardContent class="pt-6">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                        <div class="md:col-span-2">
                            <Label>{{ t('ui.admin.common.search') }}</Label>
                            <div class="relative">
                                <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                                <Input
                                    v-model="filterForm.search"
                                    :placeholder="t('ui.doctor.search_placeholder')"
                                    class="pl-10"
                                    @keyup.enter="applyFilters"
                                />
                            </div>
                        </div>
                        <div>
                            <Label>{{ t('ui.doctor.filter_by_gender') }}</Label>
                            <select v-model="filterForm.gender" class="w-full rounded-md border bg-white px-3 py-2 dark:bg-gray-800">
                                <option value="">{{ t('ui.doctor.all_genders') }}</option>
                                <option value="male">{{ t('ui.doctor.male') }}</option>
                                <option value="female">{{ t('ui.doctor.female') }}</option>
                                <option value="other">{{ t('ui.doctor.other') }}</option>
                            </select>
                        </div>
                        <div class="flex items-end gap-2">
                            <Button @click="applyFilters" class="flex-1">
                                <Filter class="mr-2 h-4 w-4" />
                                {{ t('ui.actions.filter') }}
                            </Button>
                            <Button @click="resetFilters" variant="outline"> {{ t('ui.admin.common.reset') }} </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Patients Grid -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                <Card
                    v-for="patient in patients.data"
                    :key="patient.id"
                    class="cursor-pointer transition-shadow hover:shadow-lg"
                    @click="viewPatient(patient)"
                >
                    <CardHeader>
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-4">
                                <Avatar class="h-16 w-16">
                                    <AvatarImage :src="patient.profile_photo_url" :alt="patient.first_name" />
                                    <AvatarFallback>{{ getInitials(patient) }}</AvatarFallback>
                                </Avatar>
                                <div>
                                    <CardTitle class="text-lg"> {{ patient.first_name }} {{ patient.last_name }} </CardTitle>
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
                            <Calendar class="h-4 w-4" />
                            <span>{{ calculateAge(patient.date_of_birth) }} ans</span>
                        </div>
                        <div v-if="patient.email" class="flex items-center gap-2 text-sm text-muted-foreground">
                            <Mail class="h-4 w-4" />
                            <span class="truncate">{{ patient.email }}</span>
                        </div>
                        <div v-if="patient.phone" class="flex items-center gap-2 text-sm text-muted-foreground">
                            <Phone class="h-4 w-4" />
                            <span>{{ patient.phone }}</span>
                        </div>

                        <!-- Statistics -->
                        <div class="grid grid-cols-2 gap-2 border-t pt-3 text-sm">
                            <div class="flex items-center gap-2">
                                <Calendar class="h-4 w-4 text-primary" />
                                <span class="font-semibold">{{ patient.appointments_count }}</span>
                                <span class="text-muted-foreground">{{ $t('ui.admin.appointments.appt_abbrev') }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <FileText class="h-4 w-4 text-primary" />
                                <span class="font-semibold">{{ patient.medical_records_count }}</span>
                                <span class="text-muted-foreground">Dossiers</span>
                            </div>
                        </div>

                        <div class="pt-3">
                            <Button @click.stop="viewPatient(patient)" size="sm" class="w-full">
                                <Eye class="mr-2 h-4 w-4" />
                                Voir le profil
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
                    <p class="text-muted-foreground">Vous n'avez pas encore de patients ou aucun patient ne correspond aux filtres.</p>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
