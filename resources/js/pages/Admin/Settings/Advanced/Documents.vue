<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { FileText, Image, Pill, Receipt, Save } from 'lucide-vue-next';

interface Props {
    settings: {
        logo_url: string | null;
        prescription_header_text: string | null;
        prescription_footer_text: string | null;
        invoice_header_text: string | null;
        invoice_footer_text: string | null;
        certificate_header_text: string | null;
        default_print_copies: number;
        paper_size: string;
        bank_account_iban: string | null;
        bank_account_bic: string | null;
        bank_account_name: string | null;
    };
}

const props = defineProps<Props>();

const form = useForm({
    logo_url: props.settings.logo_url || '',
    prescription_header_text: props.settings.prescription_header_text || '',
    prescription_footer_text: props.settings.prescription_footer_text || '',
    invoice_header_text: props.settings.invoice_header_text || '',
    invoice_footer_text: props.settings.invoice_footer_text || '',
    certificate_header_text: props.settings.certificate_header_text || '',
    default_print_copies: props.settings.default_print_copies,
    paper_size: props.settings.paper_size,
    bank_account_iban: props.settings.bank_account_iban || '',
    bank_account_bic: props.settings.bank_account_bic || '',
    bank_account_name: props.settings.bank_account_name || '',
});

const submit = () => {
    form.put(route('admin.settings.documents.update'), {
        preserveScroll: true,
    });
};

const paperSizes = [
    { value: 'A4', label: 'A4 (210 x 297 mm)' },
    { value: 'Letter', label: 'Letter (8.5 x 11 in)' },
    { value: 'A5', label: 'A5 (148 x 210 mm)' },
];
</script>

<template>
    <Head title="Paramètres Documents" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Documents & Impressions</h1>
                    <p class="text-muted-foreground">Personnalisation des ordonnances, factures et certificats</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Logo & General -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Image class="h-5 w-5 text-blue-500" />
                            <CardTitle>Logo & Format</CardTitle>
                        </div>
                        <CardDescription>Logo du cabinet et format d'impression</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="logo_url">URL du Logo</Label>
                            <Input id="logo_url" v-model="form.logo_url" type="url" placeholder="https://example.com/logo.png" />
                            <p class="text-sm text-muted-foreground">URL de l'image du logo (PNG ou JPG recommandé)</p>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="paper_size">Format du Papier</Label>
                                <Select v-model="form.paper_size">
                                    <SelectTrigger>
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="size in paperSizes" :key="size.value" :value="size.value">
                                            {{ size.label }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>

                            <div class="space-y-2">
                                <Label for="default_print_copies">Copies par Défaut</Label>
                                <Input id="default_print_copies" v-model.number="form.default_print_copies" type="number" min="1" max="5" />
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Prescriptions -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Pill class="h-5 w-5 text-green-500" />
                            <CardTitle>Ordonnances</CardTitle>
                        </div>
                        <CardDescription>En-tête et pied de page des ordonnances</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="prescription_header_text">En-tête Ordonnance</Label>
                            <Textarea
                                id="prescription_header_text"
                                v-model="form.prescription_header_text"
                                placeholder="Dr. Jean Dupont&#10;Médecin Généraliste&#10;N° RPPS: 12345678901"
                                rows="4"
                            />
                        </div>

                        <div class="space-y-2">
                            <Label for="prescription_footer_text">Pied de Page Ordonnance</Label>
                            <Textarea
                                id="prescription_footer_text"
                                v-model="form.prescription_footer_text"
                                placeholder="Cabinet Médical - 123 Rue de la Santé - Tél: 01 23 45 67 89"
                                rows="2"
                            />
                        </div>
                    </CardContent>
                </Card>

                <!-- Invoices -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Receipt class="h-5 w-5 text-purple-500" />
                            <CardTitle>Factures</CardTitle>
                        </div>
                        <CardDescription>Informations bancaires et personnalisation des factures</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="invoice_header_text">En-tête Facture</Label>
                            <Textarea
                                id="invoice_header_text"
                                v-model="form.invoice_header_text"
                                placeholder="Cabinet Médical Dr. Dupont&#10;SIRET: 123 456 789 00012&#10;N° TVA: FR12345678901"
                                rows="3"
                            />
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div class="space-y-2">
                                <Label for="bank_account_iban">IBAN</Label>
                                <Input id="bank_account_iban" v-model="form.bank_account_iban" placeholder="FR76 1234 5678 9012 3456 7890 123" />
                            </div>

                            <div class="space-y-2">
                                <Label for="bank_account_bic">BIC</Label>
                                <Input id="bank_account_bic" v-model="form.bank_account_bic" placeholder="BNPAFRPP" />
                            </div>

                            <div class="space-y-2">
                                <Label for="bank_account_name">Nom du Compte</Label>
                                <Input id="bank_account_name" v-model="form.bank_account_name" placeholder="Cabinet Dr. Dupont" />
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label for="invoice_footer_text">Pied de Page Facture</Label>
                            <Textarea
                                id="invoice_footer_text"
                                v-model="form.invoice_footer_text"
                                placeholder="Paiement sous 30 jours - Pénalités de retard: 3 fois le taux légal"
                                rows="2"
                            />
                        </div>
                    </CardContent>
                </Card>

                <!-- Certificates -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <FileText class="h-5 w-5 text-orange-500" />
                            <CardTitle>Certificats Médicaux</CardTitle>
                        </div>
                        <CardDescription>En-tête des certificats médicaux</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="certificate_header_text">En-tête Certificat</Label>
                            <Textarea
                                id="certificate_header_text"
                                v-model="form.certificate_header_text"
                                placeholder="CERTIFICAT MÉDICAL&#10;&#10;Je soussigné, Dr. Jean Dupont, certifie avoir examiné ce jour:"
                                rows="4"
                            />
                        </div>
                    </CardContent>
                </Card>

                <!-- Actions -->
                <div class="flex justify-end gap-2">
                    <Button type="submit" :disabled="form.processing">
                        <Save class="mr-2 h-4 w-4" />
                        {{ form.processing ? 'Enregistrement...' : 'Enregistrer' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
