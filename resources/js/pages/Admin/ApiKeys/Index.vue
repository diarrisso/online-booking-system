<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogScrollContentFullWidth,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { AlertCircle, Check, Copy, Key, Plus, Shield, Trash2 } from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface Props {
    tokens: Array<{
        id: number;
        name: string;
        abilities: string[];
        tokenable_type: string;
        tokenable_id: number;
        tokenable_name: string;
        last_used_at: string | null;
        created_at: string;
        expires_at: string | null;
    }>;
    users: Array<{
        id: number;
        name: string;
        email: string;
    }>;
    availableScopes: Record<string, string>;
}

const props = defineProps<Props>();

const showCreateDialog = ref(false);
const showTokenDialog = ref(false);
const generatedToken = ref('');
const copiedToken = ref(false);
const selectedAbilities = ref<string[]>([]);

const form = useForm({
    name: '',
    user_id: '',
    abilities: [] as string[],
    expires_at: '',
});

const createToken = () => {
    form.abilities = selectedAbilities.value;
    form.post(route('admin.api-keys.store'), {
        preserveScroll: true,
        onSuccess: (page: any) => {
            const toast = page.props.toast;
            if (toast?.api_token) {
                generatedToken.value = toast.api_token;
                showCreateDialog.value = false;
                showTokenDialog.value = true;
                form.reset();
                selectedAbilities.value = [];
            }
        },
    });
};

const revokeToken = (id: number) => {
    if (confirm('Êtes-vous sûr de vouloir révoquer cette clé API ? Cette action est irréversible.')) {
        router.delete(route('admin.api-keys.destroy', id), {
            preserveScroll: true,
        });
    }
};

const revokeAllUserTokens = (userId: number, userName: string) => {
    if (confirm(`Êtes-vous sûr de vouloir révoquer TOUTES les clés API de ${userName} ? Cette action est irréversible.`)) {
        router.post(route('admin.api-keys.revoke-all'), {
            user_id: userId,
        });
    }
};

const cleanupExpired = () => {
    if (confirm('Supprimer toutes les clés API expirées ?')) {
        router.post(route('admin.api-keys.cleanup-expired'));
    }
};

const copyToken = () => {
    navigator.clipboard.writeText(generatedToken.value);
    copiedToken.value = true;
    setTimeout(() => {
        copiedToken.value = false;
    }, 2000);
};

const toggleAbility = (ability: string) => {
    if (ability === '*') {
        if (selectedAbilities.value.includes('*')) {
            selectedAbilities.value = [];
        } else {
            selectedAbilities.value = ['*'];
        }
    } else {
        if (selectedAbilities.value.includes('*')) {
            selectedAbilities.value = [];
        }
        const index = selectedAbilities.value.indexOf(ability);
        if (index > -1) {
            selectedAbilities.value.splice(index, 1);
        } else {
            selectedAbilities.value.push(ability);
        }
    }
};

const isAbilitySelected = (ability: string) => {
    return selectedAbilities.value.includes(ability) || selectedAbilities.value.includes('*');
};

const activeTokensCount = computed(() => {
    return props.tokens.filter((t) => !t.expires_at || new Date(t.expires_at) > new Date()).length;
});

const expiredTokensCount = computed(() => {
    return props.tokens.filter((t) => t.expires_at && new Date(t.expires_at) <= new Date()).length;
});
</script>

