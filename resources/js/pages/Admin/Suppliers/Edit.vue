<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { Checkbox } from '@/components/ui/checkbox';
import { ArrowLeft, Save } from 'lucide-vue-next';

interface Supplier {
    id: number;
    name: string;
    email: string;
    phone: string;
    address: string | null;
    contact_person: string | null;
    notes: string | null;
    is_active: boolean;
}

interface Props {
    supplier: Supplier;
}

const props = defineProps<Props>();

const form = useForm({
    name: props.supplier.name,
    email: props.supplier.email,
    phone: props.supplier.phone,
    address: props.supplier.address || '',
    contact_person: props.supplier.contact_person || '',
    notes: props.supplier.notes || '',
    is_active: props.supplier.is_active,
});

const submit = () => {
    form.put(`/admin/suppliers/${props.supplier.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(`/admin/suppliers/${props.supplier.id}`);
        },
    });
};
</script>

<template>
    <Head title="Modifier Fournisseur" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Modifier Fournisseur</h1>
                    <p class="text-muted-foreground">{{ supplier.name }}</p>
                </div>
                <Link :href="`/admin/suppliers/${supplier.id}`">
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
                            <CardDescription>Détails principaux du fournisseur</CardDescription>
                        </CardHeader>
                        <CardContent class="grid gap-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <Label for="name">Nom du fournisseur *</Label>
                                    <Input
                                        id="name"
                                        v-model="form.name"
                                        placeholder="Ex: ABC Medical Supplies"
                                        :class="{ 'border-red-500': form.errors.name }"
                                    />
                                    <p v-if="form.errors.name" class="text-sm text-red-500">{{ form.errors.name }}</p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="contact_person">Personne de contact</Label>
                                    <Input
                                        id="contact_person"
                                        v-model="form.contact_person"
                                        placeholder="Ex: Jean Dupont"
                                    />
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <Label for="email">Email *</Label>
                                    <Input
                                        id="email"
                                        v-model="form.email"
                                        type="email"
                                        placeholder="contact@fournisseur.com"
                                        :class="{ 'border-red-500': form.errors.email }"
                                    />
                                    <p v-if="form.errors.email" class="text-sm text-red-500">{{ form.errors.email }}</p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="phone">Téléphone *</Label>
                                    <Input
                                        id="phone"
                                        v-model="form.phone"
                                        type="tel"
                                        placeholder="+33 1 23 45 67 89"
                                        :class="{ 'border-red-500': form.errors.phone }"
                                    />
                                    <p v-if="form.errors.phone" class="text-sm text-red-500">{{ form.errors.phone }}</p>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <Label for="address">Adresse</Label>
                                <Textarea
                                    id="address"
                                    v-model="form.address"
                                    placeholder="Adresse complète du fournisseur..."
                                    rows="3"
                                />
                            </div>

                            <div class="space-y-2">
                                <Label for="notes">Notes</Label>
                                <Textarea
                                    id="notes"
                                    v-model="form.notes"
                                    placeholder="Notes supplémentaires..."
                                    rows="3"
                                />
                            </div>

                            <div class="flex items-center space-x-2">
                                <Checkbox
                                    id="is_active"
                                    v-model:checked="form.is_active"
                                />
                                <Label for="is_active" class="cursor-pointer">
                                    Fournisseur actif
                                </Label>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Actions -->
                    <div class="flex justify-end gap-2">
                        <Link :href="`/admin/suppliers/${supplier.id}`">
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
