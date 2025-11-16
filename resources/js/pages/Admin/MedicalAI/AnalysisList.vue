<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Eye, Filter, History, Plus, Trash2 } from 'lucide-vue-next';
import { ref, watch } from 'vue';

interface Patient {
    id: number;
    name: string;
}

interface User {
    id: number;
    name: string;
}

interface Analysis {
    id: number;
    patient: Patient | null;
    user: User;
    image_type: string;
    image_type_label: string;
    urgency_level: string | null;
    urgency_level_label: string;
    urgency_level_color: string;
    confidence_score: number | null;
    success: boolean;
    created_at: string;
}

interface ImageType {
    value: string;
    label: string;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface Props {
    analyses: {
        data: Analysis[];
        links: PaginationLink[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    patients: Patient[];
    filters: {
        patient_id?: number;
        image_type?: string;
        urgency_level?: string;
        date_from?: string;
        date_to?: string;
    };
    imageTypes: ImageType[];
}

const props = defineProps<Props>();

const localFilters = ref({
    patient_id: props.filters.patient_id || null,
    image_type: props.filters.image_type || '',
    urgency_level: props.filters.urgency_level || '',
    date_from: props.filters.date_from || '',
    date_to: props.filters.date_to || '',
});

const applyFilters = () => {
    const params: Record<string, any> = {};

    if (localFilters.value.patient_id) params.patient_id = localFilters.value.patient_id;
    if (localFilters.value.image_type) params.image_type = localFilters.value.image_type;
    if (localFilters.value.urgency_level) params.urgency_level = localFilters.value.urgency_level;
    if (localFilters.value.date_from) params.date_from = localFilters.value.date_from;
    if (localFilters.value.date_to) params.date_to = localFilters.value.date_to;

    router.get(route('admin.medical-ai.analyses.list'), params, {
        preserveState: true,
        preserveScroll: true,
    });
};

const resetFilters = () => {
    localFilters.value = {
        patient_id: null,
        image_type: '',
        urgency_level: '',
        date_from: '',
        date_to: '',
    };
    router.get(route('admin.medical-ai.analyses.list'));
};

const deleteAnalysis = (id: number) => {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette analyse ?')) {
        router.delete(route('admin.medical-ai.analyses.destroy', id));
    }
};

const getUrgencyBadgeClass = (color: string) => {
    switch (color) {
        case 'green':
            return 'bg-green-600';
        case 'yellow':
            return 'bg-yellow-600';
        case 'red':
            return 'bg-red-600';
        default:
            return 'bg-gray-600';
    }
};
</script>

<template>
    <Head title="Historique des Analyses" />

    <AppLayout>
        <div class="container mx-auto max-w-7xl space-y-6 p-4 md:p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Historique des Analyses</h1>
                    <p class="text-muted-foreground">Consultez et gérez toutes les analyses d'images médicales</p>
                </div>
                <Link :href="route('admin.medical-ai.image-analysis')">
                    <Button>
                        <Plus class="mr-2 h-4 w-4" />
                        Nouvelle Analyse
                    </Button>
                </Link>
            </div>

            <!-- Filters -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Filter class="h-5 w-5" />
                        Filtres
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3 lg:grid-cols-5">
                        <!-- Patient Filter -->
                        <div class="space-y-2">
                            <Label>Patient</Label>
                            <Select v-model="localFilters.patient_id">
                                <SelectTrigger>
                                    <SelectValue placeholder="Tous les patients" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="patient in patients" :key="patient.id" :value="patient.id">
                                        {{ patient.name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <!-- Image Type Filter -->
                        <div class="space-y-2">
                            <Label>Type d'image</Label>
                            <Select v-model="localFilters.image_type">
                                <SelectTrigger>
                                    <SelectValue placeholder="Tous les types" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="type in imageTypes" :key="type.value" :value="type.value">
                                        {{ type.label }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <!-- Urgency Level Filter -->
                        <div class="space-y-2">
                            <Label>Niveau d'urgence</Label>
                            <Select v-model="localFilters.urgency_level">
                                <SelectTrigger>
                                    <SelectValue placeholder="Tous les niveaux" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="routine">Routine</SelectItem>
                                    <SelectItem value="urgent">Urgent</SelectItem>
                                    <SelectItem value="emergent">Urgence immédiate</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <!-- Date From -->
                        <div class="space-y-2">
                            <Label>Date début</Label>
                            <Input v-model="localFilters.date_from" type="date" />
                        </div>

                        <!-- Date To -->
                        <div class="space-y-2">
                            <Label>Date fin</Label>
                            <Input v-model="localFilters.date_to" type="date" />
                        </div>
                    </div>

                    <div class="mt-4 flex gap-2">
                        <Button @click="applyFilters">Appliquer</Button>
                        <Button variant="outline" @click="resetFilters">Réinitialiser</Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Results Table -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <History class="h-5 w-5" />
                        Analyses ({{ analyses.total }})
                    </CardTitle>
                    <CardDescription>Liste de toutes les analyses effectuées</CardDescription>
                </CardHeader>
                <CardContent>
                    <div v-if="analyses.data.length === 0" class="py-12 text-center text-muted-foreground">
                        <History class="mx-auto h-12 w-12 opacity-50" />
                        <p class="mt-2">Aucune analyse trouvée</p>
                    </div>

                    <div v-else class="overflow-x-auto">
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>Date</TableHead>
                                    <TableHead>Patient</TableHead>
                                    <TableHead>Type</TableHead>
                                    <TableHead>Urgence</TableHead>
                                    <TableHead>Confiance</TableHead>
                                    <TableHead>Analysé par</TableHead>
                                    <TableHead>Statut</TableHead>
                                    <TableHead class="text-right">Actions</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow v-for="analysis in analyses.data" :key="analysis.id">
                                    <TableCell class="font-medium">{{ analysis.created_at }}</TableCell>
                                    <TableCell>
                                        <span v-if="analysis.patient">{{ analysis.patient.name }}</span>
                                        <span v-else class="text-muted-foreground">-</span>
                                    </TableCell>
                                    <TableCell>{{ analysis.image_type_label }}</TableCell>
                                    <TableCell>
                                        <Badge v-if="analysis.urgency_level" :class="getUrgencyBadgeClass(analysis.urgency_level_color)">
                                            {{ analysis.urgency_level_label }}
                                        </Badge>
                                        <span v-else class="text-muted-foreground">-</span>
                                    </TableCell>
                                    <TableCell>
                                        <span v-if="analysis.confidence_score">{{ analysis.confidence_score }}%</span>
                                        <span v-else class="text-muted-foreground">-</span>
                                    </TableCell>
                                    <TableCell>{{ analysis.user.name }}</TableCell>
                                    <TableCell>
                                        <Badge v-if="analysis.success" class="bg-green-600">Succès</Badge>
                                        <Badge v-else variant="destructive">Échec</Badge>
                                    </TableCell>
                                    <TableCell class="text-right">
                                        <div class="flex justify-end gap-2">
                                            <Link :href="route('admin.medical-ai.analyses.show', analysis.id)">
                                                <Button variant="ghost" size="sm">
                                                    <Eye class="h-4 w-4" />
                                                </Button>
                                            </Link>
                                            <Button variant="ghost" size="sm" @click="deleteAnalysis(analysis.id)">
                                                <Trash2 class="h-4 w-4 text-destructive" />
                                            </Button>
                                        </div>
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>

                    <!-- Pagination -->
                    <div v-if="analyses.last_page > 1" class="mt-4 flex justify-center gap-2">
                        <template v-for="link in analyses.links" :key="link.label">
                            <Link
                                v-if="link.url"
                                :href="link.url"
                                :class="[
                                    'rounded px-3 py-1 text-sm',
                                    link.active ? 'bg-primary text-primary-foreground' : 'bg-muted hover:bg-muted/80',
                                ]"
                                v-html="link.label"
                            />
                            <span v-else class="rounded bg-muted px-3 py-1 text-sm opacity-50" v-html="link.label" />
                        </template>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
