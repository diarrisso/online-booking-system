import { apiClient } from './apiClient';
import { ApiResponse, Patient } from '../types/api.types';

export interface UpdateProfileData {
  first_name?: string;
  last_name?: string;
  phone?: string;
  date_of_birth?: string;
  gender?: 'male' | 'female' | 'other';
  address?: string;
  city?: string;
  postal_code?: string;
  country?: string;
  blood_type?: string;
  allergies?: string;
}

/**
 * Profile Service
 * Handles patient profile-related API calls
 */
export const profileService = {
  /**
   * Get patient profile
   */
  async getProfile(): Promise<ApiResponse<Patient>> {
    const { data } = await apiClient.get<ApiResponse<Patient>>('/profile');
    return data;
  },

  /**
   * Update patient profile
   */
  async updateProfile(profileData: UpdateProfileData): Promise<ApiResponse<Patient>> {
    const { data } = await apiClient.put<ApiResponse<Patient>>('/profile', profileData);
    return data;
  },
};
