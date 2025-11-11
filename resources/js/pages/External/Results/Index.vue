<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import PartnerLayout from '@/layouts/PartnerLayout.vue';
import { router } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight, Download, Eye, Filter, Plus, Search } from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    results: {
        data: Array<{
            id: number;
            patient_id: number;
            reference_number: string;
            test_type: string;
            test_name: string;
            test_date: string;
            result_date: string;
            status: string;
            is_critical: boolean;
            created_at: string;
        }>;
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        from: number;
        to: number;
    };
    filters: {
        search?: string;
        status?: string;
    };
}>();

const searchQuery = ref(props.filters.search || '');
const statusFilter = ref(props.filters.status || '');

const getStatusVariant = (status: string) => {
    switch (status) {
        case 'pending':
            return 'secondary';
        case 'read':
            return 'outline';
        case 'validated':
            return 'success';
        default:
            return 'secondary';
    }
};

const getStatusLabel = (status: string) => {
    switch (status) {
        case 'pending':
            return 'En attente';
        case 'read':
            return 'Lu';
        case 'validated':
            return 'Validé';
        case 'rejected':
            return 'Rejeté';
        default:
            return status;
    }
};

const handleSearch = () => {
    router.get(
        route('partner.results.index'),
        {
            search: searchQuery.value,
            status: statusFilter.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const goToPage = (page: number) => {
    router.get(
        route('partner.results.index', { page }),
        {
            search: searchQuery.value,
            status: statusFilter.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const viewResult = (id: number) => {
    router.visit(route('partner.results.show', id));
};

const downloadResult = (id: number) => {
    window.open(route('partner.results.download', id), '_blank');
};

const createNew = () => {
    router.visit(route('partner.results.create'));
};
</script>

<template>
    <PartnerLayout title="Résultats">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold tracking-tight">Résultats d'Analyses</h2>
                    <p class="text-muted-foreground">Tous les résultats que vous avez uploadés</p>
                </div>
                <Button @click="createNew" size="lg">
                    <Plus class="mr-2 h-4 w-4" />
                    Nouveau Résultat
                </Button>
            </div>

            <!-- Filters Card -->
            <Card>
                <CardContent class="pt-6">
                    <div class="flex flex-col gap-4 md:flex-row md:items-end">
                        <div class="flex-1">
                            <label class="mb-2 block text-sm font-medium">Recherche</label>
                            <div class="relative">
                                <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                                <Input v-model="searchQuery" placeholder="Référence, Patient ID, Type..." class="pl-10" @keyup.enter="handleSearch" />
                            </div>
                        </div>

                        <div class="w-full md:w-48">
                            <label class="mb-2 block text-sm font-medium">Statut</label>
                            <select
                                v-model="statusFilter"
                                class="w-full rounded-md border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                @change="handleSearch"
                            >
                                <option value="">Tous les statuts</option>
                                <option value="pending">En attente</option>
                                <option value="read">Lu</option>
                                <option value="validated">Validé</option>
                                <option value="rejected">Rejeté</option>
                            </select>
                        </div>

                        <Button @click="handleSearch">
                            <Filter class="mr-2 h-4 w-4" />
                            Filtrer
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Results Table -->
            <Card>
                <CardHeader>
                    <CardTitle>Liste des Résultats</CardTitle>
                    <CardDescription> {{ results.from }}-{{ results.to }} sur {{ results.total }} résultats </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="border-b">
                                <tr class="text-left">
                                    <th class="pb-3 text-sm font-medium">Référence</th>
                                    <th class="pb-3 text-sm font-medium">Patient ID</th>
                                    <th class="pb-3 text-sm font-medium">Type d'Analyse</th>
                                    <th class="pb-3 text-sm font-medium">Nom de l'Analyse</th>
                                    <th class="pb-3 text-sm font-medium">Date Test</th>
                                    <th class="pb-3 text-sm font-medium">Date Résultat</th>
                                    <th class="pb-3 text-sm font-medium">Statut</th>
                                    <th class="pb-3 text-right text-sm font-medium">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                <tr v-for="result in results.data" :key="result.id" class="group hover:bg-muted/50">
                                    <td class="py-3">
                                        <div class="flex items-center gap-2">
                                            <code class="rounded bg-muted px-2 py-1 font-mono text-xs">{{ result.reference_number }}</code>
                                            <Badge v-if="result.is_critical" variant="destructive" class="text-xs">Urgent</Badge>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <Badge variant="outline" class="font-mono">Patient #{{ result.patient_id }}</Badge>
                                    </td>
                                    <td class="py-3 text-sm">{{ result.test_type }}</td>
                                    <td class="py-3">
                                        <div class="max-w-xs truncate text-sm">{{ result.test_name }}</div>
                                    </td>
                                    <td class="py-3 text-sm text-muted-foreground">{{ result.test_date }}</td>
                                    <td class="py-3 text-sm text-muted-foreground">{{ result.result_date }}</td>
                                    <td class="py-3">
                                        <Badge :variant="getStatusVariant(result.status)">{{ getStatusLabel(result.status) }}</Badge>
                                    </td>
                                    <td class="py-3">
                                        <div class="flex justify-end gap-2">
                                            <Button variant="ghost" size="sm" @click="viewResult(result.id)">
                                                <Eye class="h-4 w-4" />
                                            </Button>
                                            <Button variant="ghost" size="sm" @click="downloadResult(result.id)">
                                                <Download class="h-4 w-4" />
                                            </Button>
                                        </div>
                                    </td>
                                </tr>

                                <tr v-if="results.data.length === 0">
                                    <td colspan="8" class="py-12 text-center text-muted-foreground">Aucun résultat trouvé</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div v-if="results.last_page > 1" class="mt-6 flex items-center justify-between">
                        <p class="text-sm text-muted-foreground">Page {{ results.current_page }} sur {{ results.last_page }}</p>
                        <div class="flex gap-2">
                            <Button variant="outline" size="sm" :disabled="results.current_page === 1" @click="goToPage(results.current_page - 1)">
                                <ChevronLeft class="h-4 w-4" />
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="results.current_page === results.last_page"
                                @click="goToPage(results.current_page + 1)"
                            >
                                <ChevronRight class="h-4 w-4" />
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </PartnerLayout>
</template>
