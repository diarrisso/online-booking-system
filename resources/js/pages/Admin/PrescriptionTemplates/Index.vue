<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    FileText,
    Search,
    Filter,
    Plus,
    Eye,
    Edit,
    Copy,
    Trash2
} from 'lucide-vue-next';

interface PrescriptionTemplate {
    id: number;
    name: string;
    description?: string;
    category: string;
    prescription_type: string;
    doctor?: {
        user: {
            name: string;
        };
    };
    is_active: boolean;
    is_public: boolean;
    usage_count: number;
    medications: any[];
}

interface Props {
    templates: {
        data: PrescriptionTemplate[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    filters?: {
        search?: string;
        category?: string;
        doctor_id?: number;
        active_only?: boolean;
    };
    doctors?: any[];
}

const props = defineProps<Props>();

const searchQuery = ref(props.filters?.search || '');

const search = () => {
    router.get(route('admin.prescription-templates.index'), {
        search: searchQuery.value
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const viewTemplate = (templateId: number) => {
    router.visit(route('admin.prescription-templates.show', templateId));
};

const editTemplate = (templateId: number) => {
    router.visit(route('admin.prescription-templates.edit', templateId));
};

const useTemplate = (templateId: number) => {
    router.post(route('admin.prescription-templates.use', templateId));
};

const deleteTemplate = (templateId: number, templateName: string) => {
    if (confirm(`Êtes-vous sûr de vouloir supprimer le modèle "${templateName}" ?`)) {
        router.delete(route('admin.prescription-templates.destroy', templateId), {
            preserveScroll: true,
        });
    }
};

const getCategoryLabel = (category: string) => {
    const labels: Record<string, string> = {
        common: 'Commun',
        chronic: 'Chronique',
        seasonal: 'Saisonnier',
        specialty: 'Spécialité',
        other: 'Autre'
    };
    return labels[category] || category;
};

const getTypeLabel = (type: string) => {
    const labels: Record<string, string> = {
        initial: 'Initial',
        chronic: 'Chronique',
        acute: 'Aigu',
        preventive: 'Préventif'
    };
    return labels[type] || type;
};
</script>

<template>
    <Head title="Modèles d'Ordonnances" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Modèles d'Ordonnances</h1>
                    <p class="text-muted-foreground">Gestion des modèles de prescriptions</p>
                </div>
                <Button @click="router.visit(route('admin.prescription-templates.create'))">
                    <Plus class="mr-2 h-4 w-4" />
                    Nouveau Modèle
                </Button>
            </div>

            <!-- Filters -->
            <Card>
                <CardHeader>
                    <CardTitle>Recherche et Filtres</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="flex gap-4">
                        <div class="flex-1">
                            <div class="relative">
                                <Search class="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
                                <Input
                                    v-model="searchQuery"
                                    placeholder="Rechercher un modèle..."
                                    class="pl-8 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder:text-gray-500 dark:placeholder:text-gray-400"
                                    @keyup.enter="search"
                                />
                            </div>
                        </div>
                        <Button @click="search">
                            <Search class="mr-2 h-4 w-4" />
                            Rechercher
                        </Button>
                        <Button variant="outline">
                            <Filter class="mr-2 h-4 w-4" />
                            Filtres Avancés
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Templates List -->
            <Card>
                <CardHeader>
                    <CardTitle>Liste des Modèles</CardTitle>
                    <CardDescription>
                        {{ templates.total }} modèle(s) d'ordonnance
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div
                            v-for="template in templates.data"
                            :key="template.id"
                            class="flex items-center justify-between border rounded-lg p-4 hover:bg-accent transition-colors"
                        >
                            <div class="space-y-1 flex-1">
                                <div class="flex items-center gap-2">
                                    <FileText class="h-5 w-5 text-indigo-500 dark:text-indigo-400" />
                                    <p class="text-sm font-medium leading-none">
                                        {{ template.name }}
                                    </p>
                                    <span
                                        v-if="template.is_active"
                                        class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200"
                                    >
                                        Actif
                                    </span>
                                    <span
                                        v-if="template.is_public"
                                        class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200"
                                    >
                                        Public
                                    </span>
                                </div>
                                <p v-if="template.description" class="text-sm text-muted-foreground">
                                    {{ template.description }}
                                </p>
                                <p class="text-sm text-muted-foreground">
                                    <span class="font-medium">Catégorie:</span> {{ getCategoryLabel(template.category) }}
                                    <span class="ml-3 font-medium">Type:</span> {{ getTypeLabel(template.prescription_type) }}
                                </p>
                                <p v-if="template.doctor" class="text-sm text-muted-foreground">
                                    <span class="font-medium">Médecin:</span> Dr. {{ template.doctor.user.name }}
                                </p>
                                <p class="text-sm text-muted-foreground">
                                    <span class="font-medium">Médicaments:</span> {{ template.medications.length }} -
                                    <span class="font-medium">Utilisations:</span> {{ template.usage_count }}
                                </p>
                            </div>
                            <div class="flex gap-2">
                                <Button
                                    variant="outline"
                                    size="sm"
                                    @click="viewTemplate(template.id)"
                                    title="Voir les détails"
                                >
                                    <Eye class="h-4 w-4" />
                                </Button>
                                <Button
                                    variant="outline"
                                    size="sm"
                                    @click="editTemplate(template.id)"
                                    title="Modifier"
                                >
                                    <Edit class="h-4 w-4" />
                                </Button>
                                <Button
                                    variant="outline"
                                    size="sm"
                                    @click="useTemplate(template.id)"
                                    title="Utiliser ce modèle"
                                >
                                    <Copy class="h-4 w-4" />
                                </Button>
                                <Button
                                    variant="outline"
                                    size="sm"
                                    @click="deleteTemplate(template.id, template.name)"
                                    title="Supprimer"
                                    class="text-destructive hover:text-destructive"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </Button>
                            </div>
                        </div>

                        <div v-if="templates.data.length === 0" class="text-center py-12">
                            <FileText class="mx-auto h-12 w-12 text-muted-foreground" />
                            <h3 class="mt-4 text-lg font-semibold">Aucun modèle trouvé</h3>
                            <p class="mt-2 text-sm text-muted-foreground">
                                Créez votre premier modèle d'ordonnance pour commencer
                            </p>
                            <Button class="mt-4" @click="router.visit(route('admin.prescription-templates.create'))">
                                <Plus class="mr-2 h-4 w-4" />
                                Créer un Modèle
                            </Button>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="templates.last_page > 1" class="flex items-center justify-between mt-6">
                        <div class="text-sm text-muted-foreground">
                            Page {{ templates.current_page }} sur {{ templates.last_page }}
                        </div>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="templates.current_page === 1"
                                @click="router.visit(route('admin.prescription-templates.index', { page: templates.current_page - 1 }))"
                            >
                                Précédent
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="templates.current_page === templates.last_page"
                                @click="router.visit(route('admin.prescription-templates.index', { page: templates.current_page + 1 }))"
                            >
                                Suivant
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
