/**
 * Composables Index
 * Central export file for all composables
 */

// Core utilities
export { useCookie } from './core/useCookie';
export { useEnvironment } from './core/useEnvironment';
export { clearStorage, removeStorageItem, useStorage } from './core/useStorage';

// Form management
export { useFormMessages } from './forms/useFormMessages';
export { usePatientForm } from './forms/usePatientForm';
export { useValidation, validationRules } from './forms/useValidation';

// Features
export { useAuth } from './features/useAuth';
export { getAvatarUrl, useAvatar } from './features/useAvatar';
export { useI18n, useTranslation } from './features/useI18n';
export { usePermissions } from './features/usePermissions';
export { useQueryFilters } from './features/useQueryFilters';
export { initializeTheme, updateTheme, useAppearance, useTheme } from './features/useTheme';
export { useUser } from './features/useUser';

// UI utilities
export { useChartTheme } from './ui/useChartTheme';
export { useDashboardCharts } from './ui/useDashboardCharts';
export { useLazyLoad } from './ui/useLazyLoad';

// Utils
export { getInitials, useInitials } from './utils/useInitials';

// Appointment & Availability
export { useAvailabilityCalendar } from './features/useAvailabilityCalendar';

// Type exports
export type { CookieOptions } from './core/useCookie';
export type { AvailabilityCalendarOptions, DayAvailability, TimeSlot } from './features/useAvailabilityCalendar';
export type { AvatarOptions } from './features/useAvatar';
export type { FilterConfig, SortDirection, SortState, UseQueryFiltersOptions } from './features/useQueryFilters';
export type { FormMessage, UseFormMessagesReturn } from './forms/useFormMessages';
export type { PatientFormData } from './forms/usePatientForm';
export type { ValidationErrors, ValidationRule, ValidationSchema } from './forms/useValidation';
export type { ChartThemeColors } from './ui/useChartTheme';
