<script setup lang="ts">
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { ArrowLeft, Save } from 'lucide-vue-next';

interface Supplier {
    id: number;
    name: string;
}

interface InventoryItem {
    id: number;
    name: string;
    category: string;
    sku: string;
    description: string | null;
    quantity: number;
    min_quantity: number;
    unit_price: number;
    supplier_id: number | null;
    expiry_date: string | null;
    location: string | null;
}

interface Props {
    item: InventoryItem;
    suppliers: Supplier[];
    categories: string[];
}

const props = defineProps<Props>();

const form = useForm({
    name: props.item.name,
    category: props.item.category,
    sku: props.item.sku,
    description: props.item.description || '',
    quantity: props.item.quantity,
    min_quantity: props.item.min_quantity,
    unit_price: props.item.unit_price,
    supplier_id: props.item.supplier_id,
    expiry_date: props.item.expiry_date || '',
    location: props.item.location || '',
});

const submit = () => {
    form.put(`/admin/inventory/${props.item.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(`/admin/inventory/${props.item.id}`);
        },
    });
};
</script>

<template>
    <Head title="Modifier Article - Inventaire" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Modifier Article</h1>
                    <p class="text-muted-foreground">{{ item.name }}</p>
                </div>
                <Link :href="`/admin/inventory/${item.id}`">
                    <Button variant="outline">
                        <ArrowLeft class="mr-2 h-4 w-4" />
                        Retour
                    </Button>
                </Link>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit">
                <div class="grid gap-6">
                    <!-- Basic Information -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Informations de base</CardTitle>
                            <CardDescription>Détails principaux de l'article</CardDescription>
                        </CardHeader>
                        <CardContent class="grid gap-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <Label for="name">Nom de l'article *</Label>
                                    <Input
                                        id="name"
                                        v-model="form.name"
                                        placeholder="Ex: Gants médicaux"
                                        :class="{ 'border-red-500': form.errors.name }"
                                    />
                                    <p v-if="form.errors.name" class="text-sm text-red-500">{{ form.errors.name }}</p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="sku">SKU *</Label>
                                    <Input
                                        id="sku"
                                        v-model="form.sku"
                                        placeholder="Ex: MED-GLV-001"
                                        :class="{ 'border-red-500': form.errors.sku }"
                                    />
                                    <p v-if="form.errors.sku" class="text-sm text-red-500">{{ form.errors.sku }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <Label for="category">Catégorie *</Label>
                                    <Select v-model="form.category">
                                        <SelectTrigger :class="{ 'border-red-500': form.errors.category }">
                                            <SelectValue placeholder="Sélectionner une catégorie" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem v-for="category in categories" :key="category" :value="category">
                                                {{ category }}
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                    <p v-if="form.errors.category" class="text-sm text-red-500">{{ form.errors.category }}</p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="supplier_id">Fournisseur</Label>
                                    <Select v-model="form.supplier_id">
                                        <SelectTrigger>
                                            <SelectValue placeholder="Sélectionner un fournisseur" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem :value="null">Aucun</SelectItem>
                                            <SelectItem v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id">
                                                {{ supplier.name }}
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <Label for="description">Description</Label>
                                <Textarea
                                    id="description"
                                    v-model="form.description"
                                    placeholder="Description détaillée de l'article..."
                                    rows="3"
                                />
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Stock Information -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Informations de stock</CardTitle>
                            <CardDescription>Quantités et prix</CardDescription>
                        </CardHeader>
                        <CardContent class="grid gap-4">
                            <div class="grid grid-cols-3 gap-4">
                                <div class="space-y-2">
                                    <Label for="quantity">Quantité actuelle *</Label>
                                    <Input
                                        id="quantity"
                                        v-model.number="form.quantity"
                                        type="number"
                                        min="0"
                                        :class="{ 'border-red-500': form.errors.quantity }"
                                    />
                                    <p v-if="form.errors.quantity" class="text-sm text-red-500">{{ form.errors.quantity }}</p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="min_quantity">Quantité minimale *</Label>
                                    <Input
                                        id="min_quantity"
                                        v-model.number="form.min_quantity"
                                        type="number"
                                        min="0"
                                        :class="{ 'border-red-500': form.errors.min_quantity }"
                                    />
                                    <p v-if="form.errors.min_quantity" class="text-sm text-red-500">{{ form.errors.min_quantity }}</p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="unit_price">Prix unitaire (EUR) *</Label>
                                    <Input
                                        id="unit_price"
                                        v-model.number="form.unit_price"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        :class="{ 'border-red-500': form.errors.unit_price }"
                                    />
                                    <p v-if="form.errors.unit_price" class="text-sm text-red-500">{{ form.errors.unit_price }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <Label for="expiry_date">Date d'expiration</Label>
                                    <Input
                                        id="expiry_date"
                                        v-model="form.expiry_date"
                                        type="date"
                                    />
                                </div>

                                <div class="space-y-2">
                                    <Label for="location">Emplacement</Label>
                                    <Input
                                        id="location"
                                        v-model="form.location"
                                        placeholder="Ex: Étagère A-3"
                                    />
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Actions -->
                    <div class="flex justify-end gap-2">
                        <Link :href="`/admin/inventory/${item.id}`">
                            <Button type="button" variant="outline">Annuler</Button>
                        </Link>
                        <Button type="submit" :disabled="form.processing">
                            <Save class="mr-2 h-4 w-4" />
                            {{ form.processing ? 'Enregistrement...' : 'Enregistrer' }}
                        </Button>
                    </div>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
