<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Separator } from '@/components/ui/separator';
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { ArrowLeft, Building2, Calendar, Edit, FileText, Globe, Key, Mail, MapPin, Phone, Power, Trash2, TrendingUp, User } from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    partner: {
        id: number;
        name: string;
        type: string;
        company_name: string;
        siret: string;
        contact_name: string;
        contact_email: string;
        contact_phone: string;
        email: string;
        address?: string;
        city?: string;
        postal_code?: string;
        country?: string;
        website?: string;
        notes?: string;
        status: string;
        last_login_at?: string;
        last_login_ip?: string;
        created_at: string;
        updated_at: string;
    };
    stats?: {
        total_results: number;
        pending_results: number;
        this_month: number;
        this_week: number;
    };
}>();

const showDeleteDialog = ref(false);
const showPasswordResetDialog = ref(false);

// Partner type labels
const partnerTypes = {
    laboratory: "Laboratoire d'Analyses",
    pharmacy: 'Pharmacie',
    imaging_center: "Centre d'Imagerie Médicale",
    supplier: 'Fournisseur',
    other: 'Autre',
};

// Status badge variant
const getStatusVariant = (status: string) => {
    return status === 'active' ? 'success' : 'secondary';
};

// Navigate actions
const goBack = () => {
    router.visit(route('admin.partners.index'));
};

const editPartner = () => {
    router.visit(route('admin.partners.edit', props.partner.id));
};

