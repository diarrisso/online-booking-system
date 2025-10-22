/**
 * Composables Index
 * Central export file for all composables
 */

// Core utilities
export { useEnvironment } from './core/useEnvironment';
export { useCookie } from './core/useCookie';
export { useStorage, removeStorageItem, clearStorage } from './core/useStorage';

// Form management
export { useFormMessages } from './forms/useFormMessages';
export { useValidation, validationRules } from './forms/useValidation';
export { usePatientForm } from './forms/usePatientForm';

// Features
export { useAuth } from './features/useAuth';
export { useAvatar, getAvatarUrl } from './features/useAvatar';
export { useTheme, useAppearance, updateTheme, initializeTheme } from './features/useTheme';
export { useI18n, useTranslation } from './features/useI18n';
export { useUser } from './features/useUser';
export { usePermissions } from './features/usePermissions';

// UI utilities
export { useChartTheme } from './ui/useChartTheme';
export { useLazyLoad } from './ui/useLazyLoad';
export { useDashboardCharts } from './ui/useDashboardCharts';

// Utils
export { getInitials, useInitials } from './utils/useInitials';

// Appointment & Availability
export { useAvailabilityCalendar } from './features/useAvailabilityCalendar';

// Type exports
export type { CookieOptions } from './core/useCookie';
export type { FormMessage, UseFormMessagesReturn } from './forms/useFormMessages';
export type { ValidationRule, ValidationSchema, ValidationErrors } from './forms/useValidation';
export type { PatientFormData } from './forms/usePatientForm';
export type { AvatarOptions } from './features/useAvatar';
export type { ChartThemeColors } from './ui/useChartTheme';
export type { TimeSlot, DayAvailability, AvailabilityCalendarOptions } from './features/useAvailabilityCalendar';
