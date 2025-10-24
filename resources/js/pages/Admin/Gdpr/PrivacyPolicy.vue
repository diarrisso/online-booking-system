<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { FileText, Info, Shield } from 'lucide-vue-next';

interface PolicySection {
    title: string;
    content: string;
}

interface Props {
    policy: {
        last_updated: string;
        version: string;
        sections: PolicySection[];
    };
}

const props = defineProps<Props>();

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};
</script>

<template>
    <Head title="Politique de Confidentialité RGPD" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Politique de Confidentialité</h1>
                    <p class="text-muted-foreground">Politique de protection des données personnelles (RGPD)</p>
                </div>
                <div class="text-right">
                    <Badge variant="outline" class="mb-2"> Version {{ policy.version }} </Badge>
                    <p class="text-sm text-muted-foreground">Mise à jour : {{ formatDate(policy.last_updated) }}</p>
                </div>
            </div>

            <!-- Introduction Card -->
            <Card class="border-blue-500 dark:border-blue-600">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-blue-600 dark:text-blue-400">
                        <Shield class="h-5 w-5" />
                        Engagement RGPD
                    </CardTitle>
                    <CardDescription>
                        Notre cabinet médical s'engage à protéger vos données personnelles conformément au Règlement Général sur la Protection des
                        Données (RGPD - Règlement UE 2016/679) et à la loi Informatique et Libertés.
                    </CardDescription>
                </CardHeader>
            </Card>

            <!-- Policy Sections -->
            <div class="space-y-4">
                <Card v-for="(section, index) in policy.sections" :key="index" class="transition-shadow hover:shadow-md">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2 text-lg">
                            <FileText class="h-5 w-5 text-blue-500 dark:text-blue-400" />
                            {{ section.title }}
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="prose prose-sm dark:prose-invert max-w-none">
                            <p class="whitespace-pre-line text-sm leading-relaxed text-muted-foreground">
                                {{ section.content }}
                            </p>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Contact Information -->
            <Card class="border-green-500 dark:border-green-600">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-green-600 dark:text-green-400">
                        <Info class="h-5 w-5" />
                        Contact et Exercice de vos Droits
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <h4 class="mb-2 text-sm font-semibold">Responsable du Traitement</h4>
                            <div class="space-y-1 text-sm text-muted-foreground">
                                <p>Cabinet Médical [Nom]</p>
                                <p>[Adresse complète]</p>
                                <p>Téléphone : [Numéro]</p>
                                <p>Email : [Email]</p>
                            </div>
                        </div>

                        <div>
                            <h4 class="mb-2 text-sm font-semibold">Délégué à la Protection des Données (DPO)</h4>
                            <div class="space-y-1 text-sm text-muted-foreground">
                                <p>Nom : [Nom DPO]</p>
                                <p>Email : [dpo@cabinet.com]</p>
                                <p>Téléphone : [Numéro DPO]</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-lg border border-green-200 bg-green-50 p-4 dark:border-green-800 dark:bg-green-950">
                        <p class="mb-2 text-sm font-medium text-green-800 dark:text-green-200">💡 Comment exercer vos droits ?</p>
                        <p class="text-sm text-green-700 dark:text-green-300">
                            Pour exercer vos droits (accès, rectification, effacement, opposition, portabilité, limitation), vous pouvez nous
                            contacter par email ou courrier postal. Nous nous engageons à vous répondre dans un délai d'un mois maximum. Une pièce
                            d'identité pourra vous être demandée pour vérifier votre identité.
                        </p>
                    </div>
                </CardContent>
            </Card>

            <!-- CNIL Information -->
            <Card>
                <CardContent class="pt-6">
                    <div class="space-y-4">
                        <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-950">
                            <p class="mb-2 text-sm font-medium text-blue-800 dark:text-blue-200">🏛️ Droit de Réclamation auprès de la CNIL</p>
                            <p class="text-sm text-blue-700 dark:text-blue-300">
                                Si vous estimez que vos droits ne sont pas respectés, vous pouvez introduire une réclamation auprès de la Commission
                                Nationale de l'Informatique et des Libertés (CNIL).
                            </p>
                            <div class="mt-3 space-y-1 text-sm text-blue-700 dark:text-blue-300">
                                <p><strong>CNIL</strong></p>
                                <p>3 Place de Fontenoy - TSA 80715</p>
                                <p>75334 PARIS CEDEX 07</p>
                                <p>Téléphone : 01 53 73 22 22</p>
                                <p>Site web : <a href="https://www.cnil.fr" target="_blank" class="underline">www.cnil.fr</a></p>
                            </div>
                        </div>

                        <div class="border-t pt-4 text-center text-xs text-muted-foreground">
                            <p>
                                Cette politique de confidentialité est conforme au Règlement (UE) 2016/679 du Parlement européen et du Conseil du 27
                                avril 2016 (RGPD) et à la loi n° 78-17 du 6 janvier 1978 relative à l'informatique, aux fichiers et aux libertés (Loi
                                Informatique et Libertés).
                            </p>
                            <p class="mt-2">Dernière mise à jour : {{ formatDate(policy.last_updated) }} - Version {{ policy.version }}</p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Data Security Notice -->
            <Card class="border-amber-500 dark:border-amber-600">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-amber-600 dark:text-amber-400">
                        <Shield class="h-5 w-5" />
                        Sécurité et Confidentialité des Données de Santé
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="space-y-3 text-sm text-muted-foreground">
                        <p>
                            Les données de santé sont considérées comme des <strong>données sensibles</strong> nécessitant une protection renforcée
                            conformément à l'article 9 du RGPD.
                        </p>
                        <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 dark:border-amber-800 dark:bg-amber-950">
                            <p class="mb-2 font-medium text-amber-800 dark:text-amber-200">🔒 Mesures de Sécurité Mises en Place</p>
                            <ul class="list-inside list-disc space-y-1 text-amber-700 dark:text-amber-300">
                                <li>Chiffrement des données de santé (AES-256)</li>
                                <li>Authentification forte (2FA) pour les professionnels</li>
                                <li>Traçabilité complète des accès (logs d'audit)</li>
                                <li>Sauvegardes quotidiennes chiffrées</li>
                                <li>Hébergement de Données de Santé (HDS) certifié</li>
                                <li>Formation RGPD du personnel médical et administratif</li>
                                <li>Politique de gestion des violations de données</li>
                            </ul>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
c
