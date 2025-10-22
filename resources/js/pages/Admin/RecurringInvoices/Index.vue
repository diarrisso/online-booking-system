<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Badge } from '@/components/ui/badge';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
    Receipt,
    Search,
    Plus,
    Eye,
    Edit,
    MoreVertical,
    Pause,
    Play,
    XCircle,
    Zap,
} from 'lucide-vue-next';

const { t } = useI18n();

interface RecurringInvoice {
    id: number;
    patient: {
        user: {
            name: string;
            email: string;
        };
    };
    doctor?: {
        user: {
            name: string;
        };
    };
    frequency: string;
    interval: number;
    subtotal: number;
    tax_rate: number;
    total: number;
    description: string;
    status: 'active' | 'paused' | 'cancelled' | 'completed';
    next_generation_date: string;
    start_date: string;
    end_date?: string;
    occurrences_count: number;
    max_occurrences?: number;
}

interface Props {
    recurringInvoices: {
        data: RecurringInvoice[];
        current_page: number;
        last_page: number;
        total: number;
    };
    filters: {
        search?: string;
        status?: string;
        frequency?: string;
    };
}

const props = defineProps<Props>();

const searchQuery = ref(props.filters.search || '');

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR'
    }).format(amount);
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

const getStatusColor = (status: string) => {
    const colors: Record<string, string> = {
        'active': 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        'paused': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
        'cancelled': 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
        'completed': 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200'
    };
    return colors[status] || '';
};

const getStatusLabel = (status: string) => {
    const labels: Record<string, string> = {
        'active': 'Actif',
        'paused': 'En Pause',
        'cancelled': 'Annulé',
        'completed': 'Terminé'
    };
    return labels[status] || status;
};

const getFrequencyLabel = (frequency: string) => {
    const labels: Record<string, string> = {
        'daily': 'Quotidien',
        'weekly': 'Hebdomadaire',
        'biweekly': 'Bimensuel',
        'monthly': 'Mensuel',
        'quarterly': 'Trimestriel',
        'yearly': 'Annuel'
    };
    return labels[frequency] || frequency;
};

