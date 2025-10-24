/**
 * Color palette for light and dark themes
 */

export const lightTheme = {
  // Primary colors
  primary: '#3b82f6',
  primaryLight: '#60a5fa',
  primaryDark: '#2563eb',

  // Background colors
  background: '#f5f5f5',
  surface: '#ffffff',
  surfaceSecondary: '#f9fafb',

  // Text colors
  text: '#111827',
  textSecondary: '#6b7280',
  textTertiary: '#9ca3af',

  // Border colors
  border: '#e5e7eb',
  borderLight: '#f3f4f6',

  // Status colors
  success: '#10b981',
  successLight: '#d1fae5',
  warning: '#f59e0b',
  warningLight: '#fef3c7',
  error: '#ef4444',
  errorLight: '#fee2e2',
  info: '#3b82f6',
  infoLight: '#dbeafe',

  // Component specific
  card: '#ffffff',
  cardShadow: 'rgba(0, 0, 0, 0.1)',
  input: '#ffffff',
  inputBorder: '#d1d5db',
  placeholder: '#9ca3af',
  disabled: '#e5e7eb',
  divider: '#e5e7eb',

  // Tab bar
  tabBarBackground: '#ffffff',
  tabBarBorder: '#e5e7eb',
  tabBarActive: '#3b82f6',
  tabBarInactive: '#6b7280',
};

export const darkTheme = {
  // Primary colors
  primary: '#60a5fa',
  primaryLight: '#93c5fd',
  primaryDark: '#3b82f6',

  // Background colors
  background: '#111827',
  surface: '#1f2937',
  surfaceSecondary: '#374151',

  // Text colors
  text: '#f9fafb',
  textSecondary: '#d1d5db',
  textTertiary: '#9ca3af',

  // Border colors
  border: '#374151',
  borderLight: '#4b5563',

  // Status colors
  success: '#34d399',
  successLight: '#064e3b',
  warning: '#fbbf24',
  warningLight: '#78350f',
  error: '#f87171',
  errorLight: '#7f1d1d',
  info: '#60a5fa',
  infoLight: '#1e3a8a',

  // Component specific
  card: '#1f2937',
  cardShadow: 'rgba(0, 0, 0, 0.3)',
  input: '#374151',
  inputBorder: '#4b5563',
  placeholder: '#6b7280',
  disabled: '#4b5563',
  divider: '#374151',

  // Tab bar
  tabBarBackground: '#1f2937',
  tabBarBorder: '#374151',
  tabBarActive: '#60a5fa',
  tabBarInactive: '#9ca3af',
};

export type Theme = typeof lightTheme;

export type ThemeMode = 'light' | 'dark' | 'system';
