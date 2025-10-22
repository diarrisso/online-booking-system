<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/admin/Layout.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { QrCode } from 'lucide-vue-next';

const form = useForm({
    note: '',
});

const generateForm = () => {
    form.post(route('admin.intake-forms.store'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <AdminLayout>
        <Head title="Générer un Formulaire d'Admission" />

        <div class="space-y-6">
            <!-- Header -->
            <div>
                <h1 class="text-3xl font-bold tracking-tight">
                    Nouveau Formulaire d'Admission
                </h1>
                <p class="text-muted-foreground mt-2">
                    Générez un QR code pour permettre à un nouveau patient de remplir son formulaire d'admission
                </p>
            </div>

            <!-- Main Card -->
            <Card class="max-w-2xl">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <QrCode class="h-5 w-5" />
                        Générer un QR Code
                    </CardTitle>
                    <CardDescription>
                        Le patient pourra scanner ce QR code avec son smartphone pour accéder au formulaire
                    </CardDescription>
                </CardHeader>

                <CardContent class="space-y-6">
                    <!-- Optional Note -->
                    <div class="space-y-2">
                        <Label for="note">Note interne (optionnel)</Label>
                        <Textarea
                            id="note"
                            v-model="form.note"
                            placeholder="Ajoutez une note pour identifier ce formulaire (ex: Patient vu en salle d'attente, recommandation du Dr. Smith...)"
                            rows="3"
                            :disabled="form.processing"
                        />
                        <p class="text-sm text-muted-foreground">
                            Cette note est visible uniquement par l'équipe administrative
                        </p>
                    </div>

                    <!-- Information Box -->
                    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                        <h4 class="font-semibold text-blue-900 dark:text-blue-100 mb-2">
                            Comment ça fonctionne ?
                        </h4>
                        <ul class="space-y-1 text-sm text-blue-800 dark:text-blue-200">
                            <li>• Un QR code unique sera généré</li>
                            <li>• Le patient scanne le QR code avec son smartphone</li>
                            <li>• Il remplit le formulaire directement sur son téléphone</li>
                            <li>• Vous recevez une notification quand le formulaire est soumis</li>
                            <li>• Le lien est valide pendant <strong>7 jours</strong></li>
                        </ul>
                    </div>

                    <!-- Errors -->
                    <div v-if="form.hasErrors" class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                        <p class="text-sm text-red-800 dark:text-red-200">
                            {{ Object.values(form.errors)[0] }}
                        </p>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3">
                        <Button
                            @click="generateForm"
                            :disabled="form.processing"
                            class="flex-1"
                        >
                            <QrCode class="mr-2 h-4 w-4" />
                            {{ form.processing ? 'Génération...' : 'Générer le QR Code' }}
                        </Button>

                        <Button
                            variant="outline"
                            @click="$inertia.visit(route('admin.intake-forms.index'))"
                            :disabled="form.processing"
                        >
                            Annuler
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Examples & Tips -->
            <Card class="max-w-2xl">
                <CardHeader>
                    <CardTitle class="text-lg">Conseils d'utilisation</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4 text-sm">
                    <div>
                        <h4 class="font-semibold mb-1">Pour un nouveau patient en salle d'attente :</h4>
                        <p class="text-muted-foreground">
                            Générez le QR code, montrez-le sur votre écran ou imprimez-le. Le patient peut le scanner et remplir le formulaire pendant qu'il attend.
                        </p>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-1">Pour un patient à distance :</h4>
                        <p class="text-muted-foreground">
                            Après génération du QR code, vous pouvez copier le lien et l'envoyer par email ou SMS au patient.
                        </p>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-1">Affichage permanent :</h4>
                        <p class="text-muted-foreground">
                            Vous pouvez imprimer un QR code et l'afficher à la réception. Chaque scan créera un nouveau formulaire indépendant.
                        </p>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AdminLayout>
</template>
