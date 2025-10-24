import { ref, type Ref } from 'vue';

export interface FormMessage {
    type: 'success' | 'error' | 'warning' | 'info';
    message: string;
    timestamp: number;
}

export interface UseFormMessagesReturn {
    messages: Ref<FormMessage[]>;
    successMessage: Ref<string>;
    errorMessage: Ref<string>;
    showSuccess: (message: string) => void;
    showError: (message: string) => void;
    showWarning: (message: string) => void;
    showInfo: (message: string) => void;
    clearMessages: () => void;
    clearSuccess: () => void;
    clearError: () => void;
}

/**
 * Form message management composable
 * Handles success/error/warning/info messages with auto-clear support
 *
 * @param autoCloseDelay Optional delay in ms to auto-clear messages
 * @returns Form message utilities
 *
 * @example
 * ```ts
 * const { successMessage, errorMessage, showSuccess, showError } = useFormMessages(5000);
 *
 * showSuccess('Profile updated successfully!');
 * showError('Failed to save. Please try again.');
 * ```
 */
export function useFormMessages(autoCloseDelay?: number): UseFormMessagesReturn {
    const messages = ref<FormMessage[]>([]);
    const successMessage = ref('');
    const errorMessage = ref('');

    function addMessage(type: FormMessage['type'], message: string) {
        const msg: FormMessage = {
            type,
            message,
            timestamp: Date.now(),
        };

        messages.value.push(msg);

        if (type === 'success') successMessage.value = message;
        if (type === 'error') errorMessage.value = message;

        if (autoCloseDelay) {
            setTimeout(() => {
                const index = messages.value.findIndex((m) => m.timestamp === msg.timestamp);
                if (index > -1) {
                    messages.value.splice(index, 1);
                    // Clear simple message refs if this was the message
                    if (type === 'success' && successMessage.value === message) {
                        successMessage.value = '';
                    }
                    if (type === 'error' && errorMessage.value === message) {
                        errorMessage.value = '';
                    }
                }
            }, autoCloseDelay);
        }
    }

    const showSuccess = (message: string) => addMessage('success', message);
    const showError = (message: string) => addMessage('error', message);
    const showWarning = (message: string) => addMessage('warning', message);
    const showInfo = (message: string) => addMessage('info', message);

    function clearMessages() {
        messages.value = [];
        successMessage.value = '';
        errorMessage.value = '';
    }

    function clearSuccess() {
        successMessage.value = '';
        messages.value = messages.value.filter((m) => m.type !== 'success');
    }

    function clearError() {
        errorMessage.value = '';
        messages.value = messages.value.filter((m) => m.type !== 'error');
    }

    return {
        messages,
        successMessage,
        errorMessage,
        showSuccess,
        showError,
        showWarning,
        showInfo,
        clearMessages,
        clearSuccess,
        clearError,
    };
}