const search = () => {
    router.get(route('admin.recurring-invoices.index'), {
        search: searchQuery.value
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const viewInvoice = (invoiceId: number) => {
    router.visit(route('admin.recurring-invoices.show', invoiceId));
};

const editInvoice = (invoiceId: number) => {
    router.visit(route('admin.recurring-invoices.edit', invoiceId));
};

const pauseInvoice = (invoiceId: number) => {
    if (confirm('Voulez-vous vraiment mettre en pause cette facture récurrente ?')) {
        router.post(route('admin.recurring-invoices.pause', invoiceId));
    }
};

const resumeInvoice = (invoiceId: number) => {
    if (confirm('Voulez-vous vraiment réactiver cette facture récurrente ?')) {
        router.post(route('admin.recurring-invoices.resume', invoiceId));
    }
};

const cancelInvoice = (invoiceId: number) => {
    if (confirm('Voulez-vous vraiment annuler cette facture récurrente ? Cette action est irréversible.')) {
        router.post(route('admin.recurring-invoices.cancel', invoiceId));
    }
};

const generateNow = (invoiceId: number) => {
    if (confirm('Voulez-vous générer une facture maintenant ?')) {
        router.post(route('admin.recurring-invoices.generate', invoiceId));
    }
};
</script>

<template>
    <Head title="Factures Récurrentes" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Factures Récurrentes</h1>
                    <p class="text-muted-foreground">Gestion des facturations automatiques</p>
                </div>
                <Button @click="router.visit(route('admin.recurring-invoices.create'))">
                    <Plus class="mr-2 h-4 w-4" />
                    Nouvelle Facture Récurrente
                </Button>
            </div>

            <!-- Search Bar -->
            <Card>
                <CardContent class="pt-6">
                    <div class="flex items-center gap-4">
                        <div class="relative flex-1">
                            <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                            <Input
                                v-model="searchQuery"
                                placeholder="Rechercher par patient, médecin ou description..."
                                class="pl-10"
                                @keyup.enter="search"
                            />
                        </div>
                        <Button @click="search">Rechercher</Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Invoices Table -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Receipt class="h-5 w-5" />
                        Liste des Factures Récurrentes ({{ recurringInvoices.total }})
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Patient</TableHead>
                                <TableHead>Description</TableHead>
                                <TableHead>Fréquence</TableHead>
                                <TableHead>Montant</TableHead>
                                <TableHead>Prochaine Génération</TableHead>
                                <TableHead>Occurrences</TableHead>
                                <TableHead>Statut</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="invoice in recurringInvoices.data"
                                :key="invoice.id"
                                class="cursor-pointer hover:bg-muted/50"
                            >
                                <TableCell @click="viewInvoice(invoice.id)">
                                    <div>
                                        <p class="font-medium">{{ invoice.patient.user.name }}</p>
                                        <p class="text-sm text-muted-foreground">{{ invoice.patient.user.email }}</p>
                                    </div>
                                </TableCell>
                                <TableCell @click="viewInvoice(invoice.id)">
                                    <div>
                                        <p class="font-medium">{{ invoice.description }}</p>
                                        <p v-if="invoice.doctor" class="text-sm text-muted-foreground">
                                            Dr. {{ invoice.doctor.user.name }}
                                        </p>
                                    </div>
                                </TableCell>
                                <TableCell @click="viewInvoice(invoice.id)">
                                    <Badge variant="outline">
                                        {{ getFrequencyLabel(invoice.frequency) }}
                                        <span v-if="invoice.interval > 1"> (x{{ invoice.interval }})</span>
                                    </Badge>
                                </TableCell>
                                <TableCell @click="viewInvoice(invoice.id)">
                                    <span class="font-medium">{{ formatCurrency(invoice.total) }}</span>
                                </TableCell>
                                <TableCell @click="viewInvoice(invoice.id)">
                                    {{ formatDate(invoice.next_generation_date) }}
                                </TableCell>
                                <TableCell @click="viewInvoice(invoice.id)">
                                    {{ invoice.occurrences_count }}
                                    <span v-if="invoice.max_occurrences"> / {{ invoice.max_occurrences }}</span>
                                </TableCell>
                                <TableCell @click="viewInvoice(invoice.id)">
                                    <Badge :class="getStatusColor(invoice.status)">
                                        {{ getStatusLabel(invoice.status) }}
                                    </Badge>
                                </TableCell>
                                <TableCell class="text-right">
                                    <DropdownMenu>
                                        <DropdownMenuTrigger as-child>
                                            <Button variant="ghost" size="sm">
                                                <MoreVertical class="h-4 w-4" />
                                            </Button>
                                        </DropdownMenuTrigger>
                                        <DropdownMenuContent align="end">
                                            <DropdownMenuItem @click="viewInvoice(invoice.id)">
                                                <Eye class="mr-2 h-4 w-4" />
                                                Voir Détails
                                            </DropdownMenuItem>
                                            <DropdownMenuItem @click="editInvoice(invoice.id)">
                                                <Edit class="mr-2 h-4 w-4" />
                                                Modifier
                                            </DropdownMenuItem>
                                            <DropdownMenuItem
                                                v-if="invoice.status === 'active'"
                                                @click="generateNow(invoice.id)"
                                            >
                                                <Zap class="mr-2 h-4 w-4" />
                                                Générer Maintenant
                                            </DropdownMenuItem>
                                            <DropdownMenuItem
                                                v-if="invoice.status === 'active'"
                                                @click="pauseInvoice(invoice.id)"
                                            >
                                                <Pause class="mr-2 h-4 w-4" />
                                                Mettre en Pause
                                            </DropdownMenuItem>
                                            <DropdownMenuItem
                                                v-if="invoice.status === 'paused'"
                                                @click="resumeInvoice(invoice.id)"
                                            >
                                                <Play class="mr-2 h-4 w-4" />
                                                Réactiver
                                            </DropdownMenuItem>
                                            <DropdownMenuItem
                                                v-if="invoice.status !== 'cancelled'"
                                                @click="cancelInvoice(invoice.id)"
                                                class="text-red-600 dark:text-red-400"
                                            >
                                                <XCircle class="mr-2 h-4 w-4" />
                                                Annuler
                                            </DropdownMenuItem>
                                        </DropdownMenuContent>
                                    </DropdownMenu>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>

                    <div v-if="recurringInvoices.data.length === 0" class="py-8 text-center text-muted-foreground">
                        Aucune facture récurrente trouvée
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
