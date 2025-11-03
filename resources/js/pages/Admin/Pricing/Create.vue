<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Switch } from '@/components/ui/switch';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, DollarSign, Save } from 'lucide-vue-next';

interface Props {
    settings: {
        currency: string;
        default_vat_rate: number;
        facility_type: 'clinic' | 'private_practice';
    };
    categories: Array<{ value: string; label: string }>;
}

const props = defineProps<Props>();

const form = useForm({
    service_code: '',
    service_name: '',
    description: '',
    service_category: 'consultation',
    base_price: 0,
    vat_rate: props.settings.default_vat_rate,
    currency: props.settings.currency,
    duration_minutes: null,
    requires_room: false,
    requires_anesthesia: false,
    insurance_reimbursement_rate: null,
    goe_code: '',
    ebm_code: '',
    notes: '',
});

const submit = () => {
    form.post(route('admin.pricing.store'), {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(route('admin.pricing.index'));
        },
    });
};

const goBack = () => {
    router.visit(route('admin.pricing.index'));
};
</script>

<template>
    <Head title="Nouveau Service - Tarification" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <Button @click="goBack" variant="ghost" size="sm">
                            <ArrowLeft class="h-4 w-4" />
                        </Button>
                        <h1 class="text-3xl font-bold tracking-tight">Nouveau Service</h1>
                    </div>
                    <p class="text-muted-foreground">Ajouter un nouveau service avec tarification</p>
                </div>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="space-y-6">
                <!-- Informations de Base -->
                <Card>
                    <CardHeader>
                        <CardTitle>Informations de Base</CardTitle>
                        <CardDescription>Détails du service et identification</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="service_code"> Code Service <span class="text-red-500">*</span> </Label>
                                <Input
                                    id="service_code"
                                    v-model="form.service_code"
                                    placeholder="CONS-001"
                                    :class="{ 'border-red-500': form.errors.service_code }"
                                />
                                <p v-if="form.errors.service_code" class="text-sm text-red-500">
                                    {{ form.errors.service_code }}
                                </p>
                            </div>

                            <div class="space-y-2">
                                <Label for="service_category"> Catégorie <span class="text-red-500">*</span> </Label>
                                <Select v-model="form.service_category">
                                    <SelectTrigger>
                                        <SelectValue placeholder="Sélectionner une catégorie" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="category in categories" :key="category.value" :value="category.value">
                                            {{ category.label }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label for="service_name"> Nom du Service <span class="text-red-500">*</span> </Label>
                            <Input
                                id="service_name"
                                v-model="form.service_name"
                                placeholder="Consultation générale"
                                :class="{ 'border-red-500': form.errors.service_name }"
                            />
                            <p v-if="form.errors.service_name" class="text-sm text-red-500">
                                {{ form.errors.service_name }}
                            </p>
                        </div>

                        <div class="space-y-2">
                            <Label for="description">Description</Label>
                            <Textarea id="description" v-model="form.description" placeholder="Description détaillée du service..." rows="3" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Tarification -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <DollarSign class="h-5 w-5 text-green-500" />
                            <CardTitle>Tarification</CardTitle>
                        </div>
                        <CardDescription>Prix et taxes</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div class="space-y-2">
                                <Label for="base_price"> Prix de Base HT <span class="text-red-500">*</span> </Label>
                                <Input
                                    id="base_price"
                                    v-model.number="form.base_price"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    :class="{ 'border-red-500': form.errors.base_price }"
                                />
                                <p v-if="form.errors.base_price" class="text-sm text-red-500">
                                    {{ form.errors.base_price }}
                                </p>
                            </div>

                            <div class="space-y-2">
                                <Label for="vat_rate"> Taux TVA (%) <span class="text-red-500">*</span> </Label>
                                <Input id="vat_rate" v-model.number="form.vat_rate" type="number" step="0.01" min="0" max="100" />
                            </div>

                            <div class="space-y-2">
                                <Label for="currency">Devise</Label>
                                <Input id="currency" v-model="form.currency" readonly class="bg-muted" />
                            </div>
                        </div>

                        <div v-if="form.base_price > 0" class="rounded-lg bg-blue-50 p-4 dark:bg-blue-950">
                            <div class="text-sm font-medium text-blue-900 dark:text-blue-100">Prix TTC (calculé)</div>
                            <div class="text-2xl font-bold text-blue-900 dark:text-blue-100">
                                {{ (form.base_price * (1 + form.vat_rate / 100)).toFixed(2) }} {{ form.currency }}
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label for="insurance_reimbursement_rate">Taux de Remboursement Assurance (%)</Label>
                            <Input
                                id="insurance_reimbursement_rate"
                                v-model.number="form.insurance_reimbursement_rate"
                                type="number"
                                step="0.01"
                                min="0"
                                max="100"
                                placeholder="Optionnel"
                            />
                        </div>
                    </CardContent>
                </Card>

                <!-- Codes Médicaux (pour Allemagne/Europe) -->
                <Card>
                    <CardHeader>
                        <CardTitle>Codes Médicaux</CardTitle>
                        <CardDescription>Pour la facturation assurance (Allemagne/Europe)</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="goe_code">Code GOÄ (Allemagne)</Label>
                                <Input id="goe_code" v-model="form.goe_code" placeholder="Ex: 5" />
                            </div>

                            <div class="space-y-2">
                                <Label for="ebm_code">Code EBM (Allemagne)</Label>
                                <Input id="ebm_code" v-model="form.ebm_code" placeholder="Ex: 03000" />
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Paramètres Additionnels -->
                <Card>
                    <CardHeader>
                        <CardTitle>Paramètres Additionnels</CardTitle>
                        <CardDescription>Configuration et ressources</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="duration_minutes">Durée Estimée (minutes)</Label>
                            <Input id="duration_minutes" v-model.number="form.duration_minutes" type="number" min="1" placeholder="Ex: 30" />
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label for="requires_room">Nécessite une Salle</Label>
                                <p class="text-sm text-muted-foreground">Salle d'opération ou salle spécialisée</p>
                            </div>
                            <Switch id="requires_room" v-model:checked="form.requires_room" />
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <Label for="requires_anesthesia">Nécessite une Anesthésie</Label>
                                <p class="text-sm text-muted-foreground">Anesthésie générale ou locale</p>
                            </div>
                            <Switch id="requires_anesthesia" v-model:checked="form.requires_anesthesia" />
                        </div>

                        <div class="space-y-2">
                            <Label for="notes">Notes Internes</Label>
                            <Textarea id="notes" v-model="form.notes" placeholder="Notes pour usage interne..." rows="3" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Actions -->
                <div class="flex justify-end gap-2">
                    <Button @click="goBack" type="button" variant="outline">Annuler</Button>
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? 'Enregistrement...' : 'Créer le Service' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
