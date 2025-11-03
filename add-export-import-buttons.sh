#!/bin/bash

# Script pour ajouter les boutons export/import aux pages CRUD
# Usage: ./add-export-import-buttons.sh

cat << 'IMPORTDIALOG' > /tmp/import-dialog-template.txt

            <!-- Import Dialog -->
            <Dialog v-model:open="showImportDialog">
                <DialogContent class="sm:max-w-[500px]">
                    <DialogHeader>
                        <DialogTitle>Importer des MODELNAME</DialogTitle>
                        <DialogDescription> Importez des MODELNAME depuis un fichier Excel ou CSV </DialogDescription>
                    </DialogHeader>

                    <div class="space-y-4 py-4">
                        <div class="space-y-2">
                            <Label for="import-file">Fichier à Importer</Label>
                            <Input
                                id="import-file"
                                type="file"
                                accept=".xlsx,.csv,.xls"
                                @change="handleFileChange"
                                class="cursor-pointer"
                            />
                            <p class="text-sm text-muted-foreground">Formats acceptés: .xlsx, .csv, .xls (max 10MB)</p>
                        </div>

                        <div class="rounded-lg bg-blue-50 p-3 dark:bg-blue-950">
                            <p class="text-sm text-blue-900 dark:text-blue-100">
                                <strong>Besoin d'un modèle?</strong> Téléchargez le fichier modèle pour voir le format
                                requis.
                            </p>
                            <Button @click="downloadTemplate" variant="outline" size="sm" class="mt-2">
                                <Download class="mr-2 h-3 w-3" />
                                Télécharger le Modèle
                            </Button>
                        </div>

                        <div class="rounded-lg bg-orange-50 p-3 dark:bg-orange-950">
                            <div class="flex gap-2">
                                <AlertCircle class="h-5 w-5 text-orange-600" />
                                <div class="text-sm text-orange-900 dark:text-orange-100">
                                    <p class="font-medium">Attention</p>
                                    <ul class="ml-4 mt-1 list-disc space-y-1">
                                        <li>Les doublons seront ignorés</li>
                                        <li>Les erreurs seront rapportées</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <DialogFooter>
                        <Button variant="outline" @click="showImportDialog = false"> Annuler </Button>
                        <Button @click="importData" :disabled="!importFile || isImporting">
                            <FileUp class="mr-2 h-4 w-4" />
                            {{ isImporting ? 'Import en cours...' : 'Importer' }}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
IMPORTDIALOG

echo "Template créé dans /tmp/import-dialog-template.txt"
ANTML:parameter>
</invoke>