const toggleStatus = () => {
    router.post(
        route('admin.partners.toggle-status', props.partner.id),
        {},
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const confirmResetPassword = () => {
    showPasswordResetDialog.value = true;
};

const resetPassword = () => {
    router.post(
        route('admin.partners.reset-password', props.partner.id),
        {},
        {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                showPasswordResetDialog.value = false;
            },
        },
    );
};

const confirmDelete = () => {
    showDeleteDialog.value = true;
};

const deletePartner = () => {
    router.delete(route('admin.partners.destroy', props.partner.id), {
        onSuccess: () => {
            router.visit(route('admin.partners.index'));
        },
    });
};
</script>

<template>
    <AppLayout :title="partner.name">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="ghost" size="icon" @click="goBack">
                        <ArrowLeft class="h-5 w-5" />
                    </Button>
                    <div>
                        <div class="flex items-center gap-3">
                            <h2 class="text-3xl font-bold tracking-tight">{{ partner.name }}</h2>
                            <Badge :variant="getStatusVariant(partner.status)">
                                {{ partner.status === 'active' ? 'Actif' : 'Inactif' }}
                            </Badge>
                        </div>
                        <p class="text-muted-foreground">{{ partner.company_name }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Button variant="outline" @click="confirmResetPassword">
                        <Key class="mr-2 h-4 w-4" />
                        Réinitialiser MDP
                    </Button>
                    <Button variant="outline" @click="toggleStatus">
                        <Power class="mr-2 h-4 w-4" />
                        {{ partner.status === 'active' ? 'Désactiver' : 'Activer' }}
                    </Button>
                    <Button @click="editPartner">
                        <Edit class="mr-2 h-4 w-4" />
                        Modifier
                    </Button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div v-if="stats" class="grid gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Résultats</CardTitle>
                        <FileText class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_results }}</div>
                        <p class="text-xs text-muted-foreground">Tous les résultats envoyés</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">En Attente</CardTitle>
                        <TrendingUp class="h-4 w-4 text-amber-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.pending_results }}</div>
                        <p class="text-xs text-muted-foreground">Résultats non lus</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Ce Mois</CardTitle>
                        <Calendar class="h-4 w-4 text-blue-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.this_month }}</div>
                        <p class="text-xs text-muted-foreground">Résultats ce mois-ci</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Cette Semaine</CardTitle>
                        <TrendingUp class="h-4 w-4 text-green-600" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.this_week }}</div>
                        <p class="text-xs text-muted-foreground">Résultats cette semaine</p>
                    </CardContent>
                </Card>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <!-- Main Content -->
                <div class="space-y-6 lg:col-span-2">
                    <!-- Company Information Card -->
                    <Card>
                        <CardHeader>
                            <div class="flex items-center gap-2">
                                <Building2 class="h-5 w-5 text-primary" />
                                <CardTitle>Informations de l'Entreprise</CardTitle>
                            </div>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="grid gap-4 md:grid-cols-2">
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Type</p>
                                    <p class="mt-1">{{ partnerTypes[partner.type] || partner.type }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">SIRET</p>
                                    <p class="mt-1 font-mono">{{ partner.siret }}</p>
                                </div>
                            </div>

                            <Separator />

                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Raison Sociale</p>
                                <p class="mt-1">{{ partner.company_name }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Contact Information Card -->
                    <Card>
                        <CardHeader>
                            <div class="flex items-center gap-2">
                                <User class="h-5 w-5 text-primary" />
                                <CardTitle>Personne de Contact</CardTitle>
                            </div>
                        </CardHeader>
                        <CardContent class="space-y-3">
                            <div class="flex items-center gap-3">
                                <User class="h-4 w-4 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Nom</p>
                                    <p>{{ partner.contact_name }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <Mail class="h-4 w-4 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Email</p>
                                    <a :href="`mailto:${partner.contact_email}`" class="text-primary hover:underline">
                                        {{ partner.contact_email }}
                                    </a>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <Phone class="h-4 w-4 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Téléphone</p>
                                    <a :href="`tel:${partner.contact_phone}`" class="hover:underline">
                                        {{ partner.contact_phone }}
                                    </a>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Address Card -->
                    <Card v-if="partner.address || partner.city || partner.website">
                        <CardHeader>
                            <div class="flex items-center gap-2">
                                <MapPin class="h-5 w-5 text-primary" />
                                <CardTitle>Localisation</CardTitle>
                            </div>
                        </CardHeader>
                        <CardContent class="space-y-3">
                            <div v-if="partner.address" class="flex items-start gap-3">
                                <MapPin class="h-4 w-4 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Adresse</p>
                                    <p>{{ partner.address }}</p>
                                    <p v-if="partner.postal_code && partner.city">{{ partner.postal_code }} {{ partner.city }}</p>
                                    <p v-if="partner.country">{{ partner.country }}</p>
                                </div>
                            </div>

                            <div v-if="partner.website" class="flex items-center gap-3">
                                <Globe class="h-4 w-4 text-muted-foreground" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground">Site Web</p>
                                    <a :href="partner.website" target="_blank" rel="noopener" class="text-primary hover:underline">
                                        {{ partner.website }}
                                    </a>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Notes Card -->
                    <Card v-if="partner.notes">
                        <CardHeader>
                            <CardTitle>Notes Internes</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <p class="whitespace-pre-wrap text-sm">{{ partner.notes }}</p>
                        </CardContent>
                    </Card>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Login Information Card -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Identifiants de Connexion</CardTitle>
                            <CardDescription>Accès au portail partenaire</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-3">
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Email de Connexion</p>
                                <p class="mt-1 break-all">{{ partner.email }}</p>
                            </div>

                            <Separator />

                            <div v-if="partner.last_login_at">
                                <p class="text-sm font-medium text-muted-foreground">Dernière Connexion</p>
                                <p class="mt-1 text-sm">{{ partner.last_login_at }}</p>
                                <p v-if="partner.last_login_ip" class="mt-0.5 text-xs text-muted-foreground">IP: {{ partner.last_login_ip }}</p>
                            </div>
                            <div v-else>
                                <p class="text-sm text-muted-foreground">Jamais connecté</p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- System Information Card -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Informations Système</CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-3 text-sm">
                            <div>
                                <p class="font-medium text-muted-foreground">Créé le</p>
                                <p class="mt-1">{{ partner.created_at }}</p>
                            </div>
                            <div>
                                <p class="font-medium text-muted-foreground">Dernière modification</p>
                                <p class="mt-1">{{ partner.updated_at }}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- GDPR Notice Card -->
                    <Card class="border-amber-200 bg-amber-50 dark:border-amber-900 dark:bg-amber-950">
                        <CardHeader>
                            <CardTitle class="text-amber-900 dark:text-amber-400">Protection RGPD</CardTitle>
                        </CardHeader>
                        <CardContent class="text-sm text-amber-800 dark:text-amber-300">
                            <p>Ce partenaire ne peut voir <strong>que les ID des patients</strong>, jamais leurs noms ni adresses.</p>
                        </CardContent>
                    </Card>

                    <!-- Danger Zone Card -->
                    <Card class="border-destructive">
                        <CardHeader>
                            <CardTitle class="text-destructive">Zone Dangereuse</CardTitle>
                            <CardDescription>Actions irréversibles</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <Button variant="destructive" class="w-full" @click="confirmDelete">
                                <Trash2 class="mr-2 h-4 w-4" />
                                Supprimer le Partenaire
                            </Button>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>

        <!-- Password Reset Dialog -->
        <Dialog v-model:open="showPasswordResetDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Réinitialiser le Mot de Passe</DialogTitle>
                    <DialogDescription>
                        Un nouveau mot de passe temporaire sera généré et affiché. Assurez-vous de le transmettre au partenaire de manière sécurisée.
                    </DialogDescription>
                </DialogHeader>
                <div class="flex justify-end gap-3 pt-4">
                    <Button variant="outline" @click="showPasswordResetDialog = false">Annuler</Button>
                    <Button @click="resetPassword">Générer un Nouveau Mot de Passe</Button>
                </div>
            </DialogContent>
        </Dialog>

        <!-- Delete Confirmation Dialog -->
        <Dialog v-model:open="showDeleteDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Confirmer la Suppression</DialogTitle>
                    <DialogDescription>
                        Êtes-vous sûr de vouloir supprimer le partenaire "{{ partner.name }}" ? Cette action ne peut pas être annulée. Tous les
                        résultats associés seront également supprimés.
                    </DialogDescription>
                </DialogHeader>
                <div class="flex justify-end gap-3 pt-4">
                    <Button variant="outline" @click="showDeleteDialog = false">Annuler</Button>
                    <Button variant="destructive" @click="deletePartner">Supprimer Définitivement</Button>
                </div>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
