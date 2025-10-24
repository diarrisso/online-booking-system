import { apiClient } from './apiClient';
import {
  LoginRequest,
  RegisterRequest,
  AuthResponse,
  ApiResponse,
  User,
  Patient,
} from '../types/api.types';

/**
 * Authentication Service
 * Handles all auth-related API calls
 */
export const authService = {
  /**
   * Login with email and password
   */
  async login(credentials: LoginRequest): Promise<AuthResponse> {
    const { data } = await apiClient.post<AuthResponse>('/auth/login', credentials);
    return data;
  },

  /**
   * Register a new patient account
   */
  async register(userData: RegisterRequest): Promise<AuthResponse> {
    const { data } = await apiClient.post<AuthResponse>('/auth/register', userData);
    return data;
  },

  /**
   * Logout (revoke current token)
   */
  async logout(): Promise<ApiResponse> {
    const { data } = await apiClient.post<ApiResponse>('/auth/logout');
    return data;
  },

  /**
   * Get current authenticated user
   */
  async me(): Promise<ApiResponse<{ user: User; patient: Patient }>> {
    const { data } = await apiClient.get<ApiResponse<{ user: User; patient: Patient }>>(
      '/auth/me'
    );
    return data;
  },

  /**
   * Refresh authentication token
   */
  async refreshToken(deviceName?: string): Promise<ApiResponse<{ token: string }>> {
    const { data } = await apiClient.post<ApiResponse<{ token: string }>>(
      '/auth/refresh-token',
      { device_name: deviceName }
    );
    return data;
  },

  /**
   * Change password
   */
  async changePassword(passwordData: {
    current_password: string;
    password: string;
    password_confirmation: string;
  }): Promise<ApiResponse> {
    const { data } = await apiClient.post<ApiResponse>('/v1/profile/password', passwordData);
    return data;
  },
};
