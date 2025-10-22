<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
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
    ArrowLeft,
    Edit,
    Pause,
    Play,
    XCircle,
    Zap,
    Receipt,
    Calendar,
    DollarSign,
    Clock,
    User,
    FileText,
} from 'lucide-vue-next';

interface Props {
    recurringInvoice: any;
}

const props = defineProps<Props>();

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR'
    }).format(amount || 0);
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

const pauseInvoice = () => {
    if (confirm('Voulez-vous vraiment mettre en pause cette facture récurrente ?')) {
        router.post(route('admin.recurring-invoices.pause', props.recurringInvoice.id));
    }
};

const resumeInvoice = () => {
    if (confirm('Voulez-vous vraiment réactiver cette facture récurrente ?')) {
        router.post(route('admin.recurring-invoices.resume', props.recurringInvoice.id));
    }
};

const cancelInvoice = () => {
    if (confirm('Voulez-vous vraiment annuler cette facture récurrente ? Cette action est irréversible.')) {
        router.post(route('admin.recurring-invoices.cancel', props.recurringInvoice.id));
    }
};

const generateNow = () => {
    if (confirm('Voulez-vous générer une facture maintenant ?')) {
        router.post(route('admin.recurring-invoices.generate', props.recurringInvoice.id));
    }
};

const deleteInvoice = () => {
    if (confirm('Voulez-vous vraiment supprimer cette facture récurrente ? Cette action est irréversible.')) {
        router.delete(route('admin.recurring-invoices.destroy', props.recurringInvoice.id));
    }
};
</script>

