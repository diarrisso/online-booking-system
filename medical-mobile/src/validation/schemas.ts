import { z } from 'zod';

/**
 * Validation schemas using Zod
 * These schemas match the Laravel validation rules
 */

// Auth Schemas
export const loginSchema = z.object({
  email: z.string().email('Adresse email invalide'),
  password: z.string().min(8, 'Le mot de passe doit contenir au moins 8 caractères'),
  device_name: z.string().optional(),
});

export const registerSchema = z.object({
  first_name: z.string().min(2, 'Le prénom doit contenir au moins 2 caractères'),
  last_name: z.string().min(2, 'Le nom doit contenir au moins 2 caractères'),
  email: z.string().email('Adresse email invalide'),
  password: z.string().min(8, 'Le mot de passe doit contenir au moins 8 caractères'),
  password_confirmation: z.string(),
  phone: z.string().min(10, 'Numéro de téléphone invalide'),
  date_of_birth: z.string().regex(/^\d{4}-\d{2}-\d{2}$/, 'Format de date invalide (YYYY-MM-DD)'),
  gender: z.enum(['male', 'female', 'other'], {
    errorMap: () => ({ message: 'Genre invalide' }),
  }),
  address: z.string().optional(),
  city: z.string().optional(),
  postal_code: z.string().optional(),
  country: z.string().optional(),
  device_name: z.string().optional(),
}).refine((data) => data.password === data.password_confirmation, {
  message: 'Les mots de passe ne correspondent pas',
  path: ['password_confirmation'],
});

export const changePasswordSchema = z.object({
  current_password: z.string().min(8, 'Le mot de passe actuel est requis'),
  password: z.string().min(8, 'Le nouveau mot de passe doit contenir au moins 8 caractères'),
  password_confirmation: z.string(),
}).refine((data) => data.password === data.password_confirmation, {
  message: 'Les mots de passe ne correspondent pas',
  path: ['password_confirmation'],
});

// Profile Schema
export const updateProfileSchema = z.object({
  first_name: z.string().min(2, 'Le prénom doit contenir au moins 2 caractères'),
  last_name: z.string().min(2, 'Le nom doit contenir au moins 2 caractères'),
  phone: z.string().min(10, 'Numéro de téléphone invalide'),
  date_of_birth: z.string().regex(/^\d{4}-\d{2}-\d{2}$/, 'Format de date invalide (YYYY-MM-DD)'),
  gender: z.enum(['male', 'female', 'other']),
  address: z.string().optional(),
  city: z.string().optional(),
  postal_code: z.string().optional(),
  country: z.string().optional(),
  blood_type: z.string().optional(),
  allergies: z.string().optional(),
});

// Appointment Schema
export const createAppointmentSchema = z.object({
  doctor_id: z.number().positive('Veuillez sélectionner un médecin'),
  appointment_date: z.string().regex(/^\d{4}-\d{2}-\d{2}$/, 'Format de date invalide'),
  appointment_time: z.string().regex(/^\d{2}:\d{2}$/, 'Format d\'heure invalide (HH:MM)'),
  reason: z.string().min(10, 'Veuillez décrire la raison de votre visite (minimum 10 caractères)'),
  is_first_visit: z.boolean().optional(),
});

export const cancelAppointmentSchema = z.object({
  reason: z.string().min(10, 'Veuillez indiquer la raison de l\'annulation (minimum 10 caractères)').optional(),
});

// Family Member Schema
export const familyMemberSchema = z.object({
  first_name: z.string().min(2, 'Le prénom doit contenir au moins 2 caractères'),
  last_name: z.string().min(2, 'Le nom doit contenir au moins 2 caractères'),
  relationship: z.string().min(2, 'Veuillez indiquer le lien de parenté'),
  date_of_birth: z.string().regex(/^\d{4}-\d{2}-\d{2}$/, 'Format de date invalide (YYYY-MM-DD)'),
  gender: z.enum(['male', 'female', 'other']),
  phone: z.string().optional(),
  allergies: z.string().optional(),
  medical_conditions: z.string().optional(),
  notes: z.string().optional(),
});

// Message Schema
export const sendMessageSchema = z.object({
  recipient_id: z.number().positive('Destinataire invalide'),
  subject: z.string().min(3, 'Le sujet doit contenir au moins 3 caractères'),
  body: z.string().min(10, 'Le message doit contenir au moins 10 caractères'),
});

// Export types from schemas
export type LoginInput = z.infer<typeof loginSchema>;
export type RegisterInput = z.infer<typeof registerSchema>;
export type ChangePasswordInput = z.infer<typeof changePasswordSchema>;
export type UpdateProfileInput = z.infer<typeof updateProfileSchema>;
export type CreateAppointmentInput = z.infer<typeof createAppointmentSchema>;
export type CancelAppointmentInput = z.infer<typeof cancelAppointmentSchema>;
export type FamilyMemberInput = z.infer<typeof familyMemberSchema>;
export type SendMessageInput = z.infer<typeof sendMessageSchema>;
