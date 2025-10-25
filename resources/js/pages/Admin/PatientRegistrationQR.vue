<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Check, Copy, Printer, QrCode as QrCodeIcon, UserPlus } from 'lucide-vue-next';
import QrcodeVue from 'qrcode.vue';
import { ref } from 'vue';

interface Props {
    clinicName: string;
    registrationUrl: string;
}

const props = defineProps<Props>();

const copied = ref(false);

const copyToClipboard = async () => {
    try {
        await navigator.clipboard.writeText(props.registrationUrl);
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
</script>

<template>
    <AppLayout>
        <Head title="QR Code - Inscription Patient" />

        <div class="mx-auto max-w-4xl space-y-6 print:max-w-full">
            <!-- Header -->
            <div class="flex items-center justify-between print:hidden">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">QR Code d'Inscription Patient</h1>
                    <p class="mt-1 text-muted-foreground">
                        Affichez ce code QR à l'accueil du cabinet pour permettre aux nouveaux patients de s'inscrire facilement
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
                            <CardTitle>Code QR d'Inscription</CardTitle>
                            <CardDescription> {{ clinicName }} - Inscription des nouveaux patients </CardDescription>
                        </div>
                        <Badge variant="outline" class="print:hidden">
                            <UserPlus class="mr-1 h-3 w-3" />
                            Permanent
                        </Badge>
                    </div>
                </CardHeader>
                <CardContent class="space-y-6">
                    <!-- QR Code Display -->
                    <div class="flex justify-center rounded-lg bg-white py-8 dark:bg-gray-100">
                        <QrcodeVue :value="registrationUrl" :size="300" level="H" />
                    </div>

                    <!-- URL Section -->
                    <div class="space-y-2">
                        <label class="text-sm font-medium">Lien d'inscription</label>
                        <div class="flex gap-2">
                            <div class="flex-1 break-all rounded-md bg-muted p-3 font-mono text-sm">
                                {{ registrationUrl }}
                            </div>
                            <Button @click="copyToClipboard" variant="outline" size="icon" class="print:hidden">
                                <Check v-if="copied" class="h-4 w-4 text-green-600" />
                                <Copy v-else class="h-4 w-4" />
                            </Button>
                        </div>
                        <p v-if="copied" class="text-sm text-green-600 print:hidden">Lien copié dans le presse-papiers!</p>
                    </div>

                    <!-- Instructions -->
                    <div class="space-y-3 text-sm text-muted-foreground">
                        <p class="font-medium text-foreground">Instructions pour les patients:</p>
                        <ol class="list-inside list-decimal space-y-2">
                            <li>Scannez ce code QR avec l'appareil photo de votre smartphone</li>
                            <li>Vous serez dirigé vers le formulaire d'inscription en ligne</li>
                            <li>Remplissez vos informations personnelles</li>
                            <li>Créez votre compte sécurisé</li>
                            <li>Vous recevrez un email de confirmation</li>
                        </ol>
                    </div>

                    <!-- Info Box -->
                    <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-950">
                        <div class="flex items-start gap-3">
                            <QrCodeIcon class="mt-0.5 h-5 w-5 text-blue-600 dark:text-blue-400" />
                            <div class="flex-1 space-y-1">
                                <p class="font-medium text-blue-900 dark:text-blue-100">Code QR permanent</p>
                                <p class="text-sm text-blue-700 dark:text-blue-300">
                                    Ce code QR n'expire jamais. Vous pouvez l'imprimer et l'afficher de manière permanente à l'accueil de votre
                                    cabinet. Les nouveaux patients pourront s'inscrire à tout moment.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Usage Tips -->
                    <div class="space-y-3 rounded-lg border bg-card p-4 text-sm">
                        <p class="font-medium">💡 Conseils d'utilisation:</p>
                        <ul class="space-y-2 text-muted-foreground">
                            <li>• Imprimez ce QR code en format A4 pour une meilleure visibilité</li>
                            <li>• Placez-le dans un endroit facilement accessible (comptoir d'accueil, salle d'attente)</li>
                            <li>• Ajoutez une affiche expliquant comment scanner un QR code pour les patients moins familiers</li>
                            <li>• Vous pouvez également partager le lien directement par email ou SMS avec les nouveaux patients</li>
                        </ul>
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
