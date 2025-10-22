<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { Plus, Search, Filter, Eye, CheckCircle, XCircle, Clock, FileText } from 'lucide-vue-next';

interface IntakeForm {
    id: number;
    first_name: string;
    last_name: string;
    email: string | null;
    phone: string;
    status: 'pending' | 'reviewed' | 'approved' | 'rejected';
    is_completed: boolean;
    created_at: string;
    patient: any | null;
    reviewer: any | null;
}

interface Props {
    forms: {
        data: IntakeForm[];
        links: any[];
        meta: any;
    };
    filters: {
        status?: string;
        is_completed?: boolean;
        show_all?: boolean;
    };
    stats: {
        pending: number;
        total_today: number;
        approved_this_week: number;
    };
}

const props = defineProps<Props>();

const searchQuery = ref('');
const statusFilter = ref(props.filters.status || 'all');

const getStatusBadge = (status: string) => {
    const variants = {
        pending: { variant: 'warning', label: 'En attente', icon: Clock },
        reviewed: { variant: 'secondary', label: 'Révisé', icon: Eye },
        approved: { variant: 'success', label: 'Approuvé', icon: CheckCircle },
        rejected: { variant: 'destructive', label: 'Rejeté', icon: XCircle },
    };
    return variants[status as keyof typeof variants] || variants.pending;
};

const applyFilters = () => {
    router.get(route('admin.intake-forms.index'), {
        status: statusFilter.value !== 'all' ? statusFilter.value : undefined,
        show_all: statusFilter.value === 'all' ? true : undefined,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const viewForm = (formId: number) => {
    router.visit(route('admin.intake-forms.show', formId));
};

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('fr-FR', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Formulaires d'Admission" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">
                        Formulaires d'Admission
                    </h1>
                    <p class="text-muted-foreground mt-2">
                        Gérez les formulaires d'admission des nouveaux patients
                    </p>
                </div>

                <Button @click="router.visit(route('admin.intake-forms.create'))">
                    <Plus class="mr-2 h-4 w-4" />
                    Nouveau Formulaire
                </Button>
            </div>

            <!-- Statistics Cards -->
            <div class="grid gap-4 md:grid-cols-3">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">
                            En Attente de Révision
                        </CardTitle>
                        <Clock class="h-4 w-4 text-orange-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.pending }}</div>
                        <p class="text-xs text-muted-foreground">
                            Nécessitent votre attention
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">
                            Reçus Aujourd'hui
                        </CardTitle>
                        <FileText class="h-4 w-4 text-blue-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_today }}</div>
                        <p class="text-xs text-muted-foreground">
                            Nouveaux formulaires
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">
                            Approuvés cette Semaine
                        </CardTitle>
                        <CheckCircle class="h-4 w-4 text-green-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.approved_this_week }}</div>
                        <p class="text-xs text-muted-foreground">
                            Patients créés
                        </p>
                    </CardContent>
                </Card>
            </div>

            <!-- Filters -->
            <Card>
                <CardHeader>
                    <CardTitle class="text-lg">Filtres</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="flex gap-4 flex-wrap">
                        <div class="flex-1 min-w-[200px]">
                            <label class="text-sm font-medium mb-2 block">Statut</label>
                            <Select v-model="statusFilter" @update:model-value="applyFilters">
                                <SelectTrigger>
                                    <SelectValue placeholder="Tous les statuts" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="all">Tous les statuts</SelectItem>
                                    <SelectItem value="pending">En attente</SelectItem>
                                    <SelectItem value="reviewed">Révisés</SelectItem>
                                    <SelectItem value="approved">Approuvés</SelectItem>
                                    <SelectItem value="rejected">Rejetés</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <div class="flex-1 min-w-[200px]">
                            <label class="text-sm font-medium mb-2 block">Recherche</label>
                            <div class="relative">
                                <Search class="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />
                                <Input
                                    v-model="searchQuery"
                                    placeholder="Nom, email, téléphone..."
                                    class="pl-9"
                                />
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Forms Table -->
            <Card>
                <CardHeader>
                    <CardTitle>Liste des Formulaires</CardTitle>
                    <CardDescription>
                        {{ forms.meta.total }} formulaire(s) au total
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="rounded-md border">
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>Patient</TableHead>
                                    <TableHead>Contact</TableHead>
                                    <TableHead>Statut</TableHead>
                                    <TableHead>Complété</TableHead>
                                    <TableHead>Date</TableHead>
                                    <TableHead class="text-right">Actions</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow v-if="forms.data.length === 0">
                                    <TableCell colspan="6" class="text-center text-muted-foreground py-8">
                                        Aucun formulaire trouvé
                                    </TableCell>
                                </TableRow>
                                <TableRow
                                    v-for="form in forms.data"
                                    :key="form.id"
                                    class="cursor-pointer hover:bg-muted/50"
                                    @click="viewForm(form.id)"
                                >
                                    <TableCell class="font-medium">
                                        <div>
                                            {{ form.first_name }} {{ form.last_name }}
                                        </div>
                                        <div v-if="form.patient" class="text-xs text-muted-foreground">
                                            Patient créé #{{ form.patient.id }}
                                        </div>
                                    </TableCell>
                                    <TableCell>
                                        <div class="text-sm">
                                            <div v-if="form.email" class="flex items-center gap-1">
                                                <span class="text-muted-foreground">✉</span>
                                                {{ form.email }}
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <span class="text-muted-foreground">📱</span>
                                                {{ form.phone }}
                                            </div>
                                        </div>
                                    </TableCell>
                                    <TableCell>
                                        <Badge :variant="getStatusBadge(form.status).variant as any">
                                            <component
                                                :is="getStatusBadge(form.status).icon"
                                                class="mr-1 h-3 w-3"
                                            />
                                            {{ getStatusBadge(form.status).label }}
                                        </Badge>
                                    </TableCell>
                                    <TableCell>
                                        <Badge :variant="form.is_completed ? 'success' : 'secondary'">
                                            {{ form.is_completed ? 'Oui' : 'Non' }}
                                        </Badge>
                                    </TableCell>
                                    <TableCell class="text-sm text-muted-foreground">
                                        {{ formatDate(form.created_at) }}
                                    </TableCell>
                                    <TableCell class="text-right">
                                        <Button
                                            variant="ghost"
                                            size="sm"
                                            @click.stop="viewForm(form.id)"
                                        >
                                            <Eye class="h-4 w-4" />
                                        </Button>
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>

                    <!-- Pagination -->
                    <div v-if="forms.links.length > 3" class="flex items-center justify-center gap-2 mt-4">
                        <Button
                            v-for="link in forms.links"
                            :key="link.label"
                            :variant="link.active ? 'default' : 'outline'"
                            size="sm"
                            :disabled="!link.url"
                            @click="router.visit(link.url)"
                            v-html="link.label"
                        />
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
