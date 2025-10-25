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
    const { data} = await apiClient.get<ApiResponse<Patient>>('/profile');
    return data;
  },

  /**
   * Update patient profile
   */
  async updateProfile(profileData: UpdateProfileData): Promise<ApiResponse<Patient>> {
    const { data } = await apiClient.put<ApiResponse<Patient>>('/profile', profileData);
    return data;
  },

  /**
   * Upload profile photo
   */
  async uploadPhoto(photoUri: string): Promise<
    ApiResponse<{
      profile_photo_path: string;
      profile_photo_url: string;
    }>
  > {
    const formData = new FormData();

    // Create file object from URI
    const filename = photoUri.split('/').pop() || 'photo.jpg';
    const match = /\.(\w+)$/.exec(filename);
    const type = match ? `image/${match[1]}` : 'image/jpeg';

    formData.append('photo', {
      uri: photoUri,
      name: filename,
      type,
    } as any);

    const { data } = await apiClient.post('/profile/photo', formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    });
    return data;
  },

  /**
   * Delete profile photo
   */
  async deletePhoto(): Promise<ApiResponse> {
    const { data } = await apiClient.delete<ApiResponse>('/profile/photo');
    return data;
  },
};
