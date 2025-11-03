import { ref } from 'vue';

// Declare global route helper
declare global {
    function route(name: string, params?: Record<string, any>): string;
}

export function useDataExportImport(modelName: string) {
    const importFile = ref<File | null>(null);
    const isImporting = ref(false);
    const showImportDialog = ref(false);

    /**
     * Export data to Excel
     */
    const exportData = (format: 'xlsx' | 'csv' = 'xlsx') => {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = route('admin.data-management.export');
        form.target = '_blank';

        // CSRF token
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        form.appendChild(csrfInput);

        // Model name
        const modelInput = document.createElement('input');
        modelInput.type = 'hidden';
        modelInput.name = 'model';
        modelInput.value = modelName;
        form.appendChild(modelInput);

        // Format
        const formatInput = document.createElement('input');
        formatInput.type = 'hidden';
        formatInput.name = 'format';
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
        formData.append('model', modelName);
        formData.append('file', importFile.value);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '');

        try {
            const response = await fetch(route('admin.data-management.import'), {
                method: 'POST',
                body: formData,
            });

            const result = await response.json();

            if (result.success) {
                alert(
                    `Import réussi!\n${result.data.imported} lignes importées\n${result.data.skipped} lignes ignorées`,
                );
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
        window.location.href = route('admin.data-management.download-template', { model: modelName });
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
