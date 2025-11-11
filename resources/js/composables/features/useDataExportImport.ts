import { ref } from 'vue';

// Declare global route helper
declare global {
    function route(name: string, params?: Record<string, any>): string;
}

/**
 * Configuration constants for data export/import functionality
 */
const EXPORT_IMPORT_CONFIG = {
    ROUTES: {
        EXPORT: 'admin.data-management.export',
        IMPORT: 'admin.data-management.import',
        TEMPLATE: 'admin.data-management.download-template',
    },
    FORM: {
        METHOD: 'POST',
        TARGET: '_blank',
    },
    FIELDS: {
        TOKEN: '_token',
        MODEL: 'model',
        FORMAT: 'format',
        FILE: 'file',
    },
    SELECTORS: {
        CSRF_TOKEN: 'meta[name="csrf-token"]',
    },
} as const;

export function useDataExportImport(modelName: string) {
    const importFile = ref<File | null>(null);
    const isImporting = ref(false);
    const showImportDialog = ref(false);

    /**
     * Export data to Excel
     */
    const exportData = (format: 'xlsx' | 'csv' = 'xlsx') => {
        const form = document.createElement('form');
        form.method = EXPORT_IMPORT_CONFIG.FORM.METHOD;
        form.action = route(EXPORT_IMPORT_CONFIG.ROUTES.EXPORT);
        form.target = EXPORT_IMPORT_CONFIG.FORM.TARGET;

        // CSRF token
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = EXPORT_IMPORT_CONFIG.FIELDS.TOKEN;
        csrfInput.value = document.querySelector(EXPORT_IMPORT_CONFIG.SELECTORS.CSRF_TOKEN)?.getAttribute('content') || '';
        form.appendChild(csrfInput);

        // Model name
        const modelInput = document.createElement('input');
        modelInput.type = 'hidden';
        modelInput.name = EXPORT_IMPORT_CONFIG.FIELDS.MODEL;
        modelInput.value = modelName;
        form.appendChild(modelInput);

        // Format
        const formatInput = document.createElement('input');
        formatInput.type = 'hidden';
        formatInput.name = EXPORT_IMPORT_CONFIG.FIELDS.FORMAT;
        formatInput.value = format;
        form.appendChild(formatInput);

        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
    };

    /**
     * Handle file selection for import
     */
    const handleFileChange = (event: Event) => {
        const target = event.target as HTMLInputElement;
        if (target.files && target.files.length > 0) {
            importFile.value = target.files[0];
        }
    };

    /**
     * Import data from Excel file
     */
    const importData = async () => {
        if (!importFile.value) {
            alert('Veuillez sélectionner un fichier');
            return;
        }

        isImporting.value = true;

        const formData = new FormData();
        formData.append(EXPORT_IMPORT_CONFIG.FIELDS.MODEL, modelName);
        formData.append(EXPORT_IMPORT_CONFIG.FIELDS.FILE, importFile.value);
        formData.append(
            EXPORT_IMPORT_CONFIG.FIELDS.TOKEN,
            document.querySelector(EXPORT_IMPORT_CONFIG.SELECTORS.CSRF_TOKEN)?.getAttribute('content') || '',
        );

        try {
            const response = await fetch(route(EXPORT_IMPORT_CONFIG.ROUTES.IMPORT), {
                method: EXPORT_IMPORT_CONFIG.FORM.METHOD,
                body: formData,
            });

            const result = await response.json();

            if (result.success) {
                alert(`Import réussi!\n${result.data.imported} lignes importées\n${result.data.skipped} lignes ignorées`);
                importFile.value = null;
                showImportDialog.value = false;

                // Reload the page to show new data
                window.location.reload();
            } else {
                alert(`Erreur: ${result.message}`);
            }
        } catch (error) {
            alert("Erreur lors de l'import");
            console.error(error);
        } finally {
            isImporting.value = false;
        }
    };

    /**
     * Download import template
     */
    const downloadTemplate = () => {
        window.location.href = route(EXPORT_IMPORT_CONFIG.ROUTES.TEMPLATE, { model: modelName });
    };

    return {
        // State
        importFile,
        isImporting,
        showImportDialog,

        // Methods
        exportData,
        handleFileChange,
        importData,
        downloadTemplate,
    };
}
