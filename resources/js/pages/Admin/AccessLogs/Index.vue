<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import {
    AlertCircle,
    Calendar,
    ChevronLeft,
    ChevronRight,
    Download,
    Eye,
    FileText,
    Filter,
    Search,
    Shield,
    Trash2,
    User,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface AccessLog {
    id: number;
    user?: {
        name: string;
        email: string;
    };
    patient?: {
        user?: {
            name: string;
        };
        first_name?: string;
        last_name?: string;
    };
    user_role: string;
    resource_type: string;
    resource_id: number;
    resource_title?: string;
    action: string;
    description?: string;
    ip_address: string;
    user_agent?: string;
    device_type?: string;
    browser?: string;
    platform?: string;
    accessed_at: string;
    duration_seconds?: number;
    is_flagged: boolean;
    flag_reason?: string;
    is_legitimate_access: boolean;
    created_at: string;
}

interface PaginatedLogs {
    data: AccessLog[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
    to: number;
    links: Array<{
        url: string | null;
        label: string;
        active: boolean;
    }>;
}

const props = defineProps<{
    logs: PaginatedLogs;
    filters?: {
        search?: string;
        user_id?: number;
        patient_id?: number;
        action?: string;
        from_date?: string;
        to_date?: string;
    };
}>();

const filterForm = ref({
    search: props.filters?.search || '',
    action: props.filters?.action || '',
    from_date: props.filters?.from_date || '',
    to_date: props.filters?.to_date || '',
});

const selectedLogs = ref<number[]>([]);

// Apply filters
const applyFilters = () => {
    router.get(
        route('admin.access-logs.index'),
        {
            search: filterForm.value.search || undefined,
            action: filterForm.value.action || undefined,
            from_date: filterForm.value.from_date || undefined,
            to_date: filterForm.value.to_date || undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

// Reset filters
const resetFilters = () => {
    filterForm.value = {
        search: '',
        action: '',
        from_date: '',
        to_date: '',
    };
    router.get(route('admin.access-logs.index'));
};

// View log details
const viewLog = (log: AccessLog) => {
    router.visit(route('admin.access-logs.show', log.id));
};

// Export logs
const exportLogs = () => {
    router.get(
        route('admin.access-logs.export'),
        {
            search: filterForm.value.search || undefined,
            action: filterForm.value.action || undefined,
            from_date: filterForm.value.from_date || undefined,
            to_date: filterForm.value.to_date || undefined,
        },
        {
            preserveState: true,
        },
    );
};

// Delete log
const deleteLog = (id: number) => {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce log ?')) return;

    router.delete(route('admin.access-logs.destroy', id), {
        preserveScroll: true,
    });
};

// Bulk delete
const bulkDelete = () => {
    if (selectedLogs.value.length === 0) {
        alert('Veuillez sélectionner au moins un log');
        return;
    }

    if (!confirm(`Êtes-vous sûr de vouloir supprimer ${selectedLogs.value.length} log(s) ?`)) return;

    router.post(
        route('admin.access-logs.bulk-delete'),
        { ids: selectedLogs.value },
        {
            preserveScroll: true,
            onSuccess: () => {
                selectedLogs.value = [];
            },
        },
    );
};

// Toggle all logs selection
const toggleAll = () => {
    if (selectedLogs.value.length === props.logs.data.length) {
        selectedLogs.value = [];
    } else {
        selectedLogs.value = props.logs.data.map((log) => log.id);
    }
};

// Format action label
const getActionLabel = (action: string) => {
    const labels: Record<string, string> = {
        view: 'Consultation',
        create: 'Création',
        update: 'Modification',
        delete: 'Suppression',
        export: 'Export',
    };
    return labels[action] || action;
};

// Get action badge variant
const getActionBadge = (action: string) => {
    const variants: Record<string, string> = {
        view: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        create: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        update: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
        delete: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
        export: 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
    };
    return variants[action] || 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200';
};

// Get resource type label
const getResourceTypeLabel = (resourceType: string) => {
    const labels: Record<string, string> = {
        'App\\Models\\Patient': 'Patient',
        'App\\Models\\MedicalRecord': 'Dossier Médical',
        'App\\Models\\Prescription': 'Ordonnance',
        'App\\Models\\Invoice': 'Facture',
        'App\\Models\\MedicalCertificate': 'Certificat Médical',
        'App\\Models\\PatientDocument': 'Document Patient',
        'App\\Models\\Consultation': 'Consultation',
    };
    return labels[resourceType] || resourceType.split('\\').pop() || resourceType;
};

// Format date
const formatDate = (dateString: string) => {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('fr-FR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    }).format(date);
};

// Get patient name
const getPatientName = (log: AccessLog) => {
    if (log.patient?.first_name && log.patient?.last_name) {
        return `${log.patient.first_name} ${log.patient.last_name}`;
    }
    if (log.patient?.user?.name) {
        return log.patient.user.name;
    }
    return 'N/A';
};

// Check if all logs are selected
const allSelected = computed(() => {
    return props.logs.data.length > 0 && selectedLogs.value.length === props.logs.data.length;
});

// Check if some logs are selected
const someSelected = computed(() => {
    return selectedLogs.value.length > 0 && selectedLogs.value.length < props.logs.data.length;
});
</script>

<template>
    <Head title="Logs d'Accès" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="flex items-center gap-3 text-3xl font-bold tracking-tight">
                        <Shield class="h-8 w-8 text-blue-500" />
                        Logs d'Accès
                    </h1>
                    <p class="mt-1 text-muted-foreground">Historique des accès aux données sensibles</p>
                </div>
                <div class="flex gap-2">
                    <Button v-if="selectedLogs.length > 0" @click="bulkDelete" variant="destructive" size="lg">
                        <Trash2 class="mr-2 h-5 w-5" />
                        Supprimer ({{ selectedLogs.length }})
                    </Button>
                    <Button @click="exportLogs" variant="outline" size="lg">
                        <Download class="mr-2 h-5 w-5" />
                        Exporter
                    </Button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Logs</CardTitle>
                        <FileText class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ logs.total }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Accès Flaggés</CardTitle>
                        <AlertCircle class="h-4 w-4 text-orange-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ logs.data.filter((log) => log.is_flagged).length }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Consultations</CardTitle>
                        <Eye class="h-4 w-4 text-blue-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ logs.data.filter((log) => log.action === 'view').length }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Modifications</CardTitle>
                        <FileText class="h-4 w-4 text-yellow-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ logs.data.filter((log) => log.action === 'update').length }}</div>
                    </CardContent>
                </Card>
            </div>

            <!-- Filters -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Filter class="h-5 w-5" />
                        Filtres
                    </CardTitle>
                    <CardDescription>Recherchez et filtrez les logs d'accès</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                        <div class="space-y-2">
                            <Label>Rechercher</Label>
                            <div class="relative">
                                <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                                <Input
                                    v-model="filterForm.search"
                                    placeholder="Utilisateur, IP, ressource..."
                                    class="pl-10"
                                    @keyup.enter="applyFilters"
                                />
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label>Action</Label>
                            <Select v-model:modelValue="filterForm.action">
                                <SelectTrigger>
                                    <SelectValue placeholder="Toutes les actions" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="">Toutes</SelectItem>
                                    <SelectItem value="view">Consultation</SelectItem>
                                    <SelectItem value="create">Création</SelectItem>
                                    <SelectItem value="update">Modification</SelectItem>
                                    <SelectItem value="delete">Suppression</SelectItem>
                                    <SelectItem value="export">Export</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <div class="space-y-2">
                            <Label>Date de début</Label>
                            <Input v-model="filterForm.from_date" type="date" />
                        </div>

                        <div class="space-y-2">
                            <Label>Date de fin</Label>
                            <Input v-model="filterForm.to_date" type="date" />
                        </div>
                    </div>

                    <div class="mt-4 flex gap-2">
                        <Button @click="applyFilters">
                            <Filter class="mr-2 h-4 w-4" />
                            Appliquer
                        </Button>
                        <Button @click="resetFilters" variant="outline"> Réinitialiser </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Logs Table -->
            <Card>
                <CardHeader>
                    <CardTitle>Logs d'Activité</CardTitle>
                    <CardDescription v-if="logs.data.length > 0">
                        Affichage de {{ logs.from }} à {{ logs.to }} sur {{ logs.total }} logs
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div v-if="logs.data.length === 0" class="py-12 text-center">
                        <Shield class="mx-auto h-12 w-12 text-muted-foreground" />
                        <p class="mt-4 text-lg font-medium">Aucun log d'accès trouvé</p>
                        <p class="mt-2 text-sm text-muted-foreground">
                            Les accès aux données sensibles seront enregistrés et affichés ici
                        </p>
                    </div>

                    <div v-else class="overflow-x-auto">
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead class="w-12">
                                        <input
                                            type="checkbox"
                                            :checked="allSelected"
                                            :indeterminate="someSelected"
                                            @change="toggleAll"
                                            class="rounded border-gray-300"
                                        />
                                    </TableHead>
                                    <TableHead>Date/Heure</TableHead>
                                    <TableHead>Utilisateur</TableHead>
                                    <TableHead>Patient</TableHead>
                                    <TableHead>Action</TableHead>
                                    <TableHead>Ressource</TableHead>
                                    <TableHead>IP</TableHead>
                                    <TableHead>Plateforme</TableHead>
                                    <TableHead>Statut</TableHead>
                                    <TableHead class="text-right">Actions</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow v-for="log in logs.data" :key="log.id" :class="log.is_flagged ? 'bg-orange-50 dark:bg-orange-950' : ''">
                                    <TableCell>
                                        <input
                                            type="checkbox"
                                            :value="log.id"
                                            v-model="selectedLogs"
                                            class="rounded border-gray-300"
                                        />
                                    </TableCell>
                                    <TableCell class="font-medium">
                                        <div class="flex items-center gap-2">
                                            <Calendar class="h-4 w-4 text-muted-foreground" />
                                            <span class="text-sm">{{ formatDate(log.accessed_at || log.created_at) }}</span>
                                        </div>
                                    </TableCell>
                                    <TableCell>
                                        <div class="flex items-center gap-2">
                                            <User class="h-4 w-4 text-muted-foreground" />
                                            <div>
                                                <p class="text-sm font-medium">{{ log.user?.name || 'N/A' }}</p>
                                                <p class="text-xs text-muted-foreground">{{ log.user_role }}</p>
                                            </div>
                                        </div>
                                    </TableCell>
                                    <TableCell>
                                        <span class="text-sm">{{ getPatientName(log) }}</span>
                                    </TableCell>
                                    <TableCell>
                                        <Badge :class="getActionBadge(log.action)" variant="secondary">
                                            {{ getActionLabel(log.action) }}
                                        </Badge>
                                    </TableCell>
                                    <TableCell>
                                        <div>
                                            <p class="text-sm font-medium">{{ getResourceTypeLabel(log.resource_type) }}</p>
                                            <p v-if="log.resource_title" class="text-xs text-muted-foreground">{{ log.resource_title }}</p>
                                        </div>
                                    </TableCell>
                                    <TableCell>
                                        <code class="text-xs">{{ log.ip_address }}</code>
                                    </TableCell>
                                    <TableCell>
                                        <div class="text-xs">
                                            <p>{{ log.platform || 'N/A' }}</p>
                                            <p class="text-muted-foreground">{{ log.browser || '' }}</p>
                                        </div>
                                    </TableCell>
                                    <TableCell>
                                        <div class="flex flex-col gap-1">
                                            <Badge
                                                v-if="log.is_flagged"
                                                variant="destructive"
                                                class="w-fit bg-orange-500 text-white hover:bg-orange-600"
                                            >
                                                <AlertCircle class="mr-1 h-3 w-3" />
                                                Flaggé
                                            </Badge>
                                            <Badge
                                                v-else-if="log.is_legitimate_access"
                                                variant="secondary"
                                                class="w-fit bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200"
                                            >
                                                Légitime
                                            </Badge>
                                        </div>
                                    </TableCell>
                                    <TableCell class="text-right">
                                        <div class="flex justify-end gap-2">
                                            <Button @click="viewLog(log)" size="sm" variant="outline">
                                                <Eye class="h-4 w-4" />
                                            </Button>
                                            <Button @click="deleteLog(log.id)" size="sm" variant="destructive">
                                                <Trash2 class="h-4 w-4" />
                                            </Button>
                                        </div>
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>

                    <!-- Pagination -->
                    <div v-if="logs.data.length > 0" class="mt-6 flex items-center justify-between">
                        <div class="text-sm text-muted-foreground">
                            Affichage de {{ logs.from }} à {{ logs.to }} sur {{ logs.total }} logs
                        </div>
                        <div class="flex gap-2">
                            <Button
                                v-for="link in logs.links"
                                :key="link.label"
                                @click="link.url && router.get(link.url)"
                                :disabled="!link.url"
                                :variant="link.active ? 'default' : 'outline'"
                                size="sm"
                            >
                                <ChevronLeft v-if="link.label.includes('Previous')" class="h-4 w-4" />
                                <span v-else-if="!link.label.includes('Next')" v-html="link.label"></span>
                                <ChevronRight v-if="link.label.includes('Next')" class="h-4 w-4" />
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Legal Notice -->
            <Card>
                <CardContent class="pt-6">
                    <p class="text-center text-xs text-muted-foreground">
                        Conformément au RGPD, tous les accès aux données sensibles sont enregistrés et horodatés.
                        <br />
                        Les logs sont conservés pour audit et conformité légale.
                    </p>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
