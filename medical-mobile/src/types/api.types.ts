/**
 * Shared TypeScript types between Laravel API and React Native app
 * These types match the OpenAPI schemas in app/Http/Controllers/Api/Mobile/Schemas.php
 */

export interface User {
  id: number;
  name: string;
  email: string;
  email_verified_at: string | null;
  locale: string;
  timezone: string;
  created_at: string;
  updated_at: string;
}

export interface Patient {
  id: number;
  user_id: number;
  first_name: string;
  last_name: string;
  phone: string;
  date_of_birth: string;
  gender: 'male' | 'female' | 'other';
  address: string | null;
  city: string | null;
  postal_code: string | null;
  country: string | null;
  blood_type: string | null;
  allergies: string | null;
  created_at: string;
  updated_at: string;
  user?: User;
}

export interface Doctor {
  id: number;
  user_id: number;
  first_name: string;
  last_name: string;
  full_name: string;
  email: string;
  specialty: string; // Main field used
  specialization?: { // Optional legacy field
    id?: number;
    name?: string;
  } | null;
  phone: string;
  created_at: string;
  updated_at: string;
  user?: User;
}

export interface AppointmentType {
  id: number;
  name: string;
  duration: number; // minutes
  price: number;
  color: string;
}

export interface TimeSlot {
  id: number;
  start_time: string;
  end_time: string;
  is_available: boolean;
}

export type AppointmentStatus =
  | 'pending'
  | 'confirmed'
  | 'checked_in'
  | 'in_consultation'
  | 'completed'
  | 'cancelled';

export interface Appointment {
  id: number;
  patient_id: number;
  doctor_id: number;
  appointment_type_id: number;
  appointment_date: string;
  appointment_time: string;
  time_slot_id: number;
  status: AppointmentStatus;
  reason: string;
  notes: string | null;
  is_first_visit: boolean;
  appointment_reference_number: string;
  cancellation_reason: string | null;
  created_at: string;
  updated_at: string;
  doctor?: Doctor;
  patient?: Patient;
  appointment_type?: AppointmentType;
  time_slot?: TimeSlot;
}

export type DocumentCategory =
  | 'prescription'
  | 'medical_report'
  | 'lab_result'
  | 'invoice'
  | 'other';

export interface PatientDocument {
  id: number;
  patient_id: number;
  category: DocumentCategory;
  title: string;
  description: string | null;
  file_path: string;
  file_name: string;
  file_size: number; // bytes
  mime_type: string;
  is_visible_to_patient: boolean;
  uploaded_by: number;
  created_at: string;
  updated_at: string;
}

export interface Prescription {
  id: number;
  patient_id: number;
  doctor_id: number;
  appointment_id: number | null;
  prescription_number: string;
  medications: string; // JSON string
  instructions: string;
  issue_date: string;
  valid_until: string | null;
  pdf_path: string | null;
  created_at: string;
  updated_at: string;
  doctor?: Doctor;
  patient?: Patient;
}

export interface MedicalCertificate {
  id: number;
  patient_id: number;
  doctor_id: number;
  appointment_id: number | null;
  certificate_number: string;
  certificate_type: string;
  content: string;
  issue_date: string;
  valid_from: string | null;
  valid_until: string | null;
  pdf_path: string | null;
  created_at: string;
  updated_at: string;
  doctor?: Doctor;
  patient?: Patient;
}

export interface Invoice {
  id: number;
  patient_id: number;
  doctor_id: number;
  appointment_id: number | null;
  invoice_number: string;
  issue_date: string;
  due_date: string | null;
  total: number;
  status: 'pending' | 'paid' | 'cancelled';
  items: string; // JSON string
  pdf_path: string | null;
  created_at: string;
  updated_at: string;
  patient?: Patient;
  payments?: Payment[];
}

export interface Payment {
  id: number;
  invoice_id: number;
  amount: number;
  payment_method: 'cash' | 'card' | 'transfer' | 'stripe' | 'paypal';
  payment_date: string;
  reference: string | null;
  created_at: string;
  updated_at: string;
}

// API Response types
export interface ApiResponse<T = any> {
  success: boolean;
  message?: string;
  data?: T;
  errors?: Record<string, string[]>;
}

export interface PaginatedResponse<T> {
  success: boolean;
  data: {
    data: T[];
    current_page: number;
    total: number;
    per_page: number;
    last_page: number;
  };
}

export interface AvailableSlot {
  time: string;
  formatted: string;
}

export interface AvailableSlotsResponse {
  success: boolean;
  data: {
    date: string;
    doctor: Doctor;
    available_slots: AvailableSlot[];
  };
}

// Auth types
export interface LoginRequest {
  email: string;
  password: string;
  device_name?: string;
}

export interface RegisterRequest {
  name: string;
  email: string;
  password: string;
  password_confirmation: string;
  phone: string;
  date_of_birth?: string;
  gender?: 'male' | 'female' | 'other';
  address?: string;
}

export interface AuthResponse {
  success: boolean;
  message: string;
  data: {
    user: User;
    patient: Patient;
    token: string;
  };
}

// Message types
export interface Message {
  id: number;
  sender_id: number;
  recipient_id: number;
  subject?: string;
  message: string;
  is_read: boolean;
  read_at?: string;
  parent_id?: number;
  appointment_id?: number;
  created_at: string;
  updated_at: string;
  sender?: User;
  recipient?: User;
  replies?: Message[];
}

export interface Conversation {
  user: {
    id: number;
    name: string;
    email: string;
  };
  latest_message: {
    id: number;
    message: string;
    subject?: string;
    created_at: string;
    is_read: boolean;
  };
  unread_count: number;
}

export interface SendMessageData {
  recipient_id: number;
  subject?: string;
  message: string;
  parent_id?: number;
  appointment_id?: number;
}

// Family Member types
export interface FamilyMember {
  id: number;
  patient_id: number;
  first_name: string;
  last_name: string;
  full_name: string;
  relationship: string;
  date_of_birth: string;
  age?: number;
  phone?: string;
  email?: string;
  gender?: 'male' | 'female' | 'other';
  blood_type?: string;
  allergies?: string;
  medical_notes?: string;
  created_at: string;
  updated_at: string;
}

export interface FamilyMemberData {
  first_name: string;
  last_name: string;
  relationship: string;
  date_of_birth: string;
  phone?: string;
  email?: string;
  gender?: 'male' | 'female' | 'other';
  blood_type?: string;
  allergies?: string;
  medical_notes?: string;
}
