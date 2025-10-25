import { apiClient } from './apiClient';
import { ApiResponse, FamilyMember, FamilyMemberData } from '../types/api.types';

/**
 * Family Service
 * Handles family members management API calls
 */
export const familyService = {
  /**
   * Get all family members for authenticated patient
   */
  async getFamilyMembers(): Promise<ApiResponse<FamilyMember[]>> {
    const { data } = await apiClient.get<ApiResponse<FamilyMember[]>>('/family-members');
    return data;
  },

  /**
   * Get a specific family member
   */
  async getFamilyMember(id: number): Promise<ApiResponse<FamilyMember>> {
    const { data } = await apiClient.get<ApiResponse<FamilyMember>>(`/family-members/${id}`);
    return data;
  },

  /**
   * Add a new family member
   */
  async addFamilyMember(
    memberData: FamilyMemberData
  ): Promise<ApiResponse<FamilyMember>> {
    const { data } = await apiClient.post<ApiResponse<FamilyMember>>(
      '/family-members',
      memberData
    );
    return data;
  },

  /**
   * Update a family member
   */
  async updateFamilyMember(
    id: number,
    memberData: Partial<FamilyMemberData>
  ): Promise<ApiResponse<FamilyMember>> {
    const { data } = await apiClient.put<ApiResponse<FamilyMember>>(
      `/family-members/${id}`,
      memberData
    );
    return data;
  },

  /**
   * Delete a family member
   */
  async deleteFamilyMember(id: number): Promise<ApiResponse> {
    const { data } = await apiClient.delete<ApiResponse>(`/family-members/${id}`);
    return data;
  },
};
