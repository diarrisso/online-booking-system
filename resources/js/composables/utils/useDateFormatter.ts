import { useI18n } from '@/composables/features/useI18n';

/**
 * Composable for consistent date and time formatting across the application
 * Uses the current locale from i18n for proper localization
 */
export function useDateFormatter() {
    const { locale } = useI18n();

    /**
     * Format a date with customizable options
     * @param date - Date string or Date object
     * @param options - Intl.DateTimeFormatOptions for custom formatting
     * @returns Formatted date string
     */
    const formatDate = (date: string | Date, options?: Intl.DateTimeFormatOptions): string => {
        const defaultOptions: Intl.DateTimeFormatOptions = {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
        };

        return new Date(date).toLocaleDateString(locale.value || 'fr-FR', options || defaultOptions);
    };

    /**
     * Format a date with time
     * @param date - Date string or Date object
     * @returns Formatted date and time string
     */
    const formatDateTime = (date: string | Date): string => {
        return new Date(date).toLocaleDateString(locale.value || 'fr-FR', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        });
    };

    /**
     * Format a date without time
     * @param date - Date string or Date object
     * @returns Formatted date string
     */
    const formatDateOnly = (date: string | Date): string => {
        return new Date(date).toLocaleDateString(locale.value || 'fr-FR', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
        });
    };

    /**
     * Format a time string (HH:MM:SS) to short format (HH:MM)
     * @param time - Time string in HH:MM:SS format
     * @returns Time in HH:MM format
     */
    const formatTime = (time: string): string => {
        return time?.substring(0, 5) || '';
    };

    /**
     * Format a number as currency
     * @param amount - Amount to format
     * @param currency - Currency code (default: EUR)
     * @returns Formatted currency string
     */
    const formatCurrency = (amount: number, currency: string = 'EUR'): string => {
        return new Intl.NumberFormat(locale.value || 'fr-FR', {
            style: 'currency',
            currency,
        }).format(amount || 0);
    };

    /**
     * Format a date in short format (DD/MM/YYYY)
     * @param date - Date string or Date object
     * @returns Formatted short date string
     */
    const formatDateShort = (date: string | Date): string => {
        return new Date(date).toLocaleDateString(locale.value || 'fr-FR', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
        });
    };

    /**
     * Format a date with short month name
     * @param date - Date string or Date object
     * @returns Formatted date with short month
     */
    const formatDateMedium = (date: string | Date): string => {
        return new Date(date).toLocaleDateString(locale.value || 'fr-FR', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
        });
    };

    return {
        formatDate,
        formatDateTime,
        formatDateOnly,
        formatTime,
        formatCurrency,
        formatDateShort,
        formatDateMedium,
    };
}
