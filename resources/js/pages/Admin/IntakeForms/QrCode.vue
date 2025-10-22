<script setup lang="ts">
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Copy, Printer, QrCode as QrCodeIcon, Check } from 'lucide-vue-next';
import QrcodeVue from 'qrcode.vue';

interface Props {
    form: {
        id: number;
        access_token: string;
        token_expires_at: string;
        created_at: string;
    };
    publicUrl: string;
}

const props = defineProps<Props>();

const copied = ref(false);

const copyToClipboard = async () => {
    try {
        await navigator.clipboard.writeText(props.publicUrl);
        copied.value = true;
        setTimeout(() => {
            copied.value = false;
        }, 2000);
    } catch (error) {
        console.error('Failed to copy:', error);
    }
};

const printQrCode = () => {
    window.print();
};

const expiresIn = () => {
    const now = new Date();
    const expires = new Date(props.form.token_expires_at);
    const diff = expires.getTime() - now.getTime();
    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
    const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    return `${days}j ${hours}h`;
};

</script>

<template>
    <AppLayout>
        <Head title="QR Code - Formulaire d'admission" />

        <div class="max-w-4xl mx-auto space-y-6 print:max-w-full">
            <!-- Header -->
            <div class="flex items-center justify-between print:hidden">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">QR Code du Formulaire</h1>
                    <p class="text-muted-foreground mt-1">
                        Partagez ce code QR avec vos patients pour qu'ils puissent remplir le formulaire
                    </p>
                </div>
                <div class="flex gap-2">
                    <Button @click="printQrCode" variant="outline">
                        <Printer class="mr-2 h-4 w-4" />
                        Imprimer
                    </Button>
                </div>
            </div>

            <!-- QR Code Card -->
            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <div>
                            <CardTitle>Code QR d'Accès</CardTitle>
                            <CardDescription>
                                Formulaire #{{ form.id }} - Expire dans {{ expiresIn() }}
                            </CardDescription>
                        </div>
                        <Badge variant="outline" class="print:hidden">
                            <QrCodeIcon class="mr-1 h-3 w-3" />
                            Actif
                        </Badge>
                    </div>
                </CardHeader>
                <CardContent class="space-y-6">
                    <!-- QR Code Display -->
                    <div class="flex justify-center py-8 bg-white rounded-lg">
                        <QrcodeVue :value="publicUrl" :size="300" level="H" />
                    </div>

                    <!-- URL Section -->
                    <div class="space-y-2">
                        <label class="text-sm font-medium">Lien du formulaire</label>
                        <div class="flex gap-2">
                            <div class="flex-1 p-3 bg-muted rounded-md font-mono text-sm break-all">
                                {{ publicUrl }}
                            </div>
                            <Button @click="copyToClipboard" variant="outline" size="icon" class="print:hidden">
                                <Check v-if="copied" class="h-4 w-4 text-green-600" />
                                <Copy v-else class="h-4 w-4" />
                            </Button>
                        </div>
                        <p v-if="copied" class="text-sm text-green-600 print:hidden">
                            Lien copié dans le presse-papiers!
                        </p>
                    </div>

                    <!-- Instructions -->
                    <div class="space-y-3 text-sm text-muted-foreground">
                        <p class="font-medium text-foreground">Instructions:</p>
                        <ol class="list-decimal list-inside space-y-2">
                            <li>Affichez ce code QR dans votre salle d'attente</li>
                            <li>Les patients peuvent scanner le code avec leur smartphone</li>
                            <li>Ils seront dirigés vers le formulaire d'admission en ligne</li>
                            <li>Ce lien expire automatiquement pour la sécurité</li>
                        </ol>
                    </div>

                    <!-- Expiration Info -->
                    <div class="p-4 bg-amber-50 dark:bg-amber-950 rounded-lg border border-amber-200 dark:border-amber-800">
                        <div class="flex items-start gap-3">
                            <QrCodeIcon class="h-5 w-5 text-amber-600 dark:text-amber-400 mt-0.5" />
                            <div class="flex-1 space-y-1">
                                <p class="font-medium text-amber-900 dark:text-amber-100">
                                    Code QR temporaire
                                </p>
                                <p class="text-sm text-amber-700 dark:text-amber-300">
                                    Ce code expire le {{ new Date(form.token_expires_at).toLocaleDateString('fr-FR', { 
                                        day: 'numeric', 
                                        month: 'long', 
                                        year: 'numeric',
                                        hour: '2-digit',
                                        minute: '2-digit'
                                    }) }}. Vous pourrez générer un nouveau code après son expiration.
                                </p>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>

<style scoped>
@media print {
    .print\:hidden {
        display: none !important;
    }
    
    .print\:max-w-full {
        max-width: 100% !important;
    }
}
</style>