<template>
    <Head title="Détails Facture Récurrente" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="outline" size="sm" @click="router.visit(route('admin.recurring-invoices.index'))">
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">Facture Récurrente</h1>
                        <p class="text-muted-foreground">{{ recurringInvoice.description }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Button
                        v-if="recurringInvoice.status === 'active'"
                        variant="outline"
                        @click="generateNow"
                    >
                        <Zap class="mr-2 h-4 w-4" />
                        Générer Maintenant
                    </Button>
                    <Button
                        variant="outline"
                        @click="router.visit(route('admin.recurring-invoices.edit', recurringInvoice.id))"
                    >
                        <Edit class="mr-2 h-4 w-4" />
                        Modifier
                    </Button>
                    <Button
                        v-if="recurringInvoice.status === 'active'"
                        variant="outline"
                        @click="pauseInvoice"
                    >
                        <Pause class="mr-2 h-4 w-4" />
                        Pause
                    </Button>
                    <Button
                        v-if="recurringInvoice.status === 'paused'"
                        variant="outline"
                        @click="resumeInvoice"
                    >
                        <Play class="mr-2 h-4 w-4" />
                        Réactiver
                    </Button>
                    <Button
                        v-if="recurringInvoice.status !== 'cancelled'"
                        variant="destructive"
                        @click="cancelInvoice"
                    >
                        <XCircle class="mr-2 h-4 w-4" />
                        Annuler
                    </Button>
                </div>
            </div>

            <!-- Status Card -->
            <Card>
                <CardContent class="pt-6">
                    <div class="flex items-center justify-between">
                        <div class="space-y-1">
                            <p class="text-sm font-medium text-muted-foreground">Statut Actuel</p>
                            <Badge :class="getStatusColor(recurringInvoice.status)" class="text-base px-3 py-1">
                                {{ getStatusLabel(recurringInvoice.status) }}
                            </Badge>
                        </div>
                        <div class="space-y-1 text-right">
                            <p class="text-sm font-medium text-muted-foreground">Prochaine Génération</p>
                            <p class="text-lg font-semibold">{{ formatDate(recurringInvoice.next_generation_date) }}</p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Main Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Patient & Doctor Info -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <User class="h-5 w-5" />
                            Informations Client
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Patient</p>
                            <p class="text-lg font-semibold">{{ recurringInvoice.patient?.user?.name }}</p>
                            <p class="text-sm text-muted-foreground">{{ recurringInvoice.patient?.user?.email }}</p>
                        </div>
                        <div v-if="recurringInvoice.doctor">
                            <p class="text-sm font-medium text-muted-foreground">Médecin</p>
                            <p class="text-lg font-semibold">Dr. {{ recurringInvoice.doctor?.user?.name }}</p>
                        </div>
                        <div v-if="recurringInvoice.insurance">
                            <p class="text-sm font-medium text-muted-foreground">Assurance</p>
                            <p class="text-lg">{{ recurringInvoice.insurance?.name }}</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Recurrence Details -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Calendar class="h-5 w-5" />
                            Paramètres de Récurrence
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Fréquence</p>
                            <p class="text-lg font-semibold">
                                {{ getFrequencyLabel(recurringInvoice.frequency) }}
                                <span v-if="recurringInvoice.interval > 1" class="text-muted-foreground">
                                    (tous les {{ recurringInvoice.interval }})
                                </span>
                            </p>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Date de Début</p>
                                <p class="text-sm">{{ formatDate(recurringInvoice.start_date) }}</p>
                            </div>
                            <div v-if="recurringInvoice.end_date">
                                <p class="text-sm font-medium text-muted-foreground">Date de Fin</p>
                                <p class="text-sm">{{ formatDate(recurringInvoice.end_date) }}</p>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Occurrences</p>
                            <p class="text-lg">
                                {{ recurringInvoice.occurrences_count }}
                                <span v-if="recurringInvoice.max_occurrences"> / {{ recurringInvoice.max_occurrences }}</span>
                                <span v-else> / Illimité</span>
                            </p>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Financial Details -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <DollarSign class="h-5 w-5" />
                        Détails Financiers
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center border-b pb-2">
                            <span class="text-sm font-medium">Sous-total (HT)</span>
                            <span class="font-semibold">{{ formatCurrency(recurringInvoice.subtotal) }}</span>
                        </div>
                        <div v-if="recurringInvoice.discount > 0" class="flex justify-between items-center border-b pb-2 text-red-600 dark:text-red-400">
                            <span class="text-sm font-medium">Remise</span>
                            <span class="font-semibold">- {{ formatCurrency(recurringInvoice.discount) }}</span>
                        </div>
                        <div class="flex justify-between items-center border-b pb-2">
                            <span class="text-sm font-medium">TVA ({{ recurringInvoice.tax_rate }}%)</span>
                            <span class="font-semibold">
                                {{ formatCurrency(((recurringInvoice.subtotal - (recurringInvoice.discount || 0)) * recurringInvoice.tax_rate) / 100) }}
                            </span>
                        </div>
                        <div v-if="recurringInvoice.insurance_coverage > 0" class="flex justify-between items-center border-b pb-2 text-green-600 dark:text-green-400">
                            <span class="text-sm font-medium">Couverture Assurance</span>
                            <span class="font-semibold">- {{ formatCurrency(recurringInvoice.insurance_coverage) }}</span>
                        </div>
                        <div class="flex justify-between items-center pt-2 text-lg">
                            <span class="font-bold">Total TTC</span>
                            <span class="font-bold text-2xl">{{ formatCurrency(recurringInvoice.total) }}</span>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Additional Information -->
            <Card v-if="recurringInvoice.notes || recurringInvoice.auto_send_email || recurringInvoice.auto_send_sms">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <FileText class="h-5 w-5" />
                        Informations Complémentaires
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div v-if="recurringInvoice.notes">
                        <p class="text-sm font-medium text-muted-foreground mb-2">Notes</p>
                        <p class="text-sm bg-muted p-3 rounded-md">{{ recurringInvoice.notes }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-muted-foreground mb-2">Notifications Automatiques</p>
                        <div class="flex flex-col gap-2">
                            <Badge v-if="recurringInvoice.auto_send_email" variant="outline">
                                ✉️ Envoi Email Automatique
                            </Badge>
                            <Badge v-if="recurringInvoice.auto_send_sms" variant="outline">
                                📱 Envoi SMS Automatique
                            </Badge>
                            <p v-if="!recurringInvoice.auto_send_email && !recurringInvoice.auto_send_sms" class="text-sm text-muted-foreground">
                                Aucune notification automatique configurée
                            </p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Generated Invoices History -->
            <Card v-if="recurringInvoice.generatedInvoices && recurringInvoice.generatedInvoices.length > 0">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Receipt class="h-5 w-5" />
                        Historique des Factures Générées ({{ recurringInvoice.generatedInvoices.length }})
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Numéro</TableHead>
                                <TableHead>Date d'Émission</TableHead>
                                <TableHead>Montant</TableHead>
                                <TableHead>Statut</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="invoice in recurringInvoice.generatedInvoices"
                                :key="invoice.id"
                                class="cursor-pointer hover:bg-muted/50"
                                @click="router.visit(route('admin.invoices.show', invoice.id))"
                            >
                                <TableCell class="font-medium">{{ invoice.invoice_number }}</TableCell>
                                <TableCell>{{ formatDate(invoice.issue_date) }}</TableCell>
                                <TableCell>{{ formatCurrency(invoice.total) }}</TableCell>
                                <TableCell>
                                    <Badge :class="getStatusColor(invoice.payment_status)">
                                        {{ invoice.payment_status }}
                                    </Badge>
                                </TableCell>
                                <TableCell class="text-right">
                                    <Button
                                        variant="ghost"
                                        size="sm"
                                        @click.stop="router.visit(route('admin.invoices.show', invoice.id))"
                                    >
                                        Voir
                                    </Button>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

            <!-- Metadata -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Clock class="h-5 w-5" />
                        Métadonnées
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-muted-foreground">Créé le</p>
                            <p>{{ formatDate(recurringInvoice.created_at) }}</p>
                            <p v-if="recurringInvoice.createdBy" class="text-xs text-muted-foreground">
                                Par {{ recurringInvoice.createdBy.name }}
                            </p>
                        </div>
                        <div>
                            <p class="text-muted-foreground">Modifié le</p>
                            <p>{{ formatDate(recurringInvoice.updated_at) }}</p>
                            <p v-if="recurringInvoice.updatedBy" class="text-xs text-muted-foreground">
                                Par {{ recurringInvoice.updatedBy.name }}
                            </p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Danger Zone -->
            <Card class="border-red-500 dark:border-red-600">
                <CardHeader>
                    <CardTitle class="text-red-600 dark:text-red-400">Zone Dangereuse</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-medium">Supprimer cette facture récurrente</p>
                            <p class="text-sm text-muted-foreground">
                                Cette action est irréversible. Les factures déjà générées ne seront pas affectées.
                            </p>
                        </div>
                        <Button variant="destructive" @click="deleteInvoice">
                            Supprimer Définitivement
                        </Button>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
