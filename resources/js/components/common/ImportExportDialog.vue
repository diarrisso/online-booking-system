<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useI18n } from '@/composables/features/useI18n';
import { AlertCircle, Download, FileUp } from 'lucide-vue-next';

/**
 * Props for the ImportExportDialog component
 */
interface Props {
    /** Whether the dialog is open */
    open: boolean;
    /** The model name for translation keys (e.g., 'appointments', 'invoices', 'prescriptions') */
    modelName: string;
    /** The currently selected import file */
    importFile: File | null;
    /** Whether an import is currently in progress */
    isImporting: boolean;
}

/**
 * Events emitted by the ImportExportDialog component
 */
interface Emits {
    /** Emitted when the dialog open state changes */
    (e: 'update:open', value: boolean): void;
    /** Emitted when a file is selected */
    (e: 'fileChange', event: Event): void;
    /** Emitted when the import button is clicked */
    (e: 'import'): void;
    /** Emitted when the download template button is clicked */
    (e: 'downloadTemplate'): void;
}

const props = defineProps<Props>();
const emit = defineEmits<Emits>();
const { t } = useI18n();

/**
 * Handle dialog close
 */
const handleClose = () => {
    emit('update:open', false);
};

/**
 * Handle file selection
 */
const handleFileChange = (event: Event) => {
    emit('fileChange', event);
};

/**
 * Handle import action
 */
const handleImport = () => {
    emit('import');
};

/**
 * Handle template download
 */
const handleDownloadTemplate = () => {
    emit('downloadTemplate');
};
</script>

<template>
    <Dialog :open="open" @update:open="emit('update:open', $event)">
        <DialogContent class="sm:max-w-[500px]">
            <DialogHeader>
                <DialogTitle>{{ t(`ui.admin.common.import_export.import_${modelName}_title`) }}</DialogTitle>
                <DialogDescription>{{ t(`ui.admin.common.import_export.import_description_${modelName}`) }}</DialogDescription>
            </DialogHeader>

            <div class="space-y-4 py-4">
                <!-- File Input -->
                <div class="space-y-2">
                    <Label for="import-file">{{ t('ui.admin.common.import_export.file_label') }}</Label>
                    <Input id="import-file" type="file" accept=".xlsx,.csv,.xls" @change="handleFileChange" class="cursor-pointer" />
                    <p class="text-sm text-muted-foreground">{{ t('ui.admin.common.import_export.file_formats') }}</p>
                </div>

                <!-- Template Download Section -->
                <div class="rounded-lg bg-blue-50 p-3 dark:bg-blue-950">
                    <p class="text-sm text-blue-900 dark:text-blue-100">
                        <strong>{{ t('ui.admin.common.import_export.template_section_title') }}</strong>
                        {{ t('ui.admin.common.import_export.template_section_description') }}
                    </p>
                    <Button @click="handleDownloadTemplate" variant="outline" size="sm" class="mt-2">
                        <Download class="mr-2 h-3 w-3" />
                        {{ t('ui.admin.common.import_export.download_template') }}
                    </Button>
                </div>

                <!-- Warning Section -->
                <div class="rounded-lg bg-orange-50 p-3 dark:bg-orange-950">
                    <div class="flex gap-2">
                        <AlertCircle class="h-5 w-5 shrink-0 text-orange-600" />
                        <div class="text-sm text-orange-900 dark:text-orange-100">
                            <p class="font-medium">{{ t('ui.admin.common.import_export.warning_title') }}</p>
                            <ul class="ml-4 mt-1 list-disc space-y-1">
                                <li>{{ t('ui.admin.common.import_export.warning_duplicates') }}</li>
                                <li>{{ t('ui.admin.common.import_export.warning_errors') }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <DialogFooter>
                <Button variant="outline" @click="handleClose">{{ t('ui.actions.cancel') }}</Button>
                <Button @click="handleImport" :disabled="!importFile || isImporting">
                    <FileUp class="mr-2 h-4 w-4" />
                    {{ isImporting ? t('ui.admin.common.import_export.import_in_progress') : t('ui.admin.common.import_export.import_button') }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
