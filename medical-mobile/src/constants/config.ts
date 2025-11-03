/**
 * Application configuration constants
 */

// Update this to your Laravel backend URL
export const API_BASE_URL = __DEV__
  ? 'https://clear-webs-sip.loca.lt/api/mobile/v1'  // ✅ Tunnel public localtunnel (NOUVELLE URL)
  : 'https://your-production-url.com/api/mobile/v1';

export const API_TIMEOUT = 30000; // 30 seconds

export const STORAGE_KEYS = {
  AUTH_TOKEN: '@medical_cabinet:auth_token',
  USER_DATA: '@medical_cabinet:user_data',
  PATIENT_DATA: '@medical_cabinet:patient_data',
  LANGUAGE: '@medical_cabinet:language',
  THEME: '@medical_cabinet:theme',
  NOTIFICATION_PREFERENCES: '@medical_cabinet:notification_prefs',
  BIOMETRIC_ENABLED: '@medical_cabinet:biometric_enabled',
} as const;

export const QUERY_KEYS = {
  PROFILE: 'profile',
  APPOINTMENTS: 'appointments',
  APPOINTMENT_DETAIL: 'appointment_detail',
  DOCUMENTS: 'documents',
  PRESCRIPTIONS: 'prescriptions',
  CERTIFICATES: 'certificates',
  INVOICES: 'invoices',
  DOCTORS: 'doctors',
  AVAILABLE_SLOTS: 'available_slots',
  MESSAGES: 'messages',
  CONVERSATION: 'conversation',
  FAMILY: 'family',
  VIDEO_CONFERENCES: 'video_conferences',
  VIDEO_CONFERENCE: 'video_conference',
} as const;

export const PAGINATION = {
  DEFAULT_PER_PAGE: 20,
  MAX_PER_PAGE: 100,
} as const;
