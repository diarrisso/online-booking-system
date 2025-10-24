import { apiClient } from './apiClient';
import {
  Appointment,
  PaginatedResponse,
  ApiResponse,
  AvailableSlotsResponse,
  Doctor,
} from '../types/api.types';

export interface AppointmentFilters {
  status?: string;
  filter?: 'upcoming' | 'past';
  per_page?: number;
  page?: number;
}

export interface CreateAppointmentData {
  doctor_id: number;
  appointment_date: string;
  appointment_time: string;
  reason: string;
  is_first_visit?: boolean;
}

export interface CancelAppointmentData {
  reason?: string;
}

/**
 * Appointment Service
 * Handles all appointment-related API calls
 */
export const appointmentService = {
  /**
   * Get list of appointments
   */
  async getAppointments(
    filters?: AppointmentFilters
  ): Promise<PaginatedResponse<Appointment>> {
    const { data } = await apiClient.get<PaginatedResponse<Appointment>>(
      '/appointments',
      { params: filters }
    );
    return data;
  },

  /**
   * Get appointment details
   */
  async getAppointment(id: number): Promise<ApiResponse<Appointment>> {
    const { data } = await apiClient.get<ApiResponse<Appointment>>(`/appointments/${id}`);
    return data;
  },

  /**
   * Create new appointment
   */
  async createAppointment(
    appointmentData: CreateAppointmentData
  ): Promise<ApiResponse<Appointment>> {
    const { data } = await apiClient.post<ApiResponse<Appointment>>(
      '/appointments',
      appointmentData
    );
    return data;
  },

  /**
   * Cancel an appointment
   */
  async cancelAppointment(
    id: number,
    cancelData?: CancelAppointmentData
  ): Promise<ApiResponse<Appointment>> {
    const { data } = await apiClient.post<ApiResponse<Appointment>>(
      `/appointments/${id}/cancel`,
      cancelData
    );
    return data;
  },

  /**
   * Get available time slots for a doctor on a specific date
   */
  async getAvailableSlots(
    doctorId: number,
    date: string
  ): Promise<AvailableSlotsResponse> {
    const { data } = await apiClient.get<AvailableSlotsResponse>(
      '/appointments/available-slots',
      {
        params: {
          doctor_id: doctorId,
          date,
        },
      }
    );
    return data;
  },

  /**
   * Get list of doctors
   */
  async getDoctors(filters?: {
    specialization_id?: number;
    search?: string;
    per_page?: number;
  }): Promise<PaginatedResponse<Doctor>> {
    const { data } = await apiClient.get<PaginatedResponse<Doctor>>(
      '/appointments/doctors',
      { params: filters }
    );
    return data;
  },
};