<template>
    <Head title="Gestion des Clés API" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Gestion des Clés API</h1>
                    <p class="text-muted-foreground">Contrôle sécurisé de l'accès à l'API</p>
                </div>
                <div class="flex gap-2">
                    <Button v-if="expiredTokensCount > 0" @click="cleanupExpired" variant="outline" size="sm">
                        <Trash2 class="mr-2 h-4 w-4" />
                        Nettoyer ({{ expiredTokensCount }})
                    </Button>
                    <Dialog v-model:open="showCreateDialog">
                        <DialogTrigger as-child>
                            <Button>
                                <Plus class="mr-2 h-4 w-4" />
                                Nouvelle Clé API
                            </Button>
                        </DialogTrigger>
                        <DialogScrollContentFullWidth class="max-w-2xl">
                            <DialogHeader>
                                <DialogTitle>Créer une Nouvelle Clé API</DialogTitle>
                                <DialogDescription> Générez une clé API sécurisée pour permettre l'accès à votre application </DialogDescription>
                            </DialogHeader>

                            <div class="space-y-4">
                                <div class="space-y-2">
                                    <Label for="name">Nom de la Clé</Label>
                                    <Input id="name" v-model="form.name" placeholder="Ex: Application Mobile Production" />
                                    <p class="text-xs text-muted-foreground">Un nom descriptif pour identifier cette clé</p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="user_id">Utilisateur</Label>
                                    <Select v-model="form.user_id">
                                        <SelectTrigger id="user_id">
                                            <SelectValue placeholder="Sélectionner un utilisateur" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem v-for="user in users" :key="user.id" :value="String(user.id)">
                                                {{ user.name }} ({{ user.email }})
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                </div>

                                <div class="space-y-2">
                                    <Label>Permissions ({{ selectedAbilities.length }})</Label>
                                    <div class="grid max-h-64 gap-3 overflow-y-auto rounded-lg border p-4">
                                        <div v-for="(description, ability) in availableScopes" :key="ability" class="flex items-start space-x-2">
                                            <Checkbox
                                                :id="`ability-${ability}`"
                                                :checked="isAbilitySelected(ability)"
                                                @update:checked="toggleAbility(ability)"
                                            />
                                            <div class="grid gap-1">
                                                <Label :for="`ability-${ability}`" class="cursor-pointer text-sm font-medium leading-none">
                                                    <code class="rounded bg-muted px-1 py-0.5 text-xs">{{ ability }}</code>
                                                </Label>
                                                <p class="text-xs text-muted-foreground">{{ description }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <Label for="expires_at">Date d'Expiration (Optionnel)</Label>
                                    <Input id="expires_at" v-model="form.expires_at" type="date" />
                                    <p class="text-xs text-muted-foreground">Laissez vide pour une clé permanente</p>
                                </div>
                            </div>

                            <DialogFooter>
                                <Button type="button" variant="outline" @click="showCreateDialog = false"> Annuler </Button>
                                <Button
                                    type="button"
                                    @click="createToken"
                                    :disabled="form.processing || !form.name || !form.user_id || selectedAbilities.length === 0"
                                >
                                    <Key class="mr-2 h-4 w-4" />
                                    {{ form.processing ? 'Génération...' : 'Générer la Clé' }}
                                </Button>
                            </DialogFooter>
                        </DialogScrollContentFullWidth>
                    </Dialog>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid gap-4 md:grid-cols-3">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Clés</CardTitle>
                        <Key class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ tokens.length }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Actives</CardTitle>
                        <Check class="h-4 w-4 text-green-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ activeTokensCount }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Expirées</CardTitle>
                        <AlertCircle class="h-4 w-4 text-orange-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ expiredTokensCount }}</div>
                    </CardContent>
                </Card>
            </div>

            <!-- Tokens Table -->
            <Card>
                <CardHeader>
                    <CardTitle>Clés API Existantes</CardTitle>
                    <CardDescription>Gérez toutes les clés d'accès à l'API</CardDescription>
                </CardHeader>
                <CardContent>
                    <div v-if="tokens.length === 0" class="py-8 text-center text-muted-foreground">
                        <Key class="mx-auto mb-4 h-12 w-12 opacity-50" />
                        <p>Aucune clé API n'a été créée</p>
                        <p class="text-sm">Cliquez sur "Nouvelle Clé API" pour en générer une</p>
                    </div>

                    <Table v-else>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Nom</TableHead>
                                <TableHead>Utilisateur</TableHead>
                                <TableHead>Permissions</TableHead>
                                <TableHead>Dernière Utilisation</TableHead>
                                <TableHead>Créée</TableHead>
                                <TableHead>Expire</TableHead>
                                <TableHead>Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="token in tokens" :key="token.id">
                                <TableCell class="font-medium">
                                    {{ token.name }}
                                </TableCell>
                                <TableCell>
                                    <div class="flex flex-col">
                                        <span class="text-sm">{{ token.tokenable_name }}</span>
                                        <span class="text-xs text-muted-foreground">{{ token.tokenable_type }}</span>
                                    </div>
                                </TableCell>
                                <TableCell>
                                    <div class="flex flex-wrap gap-1">
                                        <Badge v-for="ability in token.abilities.slice(0, 3)" :key="ability" variant="secondary" class="text-xs">
                                            {{ ability }}
                                        </Badge>
                                        <Badge v-if="token.abilities.length > 3" variant="outline" class="text-xs">
                                            +{{ token.abilities.length - 3 }}
                                        </Badge>
                                    </div>
                                </TableCell>
                                <TableCell>
                                    <span v-if="token.last_used_at" class="text-sm">
                                        {{ token.last_used_at }}
                                    </span>
                                    <span v-else class="text-sm text-muted-foreground">Jamais</span>
                                </TableCell>
                                <TableCell class="text-sm">
                                    {{ new Date(token.created_at).toLocaleDateString() }}
                                </TableCell>
                                <TableCell>
                                    <Badge v-if="!token.expires_at" variant="outline" class="border-green-500 text-green-500"> Permanente </Badge>
                                    <Badge
                                        v-else-if="new Date(token.expires_at) > new Date()"
                                        variant="outline"
                                        class="border-blue-500 text-blue-500"
                                    >
                                        {{ new Date(token.expires_at).toLocaleDateString() }}
                                    </Badge>
                                    <Badge v-else variant="destructive">Expirée</Badge>
                                </TableCell>
                                <TableCell>
                                    <Button @click="revokeToken(token.id)" variant="ghost" size="sm">
                                        <Trash2 class="h-4 w-4 text-red-500" />
                                    </Button>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

            <!-- Token Display Dialog -->
            <Dialog v-model:open="showTokenDialog">
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle class="flex items-center gap-2">
                            <Shield class="h-5 w-5 text-green-500" />
                            Clé API Générée avec Succès
                        </DialogTitle>
                        <DialogDescription>
                            Copiez cette clé maintenant. Vous ne pourrez plus la voir après avoir fermé cette fenêtre.
                        </DialogDescription>
                    </DialogHeader>

                    <div class="space-y-4">
                        <div class="rounded-lg border border-orange-200 bg-orange-50 p-4 dark:border-orange-800 dark:bg-orange-950">
                            <p class="flex items-center gap-2 text-sm font-semibold text-orange-900 dark:text-orange-100">
                                <AlertCircle class="h-4 w-4" />
                                Important : Stockez cette clé en sécurité
                            </p>
                            <ul class="mt-2 space-y-1 text-xs text-orange-800 dark:text-orange-200">
                                <li>• Cette clé ne sera plus affichée après fermeture</li>
                                <li>• Ne la partagez jamais publiquement</li>
                                <li>• Stockez-la dans un gestionnaire de secrets</li>
                            </ul>
                        </div>

                        <div class="space-y-2">
                            <Label>Votre Clé API</Label>
                            <div class="flex gap-2">
                                <Input :value="generatedToken" readonly class="font-mono text-sm" />
                                <Button @click="copyToken" variant="outline" size="icon">
                                    <Copy v-if="!copiedToken" class="h-4 w-4" />
                                    <Check v-else class="h-4 w-4 text-green-500" />
                                </Button>
                            </div>
                        </div>
                    </div>

                    <DialogFooter>
                        <Button
                            type="button"
                            variant="default"
                            @click="
                                () => {
                                    showTokenDialog = false;
                                    generatedToken = '';
                                    copiedToken = false;
                                }
                            "
                        >
                            <Check class="mr-2 h-4 w-4" />
                            J'ai Sauvegardé la Clé
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>
